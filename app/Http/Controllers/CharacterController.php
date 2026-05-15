<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Project;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $characters = Character::query()
            ->where('project_id', '=', $project->id)
            ->get();
        return view('character', [
            'project' => $project,
            'characters' => $characters,
        ]);
    }

    // キャラ追加
    public function store(Request $request, Project $project)
    {
        Character::create([
            'project_id' => $project->id,
            'name' => $request->string('name'),
            'gender' => $request->string('gender'),
            'image' => $request->file('image'),
        ]);
        return redirect()->route('characters.index', $project);
    }

    //キャラ詳細へ
    public function show(Request $request, Project $project, Character $character)
    {
        return view('character_show', ['project' => $project, 'character' => $character,]);
    }
}
