<div class="space-y-6 text-left">
    {{-- ─── Center Screen Blur Loading Overlay ─────────────────────── --}}
    <div wire:loading.flex
        wire:target="periode,setPeriode,bulan,startDate,endDate,referenceDate,chartMetric,setChartMetric,chartType,setChartType,toggleHideEmptyDays,statusFilter,setStatusFilter,sortBy,search"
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
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Memperbarui tren harian &amp; grafik...</p>
            </div>
        </div>
    </div>

    {{-- ─── 1. Page Header ───────────────────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                    Analisa Tren Harian
                </h2>
                <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50">
                    {{ $summary['periodeLabel'] }}
                </span>
                @if ($hideEmptyDays)
                    <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/60">
                        Hari Aktif Saja
                    </span>
                @endif
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Monitoring tren penerimaan setoran retribusi parkir non-tunai harian, komparasi rata-rata setoran, dan rekap juru parkir.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-center">
            <button type="button" wire:click="exportCsv"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-lg shadow-xs shadow-emerald-500/20 transition-all cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Unduh CSV</span>
            </button>
        </div>
    </div>

    {{-- ─── Main Container Card ──────────────────────────────────────── --}}
    <x-card class="overflow-hidden">

        {{-- ─── 2. Unified Filter & Control Toolbar ──────────────────── --}}
        <div
            class="p-4 sm:p-5 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
            <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4">

                {{-- Left Side: Filter Periode & Tanggal Acuan --}}
                <div class="flex flex-wrap items-end gap-3.5">
                    <div>
                        <p
                            class="text-[11px] font-bold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">
                            Periode
                        </p>
                        <div class="inline-flex p-0.5 bg-gray-200/70 dark:bg-gray-700 rounded-lg">
                            <button type="button" wire:click="setPeriode('7_hari')"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $periode === '7_hari' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                7 Hari
                            </button>
                            <button type="button" wire:click="setPeriode('14_hari')"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $periode === '14_hari' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                14 Hari
                            </button>
                            <button type="button" wire:click="setPeriode('30_hari')"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $periode === '30_hari' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                30 Hari
                            </button>
                            <button type="button" wire:click="setPeriode('bulan_ini')"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $periode === 'bulan_ini' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                Per Bulan
                            </button>
                            <button type="button" wire:click="setPeriode('kustom')"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $periode === 'kustom' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                Kustom
                            </button>
                        </div>
                    </div>

                    {{-- Date Inputs Inline --}}
                    @if ($periode === 'bulan_ini')
                        <div>
                            <p
                                class="text-[11px] font-bold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">
                                Pilih Bulan
                            </p>
                            <select wire:model.live="bulan"
                                class="form-select text-xs py-1.5 px-3 rounded-lg border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 font-semibold text-gray-700 dark:text-gray-200">
                                @foreach ($availableMonths as $ym)
                                    <option value="{{ $ym }}">
                                        {{ \Carbon\Carbon::parse($ym . '-01')->isoFormat('MMMM YYYY') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @elseif ($periode === 'kustom')
                        <div>
                            <p
                                class="text-[11px] font-bold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">
                                Rentang Tanggal
                            </p>
                            <div class="flex items-center gap-2">
                                <input type="date" wire:model.live="startDate" max="{{ $maxAvailableDate }}"
                                    class="form-input text-xs py-1.5 px-2.5 rounded-lg border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 font-medium">
                                <span class="text-xs font-bold text-gray-400">s/d</span>
                                <input type="date" wire:model.live="endDate" max="{{ $maxAvailableDate }}"
                                    class="form-input text-xs py-1.5 px-2.5 rounded-lg border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 font-medium">
                            </div>
                        </div>
                    @else
                        <div>
                            <p
                                class="text-[11px] font-bold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">
                                Tanggal Acuan (s/d)
                            </p>
                            <input type="date" wire:model.live="referenceDate" max="{{ $maxAvailableDate }}"
                                class="form-input text-xs py-1.5 px-3 rounded-lg border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 font-medium"
                                title="Tanggal Acuan">
                        </div>
                    @endif
                </div>

                {{-- Right Side: Tampilan Grafik, Model, & Toggle Hari Kosong --}}
                <div class="flex flex-wrap items-end gap-3">
                    {{-- Tampilan Metrik --}}
                    <div>
                        <p
                            class="text-[11px] font-bold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">
                            Tampilkan
                        </p>
                        <div class="inline-flex p-0.5 bg-gray-200/70 dark:bg-gray-700 rounded-lg">
                            <button type="button" wire:click="setChartMetric('both')"
                                class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $chartMetric === 'both' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                Semua
                            </button>
                            <button type="button" wire:click="setChartMetric('rp')"
                                class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $chartMetric === 'rp' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                Setoran (Rp)
                            </button>
                            <button type="button" wire:click="setChartMetric('trx')"
                                class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $chartMetric === 'trx' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                Transaksi (Trx)
                            </button>
                        </div>
                    </div>

                    {{-- Model Grafik: Garis / Batang --}}
                    <div>
                        <p
                            class="text-[11px] font-bold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">
                            Tipe Grafik
                        </p>
                        <div class="inline-flex p-0.5 bg-gray-200/70 dark:bg-gray-700 rounded-lg">
                            <button type="button" wire:click="setChartType('line')" title="Diagram Garis"
                                class="flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $chartType === 'line' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                                </svg>
                                <span>Garis</span>
                            </button>
                            <button type="button" wire:click="setChartType('bar')" title="Diagram Batang"
                                class="flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $chartType === 'bar' ? 'bg-white dark:bg-gray-600 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                </svg>
                                <span>Batang</span>
                            </button>
                        </div>
                    </div>

                    {{-- Toggle Sembunyikan Hari Nihil --}}
                    <div>
                        <p
                            class="text-[11px] font-bold text-gray-500 dark:text-gray-400 mb-1.5 uppercase tracking-wider">
                            Filter Hari
                        </p>
                        <button type="button" wire:click="toggleHideEmptyDays"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg border transition-all cursor-pointer {{ $hideEmptyDays ? 'bg-amber-500 hover:bg-amber-600 text-white border-amber-500 shadow-xs' : 'bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 border-gray-200 dark:border-gray-600' }}"
                            title="{{ $hideEmptyDays ? 'Tampilkan semua hari kalender' : 'Sembunyikan hari tanpa transaksi (nihil)' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                @if ($hideEmptyDays)
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                @endif
                            </svg>
                            <span>{{ $hideEmptyDays ? 'Hari Aktif Saja' : 'Semua Hari' }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ─── 3. KPI Summary Cards ────────────────────────────────────── --}}
        <div
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">

            {{-- Card 1: Total Pendapatan --}}
            <div
                class="bg-white dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-700 shadow-xs relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-600 via-blue-500 to-sky-400"></div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Total Pendapatan</span>
                    <div
                        class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-600 dark:text-purple-100 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2.5">
                    <div class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white font-mono-num">
                        Rp {{ number_format($summary['grandTotalRp']) }}
                    </div>
                </div>
                <div
                    class="mt-3 pt-2.5 border-t border-gray-200 dark:border-gray-600 flex items-center justify-between text-[11px]">
                    <span
                        class="inline-flex items-center gap-1.5 font-semibold text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-950/60 px-2 py-0.5 rounded-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        {{ $summary['activeDaysCount'] }} Hari Aktif
                    </span>
                    <span class="text-gray-400 dark:text-gray-400">Periode {{ $summary['totalCalendarDays'] }} hari</span>
                </div>
            </div>

            {{-- Card 2: Rata-rata Setoran Harian --}}
            <div
                class="bg-white dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-700 shadow-xs relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Rata-rata Setoran</span>
                    <div
                        class="w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-500 text-orange-500 dark:text-orange-100 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2.5">
                    <div class="text-xl sm:text-2xl font-bold tracking-tight text-amber-600 dark:text-amber-400 font-mono-num">
                        Rp {{ number_format($summary['avgDailyRp']) }}
                        <span class="text-xs font-normal text-gray-400 dark:text-gray-400 font-sans">/hari aktif</span>
                    </div>
                </div>
                <div
                    class="mt-3 pt-2.5 border-t border-gray-200 dark:border-gray-600 flex items-center justify-between text-[11px] text-gray-500 dark:text-gray-400">
                    <span>Rerata Kalender:</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200 font-mono-num">
                        Rp {{ number_format($summary['avgCalendarDailyRp']) }}
                    </span>
                </div>
            </div>

            {{-- Card 3: Total Transaksi --}}
            <div
                class="bg-white dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-700 shadow-xs relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-cyan-500"></div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Total Transaksi</span>
                    <div
                        class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-950/60 text-cyan-600 dark:text-cyan-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2.5">
                    <div class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white font-mono-num">
                        {{ number_format($summary['grandTotalTrx']) }}
                        <span class="text-xs font-normal text-gray-400 dark:text-gray-400 font-sans">transaksi</span>
                    </div>
                </div>
                <div
                    class="mt-3 pt-2.5 border-t border-gray-200 dark:border-gray-600 flex items-center justify-between text-[11px] text-gray-500 dark:text-gray-400">
                    <span>Rerata: <strong
                            class="text-gray-700 dark:text-gray-200 font-semibold font-mono-num">~{{ number_format($summary['avgDailyTrx']) }}</strong>/hari</span>
                    <span class="font-mono-num">Rp {{ number_format($summary['avgPerTrxAll']) }}/trx</span>
                </div>
            </div>

            {{-- Card 4: Setoran Tertinggi --}}
            <div
                class="bg-white dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-700 shadow-xs relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Setoran Tertinggi</span>
                    <div
                        class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2.5">
                    @if ($summary['peakDay'])
                        <div class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white font-mono-num">
                            Rp {{ number_format($summary['peakDay']['total_rp']) }}
                        </div>
                    @else
                        <div class="text-sm font-semibold text-gray-400 py-1">Tidak ada data</div>
                    @endif
                </div>
                <div
                    class="mt-3 pt-2.5 border-t border-gray-200 dark:border-gray-600 flex items-center justify-between text-[11px]">
                    @if ($summary['peakDay'])
                        <span
                            class="inline-flex items-center gap-1.5 font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-950/60 px-2 py-0.5 rounded-md">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ $summary['peakDay']['hari'] }}, {{ $summary['peakDay']['short_label'] }}
                        </span>
                        <span class="text-gray-400 dark:text-gray-400 font-mono-num">
                            {{ number_format($summary['peakDay']['total_trx']) }} Trx &bull; {{ $summary['peakDay']['total_jukir'] }} Jukir
                        </span>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- ─── 4. Chart Section ────────────────────────────────────────── --}}
        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600 dark:bg-blue-400 inline-block"></span>
                    <h4 class="text-xs font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider">
                        Grafik Tren Harian &amp; Garis Rata-rata
                    </h4>
                    @if ($hideEmptyDays)
                        <span
                            class="text-[11px] font-medium text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 border border-amber-200 dark:border-amber-800 px-2 py-0.5 rounded-full">
                            Hari nihil disembunyikan
                        </span>
                    @endif
                </div>

                {{-- Color-Coded Badges (Legend) --}}
                <div class="flex items-center gap-4 text-xs text-gray-600 dark:text-gray-300 flex-wrap">
                    @if ($chartMetric === 'both' || $chartMetric === 'rp')
                        <span class="flex items-center gap-1.5 font-medium">
                            <span class="w-3 h-3 rounded-xs bg-blue-600 inline-block"></span>
                            <span>Setoran Harian (Rp)</span>
                        </span>
                        <span class="flex items-center gap-1.5 font-medium text-amber-600 dark:text-amber-400">
                            <span class="w-4 border-t-2 border-dashed border-amber-500 inline-block"></span>
                            <span>Rerata: <strong class="font-mono-num">Rp {{ number_format($summary['avgDailyRp']) }}</strong></span>
                        </span>
                    @endif
                    @if ($chartMetric === 'both' || $chartMetric === 'trx')
                        <span class="flex items-center gap-1.5 font-medium text-cyan-600 dark:text-cyan-400">
                            <span class="w-3 h-3 rounded-xs bg-cyan-500 inline-block"></span>
                            <span>Jumlah Transaksi (Trx)</span>
                        </span>
                    @endif
                </div>
            </div>

            {{-- Canvas Container --}}
            <div wire:ignore class="relative w-full h-[300px] sm:h-[340px]">
                <canvas id="chartAnalisaHarian"></canvas>
            </div>
        </div>

        {{-- ─── 5. Detail Table Section ─────────────────────────────────── --}}
        <div>
            {{-- Table Toolbar --}}
            <div
                class="px-4 sm:px-6 py-3.5 bg-gray-50 dark:bg-gray-800 flex flex-col sm:flex-row items-center justify-between gap-3 border-b border-gray-200 dark:border-gray-700">
                <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                    {{-- Search Box --}}
                    <div class="relative w-full sm:w-60">
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="Cari tanggal atau hari..."
                            class="form-input text-xs pl-8 pr-3 py-1.5 rounded-lg border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700">
                        <svg class="w-3.5 h-3.5 absolute left-2.5 top-2.5 text-gray-400" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    {{-- Status Filter Chips --}}
                    <div class="inline-flex p-0.5 bg-gray-200/70 dark:bg-gray-700 rounded-lg text-xs">
                        <button type="button" wire:click="setStatusFilter('all')"
                            class="px-2.5 py-1 font-semibold rounded-lg transition-all cursor-pointer {{ $statusFilter === 'all' && !$hideEmptyDays ? 'bg-blue-600 text-white shadow-xs' : 'text-gray-600 dark:text-gray-300 hover:text-gray-800 dark:hover:text-white' }}">
                            Semua
                        </button>
                        <button type="button" wire:click="setStatusFilter('diatas')"
                            class="px-2.5 py-1 font-semibold rounded-lg transition-all cursor-pointer {{ $statusFilter === 'diatas' ? 'bg-emerald-600 text-white shadow-xs' : 'text-emerald-700 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-gray-600/60' }}">
                            &uarr; Di Atas Rerata
                        </button>
                        <button type="button" wire:click="setStatusFilter('dibawah')"
                            class="px-2.5 py-1 font-semibold rounded-lg transition-all cursor-pointer {{ $statusFilter === 'dibawah' ? 'bg-rose-600 text-white shadow-xs' : 'text-rose-700 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-gray-600/60' }}">
                            &darr; Di Bawah Rerata
                        </button>
                        @if (!$hideEmptyDays)
                            <button type="button" wire:click="setStatusFilter('nihil')"
                                class="px-2.5 py-1 font-semibold rounded-lg transition-all cursor-pointer {{ $statusFilter === 'nihil' ? 'bg-gray-700 text-white shadow-xs' : 'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}">
                                Nihil (0)
                            </button>
                        @endif
                    </div>
                </div>

                <div
                    class="flex items-center justify-between sm:justify-end gap-2 w-full sm:w-auto text-xs text-gray-500 dark:text-gray-400">
                    <span>Menampilkan <strong class="text-gray-700 dark:text-gray-200">{{ count($dailyRecords) }}</strong> hari</span>
                </div>
            </div>

            {{-- Table Container --}}
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-gray-600 dark:text-gray-300">
                    <thead
                        class="bg-gray-50 dark:bg-gray-700/80 text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider text-[11px] border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-3 sm:px-4 py-3 whitespace-nowrap sticky left-0 z-20 max-md:max-w-none max-md:overflow-visible bg-gray-50 dark:bg-gray-700 border-r border-gray-200 dark:border-gray-600 cursor-pointer select-none hover:text-purple-600 dark:hover:text-purple-400"
                                wire:click="sortBy('tanggal')">
                                <div class="flex items-center gap-1">
                                    <span>Tanggal &amp; Hari</span>
                                    @if ($sortField === 'tanggal')
                                        <span
                                            class="text-blue-600 dark:text-blue-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 py-3 text-right whitespace-nowrap cursor-pointer select-none hover:text-purple-600 dark:hover:text-purple-400"
                                wire:click="sortBy('total_jukir')">
                                <div class="flex items-center justify-end gap-1">
                                    <span>Jukir Aktif</span>
                                    @if ($sortField === 'total_jukir')
                                        <span
                                            class="text-blue-600 dark:text-blue-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 py-3 text-right whitespace-nowrap cursor-pointer select-none text-cyan-600 dark:text-cyan-400"
                                wire:click="sortBy('total_trx')">
                                <div class="flex items-center justify-end gap-1">
                                    <span>Jumlah Transaksi</span>
                                    @if ($sortField === 'total_trx')
                                        <span
                                            class="text-blue-600 dark:text-blue-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 py-3 text-right whitespace-nowrap cursor-pointer select-none text-blue-600 dark:text-blue-400 font-bold"
                                wire:click="sortBy('total_rp')">
                                <div class="flex items-center justify-end gap-1">
                                    <span>Total Setoran (Rp)</span>
                                    @if ($sortField === 'total_rp')
                                        <span
                                            class="text-blue-600 dark:text-blue-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                    @endif
                                </div>
                            </th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">
                                Rerata / Trx
                            </th>
                            <th class="px-4 py-3 text-right whitespace-nowrap">
                                Selisih vs Rerata Harian
                            </th>
                            <th class="px-4 py-3 text-center whitespace-nowrap">
                                Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700/70">
                        @forelse ($dailyRecords as $item)
                            <tr
                                class="group hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors {{ !$item['is_active'] ? 'bg-gray-50/70 dark:bg-gray-800/80 text-gray-400 dark:text-gray-500' : '' }}">
                                <td class="px-3 sm:px-4 py-2.5 font-medium whitespace-nowrap sticky left-0 z-10 max-md:max-w-none max-md:overflow-visible border-r border-gray-200 dark:border-gray-700 {{ !$item['is_active'] ? 'bg-gray-50 dark:bg-gray-800' : 'bg-white dark:bg-gray-800' }} group-hover:bg-gray-50 dark:group-hover:bg-gray-700">
                                    <div class="font-bold {{ !$item['is_active'] ? 'text-gray-500 dark:text-gray-400' : 'text-gray-700 dark:text-gray-100' }}">
                                        <span class="sm:hidden">{{ $item['hari'] }}, {{ $item['short_label'] }}</span>
                                        <span class="hidden sm:inline">{{ $item['label'] }}</span>
                                    </div>
                                    <div class="text-[11px] text-gray-400 font-mono-num">{{ $item['tanggal'] }}</div>
                                </td>
                                <td class="px-4 py-2.5 text-right font-semibold font-mono-num">
                                    {{ number_format($item['total_jukir']) }}
                                </td>
                                <td class="px-4 py-2.5 text-right font-semibold text-cyan-600 dark:text-cyan-400 font-mono-num">
                                    {{ number_format($item['total_trx']) }}
                                    <span class="text-gray-400 font-normal font-sans text-[11px]">Trx</span>
                                </td>
                                <td
                                    class="px-4 py-2.5 text-right font-bold text-gray-800 dark:text-white whitespace-nowrap font-mono-num">
                                    Rp {{ number_format($item['total_rp']) }}
                                </td>
                                <td
                                    class="px-4 py-2.5 text-right text-gray-500 dark:text-gray-400 whitespace-nowrap font-mono-num">
                                    Rp {{ number_format($item['avg_per_trx']) }}
                                </td>
                                <td
                                    class="px-4 py-2.5 text-right font-bold whitespace-nowrap font-mono-num {{ $item['diff_from_avg'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    @if ($item['is_active'])
                                        {{ $item['diff_from_avg'] >= 0 ? '+' : '' }}Rp
                                        {{ number_format($item['diff_from_avg']) }}
                                        <span
                                            class="text-[11px] font-normal">({{ $item['diff_from_avg'] >= 0 ? '+' : '' }}{{ $item['pct_from_avg'] }}%)</span>
                                    @else
                                        <span class="text-gray-400 font-normal">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2.5 text-center whitespace-nowrap">
                                    @if ($item['status'] === 'diatas')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300">
                                            &uarr; Di Atas Rerata
                                        </span>
                                    @elseif ($item['status'] === 'dibawah')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 dark:bg-rose-950/70 dark:text-rose-300">
                                            &darr; Di Bawah Rerata
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400">
                                            Nihil
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                                    Tidak ada data transaksi harian yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot
                        class="bg-gray-50/90 dark:bg-gray-700 font-bold text-gray-700 dark:text-white border-t-2 border-gray-200 dark:border-gray-600">
                        <tr>
                            <td class="px-3 sm:px-4 py-3 whitespace-nowrap sticky left-0 z-20 max-md:max-w-none max-md:overflow-visible bg-gray-50 dark:bg-gray-700 border-r border-gray-200 dark:border-gray-600">
                                <span class="sm:hidden">Total / Rerata</span>
                                <span class="hidden sm:inline">TOTAL &amp; RATA-RATA</span>
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num">
                                ~{{ number_format($summary['avgDailyJukir']) }} <span
                                    class="text-[11px] font-normal font-sans text-gray-500 dark:text-gray-400">/hari</span>
                            </td>
                            <td class="px-4 py-3 text-right text-cyan-600 dark:text-cyan-400 font-mono-num">
                                {{ number_format($summary['grandTotalTrx']) }} Trx
                            </td>
                            <td class="px-4 py-3 text-right text-blue-600 dark:text-blue-400 font-mono-num">
                                Rp {{ number_format($summary['grandTotalRp']) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num">
                                Rp {{ number_format($summary['avgPerTrxAll']) }}
                            </td>
                            <td class="px-4 py-3 text-right text-amber-600 dark:text-amber-400 font-mono-num">
                                Rp {{ number_format($summary['avgDailyRp']) }} <span
                                    class="text-[11px] font-normal font-sans">/hari</span>
                            </td>
                            <td class="px-4 py-3 text-center text-[11px] text-gray-500 dark:text-gray-400 font-mono-num">
                                {{ $summary['activeDaysCount'] }} / {{ $summary['totalCalendarDays'] }} Hari
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </x-card>

    {{-- ─── 6. Client Chart.js Logic (Livewire 4 & Sijukir Theme) ────── --}}
    @push('scripts')
        <script>
            (function() {
                window.loadChartJs && window.loadChartJs();
                let chartInstance = null;
                let themeObserver = null;

                function getThemeColors() {
                    const isDark = document.documentElement.classList.contains('dark') ||
                        document.documentElement.classList.contains('theme-dark') ||
                        document.body.classList.contains('dark');
                    return {
                        isDark: isDark,
                        textColor: isDark ? '#cbd5e1' : '#475569',
                        gridColor: isDark ? 'rgba(51, 65, 85, 0.45)' : 'rgba(226, 232, 240, 0.8)',
                    };
                }

                function updateChartTheme() {
                    if (!chartInstance) return;
                    const theme = getThemeColors();
                    if (chartInstance.options?.scales) {
                        if (chartInstance.options.scales.y) {
                            chartInstance.options.scales.y.ticks.color = theme.textColor;
                            chartInstance.options.scales.y.grid.color = theme.gridColor;
                        }
                        if (chartInstance.options.scales.x) {
                            chartInstance.options.scales.x.ticks.color = theme.textColor;
                        }
                    }
                    chartInstance.update('none');
                }

                function observeThemeChanges() {
                    if (themeObserver) return;
                    themeObserver = new MutationObserver(function() {
                        updateChartTheme();
                    });
                    themeObserver.observe(document.documentElement, {
                        attributes: true,
                        attributeFilter: ['class']
                    });
                }

                function renderChart(data, type, metric) {
                    const canvas = document.getElementById('chartAnalisaHarian');
                    if (!canvas || !data) return;

                    if (chartInstance) {
                        chartInstance.destroy();
                        chartInstance = null;
                    }

                    const theme = getThemeColors();
                    const isMobile = window.innerWidth < 640;

                    const scales = {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            beginAtZero: true,
                            ticks: {
                                color: theme.textColor,
                                font: {
                                    size: isMobile ? 9 : 10,
                                    weight: '500',
                                    family: "'Inter', sans-serif"
                                },
                                callback: function(val) {
                                    if (metric === 'trx') return val >= 1000 ? (val / 1000) + 'k' : val;
                                    return val >= 1000000 ? (val / 1000000) + ' Jt' : (val >= 1000 ? (val / 1000) +
                                        'k' : val);
                                }
                            },
                            grid: {
                                color: theme.gridColor,
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                color: theme.textColor,
                                font: {
                                    size: isMobile ? 9 : 10,
                                    weight: '500',
                                    family: "'Inter', sans-serif"
                                },
                                maxRotation: 45,
                                minRotation: 0,
                                autoSkip: true,
                                maxTicksLimit: isMobile ? 7 : 16,
                            },
                            grid: {
                                display: false
                            }
                        }
                    };

                    if (metric === 'both') {
                        scales.y1 = {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            beginAtZero: true,
                            ticks: {
                                color: '#06b6d4',
                                font: {
                                    size: isMobile ? 9 : 10,
                                    weight: '600',
                                    family: "'Inter', sans-serif"
                                },
                                callback: function(val) {
                                    return val >= 1000 ? (val / 1000) + 'k Trx' : val + ' Trx';
                                }
                            },
                            grid: {
                                drawOnChartArea: false
                            }
                        };
                    }

                    chartInstance = new Chart(canvas.getContext('2d'), {
                        type: type || 'line',
                        data: {
                            labels: data.labels || [],
                            datasets: data.datasets || [],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false,
                            },
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(15, 23, 42, 0.95)',
                                    titleColor: '#ffffff',
                                    bodyColor: '#e2e8f0',
                                    padding: 10,
                                    boxPadding: 4,
                                    cornerRadius: 10,
                                    titleFont: {
                                        size: 12,
                                        weight: 'bold',
                                        family: "'Inter', sans-serif"
                                    },
                                    bodyFont: {
                                        size: 11,
                                        family: "'Inter', sans-serif"
                                    },
                                    callbacks: {
                                        label: function(ctx) {
                                            const val = ctx.parsed.y || 0;
                                            const dsLabel = ctx.dataset.label || '';
                                            if (dsLabel.includes('Rp') || dsLabel.includes('Setoran') || dsLabel
                                                .includes('Rata-rata') || dsLabel.includes('Rerata')) {
                                                return ` ${dsLabel}: Rp ${val.toLocaleString('id-ID')}`;
                                            }
                                            return ` ${dsLabel}: ${val.toLocaleString('id-ID')} Trx`;
                                        }
                                    }
                                }
                            },
                            scales: scales,
                        }
                    });

                    observeThemeChanges();
                }

                function initWhenReady() {
                    if (typeof Chart === 'undefined') {
                        if (window.loadChartJs) {
                            window.loadChartJs().then(initWhenReady);
                        } else {
                            setTimeout(initWhenReady, 50);
                        }
                        return;
                    }
                    renderChart(@json($chartData), '{{ $chartType }}', '{{ $chartMetric }}');
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initWhenReady);
                } else {
                    initWhenReady();
                }

                window.addEventListener('theme-changed', function() {
                    updateChartTheme();
                });

                const handleUpdateEvent = (payload) => {
                    if (!payload) return;
                    const data = Array.isArray(payload) ? payload[0] : payload;
                    const chartData = data?.chartData ?? data?.[0]?.chartData;
                    const chartType = data?.chartType ?? data?.[0]?.chartType ?? '{{ $chartType }}';
                    const chartMetric = data?.chartMetric ?? data?.[0]?.chartMetric ?? '{{ $chartMetric }}';
                    if (chartData) {
                        if (typeof Chart === 'undefined' && window.loadChartJs) {
                            window.loadChartJs().then(() => renderChart(chartData, chartType, chartMetric));
                        } else {
                            renderChart(chartData, chartType, chartMetric);
                        }
                    }
                };

                window.addEventListener('updateAnalisaHarianChart', function(e) {
                    handleUpdateEvent(e.detail);
                });

                document.addEventListener('livewire:initialized', function() {
                    if (window.Livewire) {
                        window.Livewire.on('updateAnalisaHarianChart', function(event) {
                            handleUpdateEvent(event);
                        });
                    }
                });

                window.addEventListener('resize', function() {
                    if (chartInstance) {
                        const isMobile = window.innerWidth < 640;
                        chartInstance.options.scales.x.ticks.maxTicksLimit = isMobile ? 7 : 16;
                        chartInstance.update('none');
                    }
                });
            })();
        </script>
    @endpush
</div>
