<x-layout title="プロット管理">
    <x-ui.panel>
        <form action="{{ route('plots.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            {{-- プロジェクトテーブル --}}
            <div class="flex justify-between">
                <div class="flex gap-10">
                    <x-ui.h2>プロット管理</x-ui.h2>

                    <div class="flex">
                        <div class="text-xl self-center">ストーリー概要：</div>
                        <x-ui.input type="text" name="story" value="{{ $project->story }}"
                            class="w-120"></x-ui.input>
                    </div>
                    <div class="flex">
                        <div class="text-xl self-center">総ページ数：</div>
                        <input type="number" name="page" min="1" step="1" value="{{ $project->page }}"
                            class="border rounded">
                    </div>
                </div>
                <x-ui.button type="submit">保存</x-ui.button>
            </div>
            <hr class="my-5">
            {{-- プロットテーブル --}}
            <div class="flex justify-between">
                @foreach ($status as $key => $val)
                    <x-ui.panel plots="{{ $key }}" style="width: 19%">
                        <h3 class="text-2xl">プロット（{{ $val }}）</h3>
                        <hr>
                        @forelse ($plots as $plot)
                            @if ($plot->status == $key)
                                <x-ui.card>
                                    <div class="flex">
                                        <select name="plot[{{ $plot->id }}][status]"
                                            class="border rounded cursor-pointer">
                                            @foreach ($status as $num => $str)
                                                <option value="{{ $num }}"
                                                    @if ($num == $plot->status) selected @endif>
                                                    {{ $str }}</option>
                                            @endforeach
                                        </select>
                                        <x-ui.input type="text" name="plot[{{ $plot->id }}][title]"
                                            value="{{ $plot->title }}" add="required"></x-ui.input>
                                    </div>
                                    <x-ui.textarea name="plot[{{ $plot->id }}][details]" holder="詳細"
                                        class="w-full">{{ $plot->details }}</x-ui.textarea>
                                </x-ui.card>
                            @endif
                        @empty
                            登録プロットはありません。
                        @endforelse
                    </x-ui.panel>
                    @if ($key !== 4 && $key !== 3)
                        <div class="text-2xl font-black self-center text-slate-400"> ➡ </div>
                    @endif
                @endforeach
            </div>
        </form>
    </x-ui.panel>
    {{-- プロット追加 --}}
    <x-ui.panel class="mt-5">
        <h2 class="text-2xl">プロット追加</h2>
        <hr>
        <form action="{{ route('plots.store', $project) }}" method="POST">
            <select name="status" class="border">
                @foreach ($status as $num => $str)
                    <option value="{{ $num }}">{{ $str }}</option>
                @endforeach
            </select>
            <input type="text" name="title" placeholder="プロットの概要を入力" required class="border">
            <textarea name="datails" cols="30" rows="2" placeholder="プロットの詳細（任意）" class="border"></textarea>
            <x-ui.button type="submit">プロット追加</x-ui.button>
        </form>
    </x-ui.panel>
    <div class="flex justify-center my-3">
        <a href="{{ route('projects.show', $project) }}" class="block"><x-ui.a>戻る</x-ui.a></a>
    </div>
</x-layout>
