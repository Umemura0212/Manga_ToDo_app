<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index(Request $request, Project $project)
    {
        return view('character', ['project' => $project,]);
    }
}
