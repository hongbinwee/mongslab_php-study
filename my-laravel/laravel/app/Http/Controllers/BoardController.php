<?php

namespace App\Http\Controllers;

use App\Models\Board;

class BoardController extends Controller
{
    public function index()
    {
        // 이미 DB에 있는 게시글을 조회합니다.
        $posts = Board::orderByDesc('id')->get();

        return view('boards.index', ['posts' => $posts]);
    }
}
