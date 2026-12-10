<!doctype html>
<html lang="ko">

<head>
    <meta charset="utf-8">
    <title>폼 데이터 실습</title>
</head>

<body>
    &lt;body&gt;
    <h1>&lt;h1&gt;클라이언트-서버 대화창&lt;/h1&gt;</h1>
    <h2>&lt;h2&gt;클라이언트-서버 대화창&lt;/h2&gt;</h2>
    <h3>&lt;h3&gt;클라이언트-서버 대화창&lt;/h3&gt;</h3>
    &lt;/body&gt;
    <hr>
    <!-- 여기에 앞으로 폼(Form) 태그들을 넣을 예정입니다.
    http://localhost:8080/6.php?q=1213313

    -->

    <h2>1. GET 엽서 보내기 (검색)</h2>
    <form method="POST" action="6.php">
        <input type="text" name="q" placeholder="검색어를 입력하세요">
        <input type="email" name="email" placeholder="검색어를 입력하세요">
        <input type="text" name="address" placeholder="검색어를 입력하세요">
        <input type="number" name="age" placeholder="검색어를 입력하세요">
        <button type="submit">검색</button>
    </form>

    <p style="color:blue;">
        <?php
        // 꼬리표에 q라는 데이터가 세팅되어 날아왔는지 검사!
        echo "서버가 받은 검색어 q: " . htmlspecialchars($_POST['q']);
        echo "서버가 받은 검색어 email: " . htmlspecialchars($_POST['email']);
        echo "서버가 받은 검색어 address: " . htmlspecialchars($_POST['address']);
        echo "서버가 받은 검색어 age: " . htmlspecialchars($_POST['age']);
        ?>
    </p>
    <hr>
</body>

</html>
```[cite: 1, 2]