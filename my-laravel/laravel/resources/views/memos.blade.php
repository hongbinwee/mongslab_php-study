<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <title>Laravel 메모장</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 720px; margin: 40px auto; padding: 20px; background: #f1f5f9; }
    .card { background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 16px; margin-bottom: 12px; }
  </style>
</head>
<body>
  <div style="display:flex; justify-content:space-between; align-items:center;">
    <h1>나의 Laravel 메모장 (총 {{ count($memos) }}건)</h1>
    <a href="/memos/create" style="background:#2563eb; color:#fff; padding:8px 14px; border-radius:8px; text-decoration:none; font-weight:700;">+ 새 메모 작성</a>
  </div>

  @foreach ($memos as $memo)
    <div class="card">
      <h3><a href="/memos/{{ $memo->id }}">#{{ $memo->id }} {{ $memo->title }}</a></h3>
      <p>{{ $memo->content }}</p>
      <form method="POST" action="/memos/{{ $memo->id }}" style="margin-top:8px;">
        @csrf
        @method('DELETE')
        <button type="submit" style="background:#ef4444; color:#fff; border:0; padding:5px 10px; border-radius:6px; cursor:pointer;">삭제</button>
      </form>
    </div>
  @endforeach
</body>
</html>
