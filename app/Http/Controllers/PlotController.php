<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class PlotController extends Controller
{
    public function index(Request $request, Project $project)
    {
        return view('plot', ['project' => $project,]);
    }
}
