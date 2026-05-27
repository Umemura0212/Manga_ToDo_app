<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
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
            // タスク更新
            $limit = $task->task_limit;
            if ($limit != null && $limit < Carbon::today()->subDay(1) && $task->status != 2) {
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
        //カレンダー情報を配列に結合
        $return = array_merge($this->calendar(), [
            'actives' => $actives,
            'fins' => $fins,
            'tasks' => $tasks,
            'tab' => $tab,
        ]);
        return view('menu', $return);
    }

    // カレンダー情報作成メソッド
    protected function calendar()
    {
        //今月の年月を表示
        //もし ym が無かったら 今月を取得
        $ym = request('ym', date('Y-m'));
        $viewmon = $ym;
        // 今月の1日を取得
        $timestamp = strtotime($ym . '-01');
        // 今月１日の曜日を取得
        //intを入れると整数になる。なしだと文字列になる
        $youbi = (int)date('w', $timestamp);
        $startyoubi = (int)date('w', $timestamp);
        //該当月の月末日を取得
        $day_count = date('t', $timestamp);
        //カレンダー作成の準備
        $weeks = [];
        $week  = array_fill(0, $startyoubi, null);
        // array_fill(開始番号, 個数, 入れたい中身);
        // 先月・今月・翌月
        $tomon = date('Y-m');
        //strtotime("時間のずらし方", 基準の時間)やstrtotime("文字の日時")として使う。文字列で認識されている数字をコンピューターが使える数字に変える
        $prev = date('Y-m', strtotime('-1 month', $timestamp));
        $next = date('Y-m', strtotime('+1 month', $timestamp));
        // カレンダー配列作成
        for ($day = 1; $day <= $day_count; $day++, $youbi++) {
            $week[] = $day;
            if (($youbi % 7) == 6) {
                $weeks[] = $week;
                $week = [];
            } elseif (($youbi % 7) > 5) {
                $weeks[] = $week;
                $week = [];
            }
        }
        // empty()は、変数が空（null、0、空文字、false、空配列など）であるかを確認する
        //残っている場合は配列に追加される
        if (!empty($week)) {
            $count = 7 - count($week);
            for ($i = 0; $i < $count; $i++) {
                $week[] = null;
            }
            $weeks[] = $week; // 最後の週
        }

        // 一か月分のタスク
        $day1 = "{$viewmon}-1";
        $day2 = "{$viewmon}-{$day_count}";
        $mon_tasks = Task::query()
            ->whereBetween('task_limit', [$day1, $day2])
            ->get();
        return [
            'weeks' => $weeks,
            'prev' => $prev,
            'next' => $next,
            'tomon' => $tomon,
            'viewmon' => $viewmon,
            'mon_tasks' => $mon_tasks,
        ];
    }
}
