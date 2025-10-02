<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\UploadController;

Route::get('/', function () {
    return 'TOPは動いてます';
});

Route::get('/hello', [HelloController::class, 'index']);
Route::get('/bye',   [HelloController::class, 'bye']);
Route::get('/greet/{name}', [HelloController::class, 'greet']);


Route::get('/upload', fn () => view('upload'));   // フォーム表示
Route::post('/upload', [UploadController::class, 'store']); // 保存処理


