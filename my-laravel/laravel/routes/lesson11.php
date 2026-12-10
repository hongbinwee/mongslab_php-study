<?php
use App\Http\Controllers\MemoAiController;
use Illuminate\Support\Facades\Route;

Route::get('/ai-lab', [MemoAiController::class, 'index']);
Route::post('/ai/ask', [MemoAiController::class, 'ask']);
Route::post('/ai/draft', [MemoAiController::class, 'draft']);
Route::post('/ai/confirm', [MemoAiController::class, 'confirm']);
Route::post('/ai/cancel', [MemoAiController::class, 'cancel']);
