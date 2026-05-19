<x-layout title="キャラ詳細">
    <h1>キャラ詳細</h1>
    <hr>
    <img src="{{ asset("storage/$character->image_path") }}" alt="キャラ画像">
    <form action="{{ route('characters.update', ['project' => $project, 'character' => $character]) }}" method="POST"
        enctype='multipart/form-data'>
        @csrf
        @method('PUT')
        <input type="file" name="image">
        <br>
        <input type="text" name="name" value="{{ $character->name }}" required>
        <select name="gender">
            <option value="boy">男</option>
            <option value="girl"@if ($character->gender == 'girl') selected @endif>女</option>
            <option value="other"@if ($character->gender == 'other') selected @endif>その他</option>
        </select>
        <br>
        <textarea name="personality" cols="30" rows="10" placeholder="性格を入力">{{ $character->personality }}</textarea>
        <textarea name="purpose" cols="30" rows="10" placeholder="行動原理や目的を入力">{{ $character->purpose }}</textarea><br>

        <label for="is_archive"><input type="checkbox" name="is_archive" id="is_archive" value="1"
                @checked($character->is_archive)>アーカイブ</label>
        <br>
        <input type="submit" value="更新">
    </form>
    <hr>
    <a href="{{ route('characters.confirm', ['project' => $project, 'character' => $character]) }}">削除</a>
    <hr>
    <a href="{{ route('characters.index', $project) }}">戻る</a>
</x-layout>
