{{-- メインメニュー --}}
<x-layout title="メインメニュー">
    <h1>menu</h1>
    <div>
        <h2>カレンダー</h2>
    </div>
    <div>
        <h2>プロジェクト一覧</h2>
        @foreach ($projects as $pro)
            <a href="{{ route('projects.show', $pro) }}">{{ $pro->name }}</a>
        @endforeach

        <form action="{{ route('projects.store') }}" method="POST">
            <input type="text" name="name" placeholder="新規プロジェクト名">
            <input type="submit" value="追加">
        </form>
    </div>
    <div>
        <h2>期限の近いタスク</h2>
    </div>
    <a href=""></a>
</x-layout>
