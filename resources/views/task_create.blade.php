<x-layout title="タスク追加">
    <x-ui.panel>
        <div class="flex gap-10">
            <x-ui.h2>タスク追加</x-ui.h2>
            <div class="text-xl self-center">プロジェクト名：{{ $project->name }}</div>
        </div>
        <hr>
        {{-- 以下タスク詳細フォーム --}}
        <form method="POST" action="{{ route('tasks.store', $project) }}">
            <div class="flex my-3">
                <div class="flex">
                    <div class="text-xl self-center">タスク名：</div>
                    <x-ui.input type="text" name="title" holder="タスク名を入力" len="20" add="required"></x-ui.input>
                </div>
                <div class="flex">
                    <div class="text-xl self-center">期限：</div>
                    <x-ui.input type="date" name="task_limit"></x-ui.input>
                </div>
            </div>
            <x-ui.textarea name="content" holder="詳細を入力" class="w-3/5 my-2 h-40"></x-ui.textarea>
            <br>
            <x-ui.button type="submit">追加</x-ui.button>
        </form>
    </x-ui.panel>
    <div class="flex justify-center mt-3">
        <a href="{{ route('projects.show', $project) }}" class="block"><x-ui.a>戻る</x-ui.a></a>
    </div>
</x-layout>
