<x-layout title="プロジェクト詳細">
    <x-ui.grid>
        <x-ui.panel>
            {{-- プロジェクトページの更新フォーム --}}
            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')
                <h2 class="text-4xl mb-2">プロジェクト</h2>
                <div class="flex justify-between mb-2">
                    <div class="flex">
                        <x-ui.input type="text" name="name" holder="プロジェクト名" add="required"
                            value="{{ $project->name }}" len="20" class="text-2xl"></x-ui.input>
                        <x-ui.input type="date" name="project_limit" value="{{ $project->project_limit }}"
                            class="w-50 text-xl"></x-ui.input>
                    </div>
                    <div class="flex">
                        <a href="{{ route('plots.index', $project) }}"><x-ui.a>プロット管理</x-ui.a></a>
                        <a href="{{ route('characters.index', $project) }}"><x-ui.a>キャラ管理</x-ui.a></a>
                    </div>
                </div>
                <hr>
                {{-- グラフ表示 --}}
                <h2 class="text-3xl mt-5">進捗度グラフ（計：{{ $project->total }}）</h2>

                {{-- ModelのstageBreakdown()が、画面表示用の配列を返す。 --}}
                <div class="my-5">
                    @foreach ($project->stageBreakdown() as $stage)
                        <div class="grid gap-2 grid-cols-[75px_150px_minmax(0,1fr)] items-center max-w-4/5">
                            <div class="text-slate-700 text-xl">{{ $stage['label'] }}</div>
                            <div class="flex items-center">
                                <x-ui.input type="number" name="{{ $stage['column'] }}"
                                    value="{{ $stage['progress'] }}" class="text-xl"></x-ui.input>%
                            </div>
                            <div>
                                <div class="h-4 overflow-hidden rounded-full bg-slate-200">
                                    <div class="h-full rounded-full bg-blue-300"
                                        style="width: {{ $stage['progress'] }}%">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                {{-- プロジェクトメモ --}}
                <hr>
                <h2 class="text-3xl my-2">メモ</h2>
                <x-ui.textarea name="memo" holder="メモを記入"
                    class="w-full h-30 text-lg">{{ $project->memo }}</x-ui.textarea>
                {{-- 更新 --}}
                <br>
                <div class="flex gap-5 justify-end">
                    <x-ui.button type="submit">更新</x-ui.button>
                    <a href="{{ route('projects.confirm', $project) }}" class="block"><x-ui.a var="button">
                            プロジェクトの削除</x-ui.a></a>
                </div>
            </form>
        </x-ui.panel>
        <x-ui.panel>
            <div class="flex justify-between">
                <x-ui.h2>関連タスク一覧</x-ui.h2>
                <a href="{{ route('tasks.create', $project) }}"><x-ui.a>タスク追加</x-ui.a></a>
            </div>
            <form action="{{ route('projects.show', $project) }}" class="text-lg">
                絞り込み
                <select name="status" class="border-1">
                    @foreach ($options as $val => $str)
                        <option value="{{ $val }}" @if ($status == $val) selected @endif>
                            {{ $str }}</option>
                    @endforeach
                </select>
                <span class="mx-2">
                    ソート順
                    <select name="sort" class="border-1">
                        <option value="asc">期限が近い順</option>
                        <option value="desc" @if ($sort == 'desc') selected @endif>期限が遠い順</option>
                    </select>
                </span>
                <x-ui.button type="submit">検索</x-ui.button>
            </form>
            <hr class="mb-2">
            <div
                class="text-xl grid gap-7 grid-cols-[80px_minmax(0,1fr)_120px] items-center max-w-full mx-4 font-medium">
                <div>ステータス </div>
                <div>タスク名 </div>
                <div>期限</div>
            </div>
            @forelse ($tasks as $task)
                <a href="{{ route('tasks.show', ['project' => $project, 'task' => $task]) }}">
                    <x-ui.card task="{{ $task->status }}"
                        class="grid gap-7 grid-cols-[80px_minmax(0,1fr)_120px] items-center max-w-full">
                        @foreach ($options as $val => $str)
                            @if ($val == $task->status)
                                {{ $str }}
                            @endif
                        @endforeach
                        <div class="font-medium underline underline-offset-3">{{ $task->title }}</div>
                        <div>{{ $task->task_limit == null ? '未設定' : $task->task_limit }}</div>
                    </x-ui.card>
                </a>
            @empty
                条件に一致したタスクはありません。
            @endforelse
        </x-ui.panel>
    </x-ui.grid>
    <div class="flex justify-center mt-3">
        <a href="{{ route('menu.index') }}" class="block"><x-ui.a>戻る</x-ui.a></a>
    </div>
</x-layout>
