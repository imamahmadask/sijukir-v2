<div class="space-y-6">
    @php
        $d = $dashboard ?? $this->dashboard;
        $t = $this->tahun;
    @endphp

    <!-- 4. POTENSI TOTAL (Harian, Bulanan, Tahunan, Potensi - Pendapatan) -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                Potensi Total
            </h3>
            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                Akumulasi Jukir Aktif TA {{ $t }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Potensi Harian -->
            <x-card class="p-4 transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Potensi Harian</span>
                    <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight">
                        Rp. {{ number_format($d['potensiHarian']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Akumulasi Potensi PKH per hari
                    </p>
                </div>
            </x-card>

            <!-- Potensi Bulanan -->
            <x-card class="p-4 transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Potensi Bulanan</span>
                    <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.253M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight">
                        Rp. {{ number_format($d['potensiBulanan']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Estimasi 30 hari operasional
                    </p>
                </div>
            </x-card>

            <!-- Potensi Tahunan -->
            <x-card class="p-4 transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Potensi Tahunan</span>
                    <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight">
                        Rp. {{ number_format($d['potensiTahunan']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Target potensi retribusi {{ $t }}
                    </p>
                </div>
            </x-card>

            <!-- Potensi - Pendapatan -->
            @php
                $gapPotensi = $d['potensiTidakMasuk'];
                $isDefisit = $gapPotensi < 0;
            @endphp
            <x-card class="p-4 transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Potensi - Pendapatan</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40">
                        {{ $isDefisit ? 'Selisih' : 'Surplus' }}
                    </span>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-extrabold {{ $isDefisit ? 'text-slate-900 dark:text-white' : 'text-emerald-600 dark:text-emerald-400' }} font-mono-num tracking-tight">
                        Rp. {{ number_format($gapPotensi) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Realisasi terhadap target potensi
                    </p>
                </div>
            </x-card>
        </div>
    </div>

    <!-- 5. POTENSI PER KATEGORI (Clean Modern Grouping) -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                Potensi Berdasarkan Kategori
            </h3>
            <span class="text-xs text-slate-500 dark:text-slate-400">
                Potensi Tahunan: <b class="text-slate-800 dark:text-slate-200 font-mono-num">Rp. {{ number_format($d['potensiTahunan']) }}</b>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- TJU (Tepi Jalan Umum) -->
            <x-card class="p-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">TJU (Tepi Jalan Umum)</span>
                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40 font-mono-num">
                        {{ number_format($d['potensiTJU_Persen'] ?? 0, 1) }}%
                    </span>
                </div>
                <div class="mt-2 text-lg font-bold text-slate-900 dark:text-white font-mono-num">
                    Rp. {{ number_format($d['potensiTJU_Tahunan'] ?? 0) }}
                </div>
                <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-[10px] block">Potensi Harian</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">
                            Rp. {{ number_format($d['potensiTJU_Harian'] ?? 0) }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-[10px] block">Potensi Bulanan</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">
                            Rp. {{ number_format($d['potensiTJU_Bulanan'] ?? 0) }}
                        </span>
                    </div>
                </div>
            </x-card>

            <!-- TKP (Tempat Khusus Parkir) -->
            <x-card class="p-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">TKP (Tempat Khusus Parkir)</span>
                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40 font-mono-num">
                        {{ number_format($d['potensiTKP_Persen'] ?? 0, 1) }}%
                    </span>
                </div>
                <div class="mt-2 text-lg font-bold text-slate-900 dark:text-white font-mono-num">
                    Rp. {{ number_format($d['potensiTKP_Tahunan'] ?? 0) }}
                </div>
                <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-[10px] block">Potensi Harian</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">
                            Rp. {{ number_format($d['potensiTKP_Harian'] ?? 0) }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-[10px] block">Potensi Bulanan</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">
                            Rp. {{ number_format($d['potensiTKP_Bulanan'] ?? 0) }}
                        </span>
                    </div>
                </div>
            </x-card>

            <!-- Rincian Kluster TKP (Pasar, Taman, Pelataran Toko) -->
            <x-card class="p-4 flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Rincian Kluster TKP</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40">3 Kluster</span>
                </div>
                <div class="space-y-2 text-xs">
                    <!-- 1. Pasar Tradisional -->
                    <div class="flex items-center justify-between relative" x-data="{ isOpen: false }"
                        @keydown.escape.window="isOpen = false">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-600 dark:text-slate-300">1. Pasar Tradisional</span>
                            <button type="button" @click="isOpen = !isOpen"
                                class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 p-0.5 rounded hover:bg-blue-50 dark:hover:bg-slate-800 transition-colors focus:outline-none cursor-pointer"
                                title="Lihat rincian potensi harian & bulanan">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                </svg>
                            </button>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                            Rp. {{ number_format($d['potensiPasarTKP_Tahunan'] ?? 0) }}
                        </span>

                        <!-- Popup Modal / Dropdown -->
                        <div x-show="isOpen" @click.away="isOpen = false"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95" x-cloak
                            class="absolute z-40 right-0 top-full mt-1.5 w-64 max-w-[calc(100vw-2.5rem)] p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-900/10 dark:shadow-black/50 text-xs space-y-2">

                            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-1.5">
                                <span class="font-semibold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    Pasar Tradisional
                                </span>
                                <button type="button" @click="isOpen = false"
                                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5 rounded focus:outline-none cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi Harian:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($d['potensiPasarTKP_Harian'] ?? 0) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi Bulanan:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($d['potensiPasarTKP_Bulanan'] ?? 0) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between p-1.5 rounded-lg bg-blue-50/60 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/40">
                                    <span class="text-[11px] font-semibold text-blue-700 dark:text-blue-300">Potensi Tahunan:</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-300 font-mono-num">
                                        Rp. {{ number_format($d['potensiPasarTKP_Tahunan'] ?? 0) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Pelataran Toko -->
                    <div class="flex items-center justify-between relative" x-data="{ isOpen: false }"
                        @keydown.escape.window="isOpen = false">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-600 dark:text-slate-300">2. Pelataran Toko</span>
                            <button type="button" @click="isOpen = !isOpen"
                                class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 p-0.5 rounded hover:bg-blue-50 dark:hover:bg-slate-800 transition-colors focus:outline-none cursor-pointer"
                                title="Lihat rincian potensi harian & bulanan">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                </svg>
                            </button>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                            Rp. {{ number_format($d['potensiPelataranToko_Tahunan'] ?? 0) }}
                        </span>

                        <!-- Popup Modal / Dropdown -->
                        <div x-show="isOpen" @click.away="isOpen = false"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95" x-cloak
                            class="absolute z-40 right-0 top-full mt-1.5 w-64 max-w-[calc(100vw-2.5rem)] p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-900/10 dark:shadow-black/50 text-xs space-y-2">

                            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-1.5">
                                <span class="font-semibold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    Pelataran Toko
                                </span>
                                <button type="button" @click="isOpen = false"
                                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5 rounded focus:outline-none cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi Harian:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($d['potensiPelataranToko_Harian'] ?? 0) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi Bulanan:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($d['potensiPelataranToko_Bulanan'] ?? 0) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between p-1.5 rounded-lg bg-blue-50/60 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/40">
                                    <span class="text-[11px] font-semibold text-blue-700 dark:text-blue-300">Potensi Tahunan:</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-300 font-mono-num">
                                        Rp. {{ number_format($d['potensiPelataranToko_Tahunan'] ?? 0) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Taman / Fasum Kota -->
                    <div class="flex items-center justify-between relative" x-data="{ isOpen: false }"
                        @keydown.escape.window="isOpen = false">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-600 dark:text-slate-300">3. Taman Wisata Kota</span>
                            <button type="button" @click="isOpen = !isOpen"
                                class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 p-0.5 rounded hover:bg-blue-50 dark:hover:bg-slate-800 transition-colors focus:outline-none cursor-pointer"
                                title="Lihat rincian potensi harian & bulanan">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                </svg>
                            </button>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                            Rp. {{ number_format($d['potensiTamanTKP_Tahunan'] ?? 0) }}
                        </span>

                        <!-- Popup Modal / Dropdown -->
                        <div x-show="isOpen" @click.away="isOpen = false"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95" x-cloak
                            class="absolute z-40 right-0 top-full mt-1.5 w-64 max-w-[calc(100vw-2.5rem)] p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-900/10 dark:shadow-black/50 text-xs space-y-2">

                            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-1.5">
                                <span class="font-semibold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    Taman / Fasum Kota
                                </span>
                                <button type="button" @click="isOpen = false"
                                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5 rounded focus:outline-none cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi Harian:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($d['potensiTamanTKP_Harian'] ?? 0) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi Bulanan:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($d['potensiTamanTKP_Bulanan'] ?? 0) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between p-1.5 rounded-lg bg-blue-50/60 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/40">
                                    <span class="text-[11px] font-semibold text-blue-700 dark:text-blue-300">Potensi Tahunan:</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-300 font-mono-num">
                                        Rp. {{ number_format($d['potensiTamanTKP_Tahunan'] ?? 0) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </x-card>
        </div>
    </div>
</div>
