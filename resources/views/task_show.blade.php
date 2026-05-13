<x-layout title="タスク詳細">
    <h1>タスク詳細</h1>
    {{-- 戻るはメニューとプロジェクト詳細で分岐したい --}}
    <a href="{{ route('projects.show', $project) }}">戻る</a>
</x-layout>
