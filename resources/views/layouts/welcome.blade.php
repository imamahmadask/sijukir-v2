<!DOCTYPE html>
<html lang="id" x-data="landingApp()" :class="{ 'dark': dark }">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description"
        content="SIJUKIR (Sistem Informasi Juru Parkir) adalah aplikasi pendataan juru parkir, pencatatan capaian retribusi parkir, serta monitoring kepatuhan juru parkir di Kota Mataram." />
    <meta name="author" content="UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{ url()->current() }}" />

    <title>SIJUKIR - Sistem Informasi Juru Parkir Kota Mataram</title>

    <!-- Meta Tag Open Graph -->
    <meta property="og:title" content="SIJUKIR - Sistem Informasi Juru Parkir" />
    <meta property="og:description"
        content="Aplikasi pendataan juru parkir dan pencatatan capaian retribusi parkir di Kota Mataram, serta monitoring kepatuhan juru parkir dalam penyetoran retribusi parkir." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:image" content="{{ asset('assets/img/Mockup1.webp') }}" />
    <meta property="og:image:alt" content="Logo SIJUKIR" />
    <meta property="og:locale" content="id_ID" />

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

    <!-- Google Fonts: Plus Jakarta Sans for Guest Pages -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />

    <!-- Leaflet CSS & FullScreen Plugin -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.fullscreen@3.0.0/Control.FullScreen.css" />

    <!-- Vite Assets (Tailwind CSS v4 & App JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body
    class="bg-white font-sans text-slate-700 antialiased selection:bg-blue-600 selection:text-white dark:bg-slate-950 dark:text-slate-300"
    @keydown.escape.window="reportOpen = false; mobileOpen = false"
    @if (isset($errors) && $errors->any()) x-init="reportOpen = true" @endif
    @if (session('success')) x-init="toast = true; setTimeout(() => toast = false, 5000)" @endif>

    <!-- ============================== NAVBAR ============================== -->
    <header class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
        :class="scrolled ?
            'border-b border-slate-200/70 bg-white/80 backdrop-blur-xl dark:border-slate-800/70 dark:bg-slate-950/80 shadow-xs' :
            'border-b border-transparent'">
        <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="#top" class="group flex items-center gap-2.5">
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
                <template x-for="link in links" :key="link.href">
                    <a :href="link.href" x-text="link.label" class="rounded-full px-4 py-1.5 transition"
                        :class="activeSection === link.href.slice(1) ?
                            'bg-slate-900 text-white dark:bg-white dark:text-slate-900' :
                            'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white'"></a>
                </template>
                <a href="{{ route('guestGallery') }}"
                    class="rounded-full px-4 py-1.5 text-slate-600 transition hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Galeri</a>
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
                <button type="button" @click="reportOpen = true"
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
                    <svg x-show="mobileOpen" x-cloak class="size-5" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Drawer -->
        <div x-show="mobileOpen" x-cloak x-transition.opacity.duration.200ms @click.outside="mobileOpen = false"
            class="mx-4 mb-4 rounded-2xl border border-slate-200 bg-white/95 p-3 shadow-xl backdrop-blur md:hidden dark:border-slate-800 dark:bg-slate-900/95">
            <template x-for="link in links" :key="link.href">
                <a :href="link.href" x-text="link.label" @click="mobileOpen = false"
                    class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800"></a>
            </template>
            <a href="{{ route('guestGallery') }}"
                class="block rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">Galeri</a>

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

            <button type="button" @click="reportOpen = true; mobileOpen = false"
                class="mt-2 w-full rounded-xl bg-blue-600 px-4 py-3 text-center text-sm font-semibold text-white shadow-md shadow-blue-600/20 cursor-pointer">Laporkan
                Juru Parkir</button>
        </div>
    </header>

    <!-- Main Content Area -->
    @include('guest.dashboard-guest')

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

    <!-- Leaflet Map JS & Fullscreen Plugin -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.fullscreen@3.0.0/Control.FullScreen.js"></script>

    <!-- Alpine Root Component for Landing Page -->
    <script>
        function landingApp() {
            const rawMonths = @json($monthlyChart ?? []);
            const initialPercentage = {{ (float) ($persentase ?? 0) }};

            return {
                dark: document.documentElement.classList.contains('dark'),
                scrolled: false,
                mobileOpen: false,
                reportOpen: false,
                reportTitik: @json(old('titik', '')),
                reportLokasi: @json(old('lokasi', '')),
                toast: {{ session('success') ? 'true' : 'false' }},
                activeSection: '',
                links: [{
                        href: '#features',
                        label: 'Data'
                    },
                    {
                        href: '#panduan',
                        label: 'Cara Bayar'
                    },
                    {
                        href: '#achievement',
                        label: 'Pencapaian'
                    },
                    {
                        href: '#area',
                        label: 'Peta Parkir'
                    },
                    {
                        href: '#about',
                        label: 'Tentang'
                    },
                ],
                jenisPengaduan: [
                    'Tarif Parkir Tidak Sesuai',
                    'Pelayanan Jukir Tidak Sesuai',
                    'Lokasi Parkir Belum Terdaftar',
                    'Jukir Tidak Memakai Atribut (Rompi, QR, dll)',
                    'Lainnya'
                ],
                months: rawMonths.length ? rawMonths : [{
                        name: 'Januari',
                        total: 0
                    }, {
                        name: 'Februari',
                        total: 0
                    }, {
                        name: 'Maret',
                        total: 0
                    },
                    {
                        name: 'April',
                        total: 0
                    }, {
                        name: 'Mei',
                        total: 0
                    }, {
                        name: 'Juni',
                        total: 0
                    }
                ],
                progress: 0,
                targetPercentage: initialPercentage,
                chartReady: false,

                get maxMonth() {
                    const max = Math.max(...this.months.map(m => m.total));
                    return max > 0 ? max : 1;
                },

                init() {
                    window.addEventListener('scroll', () => {
                        this.scrolled = window.scrollY > 10;
                    }, {
                        passive: true
                    });

                    this.observeReveal();
                    this.observeSections();
                    this.buildQrPattern();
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

                openReport(titik = '', lokasi = '') {
                    this.reportTitik = titik;
                    this.reportLokasi = lokasi;
                    this.reportOpen = true;
                },

                observeReveal() {
                    const io = new IntersectionObserver(entries => {
                        entries.forEach(e => {
                            if (!e.isIntersecting) return;
                            e.target.classList.add('is-visible');
                            e.target.querySelectorAll('[data-count]').forEach(n => this.countUp(n));
                            if (e.target.matches('[data-count]')) this.countUp(e.target);
                            if (e.target.closest('#achievement')) {
                                this.progress = this.targetPercentage;
                                this.chartReady = true;
                            }
                            io.unobserve(e.target);
                        });
                    }, {
                        threshold: 0.15
                    });

                    document.querySelectorAll('.reveal').forEach(el => io.observe(el));
                    document.querySelectorAll('dl [data-count]').forEach(el => io.observe(el));
                },

                observeSections() {
                    const io = new IntersectionObserver(entries => {
                        entries.forEach(e => {
                            if (e.isIntersecting) {
                                this.activeSection = e.target.id;
                            }
                        });
                    }, {
                        rootMargin: '-45% 0px -50% 0px'
                    });

                    this.links.forEach(l => {
                        const s = document.querySelector(l.href);
                        if (s) io.observe(s);
                    });
                },

                countUp(el) {
                    if (el.dataset.done) return;
                    el.dataset.done = 1;
                    const target = parseFloat(el.dataset.count) || 0;
                    const start = performance.now();
                    const dur = 1400;
                    const tick = now => {
                        const p = Math.min((now - start) / dur, 1);
                        const eased = 1 - Math.pow(1 - p, 3);
                        el.textContent = Math.round(target * eased).toLocaleString('id-ID');
                        if (p < 1) requestAnimationFrame(tick);
                    };
                    requestAnimationFrame(tick);
                },

                buildQrPattern() {
                    const el = document.getElementById('hero-qr');
                    if (!el) return;

                    function seeded(seed) {
                        return () => (seed = (seed * 16807) % 2147483647) / 2147483647;
                    }
                    const r = seeded(7);
                    const finder = (x, y) => [
                        [0, 0],
                        [14, 0],
                        [0, 14]
                    ].some(([fx, fy]) => {
                        const dx = x - fx,
                            dy = y - fy;
                        if (dx < 0 || dy < 0 || dx > 6 || dy > 6) return false;
                        return dx === 0 || dy === 0 || dx === 6 || dy === 6 || (dx >= 2 && dx <= 4 && dy >= 2 &&
                            dy <= 4);
                    });
                    const inFinderZone = (x, y) => (x < 8 && y < 8) || (x > 12 && y < 8) || (x < 8 && y > 12);
                    let html = '';
                    for (let y = 0; y < 21; y++) {
                        for (let x = 0; x < 21; x++) {
                            const on = inFinderZone(x, y) ? finder(x, y) : r() > 0.52;
                            html +=
                                `<span class="aspect-square rounded-[1px] ${on ? 'bg-slate-900 dark:bg-white' : ''}"></span>`;
                        }
                    }
                    el.innerHTML = html;
                }
            };
        }
    </script>

    @livewireScripts
    @stack('scripts')
</body>

</html>
