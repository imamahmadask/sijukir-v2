<!DOCTYPE html>
<html class="windmill-admin" :class="{ 'dark theme-dark': dark }" x-data="data()" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Dashboard' }} | SIJUKIR</title>

    <link rel="icon" href="{{ asset('img/favicon.png') }}">

    <!-- Fonts (Windmill Inter & Nunito) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- Theme & Sidebar Initialization Script (Avoid Flicker & Guarantee Early Load) -->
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

                const savedSidebar = localStorage.getItem('desktopSidebar');
                if (savedSidebar !== null && JSON.parse(savedSidebar) === false) {
                    document.documentElement.classList.add('desktop-sidebar-collapsed');
                } else {
                    document.documentElement.classList.remove('desktop-sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <style>
        /* Map Styles */
        #map {
            height: 400px;
            width: 100%;
        }

        #map-detail {
            height: 500px;
            width: 100%;
        }
    </style>
</head>

<body class="antialiased text-gray-700 bg-gray-50 dark:bg-gray-900 dark:text-gray-200">
    <div class="flex h-screen bg-gray-50 dark:bg-gray-900" :class="{ 'overflow-hidden': isSideMenuOpen }">
        @include('layouts.menu')
        @include('layouts.mobile-menu')

        <div class="flex flex-col flex-1 w-full min-w-0">
            @include('layouts.navigation-dropdown')
            <main class="h-full pb-16 overflow-y-auto overflow-x-hidden">
                <div class="container px-4 sm:px-6 pt-4 sm:pt-6 mx-auto w-full min-w-0">
                    {{ $slot }}
                </div>
            </main>
        </div>

        <livewire:global-search />

        @stack('modals')

        <x-toast-notification />

        @livewireScripts

        @stack('scripts')
    </div>
</body>

</html>
