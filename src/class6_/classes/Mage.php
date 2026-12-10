<?php
class Mage extends Character implements Attacker
{
    public function getJobName(): string
    {
        return '마법사';
    }

    public function attack(Character $target): string
    {
        $damage = 40;
        $target->takeDamage($damage);
        return "[마법사] {$this->getName()}이(가) {$this->getWeapon()}으로 화염 마법! {$target->getName()}에게 {$damage}의 피해!";
    }

        public function getMp(): int

    {
        return $this->mp;
    }
}
