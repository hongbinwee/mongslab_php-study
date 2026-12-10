<?php
echo "객체지향 실습을 시작합니다!<br>";
class Player {
    // 속성 (데이터)
    public $name;
    public $hp;

    // 객체가 세상에 태어날 때 자동으로 실행되는 초기화 함수
    public function __construct($playerName) {
        $this->name = $playerName;
        $this->hp = 100; // 초기 체력 고정
    }
}



echo "설계도가 완성되었습니다.<br>";

// 앞선 클래스 코드 밑에 추가합니다.
$warrior = new Player("전사");
$mage = new Player("마법사");

// 마법사만 한 대 맞았다고 가정
$mage->hp = 50; 

echo "{$warrior->name}의 체력: {$warrior->hp}<br>";
echo "{$mage->name}의 체력: {$mage->hp}<br>";


class Player {
    public $name;
    private $hp;
    
    public function __construct($playerName) {
        $this->name = $playerName;
        $this->hp = 100;
    }
    
    // 외부에 열어둔 안전한 소통 창구 (메서드)
    public function takeDamage($damage) {
        $this->hp = $this->hp - $damage;
        if($this->hp < 0) $this->hp = 0; // 마이너스 방지
        
        echo "{$this->name}님이 {$damage}의 피해를 입어 체력이 {$this->hp}가 되었습니다.<br>";
    }
}

$warrior = new Player("전사");
$warrior->takeDamage(30);
$warrior->takeDamage(100); // 100이 넘는 피해를 입어도 체력은 0으로 방어됨!
?>