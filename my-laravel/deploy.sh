#!/bin/sh
set -eu
cd "$(dirname "$0")"
version=${1:-}
target=${2:-}
case "$target" in prod1) services='app1 web1';; prod2) services='app2 web2';; all) services='app1 web1 app2 web2';; *) echo '사용법: sh deploy.sh v1 all (대상: all / prod1 / prod2)' >&2; exit 1;; esac
if [ -z "$version" ]; then echo 'Git 버전 이름을 입력하세요: v1 또는 v2' >&2; exit 1; fi
compose() { docker compose -f docker-compose.yml -f compose.deploy.yml "$@"; }
compose config --quiet
compose run --rm --no-deps deployer "$version" "$target" --check
compose stop $services
compose run --rm --no-deps deployer "$version" "$target"
# DB와 개발용 app/web는 다시 실행하지 않습니다.
compose up -d --no-build --pull never --no-deps --force-recreate $services
printf '\n브라우저에서 확인하세요: 운영1 http://localhost:8081/release · 운영2 http://localhost:8082/release\n'
