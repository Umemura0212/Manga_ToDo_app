<x-layout title="プロジェクト詳細">
    <h1>プロジェクト詳細</h1>
    <div>
        {{-- プロジェクトページの更新フォーム --}}
        <form action="">
            <input type="text" name="title" value="プロジェクト名">
            <input type="date" name="limit">
            {{-- グラフ表示 --}}
            <h2>進捗度グラフ</h2>
            <p>プロット</p>
            <input type="number" name="plot" min="0" max="100">
            <p>ネーム</p>
            <input type="number" name="name" min="0" max="100">
            <p>下書き</p>
            <input type="number" name="draft" min="0" max="100">
            <p>線画</p>
            <input type="number" name="line" min="0" max="100">
            <p>仕上げ</p>
            <input type="number" name="fin" min="0" max="100">
            {{-- プロジェクトメモ --}}
            <textarea name="memo" id="" cols="30" rows="6"></textarea>
            {{-- 更新 --}}
            <input type="submit" value="更新">
        </form>
    </div>
</x-layout>
