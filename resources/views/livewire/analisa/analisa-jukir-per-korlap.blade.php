<div>
    <!-- Center Screen Blur Loading Overlay -->
    <div wire:loading.flex wire:target="bulan,filterKorlap,search,perPage,sortOrder,sortBy"
        class="fixed inset-0 z-[100] m-0 flex items-center justify-center w-screen h-screen min-h-dvh bg-slate-900/50 dark:bg-slate-950/70 backdrop-blur-sm transition-all duration-200"
        style="margin: 0 !important;">
        <div
            class="flex flex-col items-center gap-3 p-6 bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200/80 dark:border-slate-800 max-w-xs text-center mx-4">
            <div
                class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Memuat Data Analisa</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Memperbarui capaian target & setoran
                    jukir...</p>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Analisa Jukir per Korlap
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Monitoring capaian target setoran jukir binaan koordinator lapangan (Korlap) setiap bulan.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" wire:click="exportAnalisaKorlap"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-xl shadow-xs shadow-emerald-500/20 transition-all cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Export Data Excel</span>
            </button>
        </div>
    </div>

    <!-- Metric Status Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Hijau (Tercapai / Surplus) -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Target Tercapai (Hijau)</span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono-num text-emerald-600 dark:text-emerald-400">
                    {{ $this->hijau }} <span class="text-xs font-normal text-slate-400">Jukir</span>
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">
                    {{ $this->ach_hijau }}% dari total jukir
                </p>
            </div>
        </div>

        <!-- Kuning (Kurang Setor Ringan) -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Kurang Setor (Kuning)</span>
                <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono-num text-amber-600 dark:text-amber-400">
                    {{ $this->kuning }} <span class="text-xs font-normal text-slate-400">Jukir</span>
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">
                    {{ $this->ach_kuning }}% dari total jukir
                </p>
            </div>
        </div>

        <!-- Merah (Nol / Belum Setor) -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-rose-500"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Belum Setor (Merah)</span>
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono-num text-rose-600 dark:text-rose-400">
                    {{ $this->merah }} <span class="text-xs font-normal text-slate-400">Jukir</span>
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">
                    {{ $this->ach_merah }}% dari total jukir
                </p>
            </div>
        </div>

        <!-- Total Jukir -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Jukir Binaan</span>
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-bold font-mono-num text-slate-900 dark:text-white">
                    {{ $this->total }} <span class="text-xs font-normal text-slate-400">Jukir</span>
                </div>
                <p class="text-[11px] text-blue-600 dark:text-blue-400 font-medium mt-0.5">
                    Korlap: {{ $this->namaKorlap }}
                </p>
            </div>
        </div>
    </div>

    <!-- Filter Bar Modern -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-center">
            <!-- Search -->
            <div class="lg:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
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
            class="flex items-center justify-between mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-[11px] text-slate-500 dark:text-slate-400">
            <div>
                Wilayah Korlap: <span
                    class="font-bold text-slate-800 dark:text-slate-200">{{ $this->namaKorlap }}</span> &bull;
                Periode: <span
                    class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">{{ date('F Y', strtotime($bulan)) }}</span>
            </div>
            <div>
                Menampilkan <span class="font-bold text-slate-800 dark:text-slate-200">{{ $jukirs->count() }}</span>
                data jukir
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th wire:click="sortBy('nama_jukir')" class="py-3 px-4 cursor-pointer select-none hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            <div class="inline-flex items-center gap-1">
                                <span>Jukir</span>
                                @if ($sortField === 'nama_jukir')
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th wire:click="sortBy('lokasi_parkir')" class="py-3 px-4 cursor-pointer select-none hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            <div class="inline-flex items-center gap-1">
                                <span>Titik & Lokasi Parkir</span>
                                @if ($sortField === 'lokasi_parkir' || $sortField === 'titik_parkir')
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4 text-right">Potensi Harian</th>
                        <th class="py-3 px-4 text-right">Target Bulan</th>
                        <th wire:click="sortBy('Total')" class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            <div class="inline-flex items-center justify-end gap-1 w-full">
                                <span>Setoran Real</span>
                                @if ($sortField === 'Total')
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4 text-right">Kompensasi</th>
                        <th class="py-3 px-4 text-right">Kurang Setor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @forelse ($jukirs as $jukir)
                        <tr wire:key="jukir-{{ $jukir->id }}"
                            class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4">
                                <a href="{{ url('admin/jukir/' . $jukir->id) }}"
                                    class="font-semibold text-blue-600 dark:text-blue-400 hover:underline block">
                                    {{ $jukir->nama_jukir }}
                                </a>
                                <span class="text-[11px] font-mono-num text-slate-400">
                                    @if ($jukir->status == 'Non-Tunai')
                                        {{ $jukir->merchant_name }}
                                    @else
                                        {{ $jukir->kode_jukir }}
                                    @endif
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-800 dark:text-slate-200">
                                    {{ Str::limit($jukir->titik_parkir, 28) }}</div>
                                <div class="text-[11px] text-slate-400">{{ Str::limit($jukir->lokasi_parkir, 30) }}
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
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400">
                                        {{ $jukir->jenis_lokasi ?? '-' }}
                                    </span>
                                @endif
                            </td>
                            <td
                                class="py-3 px-4 text-right font-mono-num text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                Rp {{ number_format($jukir->PotensiHarian) }}
                            </td>
                            <td
                                class="py-3 px-4 text-right font-mono-num font-semibold text-slate-900 dark:text-white whitespace-nowrap">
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
                            <td class="py-3 px-4 text-right font-mono-num text-slate-500 whitespace-nowrap">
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
                                <td colspan="8" class="py-10 text-center text-slate-400">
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
                            class="border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 text-xs font-bold text-slate-800 dark:text-slate-200">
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
        </div>
    </div>
</div>
