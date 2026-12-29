<div class="space-y-5 min-w-0" x-data="{ mobileView: 'accordion' }">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                Analisa Korlap &amp; Potensi Pendapatan
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Periode aktif: <span class="font-semibold text-blue-600 dark:text-blue-400">{{ $period['label'] }}</span>
                @if ($lastUpdated)
                    &bull; <span class="text-gray-400">Update: {{ \Carbon\Carbon::parse($lastUpdated)->translatedFormat('d M Y, H:i') }}</span>
                @endif
            </p>
        </div>

        @if ($hasCustomState)
            <button type="button" wire:click="resetFilters"
                class="inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-300 dark:hover:bg-rose-950/30 rounded-lg transition-all cursor-pointer self-start sm:self-auto">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                </svg>
                <span>Reset Filter ({{ $activeFilterCount + ($search !== '' ? 1 : 0) }})</span>
            </button>
        @endif
    </div>

    <!-- KPI Ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <x-card class="p-3.5 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
            <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 block">Total Potensi</span>
            <div class="text-base sm:text-xl font-extrabold font-mono-num text-gray-800 dark:text-white mt-1.5 break-words">
                Rp {{ number_format($summary['potensi_bulanan']) }}
            </div>
            <p class="text-[10px] sm:text-[11px] text-gray-400 mt-1">
                {{ number_format($summary['total_jukir'], $isMultiMonth ? 1 : 0) }} {{ $isMultiMonth ? 'rata² jukir' : 'jukir' }} &bull; {{ $summary['count_korlap'] }} korlap
            </p>
        </x-card>

        <x-card class="p-3.5 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
            <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 block">Total Realisasi</span>
            <div class="text-base sm:text-xl font-extrabold font-mono-num text-emerald-600 dark:text-emerald-400 mt-1.5 break-words">
                Rp {{ number_format($summary['total_realisasi']) }}
            </div>
            <p class="text-[10px] sm:text-[11px] text-gray-400 mt-1 truncate">
                QRIS Rp {{ number_format($summary['pencapaian']) }} + Komp. Rp {{ number_format($summary['kompensasi']) }}
            </p>
        </x-card>

        <x-card class="p-3.5 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 {{ $summary['selisih'] >= 0 ? 'bg-teal-500' : 'bg-rose-500' }}"></div>
            <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 block">Selisih Target</span>
            <div class="text-base sm:text-xl font-extrabold font-mono-num mt-1.5 break-words {{ $summary['selisih'] >= 0 ? 'text-teal-600 dark:text-teal-400' : 'text-rose-600 dark:text-rose-400' }}">
                {{ $summary['selisih'] >= 0 ? '+' : '-' }}Rp {{ number_format(abs($summary['selisih'])) }}
            </div>
            <p class="text-[10px] sm:text-[11px] text-gray-400 mt-1">
                {{ $summary['selisih'] >= 0 ? 'Surplus dari potensi' : 'Defisit terhadap potensi' }}
            </p>
        </x-card>

        <x-card class="p-3.5 sm:p-4 relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 {{ $summary['weighted_ach'] >= 100 ? 'bg-emerald-500' : ($summary['weighted_ach'] >= 80 ? 'bg-blue-500' : ($summary['weighted_ach'] >= 50 ? 'bg-amber-500' : 'bg-rose-500')) }}"></div>
            <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 block">Capaian Tertimbang</span>
            <div class="text-base sm:text-xl font-extrabold font-mono-num text-gray-800 dark:text-white mt-1.5">
                {{ number_format($summary['weighted_ach'], 1) }}%
            </div>
            <p class="text-[10px] sm:text-[11px] text-gray-400 mt-1">
                Rata² korlap: {{ number_format($summary['avg_ach'], 1) }}%
            </p>
        </x-card>
    </div>

    <!-- Tier Capaian Pills (Clickable Filter) -->
    <div class="flex flex-wrap items-center gap-2">
        <button type="button" wire:click="setCapaianFilter('')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $filterCapaian === '' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border-gray-200 dark:border-gray-700 hover:border-blue-400' }}">
            <span>Semua</span>
            <span class="font-mono-num opacity-80">({{ $capaianCounts['all'] }})</span>
        </button>
        <button type="button" wire:click="setCapaianFilter('tercapai')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $filterCapaian === 'tercapai' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800 hover:bg-emerald-100' }}">
            <span class="w-2 h-2 rounded-full {{ $filterCapaian === 'tercapai' ? 'bg-white' : 'bg-emerald-500' }}"></span>
            <span>Tercapai (&ge;100%)</span>
            <span class="font-mono-num">({{ $capaianCounts['tercapai'] }})</span>
        </button>
        <button type="button" wire:click="setCapaianFilter('baik')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $filterCapaian === 'baik' ? 'bg-blue-600 text-white border-blue-600' : 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/40 dark:text-blue-300 dark:border-blue-800 hover:bg-blue-100' }}">
            <span class="w-2 h-2 rounded-full {{ $filterCapaian === 'baik' ? 'bg-white' : 'bg-blue-500' }}"></span>
            <span>Baik (80–99%)</span>
            <span class="font-mono-num">({{ $capaianCounts['baik'] }})</span>
        </button>
        <button type="button" wire:click="setCapaianFilter('sedang')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $filterCapaian === 'sedang' ? 'bg-amber-600 text-white border-amber-600' : 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800 hover:bg-amber-100' }}">
            <span class="w-2 h-2 rounded-full {{ $filterCapaian === 'sedang' ? 'bg-white' : 'bg-amber-500' }}"></span>
            <span>Sedang (50–79%)</span>
            <span class="font-mono-num">({{ $capaianCounts['sedang'] }})</span>
        </button>
        <button type="button" wire:click="setCapaianFilter('rendah')"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border transition-all cursor-pointer {{ $filterCapaian === 'rendah' ? 'bg-rose-600 text-white border-rose-600' : 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-800 hover:bg-rose-100' }}">
            <span class="w-2 h-2 rounded-full {{ $filterCapaian === 'rendah' ? 'bg-white' : 'bg-rose-500' }}"></span>
            <span>Rendah (&lt;50%)</span>
            <span class="font-mono-num">({{ $capaianCounts['rendah'] }})</span>
        </button>
    </div>

    <!-- Filter Bar Card -->
    <x-card class="p-3.5 sm:p-4 space-y-3" x-data="{ mobileFiltersOpen: false }">
        <!-- Primary Controls: Tahun, Bulan, Pencarian -->
        <div class="grid grid-cols-2 md:grid-cols-12 gap-2.5">
            <!-- Tahun -->
            <div class="md:col-span-2">
                <label class="block mb-1 text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tahun</label>
                <select wire:model.live="tahun" class="form-select text-xs w-full">
                    @foreach ($years as $y)
                        <option value="{{ $y }}">Tahun {{ $y }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Mode Bulan -->
            <div class="md:col-span-3">
                <label class="block mb-1 text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Bulan</label>
                <select wire:model.live="bulan" class="form-select text-xs w-full">
                    <option value="all">Semua Bulan</option>
                    <option value="range">Rentang Bulan</option>
                    @foreach ($monthOptions as $num => $label)
                        <option value="{{ $num }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Pencarian -->
            <div class="col-span-2 md:col-span-7">
                <label class="block mb-1 text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pencarian</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama korlap..."
                        class="form-input !pl-9 pr-8 text-xs w-full" />
                    @if ($search !== '')
                        <button type="button" wire:click="clearSearch" aria-label="Hapus pencarian"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        @if ($bulan === 'range')
            <div class="grid grid-cols-2 sm:flex sm:items-center gap-2.5 pt-2.5 border-t border-gray-100 dark:border-gray-700/60">
                <div class="sm:w-44">
                    <label class="block mb-1 text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Dari Bulan</label>
                    <select wire:model.live="bulanMulai" class="form-select text-xs w-full">
                        @foreach ($monthOptions as $num => $label)
                            <option value="{{ $num }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:w-44">
                    <label class="block mb-1 text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sampai Bulan</label>
                    <select wire:model.live="bulanAkhir" class="form-select text-xs w-full">
                        @foreach ($monthOptions as $num => $label)
                            <option value="{{ $num }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endif

        <!-- Mobile Toggle Row for Secondary Filters & Sort -->
        <div class="flex items-center justify-between gap-2 md:hidden">
            <button type="button" @click="mobileFiltersOpen = !mobileFiltersOpen" :aria-expanded="mobileFiltersOpen.toString()"
                class="inline-flex items-center justify-center flex-1 h-9 px-3 text-xs font-semibold text-gray-700 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 cursor-pointer">
                <svg class="w-4 h-4 mr-1.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                <span x-text="mobileFiltersOpen ? 'Sembunyikan Filter' : 'Filter & Urutkan'">Filter &amp; Urutkan</span>
                @if ($activeFilterCount > 0)
                    <span class="ml-1.5 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-blue-600 rounded-full">
                        {{ $activeFilterCount }}
                    </span>
                @endif
            </button>

            <button type="button" wire:click="toggleSortDir"
                title="Balik arah urutan ({{ $sortDir === 'asc' ? 'Naik' : 'Turun' }})"
                class="inline-flex items-center justify-center h-9 px-2.5 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg dark:bg-gray-700 dark:text-blue-200 dark:border-gray-600 shrink-0 cursor-pointer">
                <span>{{ $sortDir === 'asc' ? '↑ Asc' : '↓ Desc' }}</span>
            </button>
        </div>

        <!-- Secondary Filters & Sort (collapsible on mobile, always visible on desktop) -->
        <div class="grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 pt-2.5 border-t border-gray-100 dark:border-gray-700/60"
            :class="mobileFiltersOpen ? 'grid' : 'hidden md:grid'">
            <!-- Kecamatan -->
            <div>
                <label class="block mb-1 text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kecamatan</label>
                <select wire:model.live="filterKecamatan" class="form-select text-xs w-full">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($kecamatans as $kecamatan)
                        <option value="{{ $kecamatan->kode }}">{{ $kecamatan->Kecamatan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Kepegawaian -->
            <div>
                <label class="block mb-1 text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status Korlap</label>
                <select wire:model.live="filterStatus" class="form-select text-xs w-full">
                    <option value="">Semua Status</option>
                    <option value="ASN">ASN</option>
                    <option value="Non-ASN">Non-ASN</option>
                </select>
            </div>

            <!-- Kategori Capaian -->
            <div>
                <label class="block mb-1 text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kategori Capaian</label>
                <select wire:model.live="filterCapaian" class="form-select text-xs w-full">
                    <option value="">Semua Capaian</option>
                    <option value="tercapai">Tercapai (&ge; 100%)</option>
                    <option value="baik">Baik (80% – 99,99%)</option>
                    <option value="sedang">Sedang (50% – 79,99%)</option>
                    <option value="rendah">Rendah (&lt; 50%)</option>
                </select>
            </div>

            <!-- Urutkan Berdasarkan -->
            <div>
                <label class="block mb-1 text-[10px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Urutkan</label>
                <div class="flex items-center gap-1.5">
                    <select wire:model.live="sortBy" class="form-select text-xs flex-1 min-w-0">
                        @foreach ($sortOptions as $colKey => $colLabel)
                            <option value="{{ $colKey }}">{{ $colLabel }}</option>
                        @endforeach
                    </select>
                    <button type="button" wire:click="toggleSortDir"
                        class="inline-flex items-center justify-center h-[38px] px-2.5 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded-lg cursor-pointer shrink-0"
                        title="Balik arah pengurutan">
                        <span>{{ $sortDir === 'asc' ? '↑' : '↓' }}</span>
                    </button>
                </div>
            </div>
        </div>
    </x-card>

    <!-- Data Table Card -->
    @php
        $potHarianLabel = $isMultiMonth ? 'Rata² Pot. Harian' : 'Potensi Harian';
        $potBulananLabel = $isMultiMonth ? 'Total Potensi' : 'Potensi Bulanan';
        $jukirLabel = $isMultiMonth ? 'Rata² Jukir' : 'Jumlah Jukir';
        $overallTier = $summary['overall_tier'] ?? 'rendah';
        $overallBadgeClasses = match ($overallTier) {
            'tercapai' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
            'baik' => 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300',
            'sedang' => 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
            default => 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300',
        };
    @endphp
    <x-card class="overflow-hidden">
        {{-- Card Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 px-3 py-2.5 sm:px-4 sm:py-3 bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-sm font-bold text-gray-800 dark:text-gray-100">
                        {{ $period['label'] }}
                    </span>
                    <span class="px-2 py-0.5 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full dark:bg-blue-900 dark:text-blue-100 tabular-nums font-mono-num">
                        {{ $summary['count_korlap'] }} Korlap
                    </span>
                </div>
                <div class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400">
                    % Ach = ((Pendapatan + Kompensasi) &divide; {{ $potBulananLabel }}) &times; 100%
                    @if ($isMultiMonth)
                        · Nilai jukir &amp; pot. harian merupakan rata-rata per bulan
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-between gap-2 md:hidden pt-1.5 border-t border-gray-200 dark:border-gray-700">
                <span class="text-xs text-gray-500 dark:text-gray-400 truncate min-w-0">
                    Urut: <strong class="text-gray-700 dark:text-gray-200">{{ $activeSortLabel }}</strong>
                    ({{ $sortDir === 'asc' ? '↑' : '↓' }})
                </span>
                <div class="flex items-center gap-1.5 shrink-0">
                    @if ($korlaps->isNotEmpty())
                        <button type="button"
                            wire:key="toggle-all-rp-{{ md5($tahun . $bulan . $bulanMulai . $bulanAkhir . $filterKecamatan . $filterStatus . $filterCapaian . $sortBy . $sortDir . $search) }}"
                            x-data="{ allExpanded: false }"
                            x-show="mobileView === 'accordion'"
                            @click="allExpanded = !allExpanded; $dispatch(allExpanded ? 'rp-expand-all' : 'rp-collapse-all')"
                            class="h-8 px-2.5 inline-flex items-center text-xs font-semibold text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 cursor-pointer whitespace-nowrap">
                            <span x-text="allExpanded ? 'Tutup Semua' : 'Buka Semua'">Buka Semua</span>
                        </button>
                    @endif
                    <div class="inline-flex h-8 rounded-md border border-gray-300 dark:border-gray-600 overflow-hidden text-xs">
                        <button type="button" @click="mobileView = 'accordion'"
                            :class="mobileView === 'accordion' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200'"
                            class="h-full px-2.5 font-medium cursor-pointer">
                            List
                        </button>
                        <button type="button" @click="mobileView = 'table'"
                            :class="mobileView === 'table' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200'"
                            class="h-full px-2.5 font-medium border-l border-gray-300 dark:border-gray-600 cursor-pointer">
                            Tabel
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Compact Accordion -->
        <div class="md:hidden" x-show="mobileView === 'accordion'">
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($korlaps as $index => $korlap)
                    @php
                        $barWidth = min(100, max(0, round($korlap->ach, 2)));
                        $tierBorder = match ($korlap->tier) {
                            'tercapai' => 'border-l-4 border-l-emerald-600',
                            'baik' => 'border-l-4 border-l-blue-600',
                            'sedang' => 'border-l-4 border-l-amber-500',
                            default => 'border-l-4 border-l-rose-600',
                        };
                        $tierBar = match ($korlap->tier) {
                            'tercapai' => 'bg-emerald-600',
                            'baik' => 'bg-blue-600',
                            'sedang' => 'bg-amber-500',
                            default => 'bg-rose-600',
                        };
                        $badgeClasses = match ($korlap->tier) {
                            'tercapai' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
                            'baik' => 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300',
                            'sedang' => 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
                            default => 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300',
                        };
                    @endphp
                    <div wire:key="potensi-acc-{{ $korlap->korlap_id }}"
                        x-data="{ open: false }"
                        @rp-expand-all.window="open = true"
                        @rp-collapse-all.window="open = false"
                        class="{{ $tierBorder }} bg-white dark:bg-gray-800">
                        <div role="button" tabindex="0"
                            @click="open = !open"
                            @keydown.enter.self="open = !open"
                            @keydown.space.prevent.self="open = !open"
                            :aria-expanded="open.toString()"
                            class="px-3 py-3 cursor-pointer select-none hover:bg-gray-50 dark:hover:bg-gray-700/30">
                            <div class="flex items-center justify-between gap-2 min-w-0">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span class="text-xs font-bold tabular-nums font-mono-num text-gray-500 dark:text-gray-400 shrink-0">#{{ $index + 1 }}</span>
                                    <span class="text-sm font-bold text-gray-800 dark:text-gray-100 truncate">{{ $korlap->korlap_nama }}</span>
                                </div>
                                <span class="px-2 py-0.5 text-xs font-bold tabular-nums font-mono-num rounded-full shrink-0 {{ $badgeClasses }}">
                                    {{ number_format($korlap->ach, 2, ',', '.') }}%
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-2 mt-1 min-w-0">
                                <span class="text-xs text-gray-500 dark:text-gray-400 truncate min-w-0">
                                    {{ $korlap->kecamatan_label }} · {{ $korlap->korlap_status }} · {{ number_format($korlap->jml_jukir, $isMultiMonth ? 1 : 0, ',', '.') }} Jukir
                                </span>
                                <svg class="w-4 h-4 text-gray-400 shrink-0 transition-transform duration-150"
                                    :class="open ? 'rotate-180' : ''"
                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mt-2 text-xs">
                                <div class="min-w-0">
                                    <span class="block text-gray-500 dark:text-gray-400">Realisasi</span>
                                    <span class="font-semibold text-gray-800 dark:text-gray-100 tabular-nums font-mono-num break-words">
                                        Rp {{ number_format($korlap->total_realisasi, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="min-w-0 text-right">
                                    <span class="block text-gray-500 dark:text-gray-400">{{ $potBulananLabel }}</span>
                                    <span class="font-semibold text-gray-800 dark:text-gray-100 tabular-nums font-mono-num break-words">
                                        Rp {{ number_format($korlap->potensi_bulanan, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-2 w-full h-[5px] rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                <div class="h-full {{ $tierBar }}" style="width: {{ $barWidth }}%;"></div>
                            </div>
                        </div>

                        <div x-show="open" x-cloak class="px-3 pb-3 pt-2.5 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 space-y-2.5">
                            <div class="grid grid-cols-2 gap-x-3 gap-y-2 text-xs">
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">{{ $potHarianLabel }}</div>
                                    <div class="mt-0.5 font-semibold text-gray-800 dark:text-gray-100 tabular-nums font-mono-num break-words">
                                        Rp {{ number_format(round($korlap->potensi_harian), 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">{{ $potBulananLabel }}</div>
                                    <div class="mt-0.5 font-semibold text-gray-800 dark:text-gray-100 tabular-nums font-mono-num break-words">
                                        Rp {{ number_format($korlap->potensi_bulanan, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Pendapatan Non-Tunai</div>
                                    <div class="mt-0.5 font-semibold text-blue-700 dark:text-blue-400 tabular-nums font-mono-num break-words">
                                        Rp {{ number_format($korlap->pencapaian, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Kompensasi</div>
                                    <div class="mt-0.5 font-semibold text-indigo-700 dark:text-indigo-400 tabular-nums font-mono-num break-words">
                                        Rp {{ number_format($korlap->kompensasi, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Total Realisasi</div>
                                    <div class="mt-0.5 font-bold text-gray-800 dark:text-gray-100 tabular-nums font-mono-num break-words">
                                        Rp {{ number_format($korlap->total_realisasi, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Selisih Target</div>
                                    <div class="mt-0.5 font-bold tabular-nums font-mono-num break-words {{ $korlap->selisih >= 0 ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-700 dark:text-rose-400' }}">
                                        @if ($korlap->selisih > 0)
                                            +Rp {{ number_format($korlap->selisih, 0, ',', '.') }}
                                        @elseif ($korlap->selisih < 0)
                                            -Rp {{ number_format(abs($korlap->selisih), 0, ',', '.') }}
                                        @else
                                            Rp 0
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-gray-200 dark:border-gray-700">
                                <div class="text-xs text-gray-500 dark:text-gray-400 min-w-0 truncate">
                                    {{ $jukirLabel }}: <strong class="text-gray-700 dark:text-gray-200 tabular-nums font-mono-num">{{ number_format($korlap->jml_jukir, $isMultiMonth ? 1 : 0, ',', '.') }}</strong>
                                    @if ($isMultiMonth)
                                        · {{ $korlap->bulan_count }} bln
                                    @endif
                                </div>
                                <a href="{{ route('korlap.detail', $korlap->korlap_id) }}"
                                    class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-md hover:bg-blue-200 dark:bg-blue-900 dark:text-blue-100 shrink-0">
                                    <span>Detail Korlap</span>
                                    <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-10 text-center space-y-2">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-300">
                            Tidak ada data yang sesuai filter.
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Coba ubah periode, kata kunci pencarian, atau reset filter aktif.
                        </p>
                        @if ($hasCustomState)
                            <button type="button" wire:click="resetFilters"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-white bg-blue-600 rounded-md hover:bg-blue-700 cursor-pointer">
                                Reset Filter
                            </button>
                        @endif
                    </div>
                @endforelse
            </div>

            @if ($korlaps->isNotEmpty())
                <div class="p-3 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-gray-700 dark:text-gray-200">
                            Total ({{ $summary['count_korlap'] }} Korlap)
                        </span>
                        <span class="px-2 py-0.5 font-bold tabular-nums font-mono-num rounded-full {{ $overallBadgeClasses }}">
                            {{ number_format($summary['weighted_ach'], 2, ',', '.') }}%
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-gray-600 dark:text-gray-300">
                        <div class="min-w-0">
                            <span class="block text-gray-500 dark:text-gray-400">{{ $potBulananLabel }}</span>
                            <span class="font-semibold tabular-nums font-mono-num break-words">Rp {{ number_format($summary['potensi_bulanan'], 0, ',', '.') }}</span>
                        </div>
                        <div class="min-w-0 text-right">
                            <span class="block text-gray-500 dark:text-gray-400">Total Realisasi</span>
                            <span class="font-semibold tabular-nums font-mono-num break-words">Rp {{ number_format($summary['total_realisasi'], 0, ',', '.') }}</span>
                        </div>
                        <div class="min-w-0">
                            <span class="block text-gray-500 dark:text-gray-400">Pendapatan</span>
                            <span class="font-semibold tabular-nums font-mono-num break-words">Rp {{ number_format($summary['pencapaian'], 0, ',', '.') }}</span>
                        </div>
                        <div class="min-w-0 text-right">
                            <span class="block text-gray-500 dark:text-gray-400">Kompensasi</span>
                            <span class="font-semibold tabular-nums font-mono-num break-words">Rp {{ number_format($summary['kompensasi'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="pt-1 text-center text-gray-500 dark:text-gray-400">
                        Ketuk kartu korlap untuk rincian lengkap
                    </div>
                </div>
            @endif
        </div>

        <!-- Desktop Scrollable Sticky Table -->
        <div class="relative z-0 isolate overflow-auto max-h-[68vh] min-h-[280px]" :class="mobileView === 'accordion' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 z-20 bg-gray-50 dark:bg-gray-800">
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th class="sticky left-0 z-30 bg-gray-50 dark:bg-gray-800 py-3 px-3 w-12 text-center border-r border-gray-200 dark:border-gray-700">No</th>
                        <th wire:click="sortByColumn('korlap')" class="sticky left-12 z-30 bg-gray-50 dark:bg-gray-800 py-3 px-4 min-w-[180px] border-r border-gray-200 dark:border-gray-700 cursor-pointer select-none hover:text-blue-600 dark:hover:text-blue-400 whitespace-nowrap">
                            Nama Korlap @if ($sortBy === 'korlap') <span class="text-blue-600">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span> @endif
                        </th>
                        <th wire:click="sortByColumn('jml_jukir')" class="py-3 px-3 text-center cursor-pointer select-none hover:text-blue-600 whitespace-nowrap">
                            {{ $isMultiMonth ? 'Rata² Jukir' : 'Jukir' }} @if ($sortBy === 'jml_jukir') <span class="text-blue-600">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span> @endif
                        </th>
                        <th wire:click="sortByColumn('potensi_harian')" class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 whitespace-nowrap">
                            {{ $isMultiMonth ? 'Rata² Harian' : 'Pot. Harian' }} @if ($sortBy === 'potensi_harian') <span class="text-blue-600">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span> @endif
                        </th>
                        <th wire:click="sortByColumn('potensi_bulanan')" class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 whitespace-nowrap">
                            {{ $isMultiMonth ? 'Total Potensi' : 'Pot. Bulanan' }} @if ($sortBy === 'potensi_bulanan') <span class="text-blue-600">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span> @endif
                        </th>
                        <th wire:click="sortByColumn('kompensasi')" class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 whitespace-nowrap">
                            Kompensasi @if ($sortBy === 'kompensasi') <span class="text-blue-600">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span> @endif
                        </th>
                        <th wire:click="sortByColumn('pencapaian')" class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 whitespace-nowrap">
                            Non-Tunai @if ($sortBy === 'pencapaian') <span class="text-blue-600">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span> @endif
                        </th>
                        <th wire:click="sortByColumn('total_realisasi')" class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 whitespace-nowrap">
                            Realisasi @if ($sortBy === 'total_realisasi') <span class="text-blue-600">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span> @endif
                        </th>
                        <th wire:click="sortByColumn('selisih')" class="py-3 px-4 text-right cursor-pointer select-none hover:text-blue-600 whitespace-nowrap">
                            Selisih @if ($sortBy === 'selisih') <span class="text-blue-600">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span> @endif
                        </th>
                        <th wire:click="sortByColumn('ach')" class="py-3 px-4 text-center cursor-pointer select-none hover:text-blue-600 whitespace-nowrap">
                            Ach (%) @if ($sortBy === 'ach') <span class="text-blue-600">{{ $sortDir === 'asc' ? '↑' : '↓' }}</span> @endif
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                    @forelse ($korlaps as $index => $korlap)
                        @php
                            $badgeClasses = match ($korlap->tier) {
                                'tercapai' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
                                'baik' => 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300',
                                'sedang' => 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
                                default => 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300',
                            };
                        @endphp
                        <tr wire:key="potensi-korlap-{{ $korlap->korlap_id }}" class="group hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="sticky left-0 z-10 bg-white dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-700 border-r border-gray-200 dark:border-gray-700 py-3 px-3 text-center font-mono-num text-gray-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="sticky left-12 z-10 bg-white dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-700 border-r border-gray-200 dark:border-gray-700 py-3 px-4 min-w-[180px]">
                                <div class="font-semibold text-gray-800 dark:text-white">{{ $korlap->korlap_nama }}</div>
                                <div class="text-[10px] text-gray-400 flex items-center gap-1.5 mt-0.5">
                                    <span class="px-1.5 py-0.2 rounded bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-300 font-medium">{{ $korlap->korlap_status }}</span>
                                    <span class="truncate max-w-[140px]" title="{{ $korlap->kecamatan_label }}">{{ $korlap->kecamatan_label }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-3 text-center font-mono-num font-semibold text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                {{ number_format($korlap->jml_jukir, $isMultiMonth ? 1 : 0) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                Rp {{ number_format($korlap->potensi_harian) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num font-semibold text-gray-800 dark:text-white whitespace-nowrap">
                                Rp {{ number_format($korlap->potensi_bulanan) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-gray-500 whitespace-nowrap">
                                Rp {{ number_format($korlap->kompensasi) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-gray-700 dark:text-gray-200 whitespace-nowrap">
                                Rp {{ number_format($korlap->pencapaian) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                                Rp {{ number_format($korlap->total_realisasi) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num font-semibold whitespace-nowrap {{ $korlap->selisih >= 0 ? 'text-teal-600 dark:text-teal-400' : 'text-rose-600 dark:text-rose-400' }}">
                                {{ $korlap->selisih >= 0 ? '+' : '-' }}Rp {{ number_format(abs($korlap->selisih)) }}
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold font-mono-num {{ $badgeClasses }}">
                                    {{ number_format($korlap->ach, 1) }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-10 text-center text-gray-400">
                                Tidak ada data potensi korlap untuk filter yang dipilih
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="sticky bottom-0 z-20 bg-gray-50 dark:bg-gray-800">
                    <tr class="border-t-2 border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-xs font-bold text-gray-800 dark:text-white">
                        <td colspan="2" class="sticky left-0 z-30 bg-gray-50 dark:bg-gray-800 py-3 px-4 border-r border-gray-200 dark:border-gray-700">
                            Total ({{ $summary['count_korlap'] }} Korlap)
                        </td>
                        <td class="py-3 px-3 text-center font-mono-num whitespace-nowrap">
                            {{ number_format($summary['total_jukir'], $isMultiMonth ? 1 : 0) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                            Rp {{ number_format($summary['potensi_harian']) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                            Rp {{ number_format($summary['potensi_bulanan']) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                            Rp {{ number_format($summary['kompensasi']) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                            Rp {{ number_format($summary['pencapaian']) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                            Rp {{ number_format($summary['total_realisasi']) }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap {{ $summary['selisih'] >= 0 ? 'text-teal-600 dark:text-teal-400' : 'text-rose-600 dark:text-rose-400' }}">
                            {{ $summary['selisih'] >= 0 ? '+' : '-' }}Rp {{ number_format(abs($summary['selisih'])) }}
                        </td>
                        <td class="py-3 px-4 text-center font-mono-num text-blue-600 dark:text-blue-400 whitespace-nowrap">
                            {{ number_format($summary['weighted_ach'], 1) }}%
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-card>
</div>
