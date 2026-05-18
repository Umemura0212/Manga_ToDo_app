{{-- メインメニュー --}}
<x-layout title="メインメニュー">
    <h1>menu</h1>
    <hr>
    <h2>カレンダー</h2>
    <hr>
    <h2>プロジェクト一覧</h2>
    @foreach ($projects as $pro)
        <a href="{{ route('projects.show', $pro) }}">{{ $pro->name }}</a><br>
    @endforeach

    <form action="{{ route('projects.store') }}" method="POST">
        <input type="text" name="name" placeholder="新規プロジェクト名">
        <input type="submit" value="追加">
    </form>
    <hr>

    <h2>期限の近いタスク</h2>
    @forelse ($tasks as $task)
        @foreach ($projects as $pro)
            @if ($pro->id == $task->project_id)
                {{ $pro->name }}/
                <a href="{{ route('tasks.show', ['project' => $pro, 'task' => $task]) }}">{{ $task->title }}</a>
                /{{ $task->task_limit == null ? '未設定' : $task->task_limit }}
            @endif
        @endforeach
        <br>
    @empty
        期限の近いタスクはありません。
    @endforelse

</x-layout>
