<x-layout title="キャラ管理">
    <h1>キャラ管理</h1>
    <hr>
    <h2>キャラクター一覧</h2>
    @foreach ($characters as $character)
        <a href="{{ route('characters.show', ['project' => $project, 'character' => $character]) }}">
            {{ $character->name }}</a>
    @endforeach
    <hr>
    <h2>キャラ追加</h2>
    <form action="{{ route('characters.store', $project) }}" method="POST" enctype='multipart/form-data'>
        <input type="file" name="image">
        <select name="gender">
            <option value="boy">男</option>
            <option value="girl">女</option>
            <option value="other">その他</option>
        </select>
        <input type="text" name="name" placeholder="キャラクター名" required>
        <input type="submit" value="追加">
    </form>
    <hr>
    <a href="{{ route('projects.show', $project) }}">戻る</a>
</x-layout>
