<x-layout title="プロジェクト詳細">
    <h1>プロジェクト詳細</h1>
    <div>
        {{-- プロジェクトページの更新フォーム --}}
        <form method="POST" action="{{ route('projects.update', $project) }}">
            @csrf
            @method('PUT')
            <input type="text" name="title" value="{{ $project->name }}">
            <input type="date" name="limit" value="{{ $project->project_limit }}">
            {{-- グラフ表示 --}}
            <h2>進捗度グラフ</h2>
            <p>プロット</p>
            <input type="number" name="plot" min="0" max="100" value="{{ $project->plot_progress }}">
            <p>ネーム</p>
            <input type="number" name="name" min="0" max="100" value="{{ $project->name_progress }}">
            <p>下書き</p>
            <input type="number" name="draft" min="0" max="100" value="{{ $project->draft_progress }}">
            <p>線画</p>
            <input type="number" name="line" min="0" max="100" value="{{ $project->line_progress }}">
            <p>仕上げ</p>
            <input type="number" name="fin" min="0" max="100"
                value="{{ $project->finishing_progress }}">
            {{-- プロジェクトメモ --}}
            <textarea name="memo" rows="6"></textarea>
            {{-- 更新 --}}
            <input type="submit" value="更新">
        </form>
    </div>
</x-layout>
