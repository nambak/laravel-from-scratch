@props([
    'title' => 'Laravel From Scratch',
])
        <!doctype html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<x-nav>
    <main class="container">
        {{ $slot }}
    </main>
</x-nav>
</body>
</html>