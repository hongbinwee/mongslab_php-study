<?php
class Monster extends Character implements Attacker
{
    public function getJobName(): string
    {
        return '몬스터';
    }

    public function attack(Character $target): string
    {
        $damage = 20;
        $target->takeDamage($damage);
        return "[몬스터] {$this->getName()}이(가) {$this->getWeapon()}으로 {$target->getName()}을(를) 공격! ({$damage} 피해)";
    }
}
