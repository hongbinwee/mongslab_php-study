<?php
use App\Http\Controllers\Api\MemoController;
use Illuminate\Support\Facades\Route;

Route::get('/memos', [MemoController::class, 'index']);
Route::get('/memos/{id}', [MemoController::class, 'show'])->whereNumber('id');
Route::post('/memos', [MemoController::class, 'store']);
Route::delete('/memos/{id}', [MemoController::class, 'destroy'])->whereNumber('id');
