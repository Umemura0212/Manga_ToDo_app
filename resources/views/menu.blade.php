{{-- メインメニュー --}}
<x-layout title="メインメニュー">
    <h1>menu</h1>
    <hr>
    <h2>カレンダー</h2>
    <form action="{{ route('menu.index') }}" method="GET">
        <input type="month" name="ym" value="{{ $viewmon }}">
        <input type="submit" value="表示月選択"><br>
    </form>
    <table class="bg-white p-7 rounded-xl shadow-lg m-5">
        <thead>
            <tr>
                <th>日</th>
                <th>月</th>
                <th>火</th>
                <th>水</th>
                <th>木</th>
                <th>金</th>
                <th>土</th>
            </tr>
        </thead>
        <tbody>
            <a href="?ym={{ $prev }}">← 前月</a>
            /<a href="?ym={{ $tomon }}">リセット</a>/
            <a href="?ym={{ $next }}">次月 →</a>
            @foreach ($weeks as $week)
                <tr>
                    @foreach ($week as $day)
                        @if ($day === null)
                            <td></td>
                        @else
                            <td class="bg-white p-7 border shadow-md">
                                <div class="top-1">{{ $day }}</div>
                            </td>
                        @endif
                    @endforeach
            @endforeach
        </tbody>
    </table>
    @forelse ($mon_tasks as $task)
        @foreach ($actives->concat($fins) as $pro)
            @if ($pro->id == $task->project_id)
                {{ $pro->name }}/
                <a href="{{ route('tasks.show', ['project' => $pro, 'task' => $task]) }}">{{ $task->title }}</a>
                /{{ $task->task_limit == null ? '未設定' : $task->task_limit }}
            @endif
        @endforeach
        <br>
    @empty
        この月のタスクはありません。
    @endforelse
    <hr>
    <h2>プロジェクト一覧</h2>
    <a href="{{ route('menu.index', ['tab' => 'active']) }}">未完了</a>
    <a href="{{ route('menu.index', ['tab' => 'fin']) }}">完了</a>
    <hr>
    @forelse (($tab == 'active'? $actives : $fins) as $pro)
        <a href="{{ route('projects.show', $pro) }}">{{ $pro->name }}</a><br>
    @empty
        プロジェクトはありません。
    @endforelse

    <form action="{{ route('projects.store') }}" method="POST">
        <input type="text" name="name" placeholder="新規プロジェクト名" required>
        <input type="submit" value="追加">
    </form>
    <hr>

    <h2>期限の近いタスク</h2>
    @forelse ($tasks as $task)
        @foreach ($actives->concat($fins) as $pro)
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
