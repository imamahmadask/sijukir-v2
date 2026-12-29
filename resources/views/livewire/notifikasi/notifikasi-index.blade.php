<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>QRIS Non-Tunai</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                Notifikasi Transaksi
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Monitoring notifikasi transaksi parkir masuk QRIS Non-Tunai.
            </p>
        </div>
    </div>

    <!-- 8 Metrik Ringkasan Transaksi (Clean Modern Card Style) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- 1. Total Pendapatan (TJU & TKP) -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-purple-600" style="background-color: #9333ea;"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">Total Pendapatan</span>
                <span class="p-1.5 sm:p-2 rounded-full bg-purple-100 text-purple-500 dark:bg-purple-500 dark:text-purple-100 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <div class="text-base sm:text-xl font-extrabold text-gray-800 dark:text-white font-mono-num break-words">
                    Rp. {{ number_format($this->rekap['jml_total'] ?? 0) }}
                </div>
                <div class="flex flex-wrap items-center justify-between gap-x-2 gap-y-0.5 text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 mt-1">
                    <span class="font-medium">({{ number_format($this->rekap['count_total'] ?? 0) }} trx)</span>
                    <span class="text-[10px] text-gray-400 dark:text-gray-400 truncate" title="{{ date('d M Y', strtotime($start_date)) }} s/d {{ date('d M Y', strtotime($finish_date)) }}">
                        {{ date('d-m-Y', strtotime($start_date)) }} s/d {{ date('d-m-Y', strtotime($finish_date)) }}
                    </span>
                </div>
            </div>
        </x-card>

        <!-- 2. Pendapatan Hari Ini -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-500" style="background-color: #3b82f6;"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">Pendapatan Hari Ini</span>
                <span class="p-1.5 sm:p-2 rounded-full bg-blue-100 text-blue-500 dark:bg-blue-500 dark:text-blue-100 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <div class="text-base sm:text-xl font-extrabold text-gray-800 dark:text-white font-mono-num break-words">
                    Rp. {{ number_format($this->rekap['jml_today'] ?? 0) }}
                </div>
                <p class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 font-medium mt-1 truncate">
                    Akumulasi hari ini
                </p>
            </div>
        </x-card>

        <!-- 3. Volume Trx Hari Ini -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500" style="background-color: #10b981;"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">Volume Trx Hari Ini</span>
                <span
                    class="p-1.5 sm:p-2 rounded-full bg-green-100 text-green-500 dark:bg-green-500 dark:text-green-100 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <div class="text-base sm:text-xl font-extrabold text-gray-800 dark:text-white font-mono-num">
                    {{ number_format($this->rekap['count_today'] ?? 0) }} <span
                        class="text-xs font-normal text-gray-500 dark:text-gray-400">trx</span>
                </div>
                <p class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 mt-1 truncate">
                    Semua nominal sukses
                </p>
            </div>
        </x-card>

        <!-- 4. Jukir Aktif Hari Ini -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500" style="background-color: #0ea5e9;"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold text-gray-600 dark:text-gray-400 leading-tight">Jukir Aktif Hari Ini</span>
                <span class="p-1.5 sm:p-2 rounded-full bg-teal-100 text-teal-500 dark:bg-teal-500 dark:text-teal-100 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <div class="text-base sm:text-xl font-extrabold text-gray-800 dark:text-white font-mono-num">
                    {{ number_format($this->rekap['count_jukir'] ?? 0) }} <span
                        class="text-xs font-normal text-gray-500 dark:text-gray-400">personel</span>
                </div>
                <p class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 mt-1 truncate">
                    Setoran Non-Tunai
                </p>
            </div>
        </x-card>

        <!-- 5. Vol Trx 1.000 (R2) -->
        <button type="button" wire:click="toggleFilterStatis(1000)" class="text-left w-full cursor-pointer focus:outline-none">
            <x-card class="p-3 sm:p-4 relative overflow-hidden h-full transition-all {{ $filterStatis === '1000' ? 'ring-2 ring-amber-500/80' : 'hover:ring-1 hover:ring-amber-300' }}">
                <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500" style="background-color: #f59e0b;"></div>
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-[11px] sm:text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">Vol Trx 1.000 (R2)</span>
                    <span class="p-1.5 sm:p-2 rounded-full bg-orange-100 text-orange-500 dark:bg-orange-500 dark:text-orange-100 shrink-0">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                        </svg>
                    </span>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <div class="text-base sm:text-xl font-extrabold text-gray-800 dark:text-white font-mono-num">
                        {{ number_format($this->rekap['count_r2'] ?? 0) }} <span
                            class="text-xs font-normal text-gray-500 dark:text-gray-400">trx</span>
                    </div>
                    <div class="flex flex-wrap items-center justify-between text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 mt-1 gap-x-2 gap-y-0.5">
                        <span class="truncate">{{ $filterStatis === '1000' ? 'Filter aktif' : 'Klik untuk filter' }}</span>
                        <span class="font-mono-num text-[11px] sm:text-xs text-amber-600 dark:text-amber-400 shrink-0 font-medium"
                            title="Total volume transaksi Rp 1.000 hari ini">
                            Hari ini: {{ number_format($this->rekap['count_today_1000'] ?? 0) }}
                        </span>
                    </div>
                </div>
            </x-card>
        </button>

        <!-- 6. Vol Trx 2.000 (R4) -->
        <button type="button" wire:click="toggleFilterStatis(2000)" class="text-left w-full cursor-pointer focus:outline-none">
            <x-card class="p-3 sm:p-4 relative overflow-hidden h-full transition-all {{ $filterStatis === '2000' ? 'ring-2 ring-purple-500/80' : 'hover:ring-1 hover:ring-purple-300' }}">
                <div class="absolute top-0 left-0 right-0 h-1 bg-purple-500" style="background-color: #8b5cf6;"></div>
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-[11px] sm:text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">Vol Trx 2.000 (R4)</span>
                    <span class="p-1.5 sm:p-2 rounded-full bg-purple-100 text-purple-500 dark:bg-purple-500 dark:text-purple-100 shrink-0">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.75m0 3.75h3.75m-3.75 0H7.5m9 0V3.75m-9 3.75V3.75m0 3.75H4.125c-.621 0-1.125.504-1.125 1.125v5.625" />
                        </svg>
                    </span>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <div class="text-base sm:text-xl font-extrabold text-gray-800 dark:text-white font-mono-num">
                        {{ number_format($this->rekap['count_r4'] ?? 0) }} <span
                            class="text-xs font-normal text-gray-500 dark:text-gray-400">trx</span>
                    </div>
                    <div class="flex flex-wrap items-center justify-between text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 mt-1 gap-x-2 gap-y-0.5">
                        <span class="truncate">{{ $filterStatis === '2000' ? 'Filter aktif' : 'Klik untuk filter' }}</span>
                        <span class="font-mono-num text-[11px] sm:text-xs text-purple-600 dark:text-purple-400 shrink-0 font-medium"
                            title="Total volume transaksi Rp 2.000 hari ini">
                            Hari ini: {{ number_format($this->rekap['count_today_2000'] ?? 0) }}
                        </span>
                    </div>
                </div>
            </x-card>
        </button>

        <!-- 7. Pendapatan TJU -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600" style="background-color: #2563eb;"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">Pendapatan TJU</span>
                <span class="p-1.5 sm:p-2 rounded-full bg-blue-100 text-blue-500 dark:bg-blue-500 dark:text-blue-100 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 20l-5.447-2.724A1 1 0 0 1 3 16.382V5.618a1 1 0 0 1 1.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0 0 21 18.382V7.618a1 1 0 0 0-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <div class="text-base sm:text-xl font-extrabold text-gray-800 dark:text-white font-mono-num break-words">
                    Rp. {{ number_format($this->rekap['jml_tju'] ?? 0) }}
                </div>
                <p class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 mt-1 truncate">
                    {{ number_format($this->rekap['count_tju'] ?? 0) }} trx pada filter aktif
                </p>
            </div>
        </x-card>

        <!-- 8. Pendapatan TKP -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-teal-500" style="background-color: #14b8a6;"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">Pendapatan TKP</span>
                <span class="p-1.5 sm:p-2 rounded-full bg-teal-100 text-teal-500 dark:bg-teal-500 dark:text-teal-100 shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 21V5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5m-4 0h4" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3">
                <div class="text-base sm:text-xl font-extrabold text-gray-800 dark:text-white font-mono-num break-words">
                    Rp. {{ number_format($this->rekap['jml_tkp'] ?? 0) }}
                </div>
                <p class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 mt-1 truncate">
                    {{ number_format($this->rekap['count_tkp'] ?? 0) }} trx pada filter aktif
                </p>
            </div>
        </x-card>
    </div>

    <!-- Filter Bar Card -->
    <x-card class="p-3 sm:p-4">
        <div class="grid grid-cols-2 lg:grid-cols-12 gap-2.5 sm:gap-3 items-center">
            <!-- Per Page -->
            <div class="lg:col-span-3">
                <select wire:model.live="perPage" class="form-select text-xs w-full">
                    <option value="50">50 Data</option>
                    <option value="100">100 Data</option>
                    <option value="500">500 Data</option>
                </select>
            </div>

            <!-- Filter Nominal -->
            <div class="lg:col-span-2">
                <select wire:model.live="filterStatis" class="form-select text-xs w-full">
                    <option value="">Semua Nominal</option>
                    <option value="1000">Rp 1.000</option>
                    <option value="2000">Rp 2.000</option>
                </select>
            </div>

            <!-- Start Date -->
            <div class="lg:col-span-2">
                <input type="date" wire:model.live="start_date" class="form-input text-xs" />
            </div>

            <!-- Finish Date -->
            <div class="lg:col-span-2">
                <input type="date" wire:model.live="finish_date" class="form-input text-xs" />
            </div>

            <!-- Search -->
            <div class="col-span-2 lg:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama jukir, merchant, titik..." class="form-input !pl-10 pr-8 text-xs" />
                @if ($search !== '')
                    <button type="button" wire:click="clearSearch" aria-label="Hapus pencarian"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </x-card>

    <!-- Data Table Container -->
    <x-card class="overflow-hidden">
        <div
            class="px-4 sm:px-6 py-3.5 sm:py-4 border-b border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                    List Data Notifikasi Transaksi Non-Tunai
                    <span class="block sm:inline text-xs sm:text-sm italic text-rose-600 dark:text-amber-400">
                        ({{ date('d-m-Y', strtotime($start_date)) }}) s/d ({{ date('d-m-Y', strtotime($finish_date)) }})
                    </span>
                </h3>
                <p class="hidden md:block text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                    Menampilkan <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $notifikasis->count() }}</span> data pada halaman ini
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if ($notifikasis->count() > 0)
                    <div class="block md:hidden"
                        wire:key="toggle-all-{{ $notifikasis->currentPage() }}-{{ md5($start_date . $finish_date . $search . $filterStatis . $perPage) }}"
                        x-data="{ allExpanded: false }">
                        <button type="button"
                            @click="allExpanded = !allExpanded; $dispatch(allExpanded ? 'notif-expand-all' : 'notif-collapse-all')"
                            class="px-2.5 py-1 text-xs font-semibold text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 cursor-pointer whitespace-nowrap">
                            <span x-text="allExpanded ? 'Tutup Semua' : 'Buka Semua'">Buka Semua</span>
                        </button>
                    </div>
                @endif
                <span
                    class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-purple-700 bg-purple-100 rounded-full dark:bg-purple-700 dark:text-white font-mono-num">
                    Total: Rp. {{ number_format($notifikasis->sum('jumlah')) }}
                </span>
            </div>
        </div>

        <!-- Tampilan Mobile: Compact Accordion List (Minimalis tanpa duplikasi data) -->
        <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($notifikasis as $notifikasi)
                <div wire:key="notif-mobile-{{ $notifikasis->currentPage() }}-{{ $loop->index }}-{{ $notifikasi->syslog ?? $notifikasi->tgl_transaksi }}"
                    x-data="{ open: false }"
                    @notif-expand-all.window="open = true"
                    @notif-collapse-all.window="open = false"
                    class="bg-white dark:bg-gray-800">
                    <!-- Baris Utama (Hanya Nama Jukir, Titik Parkir, Jumlah & Waktu) -->
                    <button type="button" @click="open = !open"
                        class="flex items-center justify-between w-full gap-2 px-3.5 py-2.5 text-left transition-colors duration-150 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full shrink-0 {{ $notifikasi->status == 0 ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                <p class="text-xs font-bold text-gray-800 dark:text-gray-100"
                                    :class="{ 'truncate': !open, 'break-words': open }">
                                    {{ $notifikasi->nama_jukir ?: '-' }}
                                </p>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400"
                                :class="{ 'truncate': !open, 'break-words': open }">
                                {{ $notifikasi->titik_parkir ?: '-' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <div class="text-right">
                                <p class="text-sm font-bold font-mono-num text-purple-700 dark:text-purple-400">
                                    Rp. {{ number_format($notifikasi->jumlah) }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-gray-500 whitespace-nowrap dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($notifikasi->tgl_transaksi)->format('d-m-Y H:i:s') }}
                                </p>
                            </div>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0"
                                :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </button>

                    <!-- Panel Detail (Hanya data tambahan yang belum tampil di baris utama) -->
                    <div x-show="open" x-cloak
                        class="px-3.5 py-2.5 space-y-2 text-xs border-t border-gray-100 bg-gray-50 dark:bg-gray-900/60 dark:border-gray-700">
                        <div class="grid grid-cols-2 gap-2">
                            <div class="min-w-0">
                                <p class="text-gray-500 dark:text-gray-400">Merchant</p>
                                <p class="mt-0.5 font-semibold font-mono-num text-gray-800 break-words dark:text-gray-100">
                                    {{ $notifikasi->merchant_name ?: '-' }}
                                </p>
                            </div>

                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-gray-500 dark:text-gray-400">Lokasi</span>
                                    @if (!empty($notifikasi->jenis_lokasi))
                                        <span class="px-1.5 py-0.5 text-[10px] font-semibold leading-none rounded {{ $notifikasi->jenis_lokasi === 'TJU' ? 'text-blue-700 bg-blue-100 dark:bg-blue-700 dark:text-white' : 'text-teal-700 bg-teal-100 dark:bg-teal-700 dark:text-white' }}">
                                            {{ $notifikasi->jenis_lokasi }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-0.5 font-semibold text-gray-800 break-words dark:text-gray-100">
                                    {{ $notifikasi->lokasi_parkir ?: '-' }}
                                </p>
                            </div>

                            <div class="min-w-0">
                                <p class="text-gray-500 dark:text-gray-400">Issuer</p>
                                <p class="mt-0.5 font-semibold text-gray-800 break-words dark:text-gray-100">
                                    {{ $notifikasi->issuer_name ?: '-' }}
                                </p>
                            </div>

                            <div class="min-w-0">
                                <p class="text-gray-500 dark:text-gray-400">Sender</p>
                                <p class="mt-0.5 font-semibold text-gray-800 break-words dark:text-gray-100">
                                    {{ in_array(Auth::user()?->role, ['admin', 'user'], true) ? ($notifikasi->sender_name ?: '-') : \App\Support\PdpMasker::maskName($notifikasi->sender_name) }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-1.5 border-t border-gray-200 dark:border-gray-700">
                            <span class="px-2 py-0.5 text-[10px] font-semibold leading-tight rounded-full {{ $notifikasi->status == 0 ? 'text-emerald-700 bg-emerald-100 dark:text-emerald-100 dark:bg-emerald-700' : 'text-rose-700 bg-rose-100 dark:text-rose-100 dark:bg-rose-700' }}">
                                {{ $notifikasi->status == 0 ? 'SUCCEED' : 'FAILED' }}
                            </span>

                            @if ($notifikasi->jukir_id)
                                <a href="{{ url('admin/jukir/' . $notifikasi->jukir_id) }}" target="_blank"
                                    class="font-semibold text-purple-700 hover:underline dark:text-purple-400">
                                    Detail Jukir &rarr;
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-xs text-center text-gray-500 dark:text-gray-400">
                    Tidak ada data notifikasi transaksi ditemukan.
                </div>
            @endforelse

            <!-- Footer Total Mobile -->
            <div class="flex items-center justify-between px-4 py-3 text-sm italic font-bold text-gray-700 bg-gray-50 dark:bg-gray-800 dark:text-gray-200">
                <span>#Total ({{ number_format($notifikasis->count()) }} trx)</span>
                <span class="font-mono-num">Rp. {{ number_format($notifikasis->sum('jumlah')) }}</span>
            </div>
        </div>

        <!-- Tampilan Desktop: Tabel Lengkap (>= md) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr
                        class="border-b border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 font-semibold uppercase tracking-wider bg-gray-50 dark:bg-gray-700/60">
                        <th class="py-3 px-4">Juru Parkir</th>
                        <th class="py-3 px-4">Titik Parkir</th>
                        <th class="py-3 px-4">Waktu Transaksi</th>
                        <th class="py-3 px-4 text-right">Nominal</th>
                        <th class="py-3 px-4">Issuer / Bank</th>
                        <th class="py-3 px-4">Pengirim (Sender)</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($notifikasis as $notifikasi)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-4 py-3">
                                @if ($notifikasi->jukir_id)
                                    <a href="{{ url('admin/jukir/' . $notifikasi->jukir_id) }}" target="_blank"
                                        class="font-bold text-gray-800 dark:text-white hover:text-purple-600 dark:hover:text-purple-400">
                                        {{ $notifikasi->nama_jukir }}
                                    </a>
                                @else
                                    <span class="font-semibold text-gray-500 dark:text-gray-400 italic">
                                        {{ $notifikasi->nama_jukir ?: '(Jukir belum dipetakan)' }}
                                    </span>
                                @endif
                                <p class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5 font-mono-num">
                                    {{ $notifikasi->merchant_name }}
                                </p>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span
                                        class="font-semibold text-gray-700 dark:text-gray-200">{{ $notifikasi->titik_parkir ?: '-' }}</span>
                                    @if (!empty($notifikasi->jenis_lokasi))
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold {{ $notifikasi->jenis_lokasi === 'TJU' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/60 dark:border-blue-800/60' : 'bg-teal-100 text-teal-700 dark:bg-teal-950/70 dark:text-teal-300 border border-teal-200/60 dark:border-teal-800/60' }}">
                                            {{ $notifikasi->jenis_lokasi }}
                                        </span>
                                    @endif
                                </div>
                                <span
                                    class="text-[10px] text-gray-500 dark:text-gray-400 block truncate max-w-xs">{{ $notifikasi->lokasi_parkir ?: '-' }}</span>
                            </td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300 font-mono-num whitespace-nowrap">
                                <div>{{ \Carbon\Carbon::parse($notifikasi->tgl_transaksi)->format('d M Y') }}</div>
                                <div class="text-[10px] text-gray-500 dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($notifikasi->tgl_transaksi)->format('H:i:s') }} WITA</div>
                            </td>
                            <td
                                class="px-4 py-3 text-right font-mono-num font-bold text-gray-800 dark:text-white whitespace-nowrap">
                                Rp. {{ number_format($notifikasi->jumlah) }}
                            </td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600">
                                    {{ Str::limit($notifikasi->issuer_name, 18) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-700 dark:text-gray-300">
                                {{ Str::limit(in_array(Auth::user()?->role, ['admin', 'user'], true) ? ($notifikasi->sender_name ?: '-') : \App\Support\PdpMasker::maskName($notifikasi->sender_name), 18) }}
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                @if ($notifikasi->status == 0)
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-800/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> SUCCEED
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300 border border-rose-200/50 dark:border-rose-800/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> FAILED
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="w-8 h-8 text-gray-300 dark:text-gray-500" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <span>Tidak ada data notifikasi transaksi pada periode ini.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($notifikasis->isNotEmpty())
                    <tfoot>
                        <tr
                            class="bg-gray-50 dark:bg-gray-800/80 font-bold text-gray-800 dark:text-white border-t border-gray-200 dark:border-gray-700">
                            <td class="px-4 py-3" colspan="3"># Subtotal Halaman Ini</td>
                            <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">
                                Rp. {{ number_format($notifikasis->sum('jumlah')) }}
                            </td>
                            <td class="px-4 py-3" colspan="3"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
            {{ $notifikasis->links() }}
        </div>
    </x-card>
</div>
