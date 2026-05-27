<?php

use App\Http\Controllers\CharacterController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PlotController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('menu');
// });

// Getでlocalhost/にアクセスする、Menuコントローラーにルーティング（名前はmenu.index
//メインメニューへ
Route::get('/', [MenuController::class, 'index'])->name('menu.index');
// プロジェクト追加
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
// プロジェクト詳細へ
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
// プロジェクト更新
Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
// プロジェクト削除確認へ
Route::get('/projects/{project}/delete', [ProjectController::class, 'confirm'])->name('projects.confirm');
// プロジェクト削除
Route::delete('/projects/{project}', [ProjectController::class, 'delete'])->name('projects.delete');


// プロット管理へ
Route::get('/projects/{project}/plots', [PlotController::class, 'index'])->name('plots.index');
// プロット追加
Route::post('/projects/{project}/plots', [PlotController::class, 'store'])->name('plots.store');
// プロットページ更新
Route::put('/projects/{project}/plots', [PlotController::class, 'update'])->name('plots.update');
// プロット削除確認へ
Route::get('/projects/{project}/plots/{plot}/delete', [PlotController::class, 'confirm'])->name('plots.confirm');
// プロット削除
Route::delete('/projects/{project}/plots/{plot}', [PlotController::class, 'delete'])->name('plots.delete');

// キャラ管理へ
Route::get('/projects/{project}/characters', [CharacterController::class, 'index'])->name('characters.index');
// キャラ追加
Route::post('/projects/{project}/characters', [CharacterController::class, 'store'])->name('characters.store');
// キャラ詳細へ
Route::get('/projects/{project}/characters/{character}', [CharacterController::class, 'show'])->name('characters.show');
// キャラ更新
Route::put('/projects/{project}/characters/{character}', [CharacterController::class, 'update'])->name('characters.update');
// キャラ削除確認へ
Route::get('/projects/{project}/characters/{character}/delete', [CharacterController::class, 'confirm'])->name('characters.confirm');
// キャラ削除
Route::delete('/projects/{project}/characters/{character}', [CharacterController::class, 'delete'])->name('characters.delete');
// キャラのアーカイブ切替
Route::post('/projects/{project}/characters/{character}', [CharacterController::class, 'archive'])->name('characters.archive');

// タスク詳細へ
Route::get('/projects/{project}/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
// タスクの更新
Route::put('/projects/{project}/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
// タスク追加へ
Route::get('/projects/{project}/task/create', [TaskController::class, 'create'])->name('tasks.create');
// タスクの追加処理
Route::post('/projects/{project}', [TaskController::class, 'store'])->name('tasks.store');
// タスク削除確認へ
Route::get('/projects/{project}/tasks/{task}/delete', [TaskController::class, 'confirm'])->name('tasks.confirm');
// タスク削除
Route::delete('/projects/{project}/tasks/{task}', [TaskController::class, 'delete'])->name('tasks.delete');
