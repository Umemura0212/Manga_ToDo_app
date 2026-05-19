<x-layout title="キャラ管理">
    <h1>キャラ管理</h1>
    <hr>
    <h2>キャラクター一覧</h2>
    @foreach ($characters as $character)
        <input type="checkbox" name="is_archive" value="{{ $character->id }}"
            data-url="{{ route('characters.archive', ['project' => $project, 'character' => $character]) }}"
            @checked($character->is_archive) />/

        <a href="{{ route('characters.show', ['project' => $project, 'character' => $character]) }}">
            {{ $character->name }}
        </a>
        <br>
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

            /* post送信する */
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
