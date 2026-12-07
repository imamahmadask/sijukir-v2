<div class="container grid mx-auto">
    <!-- Header Page -->
    <div class="my-4">
        <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-200">
            Akumulasi Total &amp; Kepatuhan Jukir
        </h2>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
            Data rekapitulasi kumulatif potensi, setoran non-tunai, kompensasi, selisih kurang setor, dan tingkat kepatuhan badge jukir aktif.
        </p>
    </div>

    <!-- Filter Bar Windmill -->
    <div class="p-2 mb-3 rounded-lg shadow-md flex-nowrap bg-white dark:bg-gray-800">
        <div class="grid grid-cols-1 gap-2 lg:grid-cols-4 lg:gap-4 lg:mx-4">
            {{-- Search --}}
            <div class="flex items-center justify-end w-full p-1 rounded-md bg-cyan-400 lg:col-span-2">
                <div class="relative w-full text-gray-500 focus-within:text-purple-600">
                    <div class="absolute inset-y-0 flex items-center pl-2 pointer-events-none">
                        <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <input type="text" name="search" wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama jukir, kode, titik, lokasi, merchant, korlap..."
                        class="block w-full pl-8 pr-2 text-sm text-black dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray form-input" />
                </div>
            </div>

            {{-- Per Page --}}
            <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400">
                <select wire:model.live="perPage" name="perPage"
                    class="block w-full text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                    <option value="25">25 per halaman</option>
                    <option value="50">50 per halaman</option>
                    <option value="100">100 per halaman</option>
                </select>
            </div>

            {{-- Export Button --}}
            <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400">
                <button wire:click="exportExcel" wire:loading.attr="disabled"
                    class="flex items-center justify-center w-full px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-lg active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green cursor-pointer disabled:opacity-50">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span wire:loading.remove wire:target="exportExcel">Export Excel</span>
                    <span wire:loading wire:target="exportExcel">Mengunduh...</span>
                </button>
            </div>
        </div>

        <!-- Badge Tier Quick Filters -->
        <div class="pt-2.5 mt-2.5 mx-2 lg:mx-4 border-t border-gray-200 dark:border-gray-700 flex flex-wrap items-center gap-1.5">
            <span class="text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mr-1">Filter Badge:</span>

            <button type="button" wire:click="setBadgeFilter('')"
                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold transition-all cursor-pointer {{ $badgeFilter === '' ? 'bg-purple-600 text-white shadow-xs' : 'bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-300' }}">
                <span>Semua</span>
                <span class="text-[10px] opacity-75">({{ number_format($summary->grand_total_jukir ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('platinum')" title="Platinum (&ge;100%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'platinum' ? 'bg-indigo-600 text-white border-indigo-600 shadow-xs' : 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800 hover:bg-indigo-100' }}">
                <span class="text-sm leading-none">💎</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_platinum ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('gold')" title="Gold (80-99%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'gold' ? 'bg-green-600 text-white border-green-600 shadow-xs' : 'bg-green-50 text-green-700 border-green-200 dark:bg-green-950/60 dark:text-green-300 dark:border-green-800 hover:bg-green-100' }}">
                <span class="text-sm leading-none">🥇</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_gold ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('silver')" title="Silver (60-79%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'silver' ? 'bg-blue-600 text-white border-blue-600 shadow-xs' : 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800 hover:bg-blue-100' }}">
                <span class="text-sm leading-none">🥈</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_silver ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('bronze')" title="Bronze (40-59%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'bronze' ? 'bg-orange-600 text-white border-orange-600 shadow-xs' : 'bg-orange-50 text-orange-700 border-orange-200 dark:bg-orange-950/60 dark:text-orange-300 dark:border-orange-800 hover:bg-orange-100' }}">
                <span class="text-sm leading-none">🥉</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_bronze ?? 0) }})</span>
            </button>

            <button type="button" wire:click="setBadgeFilter('pembinaan')" title="Perlu Pembinaan (&lt;40%)"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $badgeFilter === 'pembinaan' ? 'bg-red-600 text-white border-red-600 shadow-xs' : 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/60 dark:text-red-300 dark:border-red-800 hover:bg-red-100' }}">
                <span class="text-sm leading-none">⚠️</span>
                <span class="text-[10px] font-mono-num font-bold">({{ number_format($summary->count_pembinaan ?? 0) }})</span>
            </button>
        </div>
    </div>

    <!-- Summary Cards Windmill -->
    <div class="grid gap-3 mb-4 md:grid-cols-5">
        <!-- 1. Total Jukir -->
        <div class="flex items-center p-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-2.5 mr-3 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                    </path>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Jukir</p>
                <p class="text-md font-semibold text-gray-700 dark:text-gray-200">
                    {{ number_format($summary->grand_total_jukir ?? 0) }}
                </p>
            </div>
        </div>

        <!-- 2. Total Potensi -->
        <div class="flex items-center p-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-2.5 mr-3 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500 shrink-0">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Potensi</p>
                <p class="text-sm font-semibold text-gray-700 dark:text-gray-200 truncate">
                    Rp {{ number_format($summary->grand_potensi ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- 3. Realisasi Setor -->
        <div class="flex items-center p-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-2.5 mr-3 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Realisasi Setor</p>
                <p class="text-sm font-semibold text-green-600 dark:text-green-400 truncate">
                    Rp {{ number_format($summary->grand_non_tunai ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- 4. Total Kompensasi -->
        <div class="flex items-center p-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-2.5 mr-3 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500 shrink-0">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Kompensasi</p>
                <p class="text-sm font-semibold text-gray-700 dark:text-gray-200 truncate">
                    Rp {{ number_format($summary->grand_kompensasi ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <!-- 5. Selisih Setor -->
        @php $selisih = $summary->grand_kurang_setor ?? 0; @endphp
        <div class="flex items-center p-3 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-2.5 mr-3 {{ $selisih >= 0 ? 'text-teal-500 bg-teal-100 dark:text-teal-100 dark:bg-teal-500' : 'text-red-500 bg-red-100 dark:text-red-100 dark:bg-red-500' }} rounded-full shrink-0">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Selisih Setor</p>
                <p class="text-sm font-semibold {{ $selisih >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }} truncate">
                    Rp {{ number_format($selisih, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="w-full mb-8 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="py-3 px-4 w-12 text-center">No</th>
                        <th wire:click="sortBy('nama_jukir')"
                            class="py-3 px-4 cursor-pointer select-none hover:text-purple-600 transition-colors">
                            <div class="inline-flex items-center gap-1">
                                <span>Identitas Jukir</span>
                                @if ($sortField === 'nama_jukir')
                                    <span class="text-purple-600 dark:text-purple-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-gray-400">↕</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4">Titik Parkir</th>
                        <th class="py-3 px-4">Korlap</th>
                        <th wire:click="sortBy('total_potensi')"
                            class="py-3 px-4 text-right cursor-pointer select-none hover:text-purple-600 transition-colors">
                            <div class="inline-flex items-center justify-end gap-1 w-full">
                                <span>Total Potensi</span>
                                @if ($sortField === 'total_potensi')
                                    <span class="text-purple-600 dark:text-purple-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-gray-400">↕</span>
                                @endif
                            </div>
                        </th>
                        <th wire:click="sortBy('total_non_tunai')"
                            class="py-3 px-4 text-right cursor-pointer select-none hover:text-purple-600 transition-colors">
                            <div class="inline-flex items-center justify-end gap-1 w-full">
                                <span>Realisasi Setor</span>
                                @if ($sortField === 'total_non_tunai')
                                    <span class="text-purple-600 dark:text-purple-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-gray-400">↕</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4 text-right">Kompensasi</th>
                        <th wire:click="sortBy('kurang_setor_all')"
                            class="py-3 px-4 text-right cursor-pointer select-none hover:text-purple-600 transition-colors">
                            <div class="inline-flex items-center justify-end gap-1 w-full">
                                <span>Selisih Setor</span>
                                @if ($sortField === 'kurang_setor_all')
                                    <span class="text-purple-600 dark:text-purple-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-gray-400">↕</span>
                                @endif
                            </div>
                        </th>
                        <th wire:click="sortBy('score')"
                            class="py-3 px-4 text-center cursor-pointer select-none hover:text-purple-600 transition-colors">
                            <div class="inline-flex items-center justify-center gap-1 w-full">
                                <span>Kepatuhan</span>
                                @if ($sortField === 'score')
                                    <span class="text-purple-600 dark:text-purple-400 font-bold">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @else
                                    <span class="text-gray-400">↕</span>
                                @endif
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                    @forelse ($jukirs as $index => $jukir)
                        <tr wire:key="total-jukir-{{ $jukir->id }}"
                            class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="py-3 px-4 text-center font-mono-num text-gray-500">
                                {{ $jukirs->firstItem() + $index }}
                            </td>
                            <td class="py-3 px-4">
                                <a href="{{ route('jukir.detail', $jukir->id) }}" target="_blank"
                                    class="font-semibold text-gray-800 dark:text-gray-200 hover:text-purple-600 dark:hover:text-purple-400 transition-colors">
                                    {{ $jukir->nama_jukir }}
                                </a>
                                <div class="flex items-center gap-1.5 text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                    <span>{{ $jukir->merchant_name ?? $jukir->kode_jukir }}</span>
                                    <span>&bull;</span>
                                    <span
                                        class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-semibold uppercase {{ $jukir->ket_jukir == 'Active' ? 'bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100' : 'bg-orange-100 text-orange-700 dark:bg-orange-700 dark:text-orange-100' }}">
                                        {{ $jukir->ket_jukir }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-gray-700 dark:text-gray-200">
                                    {{ $jukir->titik_parkir }}</div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400">{{ $jukir->lokasi_parkir }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="text-[11px] text-purple-600 dark:text-purple-400 font-medium">
                                    {{ $jukir->korlap }}
                                </div>
                                <div class="text-[11px] text-gray-500 dark:text-gray-400">
                                    {{ $jukir->kecamatan }}
                                </div>
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-gray-700 dark:text-gray-300">
                                Rp {{ number_format($jukir->total_potensi, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num font-bold text-green-600 dark:text-green-400">
                                Rp {{ number_format($jukir->total_non_tunai, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-blue-600 dark:text-blue-400">
                                Rp {{ number_format($jukir->kompensasi_all, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold font-mono-num {{ $jukir->kurang_setor_all >= 0 ? 'bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100' : 'bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100' }}">
                                    Rp {{ number_format($jukir->kurang_setor_all, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @php
                                    $badge = \App\Support\ComplianceBadge::fromScore((float) $jukir->score);
                                @endphp
                                <div class="inline-flex items-center justify-center gap-1.5"
                                    title="{{ $badge->label() }} ({{ $jukir->score }}%)">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-md text-xs border {{ $badge->badgeClass() }} shadow-2xs">
                                        {{ $badge->icon() }}
                                    </span>
                                    <span class="font-bold font-mono-num text-xs {{ $jukir->score >= 100 ? 'text-indigo-600 dark:text-indigo-400' : ($jukir->score >= 80 ? 'text-green-600 dark:text-green-400' : ($jukir->score >= 60 ? 'text-blue-600 dark:text-blue-400' : ($jukir->score >= 40 ? 'text-orange-600 dark:text-orange-400' : 'text-red-600 dark:text-red-400'))) }}">
                                        {{ $jukir->score }}%
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada data jukir aktif ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
            {{ $jukirs->links() }}
        </div>
    </div>
</div>
