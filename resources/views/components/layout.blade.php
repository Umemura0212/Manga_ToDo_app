@props([
    'title' => 'マンガ政制作進捗管理',
])

<!doctype html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
</head>

<body>
    <header></header>
    @if (session('success'))
        {{ $success }}
    @endif
    <main>
        {{ $slot }}
    </main>

    <footer></footer>
</body>

</html>
