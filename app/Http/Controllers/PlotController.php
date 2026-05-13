<?php

namespace App\Http\Controllers;

use App\Models\Plot;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;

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
        return redirect()->route('plots.index', $project);
    }

    // プロット画面の一括更新
    public function update(Request $request, Project $project, EloquentCollection $plots)
    {
        //プロジェクトテーブルの更新
        $project->update(['story' => $request->string('story'), 'page' => $request->integer('page'),]);
        // プロットテーブルの更新
        foreach ($plots as $plot) {
            $plot->update([
                'title' => $request->string("title{$plot->id}"),
                'status' => $request->integer("status{$plot->id}"),
                'details' => $request->string("details{$plot->id}"),
            ]);
        }
        return redirect()->route('plots.index', $project);
    }
}
