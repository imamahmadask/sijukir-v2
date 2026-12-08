<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-purple-600 dark:hover:text-purple-400">Dashboard</a>
                <span>/</span>
                <span>Laporan &amp; Analisa</span>
                <span>/</span>
                <span class="text-gray-700 dark:text-gray-200 font-semibold">Deteksi Anomali</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white flex items-center gap-2">
                <span>Deteksi Anomali &amp; Risiko Setoran</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/60">
                    Live Warning
                </span>
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Monitoring otomatis jukir non-tunai yang berhenti setor, anomali kronis, atau mengalami penurunan setoran drastis &ge; 50%.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button" wire:click="refreshData" wire:loading.attr="disabled"
                class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xs transition-all cursor-pointer">
                <svg wire:loading.remove wire:target="refreshData" class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <svg wire:loading wire:target="refreshData" class="w-4 h-4 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Refresh Data</span>
            </button>

            <button type="button" wire:click="exportExcel"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-emerald-700 dark:text-emerald-300 bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/60 dark:hover:bg-emerald-900/60 border border-emerald-200/70 dark:border-emerald-800/70 rounded-lg shadow-xs transition-all cursor-pointer">
                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>Export Excel</span>
            </button>
        </div>
    </div>

    <!-- Observation Window Info Banner -->
    @if ($window)
        <div class="p-3.5 rounded-lg bg-blue-50/70 dark:bg-blue-950/40 border border-blue-200/60 dark:border-blue-900/60 flex flex-col sm:flex-row sm:items-center justify-between text-xs gap-2">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
                <div class="text-gray-700 dark:text-gray-300">
                    <span class="font-bold text-gray-800 dark:text-white">Periode Observasi:</span>
                    <span>Window 7 Hari ({{ $window['window_start'] }} s/d {{ $window['window_end'] }}) dibandingkan Baseline 4 Minggu ({{ $window['baseline_start'] }} s/d {{ $window['baseline_end'] }}).</span>
                    <span class="text-gray-500 dark:text-gray-400 text-[11px] block sm:inline mt-0.5 sm:mt-0 sm:ml-2">
                        *Menyesuaikan batas transaksi per {{ $window['ref_date'] }} (mengabaikan jukir libur &amp; QR baru).
                    </span>
                </div>
            </div>
            <span class="font-mono text-[11px] text-gray-500 dark:text-gray-400 shrink-0">Auto-calculated</span>
        </div>
    @endif

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Card 1: Total Anomali -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden flex flex-col justify-between">
            <div class="absolute top-0 left-0 right-0 h-1 bg-gray-600"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Total Anomali</span>
                <span class="p-1.5 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl sm:text-2xl font-extrabold text-gray-800 dark:text-white font-mono-num">
                    {{ number_format($summary['total'] ?? 0) }}
                </div>
                <div class="text-[11px] sm:text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Jukir memerlukan tindak lanjut
                </div>
            </div>
        </x-card>

        <!-- Card 2: Berhenti Setor 7 Hari (Critical) -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden flex flex-col justify-between border-rose-200/60 dark:border-rose-900/60">
            <div class="absolute top-0 left-0 right-0 h-1 bg-rose-500"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400 leading-tight">Berhenti Setor 7 Hari</span>
                <span class="p-1.5 rounded-lg bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl sm:text-2xl font-extrabold text-rose-600 dark:text-rose-400 font-mono-num">
                    {{ number_format($summary['stop_paying'] ?? 0) }}
                </div>
                <div class="text-[11px] sm:text-xs text-rose-700/80 dark:text-rose-400/80 mt-1">
                    Sebelumnya aktif &ge; 1 trx
                </div>
            </div>
        </x-card>

        <!-- Card 3: Anomali Kronis >35 Hari -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden flex flex-col justify-between border-red-200/60 dark:border-red-900/60">
            <div class="absolute top-0 left-0 right-0 h-1 bg-red-600"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-red-600 dark:text-red-400 leading-tight">Anomali Kronis</span>
                <span class="p-1.5 rounded-lg bg-red-50 dark:bg-red-950/60 text-red-600 dark:text-red-400 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl sm:text-2xl font-extrabold text-red-700 dark:text-red-400 font-mono-num">
                    {{ number_format($summary['chronic'] ?? 0) }}
                </div>
                <div class="text-[11px] sm:text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Nihil transaksi &gt; 35 hari
                </div>
            </div>
        </x-card>

        <!-- Card 4: Drop 50% & Estimasi Risiko -->
        <x-card class="p-3 sm:p-4 relative overflow-hidden flex flex-col justify-between border-amber-200/60 dark:border-amber-900/60">
            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400 leading-tight">Drop Setoran &ge; 50%</span>
                <span class="p-1.5 rounded-lg bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" />
                    </svg>
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl sm:text-2xl font-extrabold text-amber-600 dark:text-amber-400 font-mono-num">
                    {{ number_format($summary['drop_50'] ?? 0) }}
                </div>
                <div class="text-[11px] sm:text-xs text-gray-500 dark:text-gray-400 mt-1 break-words">
                    Est. risiko: <span class="font-bold text-gray-700 dark:text-gray-200 font-mono-num">Rp {{ number_format($summary['total_weekly_risk'] ?? 0) }}/minggu</span>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Filters & Search Toolbar -->
    <x-card class="p-3 sm:p-4">
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-2.5 sm:gap-3">
            <!-- Search -->
            <div class="col-span-2 lg:col-span-2 relative">
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari jukir, titik, merchant, atau korlap..."
                    class="w-full pl-9 pr-4 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <!-- Rule Filter -->
            <div class="col-span-2 sm:col-span-1">
                <select wire:model.live="filterRule"
                    class="w-full py-2 px-3 text-xs rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <option value="">Semua Kategori Anomali</option>
                    <option value="stop_paying">Berhenti Setor 7 Hari</option>
                    <option value="chronic">Anomali Kronis (&gt;35 Hari)</option>
                    <option value="drop_50">Penurunan Setoran &ge; 50%</option>
                </select>
            </div>

            <!-- Korlap Filter -->
            <div>
                <select wire:model.live="filterKorlap"
                    class="w-full py-2 px-3 text-xs rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <option value="">Semua Korlap</option>
                    @foreach ($korlaps as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Area Filter -->
            <div>
                <select wire:model.live="filterArea"
                    class="w-full py-2 px-3 text-xs rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($areas as $a)
                        <option value="{{ $a->id }}">{{ $a->Kecamatan }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </x-card>

    <!-- Data Table -->
    <x-card class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 font-semibold uppercase tracking-wider bg-gray-50 dark:bg-gray-700">
                        <th class="py-3 px-4 text-center w-28">Status</th>
                        <th class="py-3 px-4 cursor-pointer hover:text-purple-600" wire:click="sortBy('nama_jukir')">
                            <div class="flex items-center gap-1">
                                <span>Juru Parkir</span>
                                @if ($sortField === 'nama_jukir')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4">Titik &amp; Lokasi</th>
                        <th class="py-3 px-4">Korlap &amp; Area</th>
                        <th class="py-3 px-4 text-right cursor-pointer hover:text-purple-600" wire:click="sortBy('w_total')">
                            <div class="flex items-center justify-end gap-1">
                                <span>Setoran 7 Hari</span>
                                @if ($sortField === 'w_total')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4 text-right cursor-pointer hover:text-purple-600" wire:click="sortBy('b_weekly_avg')">
                            <div class="flex items-center justify-end gap-1">
                                <span>Rata2 4 Minggu</span>
                                @if ($sortField === 'b_weekly_avg')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4 text-center cursor-pointer hover:text-purple-600" wire:click="sortBy('pct_change')">
                            <div class="flex items-center justify-center gap-1">
                                <span>Perubahan</span>
                                @if ($sortField === 'pct_change')
                                    <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                                @endif
                            </div>
                        </th>
                        <th class="py-3 px-4 text-center">Trx Terakhir</th>
                        <th class="py-3 px-4 text-center w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($anomalies as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-4 py-3 text-center">
                                @if ($item['rule'] === 'stop_paying')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/80 dark:text-rose-300 border border-rose-200/60 dark:border-rose-800/60">
                                        Stop Setor
                                    </span>
                                @elseif ($item['rule'] === 'chronic')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-red-50 text-red-700 dark:bg-red-950/80 dark:text-red-300 border border-red-200/60 dark:border-red-800/60">
                                        Kronis
                                    </span>
                                @elseif ($item['rule'] === 'drop_50')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/80 dark:text-amber-300 border border-amber-200/60 dark:border-amber-800/60">
                                        Drop &ge; 50%
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ url('admin/jukir/' . $item['jukir_id']) }}" target="_blank"
                                    class="font-bold text-gray-800 dark:text-white hover:text-purple-600 dark:hover:text-purple-400">
                                    {{ $item['nama_jukir'] }}
                                </a>
                                <div class="text-[10px] text-gray-500 dark:text-gray-400 font-mono-num mt-0.5">
                                    {{ $item['kode_jukir'] }} &bull; {{ $item['merchant_name'] }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-700 dark:text-gray-200 line-clamp-1">{{ $item['titik_parkir'] }}</div>
                                <div class="text-[10px] text-gray-500 dark:text-gray-400 line-clamp-1 mt-0.5">{{ $item['lokasi_parkir'] }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-700 dark:text-gray-200">{{ $item['korlap_nama'] }}</div>
                                <div class="text-[10px] text-gray-500 dark:text-gray-400 mt-0.5">{{ $item['kecamatan'] }}</div>
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num font-bold {{ $item['w_total'] == 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-800 dark:text-white' }}">
                                Rp {{ number_format($item['w_total']) }}
                                <div class="text-[10px] text-gray-500 dark:text-gray-400 font-normal">
                                    {{ $item['w_count'] }} trx
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num text-gray-700 dark:text-gray-300">
                                Rp {{ number_format($item['b_weekly_avg']) }}
                                <div class="text-[10px] text-gray-500 dark:text-gray-400 font-normal">/minggu</div>
                            </td>
                            <td class="px-4 py-3 text-center font-mono-num">
                                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded text-[11px] font-bold {{ $item['pct_change'] <= -50 ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/70 dark:text-amber-300' }}">
                                    {{ $item['pct_change'] }}%
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600 dark:text-gray-400 font-mono-num text-[11px]">
                                {{ $item['last_trx'] ? date('d M Y', strtotime($item['last_trx'])) : 'Belum Ada' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ url('admin/jukir/' . $item['jukir_id']) }}" target="_blank"
                                    class="inline-flex items-center justify-center p-1.5 text-blue-600 hover:text-blue-700 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-gray-700 rounded-lg transition-colors"
                                    title="Lihat Detail Jukir">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <h5 class="text-sm font-bold text-gray-800 dark:text-white">Tidak Ada Anomali Ditemukan</h5>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 max-w-sm">
                                        Semua juru parkir pada kriteria filter ini terdeteksi aktif menyetor dan berada dalam batas wajar.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($anomalies->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
                {{ $anomalies->links() }}
            </div>
        @endif
    </x-card>
</div>
