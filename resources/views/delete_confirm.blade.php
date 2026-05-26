<x-layout title="削除確認">
    <x-ui.panel>
        <x-ui.h2>{{ $kinds }}の削除確認</x-ui.h2>
        <hr>
        <div class="text-2xl">
            この{{ $kinds }}<br>
            <label class="font-medium">「 {{ $del_name }} 」</label>を削除してもよろしいですか？
        </div>
        <hr>
        <div class="flex">
            <form action="{{ $yes }}" method="POST">
                {{-- @dump($character->name) --}}
                @csrf
                @method('DELETE')
                <x-ui.button type="submit" var="danger">削除する</x-ui.button>
            </form>
            <a href="{{ $no }}"><x-ui.a var="button">キャンセル</x-ui.a></a>
        </div>
    </x-ui.panel>
</x-layout>
