<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\MemoController;

Route::get('/', function () {
    return redirect('/memos');
});

Route::get('/memos', [MemoController::class, 'index']);
Route::get('/memos/create', [MemoController::class, 'create']); // 반드시 {id}보다 위!
Route::post('/memos', [MemoController::class, 'store']);
Route::get('/memos/{id}', [MemoController::class, 'show']);
Route::delete('/memos/{id}', [MemoController::class, 'destroy']);

Route::get('/boards', [BoardController::class, 'index']);
Route::view('/api-lab', 'api_lab');

require __DIR__.'/lesson11.php';
require __DIR__.'/lesson12.php';
