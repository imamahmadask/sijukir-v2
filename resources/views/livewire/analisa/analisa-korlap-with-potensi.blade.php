<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Analisa Korlap & Potensi Pendapatan
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Pemetaan potensi retribusi harian dan bulanan terhadap realisasi capaian setoran per Koordinator Lapangan.
            </p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Tahun -->
            <div>
                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tahun</label>
                <select wire:model.live="tahun" class="form-select text-xs">
                    @for ($y = date('Y') + 1; $y >= 2024; $y--)
                        <option value="{{ $y }}">Tahun {{ $y }}</option>
                    @endfor
                </select>
            </div>

            <!-- Bulan -->
            <div>
                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Bulan</label>
                <select wire:model.live="bulan" class="form-select text-xs">
                    <option value="all">Semua Bulan (Kumulatif)</option>
                    <option value="01">Januari</option>
                    <option value="02">Februari</option>
                    <option value="03">Maret</option>
                    <option value="04">April</option>
                    <option value="05">Mei</option>
                    <option value="06">Juni</option>
                    <option value="07">Juli</option>
                    <option value="08">Agustus</option>
                    <option value="09">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>
            </div>

            <!-- Filter Kecamatan -->
            <div>
                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kecamatan</label>
                <select wire:model.live="filterKecamatan" class="form-select text-xs">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($kecamatans as $kecamatan)
                        <option value="{{ $kecamatan->kode }}">{{ $kecamatan->Kecamatan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Search -->
            <div>
                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Pencarian</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama korlap..."
                        class="form-input pl-9 text-xs" />
                </div>
            </div>
        </div>

        <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
            <div>
                Periode Analisa: <span class="font-bold text-blue-600 dark:text-blue-400">{{ $bulan == 'all' ? 'Sepanjang Tahun ' . $tahun : date('F', mktime(0, 0, 0, (int)$bulan, 1)) . ' ' . $tahun }}</span>
            </div>
            <div>
                Total Korlap: <span class="font-bold text-slate-800 dark:text-slate-200">{{ $korlaps->count() }}</span>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th class="py-3 px-4">Nama Korlap</th>
                        @if ($bulan != 'all')
                            <th class="py-3 px-3 text-center">Jukir</th>
                        @endif
                        <th class="py-3 px-4 text-right">Potensi Harian</th>
                        <th class="py-3 px-4 text-right">Potensi Bulanan</th>
                        <th class="py-3 px-4 text-right">Kompensasi</th>
                        <th class="py-3 px-4 text-right">Realisasi Setor</th>
                        <th class="py-3 px-4 text-center">Ach (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @forelse ($korlaps as $index => $korlap)
                        <tr wire:key="potensi-korlap-{{ $korlap->korlap_id ?? $index }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4 text-center font-mono-num text-slate-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3 px-4 font-semibold text-slate-900 dark:text-white">
                                {{ $korlap->korlap->nama }}
                            </td>
                            @if ($bulan != 'all')
                                <td class="py-3 px-3 text-center font-mono-num font-semibold text-slate-700 dark:text-slate-300">
                                    {{ $korlap->jml_jukir }}
                                </td>
                            @endif
                            <td class="py-3 px-4 text-right font-mono-num text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                Rp {{ number_format($korlap->potensi_harian) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                Rp {{ number_format($korlap->potensi_bulanan) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-slate-500 whitespace-nowrap">
                                Rp {{ number_format($korlap->kompensasi) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                                Rp {{ number_format($korlap->pencapaian) }}
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold font-mono-num {{ $korlap->ach >= 100 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : ($korlap->ach >= 70 ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300') }}">
                                    {{ number_format($korlap->ach, 1) }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $bulan != 'all' ? 8 : 7 }}" class="py-10 text-center text-slate-400">
                                Tidak ada data potensi korlap untuk filter yang dipilih
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t border-slate-200 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-xs font-bold text-slate-900 dark:text-white">
                        <td colspan="2" class="py-3 px-4">
                            Total / Rata-rata
                        </td>
                        @if ($bulan != 'all')
                            <td class="py-3 px-3 text-center font-mono-num">
                                {{ $korlaps->sum('jml_jukir') }}
                            </td>
                        @endif
                        <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                            Rp {{ number_format($korlaps->sum('potensi_harian')) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                            Rp {{ number_format($korlaps->sum('potensi_bulanan')) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                            Rp {{ number_format($korlaps->sum('kompensasi')) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                            Rp {{ number_format($korlaps->sum('pencapaian')) }}
                        </td>
                        <td class="py-3 px-4 text-center font-mono-num text-blue-600 dark:text-blue-400 whitespace-nowrap">
                            {{ number_format($korlaps->average('ach'), 1) }}%
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
