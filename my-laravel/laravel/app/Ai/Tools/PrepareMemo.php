<?php
namespace App\Ai\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Facades\Validator;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;

class PrepareMemo implements Tool
{
    public function description(): string
    {
        return '사용자가 메모 등록을 요청하면 제목과 내용을 추출해 저장 전 초안을 만듭니다. '
            .'DB에 저장하지 않으며, 사람이 화면에서 확인해야 저장됩니다.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()->required(),
            'content' => $schema->string()->required(),
        ];
    }

    public function handle(Request $request): string
    {
        $data = Validator::make([
            'title' => $request['title'] ?? '',
            'content' => $request['content'] ?? '',
        ], [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:5000'],
        ])->validate();

        // 실행된 도구의 실제 결과를 서버 세션에 둡니다.
        session()->put('ai_pending_memo', [
            'data' => $data,
            'created_at' => time(),
        ]);

        return '초안을 준비했습니다. 아직 DB에는 저장하지 않았습니다. 화면에서 확인하세요.';
    }
}
