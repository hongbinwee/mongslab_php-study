<?php

namespace App\Services;

use App\Ai\Agents\MemoAnswer;
use Illuminate\Support\Str;

class MemoRagService
{
    public function answer(string $keyword, string $question): array
    {
        // 1. 검색: 예제 메모를 가져옵니다.
        $sources = app(MemoService::class)->search($keyword)->take(3)
            ->map(fn ($memo) => [
                'id' => $memo->id,
                'title' => $memo->title,
                'content' => Str::limit($memo->content ?? '', 1000),
            ])->values()->all();

        if ($sources === []) {
            return ['answer' => '관련 메모가 없습니다.', 'sources' => []];
        }

        // 2. 보강: 질문에 검색 자료를 더합니다.
        $prompt = '질문: '.$question."\n참고 메모:\n"
            .json_encode($sources, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        // 3. 생성: 선택한 모델에 보냅니다.
        $answer = (new MemoAnswer)->prompt(
            $prompt,
            provider: config('memo_ai.provider'),
            model: config('memo_ai.model'),
            timeout: 30,
        );

        return ['answer' => (string) $answer, 'sources' => $sources];
    }
}
