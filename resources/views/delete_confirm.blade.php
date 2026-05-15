<x-layout title="">
    <h1>削除確認</h1>
    <hr>
    この{{ $kinds }}<br>
    「{{ $del_name }}」を削除してもよろしいですか？
    <hr>
    <form action="{{ $yes }}">
        <input type="submit" value="削除する">
    </form>
    <a href="{{ $no }}">キャンセル</a>
</x-layout>
