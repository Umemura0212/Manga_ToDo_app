<x-layout title="プロジェクト詳細">
    <x-ui.h1>プロジェクト詳細</x-ui.h1>
    <hr>
    <x-ui.grid>
        <x-ui.panel>
            {{-- プロジェクトページの更新フォーム --}}
            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')
                <h2 class="text-3xl">プロジェクト名</h2>
                <input type="text" name="name" value="{{ $project->name }}">
                <input type="date" name="project_limit" value="{{ $project->project_limit }}">
                <hr>
                {{-- グラフ表示 --}}
                <h2 class="text-3xl">進捗度グラフ（計：{{ $project->total }}）</h2>
                <p>プロット</p>
                <input type="number" name="plot_progress" min="0" max="100"
                    value="{{ $project->plot_progress }}">
                <p>ネーム</p>
                <input type="number" name="name_progress" min="0" max="100"
                    value="{{ $project->name_progress }}">
                <p>下書き</p>
                <input type="number" name="draft_progress" min="0" max="100"
                    value="{{ $project->draft_progress }}">
                <p>線画</p>
                <input type="number" name="line_progress" min="0" max="100"
                    value="{{ $project->line_progress }}">
                <p>仕上げ</p>
                <input type="number" name="finishing_progress" min="0" max="100"
                    value="{{ $project->finishing_progress }}"><br>
                {{-- プロジェクトメモ --}}
                <hr>
                <h2 class="text-3xl">メモ</h2>
                <textarea name="memo" rows="6" placeholder="メモを記入">{{ $project->memo }}</textarea>
                {{-- 更新 --}}
                <br>
                <div class="flex gap-5 justify-center">
                    <x-ui.button type="submit">更新</x-ui.button>
                    <a href="{{ route('projects.confirm', $project) }}" class="block"><x-ui.a var="button">
                            プロジェクトの削除</x-ui.a></a>
                </div>
            </form>
            <hr>
            <div class="flex gap-5">
                <a href="{{ route('plots.index', $project) }}"><x-ui.a>プロット管理</x-ui.a></a>
                <a href="{{ route('characters.index', $project) }}"><x-ui.a>キャラ管理</x-ui.a></a>
            </div>
        </x-ui.panel>
        <x-ui.panel>
            <x-ui.h2>関連タスク一覧</x-ui.h2>
            <hr>
            <form action="{{ route('projects.show', $project) }}">
                絞り込み
                <select name="status">
                    @foreach ($options as $val => $str)
                        <option value="{{ $val }}" @if ($status == $val) selected @endif>
                            {{ $str }}</option>
                    @endforeach
                </select>
                ソート順
                <select name="sort">
                    <option value="asc">期限が近い順</option>
                    <option value="desc" @if ($sort == 'desc') selected @endif>期限が遠い順</option>
                </select>
                <x-ui.button type="submit">検索</x-ui.button>
            </form>
            @forelse ($tasks as $task)
                @foreach ($options as $val => $str)
                    @if ($val == $task->status)
                        {{ $str }}
                    @endif
                @endforeach/
                <a href="{{ route('tasks.show', ['project' => $project, 'task' => $task]) }}">{{ $task->title }}</a>
                /{{ $task->task_limit == null ? '未設定' : $task->task_limit }}
                <br>
            @empty
                条件に一致したタスクはありません。
            @endforelse
            <hr>
            <a href="{{ route('tasks.create', $project) }}"><x-ui.a>タスク追加</x-ui.a></a>
        </x-ui.panel>
    </x-ui.grid>
    <div class="flex justify-center my-3">
        <a href="{{ route('menu.index') }}" class="block"><x-ui.a>戻る</x-ui.a></a>
    </div>
</x-layout>
