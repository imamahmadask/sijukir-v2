/**
 * PREVIEW ONLY — shared shell (theme, Tailwind theme, navbar, footer, report modal)
 * for the guest sub-page design previews. In the real implementation this becomes
 * layouts/guest-layout.blade.php + Blade partials compiled via @vite.
 */
(function () {
    try {
        const saved = localStorage.getItem('dark');
        const isDark = saved !== null ? JSON.parse(saved) : window.matchMedia('(prefers-color-scheme: dark)').matches;
        document.documentElement.classList.toggle('dark', isDark);
    } catch (e) {}

    const css = `
        @custom-variant dark (&:where(.dark, .dark *));

        @theme {
            --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        @layer base {
            [x-cloak] { display: none !important; }
            html { scroll-behavior: smooth; scroll-padding-top: 6rem; }
            html.dark { color-scheme: dark; }
        }

        @layer components {
            .reveal { @apply opacity-0 translate-y-6 transition duration-700 ease-out; }
            .reveal.is-visible { @apply opacity-100 translate-y-0; }

            .eyebrow {
                @apply inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700
                       dark:border-blue-900/60 dark:bg-blue-950/50 dark:text-blue-300;
            }

            .field {
                @apply block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 placeholder:text-slate-400
                       transition focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/15
                       dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-100 dark:placeholder:text-slate-500;
            }

            .card {
                @apply rounded-3xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900;
            }

            .bg-grid {
                background-image:
                    linear-gradient(to right, rgb(148 163 184 / 0.15) 1px, transparent 1px),
                    linear-gradient(to bottom, rgb(148 163 184 / 0.15) 1px, transparent 1px);
                background-size: 44px 44px;
            }
        }

        .leaflet-container { font-family: var(--font-sans); }
        .leaflet-popup-content-wrapper { @apply rounded-2xl shadow-xl; }
        .dark .leaflet-popup-content-wrapper, .dark .leaflet-popup-tip { @apply bg-slate-900 text-slate-100; }
        .dark .leaflet-bar a { @apply bg-slate-800 text-slate-200 border-slate-700; }
    `;
    document.head.insertAdjacentHTML('beforeend', `<style type="text/tailwindcss">${css}</style>`);
})();

const ICON = {
    sun: 'M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z',
    moon: 'M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z',
    chat: 'M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z',
    bars: 'M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5',
    x: 'M6 18 18 6M6 6l12 12',
    check: 'm4.5 12.75 6 6 9-13.5',
};

const svg = (d, cls = 'size-5', sw = 1.8) =>
    `<svg class="${cls}" fill="none" viewBox="0 0 24 24" stroke-width="${sw}" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="${d}" /></svg>`;

