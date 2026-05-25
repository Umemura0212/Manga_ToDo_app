<x-layout title="キャラ詳細">
    <x-ui.panel>
        <x-ui.h2>キャラ詳細</x-ui.h2>
        <hr>
        <div class="flex">
            <img src="{{ asset("storage/$character->image_path") }}" alt="キャラ画像">
            <form action="{{ route('characters.update', ['project' => $project, 'character' => $character]) }}"
                method="POST" enctype='multipart/form-data'>
                @csrf
                @method('PUT')
                <div>
                    <input type="file" name="image" class="border rounded"><br>
                    <input type="text" name="name" value="{{ $character->name }}" required class="border rounded">
                    <select name="gender" class="border rounded">
                        <option value="boy">男</option>
                        <option value="girl"@if ($character->gender == 'girl') selected @endif>女</option>
                        <option value="other"@if ($character->gender == 'other') selected @endif>その他</option>
                    </select><br>
                    <textarea name="personality" cols="30" rows="10" placeholder="性格を入力" class="border rounded">{{ $character->personality }}</textarea>
                    <textarea name="purpose" cols="30" rows="10" placeholder="行動原理や目的を入力" class="border rounded">{{ $character->purpose }}</textarea>
                </div>
        </div>
        <hr>
        <div class="flex gap-5">
            <label for="is_archive"><input type="checkbox" name="is_archive" id="is_archive" value="1"
                    @checked($character->is_archive)>アーカイブ</label>
            <x-ui.button type="submit">更新</x-ui.button>
            </form>
            <hr>
            <a href="{{ route('characters.confirm', ['project' => $project, 'character' => $character]) }}"><x-ui.a
                    var="button">削除</x-ui.a>
        </div>
    </x-ui.panel>
    <div class="flex justify-center mt-3">
        <a href="{{ route('characters.index', $project) }}" class="block"><x-ui.a>戻る</x-ui.a></a>
    </div>
</x-layout>
