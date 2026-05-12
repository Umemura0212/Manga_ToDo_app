<?php

use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('menu');
// });

// Getでlocalhost/にアクセスする、Menuコントローラーにルーティング（名前はmenu.index
Route::get('/', [MenuController::class, 'index'])->name('menu.index');
