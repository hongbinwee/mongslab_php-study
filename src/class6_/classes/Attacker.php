<?php
// 전투에 참여하는 모든 클래스가 반드시 지켜야 하는 약속(규격)
interface Attacker
{
    public function attack(Character $target): string;
    public function getJobName(): string;

    public function getMp(): int

    {
        return $this->mp;
    }
    }
