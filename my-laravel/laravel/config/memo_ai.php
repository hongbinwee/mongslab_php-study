<?php
// 이 파일과 MEMO_AI_*는 수업에서 직접 정의한 설정입니다.
// 공급자 API 키는 SDK가 제공하는 config/ai.php 설정을 사용합니다.
return [
    'provider' => env('MEMO_AI_PROVIDER', 'openai'),
    'model' => env('MEMO_AI_MODEL', ''),
];
