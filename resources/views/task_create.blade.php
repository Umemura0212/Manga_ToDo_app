<x-layout title="タスク追加">
    <h1>タスク追加</h1>
    <h2>プロジェクト名</h2>
    {{ $project->name }}
    {{-- 以下タスク詳細フォーム --}}
    <form method="POST" action="{{ route('tasks.store', $project) }}">
        <input type="text" name="title" value="">
        <input type="date" name="task_limit" value="">
        <textarea name="content" cols="30" rows="10"></textarea>
        <input type="submit" value="追加">
    </form>
    <a href="{{ route('projects.show', $project) }}">戻る</a>
</x-layout>
