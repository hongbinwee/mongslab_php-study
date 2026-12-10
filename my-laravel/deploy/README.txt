12회차 소스 배포 실습
1. ZIP을 기존 docker-compose.yml이 있는 폴더에 합칩니다.
2. laravel/routes/web.php 아래에 require __DIR__.'/lesson12.php'; 한 줄을 추가합니다.
3. 루트 .gitignore에 /deploy/runtime/ 을 추가합니다. 이 폴더에는 실행용 .env도 복사됩니다.
4. 변경을 커밋하고 git tag v1 으로 이름을 붙입니다.
5. PC의 VS Code 터미널: Windows .\deploy.cmd v1 all / Mac·Linux sh deploy.sh v1 all
6. 개발 8080/release · 운영1 8081/release · 운영2 8082/release 를 엽니다.

전제: 기존 수업 docker-compose.yml의 app/web/db/redis와 laravel_vendor를 사용합니다.
개발 app 이미지(프로젝트이름-app:latest)와 DB가 이미 실행되어 있어야 합니다.
이 스크립트는 Git에 커밋한 laravel/ 소스만 가져옵니다. 미커밋 파일은 배포하지 않습니다.
DB 생성·마이그레이션·초기화·새 키 발급은 하지 않습니다.
수업에서는 composer.lock이나 DB 구조를 바꾸지 말고 release.php의 표시 문구만 바꿉니다.
운영1·2는 같은 PC에서 별도 app/web 컨테이너로 운영서버 두 대를 가정합니다.
서버를 인터넷에 공개하거나 무중단·로드밸런싱을 구성하는 과정은 포함하지 않습니다.
