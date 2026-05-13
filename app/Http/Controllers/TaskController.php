<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // タスク詳細
    public function show(Request $request, Project $project, Task $task)
    {
        $status = [
            0 => '未着手',
            1 => '進行中',
            2 => '完了',
            3 => '期限切れ',
        ];
        return view('task_show', [
            'project' => $project,
            'task' => $task,
            'status' => $status,
        ]);
    }
    // タスク更新
    public function update(Request $request, Project $project, Task $task)
    {
        $task->update($request->all());
        return redirect()->route('tasks.show', ['project' => $project, 'task' => $task,]);
    }
}
