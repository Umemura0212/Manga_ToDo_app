<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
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
        // タスク更新
        $all_task = Task::query()
            ->where('status', '!=', '2')
            ->get();
        foreach ($all_task as $task) {
            if ($task->task_limit < Carbon::today()->subDay(1)) {
                $task->update(['status' => 3,]);
            }
        }

        // プロジェクト一覧表示
        $actives = Project::query()
            ->where('total', '!=', '100')
            ->get();
        $fins = Project::query()
            ->where('total', '=', '100')
            ->get();
        // 期限の近いタスク一覧
        $week_ago = Carbon::today()->addDay(7);
        $tasks = Task::query()
            ->where('task_limit', '<', $week_ago)
            ->where('status', '!=', '2')
            ->orderby('task_limit', 'asc')
            ->get();
        // タブ切替
        $tab = $request->string('tab')->toString() ?: 'active';
        return view('menu', [
            'actives' => $actives,
            'fins' => $fins,
            'tasks' => $tasks,
            'tab' => $tab,
        ]);
    }
}
