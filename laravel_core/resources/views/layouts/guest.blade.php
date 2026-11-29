<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Easily Travel Fly') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-900 antialiased relative">

    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none flex items-center justify-center bg-slate-900">
        <video autoplay loop muted playsinline preload="auto"
            class="absolute w-[100vh] h-[100vw] max-w-none object-cover rotate-280 transform origin-center scale-150 md:scale-110">
            <source src="{{ asset('videos/vid.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="absolute inset-0 bg-black/40 backdrop-brightness-95"></div>
    </div>

    <div class="relative z-10 w-full h-screen flex flex-col justify-center items-center px-4 overflow-y-auto">
        {{ $slot }}
    </div>

    <script>
        // Render otomatis ikon lucide di halaman login/register
        lucide.createIcons();
    </script>
</body>
</html>