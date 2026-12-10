<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    // 기본 추정 이름 boards 대신, 이미 있는 board 테이블을 사용합니다.
    protected $table = 'board';

    // 이 예시는 created_at, updated_at 열이 없는 기존 테이블입니다.
    public $timestamps = false;
}
