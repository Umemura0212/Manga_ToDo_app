<x-layout title="タスク追加">
    <h1>タスク追加</h1>
    <hr>
    <h2>プロジェクト名</h2>
    {{ $project->name }}
    <hr>
    {{-- 以下タスク詳細フォーム --}}
    <form method="POST" action="{{ route('tasks.store', $project) }}">
        <input type="text" name="title" value="" placeholder="タスク名を入力" required>
        <input type="date" name="task_limit" value="">
        <br>
        <textarea name="content" cols="30" rows="10" placeholder="詳細を入力"></textarea>
        <br>
        <input type="submit" value="追加">
    </form>
    <hr>
    <a href="{{ route('projects.show', $project) }}">戻る</a>
</x-layout>
