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


<body class="min-h-screen text-slate-900 bg-cyan-100">
    <div class=" mx-auto min-h-screen max-w-auto px-4 py-6 sm:px-6 lg:px-8">
        {{-- ヘッダーは全画面共通です。各 Blade は本文だけを書く形にしています。 --}}
        <header
            class=" mb-6 flex flex-col gap-3 border border-white/70 bg-white/80 px-6 py-5 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.45)] backdrop-blur">
            <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">


                <a href="{{ route('menu.index') }}">マンガ管理ToDoアプリ</a>
            </div>
        </header>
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

        <footer
            class=" mb-6 flex flex-col gap-3 border border-white/70 bg-white/80 px-6 py-5 shadow-[0_24px_80px_-40px_rgba(15,23,42,0.45)] backdrop-blur">
            <p>{{ '@' . 'umemura' }} 2026</p>
        </footer>
    </div>
</body>

</html>
