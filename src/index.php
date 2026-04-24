<?php
$title = 'Hello World';
$message = 'Hello World from PHP Docker';
?>
<!doctype html>
<html lang="ko">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
        crossorigin="anonymous"
    >
</head>
<body class="bg-light">
    <main class="container py-5">
        <div class="jumbotron bg-white shadow-sm">
            <h1 class="display-4"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="lead">Bootstrap 4 스타일을 적용한 간단한 PHP Docker 예제입니다.</p>
            <hr class="my-4">
            <p>아래 명령으로 실행한 뒤 브라우저에서 <code>http://localhost:8080</code>에 접속하세요.</p>
            <pre class="bg-dark text-white p-3 rounded"><code>docker compose up --build</code></pre>
        </div>
    </main>

    <script
        src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"
    ></script>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct"
        crossorigin="anonymous"
    ></script>
</body>
</html>
