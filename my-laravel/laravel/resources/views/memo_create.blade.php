<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <title>새 메모 작성</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 640px; margin: 40px auto; padding: 20px; background: #f1f5f9; }
    input, textarea { width: 100%; padding: 10px; margin: 6px 0 14px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
    .err { color: #dc2626; font-size: 13px; margin: -10px 0 12px; }
    button { background: #2563eb; color: #fff; border: 0; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-weight: 700; }
  </style>
</head>
<body>
  <a href="/memos">← 목록으로</a>
  <h1>새 메모 작성</h1>
  <form method="POST" action="/memos">
    @csrf
    <label>제목</label>
    <input type="text" name="title" value="{{ old('title') }}" placeholder="제목을 입력하세요">
    @error('title') <div class="err">{{ $message }}</div> @enderror

    <label>내용</label>
    <textarea name="content" rows="5" placeholder="내용을 입력하세요">{{ old('content') }}</textarea>
    @error('content') <div class="err">{{ $message }}</div> @enderror

    <button type="submit">저장하기</button>
  </form>
</body>
</html>
