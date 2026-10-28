<!-- ============================== FOOTER ============================== -->
<footer class="border-t border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-950">
    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-12 sm:px-6 md:flex-row md:items-start md:justify-between lg:px-8">
        <div class="max-w-sm">
            <div class="flex items-center gap-2.5">
                <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-tr from-blue-600 to-sky-500 text-white shadow-md shadow-blue-500/20">
                    <svg class="size-5 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M6 3h6.5a5.5 5.5 0 0 1 3.889 9.389A5.474 5.474 0 0 1 12.5 14H9v7H6V3zm3 3v5h3.5a2.5 2.5 0 0 0 0-5H9z"/>
                    </svg>
                </span>
                <div class="flex flex-col">
                    <span class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white leading-none">SIJUKIR</span>
                    <span class="text-[10px] font-medium text-slate-500 dark:text-slate-400">Kota Mataram</span>
                </div>
            </div>
            <p class="mt-4 text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                Sistem Informasi Juru Parkir Kota Mataram. Dikembangkan dan dikelola oleh UPTD Pengelolaan Perparkiran, Dinas Perhubungan Kota Mataram.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-10 text-sm">
            <div>
                <p class="font-semibold text-slate-900 dark:text-white">Jelajahi</p>
                <ul class="mt-3 space-y-2 text-slate-500 dark:text-slate-400">
                    <li><a href="{{ url('/#features') }}" class="transition hover:text-blue-600 dark:hover:text-blue-400">Data Statistik</a></li>
                    <li><a href="{{ url('/#panduan') }}" class="transition hover:text-blue-600 dark:hover:text-blue-400">Panduan Bayar</a></li>
                    <li><a href="{{ url('/#achievement') }}" class="transition hover:text-blue-600 dark:hover:text-blue-400">Pencapaian PAD</a></li>
                    <li><a href="{{ url('/#area') }}" class="transition hover:text-blue-600 dark:hover:text-blue-400">Peta Titik Parkir</a></li>
                    <li><a href="{{ route('guestGallery') }}" class="transition hover:text-blue-600 dark:hover:text-blue-400">Galeri Kegiatan</a></li>
                </ul>
            </div>
            <div>
                <p class="font-semibold text-slate-900 dark:text-white">Tautan Terkait</p>
                <ul class="mt-3 space-y-2 text-slate-500 dark:text-slate-400">
                    <li><a href="https://dishub.mataramkota.go.id/" target="_blank" rel="noopener noreferrer" class="transition hover:text-blue-600 dark:hover:text-blue-400">Dishub Kota Mataram</a></li>
                    <li><a href="{{ route('privacy.policy') }}" class="transition hover:text-blue-600 dark:hover:text-blue-400">Kebijakan Privasi</a></li>
                    @if (Route::has('login'))
                        @auth
                            <li><a href="{{ url('/admin/dashboard') }}" class="transition hover:text-blue-600 dark:hover:text-blue-400">Dashboard Petugas</a></li>
                        @else
                            <li><a href="{{ route('login') }}" class="transition hover:text-blue-600 dark:hover:text-blue-400">Login Petugas</a></li>
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </div>
    <div class="border-t border-slate-100 py-6 text-center text-xs text-slate-400 dark:border-slate-800/80 dark:text-slate-500">
        &copy; {{ date('Y') }} SIJUKIR · UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram. Hak Cipta Dilindungi.
    </div>
</footer>
