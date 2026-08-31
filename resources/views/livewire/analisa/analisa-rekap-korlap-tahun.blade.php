<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Matriks Rekap Korlap Tahunan (12 Bulan)
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Pemantauan komparatif rasio produktivitas jukir setiap bulan dalam kurun waktu satu tahun anggaran.
            </p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Filter Tahun -->
            <div>
                <select wire:model.live="tahun" class="form-select text-xs">
                    <option value="">Pilih Tahun</option>
                    <option value="2024">Tahun 2024</option>
                    <option value="2025">Tahun 2025</option>
                    <option value="2026">Tahun 2026</option>
                </select>
            </div>

            <!-- Filter Kecamatan -->
            <div>
                <select wire:model.live="filterKecamatan" class="form-select text-xs">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($kecamatans as $kecamatan)
                        <option value="{{ $kecamatan->kode }}">{{ $kecamatan->Kecamatan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status -->
            <div>
                <select wire:model.live="filterStatus" class="form-select text-xs">
                    <option value="">Semua Status (ASN / Non-ASN)</option>
                    <option value="ASN">ASN</option>
                    <option value="Non-ASN">Non-ASN</option>
                </select>
            </div>

            <!-- Search -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari korlap..."
                    class="form-input pl-9 text-xs" />
            </div>
        </div>

        <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
            <div>
                <span class="italic font-medium">Legenda: <strong>H</strong> = Hijau, <strong>K</strong> = Kuning, <strong>M</strong> = Merah &bull; Bobot: H(9), K(3), M(0)</span>
            </div>
            <div class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">
                Tahun: {{ $tahun }}
            </div>
        </div>
    </div>

    <!-- Data Matrix Card (Horizontal Scroll) -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto max-h-[680px]">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="sticky top-0 z-20 bg-slate-50/95 dark:bg-slate-900/95 backdrop-blur-xs border-b border-slate-200/80 dark:border-slate-800">
                    <tr class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th rowspan="2" class="sticky left-0 bg-slate-50/95 dark:bg-slate-900/95 z-30 px-4 py-3 min-w-[190px] border-r border-slate-200/80 dark:border-slate-800">
                            Nama Korlap
                        </th>
                        @foreach (range(1, 12) as $month)
                            <th colspan="4" class="px-2 py-2 text-center border-l border-slate-200/80 dark:border-slate-800">
                                {{ date('M', mktime(0, 0, 0, $month, 1)) }}
                            </th>
                        @endforeach
                        <th colspan="4" class="px-3 py-2 text-center border-l border-blue-200 dark:border-blue-900/50 bg-blue-50/50 dark:bg-blue-950/30 text-blue-700 dark:text-blue-300">
                            Total {{ $tahun }}
                        </th>
                        <th rowspan="2" class="px-3 py-3 text-center border-l border-slate-200/80 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-800/70">
                            Skor
                        </th>
                    </tr>
                    <tr class="text-[10px] font-bold text-slate-400 border-t border-slate-100 dark:border-slate-800">
                        @foreach (range(1, 12) as $month)
                            <th class="px-1.5 py-1 text-center border-l border-slate-200/60 dark:border-slate-800">Jkr</th>
                            <th class="px-1.5 py-1 text-center text-emerald-600">H</th>
                            <th class="px-1.5 py-1 text-center text-amber-600">K</th>
                            <th class="px-1.5 py-1 text-center text-rose-600">M</th>
                        @endforeach
                        <!-- Total Kolom -->
                        <th class="px-2 py-1 text-center border-l border-blue-200 dark:border-blue-900/50 bg-blue-50/50 dark:bg-blue-950/30 text-blue-700 dark:text-blue-300">Jkr</th>
                        <th class="px-2 py-1 text-center text-emerald-600 bg-blue-50/50 dark:bg-blue-950/30">H%</th>
                        <th class="px-2 py-1 text-center text-amber-600 bg-blue-50/50 dark:bg-blue-950/30">K%</th>
                        <th class="px-2 py-1 text-center text-rose-600 bg-blue-50/50 dark:bg-blue-950/30">M%</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($processedSummaries as $summary)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="sticky left-0 bg-white dark:bg-slate-900 z-10 px-4 py-2.5 min-w-[190px] border-r border-slate-200/80 dark:border-slate-800 shadow-xs">
                                <span class="font-semibold text-slate-900 dark:text-white block">{{ $summary['korlap_nama'] }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">({{ $summary['korlap_status'] }})</span>
                            </td>
                            @foreach (range(1, 12) as $month)
                                @php
                                    $monthData = $summary['data']->firstWhere('bulan', $month) ?? (object) [];
                                    $jml = $monthData->jml_jukir ?? 0;
                                @endphp
                                <td class="px-1.5 py-2 text-center font-mono-num text-[11px] border-l border-slate-100 dark:border-slate-800/60 {{ $jml > 0 ? 'font-semibold text-slate-700 dark:text-slate-300' : 'text-slate-300 dark:text-slate-600' }}">
                                    {{ $jml ?: '-' }}
                                </td>
                                <td class="px-1 py-2 text-center font-mono-num text-[11px] {{ ($monthData->ach_hijau ?? 0) > 0 ? 'text-emerald-600 dark:text-emerald-400 font-semibold' : 'text-slate-300 dark:text-slate-600' }}">
                                    {{ ($monthData->ach_hijau ?? 0) > 0 ? number_format($monthData->ach_hijau) . '%' : '-' }}
                                </td>
                                <td class="px-1 py-2 text-center font-mono-num text-[11px] {{ ($monthData->ach_kuning ?? 0) > 0 ? 'text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-300 dark:text-slate-600' }}">
                                    {{ ($monthData->ach_kuning ?? 0) > 0 ? number_format($monthData->ach_kuning) . '%' : '-' }}
                                </td>
                                <td class="px-1 py-2 text-center font-mono-num text-[11px] {{ ($monthData->ach_merah ?? 0) > 0 ? 'text-rose-600 dark:text-rose-400 font-semibold' : 'text-slate-300 dark:text-slate-600' }}">
                                    {{ ($monthData->ach_merah ?? 0) > 0 ? number_format($monthData->ach_merah) . '%' : '-' }}
                                </td>
                            @endforeach

                            <!-- Kolom Ringkasan Tahunan -->
                            <td class="px-2 py-2 text-center font-mono-num font-bold text-slate-900 dark:text-white border-l border-blue-100 dark:border-blue-900/40 bg-blue-50/30 dark:bg-blue-950/20">
                                {{ $summary['total_jukir'] }}
                            </td>
                            <td class="px-2 py-2 text-center font-mono-num font-bold text-emerald-600 dark:text-emerald-400 bg-blue-50/30 dark:bg-blue-950/20">
                                {{ number_format($summary['persen_hijau']) }}%
                            </td>
                            <td class="px-2 py-2 text-center font-mono-num font-bold text-amber-600 dark:text-amber-400 bg-blue-50/30 dark:bg-blue-950/20">
                                {{ number_format($summary['persen_kuning']) }}%
                            </td>
                            <td class="px-2 py-2 text-center font-mono-num font-bold text-rose-600 dark:text-rose-400 bg-blue-50/30 dark:bg-blue-950/20">
                                {{ number_format($summary['persen_merah']) }}%
                            </td>
                            <td class="px-3 py-2 text-center font-mono-num font-bold text-blue-700 dark:text-blue-300 border-l border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/40">
                                {{ number_format($summary['skor_akhir'], 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="54" class="py-12 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />
                                </svg>
                                Tidak ada data rekap tahunan yang ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
