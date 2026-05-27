<?php

namespace App\Http\Controllers;

use App\Models\Plot;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PlotController extends Controller
{
    // 一覧表示
    public function index(Request $request, Project $project)
    {
        $status = [
            0 => '起',
            1 => '承',
            2 => '転',
            3 => '結',
            4 => 'ボツ',
        ];
        // プロット一覧取得
        $plots = Plot::query()
            ->where('project_id', '=', $project->id)
            ->get();
        return view('plot', [
            'project' => $project,
            'status' => $status,
            'plots' => $plots,
        ]);
    }

    // 追加処理
    public function store(Request $request, Project $project)
    {
        Plot::create([
            'project_id' => $project->id,
            'title' => $request->string('title'),
            'status' => $request->integer('status'),
            'details' => $request->string('datails'),
        ]);
        return redirect()->route('plots.index', $project)->with('success', 'プロットを追加しました。');
    }

    // プロット画面の一括更新
    public function update(Request $request, Project $project,)
    {
        //プロジェクトテーブルの更新
        $project->update(['story' => $request->string('story'), 'page' => $request->input('page'),]);
        // プロットテーブルの更新
        $plots = $request->input('plot');
        //$plotsは２次元配列　
        // $requestの中身は
        //         array (
        //   '_token' => '2tvpf8gQMGmNc3lerOlLEnlCMYkAx05tL5fswoKS',
        //   '_method' => 'PUT',
        //   'story' => 'なんかすごい話',
        //   'page' => '4',
        //   'plot' =>
        //   array (
        //     1 =>
        //     array (
        //       'status' => '0',
        //       'title' => '人物',
        //       'details' => 'あ',
        //     ),
        //     4 =>
        //     array (
        //       'status' => '0',
        //       'title' => '事件発生',
        //       'details' => '最初',
        //     ),
        //     5 =>
        //     array (
        //       'status' => '0',
        //       'title' => 'ああ',
        //       'details' => NULL,
        //     ),
        //   ),
        // )
        if ($plots != null) {
            foreach ($plots as $key => $val) {
                $plot = Plot::query()
                    ->find($key);
                // Log::debug($plots);
                $plot->update([
                    'title' => $request->input("plot.{$key}.title"),
                    'status' => $request->input("plot.{$key}.status"),
                    'details' => $request->input("plot.{$key}.details"),
                ]);
            }
        }
        return redirect()->route('plots.index', $project)->with('success', '作品情報を更新しました。');
    }

    // 削除確認
    public function confirm(Request $request, Project $project, Plot $plot)
    {
        $kinds = 'プロット';
        $del_name = $plot->title;
        $yes = route('plots.delete', ['project' => $project, 'plot' => $plot,]);
        $no = route('plots.index', ['project' => $project,]);

        return view('delete_confirm', [
            'project' => $project,
            'plot' => $plot,
            'kinds' => $kinds,
            'del_name' => $del_name,
            'yes' => $yes,
            'no' => $no,
        ]);
    }

    // 削除
    public function delete(Request $request, Project $project, Plot $plot)
    {
        $plot->delete();
        return redirect()->route('plots.index', $project)->with('success', 'プロットを削除しました。');
    }
}
