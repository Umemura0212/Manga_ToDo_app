<x-layout title="キャラ管理">
    <x-ui.panel>
        <x-ui.h2 class="mb-2">キャラクター一覧</x-ui.h2>
        <hr class="mb-3">
        <div class="flex text-xl">
            <span>アーカイブ </span>
            <div class="grid gap-9 grid-cols-[150px_60px_minmax(0,1fr)] items-center max-w-full ml-1">
                <span class="ml-9">名前 </span>
                <span>性別</span>
                <span>プロフィール</span>
            </div>
        </div>
        @forelse ($characters as $character)
            <div class="flex gap-7 ml-5">
                {{-- アーカイブチェック --}}
                <input type="checkbox" name="is_archive" value="{{ $character->id }}"
                    data-url="{{ route('characters.archive', ['project' => $project, 'character' => $character]) }}"
                    @checked($character->is_archive) />
                {{-- リンク --}}
                <a href="{{ route('characters.show', ['project' => $project, 'character' => $character]) }}"
                    class="w-3/5 block">
                    <x-ui.card archive="{{ $character->is_archive }}"
                        class="grid gap-7 grid-cols-[200px_75px_minmax(0,1fr)] items-center max-w-full m-0">
                        {{-- 名前 --}}
                        <span class="ml-9 text-xl underline underline-offset-3">{{ $character->name }}</span>
                        @php
                            $css = 'bg-gray-100/50 rounded-full p-2 w-fit';
                            if ($character->gender === '男') {
                                $css = 'bg-blue-300/50 rounded-full p-2 w-fit';
                            } elseif ($character->gender === '女') {
                                $css = 'bg-red-300/50 rounded-full p-2 w-fit';
                            }
                        @endphp
                        {{-- 性別 --}}
                        <span class="{{ $css }}">{{ $character->gender }}</span>
                        {{-- プロフィール --}}
                        @if ($character->personality != null)
                            <span class="bg-slate-100 p-3 rounded"> {{ $character->personality }}</span>
                        @else
                            <span class="text-slate-400 bg-slate-100 p-3 rounded">未設定</span>
                        @endif
                    </x-ui.card>
                </a>
            </div>
        @empty
            <p class="mt-5">キャラクターが登録されていません。</p>
        @endforelse
    </x-ui.panel>
    {{-- キャラ追加 --}}
    <x-ui.panel class="mt-4">
        <h2 class="text-3xl mb-5">キャラ追加</h2>
        <form action="{{ route('characters.store', $project) }}" method="POST" enctype='multipart/form-data'
            class="flex">
            <select name="gender" class="border cursor-pointer border-gray-400">
                <option value="男">男</option>
                <option value="女">女</option>
                <option value="その他">その他</option>
            </select>
            <input type="text" name="name" len="30" placeholder="キャラクター名" required
                class="border px-2 py-2 w-1/5 mr-5">
            <input type="file" name="image"
                class="file:border file:rounded file:bg-gray-100 file:px-3 file:py-2 file:cursor-pointer">
            <x-ui.button type="submit">追加</x-ui.button>
        </form>
    </x-ui.panel>
    <div class="flex justify-center mt-3">
        <a href="{{ route('projects.show', $project) }}" class="block"><x-ui.a>戻る</x-ui.a></a>
    </div>
</x-layout>

<script>
    //チェックボックスすべてループ
    document.querySelectorAll('input[type=checkbox]').forEach(function(element) {

        console.log(element);

        //チェックを変更すると発生するイベントを設置
        element.addEventListener('change', function(click_element) {
            console.log(click_element);
            console.log(element.checked);

            //ここにイベントの内容を記述
            // const form = document.querySelector('form')
            // form.requestSubmit()
            // const archive = element.checked;

            // post送信
            const form = document.createElement('form');
            form.action = element.dataset.url;
            form.method = 'post';

            // 送信データ作成
            // archive値
            const archive = document.createElement('input');
            archive.name = 'is_archive';
            archive.value = element.checked ? 1 : 0;
            form.appendChild(archive);

            document.body.appendChild(form);

            form.submit();
        });
    });
</script>
