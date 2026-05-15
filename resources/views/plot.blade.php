<x-layout title="プロット管理">
    <h1>プロット管理</h1>
    <form action="{{ route('plots.update', ['project' => $project, 'plots' => $plots]) }}" method="POST">
        @csrf
        @method('PUT')
        {{-- プロジェクトテーブル --}}
        <h2>ストーリー概要</h2>
        <input type="text" name="story" value="{{ $project->story }}">
        <h3>総ページ</h3>
        <input type="number" name="page" min="1" step="1" value="{{ $project->page }}">

        {{-- プロットテーブル --}}
        @foreach ($status as $key => $val)
            <h3>プロット（{{ $val }}）</h3>
            @foreach ($plots as $plot)
                @if ($plot->status == $key)
                    <select name="plot[{{ $plot->id }}][status]">
                        @foreach ($status as $num => $str)
                            <option value="{{ $num }}" @if ($num == $plot->status) selected @endif>
                                {{ $str }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="plot[{{ $plot->id }}][title]" value="{{ $plot->title }}" required>
                    <textarea name="plot[{{ $plot->id }}][details]" cols="30" rows="2">{{ $plot->details }}</textarea>
                    <br>
                @endif
            @endforeach
        @endforeach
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
        <input type="text" name="title" placeholder="プロットの概要を入力" required>
        <textarea name="datails" cols="30" rows="2" placeholder="プロットの詳細（任意）"></textarea>
        <input type="submit" value="プロット追加">
    </form>
    <a href="{{ route('projects.show', $project) }}">戻る</a>
</x-layout>
