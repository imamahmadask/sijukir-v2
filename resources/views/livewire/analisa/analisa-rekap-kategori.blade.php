<div class="space-y-6">
    <!-- Header Page & Filter Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Rekap Jukir per Jenis & Kategori
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Laporan ringkasan potensi dan realisasi pendapatan jukir berdasarkan kategori lokasi (TKP & TJU).
            </p>
        </div>

        <!-- Filter Periode & Search -->
        <div class="flex flex-wrap items-center gap-2.5 bg-white dark:bg-slate-900 p-2 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs">
            <div class="flex items-center gap-2 px-2 border-r border-slate-200 dark:border-slate-800">
                <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Periode:</span>
                <select wire:model.live="tahun" class="form-select text-xs py-1 px-2 border-none bg-transparent focus:ring-0">
                    @for ($y = date('Y') + 1; $y >= 2024; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
                <select wire:model.live="bulan" class="form-select text-xs py-1 px-2 border-none bg-transparent focus:ring-0">
                    <option value="ALL">TAHUNAN</option>
                    @foreach (range(1, 12) as $m)
                        <option value="{{ sprintf('%02d', $m) }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari Jukir / Titik..."
                    class="form-input pl-8 text-xs py-1 w-44 md:w-56 border-none bg-transparent focus:ring-0" />
            </div>
        </div>
    </div>

    <!-- Summary Tables View (TKP & TJU) -->
    <div class="grid grid-cols-1 gap-6">
        @foreach (['TKP', 'TJU'] as $jenis)
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden transition-all duration-200 {{ $selectedJenis == $jenis && !$selectedKategori ? 'ring-2 ring-blue-500 shadow-md' : '' }}">
                <div class="p-4 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center bg-slate-50/50 dark:bg-slate-800/40 cursor-pointer hover:bg-slate-100/60 dark:hover:bg-slate-800 transition-colors"
                    wire:click="selectGroup('{{ $jenis }}')">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-8 rounded-xl flex items-center justify-center font-bold text-xs {{ $jenis == 'TKP' ? 'bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300' : 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' }}">
                            {{ $jenis }}
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-slate-900 dark:text-white">
                                Rekapitulasi Lokasi {{ $jenis == 'TKP' ? 'Tempat Khusus Parkir (TKP)' : 'Tepi Jalan Umum (TJU)' }}
                            </h3>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400">Klik header atau baris kategori untuk menyaring rincian jukir</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if ($selectedJenis == $jenis && !$selectedKategori)
                            <span class="flex h-2 w-2 rounded-full bg-blue-600 animate-pulse"></span>
                            <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Terpilih</span>
                        @else
                            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Lihat Semua {{ $jenis }} &rarr;</span>
                        @endif
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/30 dark:bg-slate-800/30 text-[11px] font-semibold text-slate-600 dark:text-slate-300 uppercase tracking-wider whitespace-nowrap">
                                <th class="py-3 px-4">Kategori Lokasi</th>
                                <th class="py-3 px-3 text-center">Jml Jukir</th>
                                <th class="py-3 px-3 text-center">Jml Titik</th>
                                <th class="py-3 px-3 text-right">Potensi</th>
                                <th class="py-3 px-3 text-right">Pendapatan</th>
                                <th class="py-3 px-3 text-right">Kompensasi</th>
                                <th class="py-3 px-3 text-right">Kurang Setor</th>
                                <th class="py-3 px-4 text-center">% Capaian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @php $jenisSummary = $summary->get($jenis, collect()); @endphp
                            @if ($jenisSummary->isEmpty())
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-slate-500 dark:text-slate-400">
                                        Data tidak ditemukan untuk periode ini
                                    </td>
                                </tr>
                            @else
                                @foreach ($jenisSummary as $kat => $vals)
                                    @php $ach = $vals['potensi'] > 0 ? (($vals['pendapatan'] + $vals['kompensasi']) / $vals['potensi'] * 100) : 0; @endphp
                                    <tr wire:key="kat-sum-{{ $jenis }}-{{ Str::slug($kat ?: 'none') }}" class="cursor-pointer hover:bg-blue-50/40 dark:hover:bg-blue-950/30 transition-colors {{ $selectedJenis == $jenis && $selectedKategori == $kat ? 'bg-blue-50/80 dark:bg-blue-950/50 font-semibold' : '' }}"
                                        wire:click="selectGroup('{{ $jenis }}', '{{ $kat }}')">
                                        <td class="py-3 px-4 whitespace-nowrap">
                                            <div class="font-bold text-slate-800 dark:text-slate-200">
                                                {{ $kat ?: 'TANPA KATEGORI' }}
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center font-mono-num font-bold text-blue-600 dark:text-blue-400 whitespace-nowrap">
                                            {{ number_format($vals['jumlah_jukir'] ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-3 text-center font-mono-num font-semibold text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                            {{ number_format($vals['jumlah_titik'] ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-3 text-right font-mono-num text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                            Rp {{ number_format($vals['potensi'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-3 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                                            Rp {{ number_format($vals['pendapatan'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-3 text-right font-mono-num text-slate-500 whitespace-nowrap">
                                            Rp {{ number_format($vals['kompensasi'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3 px-3 text-right font-mono-num whitespace-nowrap">
                                            @if ($vals['kurang_setor'] < 0)
                                                <span class="text-rose-600 dark:text-rose-400 font-bold">
                                                    -Rp {{ number_format(abs($vals['kurang_setor']), 0, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="text-emerald-600 dark:text-emerald-400 font-semibold">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 whitespace-nowrap text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold font-mono-num {{ $ach >= 90 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : ($ach >= 70 ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300') }}">
                                                {{ number_format($ach, 1) }}%
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-slate-200 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                <th class="py-3 px-4">Total {{ $jenis }}</th>
                                <th class="py-3 px-3 text-center font-mono-num">
                                    {{ number_format($summary->get($jenis, collect())->sum('jumlah_jukir'), 0, ',', '.') }}
                                </th>
                                <th class="py-3 px-3 text-center font-mono-num">
                                    {{ number_format($summary->get($jenis, collect())->sum('jumlah_titik'), 0, ',', '.') }}
                                </th>
                                <th class="py-3 px-3 text-right font-mono-num">
                                    Rp {{ number_format($summary->get($jenis, collect())->sum('potensi'), 0, ',', '.') }}
                                </th>
                                <th class="py-3 px-3 text-right font-mono-num text-emerald-600 dark:text-emerald-400">
                                    Rp {{ number_format($summary->get($jenis, collect())->sum('pendapatan'), 0, ',', '.') }}
                                </th>
                                <th class="py-3 px-3 text-right font-mono-num text-slate-500">
                                    Rp {{ number_format($summary->get($jenis, collect())->sum('kompensasi'), 0, ',', '.') }}
                                </th>
                                <th class="py-3 px-3 text-right font-mono-num text-rose-600 dark:text-rose-400">
                                    Rp {{ number_format($summary->get($jenis, collect())->sum('kurang_setor'), 0, ',', '.') }}
                                </th>
                                <th class="py-3 px-4 text-center font-mono-num text-blue-600 dark:text-blue-400">
                                    {{ $summary->get($jenis, collect())->sum('potensi') > 0 ? number_format((($summary->get($jenis, collect())->sum('pendapatan') + $summary->get($jenis, collect())->sum('kompensasi')) / $summary->get($jenis, collect())->sum('potensi')) * 100, 1, ',', '.') : 0 }}%
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Detail Table (Conditional saat Jenis / Kategori diklik) -->
    @if ($selectedJenis)
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/50">
                <div class="flex items-center gap-3">
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                        Rincian Jukir & Titik Lokasi:
                    </h3>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 text-xs font-bold uppercase">
                        <span>{{ $selectedJenis }}</span>
                        @if ($selectedKategori)
                            <span>&bull;</span>
                            <span>{{ $selectedKategori }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="exportKategori"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-xl shadow-xs transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        <span>Export Excel</span>
                    </button>
                    <button wire:click="$set('selectedJenis', null)"
                        class="p-1.5 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 rounded-lg transition-colors cursor-pointer" title="Tutup Rincian">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                            <th class="py-3 px-4 w-12">No</th>
                            <th class="py-3 px-4">Titik Parkir & Lokasi</th>
                            <th class="py-3 px-4">Nama Jukir</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-4">Korlap & Wilayah</th>
                            <th class="py-3 px-4 text-right">Potensi</th>
                            <th class="py-3 px-4 text-right">Pendapatan</th>
                            <th class="py-3 px-4 text-right">Kompensasi</th>
                            <th class="py-3 px-4 text-right">Kurang Setor</th>
                            <th class="py-3 px-4 text-center">% Ach</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($details as $jukir)
                            <tr wire:key="kat-jukir-{{ $jukir->id }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="py-3 px-4 font-mono-num text-slate-400 whitespace-nowrap">
                                    {{ $details->firstItem() + $loop->index }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $jukir->titik_parkir }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $jukir->lokasi_parkir }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-900 dark:text-white">{{ $jukir->nama_jukir }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono-num">{{ $jukir->merchant_name ?? $jukir->kode_jukir }}</div>
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $jukir->ket_jukir === 'Active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' }}">
                                        {{ $jukir->ket_jukir }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $jukir->korlap }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $jukir->area }}</div>
                                </td>
                                <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                                    Rp {{ number_format($jukir->potensi) }}
                                </td>
                                <td class="py-3 px-4 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                                    Rp {{ number_format($jukir->pendapatan) }}
                                </td>
                                <td class="py-3 px-4 text-right font-mono-num text-slate-500 whitespace-nowrap">
                                    Rp {{ number_format($jukir->kompensasi) }}
                                </td>
                                <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                                    @if ($jukir->kurang_setor < 0)
                                        <span class="text-rose-600 dark:text-rose-400 font-bold">
                                            -Rp {{ number_format(abs($jukir->kurang_setor)) }}
                                        </span>
                                    @else
                                        <span class="text-emerald-600 dark:text-emerald-400 font-semibold">—</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    @php $ach = $jukir->potensi > 0 ? (($jukir->pendapatan + $jukir->kompensasi) / $jukir->potensi * 100) : 0; @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold font-mono-num {{ $ach >= 90 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : ($ach >= 70 ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300') }}">
                                        {{ number_format($ach, 1) }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-10 text-center text-slate-500 dark:text-slate-400">
                                    Tidak ada data untuk filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($details instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $details->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="flex flex-col items-center justify-center py-12 bg-white dark:bg-slate-900 border border-dashed border-slate-200 dark:border-slate-800 rounded-2xl p-6 text-center">
            <svg class="w-12 h-12 text-slate-300 dark:text-slate-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" />
            </svg>
            <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Klik pada salah satu baris Kategori di tabel TKP atau TJU untuk memfilter rincian data Jukir di bawah.</p>
        </div>
    @endif
</div>
