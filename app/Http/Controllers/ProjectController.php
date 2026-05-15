<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\Task;


class ProjectController extends Controller
{
    // プロジェクト詳細
    public function show(Request $request, Project $project)
    {
        $tasks = Task::query()
            ->where('project_id', '=', $project->id)
            ->get();
        return view('project', ['project' => $project, 'tasks' => $tasks]);
    }
    // プロジェクト更新
    public function update(Request $request, Project $project)
    {
        $project->update($request->all());
        return redirect()->route('projects.show', $project);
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
            'story' => '',
            'page' => null,
        ]);
        return redirect()->route('projects.show', $project);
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
        return redirect()->route('menu.index');
    }
}
