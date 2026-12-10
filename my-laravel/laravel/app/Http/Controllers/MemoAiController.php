<?php
namespace App\Http\Controllers;

use App\Models\Memo;
use App\Services\MemoRagService;
use App\Ai\Agents\MemoWriter;
use App\Services\MemoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class MemoAiController extends Controller
{
    public function index()
    {
        return view('ai_lab', ['recentMemos' => Memo::orderByDesc('id')->limit(8)->get()]);
    }

    private function options(): array
    {
        $provider = config('memo_ai.provider');
        $model = config('memo_ai.model');
        if (! in_array($provider, ['openai', 'gemini', 'anthropic'], true) || ! $model) {
            throw new RuntimeException('MEMO_AI_PROVIDER와 MEMO_AI_MODEL을 확인하세요.');
        }
        return ['provider' => $provider, 'model' => $model, 'timeout' => 20];
    }

    public function ask(Request $request, MemoRagService $rag)
    {
        $input = $request->validate([
            'keyword' => ['required', 'string', 'max:100'],
            'question' => ['required', 'string', 'max:500'],
        ]);
        try {
            $this->options();
            $result = $rag->answer($input['keyword'], $input['question']);
            return back()->withInput()->with('ai_answer', $result['answer'])
                ->with('ai_sources', $result['sources']);
        } catch (Throwable $error) {
            Log::warning('Memo RAG failed', ['type' => get_class($error)]);
            return back()->withInput()->withErrors(['ai' => 'AI 요청 실패: .env의 공급자·모델·키와 사용 한도를 확인하세요.']);
        }
    }

    public function draft(Request $request)
    {
        $input = $request->validate(['instruction' => ['required', 'string', 'max:500']]);
        session()->forget('ai_pending_memo');
        try {
            $answer = (new MemoWriter)->prompt($input['instruction'], ...$this->options());
            if (! session()->has('ai_pending_memo')) {
                return back()->withInput()->withErrors(['ai' => '도구가 실행되지 않았습니다. 제목과 내용을 명확하게 요청하세요. 답변: '.(string) $answer]);
            }
            return back()->with('ai_notice', '도구가 초안을 준비했습니다. 아래 내용을 확인한 뒤 저장하세요.');
        } catch (Throwable $error) {
            // 후속 모델 응답이 실패했더라도 불완전한 초안은 남기지 않습니다.
            session()->forget('ai_pending_memo');
            Log::warning('Memo tool failed', ['type' => get_class($error)]);
            return back()->withInput()->withErrors(['ai' => 'AI 도구 요청 실패: 모델의 Tool Calling 지원과 공급자 설정을 확인하세요.']);
        }
    }

    public function confirm(MemoService $memos)
    {
        // 모델이나 브라우저가 보낸 title이 아니라 서버에 보관한 초안을 사용합니다.
        $pending = session()->pull('ai_pending_memo');
        if (! $pending || time() - $pending['created_at'] > 600) {
            return back()->withErrors(['ai' => '저장할 초안이 없거나 10분이 지났습니다. 다시 요청하세요.']);
        }
        $memo = $memos->create($pending['data']);
        return back()->with('ai_notice', 'DB에 저장했습니다. 새 메모 ID: '.$memo->id);
    }

    public function cancel()
    {
        session()->forget('ai_pending_memo');
        return back()->with('ai_notice', '초안을 취소했습니다. DB에는 저장하지 않았습니다.');
    }
}
