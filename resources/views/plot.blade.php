<x-layout title="プロット管理">
    <x-ui.panel>
        <form action="{{ route('plots.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            {{-- プロジェクトテーブル --}}
            <div class="flex justify-between mb-3">
                <div class="flex gap-10">
                    <x-ui.h2>プロット管理</x-ui.h2>

                    <div class="flex">
                        <div class="text-xl self-center">ストーリー概要：</div>
                        <x-ui.input type="text" name="story" len="50" value="{{ $project->story }}"
                            class="w-120 font-mono"></x-ui.input>
                    </div>
                    <div class="flex">
                        <div class="text-xl self-center">総ページ数：</div>
                        <input type="number" name="page" min="1" step="1" value="{{ $project->page }}"
                            class="border rounded h-fit p-2 border-gray-400 mt-2">
                    </div>
                </div>
                <div><x-ui.button type="submit" class="mt-1 mr-5 px-5 py-3">保存</x-ui.button></div>
            </div>
            {{-- プロットテーブル --}}
            <div class="flex justify-between">
                {{-- 起承転結パネル --}}
                @foreach ($status as $key => $val)
                    <x-ui.panel plots="{{ $key }}" style="width: 19%" class="px-2">
                        <h3 class="text-2xl ml-3">【{{ $val }}】</h3>
                        {{-- 各プロット --}}
                        @forelse ($plots as $plot)
                            @if ($plot->status == $key)
                                <x-ui.card class="my-2 hover:bg-white px-2 py-2 mx-0">
                                    <div class="flex max-w-fit">
                                        {{-- 起承転結ステータス --}}
                                        <select name="plot[{{ $plot->id }}][status]"
                                            class="border cursor-pointer border-gray-400 text-slate-600">
                                            @foreach ($status as $num => $str)
                                                <option value="{{ $num }}"
                                                    @if ($num == $plot->status) selected @endif>
                                                    {{ $str }}</option>
                                            @endforeach
                                        </select>
                                        {{-- プロット見出し --}}
                                        <x-ui.input type="text" name="plot[{{ $plot->id }}][title]"
                                            value="{{ $plot->title }}" add="required" class="font-mono"
                                            len="30"></x-ui.input>
                                        {{-- 削除ボタン --}}
                                        @if ($key === 4)
                                            <a
                                                href="{{ route('plots.confirm', ['project' => $project, 'plot' => $plot]) }}">
                                                <div
                                                    class="py-1 text-center rounded cursor-pointer border-2 bg-red-200/50 text-red-800 hover:bg-red-800/50 hover:text-white px-3 font-medium -translate-y-8 -translate-x-8 scale-75 text-4xl">
                                                    ×</div>
                                            </a>
                                        @endif
                                    </div>
                                    {{-- プロット詳細 --}}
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
        <h2 class="text-2xl mb-3">プロット追加</h2>
        <form action="{{ route('plots.store', $project) }}" method="POST" class="flex">
            <select name="status" class="border h-10 p-2 border-gray-400">
                @foreach ($status as $num => $str)
                    <option value="{{ $num }}">{{ $str }}</option>
                @endforeach
            </select>
            <input type="text" name="title" placeholder="プロットの概要を入力" required len="30"
                class="border w-1/5 h-10 p-2 border-gray-600">
            <x-ui.textarea name="datails" holder="プロットの詳細（任意）"
                class="w-1/3 h-10 p-2 border-gray-600 mx-1"></x-ui.textarea>
            <div><x-ui.button type="submit" class="py-2">プロット追加</x-ui.button></div>
        </form>
    </x-ui.panel>
    <div class="flex justify-center mt-3">
        <a href="{{ route('projects.show', $project) }}" class="block"><x-ui.a>戻る</x-ui.a></a>
    </div>
</x-layout>
