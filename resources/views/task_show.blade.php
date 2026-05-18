<x-layout title="タスク詳細">
    <h1>タスク詳細</h1>
    <hr>
    <h2>プロジェクト名</h2>
    {{ $project->name }}
    <hr>
    {{-- 以下タスク詳細フォーム --}}
    <form method="POST" action="{{ route('tasks.update', ['project' => $project, 'task' => $task]) }}">
        @csrf
        @method('PUT')
        <h2>タスク名</h2>
        <input type="text" name="title" value="{{ $task->title }}" required>
        <input type="date" name="task_limit" value="{{ $task->task_limit }}">
        <select name="status">
            @foreach ($status as $num => $name)
                <option value="{{ $num }}" @if ($is_over && $num == 3) disabled @endif
                    @if ($num == $task->status) selected @endif>
                    {{ $name }}
                </option>
            @endforeach
        </select>
        <br>
        <textarea name="content" cols="30" rows="10">{{ $task->content }}</textarea>
        <br>
        <input type="submit" value="更新">
    </form>
    <hr>
    <a href="{{ route('tasks.confirm', ['project' => $project, 'task' => $task]) }}">削除</a>
    <hr>
    {{-- 戻るはメニューとプロジェクト詳細で分岐したい --}}
    <a href="{{ route('projects.show', $project) }}">戻る</a>
</x-layout>
