@php
    $fmtRp = fn($v) => $v === null ? '-' : 'Rp ' . number_format($v, 0, ',', '.');
    $fmtRpShort = function ($v) {
        if ($v === null) {
            return '-';
        }
        $a = abs($v);
        if ($a >= 1e9) {
            return 'Rp ' . number_format($v / 1e9, 2, ',', '.') . ' M';
        }
        if ($a >= 1e6) {
            return 'Rp ' . number_format($v / 1e6, 1, ',', '.') . ' Jt';
        }
        if ($a >= 1e3) {
            return 'Rp ' . number_format($v / 1e3, 0, ',', '.') . ' Rb';
        }
        return 'Rp ' . number_format($v, 0, ',', '.');
    };
    $lastMom = !empty($mom) ? end($mom) : null;
    $currentYearRow = !empty($yearly) ? end($yearly) : null;
    $lastGrowth = !empty($growthData) ? end($growthData) : ['tahun' => date('Y'), 'jukir_aktif' => 0, 'titik_aktif' => 0];
    $lastTarget = !empty($targetData) ? end($targetData) : ['potensi' => 0, 'tahun' => date('Y')];
    $lastTitik = !empty($titikStats) ? end($titikStats) : ['baru' => 0, 'dinonaktifkan' => 0, 'tahun' => date('Y')];

    $badge = function ($v) {
        if ($v === null) {
            return '<span class="text-xs text-gray-400">-</span>';
        }
        $cls = $v >= 0
            ? 'text-emerald-700 bg-emerald-100 dark:bg-emerald-950/60 dark:text-emerald-300'
            : 'text-rose-700 bg-rose-100 dark:bg-rose-950/60 dark:text-rose-300';
        $arrow = $v >= 0 ? '▲' : '▼';
        return '<span class="inline-block px-2 py-0.5 text-xs font-bold font-mono-num rounded-full whitespace-nowrap ' . $cls . '">' . $arrow . ' ' .
            number_format(abs($v), 2, ',', '.') . '%</span>';
    };
    $momReversed = array_values(array_reverse($mom));
    $yearlyReversed = array_values(array_reverse($yearly));
@endphp

