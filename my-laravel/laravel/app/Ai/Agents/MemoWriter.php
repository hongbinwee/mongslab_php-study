<?php
namespace App\Ai\Agents;

use App\Ai\Tools\PrepareMemo;
use Laravel\Ai\Attributes\MaxSteps;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;

#[MaxSteps(2)]
class MemoWriter implements Agent, HasTools
{
    use Promptable;

    public function instructions(): string
    {
        return '사용자가 명시적으로 요청한 메모 등록만 처리합니다. '
            .'PrepareMemo 도구를 한 번 사용해 제목과 내용을 준비하세요. '
            .'내용이 불충분하면 도구를 실행하지 말고 추가 정보를 요청하세요. '
            .'도구가 실행되어도 DB에 저장되었다고 말하지 마세요. 사람의 확인이 필요합니다.';
    }

    public function tools(): iterable
    {
        return [new PrepareMemo];
    }
}
