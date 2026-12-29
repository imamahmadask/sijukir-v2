<div class="space-y-6">
    <!-- Header Page -->
    <x-page-header eyebrow="Analisa Data Retribusi" title="Rekap Korlap Bulanan & Ranking Kinerja"
        description="Evaluasi dan pemeringkatan kinerja koordinator lapangan berdasarkan Skor Mutu (90%) dan Skor Beban Kerja (10%).">
            @if ($is_locked)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200/80 dark:border-rose-900/50">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    <span>TERKUNCI (V{{ $version }})</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-900/50">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>OPEN DRAFT (V{{ $version }})</span>
                </span>
            @endif
    </x-page-header>

    <!-- Alert Notifikasi -->
    @if (session()->has('success'))
        <div class="flex items-center gap-3 p-3.5 rounded-lg text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-950/60 dark:border-emerald-800 dark:text-emerald-300">
            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="flex items-center gap-3 p-3.5 rounded-lg text-xs font-medium bg-rose-50 border border-rose-200 text-rose-800 dark:bg-rose-950/60 dark:border-rose-800 dark:text-rose-300">
            <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Lock / Revision Management Bar (Khusus Admin) -->
    @if(Auth::check() && Auth::user()->role == 'admin')
        <x-card class="p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h4 class="text-xs font-bold text-gray-800 dark:text-white flex items-center gap-1.5">
                    <span>Manajemen Kunci Laporan Bulanan</span>
                </h4>
                <p class="text-[11px] text-gray-400">
                    Mengunci laporan akan membekukan perhitungan rekapitulasi agar tidak berubah ketika ada transaksi susulan.
                </p>
                @if($revision_reason)
                    <div class="text-[11px] text-amber-600 dark:text-amber-400 mt-1 font-medium">
                        Catatan Versi Ini: "{{ $revision_reason }}"
                    </div>
                @endif
            </div>

            <div>
                @if(!$is_locked && count($data) > 0)
                    <button wire:click="lockBulan" onclick="confirm('Yakin ingin mengunci laporan bulan ini? Data tidak akan terupdate otomatis lagi.') || event.stopImmediatePropagation()"
                        class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-lg shadow-xs shadow-rose-500/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <span>Kunci Laporan Bulan Ini</span>
                    </button>
                @elseif($is_locked)
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <input type="text" wire:model="input_revision_reason" placeholder="Alasan revisi..."
                            class="form-input text-xs w-full sm:w-64" />
                        <button wire:click="buatRevisi"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 active:bg-amber-800 rounded-lg shadow-xs shadow-amber-500/20 transition-all cursor-pointer whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                            </svg>
                            <span>Buat Revisi (V{{ $version + 1 }})</span>
                        </button>
                    </div>
                    @error('input_revision_reason')
                        <span class="text-[10px] text-rose-500 block mt-1">{{ $message }}</span>
                    @enderror
                @endif
            </div>
        </x-card>
    @endif

    <!-- Filter Bar Modern -->
    <x-card class="p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Bulan -->
            <div>
                <input wire:model.live="bulan" type="month" class="form-input text-xs" title="Bulan Rekap" />
                @error('bulan')
                    <span class="text-[10px] text-rose-500 block mt-0.5">{{ $message }}</span>
                @enderror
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

            <!-- Filter Status Kepegawaian -->
            <div>
                <select wire:model.live="filterStatus" class="form-select text-xs">
                    <option value="">Semua Status (ASN / Non-ASN)</option>
                    <option value="ASN">ASN</option>
                    <option value="Non-ASN">Non-ASN</option>
                </select>
            </div>

            <!-- Search -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama korlap / wilayah..."
                    class="form-input pl-9 text-xs" />
            </div>
        </div>

        <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-gray-500 dark:text-gray-400">
            <div>
                <span class="italic">
                    NOTE : Ranking berdasarkan Skor Akhir (Maksimal 9) = 90% Skor Mutu (Hijau = 9, Kuning = 3, Merah = 0) + 10% Skor Beban Kerja (acuan jukir terbanyak bulan ini: {{ $maxJukir }} Jukir).
                </span>
            </div>
            <div class="font-medium text-blue-600 dark:text-blue-400 shrink-0">
                Total Korlap: {{ count($data) }}
            </div>
        </div>
    </x-card>

    <!-- Data Table Card -->
    <x-card class="overflow-hidden" x-data="{ mobileView: 'accordion' }">
        {{-- Card Header: Rekap Bulan & Status Versi --}}
        <div class="flex items-center justify-between gap-2 px-3 py-2.5 sm:px-4 sm:py-3 bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="min-w-0">
                <span class="block text-[11px] font-medium text-gray-500 dark:text-gray-400">
                    Rekap Bulan
                </span>
                <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                    <span class="inline-block px-2.5 py-0.5 text-xs sm:text-sm font-semibold italic leading-tight text-rose-600 bg-rose-50 rounded-full dark:bg-gray-700 dark:text-amber-400 whitespace-nowrap">
                        {{ date('M-Y', strtotime($bulan)) }}
                    </span>
                    @if ($is_locked)
                        <span class="inline-block px-2 py-0.5 text-[11px] font-bold leading-tight text-white bg-rose-500 rounded-full whitespace-nowrap">
                            LOCKED (V{{ $version }})
                        </span>
                    @else
                        <span class="inline-block px-2 py-0.5 text-[11px] font-bold leading-tight text-white bg-emerald-500 rounded-full whitespace-nowrap">
                            OPEN (V{{ $version }})
                        </span>
                    @endif
                </div>
            </div>
            <div class="text-xs font-semibold text-blue-600 dark:text-blue-400 shrink-0">
                {{ count($data) }} Korlap
            </div>
        </div>

        {{-- Toolbar: Title + Mobile View Controls --}}
        <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 sm:px-4 sm:py-2.5 bg-white dark:bg-gray-800">
            <h3 class="text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-200 whitespace-nowrap">
                List Data Korlap
            </h3>
            <div class="flex items-center gap-1.5 md:hidden">
                @if (count($data) > 0)
                    <button type="button"
                        wire:key="toggle-all-rekap-bulan-{{ md5($bulan . $filterKecamatan . $filterStatus . $search) }}"
                        x-data="{ allExpanded: false }"
                        x-show="mobileView === 'accordion'"
                        @click="allExpanded = !allExpanded; $dispatch(allExpanded ? 'rekap-bulan-expand-all' : 'rekap-bulan-collapse-all')"
                        class="h-8 px-2.5 inline-flex items-center text-xs font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 whitespace-nowrap cursor-pointer">
                        <span x-text="allExpanded ? 'Tutup Semua' : 'Buka Semua'">Buka Semua</span>
                    </button>
                @endif
                <div class="inline-flex h-8 rounded-md border border-gray-300 dark:border-gray-600 overflow-hidden">
                    <button type="button" @click="mobileView = 'accordion'"
                        :class="mobileView === 'accordion' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200'"
                        class="h-full px-2.5 inline-flex items-center text-xs font-medium cursor-pointer">
                        List
                    </button>
                    <button type="button" @click="mobileView = 'table'"
                        :class="mobileView === 'table' ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200'"
                        class="h-full px-2.5 inline-flex items-center text-xs font-medium border-l border-gray-300 dark:border-gray-600 cursor-pointer">
                        Tabel
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Compact Accordion List -->
        <div class="md:hidden" x-show="mobileView === 'accordion'">
            <div class="max-h-[60vh] overflow-y-auto bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700 border-t border-b border-gray-200 dark:border-gray-700">
                @forelse ($data as $index => $row)
                    @php
                        $rowKey = ($row->korlap_id ?? $row->id ?? $index) . '-' . md5((string) $row->wilayah);
                        $skorAkhirVal = (float) $row->skor_akhir;
                        if ($skorAkhirVal >= 7.0) {
                            $tierBorder = 'border-l-[3px] border-l-emerald-600';
                            $tierText = 'text-emerald-700 dark:text-emerald-400';
                        } elseif ($skorAkhirVal >= 4.0) {
                            $tierBorder = 'border-l-[3px] border-l-amber-500';
                            $tierText = 'text-amber-700 dark:text-amber-400';
                        } else {
                            $tierBorder = 'border-l-[3px] border-l-rose-600';
                            $tierText = 'text-rose-700 dark:text-rose-400';
                        }

                        if ($row->jml_jukir > 0) {
                            $wH = min(100, max(0, round((float) $row->ach_hijau, 2)));
                            $wK = min(100, max(0, round((float) $row->ach_kuning, 2)));
                            $wM = min(100, max(0, round((float) $row->ach_merah, 2)));
                        } else {
                            $wH = 0;
                            $wK = 0;
                            $wM = 0;
                        }
                    @endphp
                    <div wire:key="korlap-bulan-acc-{{ $rowKey }}"
                        x-data="{ open: false }"
                        @rekap-bulan-expand-all.window="open = true"
                        @rekap-bulan-collapse-all.window="open = false"
                        class="{{ $tierBorder }}">
                        <div role="button" tabindex="0"
                            @click="open = !open"
                            @keydown.enter.self="open = !open"
                            @keydown.space.prevent.self="open = !open"
                            :aria-expanded="open.toString()"
                            class="px-3 py-2.5 cursor-pointer select-none hover:bg-gray-50 dark:hover:bg-gray-700/30">
                            <div class="flex items-center justify-between gap-2 min-w-0">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span class="text-xs font-bold tabular-nums font-mono-num text-gray-500 dark:text-gray-400 shrink-0">#{{ $index + 1 }}</span>
                                    <span class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $row->korlap }}</span>
                                    <span class="text-xs italic text-gray-500 dark:text-gray-400 shrink-0">({{ $row->status }})</span>
                                </div>
                                <span class="px-2 py-0.5 text-xs font-bold tabular-nums font-mono-num leading-tight text-purple-700 bg-purple-100 rounded-full dark:bg-purple-800 dark:text-purple-100 shrink-0">
                                    {{ number_format($row->skor_akhir, 2) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-2 mt-1 min-w-0">
                                <span class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                    {{ $row->wilayah }} · {{ $row->jml_jukir }} Jukir
                                </span>
                                <span class="inline-flex items-center gap-1 shrink-0 text-xs tabular-nums font-mono-num">
                                    <span class="px-1.5 py-0.5 font-semibold leading-tight text-emerald-700 bg-emerald-100 rounded-full dark:bg-emerald-800 dark:text-emerald-100">{{ $row->hijau }}</span>
                                    <span class="px-1.5 py-0.5 font-semibold leading-tight text-amber-700 bg-amber-100 rounded-full dark:bg-amber-700 dark:text-amber-100">{{ $row->kuning }}</span>
                                    <span class="px-1.5 py-0.5 font-semibold leading-tight text-rose-700 bg-rose-100 rounded-full dark:bg-rose-800 dark:text-rose-100">{{ $row->merah }}</span>
                                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400 transition-transform duration-150"
                                        :class="open ? 'rotate-180' : ''"
                                        viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div x-show="open" x-cloak class="px-3 pb-3 pt-2 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 space-y-2">
                            <div class="w-full h-[6px] rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden flex">
                                <div class="h-full bg-emerald-600" style="width: {{ $wH }}%;"></div>
                                <div class="h-full bg-amber-500" style="width: {{ $wK }}%;"></div>
                                <div class="h-full bg-rose-600" style="width: {{ $wM }}%;"></div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Hijau</div>
                                    <span class="inline-block mt-0.5 px-1.5 py-0.5 font-semibold tabular-nums font-mono-num leading-tight text-emerald-700 bg-emerald-100 rounded-full dark:bg-emerald-800 dark:text-emerald-100">
                                        {{ $row->hijau }}
                                        <span class="italic font-normal">({{ $row->jml_jukir > 0 ? number_format($row->ach_hijau, 2) . '%' : '0 %' }})</span>
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Kuning</div>
                                    <span class="inline-block mt-0.5 px-1.5 py-0.5 font-semibold tabular-nums font-mono-num leading-tight text-amber-700 bg-amber-100 rounded-full dark:bg-amber-700 dark:text-amber-100">
                                        {{ $row->kuning }}
                                        <span class="italic font-normal">({{ $row->jml_jukir > 0 ? number_format($row->ach_kuning, 2) . '%' : '0 %' }})</span>
                                    </span>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Merah</div>
                                    <span class="inline-block mt-0.5 px-1.5 py-0.5 font-semibold tabular-nums font-mono-num leading-tight text-rose-700 bg-rose-100 rounded-full dark:bg-rose-800 dark:text-rose-100">
                                        {{ $row->merah }}
                                        <span class="italic font-normal">({{ $row->jml_jukir > 0 ? number_format($row->ach_merah, 2) . '%' : '0 %' }})</span>
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-2 pt-1.5 border-t border-gray-200 dark:border-gray-700 text-xs">
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Skor Mutu</div>
                                    <div class="font-semibold tabular-nums font-mono-num text-blue-700 dark:text-blue-400">{{ number_format($row->skor_mutu, 2) }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Skor Beban</div>
                                    <div class="font-semibold tabular-nums font-mono-num text-indigo-700 dark:text-indigo-400">{{ number_format($row->skor_beban, 2) }}</div>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-gray-500 dark:text-gray-400">Skor Akhir</div>
                                    <div class="font-bold tabular-nums font-mono-num {{ $tierText }}">{{ number_format($row->skor_akhir, 2) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-8 text-center text-xs italic text-gray-500 dark:text-gray-400">
                        Tidak ada data rekap untuk bulan ini.
                    </div>
                @endforelse
            </div>
            <div class="flex items-center justify-between px-3 py-2 text-xs bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300">
                <span class="italic font-bold">#Total : {{ count($data) }} Korlap</span>
                <span class="text-gray-500 dark:text-gray-400">Ketuk baris untuk detail</span>
            </div>
        </div>

        <div class="relative z-0 isolate overflow-auto max-h-[68vh] min-h-[280px]" :class="mobileView === 'accordion' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse">
                <thead class="sticky top-0 z-20 bg-gray-50 dark:bg-gray-800">
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th class="sticky left-0 z-30 bg-gray-50 dark:bg-gray-800 py-3 px-3 w-12 text-center border-r border-gray-200 dark:border-gray-700">Rank</th>
                        <th class="sticky left-12 z-30 bg-gray-50 dark:bg-gray-800 py-3 px-4 min-w-[160px] border-r border-gray-200 dark:border-gray-700">Nama Korlap &amp; Status</th>
                        <th class="py-3 px-4 whitespace-nowrap">Wilayah Tugas</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Total Jukir</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Jukir Hijau</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Jukir Kuning</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Jukir Merah</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Skor Mutu</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Skor Beban</th>
                        <th class="py-3 px-4 text-center whitespace-nowrap">Skor Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                    @forelse ($data as $index => $row)
                        <tr wire:key="korlap-bulan-{{ $row->korlap_id ?? $row->id ?? $index }}" class="group hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="sticky left-0 z-10 bg-white dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-700 border-r border-gray-200 dark:border-gray-700 py-3.5 px-3 w-12 text-center font-mono-num font-bold {{ $index < 3 ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400' }}">
                                {{ $index + 1 }}
                            </td>
                            <td class="sticky left-12 z-10 bg-white dark:bg-gray-800 group-hover:bg-gray-50 dark:group-hover:bg-gray-700 border-r border-gray-200 dark:border-gray-700 py-3.5 px-4 min-w-[160px]">
                                <div class="font-semibold text-gray-800 dark:text-white">{{ $row->korlap }}</div>
                                <span class="text-[10px] px-1.5 py-0.5 mt-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 font-medium">
                                    {{ $row->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-gray-600 dark:text-gray-300">
                                {{ $row->wilayah }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono-num font-semibold text-gray-800 dark:text-white">
                                {{ $row->jml_jukir }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold font-mono-num bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    {{ $row->hijau }}
                                    <span class="font-normal opacity-80">({{ $row->jml_jukir > 0 ? number_format($row->ach_hijau, 2) : '0' }}%)</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold font-mono-num bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                    {{ $row->kuning }}
                                    <span class="font-normal opacity-80">({{ $row->jml_jukir > 0 ? number_format($row->ach_kuning, 2) : '0' }}%)</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold font-mono-num bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                    {{ $row->merah }}
                                    <span class="font-normal opacity-80">({{ $row->jml_jukir > 0 ? number_format($row->ach_merah, 2) : '0' }}%)</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold font-mono-num bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200/60 dark:border-blue-900/40">
                                    {{ number_format($row->skor_mutu, 2) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold font-mono-num bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300 border border-indigo-200/60 dark:border-indigo-900/40">
                                    {{ number_format($row->skor_beban, 2) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold font-mono-num bg-purple-100 text-purple-800 dark:bg-purple-950/60 dark:text-purple-300 border border-purple-200/60 dark:border-purple-900/40">
                                    {{ number_format($row->skor_akhir, 2) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-10 text-center text-gray-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />
                                </svg>
                                Tidak ada data analisa rekap korlap untuk periode ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
