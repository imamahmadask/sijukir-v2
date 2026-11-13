<!DOCTYPE html>
<html lang="id" x-data="guestLayoutApp()" :class="{ 'dark': dark }">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description"
        content="SIJUKIR (Sistem Informasi Juru Parkir) - Informasi titik lokasi parkir resmi, juru parkir, dan layanan perparkiran Dinas Perhubungan Kota Mataram." />
    <meta name="author" content="UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram" />
    <meta name="robots" content="index, follow" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="canonical" href="{{ url()->current() }}" />

    <title>@yield('title', 'SIJUKIR') · SIJUKIR Kota Mataram</title>

    <link rel="icon" href="{{ asset('img/favicon.png') }}">

    <!-- Early Dark Mode Detection -->
    <script>
        (function() {
            try {
                const saved = localStorage.getItem('dark');
                const isDark = saved !== null ? JSON.parse(saved) : (window.matchMedia && window.matchMedia(
                    '(prefers-color-scheme: dark)').matches);
                if (isDark) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Vite Assets (Tailwind CSS v4 & App JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body
    class="min-h-screen flex flex-col justify-between bg-white font-sans text-slate-700 antialiased selection:bg-blue-600 selection:text-white dark:bg-slate-950 dark:text-slate-300"
    @keydown.escape.window="reportOpen = false; mobileOpen = false; imageModal = false"
    @if (isset($errors) && $errors->any()) x-init="reportOpen = true" @endif
    @if (session('success')) x-init="toast = true; setTimeout(() => toast = false, 5000)" @endif>

    <!-- ============================== NAVBAR ============================== -->
    <header class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
        :class="scrolled ?
            'border-b border-slate-200/70 bg-white/80 backdrop-blur-xl dark:border-slate-800/70 dark:bg-slate-950/80 shadow-xs' :
            'border-b border-slate-200/50 bg-white/70 backdrop-blur dark:border-slate-800/50 dark:bg-slate-950/70'">
        <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="group flex items-center gap-2.5">
                <span
                    class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-tr from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/25 transition-transform group-hover:scale-105">
                    <svg class="size-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M6 3h6.5a5.5 5.5 0 0 1 3.889 9.389A5.474 5.474 0 0 1 12.5 14H9v7H6V3zm3 3v5h3.5a2.5 2.5 0 0 0 0-5H9z"/>
                    </svg>
                </span>
                <div class="flex flex-col">
                    <span
                        class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white leading-none">SIJUKIR</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <div
                class="hidden items-center gap-1 rounded-full border border-slate-200/80 bg-white/60 p-1 text-sm font-medium backdrop-blur md:flex dark:border-slate-800 dark:bg-slate-900/60">
                <a href="{{ url('/#features') }}"
                    class="rounded-full px-4 py-1.5 transition text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Data</a>
                <a href="{{ url('/#panduan') }}"
                    class="rounded-full px-4 py-1.5 transition text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Cara
                    Bayar</a>
                <a href="{{ url('/#achievement') }}"
                    class="rounded-full px-4 py-1.5 transition text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Pencapaian</a>
                <a href="{{ url('/#area') }}"
                    class="rounded-full px-4 py-1.5 transition {{ Route::currentRouteName() == 'detailTitik' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }}">Peta
                    Parkir</a>
                <a href="{{ url('/#about') }}"
                    class="rounded-full px-4 py-1.5 transition text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Tentang</a>
                <a href="{{ route('guestGallery') }}"
                    class="rounded-full px-4 py-1.5 transition {{ Route::currentRouteName() == 'guestGallery' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white' }}">Galeri</a>
            </div>

            <!-- Navbar Actions -->
            <div class="flex items-center gap-2">
                <!-- Theme Toggle Button -->
                <button type="button" @click="toggleDark()" aria-label="Ganti tema"
                    class="flex size-9 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white cursor-pointer">
                    <svg x-show="!dark" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                    </svg>
                    <svg x-show="dark" x-cloak class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                    </svg>
                </button>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/admin/dashboard') }}"
                            class="hidden items-center gap-1.5 rounded-full border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 sm:inline-flex dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="hidden items-center gap-1.5 rounded-full border border-slate-200 px-3.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 sm:inline-flex dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800">
                            Login
                        </a>
                    @endauth
                @endif

                <!-- CTA Lapor -->
                <button type="button" @click="openReport()"
                    class="hidden items-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700 sm:inline-flex dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200 cursor-pointer">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                    </svg>
                    Lapor
                </button>

                <!-- Mobile Menu Button -->
                <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Menu"
                    class="flex size-9 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100 md:hidden dark:text-slate-300 dark:hover:bg-slate-800 cursor-pointer">
                    <svg x-show="!mobileOpen" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Drawer -->
        <div x-show="mobileOpen" x-cloak x-transition.opacity.duration.200ms @click.outside="mobileOpen = false"
            class="mx-4 mb-4 rounded-2xl border border-slate-200 bg-white/95 p-3 shadow-xl backdrop-blur md:hidden dark:border-slate-800 dark:bg-slate-900/95">
            <a href="{{ url('/#features') }}" @click="mobileOpen = false"
                class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">Data</a>
            <a href="{{ url('/#panduan') }}" @click="mobileOpen = false"
                class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">Cara
                Bayar</a>
            <a href="{{ url('/#achievement') }}" @click="mobileOpen = false"
                class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">Pencapaian</a>
            <a href="{{ url('/#area') }}" @click="mobileOpen = false"
                class="block rounded-xl px-4 py-2.5 text-sm font-medium {{ Route::currentRouteName() == 'detailTitik' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}">Peta
                Parkir</a>
            <a href="{{ url('/#about') }}" @click="mobileOpen = false"
                class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">Tentang</a>
            <a href="{{ route('guestGallery') }}" @click="mobileOpen = false"
                class="block rounded-xl px-4 py-2.5 text-sm font-medium {{ Route::currentRouteName() == 'guestGallery' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800' }}">Galeri</a>

            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/admin/dashboard') }}"
                        class="block rounded-xl px-4 py-2.5 text-sm font-medium text-blue-600 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-950/50">Dashboard
                        Admin</a>
                @else
                    <a href="{{ route('login') }}"
                        class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">Login
                        Petugas</a>
                @endauth
            @endif

            <button type="button" @click="openReport(); mobileOpen = false"
                class="mt-2 w-full rounded-xl bg-blue-600 px-4 py-3 text-center text-sm font-semibold text-white shadow-md shadow-blue-600/20 cursor-pointer">
                Laporkan Juru Parkir
            </button>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow pt-16">
        @yield('content')
    </main>

    <!-- Feedback Modal -->
    @include('guest.feedback-modal')

    <!-- Footer -->
    @include('guest.footer')

    <!-- Toast Notification for Submission -->
    <div x-show="toast" x-cloak x-transition
        class="fixed right-4 top-20 z-[80] flex items-center gap-3 rounded-2xl border border-emerald-200 bg-white p-4 pr-5 shadow-xl dark:border-emerald-500/30 dark:bg-slate-900">
        <span class="flex size-8 items-center justify-center rounded-full bg-emerald-500 text-white">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
            </svg>
        </span>
        <div>
            <p class="text-sm font-bold text-slate-900 dark:text-white">Pengaduan terkirim</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">Petugas Dishub akan memverifikasi laporan Anda.</p>
        </div>
    </div>

    @php
        $initialTitik = old('titik', $data->titik_parkir ?? '');
        $initialLokasi = old('lokasi', '');
        if (empty($initialLokasi) && isset($data)) {
            $kel = $data->kelurahan->kelurahan ?? '-';
            $kec = $data->area->Kecamatan ?? '-';
            $initialLokasi = "{$data->lokasi_parkir}, Kelurahan {$kel}, Kecamatan {$kec}";
        }
    @endphp

    <!-- Alpine Root Component for Guest Layout -->
    <script>
        function guestLayoutApp() {
            return {
                dark: document.documentElement.classList.contains('dark'),
                scrolled: false,
                mobileOpen: false,
                reportOpen: false,
                imageModal: false,
                reportTitik: @json($initialTitik),
                reportLokasi: @json($initialLokasi),
                toast: {{ session('success') ? 'true' : 'false' }},
                jenisPengaduan: [
                    'Tarif Parkir Tidak Sesuai',
                    'Pelayanan Jukir Tidak Sesuai',
                    'Lokasi Parkir Belum Terdaftar',
                    'Jukir Tidak Memakai Atribut (Rompi, QR, dll)',
                    'Lainnya'
                ],
                init() {
                    window.addEventListener('scroll', () => {
                        this.scrolled = window.scrollY > 10;
                    }, {
                        passive: true
                    });
                },
                toggleDark() {
                    this.dark = !this.dark;
                    localStorage.setItem('dark', JSON.stringify(this.dark));
                    if (this.dark) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                    window.dispatchEvent(new CustomEvent('theme-changed', {
                        detail: {
                            dark: this.dark
                        }
                    }));
                },
                openReport(titik = null, lokasi = null) {
                    if (titik !== null && titik !== '') this.reportTitik = titik;
                    if (lokasi !== null && lokasi !== '') this.reportLokasi = lokasi;
                    this.reportOpen = true;
                }
            };
        }
    </script>

    @stack('scripts')
</body>

</html>
