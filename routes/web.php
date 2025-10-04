<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/index', [PostController::class, 'index'])->name('index');
Route::post('/store', [PostController::class, 'store'])->name('store');
Route::get('/show/{id}', [PostController::class, 'show'])->name('show');
Route::post('/destroy/{id}', [PostController::class, 'destroy'])->name('destroy');
Route::post('/update/{id}', [PostController::class, 'update'])->name('update');

Route::get('/', function () {
    return view('app');
});

