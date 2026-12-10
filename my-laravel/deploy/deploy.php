<?php
// 수업용: Git의 특정 커밋에서 소스만 꺼내 운영 디렉터리에 배치합니다. DB 작업은 없습니다.
// 실행은 프로젝트 루트의 deploy.cmd 또는 deploy.sh를 사용합니다.
declare(strict_types=1);
chdir('/workspace');
function run(array $args): string {
    $pipes = [];
    $process = proc_open($args, [0 => ['pipe','r'], 1 => ['pipe','w'], 2 => ['pipe','w']], $pipes);
    if (!is_resource($process)) throw new RuntimeException('명령을 시작하지 못했습니다.');
    fclose($pipes[0]);
    $out = stream_get_contents($pipes[1]); fclose($pipes[1]);
    $err = stream_get_contents($pipes[2]); fclose($pipes[2]);
    if (proc_close($process) !== 0) throw new RuntimeException('Git 기록과 파일 경로를 확인하세요. '.trim($err));
    return trim($out);
}
function removeTree(string $dir): void {
    if (!is_dir($dir) || is_link($dir)) { if (file_exists($dir) || is_link($dir)) unlink($dir); return; }
    foreach (new FilesystemIterator($dir) as $entry) removeTree($entry->getPathname());
    rmdir($dir);
}
// Docker Desktop가 관리하는 중첩 마운트 지점은 보존하고 일반 소스 파일만 맞춥니다.
function syncSource(string $source, string $target, string $relative = ''): void {
    $protected = ['vendor', 'storage', 'bootstrap/cache'];
    if (in_array($relative, $protected, true)) return;
    if (is_file($target) || is_link($target)) removeTree($target);
    if (!is_dir($target) && !mkdir($target,0775,true)) throw new RuntimeException('운영 폴더 생성 실패');
    foreach (new FilesystemIterator($target) as $entry) {
        $name=$entry->getFilename(); $rel=ltrim($relative.'/'.$name,'/');
        if (in_array($rel,$protected,true)) continue;
        if (!file_exists($source.'/'.$name) && !is_link($source.'/'.$name)) removeTree($entry->getPathname());
    }
    foreach (new FilesystemIterator($source) as $entry) {
        $name=$entry->getFilename(); $rel=ltrim($relative.'/'.$name,'/');
        if (in_array($rel,$protected,true) || $entry->isLink()) continue;
        $next=$target.'/'.$name;
        if ($entry->isDir()) syncSource($entry->getPathname(),$next,$rel);
        else {
            if (is_dir($next) || is_link($next)) removeTree($next);
            if (!copy($entry->getPathname(),$next)) throw new RuntimeException('운영 소스 복사 실패');
        }
    }
}
try {
    $ref = $argv[1] ?? '';
    $target = $argv[2] ?? '';
    if ($ref === '' || !in_array($target, ['prod1','prod2','all'], true)) {
        throw new RuntimeException('사용법: deploy.cmd v1 all (Mac/Linux: sh deploy.sh v1 all)');
    }
    if (!is_file('laravel/artisan') || !is_file('laravel/.env')) {
        throw new RuntimeException('docker-compose.yml과 laravel 폴더가 있는 기존 프로젝트에서 실행하세요.');
    }
    $git = ['git', '-c', 'safe.directory=/repo', '-C', '/repo'];
    if (run([...$git,'rev-parse','--show-toplevel']) !== '/repo') {
        throw new RuntimeException('Docker 설정과 laravel 소스를 포함하는 프로젝트 루트가 Git 저장소여야 합니다.');
    }
    $commit = run([...$git,'rev-parse','--verify','--end-of-options',$ref.'^{commit}']);
    $runtime = '/workspace/deploy/runtime';
    if (!is_dir($runtime)) mkdir($runtime, 0775, true);
    $stage = $runtime.'/.stage-'.bin2hex(random_bytes(6));
    mkdir($stage, 0775, true);
    try {
        run([...$git,'archive','--format=tar','--output='.$stage.'/source.tar',$commit,'my-laravel/laravel']);
        run(['tar','-xf',$stage.'/source.tar','-C',$stage]);
        $source = $stage.'/my-laravel/laravel';
        if (!is_file($source.'/artisan') || !is_file($source.'/config/release.php') || !is_file($source.'/routes/lesson12.php')) {
            throw new RuntimeException('이 버전에는 12회차 배포 화면이 없습니다. 1단계 파일을 커밋한 v1 이후를 선택하세요.');
        }
        // 이 실습은 코드 변경만 다룹니다. 의존성 변경은 기존 vendor와 맞지 않을 수 있어 중단합니다.
        if (!is_file($source.'/composer.lock') || hash_file('sha256',$source.'/composer.lock') !== hash_file('sha256','laravel/composer.lock')) {
            throw new RuntimeException('이 버전의 Composer 의존성이 현재 환경과 다릅니다. 수업에서는 표시 문구만 바꾼 v1/v2를 사용하세요.');
        }
        foreach (['vendor','storage','bootstrap/cache','.env'] as $path) removeTree($source.'/'.$path);
        // 같은 PC의 공유 DB·연습용 키를 사용합니다. 운영별 키 입력이나 DB 초기화는 하지 않습니다.
        if (!copy('laravel/.env',$source.'/.env')) throw new RuntimeException('.env 복사 실패');
        if (($argv[3] ?? '') === '--check') {
            echo "배포할 Git 소스 확인 완료\n";
        } else {
        $targets = $target === 'all' ? ['prod1','prod2'] : [$target];
        foreach ($targets as $name) {
            syncSource($source,$runtime.'/'.$name);
            file_put_contents($runtime.'/'.$name.'.json', json_encode([
                'ref'=>$ref,'commit'=>$commit,'target'=>$name,'time'=>date(DATE_ATOM),
            ],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR));
            echo $name.' ← '.$ref.' ('.substr($commit,0,8).") 소스 배치 완료\n";
        }
        }
    } finally {
        removeTree($stage);
    }
    echo "기존 DB는 변경하지 않았습니다. 다음으로 운영 컨테이너를 새 소스 경로에서 다시 실행합니다.\n";
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage()."\n");
    exit(1);
}
