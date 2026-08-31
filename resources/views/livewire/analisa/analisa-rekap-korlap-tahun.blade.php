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

    <!-- Data Matrix Card with Interactive Period Selector -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden space-y-0">
        <!-- Toolbar Navigasi Periode (Kuartal & Pills Bulan) -->
        <div class="p-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 space-y-3">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <!-- Tab Pilihan Periode Cepat -->
                <div class="flex flex-wrap items-center gap-1.5 p-1 bg-slate-200/70 dark:bg-slate-800/80 rounded-xl">
                    <button type="button" wire:click="setPeriod('all')"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $selectedPeriod === 'all' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                        Semua (12 Bln)
                    </button>
                    <button type="button" wire:click="setPeriod('q1')"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $selectedPeriod === 'q1' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                        Q1 (Jan - Mar)
                    </button>
                    <button type="button" wire:click="setPeriod('q2')"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $selectedPeriod === 'q2' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                        Q2 (Apr - Jun)
                    </button>
                    <button type="button" wire:click="setPeriod('q3')"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $selectedPeriod === 'q3' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                        Q3 (Jul - Sep)
                    </button>
                    <button type="button" wire:click="setPeriod('q4')"
                        class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $selectedPeriod === 'q4' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                        Q4 (Okt - Des)
                    </button>
                    <button type="button" wire:click="setPeriod('s1')"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $selectedPeriod === 's1' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                        S1
                    </button>
                    <button type="button" wire:click="setPeriod('s2')"
                        class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition-all cursor-pointer {{ $selectedPeriod === 's2' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}">
                        S2
                    </button>
                    <!-- Tombol Cepat Jan vs Des -->
                    <button type="button" wire:click="compareJanDes"
                        class="px-3 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer flex items-center gap-1.5 {{ $selectedPeriod === 'jan_des' ? 'bg-indigo-600 text-white shadow-xs' : 'text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/60' }}"
                        title="Bandingkan langsung awal tahun (Januari) vs akhir tahun (Desember)">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                        </svg>
                        <span>Jan vs Des</span>
                    </button>
                    <!-- Tombol Hanya Skor Akhir (Tanpa Kolom Bulan) -->
                    <button type="button" wire:click="clearMonths"
                        class="px-3 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer flex items-center gap-1.5 {{ count($selectedMonths) === 0 ? 'bg-rose-600 text-white shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-950/40 dark:hover:text-rose-300' }}"
                        title="Sembunyikan seluruh kolom bulan dan hanya tampilkan rangkuman skor akhir tahunan">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <span>Hanya Skor Akhir</span>
                    </button>
                </div>

                <!-- Info Bulan Terpilih & Reset -->
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-slate-500 dark:text-slate-400">
                        @if(count($selectedMonths) === 0)
                            <span class="inline-flex items-center gap-1 text-rose-600 dark:text-rose-400 font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Mode Ringkas: Hanya Skor Akhir (0 Bulan)
                            </span>
                        @else
                            Menampilkan <strong class="text-slate-900 dark:text-white font-mono-num">{{ count($selectedMonths) }}</strong> dari 12 Bulan
                        @endif
                    </span>
                    @if(count($selectedMonths) > 0)
                        <button type="button" wire:click="clearMonths"
                            class="text-slate-500 hover:text-rose-600 dark:text-slate-400 dark:hover:text-rose-400 font-semibold flex items-center gap-1 cursor-pointer"
                            title="Hapus semua pilihan bulan">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                            <span>Clear Pilihan</span>
                        </button>
                    @endif
                    @if(count($selectedMonths) < 12)
                        <button type="button" wire:click="resetToAll"
                            class="text-blue-600 dark:text-blue-400 hover:underline font-semibold flex items-center gap-1 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                            <span>Semua (12)</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Barisan Pills 12 Bulan (Akses & Toggle Multi-Pilih Bebas) -->
            <div class="flex flex-wrap items-center gap-1.5 pt-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500 mr-1 shrink-0">
                    Pilih Bulan:
                </span>
                @php
                    $monthNames = [
                        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Ags',
                        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                    ];
                @endphp
                @foreach ($monthNames as $mNum => $mLabel)
                    @php
                        $isSelected = in_array($mNum, $selectedMonths);
                    @endphp
                    <div class="inline-flex items-center">
                        <button type="button"
                            wire:click="toggleMonth({{ $mNum }})"
                            class="px-2.5 py-1 text-[11px] font-semibold rounded-lg transition-all cursor-pointer border flex items-center gap-1 {{ $isSelected ? 'bg-blue-600 text-white border-blue-600 shadow-xs' : 'bg-white dark:bg-slate-800 text-slate-500 dark:text-slate-400 border-slate-200/80 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600' }}"
                            title="{{ $isSelected ? 'Klik untuk melepas bulan ' . $mLabel : 'Klik untuk menambahkan bulan ' . $mLabel . ' ke tabel perbandingan' }}">
                            @if($isSelected)
                                <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                            @endif
                            <span>{{ $mLabel }}</span>
                        </button>
                    </div>
                @endforeach

                <span class="text-[10px] text-slate-400 dark:text-slate-500 ml-1 italic">
                    (Klik tombol bulan untuk menambah / mengurangi bulan pembanding)
                </span>
            </div>
        </div>

        <!-- Tabel Matriks Responsif -->
        <div class="overflow-x-auto max-h-[680px]">
            <table class="w-full text-left border-collapse text-xs">
                <thead class="sticky top-0 z-20 bg-slate-50/95 dark:bg-slate-900/95 backdrop-blur-xs border-b border-slate-200/80 dark:border-slate-800">
                    <tr class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th rowspan="2" class="sticky left-0 bg-slate-50/95 dark:bg-slate-900/95 z-30 px-4 py-3 min-w-[200px] border-r border-slate-200/80 dark:border-slate-800 shadow-xs">
                            Nama Korlap
                        </th>
                        @foreach ($selectedMonths as $month)
                            <th colspan="4" class="px-2 py-2 text-center border-l border-slate-200/80 dark:border-slate-800 bg-slate-50/60 dark:bg-slate-900/60">
                                <div class="flex items-center justify-center gap-1">
                                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ date('F', mktime(0, 0, 0, $month, 1)) }}</span>
                                    <span class="text-[10px] text-slate-400">({{ date('M', mktime(0, 0, 0, $month, 1)) }})</span>
                                </div>
                            </th>
                        @endforeach
                        <th colspan="4" class="px-3 py-2 text-center border-l border-blue-200 dark:border-blue-900/50 bg-blue-50/60 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300">
                            Total Akumulasi {{ $tahun }}
                        </th>
                        <th rowspan="2" class="px-3 py-3 text-center border-l border-slate-200/80 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-800/70 font-bold text-slate-700 dark:text-slate-200">
                            Skor
                        </th>
                    </tr>
                    <tr class="text-[10px] font-bold text-slate-400 border-t border-slate-100 dark:border-slate-800">
                        @foreach ($selectedMonths as $month)
                            <th class="px-2 py-1 text-center border-l border-slate-200/60 dark:border-slate-800" title="Jumlah Jukir Aktif">Jkr</th>
                            <th class="px-2 py-1 text-center text-emerald-600" title="Capaian Hijau">H%</th>
                            <th class="px-2 py-1 text-center text-amber-600" title="Capaian Kuning">K%</th>
                            <th class="px-2 py-1 text-center text-rose-600" title="Capaian Merah">M%</th>
                        @endforeach
                        <!-- Total Kolom -->
                        <th class="px-2 py-1 text-center border-l border-blue-200 dark:border-blue-900/50 bg-blue-50/60 dark:bg-blue-950/40 text-blue-700 dark:text-blue-300 font-bold">Jkr</th>
                        <th class="px-2 py-1 text-center text-emerald-600 bg-blue-50/60 dark:bg-blue-950/40 font-bold">H%</th>
                        <th class="px-2 py-1 text-center text-amber-600 bg-blue-50/60 dark:bg-blue-950/40 font-bold">K%</th>
                        <th class="px-2 py-1 text-center text-rose-600 bg-blue-50/60 dark:bg-blue-950/40 font-bold">M%</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($processedSummaries as $summary)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="sticky left-0 bg-white dark:bg-slate-900 z-10 px-4 py-2.5 min-w-[200px] border-r border-slate-200/80 dark:border-slate-800 shadow-xs">
                                <span class="font-semibold text-slate-900 dark:text-white block leading-tight">{{ $summary['korlap_nama'] }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">Status: {{ $summary['korlap_status'] }}</span>
                            </td>
                            @foreach ($selectedMonths as $month)
                                @php
                                    $monthData = $summary['data']->firstWhere('bulan', $month) ?? (object) [];
                                    $jml = $monthData->jml_jukir ?? 0;
                                @endphp
                                <td class="px-2 py-2 text-center font-mono-num text-[11px] border-l border-slate-100 dark:border-slate-800/60 {{ $jml > 0 ? 'font-semibold text-slate-700 dark:text-slate-300' : 'text-slate-300 dark:text-slate-600' }}">
                                    {{ $jml ?: '-' }}
                                </td>
                                <td class="px-1.5 py-2 text-center font-mono-num text-[11px] {{ ($monthData->ach_hijau ?? 0) > 0 ? 'text-emerald-600 dark:text-emerald-400 font-semibold' : 'text-slate-300 dark:text-slate-600' }}">
                                    {{ ($monthData->ach_hijau ?? 0) > 0 ? number_format($monthData->ach_hijau) . '%' : '-' }}
                                </td>
                                <td class="px-1.5 py-2 text-center font-mono-num text-[11px] {{ ($monthData->ach_kuning ?? 0) > 0 ? 'text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-300 dark:text-slate-600' }}">
                                    {{ ($monthData->ach_kuning ?? 0) > 0 ? number_format($monthData->ach_kuning) . '%' : '-' }}
                                </td>
                                <td class="px-1.5 py-2 text-center font-mono-num text-[11px] {{ ($monthData->ach_merah ?? 0) > 0 ? 'text-rose-600 dark:text-rose-400 font-semibold' : 'text-slate-300 dark:text-slate-600' }}">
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
                            <td colspan="{{ count($selectedMonths) * 4 + 6 }}" class="py-12 text-center text-slate-400">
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
