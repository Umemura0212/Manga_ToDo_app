<x-layout title="キャラ詳細">
    <h1>キャラ詳細</h1>
    <img src="{{ asset("storage/$character->image_path") }}" alt="キャラ画像">
    <a href="{{ route('characters.index', $project) }}">戻る</a>
</x-layout>
