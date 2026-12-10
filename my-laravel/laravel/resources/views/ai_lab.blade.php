<!doctype html>
<html lang="ko"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>메모 AI 실험실</title>
<style>body{font:16px/1.7 system-ui;max-width:900px;margin:30px auto;padding:20px;background:#101b2d;color:#ecf3ff}section{padding:22px;border:1px solid #547295;border-radius:12px;margin:20px 0}label{display:block;margin:10px 0}input,textarea{display:block;width:95%;padding:10px;font:inherit}button{padding:10px 16px;background:#a9efdb;color:#102f29;font:inherit;cursor:pointer;border:0;border-radius:6px}a{color:#a1ceff}.error{color:#ffb4b4}.answer{white-space:pre-wrap}.notice{color:#a9efdb}</style></head>
<body><a href="/memos">메모 목록</a> · <a href="/api-lab">API 실험실</a><h1>메모 AI 실험실</h1>
@foreach ($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach
@if (session('ai_notice'))<p class="notice" role="status">{{ session('ai_notice') }}</p>@endif
<section><h2>1. RAG · 내 메모를 근거로 답변</h2>
<p>검색어로 MySQL 메모를 찾고, 최대 3개를 모델에 전달합니다.</p>
<form method="POST" action="/ai/ask">@csrf
<label>검색어 <input name="keyword" value="{{ old('keyword', '[11회차] 배포') }}" required maxlength="100"></label>
<label>질문 <textarea name="question" required maxlength="500">{{ old('question', '배포할 때 주의할 두 가지를 알려줘.') }}</textarea></label>
<button>메모 찾아 답변</button></form>
@if (session('ai_answer'))<h3>생성된 답변</h3><p class="answer">{{ session('ai_answer') }}</p>
<h3>모델에 전달한 참고 메모</h3><ul>
@forelse (session('ai_sources', []) as $source)
<li>#{{ $source['id'] }} {{ $source['title'] }}</li>
@empty<li>관련 자료 없음 · 모델 호출 생략</li>@endforelse
</ul>@endif</section>
<section><h2>2. Tool Calling · 메모 초안 준비 후 확인 저장</h2>
<form method="POST" action="/ai/draft">@csrf
<label>요청 <textarea name="instruction" required maxlength="500">{{ old('instruction', '제목은 AI 실습 메모, 내용은 배포 전에 APP_DEBUG와 DB 볼륨을 확인하기로 메모를 등록해 줘.') }}</textarea></label>
<button>AI에게 초안 요청</button></form>
@if ($pending = session('ai_pending_memo'))
<h3>도구가 준비한 초안 · 아직 저장 전</h3>
<p><strong>{{ $pending['data']['title'] }}</strong></p><p class="answer">{{ $pending['data']['content'] }}</p>
<form method="POST" action="/ai/confirm">@csrf<button>확인하고 DB에 저장</button></form>
<form method="POST" action="/ai/cancel">@csrf<button>취소</button></form>
@endif</section>
<section id="db-result"><h2>실제 DB에 저장된 메모 · 최근 8개</h2>
<p>확인 저장을 누르면 이 목록에도 새 메모가 나타납니다. 초안만 만들거나 취소하면 추가되지 않습니다.</p>
<ul>@forelse ($recentMemos as $memo)
<li>#{{ $memo->id }} <strong>{{ $memo->title }}</strong> — {{ $memo->content }}</li>
@empty<li>아직 메모가 없습니다. 예제 데이터 스크립트를 먼저 실행하세요.</li>@endforelse</ul></section>
<p>참고 메모와 요청 내용은 선택한 AI 공급자에게 전송됩니다. 공개 가능한 연습용 내용을 사용하세요.</p>
</body></html>
