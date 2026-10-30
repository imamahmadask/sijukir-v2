<div class="space-y-6">
    <!-- Header Page & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Akumulasi Total &amp; Kepatuhan Jukir</span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Data rekapitulasi kumulatif potensi, setoran non-tunai, kompensasi, selisih kurang setor, dan tingkat kepatuhan badge jukir aktif.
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
        <x-card class="p-4">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Jukir</span>
            <div class="mt-1 text-xl font-bold font-mono-num text-slate-900 dark:text-white">
                {{ number_format($summary->grand_total_jukir ?? 0) }}
            </div>
            <p class="text-[11px] text-blue-600 dark:text-blue-400 mt-0.5">Jukir Aktif</p>
        </x-card>

        <!-- 2. Total Potensi -->
        <x-card class="p-4">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Potensi</span>
            <div class="mt-1 text-base sm:text-lg font-bold font-mono-num text-slate-900 dark:text-white truncate">
                Rp {{ number_format($summary->grand_potensi ?? 0, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-400 mt-0.5">Kewajiban Setor</p>
        </x-card>

        <!-- 3. Total Non-Tunai -->
        <x-card class="p-4">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Realisasi Setor</span>
            <div
                class="mt-1 text-base sm:text-lg font-bold font-mono-num text-emerald-600 dark:text-emerald-400 truncate">
                Rp {{ number_format($summary->grand_non_tunai ?? 0, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-emerald-600/80 dark:text-emerald-400/80 mt-0.5">QRIS & Non-Tunai</p>
        </x-card>

        <!-- 4. Total Kompensasi -->
        <x-card class="p-4">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Kompensasi</span>
            <div class="mt-1 text-base sm:text-lg font-bold font-mono-num text-amber-600 dark:text-amber-400 truncate">
                Rp {{ number_format($summary->grand_kompensasi ?? 0, 0, ',', '.') }}
            </div>
            <p class="text-[11px] text-slate-400 mt-0.5">Dispensasi</p>
        </x-card>

        <!-- 5. Kurang Setor -->
        <x-card class="p-4 col-span-2 sm:col-span-1">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selisih Setor</span>
            @php $selisih = $summary->grand_kurang_setor ?? 0; @endphp
            <div
                class="mt-1 text-base sm:text-lg font-bold font-mono-num {{ $selisih >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} truncate">
                Rp {{ number_format($selisih, 0, ',', '.') }}
            </div>
            <p class="text-[11px] {{ $selisih >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-0.5">
                {{ $selisih >= 0 ? 'Surplus / Klop' : 'Defisit Setoran' }}
            </p>
        </x-card>
    </div>

    <!-- Filter Bar Card -->
    <x-card class="p-4 space-y-3">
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

        <!-- Badge Tier Quick Filters (Hanya Icon & Jumlah) -->
        <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center gap-1.5">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mr-1">Filter Badge:</span>
            
            <button type="button" wire:click="setBadgeFilter('')"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold transition-all cursor-pointer {{ $badgeFilter === '' ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900 shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-300' }}">
                <span>Semua</span>
                <span class="text-[10px] opacity-75">({{ number_format($summary->grand_total_jukir ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('platinum')" title="Platinum (&ge;100%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'platinum' ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs' : 'bg-indigo-50 text-indigo-700 border-indigo-200/60 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800/60 hover:bg-indigo-100' }}">
                <span class="text-sm leading-none">💎</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_platinum ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('gold')" title="Gold (80-99%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'gold' ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-800/60 hover:bg-emerald-100' }}">
                <span class="text-sm leading-none">🥇</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_gold ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('silver')" title="Silver (60-79%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'silver' ? 'bg-sky-600 text-white border-sky-600 shadow-xs' : 'bg-sky-50 text-sky-700 border-sky-200/60 dark:bg-sky-950/60 dark:text-sky-300 dark:border-sky-800/60 hover:bg-sky-100' }}">
                <span class="text-sm leading-none">🥈</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_silver ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('bronze')" title="Bronze (40-59%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'bronze' ? 'bg-amber-600 text-white border-amber-600 shadow-xs' : 'bg-amber-50 text-amber-700 border-amber-200/60 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800/60 hover:bg-amber-100' }}">
                <span class="text-sm leading-none">🥉</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_bronze ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('pembinaan')" title="Perlu Pembinaan (&lt;40%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'pembinaan' ? 'bg-rose-600 text-white border-rose-600 shadow-xs' : 'bg-rose-50 text-rose-700 border-rose-200/60 dark:bg-rose-950/60 dark:text-rose-300 dark:border-rose-800/60 hover:bg-rose-100' }}">
                <span class="text-sm leading-none">⚠️</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_pembinaan ?? 0) }})</span>
            </button>
        </div>
    </x-card>

    <!-- Main Table Card -->
    <x-card class="overflow-hidden">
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
                        <th wire:click="sortBy('total_potensi')"
                            class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 transition-colors">
                            <div class="inline-flex items-center justify-end gap-1 w-full">
                                <span>Total Potensi</span>
                                @if ($sortField === 'total_potensi')
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-slate-300">↕</span>
                                @endif
                            </div>
                        </th>
                        <th wire:click="sortBy('total_non_tunai')"
                            class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 transition-colors">
                            <div class="inline-flex items-center justify-end gap-1 w-full">
                                <span>Realisasi Setor</span>
                                @if ($sortField === 'total_non_tunai')
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-slate-300">↕</span>
                                @endif
                            </div>
                        </th>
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
                        <!-- Kepatuhan & Badge Tier (Hanya Icon) -->
                        <th wire:click="sortBy('score')"
                            class="py-3 px-4 text-center cursor-pointer select-none hover:text-blue-600 transition-colors whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-1 w-full">
                                <span>Kepatuhan</span>
                                @if ($sortField === 'score')
                                    <span class="text-blue-600 dark:text-blue-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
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
                            <!-- Kolom Kepatuhan: Text Tier Cukup Gunakan Icon Saja -->
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @php
                                    $badge = \App\Support\ComplianceBadge::fromScore((float) $jukir->score);
                                @endphp
                                <div class="inline-flex items-center justify-center gap-1.5"
                                    title="{{ $badge->label() }} ({{ $jukir->score }}%)">
                                    <!-- Badge Icon Only (Tanpa Teks Tier) -->
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-xs border {{ $badge->badgeClass() }} shadow-2xs">
                                        {{ $badge->icon() }}
                                    </span>
                                    <span class="font-bold font-mono-num text-xs {{ $jukir->score >= 100 ? 'text-indigo-600 dark:text-indigo-400' : ($jukir->score >= 80 ? 'text-emerald-600 dark:text-emerald-400' : ($jukir->score >= 60 ? 'text-sky-600 dark:text-sky-400' : ($jukir->score >= 40 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400'))) }}">
                                        {{ $jukir->score }}%
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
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
    </x-card>
</div>
