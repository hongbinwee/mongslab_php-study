<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Throwable;

class ListMemoAiModels extends Command
{
    protected $signature = 'memo-ai:models {provider : gemini 또는 openai}';
    protected $description = '본인 API 키로 텍스트 생성 모델 ID 후보를 조회합니다.';

    public function handle(): int
    {
        $provider = strtolower((string) $this->argument('provider'));
        if (! in_array($provider, ['gemini', 'openai'], true)) {
            $this->error('gemini 또는 openai를 입력하세요.');
            return self::FAILURE;
        }
        $keyName = $provider === 'gemini' ? 'GEMINI_API_KEY' : 'OPENAI_API_KEY';
        $key = config('ai.providers.'.$provider.'.key');
        if (! is_string($key) || trim($key) === '') {
            $this->error('.env에 '.$keyName.'를 넣고 php artisan config:clear 후 다시 실행하세요.');
            return self::FAILURE;
        }

        try {
            $ids = $provider === 'gemini' ? $this->gemini($key) : $this->openai($key);
        } catch (Throwable $error) {
            // 응답 본문과 예외 메시지는 키를 포함할 수 있어 출력하지 않습니다.
            $this->error('모델 목록 조회 실패. 키·연결·서비스 권한을 확인하세요.');
            return self::FAILURE;
        }
        if ($ids === null) {
            return self::FAILURE;
        }
        $ids = array_values(array_unique($ids));
        sort($ids);
        if ($ids === []) {
            $this->warn('텍스트 생성 후보가 없습니다. 공급자의 모델 목록과 키 권한을 확인하세요.');
            return self::FAILURE;
        }
        $example = $provider === 'gemini' ? 'gemini-3.5-flash-lite' : 'gpt-5.4-mini';
        $this->table(['MEMO_AI_MODEL에 넣을 ID', '수업 예시'], array_map(
            fn ($id) => [$id, $id === $example ? '예시 모델' : ''], $ids
        ));
        $this->info('선택한 ID를 .env의 MEMO_AI_MODEL에 그대로 넣으세요.');
        $this->line('목록은 후보 조회입니다. 실제 사용 한도와 Tool Calling 동작은 4·5단계에서 확인합니다.');
        return self::SUCCESS;
    }

    private function gemini(string $key): ?array
    {
        $ids = [];
        $token = null;
        $seen = [];
        do {
            $response = Http::acceptJson()->withHeaders(['x-goog-api-key' => $key])
                ->timeout(15)->get('https://generativelanguage.googleapis.com/v1beta/models',
                    array_filter(['pageSize' => 1000, 'pageToken' => $token]));
            if (! $response->successful()) {
                $this->error('Gemini HTTP '.$response->status().': 키·권한·호출 한도를 확인하세요.');
                return null;
            }
            $models = $response->json('models');
            if (! is_array($models)) {
                $this->error('Gemini 모델 목록 형식을 읽지 못했습니다.');
                return null;
            }
            foreach ($models as $model) {
                $id = preg_replace('#^models/#', '', (string) ($model['name'] ?? ''));
                if (str_starts_with($id, 'gemini-')
                    && in_array('generateContent', $model['supportedGenerationMethods'] ?? [], true)
                    && ! preg_match('/embedding|image|tts|audio|live|robotics/i', $id)) {
                    $ids[] = $id;
                }
            }
            $token = $response->json('nextPageToken');
            if ($token) {
                if (isset($seen[$token]) || count($seen) >= 20) {
                    $this->error('모델 목록 페이지가 반복되거나 너무 많습니다.');
                    return null;
                }
                $seen[$token] = true;
            }
        } while ($token);
        return $ids;
    }

    private function openai(string $key): ?array
    {
        $response = Http::acceptJson()->withToken($key)->timeout(15)
            ->get('https://api.openai.com/v1/models');
        if (! $response->successful()) {
            $this->error('OpenAI HTTP '.$response->status().': 키·권한·호출 한도를 확인하세요.');
            return null;
        }
        $models = $response->json('data');
        if (! is_array($models)) {
            $this->error('OpenAI 모델 목록 형식을 읽지 못했습니다.');
            return null;
        }
        $ids = [];
        foreach ($models as $model) {
            $id = (string) ($model['id'] ?? '');
            $shutdown = $model['shutdown_date'] ?? null;
            if (preg_match('/^(gpt-|chatgpt-)/', $id)
                && ! preg_match('/audio|realtime|image|search|codex|transcribe/i', $id)
                && (! $shutdown || $shutdown > date('Y-m-d'))) {
                $ids[] = $id;
            }
        }
        return $ids;
    }
}
