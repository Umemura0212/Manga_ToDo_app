<x-layout title="キャラ管理">
    <x-ui.panel>
        <x-ui.h2 class="mb-2">キャラクター一覧</x-ui.h2>
        <hr class="mb-3">
        @forelse ($characters as $character)
            <div class="flex gap-5">
                <input type="checkbox" name="is_archive" value="{{ $character->id }}"
                    data-url="{{ route('characters.archive', ['project' => $project, 'character' => $character]) }}"
                    @checked($character->is_archive) />
                <a href="{{ route('characters.show', ['project' => $project, 'character' => $character]) }}">
                    <x-ui.card>
                        {{ $character->name }}
                    </x-ui.card>
                </a>
            </div>
        @empty
            <p class="mt-5">キャラクターが登録されていません。</p>
        @endforelse
    </x-ui.panel>
    <x-ui.panel class="mt-4">
        <h2 class="text-2xl mb-2">キャラ追加</h2>
        <form action="{{ route('characters.store', $project) }}" method="POST" enctype='multipart/form-data'>
            <input type="file" name="image" class="border rounded">
            <select name="gender" class="border rounded">
                <option value="boy">男</option>
                <option value="girl">女</option>
                <option value="other">その他</option>
            </select>
            <input type="text" name="name" placeholder="キャラクター名" required class="border rounded">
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
