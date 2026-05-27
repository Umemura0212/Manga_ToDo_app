<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // タスク詳細
    public function show(Request $request, Project $project, Task $task)
    {
        $prev = url()->previous();
        // var_dump($back);
        if (strpos($prev, 'http://localhost/?') !== false || $prev === "http://localhost/") {
            $request->session()->put('backHome', $prev);
        }
        $back = $request->session()->get('backHome');
        if ($back == null) {
            $back = "http://localhost/projects/$project->id";
        }

        $status = [
            0 => '未着手',
            1 => '進行中',
            2 => '完了',
            3 => '期限切れ',
        ];
        $is_over = $task->limit < Carbon::today();
        return view('task_show', [
            'project' => $project,
            'task' => $task,
            'status' => $status,
            'is_over' => $is_over,
            'back' => $back,
        ]);
    }
    // タスク更新
    public function update(Request $request, Project $project, Task $task)
    {
        $task->update($request->all());
        // タスク更新
        $limit = $task->task_limit;
        if ($limit != null && $limit < Carbon::today()->subDay(1) && $task->status != 2) {
            $task->update(['status' => 3,]);
        }

        return redirect()->route('tasks.show', ['project' => $project, 'task' => $task,])->with('success', 'タスクを更新しました。');
    }
    // タスク追加ページへ
    public function create(Request $request, Project $project)
    {
        return view('task_create', ['project' => $project,]);
    }
    // タスク追加処理
    public function store(Request $request, Project $project)
    {
        Task::create([
            'project_id' => $project->id,
            'title' => $request->string('title'),
            'task_limit' => $request->date('task_limit'),
            'content' => $request->string('content'),
        ]);
        return redirect()->route('projects.show', $project)->with('success', 'タスクを追加しました。');
    }
    //タスク削除確認へ
    public function confirm(Request $request, Project $project, Task $task)
    {
        $kinds = 'タスク';
        $del_name = $task->title;
        $yes = route('tasks.delete', ['project' => $project, 'task' => $task,]);
        $no = route('tasks.show', ['project' => $project, 'task' => $task,]);
        // dump($character->name);
        return view('delete_confirm', [
            'project' => $project,
            'kinds' => $kinds,
            'del_name' => $del_name,
            'yes' => $yes,
            'no' => $no,
        ]);
    }
    // タスク削除
    public function delete(Request $request, Project $project, Task $task)
    {
        // dump($character->name);
        $task->delete();
        $isHome = $request->session()->get('backHome');
        if ($isHome == null) {
            return redirect()->route('projects.show', $project)->with('success', 'タスクを削除しました。');
        } else {
            return redirect($isHome)->with('success', 'タスクを削除しました。');
        }
    }
}
