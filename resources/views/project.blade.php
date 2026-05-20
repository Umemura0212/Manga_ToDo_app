<x-layout title="プロジェクト詳細">
    <x-ui.h1>プロジェクト詳細</x-ui.h1>
    <hr>
    <x-ui.grid>
        <x-ui.panel>
            {{-- プロジェクトページの更新フォーム --}}
            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')
                <h2 class="text-3xl">プロジェクト名</h2>
                <input type="text" name="name" value="{{ $project->name }}">
                <input type="date" name="project_limit" value="{{ $project->project_limit }}">
                <hr>
                {{-- グラフ表示 --}}
                <h2 class="text-3xl">進捗度グラフ（計：{{ $project->total }}）</h2>
                <p>プロット</p>
                <input type="number" name="plot_progress" min="0" max="100"
                    value="{{ $project->plot_progress }}">
                <p>ネーム</p>
                <input type="number" name="name_progress" min="0" max="100"
                    value="{{ $project->name_progress }}">
                <p>下書き</p>
                <input type="number" name="draft_progress" min="0" max="100"
                    value="{{ $project->draft_progress }}">
                <p>線画</p>
                <input type="number" name="line_progress" min="0" max="100"
                    value="{{ $project->line_progress }}">
                <p>仕上げ</p>
                <input type="number" name="finishing_progress" min="0" max="100"
                    value="{{ $project->finishing_progress }}"><br>
                {{-- プロジェクトメモ --}}
                <hr>
                <h2 class="text-3xl">メモ</h2>
                <textarea name="memo" rows="6" placeholder="メモを記入">{{ $project->memo }}</textarea>
                {{-- 更新 --}}
                <x-ui.button type="submit">更新</x-ui.button>
            </form>
            <hr>
            <a href="{{ route('plots.index', $project) }}">プロット管理</a>
            <a href="{{ route('characters.index', $project) }}">キャラ管理</a>
        </x-ui.panel>
        <x-ui.panel>
            <x-ui.h2>関連タスク一覧</x-ui.h2>
            <hr>
            <form action="{{ route('projects.show', $project) }}">
                絞り込み
                <select name="status">
                    @foreach ($options as $val => $str)
                        <option value="{{ $val }}" @if ($status == $val) selected @endif>
                            {{ $str }}</option>
                    @endforeach
                </select>
                ソート順
                <select name="sort">
                    <option value="asc">期限が近い順</option>
                    <option value="desc" @if ($sort == 'desc') selected @endif>期限が遠い順</option>
                </select>
                <x-ui.button type="submit">検索</x-ui.button>
            </form>
            @forelse ($tasks as $task)
                @foreach ($options as $val => $str)
                    @if ($val == $task->status)
                        {{ $str }}
                    @endif
                @endforeach/
                <a href="{{ route('tasks.show', ['project' => $project, 'task' => $task]) }}">{{ $task->title }}</a>
                /{{ $task->task_limit == null ? '未設定' : $task->task_limit }}
                <br>
            @empty
                条件に一致したタスクはありません。
            @endforelse
            <hr>
            <a href="{{ route('tasks.create', $project) }}">タスク追加</a>
        </x-ui.panel>
    </x-ui.grid>
    <x-ui.a> <a href="{{ route('projects.confirm', $project) }}">プロジェクトの削除</a></x-ui.a>
    <x-ui.a><a href="{{ route('menu.index') }}">戻る</a></x-ui.a>


</x-layout>
