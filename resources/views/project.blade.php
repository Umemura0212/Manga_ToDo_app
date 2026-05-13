<x-layout title="プロジェクト詳細">
    <h1>プロジェクト詳細</h1>
    <div>
        {{-- プロジェクトページの更新フォーム --}}
        <form method="POST" action="{{ route('projects.update', $project) }}">
            @csrf
            @method('PUT')
            <input type="text" name="name" value="{{ $project->name }}">
            <input type="date" name="project_limit" value="{{ $project->project_limit }}">
            {{-- グラフ表示 --}}
            <h2>進捗度グラフ</h2>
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
                value="{{ $project->finishing_progress }}">
            {{-- プロジェクトメモ --}}
            <textarea name="memo" rows="6">{{ $project->memo }}</textarea>
            {{-- 更新 --}}
            <input type="submit" value="更新">
        </form>
    </div>
    <a href="{{ route('plots.index', $project) }}">プロット管理</a>
    <a href="{{ route('characters.index', $project) }}">キャラ管理</a>
    <h2>関連タスク一覧</h2>
    @foreach ($tasks as $task)
        <a href="{{ route('tasks.show', ['project' => $project, 'task' => $task]) }}">{{ $task->title }}</a>
    @endforeach
    <a href="{{ route('tasks.create', $project) }}">タスク追加</a>
    <a href="{{ route('menu.index') }}">戻る</a>
</x-layout>
