{{-- メインメニュー --}}
<x-layout title="メインメニュー">
    <x-ui.h1>menu</x-ui.h1>
    <hr>
    <x-ui.grid>
        <x-ui.panel>
            <x-ui.h2>カレンダー</x-ui.h2>
            <form action="{{ route('menu.index') }}" method="GET">
                <input type="month" name="ym" value="{{ $viewmon }}">
                <input type="submit" value="表示月選択"><br>
            </form>
            <a href="?ym={{ $prev }}">← 前月</a>
            /<a href="?ym={{ $tomon }}">リセット</a>/
            <a href="?ym={{ $next }}">次月 →</a>

            <x-calendar.month :weeks="$weeks" :ym="$viewmon" :tasks="$mon_tasks" :projects="$actives->concat($fins)" />

            <hr>
            <h2>期限の近いタスク</h2>
            @forelse ($tasks as $task)
                @foreach ($actives->concat($fins) as $pro)
                    @if ($pro->id == $task->project_id)
                        {{ $pro->name }}/
                        <a
                            href="{{ route('tasks.show', ['project' => $pro, 'task' => $task]) }}">{{ $task->title }}</a>
                        /{{ $task->task_limit == null ? '未設定' : $task->task_limit }}
                    @endif
                @endforeach
                <br>
            @empty
                期限の近いタスクはありません。
            @endforelse
        </x-ui.panel>

        <x-ui.panel>
            <h2>プロジェクト一覧</h2>
            <a href="{{ route('menu.index', ['tab' => 'active']) }}">未完了</a>
            <a href="{{ route('menu.index', ['tab' => 'fin']) }}">完了</a>
            <hr>
            @forelse (($tab == 'active'? $actives : $fins) as $pro)
                <x-ui.card class="w-4/5">
                    <a href="{{ route('projects.show', $pro) }}">{{ $pro->name }}</a><br>
                </x-ui.card>
            @empty
                プロジェクトはありません。
            @endforelse

            <form action="{{ route('projects.store') }}" method="POST">
                <input type="text" name="name" placeholder="新規プロジェクト名" required>
                <input type="submit" value="追加">
            </form>
        </x-ui.panel>
    </x-ui.grid>
</x-layout>
