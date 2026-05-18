<x-layout title="プロジェクト詳細">
    <h1>プロジェクト詳細</h1>
    <hr>
    {{-- プロジェクトページの更新フォーム --}}
    <form method="POST" action="{{ route('projects.update', $project) }}">
        @csrf
        @method('PUT')
        <h2>プロジェクト名</h2>
        <input type="text" name="name" value="{{ $project->name }}">
        <input type="date" name="project_limit" value="{{ $project->project_limit }}">
        {{-- グラフ表示 --}}
        <h2>進捗度グラフ（計：{{ $project->total }}）</h2>
        <p>プロット</p>
        <input type="number" name="plot_progress" min="0" max="100" value="{{ $project->plot_progress }}">
        <p>ネーム</p>
        <input type="number" name="name_progress" min="0" max="100" value="{{ $project->name_progress }}">
        <p>下書き</p>
        <input type="number" name="draft_progress" min="0" max="100"
            value="{{ $project->draft_progress }}">
        <p>線画</p>
        <input type="number" name="line_progress" min="0" max="100" value="{{ $project->line_progress }}">
        <p>仕上げ</p>
        <input type="number" name="finishing_progress" min="0" max="100"
            value="{{ $project->finishing_progress }}"><br>
        {{-- プロジェクトメモ --}}
        <h2>メモ</h2>
        <textarea name="memo" rows="6" placeholder="メモを記入">{{ $project->memo }}</textarea>
        {{-- 更新 --}}
        <input type="submit" value="更新">
    </form>
    <hr>
    <a href="{{ route('plots.index', $project) }}">プロット管理</a>
    <a href="{{ route('characters.index', $project) }}">キャラ管理</a>
    <hr>
    <h2>関連タスク一覧</h2>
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
        <input type="submit" value="検索">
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
    <hr>
    <a href="{{ route('projects.confirm', $project) }}">プロジェクトの削除</a>
    <a href="{{ route('menu.index') }}">戻る</a>
</x-layout>
