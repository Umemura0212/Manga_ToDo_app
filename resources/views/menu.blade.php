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
                <div class="content-end text-xl">
                    <a href="?ym={{ $prev }}" class="underline">← 前月</a>
                    /<a href="?ym={{ $tomon }}" class="underline">リセット</a>/
                    <a href="?ym={{ $next }}" class="underline">次月 →</a>
                </div>
            </div>
            <hr>
            <x-calendar.month :weeks="$weeks" :ym="$viewmon" :tasks="$mon_tasks" :projects="$actives->concat($fins)" />

            <hr class="my-1">
            <div class="m-4 text-3xl">期限の近いタスク</div>
            <div class="flex gap-68 m-0 text-2xl mb-2">
                <div class="flex gap-5 m-0">
                    <div>プロジェクト名 </div>
                    |<div>タスク名 </div>|
                </div>
                <div>期限</div>
            </div>
            @forelse ($tasks as $task)
                @foreach ($actives->concat($fins) as $pro)
                    @if ($pro->id == $task->project_id)
                        <div
                            class="grid gap-7 grid-cols-[120px_minmax(0,1fr)_150px] items-center max-w-3/5 m-0 text-xl">
                            {{ $pro->name }}
                            @php
                                $base = 'rounded text-sm px-2 py-1 mt-1 ';

                                $task_css = [
                                    0 => 'bg-stone-100 hover:bg-stone-300 text-stone-600 border border-stone-400',
                                    1 => 'bg-blue-300 hover:bg-blue-400 text-white',
                                    2 => 'bg-emerald-300 hover:bg-emerald-400 text-white',
                                    3 => 'bg-red-300 hover:bg-red-400 text-white',
                                ];

                                $css = $base . $task_css[$task->status];
                            @endphp
                            <a href="{{ route('tasks.show', ['project' => $pro, 'task' => $task]) }}"
                                class="{{ $css }}">{{ $task->title }}</a>
                            {{ $task->task_limit == null ? '未設定' : $task->task_limit }}
                        </div>
                    @endif
                @endforeach
            @empty
                期限の近いタスクはありません。
            @endforelse
        </x-ui.panel>

        <x-ui.panel>
            <x-ui.h2>プロジェクト一覧</x-ui.h2>
            <a href="{{ route('menu.index', ['tab' => 'active']) }}"
                class="px-4 py-2 text-center text-xl {{ $tab === 'active' ? 'bg-slate-300 text-black font-normal' : 'text-slate-600' }}">未完了</a>
            <a href="{{ route('menu.index', ['tab' => 'fin']) }}"
                class="px-4 py-2 text-center text-xl {{ $tab !== 'active' ? 'bg-slate-300 text-black font-normal' : 'text-slate-600' }}">完了</a>
            <hr class="mt-2">
            @forelse (($tab == 'active'? $actives : $fins) as $pro)
                <a href="{{ route('projects.show', $pro) }}" class="underline underline-offset-3">
                    <x-ui.card class="w-full mb-2 font-mono tracking-wider text-xl">
                        {{ $pro->name }}
                    </x-ui.card>
                </a>
            @empty
                <span class="text-2xl">プロジェクトはありません。</span>
            @endforelse
            <hr class="my-5">
            <form action="{{ route('projects.store') }}" method="POST">
                <div class="text-3xl mb-2">プロジェクト追加</div>
                <x-ui.input type="text" name="name" holder="新規プロジェクト名" len="20" add="required"
                    class="w-4/5"></x-ui.input>
                <x-ui.button type="submit">追加</x-ui.button>
            </form>
        </x-ui.panel>
    </x-ui.grid>
</x-layout>
