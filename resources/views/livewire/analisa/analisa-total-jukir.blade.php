<div class="space-y-6">
    <!-- Header Page & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Akumulasi Total Realisasi Juru Parkir
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Data rekapitulasi kumulatif potensi, setoran non-tunai, kompensasi, dan selisih kurang setor seluruh
                jukir aktif.
            </p>
        </div>

        <div>
            <button wire:click="exportExcel" wire:loading.attr="disabled"
                class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-xl shadow-xs transition-all cursor-pointer disabled:opacity-50">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span wire:loading.remove wire:target="exportExcel">Export Excel</span>
                <span wire:loading wire:target="exportExcel">Mengunduh...</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        <!-- 1. Total Jukir -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Jukir</span>
            <div class="mt-1 text-xl font-bold font-mono-num text-slate-900 dark:text-white">
                {{ number_format($summary->grand_total_jukir ?? 0) }}
            </div>
            <p class="text-[11px] text-blue-600 dark:text-blue-400 mt-0.5">Jukir Aktif</p>
        </div>

        <!-- 2. Total Potensi -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Potensi</span>
            <div class="mt-1 text-base sm:text-lg font-bold font-mono-num text-slate-900 dark:text-white truncate">
                Rp {{ number_format($summary->grand_potensi ?? 0, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-400 mt-0.5">Kewajiban Setor</p>
        </div>

        <!-- 3. Total Non-Tunai -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Realisasi Setor</span>
            <div
                class="mt-1 text-base sm:text-lg font-bold font-mono-num text-emerald-600 dark:text-emerald-400 truncate">
                Rp {{ number_format($summary->grand_non_tunai ?? 0, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-emerald-600/80 dark:text-emerald-400/80 mt-0.5">QRIS & Non-Tunai</p>
        </div>

        <!-- 4. Total Kompensasi -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Kompensasi</span>
            <div class="mt-1 text-base sm:text-lg font-bold font-mono-num text-amber-600 dark:text-amber-400 truncate">
                Rp {{ number_format($summary->grand_kompensasi ?? 0, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-400 mt-0.5">Dispensasi</p>
        </div>

        <!-- 5. Kurang Setor -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs col-span-2 sm:col-span-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selisih Setor</span>
            @php $selisih = $summary->grand_kurang_setor ?? 0; @endphp
            <div
                class="mt-1 text-base sm:text-lg font-bold font-mono-num {{ $selisih >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} truncate">
                Rp {{ number_format($selisih, 0, ',', '.') }}
            </div>
            <p class="text-[11px] {{ $selisih >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-0.5">
                {{ $selisih >= 0 ? 'Surplus / Klop' : 'Defisit Setoran' }}
            </p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="relative w-full sm:max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama jukir, kode, titik, lokasi, merchant, korlap..."
                    class="form-input pl-9 text-xs" />
            </div>

            <div class="flex items-center gap-2 self-end sm:self-auto">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tampilkan:</span>
                <select wire:model.live="perPage" class="form-select text-xs py-1.5 px-3">
                    <option value="25">25 baris</option>
                    <option value="50">50 baris</option>
                    <option value="100">100 baris</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr
                        class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th wire:click="sortBy('nama_jukir')"
                            class="py-3 px-4 cursor-pointer select-none hover:text-blue-600 transition-colors">
                            <div class="inline-flex items-center gap-1">
                                <span>Identitas Jukir</span>
                                @if ($sortField === 'nama_jukir')
                                    <span
                                        class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-slate-300">↕</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4">Titik Parkir</th>
                        <th class="py-3 px-4">Korlap</th>
                        <th class="py-3 px-4 text-right">Total Potensi</th>
                        <th class="py-3 px-4 text-right">Realisasi Setor</th>
                        <th class="py-3 px-4 text-right">Kompensasi</th>
                        <th wire:click="sortBy('kurang_setor_all')"
                            class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 transition-colors">
                            <div class="inline-flex items-center justify-end gap-1 w-full">
                                <span>Selisih Setor</span>
                                @if ($sortField === 'kurang_setor_all')
                                    <span
                                        class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-slate-300">↕</span>
                                @endif
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($jukirs as $index => $jukir)
                        <tr wire:key="total-jukir-{{ $jukir->id }}"
                            class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4 text-center font-mono-num text-slate-400 whitespace-nowrap">
                                {{ $jukirs->firstItem() + $index }}
                            </td>
                            <td class="py-3 px-4">
                                <a href="{{ route('jukir.detail', $jukir->id) }}" target="_blank"
                                    class="font-semibold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                    {{ $jukir->nama_jukir }}
                                </a>
                                <div class="flex items-center gap-1.5 text-[11px] text-slate-400 mt-0.5">
                                    <span>{{ $jukir->merchant_name ?? $jukir->kode_jukir }}</span>
                                    <span>&bull;</span>
                                    <span
                                        class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-bold uppercase {{ $jukir->ket_jukir == 'Active' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' }}">
                                        {{ $jukir->ket_jukir }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $jukir->titik_parkir }}</div>
                                <div class="text-[11px] text-slate-400">{{ $jukir->lokasi_parkir }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-[11px] text-blue-600 dark:text-blue-400 font-medium">
                                    {{ $jukir->korlap }}
                                </div>
                                <div class="text-[11px] text-slate-500 dark:text-slate-400">
                                    {{ $jukir->kecamatan }}
                                </div>
                            </td>
                            <td
                                class="py-3 px-4 text-right font-mono-num text-slate-700 dark:text-slate-300 whitespace-nowrap">
                                Rp {{ number_format($jukir->total_potensi, 0, ',', '.') }}
                            </td>
                            <td
                                class="py-3 px-4 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                                Rp {{ number_format($jukir->total_non_tunai, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-blue-500 whitespace-nowrap">
                                Rp {{ number_format($jukir->kompensasi_all, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold font-mono-num {{ $jukir->kurang_setor_all >= 0 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                    Rp {{ number_format($jukir->kurang_setor_all, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                Tidak ada data jukir aktif ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $jukirs->links() }}
        </div>
    </div>
</div>
