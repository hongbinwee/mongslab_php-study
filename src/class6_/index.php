<?php
// 1. 분리해 둔 인터페이스와 클래스 파일 불러오기 (순서: 인터페이스·부모 먼저!)
require_once __DIR__ . '/classes/Attacker.php';
require_once __DIR__ . '/classes/Character.php';
require_once __DIR__ . '/classes/Warrior.php';
require_once __DIR__ . '/classes/Mage.php';
require_once __DIR__ . '/classes/Monster.php';

// 2. Interface(Attacker) 타입을 받는 공용 전투 함수 (3회차 함수 + 인터페이스 결합)
function runTurn(Attacker $attacker, Character $target): string
{
    if (!$attacker->isAlive()) {
        return "{$attacker->getName()}은(는) 쓰러져서 공격할 수 없습니다.";
    }
    return $attacker->attack($target);
}

// 3. 객체 생성 및 배열(2회차)에 담기
$party = [
    new Warrior('아더', '엑스칼리버'),
    new Mage('메를린', '고대 지팡이', 150), // 150을 넣어도 setHp()가 100으로 자동 보정!
];

$man = new Warrior('피꾸','말빨');
print_r($man);
echo $man->getMp();

$boss = new Monster('드래곤', '화염 브레스');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inputName = $_POST['name'] ?? '';
    $inputWeapon = $_POST['weapon'] ?? '';
    $inputHp = (int)($_POST['hp'] ?? 100);
    $job = $_POST['job'] ?? 'warrior';

    if ($job === 'mage') {
        $party[] = new Mage($inputName, $inputWeapon, $inputHp);
    } else {
        $party[] = new Warrior($inputName, $inputWeapon, $inputHp);
    }
}

// 4. 전투 실행 및 로그 배열에 수집
$logs = [];
foreach ($party as $hero) {
    $logs[] = runTurn($hero, $boss);
}
$logs[] = runTurn($boss, $party[0]);
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <title>미니 RPG 파티 시스템</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 820px; margin: 40px auto; padding: 20px; background: #f1f5f9; color: #1e293b; }
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; margin: 16px 0; }
    .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 16px; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 12px; font-weight: 700; background: #dbeafe; color: #1e40af; }
    .dead { background: #fee2e2; color: #991b1b; }
    .log-box { background: #0f172a; color: #e2e8f0; padding: 16px; border-radius: 12px; line-height: 1.8; }
  </style>
</head>
<body>
  <h1>미니 RPG 파티 상태판</h1>
    <form method="POST" style="background:#fff; padding:14px; border-radius:12px; border:1px solid #cbd5e1; margin-bottom:16px;">
    <strong>새 용사 합류:</strong>
    <input type="text" name="name" placeholder="이름 (비우면 기본값)">
    <input type="text" name="weapon" placeholder="무기">
    <input type="number" name="hp" value="999" style="width:70px;" title="초기 체력">
    <select name="job">
      <option value="warrior">전사</option>
      <option value="mage">마법사</option>
    </select>
    <button type="submit">합류 후 전투!</button>
  </form>
  <p>
    전체 생성된 캐릭터 수 (Character::getTotalCount()):
    <strong><?= Character::getTotalCount() ?>명</strong>
    / 최대 체력 규칙 (Character::MAX_HP): <strong><?= Character::MAX_HP ?></strong>
  </p>

  <div class="grid">
    <?php foreach (array_merge($party, [$boss]) as $unit): ?>
      <div class="card">
        <span class="badge <?= $unit->isAlive() ? '' : 'dead' ?>">
          <?= htmlspecialchars($unit->getJobName(), ENT_QUOTES, 'UTF-8') ?> · <?= $unit->isAlive() ? '생존' : '전투불능' ?>
        </span>
        <h3><?= htmlspecialchars($unit->getName(), ENT_QUOTES, 'UTF-8') ?></h3>
        <p>무기: <?= htmlspecialchars($unit->getWeapon(), ENT_QUOTES, 'UTF-8') ?></p>
        <p>남은 체력: <strong><?= $unit->getHp() ?> / <?= Character::MAX_HP ?> / <?= $unit->getMp() ?></strong></p>
      </div>
    <?php endforeach; ?>
  </div>

  <h2>전투 기록 (총 <?= count($logs) ?>건)</h2>
  <div class="log-box">
    <?php foreach ($logs as $line): ?>
      <div>▶ <?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endforeach; ?>
  </div>
</body>
</html>
