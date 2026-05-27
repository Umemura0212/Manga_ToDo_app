<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;

class ProjectController extends Controller
{
    // プロジェクト詳細
    public function show(Request $request, Project $project)
    {
        // 検索条件準備
        $status = $request->input('status');
        $sort = $request->string('sort');
        if ($status === null) $status = '4';
        if ($sort != 'desc') $sort = 'asc';

        // 検索条件
        $tasks = Task::query()
            ->where('project_id', '=', $project->id)
            ->when(
                $status == 4,
                fn(Builder $query) => $query->where('status', '!=', 2)
            )
            ->when(
                $status != 4,
                fn(Builder $query) => $query->where('status', '=', $status)
            )
            ->orderByRaw('task_limit is null asc')
            ->orderby('task_limit', $sort)
            ->orderby('status', 'asc')
            ->get();
        // 表示用
        $options = [
            0 => '未着手',
            1 => '進行中',
            2 => '完了',
            3 => '期限切れ',
            4 => '未完了すべて',
        ];

        $request->session()->forget('backHome');
        // リターン
        return view('project', [
            'project' => $project,
            'tasks' => $tasks,
            'status' => $status,
            'sort' => $sort,
            'options' => $options,
        ]);
    }
    // プロジェクト更新
    public function update(Request $request, Project $project)
    {
        $project->update($request->all());
        // トータル更新
        $progress = [
            'plot_progress' => 0.1,
            'name_progress' => 0.2,
            'draft_progress' => 0.2,
            'line_progress' => 0.3,
            'finishing_progress' => 0.2,
        ];
        $total = 0;
        foreach ($progress as $column => $val) {
            $total += $project->$column * $val;
        }
        $project->update(['total' => floor($total)]);
        return redirect()->route('projects.show', $project)->with('success', 'プロジェクトを更新しました。');
    }
    // プロジェクト追加
    public function store(Request $request)
    {
        $project = Project::create([
            'name' => $request->string('name'),
            'project_limit' => null,
            'memo' => '',
            'plot_progress' => 0,
            'name_progress' => 0,
            'draft_progress' => 0,
            'line_progress' => 0,
            'finishing_progress' => 0,
            'total' => 0,
            'story' => '',
            'page' => null,
        ]);
        return redirect()->route('menu.index')->with('success', 'プロジェクトを追加しました。');
    }

    //プロジェクト削除確認へ
    public function confirm(Request $request, Project $project)
    {
        $kinds = 'プロジェクト';
        $del_name = $project->name;
        $yes = route('projects.delete', $project);
        $no = route('projects.show', $project);

        return view('delete_confirm', [
            'project' => $project,
            'kinds' => $kinds,
            'del_name' => $del_name,
            'yes' => $yes,
            'no' => $no,
        ]);
    }
    // プロジェクト削除
    public function delete(Request $request, Project $project)
    {
        // dump($character->name);
        $project->delete();
        return redirect()->route('menu.index')->with('success', 'プロジェクトを削除しました。');
    }
}
