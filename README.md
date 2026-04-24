# PHP Docker Hello World

Bootstrap 4 스타일을 적용한 PHP Hello World 예제입니다.

## 실행

```bash
docker compose up --build
```

브라우저에서 다음 주소로 접속합니다.

```text
http://localhost:8080
```

## 구성

- `Dockerfile`: PHP 8.3 Apache 이미지 기반 웹 서버
- `docker-compose.yml`: 로컬 `8080` 포트를 컨테이너 `80` 포트에 연결
- `src/index.php`: Bootstrap 4 기반 Hello World 페이지
