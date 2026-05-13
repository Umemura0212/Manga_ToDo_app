<x-layout title="プロット管理">
    <h1>プロット管理</h1>
    <form action="">
        {{-- プロジェクトテーブル --}}
        <h2>ストーリー概要</h2>
        <input type="text" name="story" value="{{ $project->story }}">
        <h3>総ページ</h3>
        <input type="number" name="page" min="1" step="1" value="{{ $project->page }}">
        {{-- プロットテーブル --}}
        <h3>プロット（起）</h3>
        <h3>プロット（承）</h3>
        <h3>プロット（転）</h3>
        <h3>プロット（結）</h3>
        <h3>没プロット</h3>
        <input type="submit" value="保存">
    </form>
    {{-- プロット追加 --}}
    <hr>
    <h2>プロット追加</h2>
    <form action="{{ route('plots.store', $project) }}" method="POST">
        <select name="status">
            @foreach ($status as $num => $str)
                <option value="{{ $num }}">{{ $str }}</option>
            @endforeach
        </select>
        <input type="text" name="title" placeholder="プロットの概要を入力">
        <textarea name="datails" cols="30" rows="10" placeholder="プロットの詳細（任意）"></textarea>
        <input type="submit" value="プロット追加">
    </form>
    <a href="{{ route('projects.show', $project) }}">戻る</a>
</x-layout>
