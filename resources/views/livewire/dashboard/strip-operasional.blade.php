<div>
    @php
        $d = $dashboard ?? $this->dashboard;
    @endphp

    <!-- 3. STRIP OPERASIONAL: Jukir, Titik, Korlap, Aduan -->
    <x-card class="p-4">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100 dark:divide-slate-800">
            <!-- Jukir Aktif -->
            <div class="flex items-center gap-3.5 px-2 pt-2 sm:pt-0">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block">Juru Parkir (Aktif)</span>
                    <span class="text-lg font-bold text-slate-900 dark:text-white font-mono-num">{{ $d['countJukir'] }}</span>
                    <span class="text-[10px] text-blue-600 dark:text-blue-400 font-medium ml-1">Terdaftar</span>
                </div>
            </div>

            <!-- Titik Parkir -->
            <div class="flex items-center gap-3.5 px-2 pt-2 sm:pt-0 sm:pl-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block">Titik Parkir</span>
                    <span class="text-lg font-bold text-slate-900 dark:text-white font-mono-num">{{ $d['countLokasi'] }}</span>
                    <span class="text-[10px] text-blue-600 dark:text-blue-400 font-medium ml-1">Lokasi aktif</span>
                </div>
            </div>

            <!-- Korlap -->
            <div class="flex items-center gap-3.5 px-2 pt-2 sm:pt-0 sm:pl-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block">Korlap</span>
                    <span class="text-lg font-bold text-slate-900 dark:text-white font-mono-num">{{ $d['countKorlap'] }}</span>
                    <span class="text-[10px] text-blue-600 dark:text-blue-400 font-medium ml-1">Personel</span>
                </div>
            </div>

            <!-- Aduan Pengaduan -->
            <div class="flex items-center gap-3.5 px-2 pt-2 sm:pt-0 sm:pl-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block">Jumlah Pengaduan</span>
                    <span class="text-lg font-bold text-slate-900 dark:text-white font-mono-num">{{ $d['countPengaduan'] }}</span>
                    <span class="text-[10px] text-blue-600 dark:text-blue-400 font-medium ml-1">Laporan</span>
                </div>
            </div>
        </div>
    </x-card>
</div>
