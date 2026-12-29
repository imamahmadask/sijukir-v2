<div>
    <!-- Center Screen Blur Loading Overlay -->
    <div wire:loading.flex wire:target="bulan,filterKorlap,search,perPage,sortOrder,sortBy"
        class="fixed inset-0 z-[100] m-0 flex items-center justify-center w-screen h-screen min-h-dvh bg-black/50 transition-all duration-200"
        style="margin: 0 !important;">
        <div
            class="flex flex-col items-center gap-3 p-6 bg-white dark:bg-gray-800 rounded-lg shadow-2xl border border-gray-200 dark:border-gray-700 max-w-xs text-center mx-4">
            <div
                class="w-12 h-12 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-800 dark:text-white">Memuat Data Analisa</h4>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Memperbarui capaian target & setoran
                    jukir...</p>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Header Page -->
    <x-page-header eyebrow="Analisa Data Retribusi" title="Analisa Jukir per Korlap"
        description="Monitoring capaian target setoran jukir binaan koordinator lapangan (Korlap) setiap bulan.">
            <button type="button" wire:click="exportAnalisaKorlap"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-lg shadow-xs shadow-emerald-500/20 transition-all cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Export Data Excel</span>
            </button>
    </x-page-header>

    <!-- Metric Status Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Hijau (Tercapai / Surplus) -->
        <x-card class="p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Target Tercapai (Hijau)</span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono-num text-emerald-600 dark:text-emerald-400">
                    {{ $this->hijau }} <span class="text-xs font-normal text-gray-400">Jukir</span>
                </div>
                <p class="text-[11px] text-gray-400 font-medium mt-0.5">
                    {{ $this->ach_hijau }}% dari total jukir
                </p>
            </div>
        </x-card>

        <!-- Kuning (Kurang Setor Ringan) -->
        <x-card class="p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Kurang Setor (Kuning)</span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono-num text-amber-600 dark:text-amber-400">
                    {{ $this->kuning }} <span class="text-xs font-normal text-gray-400">Jukir</span>
                </div>
                <p class="text-[11px] text-gray-400 font-medium mt-0.5">
                    {{ $this->ach_kuning }}% dari total jukir
                </p>
            </div>
        </x-card>

        <!-- Merah (Nol / Belum Setor) -->
        <x-card class="p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-rose-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Belum Setor (Merah)</span>
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono-num text-rose-600 dark:text-rose-400">
                    {{ $this->merah }} <span class="text-xs font-normal text-gray-400">Jukir</span>
                </div>
                <p class="text-[11px] text-gray-400 font-medium mt-0.5">
                    {{ $this->ach_merah }}% dari total jukir
                </p>
            </div>
        </x-card>

        <!-- Total Jukir -->
        <x-card class="p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Total Jukir Binaan</span>
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono-num text-gray-800 dark:text-white">
                    {{ $this->total }} <span class="text-xs font-normal text-gray-400">Jukir</span>
                </div>
                <p class="text-[11px] text-blue-600 dark:text-blue-400 font-medium mt-0.5">
                    Korlap: {{ $this->namaKorlap }}
                </p>
            </div>
        </x-card>
    </div>

    <!-- Filter Bar Modern -->
    <x-card class="p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-center">
            <!-- Search -->
            <div class="lg:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Cari nama jukir, kode, titik parkir..." class="form-input pl-9 text-xs" />
            </div>

            <!-- Pilih Korlap -->
            <div>
                <select wire:model.live="filterKorlap" class="form-select text-xs">
                    @foreach ($korlaps as $korlap)
                        <option value="{{ $korlap->id }}">{{ $korlap->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Bulan Periode -->
            <div>
                <input wire:model.live="bulan" type="month" class="form-input text-xs" title="Bulan Analisa" />
                @error('bulan')
                    <span class="text-[10px] text-rose-500 block mt-0.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Opsi Pengurutan -->
            <div>
                <select wire:model.live="sortOrder" class="form-select text-xs">
                    <option value="total_desc">Setoran (Terbanyak)</option>
                    <option value="total_asc">Setoran (Tersedikit)</option>
                    <option value="lokasi_asc">Lokasi Parkir (A - Z)</option>
                    <option value="lokasi_desc">Lokasi Parkir (Z - A)</option>
                    <option value="titik_asc">Titik Parkir (A - Z)</option>
                    <option value="titik_desc">Titik Parkir (Z - A)</option>
                    <option value="nama_asc">Nama Jukir (A - Z)</option>
                    <option value="nama_desc">Nama Jukir (Z - A)</option>
                </select>
            </div>

            <!-- Baris per Halaman -->
            <div>
                <select wire:model.live="perPage" class="form-select text-xs">
                    <option value="100">100 Baris</option>
                    <option value="500">500 Baris</option>
                </select>
            </div>
        </div>

        <div
            class="flex items-center justify-between mt-3 pt-3 border-t border-gray-200 dark:border-gray-700 text-[11px] text-gray-500 dark:text-gray-400">
            <div>
                Wilayah Korlap: <span
                    class="font-bold text-gray-700 dark:text-gray-200">{{ $this->namaKorlap }}</span> &bull;
                Periode: <span
                    class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">{{ date('F Y', strtotime($bulan)) }}</span>
            </div>
            <div>
                Menampilkan <span class="font-bold text-gray-700 dark:text-gray-200">{{ $jukirs->count() }}</span>
                data jukir
            </div>
        </div>
    </x-card>

    <!-- Data Table Card -->
    <x-card class="overflow-hidden" x-data="{ mobileView: 'accordion' }">
        {{-- Card Header: Korlap & Setoran Bulan --}}
        <div class="flex items-center justify-between gap-2 px-3 py-2.5 sm:px-4 sm:py-3 bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="min-w-0 flex-1">
                <span class="block text-[11px] font-medium text-gray-500 dark:text-gray-400">
                    Korlap
                </span>
                <span title="{{ $this->namaKorlap }}"
                    class="inline-block max-w-full mt-0.5 px-2.5 py-0.5 text-xs sm:text-sm font-semibold leading-tight text-emerald-700 bg-emerald-100 rounded-full dark:bg-emerald-800 dark:text-emerald-100 truncate">
                    {{ $this->namaKorlap }}
                </span>
            </div>
            <div class="shrink-0 text-right">
                <span class="block text-[11px] font-medium text-gray-500 dark:text-gray-400">
                    Setoran Bulan
                </span>
                <span
                    class="inline-block mt-0.5 px-2.5 py-0.5 text-xs sm:text-sm font-semibold italic leading-tight text-rose-600 bg-rose-50 rounded-full dark:bg-gray-700 dark:text-amber-400 whitespace-nowrap">
                    {{ date('M-Y', strtotime($bulan)) }}
                </span>
            </div>
        </div>

        {{-- Toolbar: Title + Mobile View Controls --}}
        <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 sm:px-4 sm:py-2.5 bg-white dark:bg-gray-800">
            <h3 class="text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-200 whitespace-nowrap">
                List Data Jukir
            </h3>
            <div class="flex items-center gap-1.5 md:hidden">
                @if ($jukirs->isNotEmpty())
                    <button type="button"
                        wire:key="toggle-all-jukir-{{ md5($bulan . $filterKorlap . $search . $sortOrder . $perPage) }}"
                        x-data="{ allExpanded: false }"
                        x-show="mobileView === 'accordion'"
                        @click="allExpanded = !allExpanded; $dispatch(allExpanded ? 'analisa-jukir-expand-all' : 'analisa-jukir-collapse-all')"
                        class="h-8 px-2.5 inline-flex items-center text-xs font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 whitespace-nowrap cursor-pointer">
                        <span x-text="allExpanded ? 'Tutup Semua' : 'Buka Semua'">Buka Semua</span>
                    </button>
                @endif
                <div class="inline-flex h-8 rounded-md border border-gray-300 dark:border-gray-600 overflow-hidden">
                    <button type="button" @click="mobileView = 'accordion'"
                        :class="mobileView === 'accordion' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200'"
                        class="h-full px-2.5 inline-flex items-center text-xs font-medium cursor-pointer">
                        List
                    </button>
                    <button type="button" @click="mobileView = 'table'"
                        :class="mobileView === 'table' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200'"
                        class="h-full px-2.5 inline-flex items-center text-xs font-medium border-l border-gray-300 dark:border-gray-600 cursor-pointer">
                        Tabel
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Compact Accordion List -->
        <div class="md:hidden" x-show="mobileView === 'accordion'">
            <div class="max-h-[60vh] overflow-y-auto bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700 border-t border-b border-gray-200 dark:border-gray-700">
                @forelse ($jukirs as $jukir)
                    @php
                        $totalDenganKompensasi = $jukir->Total + $jukir->kompensasi;
                        if ($jukir->status == 'Tunai' || $totalDenganKompensasi <= 0) {
                            $accBorderClass = 'border-l-[3px] border-l-rose-600';
                            $accPct = 0;
                            $accTextClass = 'text-rose-700 dark:text-rose-400';
                            $accBarClass = 'bg-rose-500';
                        } elseif ($totalDenganKompensasi < $jukir->potensi) {
                            $accBorderClass = 'border-l-[3px] border-l-amber-500';
                            $accPct = $jukir->potensi > 0 ? min(100, max(0, round(($totalDenganKompensasi / $jukir->potensi) * 100))) : 0;
                            $accTextClass = 'text-amber-600 dark:text-amber-400';
                            $accBarClass = 'bg-amber-500';
                        } else {
                            $accBorderClass = 'border-l-[3px] border-l-emerald-600';
                            $accPct = $jukir->potensi > 0 ? min(100, max(0, round(($totalDenganKompensasi / $jukir->potensi) * 100))) : 100;
                            $accTextClass = 'text-emerald-700 dark:text-emerald-400';
                            $accBarClass = 'bg-emerald-500';
                        }
                    @endphp
                    <div wire:key="jukir-acc-{{ $jukir->id }}"
                        x-data="{ open: false }"
                        @analisa-jukir-expand-all.window="open = true"
                        @analisa-jukir-collapse-all.window="open = false"
                        class="{{ $accBorderClass }}">
                        <div role="button" tabindex="0"
                            @click="open = !open"
                            @keydown.enter.self="open = !open"
                            @keydown.space.prevent.self="open = !open"
                            :aria-expanded="open.toString()"
                            class="px-3 py-2.5 cursor-pointer select-none hover:bg-gray-50 dark:hover:bg-gray-700/30">
                            <div class="flex items-center justify-between gap-2 min-w-0">
                                <a href="{{ url('admin/jukir/' . $jukir->id) }}" @click.stop
                                    class="text-sm font-semibold text-gray-800 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400 truncate">
                                    {{ $jukir->nama_jukir }}
                                </a>
                                <span class="text-xs font-bold tabular-nums font-mono-num shrink-0 {{ $accTextClass }}">
                                    Rp. {{ number_format($jukir->status == 'Non-Tunai' ? $jukir->Total : 0) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-2 mt-1 min-w-0">
                                <span class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                    {{ $jukir->titik_parkir }}
                                </span>
                                <span class="inline-flex items-center gap-1 shrink-0">
                                    @switch(true)
                                        @case($totalDenganKompensasi == 0)
                                            <span class="px-1.5 py-0.5 text-xs font-semibold tabular-nums font-mono-num leading-tight text-rose-700 bg-rose-100 rounded-full dark:bg-rose-800 dark:text-rose-100">
                                                Rp. {{ number_format($jukir->kurang_setor) }}
                                            </span>
                                        @break

                                        @case($jukir->kurang_setor < 0)
                                            <span class="px-1.5 py-0.5 text-xs font-semibold tabular-nums font-mono-num leading-tight text-amber-700 bg-amber-100 rounded-full dark:bg-amber-700 dark:text-amber-100">
                                                Rp. {{ number_format($jukir->kurang_setor) }}
                                            </span>
                                        @break

                                        @default
                                            <span class="px-1.5 py-0.5 text-xs font-semibold tabular-nums font-mono-num leading-tight text-emerald-700 bg-emerald-100 rounded-full dark:bg-emerald-800 dark:text-emerald-100">
                                                Rp. 0
                                            </span>
                                    @endswitch
                                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400 transition-transform duration-150"
                                        :class="open ? 'rotate-180' : ''"
                                        viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div x-show="open" x-cloak class="px-3 pb-3 pt-2 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 space-y-2">
                            <div class="grid grid-cols-2 gap-x-3 gap-y-2 text-xs">
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Merchant / Kode</div>
                                    @if ($jukir->status == 'Non-Tunai')
                                        <div class="font-medium text-gray-800 dark:text-gray-200 truncate">{{ $jukir->merchant_name }}</div>
                                    @else
                                        <div class="font-medium text-rose-600 dark:text-rose-400 truncate">{{ $jukir->kode_jukir }}</div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Lokasi &amp; Jenis</div>
                                    <div class="font-medium text-gray-800 dark:text-gray-200 truncate">{{ $jukir->lokasi_parkir }} · {{ $jukir->jenis_lokasi }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Potensi Harian</div>
                                    <div class="font-medium tabular-nums font-mono-num text-gray-800 dark:text-gray-200">Rp. {{ number_format($jukir->PotensiHarian) }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Potensi Bulanan</div>
                                    <div class="font-medium tabular-nums font-mono-num text-gray-800 dark:text-gray-200">Rp. {{ number_format($jukir->potensi) }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Kompensasi</div>
                                    <div class="font-medium tabular-nums font-mono-num text-gray-800 dark:text-gray-200">Rp. {{ number_format($jukir->kompensasi) }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Kurang Setor</div>
                                    <div class="font-semibold tabular-nums font-mono-num {{ $accTextClass }}">
                                        Rp. {{ number_format($jukir->kurang_setor < 0 || $totalDenganKompensasi == 0 ? $jukir->kurang_setor : 0) }}
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                                    <span>Capaian Setoran</span>
                                    <div class="flex items-center gap-2">
                                        <span class="tabular-nums font-mono-num font-semibold text-gray-800 dark:text-gray-200">{{ $accPct }}%</span>
                                        <a href="{{ url('admin/jukir/' . $jukir->id) }}" class="text-blue-600 dark:text-blue-400 font-semibold hover:underline">Detail &rarr;</a>
                                    </div>
                                </div>
                                <div class="w-full h-[5px] rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                    <div class="h-full rounded-full {{ $accBarClass }}" style="width: {{ $accPct }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-xs text-gray-500 dark:text-gray-400">
                        Tidak ada data jukir.
                    </div>
                @endforelse
            </div>
            <div class="flex items-center justify-between px-3 py-2 text-xs bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                <span class="italic font-bold">#Total : {{ $jukirs->count() }} Jukir</span>
                <span class="text-gray-500 dark:text-gray-400">Ketuk baris untuk detail</span>
            </div>
        </div>

        <div class="relative z-0 isolate overflow-auto max-h-[68vh] min-h-[280px]" :class="mobileView === 'accordion' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 z-20 bg-gray-50 dark:bg-gray-800">
                    <tr
                        class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th wire:click="sortBy('nama_jukir')" class="sticky left-0 z-30 bg-gray-50 dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 py-3 px-4 cursor-pointer select-none hover:text-blue-600 dark:hover:text-blue-400 transition-colors whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <span>Jukir</span>
                                @if ($sortField === 'nama_jukir')
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th wire:click="sortBy('lokasi_parkir')" class="py-3 px-4 cursor-pointer select-none hover:text-blue-600 dark:hover:text-blue-400 transition-colors whitespace-nowrap">
                            <div class="inline-flex items-center gap-1">
                                <span>Titik &amp; Lokasi Parkir</span>
                                @if ($sortField === 'lokasi_parkir' || $sortField === 'titik_parkir')
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4 whitespace-nowrap">Jenis</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Potensi Harian</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Target Bulan</th>
                        <th wire:click="sortBy('Total')" class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 dark:hover:text-blue-400 transition-colors whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1 w-full">
                                <span>Setoran Real</span>
                                @if ($sortField === 'Total')
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Kompensasi</th>
                        <th class="py-3 px-4 text-right whitespace-nowrap">Kurang Setor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                    @forelse ($jukirs as $jukir)
                        <tr wire:key="jukir-{{ $jukir->id }}"
                            class="group hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="sticky left-0 z-10 bg-white dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-700 border-r border-gray-200 dark:border-gray-700 py-3 px-4 min-w-[150px] max-w-[200px]">
                                <a href="{{ url('admin/jukir/' . $jukir->id) }}"
                                    class="font-semibold text-blue-600 dark:text-blue-400 hover:underline block">
                                    {{ $jukir->nama_jukir }}
                                </a>
                                <span class="text-[11px] font-mono-num text-gray-400">
                                    @if ($jukir->status == 'Non-Tunai')
                                        {{ $jukir->merchant_name }}
                                    @else
                                        {{ $jukir->kode_jukir }}
                                    @endif
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-gray-700 dark:text-gray-200">
                                    {{ Str::limit($jukir->titik_parkir, 28) }}</div>
                                <div class="text-[11px] text-gray-400">{{ Str::limit($jukir->lokasi_parkir, 30) }}
                                </div>
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
                                @if ($jukir->jenis_lokasi == 'TKP')
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200/60 dark:border-blue-800/60">
                                        {{ $jukir->jenis_lokasi }}
                                    </span>
                                @elseif ($jukir->jenis_lokasi == 'TJU')
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/60">
                                        {{ $jukir->jenis_lokasi }}
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400">
                                        {{ $jukir->jenis_lokasi ?? '-' }}
                                    </span>
                                @endif
                            </td>
                            <td
                                class="py-3 px-4 text-right font-mono-num text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                Rp {{ number_format($jukir->PotensiHarian) }}
                            </td>
                            <td
                                class="py-3 px-4 text-right font-mono-num font-semibold text-gray-800 dark:text-white whitespace-nowrap">
                                Rp {{ number_format($jukir->potensi) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num font-semibold whitespace-nowrap">
                                @if (($jukir->Total + $jukir->kompensasi) == 0)
                                    <span class="text-rose-600 dark:text-rose-400">Rp {{ number_format($jukir->Total) }}</span>
                                @elseif (($jukir->Total + $jukir->kompensasi) < $jukir->potensi)
                                    <span class="text-amber-600 dark:text-amber-400">Rp
                                        {{ number_format($jukir->Total) }}</span>
                                @else
                                    <span class="text-emerald-600 dark:text-emerald-400">Rp
                                        {{ number_format($jukir->Total) }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-gray-500 whitespace-nowrap">
                                Rp {{ number_format($jukir->kompensasi) }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                @switch(true)
                                    @case($jukir->Total + $jukir->kompensasi == 0)
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                            -Rp {{ number_format(abs($jukir->kurang_setor)) }}
                                        </span>
                                    @break

                                    @case($jukir->kurang_setor < 0)
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                            -Rp {{ number_format(abs($jukir->kurang_setor)) }}
                                        </span>
                                    @break

                                    @default
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold font-mono-num bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            Lunas / Pas
                                        </span>
                                @endswitch
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-gray-400">
                                    <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                    Tidak ada data juru parkir pada Korlap ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr
                            class="border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-xs font-bold text-gray-700 dark:text-gray-200">
                            <td colspan="4" class="py-3 px-4">
                                Total Data: {{ $jukirs->count() }} Juru Parkir
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num">
                                Rp {{ number_format($jukirs->sum('potensi')) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-blue-600 dark:text-blue-400">
                                Rp {{ number_format($jukirs->sum('Total')) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num">
                                Rp {{ number_format($jukirs->sum('kompensasi')) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </x-card>
    </div>
</div>
