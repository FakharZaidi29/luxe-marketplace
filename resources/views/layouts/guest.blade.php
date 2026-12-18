<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Luxe Marketplace') }}</title>

        <script>
            if (localStorage.getItem('theme') === 'dark' ||
                (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        </script>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#faf8f5] dark:bg-neutral-950 text-neutral-900 dark:text-neutral-100 transition-colors">
        <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10">

            <a href="{{ route('home') }}" class="font-serif text-4xl tracking-wide font-semibold text-neutral-900 dark:text-white mb-8">
                LUXE
            </a>

            <div class="w-full sm:max-w-md bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 shadow-sm px-8 py-10">
                {{ $slot }}
            </div>

            <a href="{{ route('home') }}" class="mt-6 text-xs tracking-widest uppercase text-neutral-400 dark:text-neutral-500 hover:text-gold-600 dark:hover:text-gold-400 transition-colors">
                &larr; Back to the store
            </a>
        </div>
    </body>
</html>
