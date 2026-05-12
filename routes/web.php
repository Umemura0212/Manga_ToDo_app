<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('menu');
// });

// Getでlocalhost/にアクセスする、Menuコントローラーにルーティング（名前はmenu.index
Route::get('/', [MenuController::class, 'index'])->name('menu.index');

// プロジェクト詳細
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
// プロジェクト更新
Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
