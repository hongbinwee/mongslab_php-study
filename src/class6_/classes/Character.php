<?php
class Character
{
    // [클래스 공용] 모든 캐릭터가 공유하는 상수와 카운터 (self:: 로 접근)
    public const MAX_HP = 100;
    private static int $totalCount = 0;

    // [인스턴스 개별] 각 캐릭터마다 따로 가지는 비공개 상태 ($this-> 로 접근)
    private string $name;
    private int $hp;
    
    private string $weapon;

    public function __construct(string $name, string $weapon, int $hp = self::MAX_HP)
    {
        $this->setName($name);
        $this->setWeapon($weapon);
        $this->setHp($hp);

        // 캐릭터가 1명 태어날 때마다 클래스 공용 카운터 1 증가!
        self::$totalCount++;
    }

    // --- Getter (값 꺼내기) ---
    public function getName(): string
    {
        return $this->name;
    }

    public function getHp(): int
    {
        return $this->hp;
    }

    public function getWeapon(): string
    {
        return $this->weapon;
    }

    public function isAlive(): bool
    {
        return $this->hp > 0;
    }

    // --- Setter (규칙 검사 후 안전하게 값 바꾸기) ---
    public function setName(string $name): void
    {
        $trimmed = trim($name);
        $this->name = ($trimmed === '') ? '이름없는 모험가' : $trimmed;
    }

    public function setWeapon(string $weapon): void
    {
        $trimmed = trim($weapon);
        $this->weapon = ($trimmed === '') ? '맨손' : $trimmed;
    }

    public function setHp(int $hp): void
    {
        if ($hp < 0) {
            $hp = 0;
        }
        if ($hp > self::MAX_HP) {
            $hp = self::MAX_HP;
        }
        $this->hp = $hp;
    }

    // --- 공통 행동 ---
    public function takeDamage(int $damage): void
    {
        // 직접 대입 대신 setHp()를 거쳐 0 미만 방어 규칙을 재사용!
        $this->setHp($this->hp - $damage);
    }

    // --- 클래스 공용 메서드 (static) ---
    public static function getTotalCount(): int
    {
        return self::$totalCount;
    }
}
