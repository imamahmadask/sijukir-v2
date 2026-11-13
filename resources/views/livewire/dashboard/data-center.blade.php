<div>
    <!-- 6. SEGMENTED INTERACTIVE DATA CENTER (Clean Tabbed Tables) -->
    <x-card class="overflow-hidden" x-data="{ currentTab: 'kategori' }">
        <!-- Tab Navigation Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Rincian Data Operasional</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Pilih tab di bawah untuk melihat rincian kategori, peringkat jukir, kecamatan, atau tren waktu.</p>
            </div>

            <!-- Segmented Control Buttons -->
            <div class="inline-flex p-1 bg-slate-100 dark:bg-slate-800/80 rounded-xl overflow-x-auto max-w-full">
                <button type="button" @click="currentTab = 'kategori'"
                    :class="currentTab === 'kategori' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all whitespace-nowrap cursor-pointer">
                    Per Kategori
                </button>
                <button type="button" @click="currentTab = 'jukir'"
                    :class="currentTab === 'jukir' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all whitespace-nowrap cursor-pointer">
                    Top Jukir
                </button>
                <button type="button" @click="currentTab = 'area'"
                    :class="currentTab === 'area' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all whitespace-nowrap cursor-pointer">
                    Per Wilayah Area
                </button>
                <button type="button" @click="currentTab = 'bulan'"
                    :class="currentTab === 'bulan' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all whitespace-nowrap cursor-pointer">
                    Tren Bulanan & Triwulan
                </button>
            </div>
        </div>

        <!-- TAB 1: DATA BY KATEGORI -->
        <div x-show="currentTab === 'kategori'" class="overflow-x-auto">
            <div class="px-6 py-3 bg-slate-50/50 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800 dark:text-slate-200">Realisasi per Kategori Retribusi</span>
                <span class="text-slate-500 dark:text-slate-400">Tahun {{ $tahun }}</span>
            </div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-right">Target</th>
                        <th class="py-3 px-3 text-center">Jukir</th>
                        <th class="py-3 px-3 text-center">Lokasi</th>
                        <th class="py-3 px-4 text-right">Tunai</th>
                        <th class="py-3 px-3 text-right">Trx Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Total</th>
                        <th class="py-3 px-4 text-center">Ach (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @php
                        $kategoriList = $kategoriData;
                        $kategoriTargetSum = $kategoriList->sum('target');
                        $kategoriTotalSum = $kategoriList->sum('total');
                    @endphp
                    @foreach ($kategoriList as $kategori)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                {{ $kategori->kategori }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                <div>Rp. {{ number_format($kategori->target) }}</div>
                                @if (!empty($kategori->is_perubahan) && !empty($kategori->target_awal))
                                    <div class="text-[10px] text-slate-400 dark:text-slate-500 font-normal">Awal: Rp. {{ number_format($kategori->target_awal) }}</div>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $kategori->jml_jukir ?? 0 }}</td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $kategori->jml_titik ?? 0 }}</td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                Rp. {{ number_format($kategori->total_tunai) }}
                            </td>
                            <td class="px-3 py-3 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                {{ number_format($kategori->total_jml_trx) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                Rp. {{ number_format($kategori->total_non_tunai) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                Rp. {{ number_format($kategori->total) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/80 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50">
                                    {{ number_format($kategori->persentase, 2) }} %
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                        <td class="px-4 py-3"># Total</td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($kategoriTargetSum) }}
                        </td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($kategoriList->sum('jml_jukir')) }}
                        </td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($kategoriList->sum('jml_titik')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($kategoriList->sum('total_tunai')) }}
                        </td>
                        <td class="px-3 py-3 text-right font-mono-num">
                            {{ number_format($kategoriList->sum('total_jml_trx')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">
                            Rp. {{ number_format($kategoriList->sum('total_non_tunai')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($kategoriTotalSum) }}
                        </td>
                        <td class="px-4 py-3 text-center font-mono-num text-blue-600 dark:text-blue-400">
                            @if ($kategoriTargetSum != 0)
                                {{ number_format(($kategoriTotalSum / $kategoriTargetSum) * 100, 2) }} %
                            @else
                                0.00 %
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>

            <!-- Sub-table: Pendapatan TKP -->
            <div class="px-6 py-3 mt-6 bg-slate-50/50 dark:bg-slate-800/40 border-y border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800 dark:text-slate-200">Rincian Pendapatan Tempat Khusus Parkir (TKP)</span>
                <span class="text-slate-500 dark:text-slate-400">Sub-kategori</span>
            </div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                        <th class="py-3 px-4">Sub Kategori</th>
                        <th class="py-3 px-3 text-center">Jukir</th>
                        <th class="py-3 px-3 text-center">Titik</th>
                        <th class="py-3 px-4 text-right">Tunai</th>
                        <th class="py-3 px-3 text-right">Transaksi</th>
                        <th class="py-3 px-4 text-right">Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @php
                        $tkpList = $kategoriTKPData;
                    @endphp
                    @foreach ($tkpList as $tkp)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">
                                {{ $tkp->sub_kategori }}</td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $tkp->jml_jukir }}</td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $tkp->jml_titik }}</td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                Rp. {{ number_format($tkp->total_tunai) }}
                            </td>
                            <td class="px-3 py-3 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                {{ number_format($tkp->total_jml_trx) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                Rp. {{ number_format($tkp->total_non_tunai) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                Rp. {{ number_format($tkp->total) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                        <td class="px-4 py-3"># Total TKP</td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($tkpList->sum('jml_jukir')) }}
                        </td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($tkpList->sum('jml_titik')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($tkpList->sum('total_tunai')) }}
                        </td>
                        <td class="px-3 py-3 text-right font-mono-num">
                            {{ number_format($tkpList->sum('total_jml_trx')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">
                            Rp. {{ number_format($tkpList->sum('total_non_tunai')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($tkpList->sum('total')) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- TAB 2: TOP JUKIR (LEADERBOARD) -->
        <div x-show="currentTab === 'jukir'" class="overflow-x-auto" style="display: none;">
            <div class="px-6 py-3 bg-slate-50/50 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2">
                    <span class="font-bold text-slate-800 dark:text-slate-200">Top {{ $limitTopJukir }} Juru Parkir Penyetor Terbanyak</span>
                    <span class="text-slate-500 dark:text-slate-400 hidden sm:inline">&bull; Peringkat Kinerja</span>
                </div>
                <div class="flex items-center gap-1">
                    @foreach ([5, 10, 20] as $lim)
                        <button type="button" wire:click="setLimitTopJukir({{ $lim }})"
                            class="px-2.5 py-1 rounded-lg text-[11px] font-semibold transition-colors cursor-pointer {{ $limitTopJukir === $lim ? 'bg-blue-600 text-white' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700' }}">
                            Top {{ $lim }}
                        </button>
                    @endforeach
                </div>
            </div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                        <th class="py-3 px-4 text-center w-12">Rank</th>
                        <th class="py-3 px-4">Juru Parkir</th>
                        <th class="py-3 px-4">Titik Parkir</th>
                        <th class="py-3 px-4 text-right">Tunai</th>
                        <th class="py-3 px-4 text-right">Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Total Setoran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @foreach ($topJukirs as $index => $data)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 text-center">
                                @if ($index === 0)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-300 font-bold text-xs">🥇</span>
                                @elseif ($index === 1)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200 font-bold text-xs">🥈</span>
                                @elseif ($index === 2)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-700/20 text-amber-900 dark:text-amber-300 font-bold text-xs">🥉</span>
                                @else
                                    <span class="text-xs font-bold text-slate-500 dark:text-slate-400 font-mono-num">#{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="/admin/jukir/{{ $data->id }}" target="_blank"
                                    class="font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">
                                    {{ $data->nama_jukir }}
                                </a>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 font-mono-num mt-0.5">
                                    @if ($data->status == 'Non-Tunai')
                                        {{ $data->merchant_name }}
                                    @else
                                        {{ $data->kode_jukir }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $data->titik_parkir }}</div>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">
                                    {{ $data->lokasi_parkir }}</p>
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                Rp. {{ number_format($data->Tunai) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                Rp. {{ number_format($data->Non_Tunai) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                Rp. {{ number_format($data->Total) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- TAB 3: DATA BY AREA KECAMATAN -->
        <div x-show="currentTab === 'area'" class="overflow-x-auto" style="display: none;">
            <div class="px-6 py-3 bg-slate-50/50 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800 dark:text-slate-200">Realisasi Berdasarkan Wilayah Kecamatan</span>
                <span class="text-slate-500 dark:text-slate-400">Kota Mataram</span>
            </div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                        <th class="py-3 px-4">Area Kecamatan</th>
                        <th class="py-3 px-3 text-center">Jukir</th>
                        <th class="py-3 px-3 text-center">Titik</th>
                        <th class="py-3 px-4 text-right">Tunai</th>
                        <th class="py-3 px-3 text-right">Trx Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @foreach ($byArea as $area)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">
                                {{ $area->area }}
                            </td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $area->jukirs }}</td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $area->titik }}</td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                Rp. {{ number_format($area->tunai) }}
                            </td>
                            <td class="px-3 py-3 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                {{ number_format($area->jml_trx) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                Rp. {{ number_format($area->non_tunai) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                Rp. {{ number_format($area->total) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                        <td class="px-4 py-3"># Total Area</td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($byArea->sum('jukirs')) }}
                        </td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($byArea->sum('titik')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp.
                            {{ number_format($byArea->sum('tunai')) }}
                        </td>
                        <td class="px-3 py-3 text-right font-mono-num">
                            {{ number_format($byArea->sum('jml_trx')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">Rp.
                            {{ number_format($byArea->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp.
                            {{ number_format($byArea->sum('total')) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- TAB 4: BULANAN & TRIWULAN -->
        <div x-show="currentTab === 'bulan'" class="p-6 space-y-6" style="display: none;">
            <!-- Realisasi Per Triwulan (Cards) -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                        Realisasi Per Triwulan
                    </h4>
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Q1 - Q4 Tahun {{ $tahun }}</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($byTriwulan as $q)
                        <div class="p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-800 dark:text-slate-200">{{ $q->label }}</span>
                                <span class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">
                                    {{ number_format($q->total > 0 && $target > 0 ? ($q->total / $target) * 100 : 0, 2) }}%
                                </span>
                            </div>
                            <div class="mt-2 text-base font-extrabold text-slate-900 dark:text-white font-mono-num">
                                Rp. {{ number_format($q->total) }}
                            </div>
                            <div class="mt-2 pt-2 border-t border-slate-200/60 dark:border-slate-800 text-[11px] text-slate-600 dark:text-slate-400 flex justify-between">
                                <span>Non-Tunai:</span>
                                <span class="font-mono-num font-semibold text-slate-800 dark:text-slate-200">Rp. {{ number_format($q->non_tunai) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tabel Data Per Bulan -->
            <div class="border border-slate-200/80 dark:border-slate-800 rounded-xl overflow-hidden">
                <div class="px-4 py-3 bg-slate-50/80 dark:bg-slate-800/60 border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Rincian Perolehan Per Bulan</span>
                    <button type="button" wire:click="exportBulan"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/70 dark:text-emerald-300 rounded-lg border border-emerald-200/60 dark:border-emerald-800/60 transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z" clip-rule="evenodd" />
                        </svg>
                        <span>Export CSV</span>
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                                <th class="py-2.5 px-4">Bulan</th>
                                <th class="py-2.5 px-4 text-right">Berlangganan</th>
                                <th class="py-2.5 px-4 text-right">Tunai</th>
                                <th class="py-2.5 px-3 text-right">Trx Non-Tunai</th>
                                <th class="py-2.5 px-4 text-right">Non-Tunai</th>
                                <th class="py-2.5 px-4 text-right">Total</th>
                                <th class="py-2.5 px-4 text-center">Ach (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                            @foreach ($byBulan as $data)
                                <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                                    <td class="px-4 py-2.5 font-semibold text-slate-900 dark:text-white">
                                        {{ date('F', mktime(0, 0, 0, $data->bulan, 1)) }} {{ $data->tahun }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                        Rp. {{ number_format($data->berlangganan) }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                        Rp. {{ number_format($data->tunai) }}
                                    </td>
                                    <td class="px-3 py-2.5 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                        {{ number_format($data->jml_trx) }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                        Rp. {{ number_format($data->non_tunai) }}
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                        Rp. {{ number_format($data->total) }}
                                    </td>
                                    <td class="px-4 py-2.5 text-center font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                        {{ number_format($data->total > 0 && $target > 0 ? ($data->total / $target) * 100 : 0, 2) }} %
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                                <td class="px-4 py-3"># Total Tahunan</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp. {{ number_format($byBulan->sum('berlangganan')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp. {{ number_format($byBulan->sum('tunai')) }}</td>
                                <td class="px-3 py-3 text-right font-mono-num">{{ number_format($byBulan->sum('jml_trx')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">Rp. {{ number_format($byBulan->sum('non_tunai')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp. {{ number_format($byBulan->sum('total')) }}</td>
                                <td class="px-4 py-3 text-center font-mono-num text-blue-600 dark:text-blue-400">
                                    {{ number_format($byBulan->sum('total') > 0 && $target > 0 ? ($byBulan->sum('total') / $target) * 100 : 0, 2) }} %
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Tabel Kategori Per Bulan (dengan Sub-kategori TKP Alpine Collapse) -->
            <div class="border border-slate-200/80 dark:border-slate-800 rounded-xl overflow-hidden mt-6">
                <div class="px-4 py-3 bg-slate-50/80 dark:bg-slate-800/60 border-b border-slate-200/80 dark:border-slate-800">
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Rincian Kategori Per Bulan</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                                <th class="py-2.5 px-4">Bulan</th>
                                <th class="py-2.5 px-4">Kategori</th>
                                <th class="py-2.5 px-3 text-center">Titik</th>
                                <th class="py-2.5 px-3 text-center">Jukir</th>
                                <th class="py-2.5 px-4 text-right">Tunai</th>
                                <th class="py-2.5 px-3 text-right">Trx</th>
                                <th class="py-2.5 px-4 text-right">Non-Tunai</th>
                                <th class="py-2.5 px-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                            @php
                                $byMonthGrouped = $kategoriByMonth->groupBy('bulan');
                                $tkpByMonthGrouped = $kategoriByMonthTKP->groupBy('bulan');
                            @endphp
                            @foreach ($byMonthGrouped as $bln => $rows)
                                <tr class="bg-blue-50/60 dark:bg-blue-950/40">
                                    <td colspan="8" class="px-4 py-1.5 text-xs font-bold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                        {{ date('F', mktime(0, 0, 0, $bln, 1)) }} {{ $rows->first()->tahun }}
                                    </td>
                                </tr>
                                @foreach ($rows as $row)
                                    @if ($row->kategori === 'TKP')
                                        @php
                                            $tkpSubRows = isset($tkpByMonthGrouped[$bln]) ? $tkpByMonthGrouped[$bln] : collect();
                                        @endphp
                                        <tbody x-data="{ open: false }">
                                            <tr class="hover:bg-blue-50/30 dark:hover:bg-slate-800/40 transition-colors">
                                                <td class="px-4 py-2 text-slate-500 dark:text-slate-400 font-medium">
                                                    {{ date('M', mktime(0, 0, 0, $row->bulan, 1)) }} - {{ $row->tahun }}
                                                </td>
                                                <td class="px-4 py-2 font-semibold text-slate-900 dark:text-white">
                                                    <div class="flex items-center gap-1">
                                                        <span>{{ $row->kategori }}</span>
                                                        @if ($tkpSubRows->isNotEmpty())
                                                            <button type="button" @click="open = !open"
                                                                class="ml-1 inline-flex items-center justify-center w-5 h-5 rounded text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-all focus:outline-none cursor-pointer"
                                                                :title="open ? 'Sembunyikan' : 'Tampilkan sub-kategori'">
                                                                <svg class="w-3.5 h-3.5 transition-transform duration-200"
                                                                    :class="open ? 'rotate-180' : 'rotate-0'" viewBox="0 0 20 20" fill="currentColor">
                                                                    <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                                                </svg>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="px-3 py-2 text-center font-mono-num text-slate-800 dark:text-slate-200">{{ number_format($row->jml_titik) }}</td>
                                                <td class="px-3 py-2 text-center font-mono-num text-slate-800 dark:text-slate-200">{{ number_format($row->jml_jukir) }}</td>
                                                <td class="px-4 py-2 text-right font-mono-num text-slate-700 dark:text-slate-300">Rp. {{ number_format($row->tunai) }}</td>
                                                <td class="px-3 py-2 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ number_format($row->jml_trx) }}</td>
                                                <td class="px-4 py-2 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">Rp. {{ number_format($row->non_tunai) }}</td>
                                                <td class="px-4 py-2 text-right font-mono-num font-bold text-slate-900 dark:text-white">Rp. {{ number_format($row->total) }}</td>
                                            </tr>
                                            @foreach ($tkpSubRows as $sub)
                                                <tr x-show="open" x-cloak class="text-slate-600 dark:text-slate-300 bg-slate-50/50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-800/80">
                                                    <td class="px-4 py-1.5 text-xs"></td>
                                                    <td class="pl-7 pr-4 py-1.5 text-xs text-blue-600 dark:text-blue-400 font-medium">
                                                        <span class="mr-1 opacity-50">↳</span>{{ $sub->sub_kategori }}
                                                    </td>
                                                    <td class="px-3 py-1.5 text-center font-mono-num text-slate-700 dark:text-slate-300">{{ number_format($sub->jml_titik) }}</td>
                                                    <td class="px-3 py-1.5 text-center font-mono-num text-slate-700 dark:text-slate-300">{{ number_format($sub->jml_jukir) }}</td>
                                                    <td class="px-4 py-1.5 text-right font-mono-num text-slate-700 dark:text-slate-300">Rp. {{ number_format($sub->tunai) }}</td>
                                                    <td class="px-3 py-1.5 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ number_format($sub->jml_trx) }}</td>
                                                    <td class="px-4 py-1.5 text-right font-mono-num text-blue-600 dark:text-blue-400">Rp. {{ number_format($sub->non_tunai) }}</td>
                                                    <td class="px-4 py-1.5 text-right font-mono-num font-semibold text-slate-900 dark:text-white">Rp. {{ number_format($sub->total) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    @else
                                        <tr class="hover:bg-blue-50/30 dark:hover:bg-slate-800/40 transition-colors">
                                            <td class="px-4 py-2 text-slate-500 dark:text-slate-400 font-medium">
                                                {{ date('M', mktime(0, 0, 0, $row->bulan, 1)) }} - {{ $row->tahun }}
                                            </td>
                                            <td class="px-4 py-2 font-semibold text-slate-900 dark:text-white">
                                                {{ $row->kategori }}
                                            </td>
                                            <td class="px-3 py-2 text-center font-mono-num text-slate-800 dark:text-slate-200">{{ number_format($row->jml_titik) }}</td>
                                            <td class="px-3 py-2 text-center font-mono-num text-slate-800 dark:text-slate-200">{{ number_format($row->jml_jukir) }}</td>
                                            <td class="px-4 py-2 text-right font-mono-num text-slate-700 dark:text-slate-300">Rp. {{ number_format($row->tunai) }}</td>
                                            <td class="px-3 py-2 text-right font-mono-num text-slate-600 dark:text-slate-300">{{ number_format($row->jml_trx) }}</td>
                                            <td class="px-4 py-2 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">Rp. {{ number_format($row->non_tunai) }}</td>
                                            <td class="px-4 py-2 text-right font-mono-num font-bold text-slate-900 dark:text-white">Rp. {{ number_format($row->total) }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                                <!-- Subtotal per Month -->
                                <tr class="text-xs font-semibold text-blue-900 dark:text-blue-200 bg-blue-100/50 dark:bg-blue-950/60">
                                    <td class="px-4 py-2" colspan="2">
                                        Subtotal {{ date('F', mktime(0, 0, 0, $bln, 1)) }} - {{ $rows->first()->tahun }}
                                    </td>
                                    <td class="px-3 py-2 text-center font-mono-num">{{ number_format($rows->sum('jml_titik')) }}</td>
                                    <td class="px-3 py-2 text-center font-mono-num">{{ number_format($rows->sum('jml_jukir')) }}</td>
                                    <td class="px-4 py-2 text-right font-mono-num">Rp. {{ number_format($rows->sum('tunai')) }}</td>
                                    <td class="px-3 py-2 text-right font-mono-num">{{ number_format($rows->sum('jml_trx')) }}</td>
                                    <td class="px-4 py-2 text-right font-mono-num">Rp. {{ number_format($rows->sum('non_tunai')) }}</td>
                                    <td class="px-4 py-2 text-right font-mono-num">Rp. {{ number_format($rows->sum('total')) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                                <td class="px-4 py-3" colspan="4"># Total Semua Bulan</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp. {{ number_format($kategoriByMonth->sum('tunai')) }}</td>
                                <td class="px-3 py-3 text-right font-mono-num">{{ number_format($kategoriByMonth->sum('jml_trx')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">Rp. {{ number_format($kategoriByMonth->sum('non_tunai')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp. {{ number_format($kategoriByMonth->sum('total')) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </x-card>
</div>
