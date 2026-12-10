<?php
$serverTime = gmdate('Y-m-d H:i:s') . ' UTC';
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <title>나의 첫 PHP 서버</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 720px; margin: 12vh auto; padding: 24px; }
    .box { background: #eef2ff; border: 1px solid #a5b4fc; border-radius: 16px; padding: 28px; }
    h1 { color: #3730a3; }
  </style>
</head>
<body>
  <div class="box">
    <h1>첫 서버가 응답했습니다</h1>
    <p>Nginx가 요청을 받고, PHP-FPM이 이 문서를 만들었습니다.</p>
    <p>서버가 계산한 시각: <strong><?= $serverTime ?></strong></p>
    <p>PHP 버전: <?= PHP_VERSION ?></p>
  </div>
</body>
</html>