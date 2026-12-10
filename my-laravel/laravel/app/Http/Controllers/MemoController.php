<?php

namespace App\Http\Controllers;

use App\Models\Memo;
use Illuminate\Http\Request;

class MemoController extends Controller
{
    public function index()
    {
        // 대응 SQL: SELECT * FROM memos ORDER BY id DESC;
        $memos = Memo::latest('id')->get();

        return view('memos', ['memos' => $memos]);
    }

    public function create()
    {
        return view('memo_create');
    }

    public function store(Request $request)
    {
        // 1. 입력 유효성 검증 (실패 시 자동으로 이전 폼 + 에러 메시지로 복귀!)
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:100'],
            'content' => ['required', 'string'],
        ], [
            'title.required' => '제목은 반드시 입력해야 합니다.',
            'title.min' => '제목은 최소 2글자 이상 입력해 주세요.',
            'content.required' => '내용을 입력해 주세요.',
        ]);

        // 2. 검증을 통과한 데이터만 MySQL에 저장
        // 대응 SQL: INSERT INTO memos (title, content, created_at, updated_at) VALUES (?, ?, NOW(), NOW());
        Memo::create($validated);

        // 3. PRG 패턴: 새로고침 중복 저장 방지를 위해 목록으로 리다이렉트
        return redirect('/memos');
    }

    public function destroy(int $id)
    {
        // 대응 SQL 1: SELECT * FROM memos WHERE id = ? LIMIT 1;
        $memo = Memo::findOrFail($id);

        // 대응 SQL 2: DELETE FROM memos WHERE id = ?;
        $memo->delete();

        return redirect('/memos');
    }
}