<div x-data="{
        activeTab: window.__historisActiveTab || 'capaian',
        switchTab(tab) {
            this.activeTab = tab;
            window.__historisActiveTab = tab;
            this.$nextTick(() => {
                window.dispatchEvent(new CustomEvent('historis-tab-changed', { detail: tab }));
            });
        }
    }"
    class="w-full min-w-0 pb-6 space-y-6 overflow-hidden">
    <style>
        [x-cloak] { display: none !important; }
        .capaian-chart-lg {
            position: relative;
            width: 100%;
            height: 240px;
        }
        .capaian-chart-md {
            position: relative;
            width: 100%;
            height: 225px;
        }
        .hist-mobile-select {
            display: block;
        }
        .hist-desktop-pills {
            display: none !important;
        }
        @media (min-width: 640px) {
            .capaian-chart-lg {
                height: 320px;
            }
            .capaian-chart-md {
                height: 280px;
            }
            .hist-mobile-select {
                display: none !important;
            }
            .hist-desktop-pills {
                display: flex !important;
            }
        }

        /* ─── Scoped Download Buttons, Popover & Toast ─── */
        .hist-dl-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.25;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            color: #374151;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }
        .hist-dl-btn:hover {
            background-color: #f3f4f6;
            border-color: #9ca3af;
            color: #111827;
        }
        .hist-dl-btn:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.25);
        }
        .hist-dl-btn-sm {
            padding: 4px 8px;
            font-size: 11px;
            gap: 4px;
        }
        .hist-dl-btn-top {
            padding: 8px 14px;
            font-size: 12px;
            border-color: #2563eb;
            color: #1d4ed8;
            background-color: #eff6ff;
        }
        .hist-dl-btn-top:hover {
            background-color: #dbeafe;
            border-color: #1d4ed8;
            color: #1e40af;
        }
        .dark .hist-dl-btn {
            background-color: #374151;
            border-color: #4b5563;
            color: #e5e7eb;
        }
        .dark .hist-dl-btn:hover {
            background-color: #4b5563;
            border-color: #6b7280;
            color: #ffffff;
        }
        .dark .hist-dl-btn-top {
            background-color: rgba(37, 99, 235, 0.2);
            border-color: #3b82f6;
            color: #bfdbfe;
        }
        .dark .hist-dl-btn-top:hover {
            background-color: rgba(37, 99, 235, 0.35);
            color: #ffffff;
        }
        .hist-dl-menu {
            position: fixed;
            z-index: 9999;
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 12px 28px rgba(17, 24, 39, 0.16), 0 2px 6px rgba(17, 24, 39, 0.08);
            overflow: hidden;
            font-family: Inter, Nunito, "Segoe UI", Arial, sans-serif;
        }
        .dark .hist-dl-menu {
            background-color: #1f2937;
            border-color: #374151;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.45);
        }
        .hist-dl-menu-head {
            padding: 9px 12px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: #4b5563;
            background-color: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }
        .dark .hist-dl-menu-head {
            color: #d1d5db;
            background-color: #111827;
            border-bottom-color: #374151;
        }
        .hist-dl-menu-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 12px;
            border-bottom: 1px solid #f3f4f6;
        }
        .hist-dl-menu-row:last-child { border-bottom: none; }
        .dark .hist-dl-menu-row { border-bottom-color: #374151; }
        .hist-dl-menu-info { min-width: 0; }
        .hist-dl-menu-label {
            font-size: 12px;
            font-weight: 600;
            color: #111827;
            line-height: 1.3;
        }
        .dark .hist-dl-menu-label { color: #f3f4f6; }
        .hist-dl-menu-desc {
            font-size: 10.5px;
            color: #6b7280;
            line-height: 1.3;
            margin-top: 1px;
        }
        .dark .hist-dl-menu-desc { color: #9ca3af; }
        .hist-dl-menu-formats {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
        }
        .hist-dl-pill {
            padding: 4px 7px;
            font-size: 10.5px;
            font-weight: 700;
            border-radius: 5px;
            border: 1px solid transparent;
            cursor: pointer;
            line-height: 1.2;
            transition: filter 0.12s ease, transform 0.08s ease;
        }
        .hist-dl-pill:hover { filter: brightness(0.95); }
        .hist-dl-pill:active { transform: scale(0.96); }
        .hist-dl-pill-pdf { background-color: #fee2e2; color: #b91c1c; border-color: #fecaca; }
        .hist-dl-pill-png { background-color: #e0f2fe; color: #0369a1; border-color: #bae6fd; }
        .hist-dl-pill-jpg { background-color: #fef3c7; color: #b45309; border-color: #fde68a; }
        .dark .hist-dl-pill-pdf { background-color: rgba(220, 38, 38, 0.22); color: #fca5a5; border-color: rgba(248, 113, 113, 0.4); }
        .dark .hist-dl-pill-png { background-color: rgba(2, 132, 199, 0.22); color: #7dd3fc; border-color: rgba(56, 189, 248, 0.4); }
        .dark .hist-dl-pill-jpg { background-color: rgba(217, 119, 6, 0.22); color: #fcd34d; border-color: rgba(251, 191, 36, 0.4); }
        .hist-dl-toast {
            position: fixed;
            right: 16px;
            bottom: 16px;
            z-index: 10000;
            max-width: 360px;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
            background-color: #1f2937;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22);
            opacity: 0;
            transform: translateY(8px);
            pointer-events: none;
            transition: opacity 0.18s ease, transform 0.18s ease;
        }
        .hist-dl-toast.is-visible { opacity: 1; transform: translateY(0); }
        .hist-dl-toast[data-type="success"] { background-color: #047857; }
        .hist-dl-toast[data-type="error"] { background-color: #b91c1c; }
        .hist-dl-toast[data-type="info"] { background-color: #4b5563; }
        .hist-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }
    </style>

    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                Analisa Historis &amp; Capaian Parkir
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Evaluasi capaian pendapatan parkir (Month to Month &amp; Year to Year) serta dinamika pertumbuhan Jukir &amp; Titik Parkir.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <button type="button" data-hist-export-menu="top" aria-haspopup="menu" aria-expanded="false"
                class="hist-dl-btn hist-dl-btn-top">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                <span>Unduh Laporan</span>
            </button>
            @if (auth()->check() && auth()->user()->role == 'admin')
                <button wire:click="forceSync" wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:ring-2 focus:ring-purple-300 rounded-lg shadow-xs transition-all cursor-pointer disabled:opacity-50">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span wire:loading.remove wire:target="forceSync">Sinkronisasi Ulang Data</span>
                    <span wire:loading wire:target="forceSync">Menyinkronkan...</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Flash Message for Sync -->
    @if (session()->has('message'))
        <div class="flex items-center gap-2.5 p-3.5 rounded-lg text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-950/60 dark:border-emerald-800 dark:text-emerald-300 shadow-xs">
            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- Top Navigation Tabs -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="grid grid-cols-2 sm:inline-flex p-1 bg-gray-100 dark:bg-gray-700/80 rounded-lg border border-gray-200 dark:border-gray-600">
            <button type="button"
                @click="switchTab('capaian')"
                :class="{ 'bg-blue-600 text-white shadow-xs': activeTab === 'capaian', 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white': activeTab !== 'capaian' }"
                class="flex items-center justify-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-bold rounded-lg transition-colors duration-150 focus:outline-none cursor-pointer">
                <svg class="w-4 h-4 mr-1.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Capaian Pendapatan</span>
            </button>
            <button type="button"
                @click="switchTab('operasional')"
                :class="{ 'bg-blue-600 text-white shadow-xs': activeTab === 'operasional', 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white': activeTab !== 'operasional' }"
                class="flex items-center justify-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-bold rounded-lg transition-colors duration-150 focus:outline-none cursor-pointer">
                <svg class="w-4 h-4 mr-1.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>Jukir &amp; Titik Parkir</span>
            </button>
        </div>
    </div>

    <!-- =================================================================== -->
    <!-- TAB 1: CAPAIAN PENDAPATAN (MoM & YoY)                               -->
    <!-- =================================================================== -->
    <div x-show="activeTab === 'capaian'" class="space-y-6">
        <!-- Filter Komponen Pendapatan -->
        <x-card class="p-4">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-bold tracking-wide text-gray-700 uppercase dark:text-gray-300">
                            Komponen Pendapatan
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            MoM sejak Jan {{ $years[0] }} &bull; YoY Tahunan sejak {{ $yearsAll[0] }}
                        </p>
                    </div>
                    <span wire:loading wire:target="jenis"
                        class="px-2.5 py-0.5 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full dark:bg-blue-950/60 dark:text-blue-300">
                        Memuat...
                    </span>
                </div>

                <!-- Mobile Dropdown (< 640px) -->
                <div class="w-full hist-mobile-select">
                    <select wire:model.live="jenis" aria-label="Pilih Komponen Pendapatan"
                        class="form-select text-xs font-semibold">
                        @foreach ($jenisOptions as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tablet & Desktop Pill Tabs (>= 640px) -->
                <div class="hist-desktop-pills flex-wrap items-center gap-2">
                    @foreach ($jenisOptions as $key => $label)
                        @php $active = $jenis === $key; @endphp
                        <button type="button" wire:click="$set('jenis', '{{ $key }}')"
                            class="px-3 py-1.5 text-xs font-semibold rounded-lg border transition-colors duration-150 focus:outline-none cursor-pointer {{ $active
                                ? 'bg-blue-600 text-white border-blue-600 shadow-xs'
                                : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>
        </x-card>

        <!-- Stat Cards Capaian (2x2 di Mobile, 4 kolom di Desktop) -->
        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <!-- Card 1: YTD Tahun Berjalan -->
            <x-card class="p-4 min-w-0">
                <p class="mb-1 text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">
                    {{ $jenisLabel }} {{ $currentYearRow['tahun'] ?? '' }}
                    <span class="block text-gray-400 text-[10px]">Periode {{ $ytdLabel }}</span>
                </p>
                <p class="mt-1 text-sm sm:text-lg font-bold font-mono-num text-gray-800 dark:text-white break-words">
                    {{ $fmtRp($currentYearRow['ytd'] ?? null) }}
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Total {{ $currentYearRow['jumlah_bulan'] ?? 0 }} bulan berjalan
                </p>
            </x-card>

            <!-- Card 2: YoY YTD -->
            <x-card class="p-4 min-w-0">
                <p class="mb-1 text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">
                    YoY YTD vs {{ ($currentYearRow['tahun'] ?? 0) - 1 }}
                    <span class="block text-gray-400 text-[10px]">Periode {{ $ytdLabel }}</span>
                </p>
                <div class="mt-1">
                    {!! $badge($currentYearRow['yoy_ytd'] ?? null) !!}
                </div>
                <p class="mt-1 text-xs font-mono-num text-gray-500 dark:text-gray-400 break-words">
                    {{ ($currentYearRow['tahun'] ?? 0) - 1 }}: {{ $fmtRp($currentYearRow['ytd_tahun_lalu'] ?? null) }}
                </p>
            </x-card>

            <!-- Card 3: MoM Bulan Terakhir -->
            <x-card class="p-4 min-w-0">
                <p class="mb-1 text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">
                    MoM {{ $lastMom['label'] ?? '-' }}
                    <span class="block text-gray-400 text-[10px]">
                        {{ !empty($lastMom['berjalan']) ? 'Bulan berjalan' : 'Bulan terakhir' }}
                    </span>
                </p>
                <div class="mt-1">
                    {!! $badge($lastMom['mom'] ?? null) !!}
                </div>
                <p class="mt-1 text-xs font-mono-num text-gray-500 dark:text-gray-400 break-words">
                    {{ $fmtRp($lastMom['nilai'] ?? null) }}
                </p>
            </x-card>

            <!-- Card 4: Capaian Target -->
            <x-card class="p-4 min-w-0 relative overflow-visible" x-data="{ openInfoTarget: false }">
                <div class="flex items-center justify-between mb-1">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 leading-tight">
                        Capaian Target {{ $currentYearRow['tahun'] ?? '' }}
                        <span class="block text-gray-400 text-[10px]">Terhadap target tahunan</span>
                    </p>
                    @if (!empty($currentYearRow['is_perubahan']))
                        <button type="button" @click.stop="openInfoTarget = !openInfoTarget"
                            title="Klik untuk melihat detail informasi perubahan target"
                            class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold text-blue-700 bg-blue-100 hover:bg-blue-200 rounded-full dark:bg-blue-900/60 dark:text-blue-300 dark:hover:bg-blue-800/80 transition-colors focus:outline-none cursor-pointer">
                            <span>Perubahan</span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                        </button>
                    @endif
                </div>

                @if (!empty($currentYearRow['is_perubahan']))
                    <div x-show="openInfoTarget" x-cloak @click.away="openInfoTarget = false"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        class="absolute right-0 top-10 z-30 w-72 sm:w-80 p-3.5 mt-1 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg shadow-xl text-xs text-left">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-200 dark:border-gray-700">
                            <span class="font-bold text-gray-700 dark:text-gray-100 flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Detail Perubahan Target
                            </span>
                            <button type="button" @click="openInfoTarget = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 font-bold text-sm leading-none cursor-pointer">&times;</button>
                        </div>
                        <div class="space-y-2 text-gray-600 dark:text-gray-300">
                            <div>
                                <span class="block text-[11px] text-gray-400 dark:text-gray-400">Tanggal Perubahan:</span>
                                <span class="font-semibold text-gray-700 dark:text-gray-100">
                                    {{ !empty($currentYearRow['tgl_perubahan_target']) ? date('d/m/Y', strtotime($currentYearRow['tgl_perubahan_target'])) : '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-[11px] text-gray-400 dark:text-gray-400">Dasar Hukum Perubahan:</span>
                                <p class="font-medium text-gray-700 dark:text-gray-100 leading-relaxed whitespace-normal break-words">
                                    {{ !empty($currentYearRow['dasar_hukum']) ? $currentYearRow['dasar_hukum'] : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
                @if ($currentYearRow['capaian_target'] ?? null)
                    <p class="mt-1 text-base sm:text-lg font-bold font-mono-num text-blue-600 dark:text-blue-400">
                        {{ number_format($currentYearRow['capaian_target'], 2, ',', '.') }}%
                    </p>
                    <p class="mt-1 text-xs font-mono-num text-gray-500 dark:text-gray-400 break-words">
                        Target: {{ $fmtRp($currentYearRow['target']) }}
                    </p>
                    @if (!empty($currentYearRow['is_perubahan']) && !empty($currentYearRow['target_awal']))
                        <p class="mt-0.5 text-[11px] font-mono-num text-gray-400 dark:text-gray-400 break-words">
                            Awal: {{ $fmtRp($currentYearRow['target_awal']) }} ({{ number_format($currentYearRow['capaian_target_awal'] ?? 0, 2, ',', '.') }}%)
                        </p>
                    @endif
                @else
                    <p class="mt-1 text-xs text-gray-400 italic">
                        Hanya untuk Total Pendapatan
                    </p>
                @endif
            </x-card>
        </div>

        <!-- 1. Grafik Month to Month -->
        <x-card class="p-4 sm:p-6 min-w-0 overflow-hidden">
            <div class="flex flex-col gap-2 mb-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-gray-800 dark:text-white leading-snug">
                        Capaian Month to Month (MoM) &mdash; {{ $jenisLabel }}
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Batang: nilai capaian per bulan. Garis: pertumbuhan dari bulan sebelumnya (%).
                    </p>
                </div>
                <!-- Filter Tahun Grafik MoM -->
                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex flex-wrap items-center gap-1.5" id="momYearFilterGroup" wire:ignore>
                        <button type="button" data-mom-year="all"
                            class="mom-year-btn px-2.5 py-1 text-xs font-semibold rounded-lg border bg-blue-600 text-white border-blue-600 cursor-pointer">
                            Semua
                        </button>
                        @foreach ($years as $y)
                            <button type="button" data-mom-year="{{ $y }}"
                                class="mom-year-btn px-2.5 py-1 text-xs font-semibold rounded-lg border bg-gray-50 text-gray-700 border-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 cursor-pointer">
                                {{ $y }}
                            </button>
                        @endforeach
                    </div>
                    <button type="button" data-hist-export-menu="chart_mom" aria-haspopup="menu" aria-expanded="false"
                        class="hist-dl-btn hist-dl-btn-sm" title="Unduh grafik MoM (PDF/PNG/JPG)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <span>Unduh</span>
                    </button>
                </div>
            </div>
            <div class="capaian-chart-lg" wire:ignore>
                <canvas id="chartCapaianMoM"></canvas>
            </div>
        </x-card>

        <!-- 2. YoY per Bulan -->
        <div class="grid gap-4 sm:gap-6 md:grid-cols-2">
            <x-card class="p-4 sm:p-6 min-w-0 overflow-hidden">
                <div class="hist-card-head mb-3">
                    <div class="min-w-0">
                        <h3 class="mb-1 text-sm sm:text-base font-bold text-gray-800 dark:text-white">
                            Perbandingan Bulanan Year on Year
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Perbandingan capaian bulan yang sama antar tahun (Jan &ndash; Des).
                        </p>
                    </div>
                    <button type="button" data-hist-export-menu="chart_yoy_monthly" aria-haspopup="menu" aria-expanded="false"
                        class="hist-dl-btn hist-dl-btn-sm" title="Unduh grafik perbandingan bulanan YoY (PDF/PNG/JPG)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <span>Unduh</span>
                    </button>
                </div>
                <div class="capaian-chart-md" wire:ignore>
                    <canvas id="chartCapaianYoYMonthly"></canvas>
                </div>
            </x-card>
            <x-card class="p-4 sm:p-6 min-w-0 overflow-hidden">
                <div class="hist-card-head mb-3">
                    <div class="min-w-0">
                        <h3 class="mb-1 text-sm sm:text-base font-bold text-gray-800 dark:text-white">
                            Pertumbuhan YoY per Bulan (%)
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Persentase kenaikan/penurunan dibanding bulan yang sama tahun sebelumnya.
                        </p>
                    </div>
                    <button type="button" data-hist-export-menu="chart_yoy_growth" aria-haspopup="menu" aria-expanded="false"
                        class="hist-dl-btn hist-dl-btn-sm" title="Unduh grafik pertumbuhan YoY (PDF/PNG/JPG)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <span>Unduh</span>
                    </button>
                </div>
                <div class="capaian-chart-md" wire:ignore>
                    <canvas id="chartCapaianYoYGrowth"></canvas>
                </div>
            </x-card>
        </div>

        <!-- 3. Year to Year (Grafik & Rekap Tahunan 2022 - Sekarang) -->
        <x-card class="p-4 sm:p-6 min-w-0 overflow-hidden">
            <div class="hist-card-head mb-3">
                <div class="min-w-0">
                    <h3 class="mb-1 text-sm sm:text-base font-bold text-gray-800 dark:text-white">
                        Tren Tahunan: Capaian Year to Year{{ $jenis === 'total' ? ', Target & Potensi' : '' }} ({{ $yearsAll[0] }} &ndash; {{ end($yearsAll) }})
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Perbandingan total setahun, periode {{ $ytdLabel }} (YTD){{ $jenis === 'total' ? ', Target, dan Potensi Tahunan' : '' }}.
                        Pertumbuhan tahun berjalan (*) dihitung menggunakan YTD agar sebanding.
                    </p>
                </div>
                <button type="button" data-hist-export-menu="chart_yearly" aria-haspopup="menu" aria-expanded="false"
                    class="hist-dl-btn hist-dl-btn-sm" title="Unduh grafik tren tahunan (PDF/PNG/JPG)">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    <span>Unduh</span>
                </button>
            </div>
            <div class="capaian-chart-lg mb-6" wire:ignore>
                <canvas id="chartCapaianYearly"></canvas>
            </div>

            <div class="hist-card-head mb-3">
                <h4 class="text-sm font-bold text-gray-700 dark:text-gray-200">
                    Rekap Year to Year ({{ $yearsAll[0] }} &ndash; {{ end($yearsAll) }})
                </h4>
                <button type="button" data-hist-export-menu="table_rekap_yearly" aria-haspopup="menu" aria-expanded="false"
                    class="hist-dl-btn hist-dl-btn-sm" title="Unduh tabel rekap Year to Year (PDF/PNG/JPG)">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    <span>Unduh</span>
                </button>
            </div>

            <!-- Tampilan Mobile: Kartu per Tahun (md:hidden) -->
            <div class="grid gap-3 md:hidden">
                @foreach ($yearlyReversed as $row)
                    <div class="p-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-200 dark:border-gray-700">
                            <div>
                                <span class="text-base font-bold font-mono-num text-gray-800 dark:text-white">{{ $row['tahun'] }}</span>
                                @if ($row['berjalan'])
                                    <span class="ml-1 px-2 py-0.5 text-xs font-medium text-amber-700 bg-amber-100 rounded-full dark:bg-amber-950/60 dark:text-amber-300">
                                        berjalan ({{ $row['jumlah_bulan'] }} bln)
                                    </span>
                                @endif
                            </div>
                            @if ($jenis === 'total' && $row['capaian_adjusted'] !== null)
                                <div class="text-right">
                                    <span class="px-2 py-0.5 text-xs font-bold font-mono-num text-blue-700 bg-blue-100 rounded-full dark:bg-blue-950/60 dark:text-blue-300">
                                        Capaian: {{ number_format($row['capaian_adjusted'], 2, ',', '.') }}%
                                    </span>
                                    @if (!empty($row['is_perubahan']) && !empty($row['capaian_awal']))
                                        <div class="text-[10px] font-mono-num text-gray-400 dark:text-gray-400 mt-0.5">
                                            Awal: {{ number_format($row['capaian_awal'], 2, ',', '.') }}%
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="p-2 bg-white rounded-lg dark:bg-gray-700">
                                <span class="block text-gray-500 dark:text-gray-400">Realisasi Setahun</span>
                                <span class="block mt-1 font-bold font-mono-num text-gray-800 dark:text-white">{{ $fmtRp($row['total']) }}</span>
                                <div class="mt-1">
                                    <span class="text-gray-400 mr-1">YoY:</span>{!! $badge($row['yoy']) !!}
                                </div>
                            </div>
                            <div class="p-2 bg-white rounded-lg dark:bg-gray-700">
                                <span class="block text-gray-500 dark:text-gray-400">YTD ({{ $ytdLabel }})</span>
                                <span class="block mt-1 font-bold font-mono-num text-gray-800 dark:text-white">{{ $fmtRp($row['ytd']) }}</span>
                                <div class="mt-1">
                                    <span class="text-gray-400 mr-1">YoY:</span>{!! $badge($row['yoy_ytd']) !!}
                                </div>
                            </div>
                        </div>

                        @if ($jenis === 'total')
                            <div class="grid grid-cols-2 gap-2 mt-2 text-xs">
                                <div class="p-2 bg-white rounded-lg dark:bg-gray-700 font-mono-num">
                                    <span class="block text-gray-500 dark:text-gray-400 font-sans">Target / Potensi</span>
                                    <span class="block mt-1 font-semibold text-gray-700 dark:text-gray-300">T: {{ $fmtRpShort($row['target']) }}</span>
                                    @if (!empty($row['is_perubahan']) && !empty($row['target_awal']))
                                        <span class="block text-[10px] text-gray-400 dark:text-gray-400">Awal: {{ $fmtRpShort($row['target_awal']) }}</span>
                                    @endif
                                    <span class="block text-blue-600 dark:text-blue-400">P: {{ $fmtRpShort($row['potensi']) }}</span>
                                </div>
                                <div class="p-2 bg-white rounded-lg dark:bg-gray-700">
                                    <span class="block text-gray-500 dark:text-gray-400">Pencapaian (Adjusted)</span>
                                    <span class="block mt-1 font-bold font-mono-num text-emerald-600 dark:text-emerald-400">{{ $fmtRp($row['pencapaian_adjusted']) }}</span>
                                </div>
                            </div>
                            @if ($row['target'])
                                <div class="mt-2 pt-2 border-t border-gray-200 dark:border-gray-600">
                                    <div class="w-full h-2 overflow-hidden bg-gray-200 rounded-full dark:bg-gray-600">
                                        <div class="h-2 bg-blue-600 rounded-full"
                                            style="width: {{ min(100, max(0, $row['capaian_adjusted'] ?? 0)) }}%;"></div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Tampilan Desktop: Tabel Lengkap (hidden md:block) -->
            <div class="hidden md:block w-full overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                <table class="w-full whitespace-nowrap text-xs text-left">
                    <thead>
                        <tr class="text-[11px] font-bold tracking-wide text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">Tahun</th>
                            <th class="px-4 py-3 text-right">Realisasi</th>
                            <th class="px-4 py-3 text-right">YoY</th>
                            <th class="px-4 py-3 text-right">YTD ({{ $ytdLabel }})</th>
                            <th class="px-4 py-3 text-right">YoY YTD</th>
                            @if ($jenis === 'total')
                                <th class="px-4 py-3 text-right">Pencapaian (Adjusted)</th>
                                <th class="px-4 py-3 text-right">Target</th>
                                <th class="px-4 py-3 text-right">Potensi</th>
                                <th class="px-4 py-3 text-right">Capaian (%)</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800 font-mono-num">
                        @foreach ($yearly as $row)
                            <tr class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3 font-bold text-gray-800 dark:text-white">
                                    {{ $row['tahun'] }}
                                    @if ($row['berjalan'])
                                        <span class="block text-[10px] font-sans font-normal text-gray-400">berjalan ({{ $row['jumlah_bulan'] }} bln)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-semibold">{{ $fmtRp($row['total']) }}</td>
                                <td class="px-4 py-3 text-right">{!! $badge($row['yoy']) !!}</td>
                                <td class="px-4 py-3 text-right">{{ $fmtRp($row['ytd']) }}</td>
                                <td class="px-4 py-3 text-right">{!! $badge($row['yoy_ytd']) !!}</td>
                                @if ($jenis === 'total')
                                    <td class="px-4 py-3 text-right text-emerald-600 dark:text-emerald-400 font-bold">{{ $fmtRp($row['pencapaian_adjusted']) }}</td>
                                    <td class="px-4 py-3 text-right text-gray-500">
                                        <div>{{ $fmtRp($row['target']) }}</div>
                                        @if (!empty($row['is_perubahan']) && !empty($row['target_awal']))
                                            <div class="text-[11px] font-mono-num text-gray-400 dark:text-gray-400 font-normal">
                                                Awal: {{ $fmtRp($row['target_awal']) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right text-blue-600 dark:text-blue-400 font-bold">{{ $fmtRp($row['potensi']) }}</td>
                                    <td class="px-4 py-3 text-right">
                                        @if ($row['capaian_adjusted'] !== null)
                                            <span class="px-2.5 py-0.5 text-xs font-bold text-blue-700 bg-blue-100 rounded-full dark:bg-blue-950/60 dark:text-blue-300">
                                                {{ number_format($row['capaian_adjusted'], 2, ',', '.') }}%
                                            </span>
                                            @if (!empty($row['is_perubahan']) && !empty($row['capaian_awal']))
                                                <div class="text-[11px] font-mono-num text-gray-400 dark:text-gray-400 mt-1 font-normal">
                                                    Awal: {{ number_format($row['capaian_awal'], 2, ',', '.') }}%
                                                </div>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        <!-- 4. Rincian Month to Month (Kartu di Mobile, Tabel di Desktop + Filter Tahun) -->
        <x-card class="p-4 sm:p-6 min-w-0 overflow-hidden" x-data="{ filterTahun: 'all', showAllMobile: false }">
            <div class="flex flex-col gap-3 mb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-gray-800 dark:text-white">
                        Rincian Month to Month &mdash; {{ $jenisLabel }}
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Perbandingan capaian setiap bulan sejak Jan {{ $years[0] }} terhadap bulan sebelumnya (MoM) dan tahun lalu (YoY).
                    </p>
                </div>

                <!-- Filter Tahun Rincian -->
                <div class="flex flex-wrap items-center gap-2">
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" @click="filterTahun = 'all'; window.__historisRincianYear = 'all'"
                            :class="{ 'bg-blue-600 text-white border-blue-600': filterTahun === 'all', 'bg-gray-50 text-gray-700 border-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600': filterTahun !== 'all' }"
                            class="px-3 py-1 text-xs font-semibold rounded-lg border transition-colors duration-150 focus:outline-none cursor-pointer">
                            Semua ({{ count($momReversed) }})
                        </button>
                        @foreach (array_reverse($years) as $y)
                            <button type="button" @click="filterTahun = '{{ $y }}'; window.__historisRincianYear = '{{ $y }}'"
                                :class="{ 'bg-blue-600 text-white border-blue-600': filterTahun === '{{ $y }}', 'bg-gray-50 text-gray-700 border-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600': filterTahun !== '{{ $y }}' }"
                                class="px-3 py-1 text-xs font-semibold rounded-lg border transition-colors duration-150 focus:outline-none cursor-pointer">
                                {{ $y }}
                            </button>
                        @endforeach
                    </div>
                    <button type="button" data-hist-export-menu="table_rincian_mom" aria-haspopup="menu" aria-expanded="false"
                        class="hist-dl-btn hist-dl-btn-sm" title="Unduh tabel rincian MoM (PDF/PNG/JPG)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <span>Unduh</span>
                    </button>
                </div>
            </div>

            <!-- Tampilan Mobile: Daftar Kartu Bulanan (md:hidden) -->
            <div class="grid gap-3 md:hidden">
                @foreach ($momReversed as $idx => $row)
                    <div x-show="(filterTahun === 'all' && (showAllMobile || {{ $idx }} < 12)) || filterTahun === '{{ $row['tahun'] }}'"
                        class="p-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-gray-800 dark:text-white">{{ $row['label'] }}</span>
                                @if ($row['berjalan'])
                                    <span class="px-2 py-0.5 text-[10px] font-medium text-amber-700 bg-amber-100 rounded dark:bg-amber-950/60 dark:text-amber-300">
                                        berjalan
                                    </span>
                                @endif
                            </div>
                            <span class="text-sm font-bold font-mono-num text-blue-600 dark:text-blue-400">
                                {{ $fmtRp($row['nilai']) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="p-2 bg-white rounded-lg dark:bg-gray-700">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-semibold text-gray-500 dark:text-gray-400">MoM</span>
                                    {!! $badge($row['mom']) !!}
                                </div>
                                <span class="block text-gray-400 font-mono-num truncate text-[11px]">
                                    Bln lalu: {{ $fmtRpShort($row['sebelumnya']) }}
                                </span>
                            </div>
                            <div class="p-2 bg-white rounded-lg dark:bg-gray-700">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-semibold text-gray-500 dark:text-gray-400">YoY</span>
                                    {!! $badge($row['yoy']) !!}
                                </div>
                                <span class="block text-gray-400 font-mono-num truncate text-[11px]">
                                    Thn lalu: {{ $fmtRpShort($row['tahun_lalu']) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if (count($momReversed) > 12)
                    <button type="button" x-show="filterTahun === 'all'" @click="showAllMobile = !showAllMobile"
                        class="w-full py-2 mt-1 text-xs font-semibold text-center text-blue-600 bg-blue-50 border border-blue-200 rounded-lg dark:bg-gray-700 dark:text-blue-300 dark:border-gray-600 focus:outline-none cursor-pointer">
                        <span x-text="showAllMobile ? 'Tampilkan 12 Bulan Terakhir Saja' : 'Tampilkan Semua Bulan ({{ count($momReversed) }} Bulan)'">
                            Tampilkan Semua Bulan ({{ count($momReversed) }} Bulan)
                        </span>
                    </button>
                @endif
            </div>

            <!-- Tampilan Desktop: Tabel Lengkap (hidden md:block) -->
            <div class="hidden md:block w-full overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                <table class="w-full whitespace-nowrap text-xs text-left">
                    <thead>
                        <tr class="text-[11px] font-bold tracking-wide text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3 sticky left-0 bg-gray-50 dark:bg-gray-800">Bulan</th>
                            <th class="px-4 py-3 text-right">Capaian</th>
                            <th class="px-4 py-3 text-right">Bulan Sebelumnya</th>
                            <th class="px-4 py-3 text-right">MoM</th>
                            <th class="px-4 py-3 text-right">Bulan Sama Tahun Lalu</th>
                            <th class="px-4 py-3 text-right">YoY</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800 font-mono-num">
                        @foreach ($momReversed as $row)
                            <tr x-show="filterTahun === 'all' || filterTahun === '{{ $row['tahun'] }}'"
                                class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-2.5 font-sans font-semibold sticky left-0 bg-white dark:bg-gray-800 text-gray-800 dark:text-white">
                                    {{ $row['label'] }}
                                    @if ($row['berjalan'])
                                        <span class="text-[10px] font-normal text-gray-400">(berjalan)</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-right font-semibold">{{ $fmtRp($row['nilai']) }}</td>
                                <td class="px-4 py-2.5 text-right text-gray-500">{{ $fmtRp($row['sebelumnya']) }}</td>
                                <td class="px-4 py-2.5 text-right">{!! $badge($row['mom']) !!}</td>
                                <td class="px-4 py-2.5 text-right text-gray-500">{{ $fmtRp($row['tahun_lalu']) }}</td>
                                <td class="px-4 py-2.5 text-right">{!! $badge($row['yoy']) !!}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>

    <!-- =================================================================== -->
    <!-- TAB 2: PERTUMBUHAN JUKIR & TITIK PARKIR                             -->
    <!-- =================================================================== -->
    <div x-show="activeTab === 'operasional'" x-cloak class="space-y-6">
        <!-- Stat Cards Operasional (3 Kartu: Jukir Aktif, Titik Aktif, Net Growth Titik) -->
        <div class="grid grid-cols-1 gap-3 sm:gap-4 md:grid-cols-3">
            <!-- Card 1: Jukir Aktif -->
            <x-card class="flex items-center p-4 min-w-0">
                <div class="p-3 mr-3.5 text-amber-600 bg-amber-50 rounded-lg dark:text-amber-400 dark:bg-amber-950/60 shrink-0">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 truncate">
                        Jukir Aktif ({{ $lastGrowth['tahun'] }})
                    </p>
                    <p class="text-lg sm:text-xl font-bold font-mono-num text-gray-800 dark:text-white">
                        {{ number_format($lastGrowth['jukir_aktif'], 0, ',', '.') }}
                        <span class="text-xs font-sans font-normal text-gray-400">Jukir</span>
                    </p>
                </div>
            </x-card>

            <!-- Card 2: Titik Aktif -->
            <x-card class="flex items-center p-4 min-w-0">
                <div class="p-3 mr-3.5 text-emerald-600 bg-emerald-50 rounded-lg dark:text-emerald-400 dark:bg-emerald-950/60 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 truncate">
                        Titik Aktif ({{ $lastGrowth['tahun'] }})
                    </p>
                    <p class="text-lg sm:text-xl font-bold font-mono-num text-gray-800 dark:text-white">
                        {{ number_format($lastGrowth['titik_aktif'], 0, ',', '.') }}
                        <span class="text-xs font-sans font-normal text-gray-400">Lokasi</span>
                    </p>
                </div>
            </x-card>

            <!-- Card 3: Net Growth Titik -->
            <x-card class="flex items-center p-4 min-w-0">
                <div class="p-3 mr-3.5 text-indigo-600 bg-indigo-50 rounded-lg dark:text-indigo-400 dark:bg-indigo-950/60 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 truncate">
                        Net Growth ({{ $lastGrowth['tahun'] }})
                    </p>
                    @php $netLatest = ($lastTitik['baru'] ?? 0) - ($lastTitik['dinonaktifkan'] ?? 0); @endphp
                    <p class="text-lg sm:text-xl font-bold font-mono-num {{ $netLatest >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                        {{ $netLatest >= 0 ? '+' . $netLatest : $netLatest }}
                        <span class="text-xs font-sans font-normal text-gray-400">Titik</span>
                    </p>
                </div>
            </x-card>
        </div>

        <!-- 1. Tren Pertumbuhan Jukir & Titik Aktif -->
        <x-card class="p-4 sm:p-6 min-w-0 overflow-hidden">
            <div class="hist-card-head mb-3">
                <h3 class="text-sm sm:text-base font-bold text-gray-800 dark:text-white">
                    Tren Pertumbuhan Jukir &amp; Titik Aktif ({{ $yearsAll[0] }} &ndash; {{ end($yearsAll) }})
                </h3>
                <button type="button" data-hist-export-menu="op_growth" aria-haspopup="menu" aria-expanded="false"
                    class="hist-dl-btn hist-dl-btn-sm" title="Unduh grafik &amp; tabel pertumbuhan jukir dan titik (PDF/PNG/JPG)">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    <span>Unduh</span>
                </button>
            </div>
            <div class="capaian-chart-md mb-4" wire:ignore>
                <canvas id="chartGrowth"></canvas>
            </div>
            <div class="w-full overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                <table class="w-full whitespace-nowrap text-xs text-left">
                    <thead>
                        <tr class="text-[11px] font-bold tracking-wide text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-2.5">Tahun</th>
                            <th class="px-4 py-2.5 text-right">Jukir Aktif</th>
                            <th class="px-4 py-2.5 text-right">Titik Aktif</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800 font-mono-num">
                        @foreach ($growthData as $row)
                            <tr class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-2.5 font-bold text-gray-800 dark:text-white">{{ $row['tahun'] }}</td>
                                <td class="px-4 py-2.5 text-right">
                                    <span class="px-2 py-0.5 text-[11px] font-bold text-amber-700 bg-amber-100 rounded-full dark:bg-amber-950/60 dark:text-amber-300">
                                        {{ number_format($row['jukir_aktif'], 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    <span class="px-2 py-0.5 text-[11px] font-bold text-emerald-700 bg-emerald-100 rounded-full dark:bg-emerald-950/60 dark:text-emerald-300">
                                        {{ number_format($row['titik_aktif'], 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>

        <!-- 2 & 3. Aktivitas Jukir & Dinamika Titik Parkir -->
        <div class="grid gap-4 sm:gap-6 md:grid-cols-2">
            <!-- Tren Registrasi & Non-Aktif Juru Parkir -->
            <x-card class="p-4 sm:p-6 min-w-0 overflow-hidden">
                <div class="hist-card-head mb-3">
                    <div class="min-w-0">
                        <h3 class="mb-1 text-sm sm:text-base font-bold text-gray-800 dark:text-white">
                            Tren Registrasi &amp; Non-Aktif Juru Parkir
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Klik angka pada tabel untuk melihat daftar detail jukir per tahun.
                        </p>
                    </div>
                    <button type="button" data-hist-export-menu="op_jukir" aria-haspopup="menu" aria-expanded="false"
                        class="hist-dl-btn hist-dl-btn-sm" title="Unduh grafik &amp; tabel registrasi/non-aktif jukir (PDF/PNG/JPG)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <span>Unduh</span>
                    </button>
                </div>
                <div class="capaian-chart-md mb-4" wire:ignore>
                    <canvas id="chartJukirActivity"></canvas>
                </div>
                <div class="w-full overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                    <table class="w-full whitespace-nowrap text-xs text-left">
                        <thead>
                            <tr class="text-[11px] font-bold tracking-wide text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                <th class="px-4 py-2.5">Tahun</th>
                                <th class="px-4 py-2.5 text-right">Jukir Terdaftar</th>
                                <th class="px-4 py-2.5 text-right">Jukir Non-Aktif</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800 font-mono-num">
                            @foreach ($jukirStats as $row)
                                <tr class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="px-4 py-2.5 font-bold text-gray-800 dark:text-white">{{ $row['tahun'] }}</td>
                                    <td class="px-4 py-2.5 text-right font-semibold text-blue-600 dark:text-blue-400">
                                        <a href="{{ route('analisa.historis.detail', ['tahun' => $row['tahun'], 'tipe' => 'jukir_terdaftar']) }}"
                                            class="underline hover:text-blue-800"
                                            title="Lihat daftar jukir terdaftar {{ $row['tahun'] }}">
                                            {{ number_format($row['reg'], 0, ',', '.') }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-semibold text-rose-600 dark:text-rose-400">
                                        <a href="{{ route('analisa.historis.detail', ['tahun' => $row['tahun'], 'tipe' => 'jukir_non_aktif']) }}"
                                            class="underline hover:text-rose-800"
                                            title="Lihat daftar jukir non-aktif {{ $row['tahun'] }}">
                                            {{ number_format($row['nonactive'], 0, ',', '.') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>

            <!-- Perbandingan Titik Baru vs Titik Dinonaktifkan -->
            <x-card class="p-4 sm:p-6 min-w-0 overflow-hidden">
                <div class="hist-card-head mb-3">
                    <div class="min-w-0">
                        <h3 class="mb-1 text-sm sm:text-base font-bold text-gray-800 dark:text-white">
                            Perbandingan Titik Baru vs Dinonaktifkan
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Klik angka pada tabel untuk melihat daftar detail titik lokasi per tahun.
                        </p>
                    </div>
                    <button type="button" data-hist-export-menu="op_titik" aria-haspopup="menu" aria-expanded="false"
                        class="hist-dl-btn hist-dl-btn-sm" title="Unduh grafik &amp; tabel titik baru vs dinonaktifkan (PDF/PNG/JPG)">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <span>Unduh</span>
                    </button>
                </div>
                <div class="capaian-chart-md mb-4" wire:ignore>
                    <canvas id="chartTitikActivity"></canvas>
                </div>
                <div class="w-full overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                    <table class="w-full whitespace-nowrap text-xs text-left">
                        <thead>
                            <tr class="text-[11px] font-bold tracking-wide text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                                <th class="px-4 py-2.5">Tahun</th>
                                <th class="px-4 py-2.5 text-right">Titik Baru</th>
                                <th class="px-4 py-2.5 text-right">Dinonaktifkan</th>
                                <th class="px-4 py-2.5 text-right">Net Growth</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800 font-mono-num">
                            @foreach ($titikStats as $row)
                                <tr class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="px-4 py-2.5 font-bold text-gray-800 dark:text-white">{{ $row['tahun'] }}</td>
                                    <td class="px-4 py-2.5 text-right font-semibold text-blue-600 dark:text-blue-400">
                                        <a href="{{ route('analisa.historis.detail', ['tahun' => $row['tahun'], 'tipe' => 'titik_baru']) }}"
                                            class="underline hover:text-blue-800"
                                            title="Lihat daftar titik baru {{ $row['tahun'] }}">
                                            {{ number_format($row['baru'], 0, ',', '.') }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-semibold text-rose-600 dark:text-rose-400">
                                        <a href="{{ route('analisa.historis.detail', ['tahun' => $row['tahun'], 'tipe' => 'titik_non_aktif']) }}"
                                            class="underline hover:text-rose-800"
                                            title="Lihat daftar titik dinonaktifkan {{ $row['tahun'] }}">
                                            {{ number_format($row['dinonaktifkan'], 0, ',', '.') }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-2.5 text-right">
                                        @php
                                            $net = $row['baru'] - $row['dinonaktifkan'];
                                            $badgeClass = $net >= 0
                                                ? 'text-emerald-700 bg-emerald-100 dark:bg-emerald-950/60 dark:text-emerald-300'
                                                : 'text-rose-700 bg-rose-100 dark:bg-rose-950/60 dark:text-rose-300';
                                        @endphp
                                        <span class="px-2 py-0.5 font-bold rounded-full text-[11px] {{ $badgeClass }}">
                                            {{ $net >= 0 ? "+$net" : $net }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
    </div>

    <!-- Chart.js dengan Lazy Initialization per Tab -->
    <script src="{{ asset('js/historis-export.js') }}?v={{ filemtime(public_path('js/historis-export.js')) }}"></script>
    <script>
        (function() {
            window.loadChartJs && window.loadChartJs();
            function bootHistorisCharts() {
                if (typeof Chart === 'undefined') {
                    if (window.loadChartJs) {
                        window.loadChartJs().then(bootHistorisCharts);
                    } else {
                        setTimeout(bootHistorisCharts, 50);
                    }
                    return;
                }
                initAllHistorisCharts();
            }

            function initAllHistorisCharts() {
                const isDark = () => {
                    try {
                        const stored = window.localStorage.getItem('dark');
                        if (stored !== null) return JSON.parse(stored) === true;
                    } catch (e) {}
                    return document.documentElement.classList.contains('theme-dark') ||
                        document.documentElement.classList.contains('dark');
                };
                const isMobile = () => window.innerWidth < 640;
                const tickColor = () => isDark() ? '#9ca3af' : '#6b7280';
                const gridColor = () => isDark() ? '#374151' : '#e5e7eb';
                const palette = ['#2563eb', '#0694a2', '#f97316', '#e3a008', '#10b981', '#e74694', '#7e3af2'];
                const nf = new Intl.NumberFormat('id-ID');

                let currentCapaian = @json($capaianPayload);
                let currentOperasional = {
                    growthData: @json($growthData),
                    jukirStats: @json($jukirStats),
                    titikStats: @json($titikStats)
                };

                let activeMomYear = 'all';
                let capaianCharts = [];
                let operasionalCharts = [];
                let capaianRendered = false;
                let operasionalRendered = false;

                const fmtRpShort = (v) => {
                    const a = Math.abs(v);
                    const prefix = isMobile() ? '' : 'Rp ';
                    if (a >= 1e9) return prefix + (v / 1e9).toFixed(1).replace('.', ',') + 'M';
                    if (a >= 1e6) return prefix + (v / 1e6).toFixed(0) + 'Jt';
                    if (a >= 1e3) return prefix + (v / 1e3).toFixed(0) + 'Rb';
                    return prefix + v;
                };
                const fmtPct = (v) => (v > 0 ? '+' : '') + v.toFixed(2).replace('.', ',') + '%';

                function tooltipLabel(ctx) {
                    let label = ctx.dataset.label ? ctx.dataset.label + ': ' : '';
                    const v = ctx.parsed.y;
                    if (v === null || v === undefined) return label + '-';
                    if (ctx.dataset.isCount) return label + nf.format(v);
                    if (ctx.dataset.label === 'Target' && currentCapaian && currentCapaian.yearly) {
                        const row = currentCapaian.yearly[ctx.dataIndex];
                        if (row && row.is_perubahan && row.target_awal) {
                            const lines = [
                                label + 'Rp ' + nf.format(v),
                                'Target Awal: Rp ' + nf.format(row.target_awal)
                            ];
                            if (row.dasar_hukum) {
                                lines.push('Dasar: ' + row.dasar_hukum);
                            }
                            return lines;
                        }
                    }
                    return label + (ctx.dataset.isPct ? fmtPct(v) : 'Rp ' + nf.format(v));
                }

                function baseOptions(extraScales = {}, maxXTicks = null, isCountAxis = false) {
                    const mobile = isMobile();
                    const fontSize = mobile ? 9 : 11;
                    return {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: tickColor(),
                                    boxWidth: mobile ? 8 : 12,
                                    padding: mobile ? 8 : 12,
                                    font: { size: mobile ? 10 : 11 }
                                }
                            },
                            tooltip: {
                                padding: mobile ? 6 : 10,
                                titleFont: { size: mobile ? 11 : 12 },
                                bodyFont: { size: mobile ? 10 : 12 },
                                callbacks: { label: tooltipLabel }
                            }
                        },
                        scales: Object.assign({
                            x: {
                                grid: { display: false },
                                ticks: {
                                    color: tickColor(),
                                    font: { size: fontSize },
                                    maxRotation: mobile ? 50 : 40,
                                    minRotation: 0,
                                    autoSkip: true,
                                    maxTicksLimit: maxXTicks || (mobile ? 7 : 18)
                                }
                            },
                            y: {
                                grid: { color: gridColor() },
                                ticks: {
                                    color: tickColor(),
                                    font: { size: fontSize },
                                    maxTicksLimit: mobile ? 5 : 8,
                                    callback: isCountAxis ? (v) => nf.format(v) : fmtRpShort
                                }
                            }
                        }, extraScales)
                    };
                }

                function getPctAxis() {
                    const mobile = isMobile();
                    return {
                        y1: {
                            position: 'right',
                            grid: { drawOnChartArea: false },
                            ticks: {
                                color: tickColor(),
                                font: { size: mobile ? 9 : 11 },
                                maxTicksLimit: mobile ? 5 : 8,
                                callback: (v) => v + '%'
                            }
                        }
                    };
                }

                // Render Tab 1: Grafik Capaian Pendapatan
                function renderCapaian(d) {
                    if (!d || !document.getElementById('chartCapaianMoM')) return;
                    currentCapaian = d;
                    capaianCharts.forEach(c => c.destroy());
                    capaianCharts = [];

                    const mobile = isMobile();
                    const filteredMom = activeMomYear === 'all'
                        ? d.mom
                        : d.mom.filter(r => String(r.tahun) === String(activeMomYear));

                    // 1. MoM
                    capaianCharts.push(new Chart(document.getElementById('chartCapaianMoM'), {
                        data: {
                            labels: filteredMom.map(r => r.label + (r.berjalan ? '*' : '')),
                            datasets: [{
                                type: 'line',
                                label: 'MoM (%)',
                                data: filteredMom.map(r => r.mom),
                                isPct: true,
                                yAxisID: 'y1',
                                borderColor: '#f97316',
                                backgroundColor: '#f97316',
                                borderWidth: mobile ? 1.75 : 2,
                                pointRadius: mobile ? 2 : 3,
                                tension: 0.3,
                                order: 0
                            }, {
                                type: 'bar',
                                label: d.jenisLabel,
                                data: filteredMom.map(r => r.nilai),
                                backgroundColor: filteredMom.map(r => {
                                    const c = palette[d.years.indexOf(r.tahun) % palette.length];
                                    return r.berjalan ? c + '66' : c + 'cc';
                                }),
                                borderRadius: 3,
                                yAxisID: 'y',
                                order: 1
                            }]
                        },
                        options: baseOptions(getPctAxis(), activeMomYear === 'all' ? (mobile ? 8 : 18) : 12)
                    }));

                    // 2. YoY per bulan
                    capaianCharts.push(new Chart(document.getElementById('chartCapaianYoYMonthly'), {
                        type: 'line',
                        data: {
                            labels: d.bulanLabels,
                            datasets: d.years.map((y, i) => ({
                                label: String(y),
                                data: d.yoyMonthly[y],
                                borderColor: palette[i % palette.length],
                                backgroundColor: palette[i % palette.length] + '22',
                                borderWidth: mobile ? 2 : 3,
                                pointRadius: mobile ? 2 : 3,
                                tension: 0.3,
                                spanGaps: false
                            }))
                        },
                        options: baseOptions({}, 12)
                    }));

                    // 3. Pertumbuhan YoY per bulan (%)
                    const growthOpts = baseOptions({}, 12);
                    growthOpts.scales.y.ticks.callback = (v) => v + '%';
                    capaianCharts.push(new Chart(document.getElementById('chartCapaianYoYGrowth'), {
                        type: 'bar',
                        data: {
                            labels: d.bulanLabels,
                            datasets: d.years.map((y, i) => ({
                                label: y + ' vs ' + (y - 1),
                                isPct: true,
                                data: d.bulanLabels.map((_, idx) => {
                                    const row = d.mom.find(r => r.tahun === y && r.bulan === idx + 1);
                                    return row ? row.yoy : null;
                                }),
                                backgroundColor: palette[i % palette.length] + 'cc',
                                borderRadius: 3
                            }))
                        },
                        options: growthOpts
                    }));

                    // 4. Year to Year (2022 - Sekarang)
                    const yearlyDatasets = [{
                        type: 'line',
                        label: 'Pertumbuhan YoY (%)',
                        data: d.yearly.map(r => r.berjalan ? r.yoy_ytd : r.yoy),
                        isPct: true,
                        yAxisID: 'y1',
                        borderColor: '#f97316',
                        backgroundColor: '#f97316',
                        borderWidth: 2,
                        tension: 0.3,
                        order: 0
                    }, {
                        type: 'bar',
                        label: 'Realisasi Setahun',
                        data: d.yearly.map(r => r.total),
                        backgroundColor: '#2563ebcc',
                        borderRadius: 3,
                        order: 3
                    }, {
                        type: 'bar',
                        label: 'YTD (' + d.ytdLabel + ')',
                        data: d.yearly.map(r => r.ytd),
                        backgroundColor: '#0694a2cc',
                        borderRadius: 3,
                        order: 4
                    }];
                    if (d.jenis === 'total') {
                        yearlyDatasets.push({
                            type: 'line',
                            label: 'Target',
                            data: d.yearly.map(r => r.target),
                            borderColor: '#9ca3af',
                            backgroundColor: 'transparent',
                            borderDash: [5, 5],
                            borderWidth: 2,
                            pointRadius: mobile ? 3 : 4,
                            order: 1
                        });
                        yearlyDatasets.push({
                            type: 'line',
                            label: 'Potensi',
                            data: d.yearly.map(r => r.potensi),
                            borderColor: '#10b981',
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            pointRadius: mobile ? 3 : 4,
                            tension: 0.3,
                            order: 2
                        });
                    }
                    capaianCharts.push(new Chart(document.getElementById('chartCapaianYearly'), {
                        data: {
                            labels: d.yearly.map(r => r.tahun + (r.berjalan ? '*' : '')),
                            datasets: yearlyDatasets
                        },
                        options: baseOptions(getPctAxis(), 8)
                    }));

                    capaianRendered = true;
                }

                // Render Tab 2: Grafik Pertumbuhan Jukir & Titik Parkir
                function renderOperasional(op) {
                    if (!op || !document.getElementById('chartGrowth')) return;
                    currentOperasional = op;
                    operasionalCharts.forEach(c => c.destroy());
                    operasionalCharts = [];

                    const mobile = isMobile();

                    // 1. Chart Growth
                    operasionalCharts.push(new Chart(document.getElementById('chartGrowth'), {
                        type: 'line',
                        data: {
                            labels: op.growthData.map(r => r.tahun),
                            datasets: [{
                                label: 'Jukir Aktif',
                                data: op.growthData.map(r => r.jukir_aktif),
                                isCount: true,
                                borderColor: '#f97316',
                                backgroundColor: '#f9731622',
                                borderWidth: mobile ? 2 : 3,
                                tension: 0.35,
                                fill: true
                            }, {
                                label: 'Titik Aktif',
                                data: op.growthData.map(r => r.titik_aktif),
                                isCount: true,
                                borderColor: '#10b981',
                                backgroundColor: '#10b98122',
                                borderWidth: mobile ? 2 : 3,
                                tension: 0.35,
                                fill: true
                            }]
                        },
                        options: baseOptions({}, 8, true)
                    }));

                    // 2. Chart Jukir Activity
                    operasionalCharts.push(new Chart(document.getElementById('chartJukirActivity'), {
                        type: 'line',
                        data: {
                            labels: op.jukirStats.map(r => r.tahun),
                            datasets: [{
                                label: 'Jukir Terdaftar',
                                data: op.jukirStats.map(r => r.reg),
                                isCount: true,
                                borderColor: '#2563eb',
                                backgroundColor: '#2563eb22',
                                borderWidth: mobile ? 2 : 3,
                                tension: 0.35,
                                fill: true
                            }, {
                                label: 'Jukir Non-Aktif',
                                data: op.jukirStats.map(r => r.nonactive),
                                isCount: true,
                                borderColor: '#ef4444',
                                backgroundColor: '#ef444422',
                                borderWidth: mobile ? 2 : 3,
                                tension: 0.35,
                                fill: true
                            }]
                        },
                        options: baseOptions({}, 8, true)
                    }));

                    // 3. Chart Titik Activity
                    operasionalCharts.push(new Chart(document.getElementById('chartTitikActivity'), {
                        type: 'line',
                        data: {
                            labels: op.titikStats.map(r => r.tahun),
                            datasets: [{
                                label: 'Titik Baru',
                                data: op.titikStats.map(r => r.baru),
                                isCount: true,
                                borderColor: '#2563eb',
                                backgroundColor: '#2563eb22',
                                borderWidth: mobile ? 2 : 3,
                                tension: 0.35,
                                fill: true
                            }, {
                                label: 'Titik Dinonaktifkan',
                                data: op.titikStats.map(r => r.dinonaktifkan),
                                isCount: true,
                                borderColor: '#ef4444',
                                backgroundColor: '#ef444422',
                                borderWidth: mobile ? 2 : 3,
                                tension: 0.35,
                                fill: true
                            }]
                        },
                        options: baseOptions({}, 8, true)
                    }));

                    operasionalRendered = true;
                }

                function bindMomYearButtons() {
                    const buttons = document.querySelectorAll('.mom-year-btn');
                    buttons.forEach(btn => {
                        btn.onclick = function() {
                            activeMomYear = this.getAttribute('data-mom-year');
                            buttons.forEach(b => {
                                const isActive = b.getAttribute('data-mom-year') === activeMomYear;
                                b.className = 'mom-year-btn px-2.5 py-1 text-xs font-semibold rounded-lg border cursor-pointer ' + (
                                    isActive
                                        ? 'bg-blue-600 text-white border-blue-600'
                                        : 'bg-gray-50 text-gray-700 border-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600'
                                );
                            });
                            renderCapaian(currentCapaian);
                        };
                    });
                }

                window.__historisRincianYear = window.__historisRincianYear || 'all';
                if (window.HistorisExport && typeof window.HistorisExport.setStateGetter === 'function') {
                    window.HistorisExport.setStateGetter(() => ({
                        activeTab: window.__historisActiveTab || 'capaian',
                        capaian: currentCapaian,
                        operasional: currentOperasional,
                        momYear: activeMomYear,
                        rincianYear: window.__historisRincianYear || 'all'
                    }));
                }

                const initialTab = window.__historisActiveTab || 'capaian';
                if (initialTab === 'capaian') {
                    renderCapaian(currentCapaian);
                } else {
                    renderOperasional(currentOperasional);
                }
                bindMomYearButtons();

                function activateTab(tab) {
                    const runTab = () => {
                        if (tab === 'capaian') {
                            if (!capaianRendered) {
                                renderCapaian(currentCapaian);
                            }
                            capaianCharts.forEach(c => {
                                c.resize();
                                c.update('none');
                            });
                        } else if (tab === 'operasional') {
                            if (!operasionalRendered) {
                                renderOperasional(currentOperasional);
                            }
                            operasionalCharts.forEach(c => {
                                c.resize();
                                c.update('none');
                            });
                        }
                    };

                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            runTab();
                            setTimeout(runTab, 60);
                        });
                    });
                }

                window.addEventListener('historis-tab-changed', (e) => {
                    if (window.HistorisExport && typeof window.HistorisExport.closeMenu === 'function') {
                        window.HistorisExport.closeMenu();
                    }
                    activateTab(e.detail);
                });

                if (window.ResizeObserver) {
                    const chartObserver = new ResizeObserver((entries) => {
                        for (const entry of entries) {
                            if (entry.contentRect && entry.contentRect.width > 0) {
                                const canvas = entry.target.querySelector('canvas');
                                if (canvas) {
                                    const chart = window.Chart?.getChart?.(canvas);
                                    if (chart && (chart.width === 0 || chart.height === 0)) {
                                        chart.resize();
                                        chart.update('none');
                                    }
                                }
                            }
                        }
                    });
                    document.querySelectorAll('.capaian-chart-lg, .capaian-chart-md').forEach(el => {
                        chartObserver.observe(el);
                    });
                }

                const handleCapaianUpdated = (payload) => {
                    const data = Array.isArray(payload) ? (payload[0] || {}) : payload;
                    if (!data || !data.mom) return;
                    currentCapaian = data;
                    renderCapaian(data);
                    bindMomYearButtons();
                };

                const handleHistorisUpdate = (payload) => {
                    const d = Array.isArray(payload) ? (payload[0] || {}) : payload;
                    if (!d || !d.growthData) return;
                    if (d.capaian) {
                        currentCapaian = d.capaian;
                    }
                    currentOperasional = {
                        growthData: d.growthData,
                        jukirStats: d.jukirStats,
                        titikStats: d.titikStats
                    };
                    capaianRendered = false;
                    operasionalRendered = false;
                    const active = window.__historisActiveTab || 'capaian';
                    if (active === 'capaian') renderCapaian(currentCapaian);
                    else renderOperasional(currentOperasional);
                };

                window.addEventListener('capaian-parkir-updated', (e) => handleCapaianUpdated(e.detail));
                window.addEventListener('updateHistorisCharts', (e) => handleHistorisUpdate(e.detail));

                document.addEventListener('livewire:initialized', () => {
                    if (window.Livewire) {
                        window.Livewire.on('capaian-parkir-updated', handleCapaianUpdated);
                        window.Livewire.on('updateHistorisCharts', handleHistorisUpdate);
                    }
                });

                let resizeTimer = null;
                let lastMobileState = isMobile();
                window.addEventListener('resize', () => {
                    clearTimeout(resizeTimer);
                    resizeTimer = setTimeout(() => {
                        if (isMobile() !== lastMobileState) {
                            lastMobileState = isMobile();
                            const active = window.__historisActiveTab || 'capaian';
                            capaianRendered = false;
                            operasionalRendered = false;
                            if (active === 'capaian') renderCapaian(currentCapaian);
                            else renderOperasional(currentOperasional);
                        }
                    }, 150);
                });

                const observer = new MutationObserver(() => {
                    const active = window.__historisActiveTab || 'capaian';
                    capaianRendered = false;
                    operasionalRendered = false;
                    if (active === 'capaian') renderCapaian(currentCapaian);
                    else renderOperasional(currentOperasional);
                });
                observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', bootHistorisCharts);
            } else {
                bootHistorisCharts();
            }
        })();
    </script>
</div>
