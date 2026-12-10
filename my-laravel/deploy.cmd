@echo off
setlocal
cd /d "%~dp0"
if "%~1"=="" goto usage
if "%~2"=="all" (set "TARGETS=app1 web1 app2 web2") else if "%~2"=="prod1" (set "TARGETS=app1 web1") else if "%~2"=="prod2" (set "TARGETS=app2 web2") else goto usage
docker compose -f docker-compose.yml -f compose.deploy.yml config --quiet
if errorlevel 1 exit /b 1
docker compose -f docker-compose.yml -f compose.deploy.yml run --rm --no-deps deployer "%~1" "%~2" --check
if errorlevel 1 exit /b 1
docker compose -f docker-compose.yml -f compose.deploy.yml stop %TARGETS%
if errorlevel 1 exit /b 1
docker compose -f docker-compose.yml -f compose.deploy.yml run --rm --no-deps deployer "%~1" "%~2"
if errorlevel 1 exit /b 1
docker compose -f docker-compose.yml -f compose.deploy.yml up -d --no-build --pull never --no-deps --force-recreate %TARGETS%
if errorlevel 1 exit /b 1
echo Open http://localhost:8081/release and http://localhost:8082/release
exit /b 0
:usage
echo Usage: deploy.cmd v1 all   (target: all / prod1 / prod2)
exit /b 1
