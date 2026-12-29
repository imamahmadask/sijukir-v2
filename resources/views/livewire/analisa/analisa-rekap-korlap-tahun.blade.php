<div class="space-y-5 flex flex-col analisa-tahun-root min-w-0 max-w-full w-full">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 shrink-0">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                Matriks Rekap Korlap Tahunan
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Pemantauan komparatif rasio produktivitas jukir serta peringkat kinerja 90% Mutu : 10% Beban Kerja.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if (!$isFullYear)
                <button type="button" wire:click="resetBulanRange"
                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200/80 rounded-lg dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-900/50 dark:hover:bg-blue-900/50 transition-colors cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Reset ke 1 Tahun (Jan - Des)</span>
                </button>
            @endif

            <button type="button" wire:click="exportExcel" wire:loading.attr="disabled" wire:target="exportExcel"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-lg shadow-xs shadow-emerald-500/20 transition-all cursor-pointer disabled:opacity-60">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.707.293V19a2 2 0 01-2 2z" />
                </svg>
                <span wire:loading.remove wire:target="exportExcel">Export Excel</span>
                <span wire:loading wire:target="exportExcel">Mengunduh...</span>
            </button>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <x-card class="p-4 shrink-0">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <!-- Filter Tahun -->
            <div>
                <label for="filter-tahun" class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1">
                    Tahun
                </label>
                <select id="filter-tahun" wire:model.live="tahun" name="tahun" class="form-select text-xs">
                    @foreach ($years as $y)
                        <option value="{{ $y }}">Tahun {{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Dari Bulan -->
            <div>
                <label for="filter-bulan-mulai" class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1">
                    Dari Bulan
                </label>
                <select id="filter-bulan-mulai" wire:model.live="bulanMulai" name="bulanMulai" class="form-select text-xs">
                    @foreach ($monthOptions as $num => $name)
                        <option value="{{ $num }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Sampai Bulan -->
            <div>
                <label for="filter-bulan-akhir" class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1">
                    Sampai Bulan
                </label>
                <select id="filter-bulan-akhir" wire:model.live="bulanAkhir" name="bulanAkhir" class="form-select text-xs">
                    @foreach ($monthOptions as $num => $name)
                        <option value="{{ $num }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Kecamatan -->
            <div>
                <label for="filter-kecamatan" class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1">
                    Kecamatan
                </label>
                <select id="filter-kecamatan" wire:model.live="filterKecamatan" name="filterKecamatan" class="form-select text-xs">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($kecamatans as $kecamatan)
                        <option value="{{ $kecamatan->kode }}">{{ $kecamatan->Kecamatan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div>
                <label for="filter-status" class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1">
                    Status
                </label>
                <select id="filter-status" wire:model.live="filterStatus" name="filterStatus" class="form-select text-xs">
                    <option value="">Semua Status</option>
                    <option value="ASN">ASN</option>
                    <option value="Non-ASN">Non-ASN</option>
                </select>
            </div>

            <!-- Search -->
            <div>
                <label for="filter-search" class="block text-[11px] font-semibold text-gray-500 dark:text-gray-400 mb-1">
                    Cari Korlap
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <input id="filter-search" wire:model.live.debounce.300ms="search" type="text" name="search"
                        placeholder="Cari nama korlap..." class="form-input pl-9 text-xs" />
                </div>
            </div>
        </div>
    </x-card>

    <!-- Data Matrix Card -->
    <x-card class="analisa-tahun-card overflow-hidden flex flex-col min-w-0 max-w-full w-full">
        <!-- Toolbar Periode Cepat & Info -->
        <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 space-y-3 shrink-0">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white flex flex-wrap items-center gap-2">
                        <span>
                            Rekap Periode :
                            <span class="italic text-rose-600 dark:text-amber-400">({{ $periodeLabel }})</span>
                        </span>
                        <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">
                            &bull; {{ count($months) }} Bulan
                        </span>
                    </h3>
                    <p class="text-[11px] italic text-gray-500 dark:text-gray-400 mt-1">
                        *Ranking berdasarkan Skor Akhir (Maksimal 9) = 90% Skor Mutu (Hijau = 9, Kuning = 3, Merah = 0) + 10% Skor Beban Kerja (Acuan Total Jukir Maks Periode: {{ $maxTotalJukir }} Jukir).
                    </p>
                </div>

                <!-- Tab Pilihan Periode Cepat -->
                <div class="flex flex-wrap items-center gap-1.5 p-1 bg-gray-200/70 dark:bg-gray-700/80 rounded-lg shrink-0">
                    <button type="button" wire:click="setPeriod('all')"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $activePreset === 'all' && $showMonthlyColumns ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white' }}">
                        1 Tahun
                    </button>
                    <button type="button" wire:click="setPeriod('q1')"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $activePreset === 'q1' && $showMonthlyColumns ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white' }}">
                        Q1
                    </button>
                    <button type="button" wire:click="setPeriod('q2')"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $activePreset === 'q2' && $showMonthlyColumns ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white' }}">
                        Q2
                    </button>
                    <button type="button" wire:click="setPeriod('q3')"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $activePreset === 'q3' && $showMonthlyColumns ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white' }}">
                        Q3
                    </button>
                    <button type="button" wire:click="setPeriod('q4')"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $activePreset === 'q4' && $showMonthlyColumns ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white' }}">
                        Q4
                    </button>
                    <button type="button" wire:click="setPeriod('s1')"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $activePreset === 's1' && $showMonthlyColumns ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white' }}">
                        S1
                    </button>
                    <button type="button" wire:click="setPeriod('s2')"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $activePreset === 's2' && $showMonthlyColumns ? 'bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white' }}">
                        S2
                    </button>
                    <button type="button" wire:click="toggleMonthlyColumns"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ ! $showMonthlyColumns ? 'bg-blue-600 text-white shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-white' }}"
                        title="Sembunyikan/tampilkan kolom rincian per bulan">
                        {{ $showMonthlyColumns ? 'Mode Ringkas' : 'Tampilkan Bulan' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Hint Scroll Mobile -->
        <div class="shrink-0 px-4 py-1.5 text-[11px] text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-800/70 border-b border-gray-200 dark:border-gray-700 lg:hidden">
            Geser tabel ke kiri/kanan untuk melihat rincian bulan, total, dan skor &rarr;
        </div>

        <!-- Tabel Matriks Responsif -->
        <div class="analisa-tahun-table-scroll relative z-0 isolate w-full overflow-auto max-h-[68vh] min-h-[360px] lg:max-h-[680px]">
            <table wire:key="rekap-table-{{ $tahun }}-{{ $startMonth }}-{{ $endMonth }}-{{ $showMonthlyColumns ? 'full' : 'compact' }}"
                class="w-full text-left border-collapse text-xs whitespace-nowrap">
                <thead class="sticky top-0 z-20 bg-gray-50/95 dark:bg-gray-800/95 backdrop-blur-xs border-b border-gray-200 dark:border-gray-700">
                    <tr class="text-[11px] font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider">
                        <th rowspan="2"
                            class="sticky left-0 bg-gray-50/95 dark:bg-gray-800/95 z-30 px-3 sm:px-4 py-3 min-w-[140px] max-w-[160px] lg:min-w-[190px] lg:max-w-[220px] border-r border-gray-200 dark:border-gray-700 shadow-xs">
                            Korlap
                        </th>
                        @if ($showMonthlyColumns)
                            @foreach ($months as $month)
                                <th colspan="7" class="px-3 py-2 text-center border-l border-gray-200 dark:border-gray-700 bg-gray-50/60 dark:bg-gray-800">
                                    {{ $monthShortNames[$month] }}
                                </th>
                            @endforeach
                        @endif
                        <th colspan="4" class="px-3 py-2 text-center border-l-2 border-indigo-300 dark:border-indigo-700 bg-blue-50/60 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300">
                            {{ $totalColLabel }}
                        </th>
                        <th rowspan="2" class="px-3 py-3 text-center border-l border-gray-200 dark:border-gray-700 bg-gray-100/70 dark:bg-gray-700/70">
                            Skor Mutu
                        </th>
                        <th rowspan="2" class="px-3 py-3 text-center bg-gray-100/70 dark:bg-gray-700/70">
                            Skor Beban
                        </th>
                        <th rowspan="2" class="px-3 py-3 text-center bg-gray-100/70 dark:bg-gray-700/70">
                            Skor Akhir
                        </th>
                    </tr>
                    <tr class="text-[10px] font-bold text-gray-500 dark:text-gray-400 border-t border-gray-200 dark:border-gray-700 uppercase">
                        @if ($showMonthlyColumns)
                            @foreach ($months as $month)
                                <th class="px-2.5 py-2 text-center border-l border-gray-200/60 dark:border-gray-700">Jukir</th>
                                <th class="px-2 py-2 text-center text-emerald-600 dark:text-emerald-400">H</th>
                                <th class="px-2 py-2 text-center text-amber-600 dark:text-amber-400">K</th>
                                <th class="px-2 py-2 text-center text-rose-600 dark:text-rose-400">M</th>
                                <th class="px-2 py-2 text-center text-blue-600 dark:text-blue-400">Mutu</th>
                                <th class="px-2 py-2 text-center text-indigo-600 dark:text-indigo-400">Beban</th>
                                <th class="px-2 py-2 text-center text-purple-600 dark:text-purple-400">Skor</th>
                            @endforeach
                        @endif
                        <th class="px-2.5 py-2 text-center border-l-2 border-indigo-300 dark:border-indigo-700 bg-blue-50/60 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300">Jukir</th>
                        <th class="px-2 py-2 text-center text-emerald-600 dark:text-emerald-400 bg-blue-50/60 dark:bg-blue-950/40">H</th>
                        <th class="px-2 py-2 text-center text-amber-600 dark:text-amber-400 bg-blue-50/60 dark:bg-blue-950/40">K</th>
                        <th class="px-2 py-2 text-center text-rose-600 dark:text-rose-400 bg-blue-50/60 dark:bg-blue-950/40">M</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                    @forelse ($processedSummaries as $korlapId => $summary)
                        <tr wire:key="korlap-row-{{ $korlapId }}-{{ $startMonth }}-{{ $endMonth }}"
                            class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="sticky left-0 bg-white dark:bg-gray-800 z-10 px-3 sm:px-4 py-2.5 min-w-[140px] max-w-[160px] lg:min-w-[190px] lg:max-w-[220px] truncate border-r border-gray-200 dark:border-gray-700 shadow-xs">
                                <div class="font-semibold text-gray-800 dark:text-white truncate" title="{{ $summary['korlap_nama'] }}">
                                    {{ $summary['korlap_nama'] }}
                                </div>
                                <div class="text-[10px] italic text-gray-400 font-normal">
                                    ({{ $summary['korlap_status'] }})
                                </div>
                            </td>

                            @if ($showMonthlyColumns)
                                @foreach ($months as $month)
                                    @php
                                        $monthScore = $summary['monthly_scores'][$month] ?? [
                                            'jml_jukir' => 0,
                                            'hijau' => 0,
                                            'kuning' => 0,
                                            'merah' => 0,
                                            'persen_hijau_bulat' => 0,
                                            'persen_kuning_bulat' => 0,
                                            'persen_merah_bulat' => 0,
                                            'skor_mutu' => 0.0,
                                            'skor_beban' => 0.0,
                                            'skor_akhir' => 0.0,
                                        ];
                                    @endphp
                                    <td class="px-2.5 py-2.5 text-center font-mono-num font-semibold text-blue-600 dark:text-blue-400 border-l border-gray-200 dark:border-gray-700">
                                        {{ $monthScore['jml_jukir'] }}
                                    </td>
                                    <td class="px-2 py-2.5 text-center font-mono-num">
                                        <span title="{{ $monthScore['hijau'] ?? 0 }}/{{ $monthScore['jml_jukir'] }} Jukir Hijau"
                                            class="inline-flex px-2 py-0.5 font-semibold rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            {{ $monthScore['persen_hijau_bulat'] ?? 0 }}%
                                        </span>
                                    </td>
                                    <td class="px-2 py-2.5 text-center font-mono-num">
                                        <span title="{{ $monthScore['kuning'] ?? 0 }}/{{ $monthScore['jml_jukir'] }} Jukir Kuning"
                                            class="inline-flex px-2 py-0.5 font-semibold rounded-full bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                            {{ $monthScore['persen_kuning_bulat'] ?? 0 }}%
                                        </span>
                                    </td>
                                    <td class="px-2 py-2.5 text-center font-mono-num">
                                        <span title="{{ $monthScore['merah'] ?? 0 }}/{{ $monthScore['jml_jukir'] }} Jukir Merah"
                                            class="inline-flex px-2 py-0.5 font-semibold rounded-full bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                            {{ $monthScore['persen_merah_bulat'] ?? 0 }}%
                                        </span>
                                    </td>
                                    <td class="px-2 py-2.5 text-center font-mono-num">
                                        <span class="inline-flex px-2 py-0.5 font-semibold rounded-full bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">
                                            {{ number_format($monthScore['skor_mutu'], 2) }}
                                        </span>
                                    </td>
                                    <td class="px-2 py-2.5 text-center font-mono-num">
                                        <span class="inline-flex px-2 py-0.5 font-semibold rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300">
                                            {{ number_format($monthScore['skor_beban'], 2) }}
                                        </span>
                                    </td>
                                    <td class="px-2 py-2.5 text-center font-mono-num">
                                        <span class="inline-flex px-2 py-0.5 font-semibold rounded-full bg-purple-100 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300">
                                            {{ number_format($monthScore['skor_akhir'], 2) }}
                                        </span>
                                    </td>
                                @endforeach
                            @endif

                            <!-- Total Periode -->
                            <td class="px-2.5 py-2.5 text-center font-mono-num font-bold text-blue-600 dark:text-blue-400 border-l-2 border-indigo-300 dark:border-indigo-700 bg-blue-50/30 dark:bg-blue-950/20">
                                {{ $summary['total_jukir'] }}
                            </td>
                            <td class="px-2 py-2.5 text-center font-mono-num font-bold bg-blue-50/30 dark:bg-blue-950/20">
                                <span title="{{ $summary['total_hijau'] ?? 0 }}/{{ $summary['total_jukir'] }} Jukir Hijau"
                                    class="inline-flex px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    {{ $summary['persen_hijau_bulat'] ?? 0 }}%
                                </span>
                            </td>
                            <td class="px-2 py-2.5 text-center font-mono-num font-bold bg-blue-50/30 dark:bg-blue-950/20">
                                <span title="{{ $summary['total_kuning'] ?? 0 }}/{{ $summary['total_jukir'] }} Jukir Kuning"
                                    class="inline-flex px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                    {{ $summary['persen_kuning_bulat'] ?? 0 }}%
                                </span>
                            </td>
                            <td class="px-2 py-2.5 text-center font-mono-num font-bold bg-blue-50/30 dark:bg-blue-950/20">
                                <span title="{{ $summary['total_merah'] ?? 0 }}/{{ $summary['total_jukir'] }} Jukir Merah"
                                    class="inline-flex px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                    {{ $summary['persen_merah_bulat'] ?? 0 }}%
                                </span>
                            </td>

                            <!-- Skor Periode -->
                            <td class="px-3 py-2.5 text-center font-mono-num font-bold border-l border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">
                                    {{ number_format($summary['skor_mutu'], 2) }}
                                </span>
                            </td>
                            <td class="px-3 py-2.5 text-center font-mono-num font-bold bg-gray-50 dark:bg-gray-700/50">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300">
                                    {{ number_format($summary['skor_beban'], 2) }}
                                </span>
                            </td>
                            <td class="px-3 py-2.5 text-center font-mono-num font-bold bg-gray-50 dark:bg-gray-700/50">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full bg-purple-100 text-purple-800 dark:bg-purple-950/60 dark:text-purple-300">
                                    {{ number_format($summary['skor_akhir'], 2) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ ($showMonthlyColumns ? count($months) * 7 : 0) + 8 }}"
                                class="py-12 text-center text-gray-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />
                                </svg>
                                Tidak ada data rekap untuk periode {{ $periodeLabel }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="sticky bottom-0 bg-white dark:bg-gray-800 z-10">
                    <tr class="text-gray-700 dark:text-gray-200 border-t-2 border-indigo-300 dark:border-indigo-700">
                        <td class="sticky left-0 px-3 sm:px-4 py-2.5 text-xs italic font-bold bg-white dark:bg-gray-800 z-10 border-r border-gray-200 dark:border-gray-700">
                            # ({{ count($processedSummaries) }} Korlap)
                        </td>
                        <td colspan="{{ ($showMonthlyColumns ? count($months) * 7 : 0) + 7 }}" class="px-4 py-2.5"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-card>
</div>
