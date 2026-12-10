<?php
class Warrior extends Character implements Attacker
{
    private int $mp = 150;
    public function getJobName(): string
    {
        return '전사';
    }

    public function attack(Character $target): string
    {
        $damage = 30;
        $target->takeDamage($damage);
        return "[전사] {$this->getName()}이(가) {$this->getWeapon()}으로 {$target->getName()}에게 {$damage}의 피해!";
    }

    public function getMp(): int

    {
        return $this->mp;
    }

    }
