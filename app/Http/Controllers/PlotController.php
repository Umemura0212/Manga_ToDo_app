<?php

namespace App\Http\Controllers;

use App\Models\Plot;
use App\Models\Project;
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
        foreach ($status as $num => $str) {
            ${"plots" . $num} = Plot::query()
                ->where("status", "=", $num)
                ->get();
        }
        return view('plot', [
            'project' => $project,
            'status' => $status,
            'plots0' => $plots0,
            'plots1' => $plots1,
            'plots2' => $plots2,
            'plots3' => $plots3,
            'plots4' => $plots4,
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
}
