<x-layout title="タスク詳細">
    <h1>タスク詳細</h1>
    <h2>プロジェクト名</h2>
    {{ $project->name }}
    {{-- 以下タスク詳細フォーム --}}
    <form method="POST" action="{{ route('tasks.update', ['project' => $project, 'task' => $task]) }}">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $task->title }}">
        <input type="date" name="task_limit" value="{{ $task->task_limit }}">
        <select name="status">
            @foreach ($status as $num => $name)
                <option value="{{ $num }}" @if ($num == $task->status) selected @endif>
                    {{ $name }}
                </option>
            @endforeach
        </select>
        <textarea name="content" cols="30" rows="10">{{ $task->content }}</textarea>
        <input type="submit" value="更新">
    </form>

    {{-- 戻るはメニューとプロジェクト詳細で分岐したい --}}
    <a href="{{ route('projects.show', $project) }}">戻る</a>
</x-layout>
