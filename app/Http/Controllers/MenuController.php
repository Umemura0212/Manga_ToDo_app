<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * メインメニュー画面専用のコントローラ
 *
 * ルーティングで `/` にアクセスすると、このクラスが呼ばれる
 * ここで DB から必要なデータを集めて、menu.blade.php へ渡す
 */
class MenuController extends Controller
{
    public function index(Request $request)
    {

        // プロジェクト一覧表示
        $projects = Project::query()->get();

        return view('menu', ['projects' => $projects,]);
    }
}
