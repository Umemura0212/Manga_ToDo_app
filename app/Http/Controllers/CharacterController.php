<?php

namespace App\Http\Controllers;

use App\Models\Character;
use App\Models\Project;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index(Request $request, Project $project)
    {
        $characters = Character::query()
            ->where('project_id', '=', $project->id)
            // ->orderby('is_archive', 'asc')
            ->get();
        return view('character', [
            'project' => $project,
            'characters' => $characters,
        ]);
    }

    // キャラ追加
    public function store(Request $request, Project $project)
    {
        if ($request->file('image') != null) {
            $filename = $request->file('image')->getClientOriginalName();
            $image_path = $request->file('image')->storeAs('images', $filename);
        } else {
            $image_path = null;
        }
        // dump($image_path);
        Character::create([
            'project_id' => $project->id,
            'name' => $request->string('name'),
            'gender' => $request->string('gender'),
            'image_path' => $image_path,
        ]);
        return redirect()->route('characters.index', $project)->with('success', 'キャラクターを追加しました。');
    }

    //キャラ詳細へ
    public function show(Request $request, Project $project, Character $character)
    {
        return view('character_show', ['project' => $project, 'character' => $character,]);
    }

    // キャラ更新
    public function update(Request $request, Project $project, Character $character)
    {
        $image_path = $character->image_path;
        if ($request->file('image') != null) {
            $filename = $request->file('image')->getClientOriginalName();
            $image_path = $request->file('image')->storeAs('images', $filename);
        }
        $character->update([
            'name' => $request->string('name'),
            'gender' => $request->string('gender'),
            'image_path' => $image_path,
            'purpose' => $request->string('purpose'),
            'personality' => $request->string('personality'),
            'is_archive' => $request->input('is_archive') == 1,
        ]);
        return redirect()->route('characters.show', ['project' => $project, 'character' => $character,])->with('success', 'キャラクターを更新しました。');
    }

    // キャラ削除確認
    public function confirm(Request $request, Project $project, Character $character)
    {
        $kinds = 'キャラクター';
        $del_name = $character->name;
        $yes = route('characters.delete', ['project' => $project, 'character' => $character,]);
        $no = route('characters.show', ['project' => $project, 'character' => $character,]);
        // dump($character->name);
        return view('delete_confirm', [
            'project' => $project,
            'character' => $character,
            'kinds' => $kinds,
            'del_name' => $del_name,
            'yes' => $yes,
            'no' => $no,
        ]);
    }

    // キャラ削除
    public function delete(Request $request, Project $project, Character $character)
    {
        // dump($character->name);
        $character->delete();
        return redirect()->route('characters.index', $project)->with('success', 'キャラクターを削除しました。');
    }

    public function archive(Request $request, Project $project, Character $character)
    {
        $archive = (bool)$request->input('is_archive');
        // var_dump($archive);
        $character->update(['is_archive' => $archive]);
        return redirect()->route('characters.index', $project);
    }
}
