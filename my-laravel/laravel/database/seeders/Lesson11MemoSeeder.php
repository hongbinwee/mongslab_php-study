<?php
namespace Database\Seeders;

use App\Models\Memo;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Lesson11MemoSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['title' => '[11회차] 배포 주의사항',
             'content' => '운영 환경에서는 APP_DEBUG를 false로 설정한다. 오류 상세는 사용자 화면 대신 서버 로그에서 확인한다.'],
            ['title' => '[11회차] 배포 데이터 보존',
             'content' => '컨테이너를 교체해도 DB 데이터가 남도록 MySQL 데이터를 Docker 볼륨에 보관한다.'],
            ['title' => '[11회차] API 약속',
             'content' => '메모 목록은 GET /api/memos로 조회하고 새 메모는 POST /api/memos로 생성한다.'],
            ['title' => '[11회차] Git 기록',
             'content' => '정상 동작한 변경을 커밋하고 원격 저장소에 Push한다. 비밀번호와 API 키가 있는 .env는 제외한다.'],
        ];

        DB::transaction(function () use ($rows) {
            foreach ($rows as $row) {
                Memo::updateOrCreate(['title' => $row['title']], ['content' => $row['content']]);
            }
        });

        $this->command?->info('11회차 예제 메모 4개 준비 완료. 다른 메모는 유지합니다.');
    }
}
