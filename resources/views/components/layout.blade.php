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


<body class="min-h-screen text-slate-900 bg-gray-100 flex flex-col">
    {{-- ヘッダーは全画面共通。各 Blade は本文だけを書く形。 --}}
    <div class="flex-grow">
        <header class="bg-gradient-to-l from-zinc-300 from-0% to-gray-500 to-100% px-6 py-5 mb-5">
            <a href="{{ route('menu.index') }}" class="text-3xl text-white">マンガ管理ToDoアプリ ／ {{ $title }}</a>
        </header>
        <div class="m-auto min-h-auto max-w-auto px-10">
            @if (session('success'))
                <div class="msg text-xl mb-3 px-4 py-1 rounded bg-stone-200 w-fit text-slate-700">
                    {{ session('success') }}
                </div>
            @endif
            <main>
                {{ $slot }}
            </main>
        </div>
    </div>
    <footer class="bg-gradient-to-l from-zinc-300 from-0% to-gray-500 to-100% px-6 py-5 mt-3">
        <p class="text-white text-center">{{ '@' . 'umemura' }} 2026</p>
    </footer>
</body>

</html>
<script>
    setTimeout(() => {
        const msg = document.querySelector('.msg');
        if (msg) {
            msg.style.opacity = '0';
            msg.style.transition = 'opacity 0.5s';
            setTimeout(() => {
                msg.remove();
            }, 500);
        }
    }, 1000);
</script>
