<!doctype html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <title>기존 게시판</title>
</head>
<body>
    <h1>게시판 ({{ $posts->count() }}건)</h1>

    @forelse ($posts as $post)
        <article>
            <h2>#{{ $post->id }} {{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
        </article>
    @empty
        <p>등록된 게시글이 없습니다.</p>
    @endforelse
</body>
</html>
