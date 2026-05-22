{{-- メインメニュー --}}
<x-layout title="メインメニュー">
    <x-ui.grid>
        <x-ui.panel>
            <div class="flex justify-between content-baseline">
                <x-ui.h2>カレンダー</x-ui.h2>
                <form action="{{ route('menu.index') }}" method="GET" class="content-end">
                    <input type="month" name="ym" value="{{ $viewmon }}" class="text-2xl p-2 hover:border-2">
                    <x-ui.button type="submit">表示月変更</x-ui.button><br>
                </form>
                <div class="content-end">
                    <a href="?ym={{ $prev }}" class="underline">← 前月</a>
                    /<a href="?ym={{ $tomon }}" class="underline">リセット</a>/
                    <a href="?ym={{ $next }}" class="underline">次月 →</a>
                </div>
            </div>
            <hr>
            <x-calendar.month :weeks="$weeks" :ym="$viewmon" :tasks="$mon_tasks" :projects="$actives->concat($fins)" />

            <hr>
            <x-ui.h2>期限の近いタスク</x-ui.h2>
            @forelse ($tasks as $task)
                @foreach ($actives->concat($fins) as $pro)
                    @if ($pro->id == $task->project_id)
                        {{ $pro->name }}/
                        <a href="{{ route('tasks.show', ['project' => $pro, 'task' => $task]) }}"
                            class="underline">{{ $task->title }}</a>
                        /{{ $task->task_limit == null ? '未設定' : $task->task_limit }}
                    @endif
                @endforeach
                <br>
            @empty
                期限の近いタスクはありません。
            @endforelse
        </x-ui.panel>

        <x-ui.panel>
            <x-ui.h2>プロジェクト一覧</x-ui.h2>
            <a href="{{ route('menu.index', ['tab' => 'active']) }}"
                class="px-4 py-2 text-center {{ $tab === 'active' ? 'bg-slate-300 text-black font-normal' : 'text-slate-600' }}">未完了</a>
            <a href="{{ route('menu.index', ['tab' => 'fin']) }}"
                class="px-4 py-2 text-center {{ $tab !== 'active' ? 'bg-slate-300 text-black font-normal' : 'text-slate-600' }}">完了</a>
            <hr class="mt-2">
            @forelse (($tab == 'active'? $actives : $fins) as $pro)
                <a href="{{ route('projects.show', $pro) }}" class="underline">
                    <x-ui.card class="w-4/5">
                        {{ $pro->name }}
                    </x-ui.card>
                </a>
            @empty
                プロジェクトはありません。
            @endforelse
            <hr>
            <form action="{{ route('projects.store') }}" method="POST">
                <div class="text-2xl mb-2">プロジェクト追加</div>
                <x-ui.input type="text" name="name" holder="新規プロジェクト名" len="20" add="required"
                    class="w-4/5"></x-ui.input>
                <x-ui.button type="submit">追加</x-ui.button>
            </form>
        </x-ui.panel>
    </x-ui.grid>
</x-layout>
