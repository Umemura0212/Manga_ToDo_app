<x-layout title="キャラ詳細">
    <x-ui.panel>
        <x-ui.h2 class="mb-2">キャラ詳細@if ($character->is_archive)
                ：<span class="text-2xl bg-stone-200 rounded-full px-3 py-1">アーカイブ中</span>
            @endif
        </x-ui.h2>
        <hr class="my-2">
        <form action="{{ route('characters.update', ['project' => $project, 'character' => $character]) }}" method="POST"
            enctype='multipart/form-data'>
            @csrf
            @method('PUT')
            <div class="flex justify-between">
                <div class="mx-10 w-3/5">
                    <div class="flex my-5">
                        <div class="text-xl self-center">キャラ名：</div>
                        <x-ui.input type="text" name="name" value="{{ $character->name }}" add="required"
                            holder="キャラ名" len="30" class="text-2xl"></x-ui.input>
                        <div class="text-xl self-center">性別：</div>
                        <select name="gender" class="border cursor-pointer border-gray-400 rounded">
                            <option value="男">男</option>
                            <option value="女" @if ($character->gender == '女') selected @endif>女</option>
                            <option value="その他" @if ($character->gender == 'その他') selected @endif>その他</option>
                        </select>
                    </div>
                    <div class="flex gap-3 mb-5">
                        <div class="text-xl self-center w-full">プロフィール：
                            <x-ui.textarea name="personality" holder="属性や性格を入力"
                                class="w-full h-60">{{ $character->personality }}</x-ui.textarea>
                        </div>
                        <div class="text-xl self-center w-full">行動原理：
                            <x-ui.textarea name="purpose" holder="行動原理や目的を入力"
                                class="w-full h-60">{{ $character->purpose }}</x-ui.textarea>
                        </div>
                    </div>
                    <label for="is_archive" class="font-mono text-lg cursor-pointer"><input type="checkbox"
                            name="is_archive" id="is_archive" value="1"
                            @checked($character->is_archive)>アーカイブする</label>
                </div>
                <div class="mr-10 w-2/5 h-3/4">
                    @if ($character->image_path !== null)
                        <img src="{{ asset("storage/$character->image_path") }}" alt="キャラ画像"
                            class="border border-gray-400 object-contain max-h-[60vh]">
                    @else
                        画像は登録されていません。<br>
                    @endif
                    <input type="file" name="image"
                        class="file:border file:rounded file:bg-gray-100 file:px-2 file:cursor-pointer">
                </div>
            </div>
            <hr class="my-3">
            <div class="flex gap-5">
                <x-ui.button type="submit">更新</x-ui.button>
                <a href="{{ route('characters.confirm', ['project' => $project, 'character' => $character]) }}"><x-ui.a
                        var="button">削除</x-ui.a>
            </div>
        </form>
    </x-ui.panel>
    <div class="flex justify-center mt-3">
        <a href="{{ route('characters.index', $project) }}" class="block"><x-ui.a>戻る</x-ui.a></a>
    </div>
</x-layout>
