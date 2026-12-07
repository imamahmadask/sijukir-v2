<!DOCTYPE html>
<html class="windmill-admin" :class="{ 'dark theme-dark': dark }" x-data="data()" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Login' }} | SIJUKIR</title>

        <link rel="icon" href="{{ asset('img/favicon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

        <!-- Theme Initialization Script (Avoid Flicker & Guarantee Early Load) -->
        <script>
            (function() {
                try {
                    const saved = localStorage.getItem('dark');
                    const isDark = saved !== null ? JSON.parse(saved) : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
                    if (isDark) {
                        document.documentElement.classList.add('dark', 'theme-dark');
                    } else {
                        document.documentElement.classList.remove('dark', 'theme-dark');
                    }
                } catch (e) {}
            })();
        </script>

        <!-- Styles & Scripts via Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased text-gray-700 bg-gray-50 dark:bg-gray-900 dark:text-gray-200 min-h-screen">
        {{ $slot }}

        @stack('scripts')
    </body>
</html>
