<div class="space-y-6 text-left">
    <!-- Header Page & Title -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data QRIS</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Analisa QRIS
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Monitoring tren dan volume transaksi pembayaran parkir non-tunai berbasis QRIS (Motor Rp 1.000, Mobil Rp 2.000, &amp; QRIS Dinamis).
            </p>
        </div>
    </div>

    <!-- Main Card Container -->
    <div
        class="bg-white dark:bg-slate-900 rounded-2xl shadow-xs border border-slate-200/80 dark:border-slate-800 overflow-hidden">
        {{-- ─── Filter Bar ─────────────────────────────────────────────── --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-800/80 bg-slate-50/50 dark:bg-slate-900/50">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                {{-- Group Left: Pengirim & Periode --}}
                <div class="flex flex-wrap items-center gap-4">
                    {{-- Filter Pengirim --}}
                    <div>
                        <p
                            class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">
                            Pengirim
                        </p>
                        <div class="inline-flex p-0.5 bg-slate-200/70 dark:bg-slate-800 rounded-xl">
                            <button type="button" wire:click="setFilterSender('disensor')"
                                class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $filterSender === 'disensor' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                </svg>
                                Disensor
                            </button>
                            <button type="button" wire:click="setFilterSender('semua')"
                                class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $filterSender === 'semua' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                                </svg>
                                Semua
                            </button>
                        </div>
                    </div>

                    {{-- Filter Periode --}}
                    <div>
                        <p
                            class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">
                            Periode
                        </p>
                        <div class="inline-flex p-0.5 bg-slate-200/70 dark:bg-slate-800 rounded-xl">
                            <button type="button" wire:click="setPeriode('7_hari')"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $periode === '7_hari' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                                7 Hari
                            </button>
                            <button type="button" wire:click="setPeriode('1_bulan')"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $periode === '1_bulan' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                                1 Bulan
                            </button>
                            <button type="button" wire:click="setPeriode('1_tahun')"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $periode === '1_tahun' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                                1 Tahun
                            </button>
                            <button type="button" wire:click="setPeriode('kustom')"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $periode === 'kustom' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                                Kustom
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Group Right: Tipe Grafik & Tanggal/Tahun Filter --}}
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Tipe Grafik --}}
                    <div>
                        <p
                            class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">
                            Tipe Grafik
                        </p>
                        <div class="inline-flex p-0.5 bg-slate-200/70 dark:bg-slate-800 rounded-xl">
                            <button type="button" wire:click="setChartType('bar')" title="Diagram Batang"
                                class="flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $chartType === 'bar' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                                </svg>
                                <span>Batang</span>
                            </button>
                            <button type="button" wire:click="setChartType('line')" title="Diagram Garis"
                                class="flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $chartType === 'line' ? 'bg-white dark:bg-slate-700 text-blue-600 dark:text-blue-300 shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                                </svg>
                                <span>Garis</span>
                            </button>
                        </div>
                    </div>

                    {{-- Komparasi Toggle (Hanya 1 Tahun) --}}
                    @if ($periode === '1_tahun')
                        <div>
                            <p
                                class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">
                                Komparasi
                            </p>
                            <button type="button" wire:click="toggleComparing"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-xl border transition-all cursor-pointer {{ $isComparing ? 'bg-amber-500 hover:bg-amber-600 text-white border-amber-500 shadow-xs' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                                </svg>
                                <span>Bandingkan</span>
                                @if ($isComparing)
                                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                @endif
                            </button>
                        </div>
                    @endif

                    {{-- Selector Input (Tahun / Rentang Tanggal / Tanggal Acuan) --}}
                    <div>
                        @if ($periode === '1_tahun')
                            @if ($isComparing)
                                <p
                                    class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">
                                    Pilih Tahun
                                </p>
                                <div class="flex items-center gap-2">
                                    <select wire:model.live="tahun"
                                        class="form-select text-xs py-1.5 px-2.5 rounded-xl border-purple-300 dark:border-purple-600 font-semibold text-purple-700 dark:text-purple-300 bg-white dark:bg-slate-800">
                                        @foreach ($availableYears as $yr)
                                            <option value="{{ $yr }}">{{ $yr }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-xs font-black text-slate-400">VS</span>
                                    <select wire:model.live="tahunPembanding"
                                        class="form-select text-xs py-1.5 px-2.5 rounded-xl border-amber-300 dark:border-amber-600 font-semibold text-amber-700 dark:text-amber-300 bg-white dark:bg-slate-800">
                                        @foreach ($availableYears as $yr)
                                            <option value="{{ $yr }}"
                                                {{ (int) $yr === (int) $tahun ? 'disabled' : '' }}>{{ $yr }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <p
                                    class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">
                                    Tahun
                                </p>
                                <select wire:model.live="tahun"
                                    class="form-select text-xs py-1.5 px-3 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 font-semibold text-slate-800 dark:text-slate-200">
                                    @foreach ($availableYears as $yr)
                                        <option value="{{ $yr }}">{{ $yr }}</option>
                                    @endforeach
                                </select>
                            @endif
                        @elseif ($periode === 'kustom')
                            <p
                                class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">
                                Rentang Tanggal
                            </p>
                            <div class="flex items-center gap-2">
                                <input type="date" wire:model.live="startDate" max="{{ $maxAvailableDate }}"
                                    class="form-input text-xs py-1.5 px-2.5 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                                <span class="text-xs font-bold text-slate-400">s/d</span>
                                <input type="date" wire:model.live="endDate" max="{{ $maxAvailableDate }}"
                                    class="form-input text-xs py-1.5 px-2.5 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                            </div>
                        @else
                            <p
                                class="text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1.5 uppercase tracking-wider">
                                Tanggal Acuan
                            </p>
                            <input type="date" wire:model.live="referenceDate" max="{{ $maxAvailableDate }}"
                                class="form-input text-xs py-1.5 px-3 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Notice jika data filter disensor tidak tersedia di tahun historis --}}
        @if (!empty($summary['notice']))
            <div
                class="mx-4 sm:mx-6 mt-4 p-3 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 flex items-center gap-2.5 text-xs text-amber-800 dark:text-amber-300">
                <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                </svg>
                <span>{{ $summary['notice'] }}</span>
            </div>
        @endif

        {{-- ─── KPI Cards ───────────────────────────────────────────────── --}}
        <div class="p-4 sm:p-6">
            @if (!empty($summary['isComparing']))
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
                    {{-- Card 1: Total Transaksi YoY --}}
                    <div
                        class="rounded-2xl border border-purple-200/80 dark:border-purple-900/50 bg-purple-50/40 dark:bg-slate-800/60 p-4 relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-bold text-purple-700 dark:text-purple-300 uppercase tracking-wider">Total
                                Transaksi</span>
                            @if ($summary['diffTotalTrx'] >= 0)
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-950/60 px-2 py-0.5 rounded-full">
                                    +{{ $summary['growthTotalTrx'] }}% &uarr;
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-rose-700 dark:text-rose-300 bg-rose-100 dark:bg-rose-950/60 px-2 py-0.5 rounded-full">
                                    {{ $summary['growthTotalTrx'] }}% &darr;
                                </span>
                            @endif
                        </div>
                        <div class="mt-3 space-y-1.5">
                            <div class="flex items-baseline justify-between">
                                <span
                                    class="text-xs font-semibold text-purple-600 dark:text-purple-400">{{ $summary['year1'] }}:</span>
                                <span class="text-lg font-black text-slate-900 dark:text-white font-mono-num">
                                    {{ number_format($summary['tot1Trx']) }} <span
                                        class="text-xs font-normal text-slate-500">trx</span>
                                </span>
                            </div>
                            <div
                                class="flex items-baseline justify-between border-t border-purple-100 dark:border-slate-700/80 pt-1.5">
                                <span
                                    class="text-xs font-semibold text-amber-600 dark:text-amber-400">{{ $summary['year2'] }}:</span>
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300 font-mono-num">
                                    {{ number_format($summary['tot2Trx']) }} <span
                                        class="text-xs font-normal text-slate-500">trx</span>
                                </span>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2 font-medium">
                            Selisih: <strong
                                class="{{ $summary['diffTotalTrx'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} font-mono-num">{{ $summary['diffTotalTrx'] >= 0 ? '+' : '' }}{{ number_format($summary['diffTotalTrx']) }}
                                trx</strong>
                        </p>
                    </div>

                    {{-- Card 2: Total Pendapatan YoY --}}
                    <div
                        class="rounded-2xl border border-amber-200/80 dark:border-amber-900/50 bg-amber-50/40 dark:bg-slate-800/60 p-4 relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-bold text-amber-700 dark:text-amber-300 uppercase tracking-wider">Total
                                Pendapatan</span>
                            @if ($summary['diffTotalRp'] >= 0)
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-950/60 px-2 py-0.5 rounded-full">
                                    +{{ $summary['growthTotalRp'] }}% &uarr;
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-rose-700 dark:text-rose-300 bg-rose-100 dark:bg-rose-950/60 px-2 py-0.5 rounded-full">
                                    {{ $summary['growthTotalRp'] }}% &darr;
                                </span>
                            @endif
                        </div>
                        <div class="mt-3 space-y-1.5">
                            <div class="flex items-baseline justify-between">
                                <span
                                    class="text-xs font-semibold text-purple-600 dark:text-purple-400">{{ $summary['year1'] }}:</span>
                                <span class="text-lg font-black text-slate-900 dark:text-white font-mono-num">
                                    Rp {{ number_format($summary['tot1Rp']) }}
                                </span>
                            </div>
                            <div
                                class="flex items-baseline justify-between border-t border-amber-100 dark:border-slate-700/80 pt-1.5">
                                <span
                                    class="text-xs font-semibold text-amber-600 dark:text-amber-400">{{ $summary['year2'] }}:</span>
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-300 font-mono-num">
                                    Rp {{ number_format($summary['tot2Rp']) }}
                                </span>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2 font-medium">
                            Selisih: <strong
                                class="{{ $summary['diffTotalRp'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} font-mono-num">{{ $summary['diffTotalRp'] >= 0 ? '+' : '' }}Rp
                                {{ number_format($summary['diffTotalRp']) }}</strong>
                        </p>
                    </div>

                    {{-- Card 3: Motor (1k) YoY --}}
                    <div
                        class="rounded-2xl border border-cyan-200/80 dark:border-cyan-900/50 bg-cyan-50/40 dark:bg-slate-800/60 p-4 relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-bold text-cyan-700 dark:text-cyan-300 uppercase tracking-wider">Motor
                                (Rp 1.000)</span>
                            @if ($summary['diffMotorTrx'] >= 0)
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-950/60 px-2 py-0.5 rounded-full">
                                    +{{ $summary['growthMotorTrx'] }}% &uarr;
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-rose-700 dark:text-rose-300 bg-rose-100 dark:bg-rose-950/60 px-2 py-0.5 rounded-full">
                                    {{ $summary['growthMotorTrx'] }}% &darr;
                                </span>
                            @endif
                        </div>
                        <div class="mt-3 space-y-1.5">
                            <div class="flex items-baseline justify-between">
                                <span
                                    class="text-xs font-semibold text-purple-600 dark:text-purple-400">{{ $summary['year1'] }}:</span>
                                <span class="text-base font-black text-slate-900 dark:text-white font-mono-num">
                                    {{ number_format($summary['tot1MotorTrx']) }} <span
                                        class="text-xs font-normal text-slate-500">trx</span>
                                </span>
                            </div>
                            <div
                                class="flex items-baseline justify-between border-t border-cyan-100 dark:border-slate-700/80 pt-1.5">
                                <span
                                    class="text-xs font-semibold text-amber-600 dark:text-amber-400">{{ $summary['year2'] }}:</span>
                                <span class="text-sm font-semibold text-slate-700 dark:text-slate-300 font-mono-num">
                                    {{ number_format($summary['tot2MotorTrx']) }} <span
                                        class="text-xs font-normal text-slate-500">trx</span>
                                </span>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2 font-medium">
                            Selisih: <strong
                                class="{{ $summary['diffMotorTrx'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} font-mono-num">{{ $summary['diffMotorTrx'] >= 0 ? '+' : '' }}{{ number_format($summary['diffMotorTrx']) }}
                                trx</strong>
                        </p>
                    </div>

                    {{-- Card 4: Mobil (2k) YoY --}}
                    <div
                        class="rounded-2xl border border-indigo-200/80 dark:border-indigo-900/50 bg-indigo-50/40 dark:bg-slate-800/60 p-4 relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-bold text-indigo-700 dark:text-indigo-300 uppercase tracking-wider">Mobil
                                (Rp 2.000)</span>
                            @if ($summary['diffMobilTrx'] >= 0)
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-950/60 px-2 py-0.5 rounded-full">
                                    +{{ $summary['growthMobilTrx'] }}% &uarr;
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-rose-700 dark:text-rose-300 bg-rose-100 dark:bg-rose-950/60 px-2 py-0.5 rounded-full">
                                    {{ $summary['growthMobilTrx'] }}% &darr;
                                </span>
                            @endif
                        </div>
                        <div class="mt-3 space-y-1.5">
                            <div class="flex items-baseline justify-between">
                                <span
                                    class="text-xs font-semibold text-purple-600 dark:text-purple-400">{{ $summary['year1'] }}:</span>
                                <span class="text-base font-black text-slate-900 dark:text-white font-mono-num">
                                    {{ number_format($summary['tot1MobilTrx']) }} <span
                                        class="text-xs font-normal text-slate-500">trx</span>
                                </span>
                            </div>
                            <div
                                class="flex items-baseline justify-between border-t border-indigo-100 dark:border-slate-700/80 pt-1.5">
                                <span
                                    class="text-xs font-semibold text-amber-600 dark:text-amber-400">{{ $summary['year2'] }}:</span>
                                <span class="text-sm font-semibold text-slate-700 dark:text-slate-300 font-mono-num">
                                    {{ number_format($summary['tot2MobilTrx']) }} <span
                                        class="text-xs font-normal text-slate-500">trx</span>
                                </span>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2 font-medium">
                            Selisih: <strong
                                class="{{ $summary['diffMobilTrx'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} font-mono-num">{{ $summary['diffMobilTrx'] >= 0 ? '+' : '' }}{{ number_format($summary['diffMobilTrx']) }}
                                trx</strong>
                        </p>
                    </div>

                    {{-- Card 5: QRIS Dinamis YoY --}}
                    <div
                        class="rounded-2xl border border-amber-200/80 dark:border-amber-900/50 bg-amber-50/40 dark:bg-slate-800/60 p-4 relative overflow-hidden">
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-bold text-amber-700 dark:text-amber-300 uppercase tracking-wider">QRIS Dinamis</span>
                            @if (($summary['diffDinamisTrx'] ?? 0) >= 0)
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-emerald-700 dark:text-emerald-300 bg-emerald-100 dark:bg-emerald-950/60 px-2 py-0.5 rounded-full">
                                    +{{ $summary['growthDinamisTrx'] ?? 0 }}% &uarr;
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center text-xs font-extrabold text-rose-700 dark:text-rose-300 bg-rose-100 dark:bg-rose-950/60 px-2 py-0.5 rounded-full">
                                    {{ $summary['growthDinamisTrx'] ?? 0 }}% &darr;
                                </span>
                            @endif
                        </div>
                        <div class="mt-3 space-y-1.5">
                            <div class="flex items-baseline justify-between">
                                <span
                                    class="text-xs font-semibold text-purple-600 dark:text-purple-400">{{ $summary['year1'] }}:</span>
                                <span class="text-base font-black text-slate-900 dark:text-white font-mono-num">
                                    {{ number_format($summary['tot1DinamisTrx'] ?? 0) }} <span
                                        class="text-xs font-normal text-slate-500">trx</span>
                                </span>
                            </div>
                            <div
                                class="flex items-baseline justify-between border-t border-amber-100 dark:border-slate-700/80 pt-1.5">
                                <span
                                    class="text-xs font-semibold text-amber-600 dark:text-amber-400">{{ $summary['year2'] }}:</span>
                                <span class="text-sm font-semibold text-slate-700 dark:text-slate-300 font-mono-num">
                                    {{ number_format($summary['tot2DinamisTrx'] ?? 0) }} <span
                                        class="text-xs font-normal text-slate-500">trx</span>
                                </span>
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-2 font-medium">
                            Selisih: <strong
                                class="{{ ($summary['diffDinamisTrx'] ?? 0) >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} font-mono-num">{{ ($summary['diffDinamisTrx'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($summary['diffDinamisTrx'] ?? 0) }}
                                trx</strong>
                        </p>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Card 1: Total Transaksi --}}
                    <div
                        class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-purple-600"
                            style="background-color: #9333ea;"></div>
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                {{ $filterSender === 'disensor' ? 'Trx Masyarakat' : 'Semua Trx' }}
                            </span>
                            <span
                                class="p-1.5 rounded-lg bg-purple-50 text-purple-600 dark:bg-purple-950/60 dark:text-purple-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5" />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-3">
                            <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                                {{ number_format($summary['totTrx']) }} <span
                                    class="text-xs font-normal text-slate-500">trx</span>
                            </div>
                            <p class="text-xs font-bold text-purple-600 dark:text-purple-400 mt-1 font-mono-num">
                                Rp {{ number_format($summary['totRp']) }}
                            </p>
                        </div>
                    </div>

                    {{-- Card 2: Motor (1k) --}}
                    <div
                        class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-cyan-500" style="background-color: #06b6d4;">
                        </div>
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Motor
                                (Rp 1.000)</span>
                            <span
                                class="text-xs font-extrabold text-cyan-700 dark:text-cyan-300 bg-cyan-50 dark:bg-cyan-950/60 px-2 py-0.5 rounded-full font-mono-num">
                                {{ $summary['pctMotor'] }}%
                            </span>
                        </div>
                        <div class="mt-3">
                            <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                                {{ number_format($summary['totMotor']) }} <span
                                    class="text-xs font-normal text-slate-500">trx</span>
                            </div>
                            <p class="text-xs font-bold text-cyan-600 dark:text-cyan-400 mt-1 font-mono-num">
                                Rp {{ number_format($summary['totMotorRp']) }}
                                <span class="text-slate-400 font-normal">({{ $summary['pctMotorRp'] }}%)</span>
                            </p>
                        </div>
                    </div>

                    {{-- Card 3: Mobil (2k) --}}
                    <div
                        class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-purple-500"
                            style="background-color: #a855f7;"></div>
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Mobil
                                (Rp 2.000)</span>
                            <span
                                class="text-xs font-extrabold text-purple-700 dark:text-purple-300 bg-purple-50 dark:bg-purple-950/60 px-2 py-0.5 rounded-full font-mono-num">
                                {{ $summary['pctMobil'] }}%
                            </span>
                        </div>
                        <div class="mt-3">
                            <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                                {{ number_format($summary['totMobil']) }} <span
                                    class="text-xs font-normal text-slate-500">trx</span>
                            </div>
                            <p class="text-xs font-bold text-purple-600 dark:text-purple-400 mt-1 font-mono-num">
                                Rp {{ number_format($summary['totMobilRp']) }}
                                <span class="text-slate-400 font-normal">({{ $summary['pctMobilRp'] }}%)</span>
                            </p>
                        </div>
                    </div>

                    {{-- Card 4: QRIS Dinamis --}}
                    <div
                        class="rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"
                            style="background-color: #f59e0b;"></div>
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">QRIS Dinamis</span>
                            <span
                                class="text-xs font-extrabold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/60 px-2 py-0.5 rounded-full font-mono-num">
                                {{ $summary['pctDinamis'] }}%
                            </span>
                        </div>
                        <div class="mt-3">
                            <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                                {{ number_format($summary['totDinamis']) }} <span
                                    class="text-xs font-normal text-slate-500">trx</span>
                            </div>
                            <p class="text-xs font-bold text-amber-600 dark:text-amber-400 mt-1 font-mono-num">
                                Rp {{ number_format($summary['totDinamisRp']) }}
                                <span class="text-slate-400 font-normal">({{ $summary['pctDinamisRp'] }}%)</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Rasio Bar 3 Kategori --}}
                <div class="mt-4 p-4 rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/40">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                            Rasio Komparasi: Motor (1k) vs Mobil (2k) vs QRIS Dinamis
                        </span>
                        <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                            {{ $summary['periodeLabel'] }}
                        </span>
                    </div>
                    <div class="w-full rounded-full overflow-hidden flex bg-slate-200 dark:bg-slate-800 h-2.5">
                        <div class="transition-all rounded-l-full"
                            style="width:{{ $summary['pctMotor'] }}%; background:#06b6d4;"
                            title="Motor (1k): {{ $summary['pctMotor'] }}% Trx"></div>
                        <div class="transition-all"
                            style="width:{{ $summary['pctMobil'] }}%; background:#8b5cf6;"
                            title="Mobil (2k): {{ $summary['pctMobil'] }}% Trx"></div>
                        <div class="transition-all rounded-r-full"
                            style="width:{{ $summary['pctDinamis'] }}%; background:#f59e0b;"
                            title="QRIS Dinamis: {{ $summary['pctDinamis'] }}% Trx"></div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 mt-3 text-xs">
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-cyan-500 inline-block"></span>
                            <span class="font-bold text-cyan-600 dark:text-cyan-400">Motor (1k): {{ $summary['pctMotor'] }}% Trx</span>
                            <span class="text-slate-400 text-xs">({{ $summary['pctMotorRp'] }}% Rp)</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-purple-500 inline-block"></span>
                            <span class="font-bold text-purple-600 dark:text-purple-400">Mobil (2k): {{ $summary['pctMobil'] }}% Trx</span>
                            <span class="text-slate-400 text-xs">({{ $summary['pctMobilRp'] }}% Rp)</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>
                            <span class="font-bold text-amber-600 dark:text-amber-400">QRIS Dinamis: {{ $summary['pctDinamis'] }}% Trx</span>
                            <span class="text-slate-400 text-xs">({{ $summary['pctDinamisRp'] }}% Rp)</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- ─── Kontribusi Pendapatan Section ───────────────────────────── --}}
        <div class="px-4 sm:px-6 pb-6">
            @if (!empty($summary['isComparing']))
                <div
                    class="rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-slate-50/40 dark:bg-slate-900/40">
                    <div
                        class="flex items-center gap-2 px-4 py-3 bg-slate-100/60 dark:bg-slate-800/60 border-b border-slate-200/80 dark:border-slate-800">
                        <svg class="w-4 h-4 text-purple-600 dark:text-purple-400 shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <h4 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-wider flex-1">
                            Perbandingan Kontribusi QRIS terhadap Total Pendapatan
                        </h4>
                        <span
                            class="text-xs text-slate-500 dark:text-slate-400 font-medium">{{ $summary['periodeLabel'] }}</span>
                    </div>
                    <div
                        class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-200/80 dark:divide-slate-800 p-4 gap-4">
                        {{-- Year 1 --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span
                                    class="text-xs font-bold text-purple-700 dark:text-purple-300 flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span> Tahun
                                    {{ $summary['year1'] }}
                                </span>
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200 font-mono-num">
                                    {{ $summary['pct1KontribusiRp'] }}% <span class="text-slate-400 font-normal">dari
                                        total non-tunai</span>
                                </span>
                            </div>
                            <div class="w-full rounded-full overflow-hidden bg-slate-200 dark:bg-slate-800 h-2 mb-2">
                                <div class="h-2 rounded-full bg-purple-500 transition-all"
                                    style="width:{{ min(100, $summary['pct1KontribusiRp']) }}%;"></div>
                            </div>
                            <div class="flex justify-between text-xs text-slate-500 dark:text-slate-400 font-mono-num">
                                <span>QRIS Parkir: <strong class="text-slate-800 dark:text-white font-mono-num">Rp
                                        {{ number_format($summary['tot1Rp']) }}</strong>
                                    ({{ number_format($summary['tot1Trx']) }} Trx)</span>
                                <span>Total: Rp {{ number_format($summary['totAll1Rp']) }}</span>
                            </div>
                        </div>

                        {{-- Year 2 --}}
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span
                                    class="text-xs font-bold text-amber-700 dark:text-amber-300 flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Tahun
                                    {{ $summary['year2'] }}
                                </span>
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200 font-mono-num">
                                    {{ $summary['pct2KontribusiRp'] }}% <span class="text-slate-400 font-normal">dari
                                        total non-tunai</span>
                                </span>
                            </div>
                            <div class="w-full rounded-full overflow-hidden bg-slate-200 dark:bg-slate-800 h-2 mb-2">
                                <div class="h-2 rounded-full bg-amber-500 transition-all"
                                    style="width:{{ min(100, $summary['pct2KontribusiRp']) }}%;"></div>
                            </div>
                            <div class="flex justify-between text-xs text-slate-500 dark:text-slate-400 font-mono-num">
                                <span>QRIS Parkir: <strong class="text-slate-800 dark:text-white font-mono-num">Rp
                                        {{ number_format($summary['tot2Rp']) }}</strong>
                                    ({{ number_format($summary['tot2Trx']) }} Trx)</span>
                                <span>Total: Rp {{ number_format($summary['totAll2Rp']) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div
                    class="rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden bg-slate-50/40 dark:bg-slate-900/40">
                    <div
                        class="flex items-center gap-2 px-4 py-3 bg-slate-100/60 dark:bg-slate-800/60 border-b border-slate-200/80 dark:border-slate-800">
                        <svg class="w-4 h-4 text-purple-600 dark:text-purple-400 shrink-0" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <h4 class="text-xs font-bold text-slate-800 dark:text-white uppercase tracking-wider flex-1">
                            Kontribusi terhadap Total Pendapatan Non-Tunai
                        </h4>
                        <span
                            class="text-xs text-slate-500 dark:text-slate-400 font-medium">{{ $summary['periodeLabel'] }}</span>
                    </div>

                    <div class="p-4 space-y-4 bg-white dark:bg-slate-900">
                        {{-- Baris acuan: Total semua pendapatan --}}
                        <div
                            class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                            <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">Total Seluruh
                                Transaksi Non-Tunai</span>
                            <div class="text-right">
                                <span class="text-xs font-extrabold text-slate-900 dark:text-white font-mono-num">Rp
                                    {{ number_format($summary['totAllRp']) }}</span>
                                <span
                                    class="text-xs text-slate-400 dark:text-slate-500 ml-1 font-mono-num">({{ number_format($summary['totAllTrx']) }}
                                    trx)</span>
                            </div>
                        </div>

                        {{-- Breakdown Bar Motor, Mobil & Dinamis --}}
                        @php
                            $maxRpPct = max($summary['pctMotorKontribusiRp'], $summary['pctMobilKontribusiRp'], $summary['pctDinamisKontribusiRp'] ?? 0, 0.01);
                            $motorRpBarW = round(($summary['pctMotorKontribusiRp'] / $maxRpPct) * 100);
                            $mobilRpBarW = round(($summary['pctMobilKontribusiRp'] / $maxRpPct) * 100);
                            $dinamisRpBarW = round((($summary['pctDinamisKontribusiRp'] ?? 0) / $maxRpPct) * 100);

                            $maxTrxPct = max(
                                $summary['pctMotorKontribusiTrx'],
                                $summary['pctMobilKontribusiTrx'],
                                $summary['pctDinamisKontribusiTrx'] ?? 0,
                                0.01,
                            );
                            $motorTrxBarW = round(($summary['pctMotorKontribusiTrx'] / $maxTrxPct) * 100);
                            $mobilTrxBarW = round(($summary['pctMobilKontribusiTrx'] / $maxTrxPct) * 100);
                            $dinamisTrxBarW = round((($summary['pctDinamisKontribusiTrx'] ?? 0) / $maxTrxPct) * 100);
                        @endphp

                        <div>
                            <p
                                class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                                Kontribusi Nominal (Rp)
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                {{-- Motor Rp --}}
                                <div>
                                    <div class="flex items-center justify-between mb-1 text-xs">
                                        <span
                                            class="font-medium text-slate-600 dark:text-slate-400 font-mono-num">Motor:
                                            Rp {{ number_format($summary['totMotorRp']) }}</span>
                                        <span
                                            class="font-bold text-cyan-600 dark:text-cyan-400 font-mono-num">{{ $summary['pctMotorKontribusiRp'] }}%</span>
                                    </div>
                                    <div
                                        class="w-full rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800 h-2">
                                        <div class="h-2 rounded-full transition-all"
                                            style="width:{{ $motorRpBarW }}%; background:#06b6d4;"></div>
                                    </div>
                                </div>
                                {{-- Mobil Rp --}}
                                <div>
                                    <div class="flex items-center justify-between mb-1 text-xs">
                                        <span
                                            class="font-medium text-slate-600 dark:text-slate-400 font-mono-num">Mobil:
                                            Rp {{ number_format($summary['totMobilRp']) }}</span>
                                        <span
                                            class="font-bold text-purple-600 dark:text-purple-400 font-mono-num">{{ $summary['pctMobilKontribusiRp'] }}%</span>
                                    </div>
                                    <div
                                        class="w-full rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800 h-2">
                                        <div class="h-2 rounded-full transition-all"
                                            style="width:{{ $mobilRpBarW }}%; background:#a855f7;"></div>
                                    </div>
                                </div>
                                {{-- Dinamis Rp --}}
                                <div>
                                    <div class="flex items-center justify-between mb-1 text-xs">
                                        <span
                                            class="font-medium text-slate-600 dark:text-slate-400 font-mono-num">Dinamis:
                                            Rp {{ number_format($summary['totDinamisRp'] ?? 0) }}</span>
                                        <span
                                            class="font-bold text-amber-600 dark:text-amber-400 font-mono-num">{{ $summary['pctDinamisKontribusiRp'] ?? 0 }}%</span>
                                    </div>
                                    <div
                                        class="w-full rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800 h-2">
                                        <div class="h-2 rounded-full transition-all"
                                            style="width:{{ $dinamisRpBarW }}%; background:#f59e0b;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <p
                                class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-2">
                                Kontribusi Frekuensi (Trx)
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                {{-- Motor Trx --}}
                                <div>
                                    <div class="flex items-center justify-between mb-1 text-xs">
                                        <span
                                            class="font-medium text-slate-600 dark:text-slate-400 font-mono-num">Motor:
                                            {{ number_format($summary['totMotor']) }} trx</span>
                                        <span
                                            class="font-bold text-cyan-600 dark:text-cyan-400 font-mono-num">{{ $summary['pctMotorKontribusiTrx'] }}%</span>
                                    </div>
                                    <div
                                        class="w-full rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800 h-2">
                                        <div class="h-2 rounded-full transition-all"
                                            style="width:{{ $motorTrxBarW }}%; background:#06b6d4;"></div>
                                    </div>
                                </div>
                                {{-- Mobil Trx --}}
                                <div>
                                    <div class="flex items-center justify-between mb-1 text-xs">
                                        <span
                                            class="font-medium text-slate-600 dark:text-slate-400 font-mono-num">Mobil:
                                            {{ number_format($summary['totMobil']) }} trx</span>
                                        <span
                                            class="font-bold text-purple-600 dark:text-purple-400 font-mono-num">{{ $summary['pctMobilKontribusiTrx'] }}%</span>
                                    </div>
                                    <div
                                        class="w-full rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800 h-2">
                                        <div class="h-2 rounded-full transition-all"
                                            style="width:{{ $mobilTrxBarW }}%; background:#a855f7;"></div>
                                    </div>
                                </div>
                                {{-- Dinamis Trx --}}
                                <div>
                                    <div class="flex items-center justify-between mb-1 text-xs">
                                        <span
                                            class="font-medium text-slate-600 dark:text-slate-400 font-mono-num">Dinamis:
                                            {{ number_format($summary['totDinamis'] ?? 0) }} trx</span>
                                        <span
                                            class="font-bold text-amber-600 dark:text-amber-400 font-mono-num">{{ $summary['pctDinamisKontribusiTrx'] ?? 0 }}%</span>
                                    </div>
                                    <div
                                        class="w-full rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800 h-2">
                                        <div class="h-2 rounded-full transition-all"
                                            style="width:{{ $dinamisTrxBarW }}%; background:#f59e0b;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Ringkasan Gabungan --}}
                        <div
                            class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <span class="font-semibold text-slate-600 dark:text-slate-400">Total QRIS Parkir (Motor + Mobil + Dinamis):</span>
                            <div class="font-bold text-slate-900 dark:text-white font-mono-num">
                                Rp {{ number_format($summary['totRp']) }}
                                <span
                                    class="text-purple-600 dark:text-purple-400">({{ $summary['pctKontribusiRp'] }}%)</span>
                                <span class="text-slate-300 dark:text-slate-600 mx-1.5">|</span>
                                {{ number_format($summary['totTrx']) }} Trx
                                <span
                                    class="text-cyan-600 dark:text-cyan-400">({{ $summary['pctKontribusiTrx'] }}%)</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- ─── Chart Canvas ─────────────────────────────────────────── --}}
        <div class="px-4 sm:px-6 pb-6 mt-6">
            <div wire:ignore
                class="relative w-full rounded-xl bg-slate-50/60 dark:bg-slate-900/60 p-3 border border-slate-100 dark:border-slate-800"
                style="height: 320px;">
                <canvas id="chartQrisMasyarakat"></canvas>
            </div>
        </div>

        {{-- ─── Collapsible Detail Table ─────────────────────────────── --}}
        <div x-data="{ openTable: false }" class="border-t border-slate-200/80 dark:border-slate-800 mt-4">
            <button type="button" @click="openTable = !openTable"
                class="w-full flex items-center justify-between px-4 sm:px-6 py-3.5 text-xs font-bold text-blue-600 dark:text-blue-400 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors cursor-pointer">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-90': openTable }"
                        fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                    </svg>
                    <span
                        x-text="openTable ? 'Sembunyikan Rincian Data Tabel' : 'Tampilkan Rincian Data Tabel'"></span>
                </span>
                <span class="text-xs text-slate-400 font-normal">
                    {{ count($chartData['labels']) }} data baris
                </span>
            </button>

            <div x-show="openTable" x-cloak class="overflow-x-auto border-t border-slate-100 dark:border-slate-800">
                @if (!empty($summary['isComparing']))
                    <table class="w-full text-xs text-left text-slate-600 dark:text-slate-300">
                        <thead
                            class="bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200/80 dark:border-slate-700">
                            <tr>
                                <th class="px-4 py-3 whitespace-nowrap sticky left-0 bg-slate-50 dark:bg-slate-800">
                                    Bulan</th>
                                <th
                                    class="px-4 py-3 text-right text-purple-600 dark:text-purple-300 whitespace-nowrap">
                                    {{ $summary['year1'] }} (Trx)</th>
                                <th
                                    class="px-4 py-3 text-right text-purple-600 dark:text-purple-300 whitespace-nowrap">
                                    {{ $summary['year1'] }} (Rp)</th>
                                <th class="px-4 py-3 text-right text-amber-600 dark:text-amber-300 whitespace-nowrap">
                                    {{ $summary['year2'] }} (Trx)</th>
                                <th class="px-4 py-3 text-right text-amber-600 dark:text-amber-300 whitespace-nowrap">
                                    {{ $summary['year2'] }} (Rp)</th>
                                <th
                                    class="px-4 py-3 text-right font-bold text-slate-800 dark:text-white whitespace-nowrap">
                                    Selisih Trx</th>
                                <th
                                    class="px-4 py-3 text-right font-bold text-slate-800 dark:text-white whitespace-nowrap">
                                    YoY Trx (%)</th>
                                <th
                                    class="px-4 py-3 text-right font-bold text-slate-800 dark:text-white whitespace-nowrap">
                                    Selisih Rp</th>
                                <th
                                    class="px-4 py-3 text-right font-bold text-slate-800 dark:text-white whitespace-nowrap">
                                    YoY Rp (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono-num">
                            @foreach ($summary['comparisonMonthly'] as $item)
                                <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                                    <td
                                        class="px-4 py-2.5 font-bold whitespace-nowrap sticky left-0 bg-white dark:bg-slate-900 font-sans text-slate-800 dark:text-slate-200">
                                        {{ $item['bulan'] }}
                                    </td>
                                    <td
                                        class="px-4 py-2.5 text-right font-semibold text-purple-600 dark:text-purple-300">
                                        {{ number_format($item['y1Trx']) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right whitespace-nowrap text-slate-700 dark:text-slate-300">
                                        Rp {{ number_format($item['y1Rp']) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right font-semibold text-amber-600 dark:text-amber-300">
                                        {{ number_format($item['y2Trx']) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right whitespace-nowrap text-slate-700 dark:text-slate-300">
                                        Rp {{ number_format($item['y2Rp']) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right font-bold {{ $item['diffTrx'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        {{ $item['diffTrx'] >= 0 ? '+' : '' }}{{ number_format($item['diffTrx']) }}
                                    </td>
                                    <td
                                        class="px-4 py-2.5 text-right font-bold {{ $item['growthTrx'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        {{ $item['growthTrx'] >= 0 ? '+' : '' }}{{ $item['growthTrx'] }}%
                                    </td>
                                    <td
                                        class="px-4 py-2.5 text-right font-bold {{ $item['diffRp'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} whitespace-nowrap">
                                        {{ $item['diffRp'] >= 0 ? '+' : '' }}Rp {{ number_format($item['diffRp']) }}
                                    </td>
                                    <td
                                        class="px-4 py-2.5 text-right font-bold {{ $item['growthRp'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                        {{ $item['growthRp'] >= 0 ? '+' : '' }}{{ $item['growthRp'] }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot
                            class="bg-slate-100 dark:bg-slate-800/80 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-700 font-mono-num">
                            <tr>
                                <td
                                    class="px-4 py-3 whitespace-nowrap sticky left-0 bg-slate-100 dark:bg-slate-800 font-sans">
                                    TOTAL</td>
                                <td class="px-4 py-3 text-right text-purple-600 dark:text-purple-300">
                                    {{ number_format($summary['tot1Trx']) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">Rp
                                    {{ number_format($summary['tot1Rp']) }}</td>
                                <td class="px-4 py-3 text-right text-amber-600 dark:text-amber-300">
                                    {{ number_format($summary['tot2Trx']) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">Rp
                                    {{ number_format($summary['tot2Rp']) }}</td>
                                <td
                                    class="px-4 py-3 text-right {{ $summary['diffTotalTrx'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $summary['diffTotalTrx'] >= 0 ? '+' : '' }}{{ number_format($summary['diffTotalTrx']) }}
                                </td>
                                <td
                                    class="px-4 py-3 text-right {{ $summary['growthTotalTrx'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $summary['growthTotalTrx'] >= 0 ? '+' : '' }}{{ $summary['growthTotalTrx'] }}%
                                </td>
                                <td
                                    class="px-4 py-3 text-right {{ $summary['diffTotalRp'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} whitespace-nowrap">
                                    {{ $summary['diffTotalRp'] >= 0 ? '+' : '' }}Rp
                                    {{ number_format($summary['diffTotalRp']) }}
                                </td>
                                <td
                                    class="px-4 py-3 text-right {{ $summary['growthTotalRp'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $summary['growthTotalRp'] >= 0 ? '+' : '' }}{{ $summary['growthTotalRp'] }}%
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                @else
                    <table class="w-full text-xs text-left text-slate-600 dark:text-slate-300">
                        <thead
                            class="bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold uppercase tracking-wider text-[11px] border-b border-slate-200/80 dark:border-slate-700">
                            <tr>
                                <th class="px-4 py-3 whitespace-nowrap sticky left-0 bg-slate-50 dark:bg-slate-800">
                                    Waktu</th>
                                <th class="px-4 py-3 text-right text-cyan-600 dark:text-cyan-400 whitespace-nowrap">
                                    Motor Trx</th>
                                <th class="px-4 py-3 text-right text-cyan-600 dark:text-cyan-400 whitespace-nowrap">
                                    Motor (Rp)</th>
                                <th
                                    class="px-4 py-3 text-right text-purple-600 dark:text-purple-400 whitespace-nowrap">
                                    Mobil Trx</th>
                                <th
                                    class="px-4 py-3 text-right text-purple-600 dark:text-purple-400 whitespace-nowrap">
                                    Mobil (Rp)</th>
                                <th
                                    class="px-4 py-3 text-right text-amber-600 dark:text-amber-400 whitespace-nowrap">
                                    Dinamis Trx</th>
                                <th
                                    class="px-4 py-3 text-right text-amber-600 dark:text-amber-400 whitespace-nowrap">
                                    Dinamis (Rp)</th>
                                <th
                                    class="px-4 py-3 text-right font-bold text-slate-800 dark:text-white whitespace-nowrap">
                                    Total Trx</th>
                                <th
                                    class="px-4 py-3 text-right font-bold text-slate-800 dark:text-white whitespace-nowrap">
                                    Total Rp</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono-num">
                            @foreach ($chartData['labels'] as $idx => $label)
                                @php
                                    $mCnt = $chartData['datasets'][0]['data'][$idx] ?? 0;
                                    $mRp = $chartData['datasets'][0]['rupiahData'][$idx] ?? 0;
                                    $cCnt = $chartData['datasets'][1]['data'][$idx] ?? 0;
                                    $cRp = $chartData['datasets'][1]['rupiahData'][$idx] ?? 0;
                                    $dCnt = $chartData['datasets'][2]['data'][$idx] ?? 0;
                                    $dRp = $chartData['datasets'][2]['rupiahData'][$idx] ?? 0;
                                    $rowTotCnt = $mCnt + $cCnt + $dCnt;
                                    $rowTotRp = $mRp + $cRp + $dRp;
                                @endphp
                                <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                                    <td
                                        class="px-4 py-2.5 font-bold whitespace-nowrap sticky left-0 bg-white dark:bg-slate-900 font-sans text-slate-800 dark:text-slate-200">
                                        {{ $label }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-semibold text-cyan-600 dark:text-cyan-400">
                                        {{ number_format($mCnt) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right whitespace-nowrap text-slate-700 dark:text-slate-300">
                                        Rp {{ number_format($mRp) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right font-semibold text-purple-600 dark:text-purple-400">
                                        {{ number_format($cCnt) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right whitespace-nowrap text-slate-700 dark:text-slate-300">
                                        Rp {{ number_format($cRp) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right font-semibold text-amber-600 dark:text-amber-400">
                                        {{ number_format($dCnt) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right whitespace-nowrap text-slate-700 dark:text-slate-300">
                                        Rp {{ number_format($dRp) }}</td>
                                    <td class="px-4 py-2.5 text-right font-bold text-slate-800 dark:text-white">
                                        {{ number_format($rowTotCnt) }}</td>
                                    <td
                                        class="px-4 py-2.5 text-right font-bold text-slate-800 dark:text-white whitespace-nowrap">
                                        Rp {{ number_format($rowTotRp) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot
                            class="bg-slate-100 dark:bg-slate-800/80 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-700 font-mono-num">
                            <tr>
                                <td
                                    class="px-4 py-3 whitespace-nowrap sticky left-0 bg-slate-100 dark:bg-slate-800 font-sans">
                                    TOTAL</td>
                                <td class="px-4 py-3 text-right text-cyan-600 dark:text-cyan-400">
                                    {{ number_format($summary['totMotor']) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">Rp
                                    {{ number_format($summary['totMotorRp']) }}</td>
                                <td class="px-4 py-3 text-right text-purple-600 dark:text-purple-400">
                                    {{ number_format($summary['totMobil']) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">Rp
                                    {{ number_format($summary['totMobilRp']) }}</td>
                                <td class="px-4 py-3 text-right text-amber-600 dark:text-amber-400">
                                    {{ number_format($summary['totDinamis'] ?? 0) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">Rp
                                    {{ number_format($summary['totDinamisRp'] ?? 0) }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($summary['totTrx']) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">Rp
                                    {{ number_format($summary['totRp']) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <script>
        (function() {
            'use strict';

            let chartInstance = null;

            function isDarkMode() {
                return document.documentElement.classList.contains('dark') ||
                    document.documentElement.classList.contains('theme-dark');
            }

            function getThemeColors() {
                const isDark = isDarkMode();
                return {
                    textColor: isDark ? '#94a3b8' : '#64748b',
                    gridColor: isDark ? 'rgba(51, 65, 85, 0.4)' : 'rgba(226, 232, 240, 0.8)',
                };
            }

            function updateChartTheme() {
                if (!chartInstance) return;
                const theme = getThemeColors();
                if (chartInstance.options?.plugins?.legend?.labels) {
                    chartInstance.options.plugins.legend.labels.color = theme.textColor;
                }
                if (chartInstance.options?.scales?.y) {
                    chartInstance.options.scales.y.ticks.color = theme.textColor;
                    chartInstance.options.scales.y.grid.color = theme.gridColor;
                }
                if (chartInstance.options?.scales?.x) {
                    chartInstance.options.scales.x.ticks.color = theme.textColor;
                }
                chartInstance.update('none');
            }

            function renderChart(data, type) {
                const canvas = document.getElementById('chartQrisMasyarakat');
                if (!canvas) return;

                if (chartInstance) {
                    chartInstance.destroy();
                    chartInstance = null;
                }

                const theme = getThemeColors();
                const isMobile = window.innerWidth < 640;

                const configDatasets = (data.datasets || []).map(ds => {
                    const isLine = type === 'line';
                    let bg = ds.backgroundColor;
                    if (!bg) {
                        if (isLine) {
                            if (ds.label.includes('Motor')) bg = 'rgba(6, 182, 212, 0.15)';
                            else if (ds.label.includes('Mobil')) bg = 'rgba(168, 85, 247, 0.15)';
                            else bg = 'rgba(245, 158, 11, 0.15)';
                        } else {
                            bg = ds.borderColor;
                        }
                    }
                    return {
                        label: ds.label,
                        data: ds.data,
                        rupiahData: ds.rupiahData || [],
                        borderColor: ds.borderColor,
                        backgroundColor: bg,
                        borderWidth: isLine ? 2.5 : 0,
                        borderRadius: isLine ? 0 : 6,
                        tension: isLine ? 0.35 : 0,
                        fill: isLine,
                        pointRadius: isLine ? (isMobile ? 2.5 : 3.5) : 0,
                        pointHoverRadius: isLine ? 5 : 0,
                    };
                });

                chartInstance = new Chart(canvas.getContext('2d'), {
                    type: type || 'bar',
                    data: {
                        labels: data.labels || [],
                        datasets: configDatasets,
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
                                position: 'top',
                                align: 'start',
                                labels: {
                                    boxWidth: isMobile ? 8 : 12,
                                    boxHeight: isMobile ? 8 : 12,
                                    color: theme.textColor,
                                    font: {
                                        size: isMobile ? 10 : 11,
                                        weight: '600',
                                        family: "'Plus Jakarta Sans', sans-serif"
                                    },
                                    padding: isMobile ? 8 : 12,
                                }
                            },
                            tooltip: {
                                backgroundColor: 'rgba(15, 23, 42, 0.95)',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 10,
                                cornerRadius: 10,
                                titleFont: {
                                    size: 12,
                                    weight: 'bold',
                                    family: "'Plus Jakarta Sans', sans-serif"
                                },
                                bodyFont: {
                                    size: 11,
                                    family: "'Plus Jakarta Sans', sans-serif"
                                },
                                callbacks: {
                                    label: function(ctx) {
                                        const val = ctx.parsed.y || 0;
                                        const ds = ctx.dataset;
                                        const rpVal = (ds.rupiahData && ds.rupiahData[ctx.dataIndex] !==
                                                undefined) ?
                                            ds.rupiahData[ctx.dataIndex] :
                                            (ds.label.includes('Motor') ? val * 1000 : (ds.label.includes('Mobil') ? val * 2000 : 0));
                                        return ` ${ds.label}: ${val.toLocaleString('id-ID')} Trx (Rp ${rpVal.toLocaleString('id-ID')})`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    color: theme.textColor,
                                    precision: 0,
                                    font: {
                                        size: isMobile ? 9 : 10,
                                        family: "'Plus Jakarta Sans', sans-serif"
                                    },
                                    callback: function(val) {
                                        return val >= 1000 ? (val / 1000) + 'k' : val;
                                    }
                                },
                                grid: {
                                    color: theme.gridColor,
                                    drawBorder: false,
                                }
                            },
                            x: {
                                ticks: {
                                    color: theme.textColor,
                                    font: {
                                        size: isMobile ? 9 : 10,
                                        family: "'Plus Jakarta Sans', sans-serif"
                                    },
                                    maxRotation: 45,
                                    minRotation: 0,
                                    autoSkip: true,
                                    maxTicksLimit: isMobile ? 7 : 15,
                                },
                                grid: {
                                    display: false,
                                }
                            }
                        }
                    }
                });
            }

            function initWhenReady() {
                if (typeof Chart === 'undefined') {
                    setTimeout(initWhenReady, 60);
                    return;
                }
                renderChart(@json($chartData), '{{ $chartType }}');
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
                if (chartData) {
                    renderChart(chartData, chartType);
                }
            };

            window.addEventListener('updateQrisMasyarakatChart', function(e) {
                handleUpdateEvent(e.detail);
            });

            document.addEventListener('livewire:initialized', function() {
                if (window.Livewire) {
                    window.Livewire.on('updateQrisMasyarakatChart', function(event) {
                        handleUpdateEvent(event);
                    });
                }
            });

            window.addEventListener('resize', function() {
                if (chartInstance) {
                    const isMobile = window.innerWidth < 640;
                    chartInstance.options.scales.x.ticks.maxTicksLimit = isMobile ? 7 : 15;
                    chartInstance.update('none');
                }
            });
        })();
    </script>
@endpush
