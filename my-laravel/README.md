# 7회차 Laravel 시작 프로젝트

Laravel 13 기본 프로젝트가 `laravel`에 들어 있습니다. **같은 ZIP을 Windows 10/11과 Linux에서 사용**할 수 있습니다. Windows에서는 Docker Desktop의 Linux 컨테이너 모드, Linux에서는 Docker Engine과 Compose가 필요합니다.

## 압축을 풀 위치

ZIP 안에는 이미 `my-laravel` 폴더가 들어 있습니다. Windows에서는 `C:\codyssey`에, Linux에서는 `~/codyssey`에 압축을 풉니다. **이미 존재하는 `my-laravel` 폴더 안에 다시 풀지 않습니다.** 압축을 풀고 나면 각각 다음 경로가 보여야 합니다.

- Windows: `C:\codyssey\my-laravel\docker-compose.yml`과 `C:\codyssey\my-laravel\laravel\artisan`
- Linux: `~/codyssey/my-laravel/docker-compose.yml`과 `~/codyssey/my-laravel/laravel/artisan`

다른 부모 폴더를 선택해도 됩니다. `Dockerfile`, `docker-compose.yml`, `nginx.conf`, `laravel`가 한 `my-laravel` 폴더에 함께 있어야 합니다.

## 빌드 전에 확인

설정 파일만 복사해서는 실행할 수 없습니다. ZIP 전체를 풀어 Laravel 코드도 준비해야 합니다. `Dockerfile` 옆에 있는 `laravel` 안에 `composer.json`, `composer.lock`, `artisan`이 바로 있어야 합니다. `laravel/laravel/composer.json`처럼 한 단계 더 안에 있으면 이 시작 설정과 맞지 않습니다.

Windows PowerShell에서는 `Get-Item ./laravel/composer.json, ./laravel/composer.lock, ./laravel/artisan`, Linux에서는 `ls ./laravel/composer.json ./laravel/composer.lock ./laravel/artisan`으로 확인합니다. 파일이 없으면 기존 작업을 보관하고 ZIP 전체를 새 폴더에 다시 푸세요.

`composer install`은 `composer.json`에 적힌 패키지를 `composer.lock`에 지정된 버전으로 설치합니다. `composer.json` 자체나 Laravel 기본 프로젝트를 새로 만드는 명령이 아닙니다. 컨테이너 경로 `/var/www/html/laravel`은 PC에 만들 폴더 이름이 아니라 Docker가 `laravel`를 복사하고 연결하는 목적지입니다.

## 실행

Windows PowerShell에서는 `cd C:\codyssey\my-laravel`, Linux 터미널에서는 `cd ~/codyssey/my-laravel`로 이동한 뒤 같은 명령을 실행합니다.

```sh
docker compose config
docker compose up -d --build
docker compose ps
docker compose exec -u www-data app sh -lc 'touch storage/framework/views/.probe bootstrap/cache/.probe && rm storage/framework/views/.probe bootstrap/cache/.probe'
```

첫 빌드에는 이미지와 PHP 패키지 다운로드가 필요합니다. 쓰기 검사가 통과하면 `http://localhost:8080`에서 Laravel 환영 페이지를 확인합니다. 포트 8080을 이미 사용 중이라면 먼저 그 프로그램을 종료합니다.

호스트에서는 `my-laravel/laravel`를 편집합니다. 컨테이너 안에서 Laravel의 경로는 **`/var/www/html/laravel`**이고 Nginx의 시작 폴더는 **`/var/www/html/laravel/public`**입니다.

`laravel/routes/web.php`, `laravel/app`, `laravel/resources/views`는 호스트에서 편집합니다. `vendor`, `storage`, `bootstrap/cache`는 Docker 볼륨에 있으므로 Windows 파일 공유 권한의 영향을 덜 받습니다. 볼륨을 지우는 `docker compose down -v`는 실습 중 사용하지 마세요.

`laravel/.env`의 키는 로컬 수업용입니다. 실서비스에 사용하려면 별도 키를 생성해야 합니다.

## 500 오류와 로그

시작 시 .env가 없으면 .env.example을 복사하고, APP_KEY가 비어 있을 때만 생성합니다. 기존 키는 유지합니다. 기본 세션·캐시는 파일 방식이므로 7회차 실행에 DB가 필요하지 않습니다.

Docker 로그가 조용할 때 Laravel 파일 로그도 확인합니다. storage는 Docker 볼륨이므로 컨테이너 안에서 읽습니다.

    docker compose logs --tail=50 app
    docker compose exec app tail -n 80 storage/logs/laravel.log

기본 LOG_STACK=single,stderr는 파일과 Docker 로그 양쪽에 기록합니다.

## Laravel 13 버전 변경과 lock 파일

이 시작 프로젝트는 PHP 8.4 / Laravel 13을 사용합니다. composer.json과 composer.lock을 한 쌍으로 배포합니다. JSON만 바꾸면 lock 파일의 버전과 달라 이미지 빌드에서 실패합니다.

기존 실행 중인 프로젝트의 버전을 변경했다면 먼저 해당 프로젝트 폴더에서 의존성과 lock 파일을 갱신하고 이미지를 빌드합니다.

    docker compose exec app composer update --with-all-dependencies --no-dev
    docker compose up -d --build
    docker compose exec app php artisan --version

빌드가 실패해 app 컨테이너가 실행되지 않을 때는, 같은 PHP 8.4 환경에서 Composer를 실행해 lock 파일을 갱신해야 합니다. 새 수강생은 버전 파일을 변경하지 않고 이 ZIP 전체로 시작하면 됩니다. 기존 vendor 볼륨에는 예전 패키지가 남을 수 있으므로 기존 프로젝트는 위 Composer 명령도 필요합니다.
