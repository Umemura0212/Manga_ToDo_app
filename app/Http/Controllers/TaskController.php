<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // プロジェクト詳細
    public function show(Request $request, Project $project, Task $task)
    {
        return view('task_show', ['project' => $project, 'task' => $task,]);
    }
}