window.Shell = {
    links: [
        { key: 'home', href: 'landing.html', label: 'Beranda' },
        { key: 'area', href: 'landing.html#area', label: 'Peta Parkir' },
        { key: 'achievement', href: 'landing.html#achievement', label: 'Pencapaian' },
        { key: 'gallery', href: 'gallery.html', label: 'Galeri' },
        { key: 'about', href: 'landing.html#about', label: 'Tentang' },
    ],

    /**
     * Render navbar, footer, report modal and toast into their placeholders.
     * @param {{ active?: string, reportLabel?: string }} options
     */
    mount({ active = '', reportLabel = 'Lapor' } = {}) {
        const navLinks = this.links.map(l => `
            <a href="${l.href}" class="rounded-full px-4 py-1.5 transition ${l.key === active
                ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900'
                : 'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white'}">${l.label}</a>`).join('');

        const mobileLinks = this.links.map(l => `
            <a href="${l.href}" class="block rounded-xl px-4 py-3 text-sm font-medium ${l.key === active
                ? 'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-white'
                : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'}">${l.label}</a>`).join('');

        document.getElementById('site-header').outerHTML = `
        <div class="fixed bottom-4 left-4 z-[60] rounded-full bg-amber-400 px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-amber-950 shadow-lg">Design Preview · Data Dummy</div>
        <header class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
                :class="scrolled ? 'border-b border-slate-200/70 bg-white/75 backdrop-blur-xl dark:border-slate-800/70 dark:bg-slate-950/70' : 'border-b border-transparent'">
            <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="landing.html" class="group flex items-center gap-2.5">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-tr from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/25 transition-transform group-hover:scale-105">
                        <span class="text-sm font-black tracking-wider">SJ</span>
                    </span>
                    <span class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white">SIJUKIR</span>
                </a>

                <div class="hidden items-center gap-1 rounded-full border border-slate-200/80 bg-white/60 p-1 text-sm font-medium backdrop-blur md:flex dark:border-slate-800 dark:bg-slate-900/60">${navLinks}</div>

                <div class="flex items-center gap-2">
                    <button type="button" @click="toggleDark()" aria-label="Ganti tema"
                            class="flex size-9 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white">
                        <span x-show="!dark">${svg(ICON.moon)}</span>
                        <span x-show="dark" x-cloak>${svg(ICON.sun)}</span>
                    </button>
                    <button type="button" @click="reportOpen = true"
                            class="hidden items-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700 sm:inline-flex dark:bg-white dark:text-slate-900 dark:hover:bg-slate-200">
                        ${svg(ICON.chat, 'size-4', 2)} ${reportLabel}
                    </button>
                    <button type="button" @click="mobileOpen = !mobileOpen" aria-label="Menu"
                            class="flex size-9 items-center justify-center rounded-full text-slate-600 hover:bg-slate-100 md:hidden dark:text-slate-300 dark:hover:bg-slate-800">
                        <span x-show="!mobileOpen">${svg(ICON.bars, 'size-5', 2)}</span>
                        <span x-show="mobileOpen" x-cloak>${svg(ICON.x, 'size-5', 2)}</span>
                    </button>
                </div>
            </nav>

            <div x-show="mobileOpen" x-cloak x-transition.opacity.duration.200ms @click.outside="mobileOpen = false"
                 class="mx-4 mb-4 rounded-2xl border border-slate-200 bg-white/95 p-2 shadow-xl backdrop-blur md:hidden dark:border-slate-800 dark:bg-slate-900/95">
                ${mobileLinks}
                <button type="button" @click="reportOpen = true; mobileOpen = false"
                        class="mt-1 w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white">${reportLabel}</button>
            </div>
        </header>`;

        document.getElementById('site-footer').outerHTML = `
        <footer class="border-t border-slate-200 dark:border-slate-800">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-12 sm:px-6 md:flex-row md:items-start md:justify-between lg:px-8">
                <div class="max-w-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-tr from-blue-600 to-sky-500 text-white"><span class="text-sm font-black tracking-wider">SJ</span></span>
                        <span class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white">SIJUKIR</span>
                    </div>
                    <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">Powered &amp; designed by UPTD Pengelolaan Perparkiran, Dinas Perhubungan Kota Mataram.</p>
                </div>
                <div class="grid grid-cols-2 gap-10 text-sm">
                    <div>
                        <p class="font-semibold text-slate-900 dark:text-white">Jelajahi</p>
                        <ul class="mt-3 space-y-2 text-slate-500 dark:text-slate-400">
                            <li><a href="landing.html#features" class="hover:text-blue-600">Data</a></li>
                            <li><a href="landing.html#achievement" class="hover:text-blue-600">Pencapaian</a></li>
                            <li><a href="landing.html#area" class="hover:text-blue-600">Peta Parkir</a></li>
                            <li><a href="gallery.html" class="hover:text-blue-600">Galeri</a></li>
                        </ul>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-900 dark:text-white">Tautan</p>
                        <ul class="mt-3 space-y-2 text-slate-500 dark:text-slate-400">
                            <li><a href="https://dishub.mataramkota.go.id/" target="_blank" rel="noopener noreferrer" class="hover:text-blue-600">Dishub Kota Mataram</a></li>
                            <li><a href="privacy.html" class="hover:text-blue-600">Kebijakan Privasi</a></li>
                            <li><a href="/login" class="hover:text-blue-600">Login Petugas</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-200 py-6 text-center text-xs text-slate-500 dark:border-slate-800">&copy; 2026 SIJUKIR · Dinas Perhubungan Kota Mataram</div>
        </footer>`;

        const jenis = ['Tarif Parkir Tidak Sesuai', 'Pelayanan Jukir Tidak Sesuai', 'Lokasi Parkir Belum Terdaftar', 'Jukir Tidak Memakai Atribut', 'Lainnya'];
        const jenisHtml = jenis.map(j => `
            <label class="cursor-pointer">
                <input type="radio" name="jenis" value="${j}" class="peer sr-only" required>
                <span class="inline-block rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition peer-checked:border-blue-600 peer-checked:bg-blue-600 peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-blue-500/20 hover:border-slate-300 dark:border-slate-700 dark:text-slate-300">${j}</span>
            </label>`).join('');

        document.getElementById('site-modal').outerHTML = `
        <div x-show="reportOpen" x-cloak class="fixed inset-0 z-[70] flex items-end justify-center sm:items-center sm:p-4" role="dialog" aria-modal="true">
            <div x-show="reportOpen" x-transition.opacity class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" @click="reportOpen = false"></div>
            <div x-show="reportOpen"
                 x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 translate-y-8"
                 class="relative flex max-h-[92vh] w-full max-w-lg flex-col overflow-hidden rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl dark:bg-slate-900">
                <div class="flex items-start justify-between gap-4 border-b border-slate-200 p-6 dark:border-slate-800">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white">Form Pengaduan</h3>
                        <p class="mt-1 text-sm text-slate-500">Kami menjaga privasi dan kerahasiaan data Anda.</p>
                    </div>
                    <button type="button" @click="reportOpen = false" class="rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800" aria-label="Tutup">${svg(ICON.x, 'size-5', 2)}</button>
                </div>
                <form class="space-y-4 overflow-y-auto p-6" @submit.prevent="reportOpen = false; toast = true; setTimeout(() => toast = false, 3500)">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block"><span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Nama Lengkap</span><input type="text" class="field" placeholder="Nama Anda" required></label>
                        <label class="block"><span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Nomor Telepon/WA</span><input type="tel" class="field" placeholder="08xx xxxx xxxx" required></label>
                    </div>
                    <label class="block"><span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Titik Parkir (Nama Toko/Kantor)</span><input type="text" class="field" x-model="report.titik" placeholder="cth. Mataram Mall" required></label>
                    <label class="block"><span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Lokasi Parkir (Nama Jalan)</span><input type="text" class="field" x-model="report.lokasi" placeholder="cth. Jl. Pejanggik" required></label>
                    <fieldset>
                        <legend class="mb-2 text-xs font-semibold text-slate-700 dark:text-slate-300">Jenis Pengaduan</legend>
                        <div class="flex flex-wrap gap-2">${jenisHtml}</div>
                    </fieldset>
                    <label class="block"><span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Detail Pengaduan</span><textarea rows="4" class="field resize-none" placeholder="Ceritakan kejadian yang Anda alami…" required></textarea></label>
                    <label class="flex gap-3 rounded-2xl bg-slate-50 p-4 text-xs leading-relaxed text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                        <input type="checkbox" required class="mt-0.5 size-4 shrink-0 rounded border-slate-300 accent-blue-600">
                        <span>Saya menyetujui pemrosesan data pribadi (Nama &amp; Nomor Telepon/WA) oleh UPTD Pengelolaan Perparkiran untuk verifikasi dan tindak lanjut pengaduan sesuai <a href="privacy.html" target="_blank" class="font-semibold text-blue-600 underline-offset-2 hover:underline dark:text-blue-400">Kebijakan Privasi</a>.</span>
                    </label>
                    <button type="submit" class="w-full rounded-full bg-blue-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-700">Kirim Pengaduan</button>
                </form>
            </div>
        </div>
        <div x-show="toast" x-cloak x-transition class="fixed right-4 top-20 z-[80] flex items-center gap-3 rounded-2xl border border-emerald-200 bg-white p-4 pr-5 shadow-xl dark:border-emerald-500/30 dark:bg-slate-900">
            <span class="flex size-8 items-center justify-center rounded-full bg-emerald-500 text-white">${svg(ICON.check, 'size-4', 2.5)}</span>
            <div><p class="text-sm font-bold text-slate-900 dark:text-white">Pengaduan terkirim</p><p class="text-xs text-slate-500">Petugas akan menghubungi Anda.</p></div>
        </div>`;
    },
};

/**
 * Base Alpine state shared by every sub-page. Spread it into the page component
 * and call `this.shellInit()` from the page's own init().
 */
window.shellState = function () {
    return {
        dark: document.documentElement.classList.contains('dark'),
        scrolled: false,
        mobileOpen: false,
        reportOpen: false,
        toast: false,
        report: { titik: '', lokasi: '' },

        shellInit() {
            const onScroll = () => this.scrolled = window.scrollY > 10;
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });

            const io = new IntersectionObserver(entries => entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
            }), { threshold: 0.12 });
            document.querySelectorAll('.reveal').forEach(el => io.observe(el));
        },

        toggleDark() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            localStorage.setItem('dark', JSON.stringify(this.dark));
            if (typeof this.onThemeChange === 'function') this.onThemeChange();
        },
    };
};
