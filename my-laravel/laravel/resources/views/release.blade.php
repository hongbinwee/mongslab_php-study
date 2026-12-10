<!doctype html>
<html lang="ko"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>배포 확인</title>
<style>body{font:18px/1.7 system-ui;max-width:850px;margin:60px auto;padding:24px;background:#101b2d;color:#edf4ff}article{padding:35px;border:1px solid #4c6586;border-radius:20px}strong{color:#a9efdb}.version{font-size:64px;font-weight:900}a{color:#abd4ff}.meta{color:#bdcde2}</style></head><body>
<article><p><strong>{{ config('release.target') }}</strong> · 배포 확인 화면</p>
<div class="version">{{ config('release.version') }}</div><h1>{{ config('release.label') }}</h1>
<p class="meta">개발과 운영 1·2는 소스 폴더가 다르고, 메모 DB는 함께 씁니다.</p>
<a href="/memos">메모 목록에서 공유 DB 확인 →</a></article>
<p>이 화면만 배포 연습용으로 추가했습니다. Laravel 기본 환영 페이지는 그대로입니다.</p>
</body></html>
