@props([
    'title' => 'マンガ政制作進捗管理',
])

<!doctype html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css'])
</head>


<body class="min-h-screen text-slate-900 bg-gray-100 to-">
    {{-- ヘッダーは全画面共通です。各 Blade は本文だけを書く形にしています。 --}}
    <header class=" mb-6 flex flex-col bg-gradient-to-l from-zinc-300 from-0% to-gray-500 to-100% px-6 py-5 shadow ">
        <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">


            <a href="{{ route('menu.index') }}" class="text-3xl text-white">マンガ管理ToDoアプリ</a>
        </div>
    </header>
    <div class=" mx-auto min-h-auto max-w-auto px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            {{ $success }}
        @endif
        <main>
            {{ $slot }}
        </main>
        @if (session('status'))
            <div>
                {{ session('status') }}
            </div>
        @endif

    </div>
    <footer class="flex flex-col bg-gradient-to-l from-zinc-300 from-0% to-gray-500 to-100% px-6 py-5">
        <p class="text-white text-center">{{ '@' . 'umemura' }} 2026</p>
    </footer>
</body>

</html>
