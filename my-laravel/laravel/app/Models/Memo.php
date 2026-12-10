<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Memo extends Model
{
    // 외부 입력으로 안전하게 채울 수 있는 열(Column) 목록
    protected $fillable = ['title', 'summary', 'content'];
}
