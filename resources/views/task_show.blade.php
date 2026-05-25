<x-layout title="タスク詳細">
    <x-ui.panel>
        <div class="flex gap-10">
            <x-ui.h2>タスク詳細</x-ui.h2>
            <div class="text-xl self-center">プロジェクト名：{{ $project->name }}</div>
        </div>
        <hr>
        {{-- 以下タスク詳細フォーム --}}
        <form method="POST" action="{{ route('tasks.update', ['project' => $project, 'task' => $task]) }}">
            @csrf
            @method('PUT')
            <div class="flex gap-10">
                <div class="flex">
                    <div class="text-xl self-center">タスク名：</div>
                    <x-ui.input type="text" name="title" holder="タスク名を入力" len="20" value="{{ $task->title }}"
                        add="required"></x-ui.input>
                </div>
                <div class="flex">
                    <div class="text-xl self-center">期限：</div>
                    <x-ui.input type="date" name="task_limit" value="{{ $task->task_limit }}"
                        class="w-50"></x-ui.input>
                </div>
                <div class="flex">
                    <div class="text-xl self-center">ステータス：</div>
                    <select name="status" class="border">
                        @foreach ($status as $num => $name)
                            <option value="{{ $num }}" @if ($is_over && $num == 3) disabled @endif
                                @if ($num == $task->status) selected @endif>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <x-ui.textarea name="content" holder="タスク詳細" class="w-3/5 my-3 h-40">{{ $task->content }}</x-ui.textarea>
            <br>
            <div class="flex gap-5"> <x-ui.button type="submit">更新</x-ui.button>
                <a href="{{ route('tasks.confirm', ['project' => $project, 'task' => $task]) }}" class="block"><x-ui.a
                        var="button">削除</x-ui.a></a>
            </div>
        </form>
        <hr>
    </x-ui.panel>
    {{-- 戻るはメニューとプロジェクト詳細で分岐したい --}}
    <div class="flex justify-center mt-3">
        <a href="{{ route('projects.show', $project) }}" class="block"><x-ui.a>戻る</x-ui.a></a>
    </div>
</x-layout>
