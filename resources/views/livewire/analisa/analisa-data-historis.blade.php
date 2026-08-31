<div class="space-y-6">
    <!-- Header Page & Tombol Sync -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Analisa Data Historis & Tren Multi-Tahun
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Evaluasi pertumbuhan jukir, titik parkir, target keuangan, dan realisasi pendapatan dari tahun ke tahun.
            </p>
        </div>

        @if (auth()->check() && auth()->user()->role == 'admin')
            <div>
                <button wire:click="forceSync" wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer disabled:opacity-50">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Sinkronisasi Ulang Historis</span>
                    <span wire:loading wire:target="forceSync" class="animate-spin text-xs">&#9696;</span>
                </button>
            </div>
        @endif
    </div>

    <!-- Flash Message for Sync -->
    @if (session()->has('message'))
        <div class="flex items-center gap-2.5 p-3.5 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-950/60 dark:border-emerald-800 dark:text-emerald-300 shadow-xs">
            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- Stat Cards Summary -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Jukir Aktif -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Jukir Aktif Terkini</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
            </div>
            <div class="mt-2">
                <div class="text-2xl font-bold font-mono-num text-slate-900 dark:text-white">
                    {{ end($growthData)['jukir_aktif'] }} <span class="text-xs font-normal text-slate-400">Jukir</span>
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Tahun {{ end($growthData)['tahun'] }}</p>
            </div>
        </div>

        <!-- Card 2: Titik Aktif -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Titik Parkir Aktif</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                </div>
            </div>
            <div class="mt-2">
                <div class="text-2xl font-bold font-mono-num text-slate-900 dark:text-white">
                    {{ end($growthData)['titik_aktif'] }} <span class="text-xs font-normal text-slate-400">Titik</span>
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Tahun {{ end($growthData)['tahun'] }}</p>
            </div>
        </div>

        <!-- Card 3: Potensi Tahunan -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Potensi Tahunan</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
            </div>
            <div class="mt-2">
                <div class="text-xl font-bold font-mono-num text-slate-900 dark:text-white">
                    Rp {{ number_format(end($targetData)['potensi'] ?? 0, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-blue-600 dark:text-blue-400 font-medium mt-0.5">Tahun {{ end($targetData)['tahun'] ?? '' }}</p>
            </div>
        </div>

        <!-- Card 4: Net Growth Titik -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pertumbuhan Titik Bersih</span>
                <div class="w-8 h-8 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                    </svg>
                </div>
            </div>
            <div class="mt-2">
                @php $netGrowth = end($titikStats)['baru'] - end($titikStats)['dinonaktifkan']; @endphp
                <div class="text-2xl font-bold font-mono-num {{ $netGrowth >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                    {{ $netGrowth >= 0 ? "+$netGrowth" : $netGrowth }} <span class="text-xs font-normal text-slate-400">Titik</span>
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Tahun {{ end($titikStats)['tahun'] }}</p>
            </div>
        </div>
    </div>

    <!-- Charts and Tables Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 1. Tren Pertumbuhan Aktif (Jukir vs Titik) -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white pb-3 mb-4 border-b border-slate-100 dark:border-slate-800">
                    Tren Pertumbuhan Jukir & Titik Aktif
                </h3>
                <div class="relative h-64 mb-6" wire:ignore>
                    <canvas id="chartGrowth"></canvas>
                </div>
            </div>
            <div class="border border-slate-200/80 dark:border-slate-800 rounded-xl overflow-hidden">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 uppercase">
                            <th class="py-2.5 px-4">Tahun</th>
                            <th class="py-2.5 px-4 text-right">Jukir Aktif</th>
                            <th class="py-2.5 px-4 text-right">Titik Aktif</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach ($growthData as $row)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="py-2.5 px-4 font-mono-num font-bold text-slate-900 dark:text-white">{{ $row['tahun'] }}</td>
                                <td class="py-2.5 px-4 text-right font-mono-num">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                        {{ $row['jukir_aktif'] }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-4 text-right font-mono-num">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                        {{ $row['titik_aktif'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2. Tren Target, Pencapaian, Potensi Keuangan -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white pb-3 mb-4 border-b border-slate-100 dark:border-slate-800">
                    Perbandingan Target, Capaian & Potensi Keuangan
                </h3>
                <div class="relative h-64 mb-6" wire:ignore>
                    <canvas id="chartFinance"></canvas>
                </div>
            </div>
            <div class="border border-slate-200/80 dark:border-slate-800 rounded-xl overflow-hidden">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 uppercase">
                            <th class="py-2.5 px-4">Tahun</th>
                            <th class="py-2.5 px-4 text-right">Target</th>
                            <th class="py-2.5 px-4 text-right">Capaian</th>
                            <th class="py-2.5 px-4 text-right">Potensi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach ($targetData as $row)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 font-mono-num">
                                <td class="py-2.5 px-4 font-bold text-slate-900 dark:text-white">{{ $row['tahun'] }}</td>
                                <td class="py-2.5 px-4 text-right text-slate-500">
                                    Rp {{ number_format($row['target'], 0, ',', '.') }}
                                </td>
                                <td class="py-2.5 px-4 text-right text-emerald-600 dark:text-emerald-400 font-bold">
                                    Rp {{ number_format($row['pencapaian'], 0, ',', '.') }}
                                </td>
                                <td class="py-2.5 px-4 text-right text-blue-600 dark:text-blue-400 font-bold">
                                    Rp {{ number_format($row['potensi'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- 3. Tren Aktivitas Juru Parkir (Terdaftar vs Non-Aktif) -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white pb-3 mb-4 border-b border-slate-100 dark:border-slate-800">
                    Tren Registrasi vs Non-Aktif Juru Parkir
                </h3>
                <div class="relative h-64 mb-6" wire:ignore>
                    <canvas id="chartJukirActivity"></canvas>
                </div>
            </div>
            <div class="border border-slate-200/80 dark:border-slate-800 rounded-xl overflow-hidden">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 uppercase">
                            <th class="py-2.5 px-4">Tahun</th>
                            <th class="py-2.5 px-4 text-right">Jukir Terdaftar</th>
                            <th class="py-2.5 px-4 text-right">Jukir Non-Aktif</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono-num">
                        @foreach ($jukirStats as $row)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="py-2.5 px-4 font-bold text-slate-900 dark:text-white">{{ $row['tahun'] }}</td>
                                <td class="py-2.5 px-4 text-right text-blue-600 dark:text-blue-400 font-semibold">
                                    {{ $row['reg'] }} Jukir
                                </td>
                                <td class="py-2.5 px-4 text-right text-rose-600 dark:text-rose-400 font-semibold">
                                    {{ $row['nonactive'] }} Jukir
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 4. Tren Dinamika Titik Parkir (Titik Baru vs Dinonaktifkan) -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white pb-3 mb-4 border-b border-slate-100 dark:border-slate-800">
                    Perbandingan Titik Baru vs Titik Dinonaktifkan
                </h3>
                <div class="relative h-64 mb-6" wire:ignore>
                    <canvas id="chartTitikActivity"></canvas>
                </div>
            </div>
            <div class="border border-slate-200/80 dark:border-slate-800 rounded-xl overflow-hidden">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 uppercase">
                            <th class="py-2.5 px-4">Tahun</th>
                            <th class="py-2.5 px-4 text-right">Titik Baru</th>
                            <th class="py-2.5 px-4 text-right">Dinonaktifkan</th>
                            <th class="py-2.5 px-4 text-right">Pertumbuhan Bersih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono-num">
                        @foreach ($titikStats as $row)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <td class="py-2.5 px-4 font-bold text-slate-900 dark:text-white">{{ $row['tahun'] }}</td>
                                <td class="py-2.5 px-4 text-right text-blue-600 dark:text-blue-400 font-semibold">
                                    {{ $row['baru'] }}
                                </td>
                                <td class="py-2.5 px-4 text-right text-rose-600 dark:text-rose-400 font-semibold">
                                    {{ $row['dinonaktifkan'] }}
                                </td>
                                <td class="py-2.5 px-4 text-right">
                                    @php
                                        $net = $row['baru'] - $row['dinonaktifkan'];
                                        $badgeClass = $net >= 0
                                            ? 'text-emerald-700 bg-emerald-100 dark:bg-emerald-950/60 dark:text-emerald-300'
                                            : 'text-rose-700 bg-rose-100 dark:bg-rose-950/60 dark:text-rose-300';
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold {{ $badgeClass }}">
                                        {{ $net >= 0 ? "+$net" : $net }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 5. Tren Persentase Capaian Target (%) -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs">
        <h3 class="text-sm font-bold text-slate-900 dark:text-white pb-3 mb-4 border-b border-slate-100 dark:border-slate-800">
            Tren Persentase Realisasi Capaian Target per Tahun (%)
        </h3>
        <div class="relative h-64 mb-6" wire:ignore>
            <canvas id="chartPercentage"></canvas>
        </div>
        <div class="border border-slate-200/80 dark:border-slate-800 rounded-xl overflow-hidden">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 uppercase">
                        <th class="py-2.5 px-4">Tahun</th>
                        <th class="py-2.5 px-4 text-right">Target Anggaran</th>
                        <th class="py-2.5 px-4 text-right">Realisasi Setoran</th>
                        <th class="py-2.5 px-4 text-center">Persentase Capaian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 font-mono-num">
                    @foreach ($targetData as $row)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                            <td class="py-2.5 px-4 font-bold text-slate-900 dark:text-white">{{ $row['tahun'] }}</td>
                            <td class="py-2.5 px-4 text-right text-slate-500">
                                Rp {{ number_format($row['target'], 0, ',', '.') }}
                            </td>
                            <td class="py-2.5 px-4 text-right text-emerald-600 dark:text-emerald-400 font-bold">
                                Rp {{ number_format($row['pencapaian'], 0, ',', '.') }}
                            </td>
                            <td class="py-2.5 px-4 text-center">
                                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-xs font-bold {{ $row['persentase'] >= 100 ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : ($row['persentase'] >= 70 ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300' : 'bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300') }}">
                                    {{ number_format($row['persentase'], 2) }}%
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart.js and Custom Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <script>
        (function() {
            function bootHistorisCharts() {
                if (typeof Chart === 'undefined') {
                    setTimeout(bootHistorisCharts, 60);
                    return;
                }
                initAllHistorisCharts();
            }

            function initAllHistorisCharts() {
                const isDark = () => document.documentElement.classList.contains('dark');
                const tickColor = () => isDark() ? '#9ca3af' : '#6b7280';
                const gridColor = () => isDark() ? '#374151' : '#e5e7eb';

            function getBaseOptions(suffix = '') {
                return {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: tickColor(),
                                boxWidth: 12,
                                font: {
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        if (suffix === 'Rp') {
                                            label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context
                                                .parsed.y);
                                        } else {
                                            label += new Intl.NumberFormat('id-ID').format(context.parsed.y) +
                                                suffix;
                                        }
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            grid: {
                                color: gridColor(),
                            },
                            ticks: {
                                color: tickColor(),
                                callback: function(value) {
                                    if (suffix === 'Rp') {
                                        if (value >= 1e9) return 'Rp ' + (value / 1e9).toFixed(1) + ' M';
                                        if (value >= 1e6) return 'Rp ' + (value / 1e6).toFixed(0) + ' Jt';
                                        return 'Rp ' + value;
                                    }
                                    if (suffix === '%') {
                                        return value + '%';
                                    }
                                    return value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: tickColor()
                            }
                        }
                    }
                };
            }

            // 1. Chart Growth
            const ctxGrowth = document.getElementById('chartGrowth').getContext('2d');
            const chartGrowth = new Chart(ctxGrowth, {
                type: 'line',
                data: {
                    labels: @json(array_column($growthData, 'tahun')),
                    datasets: [{
                            label: 'Jukir Aktif',
                            data: @json(array_column($growthData, 'jukir_aktif')),
                            borderColor: '#f97316',
                            backgroundColor: '#f9731622',
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true
                        },
                        {
                            label: 'Titik Aktif',
                            data: @json(array_column($growthData, 'titik_aktif')),
                            borderColor: '#22c55e',
                            backgroundColor: '#22c55e22',
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true
                        }
                    ]
                },
                options: getBaseOptions()
            });

            // 2. Chart Finance
            const ctxFinance = document.getElementById('chartFinance').getContext('2d');
            const chartFinance = new Chart(ctxFinance, {
                type: 'line',
                data: {
                    labels: @json(array_column($targetData, 'tahun')),
                    datasets: [{
                            label: 'Target',
                            data: @json(array_column($targetData, 'target')),
                            borderColor: '#9ca3af',
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            borderDash: [5, 5],
                            tension: 0.3,
                            fill: false
                        },
                        {
                            label: 'Pencapaian',
                            data: @json(array_column($targetData, 'pencapaian')),
                            borderColor: '#22c55e',
                            backgroundColor: '#22c55e11',
                            borderWidth: 3,
                            tension: 0.3,
                            fill: false
                        },
                        {
                            label: 'Potensi',
                            data: @json(array_column($targetData, 'potensi')),
                            borderColor: '#3b82f6',
                            backgroundColor: '#3b82f611',
                            borderWidth: 3,
                            tension: 0.3,
                            fill: false
                        }
                    ]
                },
                options: getBaseOptions('Rp')
            });

            // 3. Chart Jukir Activity
            const ctxJukir = document.getElementById('chartJukirActivity').getContext('2d');
            const chartJukir = new Chart(ctxJukir, {
                type: 'line',
                data: {
                    labels: @json(array_column($jukirStats, 'tahun')),
                    datasets: [{
                            label: 'Jukir Terdaftar',
                            data: @json(array_column($jukirStats, 'reg')),
                            borderColor: '#3b82f6',
                            backgroundColor: '#3b82f622',
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true
                        },
                        {
                            label: 'Jukir Non-Aktif',
                            data: @json(array_column($jukirStats, 'nonactive')),
                            borderColor: '#ef4444',
                            backgroundColor: '#ef444422',
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true
                        }
                    ]
                },
                options: getBaseOptions()
            });

            // 4. Chart Titik Activity
            const ctxTitik = document.getElementById('chartTitikActivity').getContext('2d');
            const chartTitik = new Chart(ctxTitik, {
                type: 'line',
                data: {
                    labels: @json(array_column($titikStats, 'tahun')),
                    datasets: [{
                            label: 'Titik Baru Terdaftar',
                            data: @json(array_column($titikStats, 'baru')),
                            borderColor: '#3b82f6',
                            backgroundColor: '#3b82f622',
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true
                        },
                        {
                            label: 'Titik Parkir Dinonaktifkan',
                            data: @json(array_column($titikStats, 'dinonaktifkan')),
                            borderColor: '#ef4444',
                            backgroundColor: '#ef444422',
                            borderWidth: 3,
                            tension: 0.35,
                            fill: true
                        }
                    ]
                },
                options: getBaseOptions()
            });

            // 5. Chart Percentage
            const ctxPercentage = document.getElementById('chartPercentage').getContext('2d');
            const chartPercentage = new Chart(ctxPercentage, {
                type: 'line',
                data: {
                    labels: @json(array_column($targetData, 'tahun')),
                    datasets: [{
                        label: 'Persentase Capaian (%)',
                        data: @json(array_column($targetData, 'persentase')),
                        borderColor: '#8b5cf6',
                        backgroundColor: '#8b5cf622',
                        borderWidth: 3,
                        tension: 0.35,
                        fill: true
                    }]
                },
                options: getBaseOptions('%')
            });

                // Handle updateHistorisCharts event
                const handleHistorisUpdate = (payload) => {
                    if (!payload) return;
                    const data = Array.isArray(payload) ? (payload[0] || {}) : payload;
                    if (!data.growthData) return;

                    chartGrowth.data.labels = data.growthData.map(d => d.tahun);
                    chartGrowth.data.datasets[0].data = data.growthData.map(d => d.jukir_aktif);
                    chartGrowth.data.datasets[1].data = data.growthData.map(d => d.titik_aktif);
                    chartGrowth.update();

                    chartFinance.data.labels = data.targetData.map(d => d.tahun);
                    chartFinance.data.datasets[0].data = data.targetData.map(d => d.target);
                    chartFinance.data.datasets[1].data = data.targetData.map(d => d.pencapaian);
                    chartFinance.data.datasets[2].data = data.targetData.map(d => d.potensi);
                    chartFinance.update();

                    chartJukir.data.labels = data.jukirStats.map(d => d.tahun);
                    chartJukir.data.datasets[0].data = data.jukirStats.map(d => d.reg);
                    chartJukir.data.datasets[1].data = data.jukirStats.map(d => d.nonactive);
                    chartJukir.update();

                    chartTitik.data.labels = data.titikStats.map(d => d.tahun);
                    chartTitik.data.datasets[0].data = data.titikStats.map(d => d.baru);
                    chartTitik.data.datasets[1].data = data.titikStats.map(d => d.dinonaktifkan);
                    chartTitik.update();

                    chartPercentage.data.labels = data.targetData.map(d => d.tahun);
                    chartPercentage.data.datasets[0].data = data.targetData.map(d => d.persentase);
                    chartPercentage.update();
                };

                window.addEventListener('updateHistorisCharts', e => {
                    handleHistorisUpdate(e.detail);
                });

                document.addEventListener('livewire:initialized', () => {
                    if (window.Livewire) {
                        window.Livewire.on('updateHistorisCharts', (payload) => {
                            handleHistorisUpdate(payload);
                        });
                    }
                });

                // Handle Theme Changes (Dark Mode)
                const observer = new MutationObserver(() => {
                    const updateTheme = (chart) => {
                        if (!chart) return;
                        if (chart.options.scales?.y) {
                            chart.options.scales.y.grid.color = gridColor();
                            chart.options.scales.y.ticks.color = tickColor();
                        }
                        if (chart.options.scales?.x) {
                            chart.options.scales.x.ticks.color = tickColor();
                        }
                        if (chart.options.plugins?.legend?.labels) {
                            chart.options.plugins.legend.labels.color = tickColor();
                        }
                        chart.update();
                    };
                    updateTheme(chartGrowth);
                    updateTheme(chartFinance);
                    updateTheme(chartJukir);
                    updateTheme(chartTitik);
                    updateTheme(chartPercentage);
                });
                observer.observe(document.documentElement, {
                    attributes: true,
                    attributeFilter: ['class']
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', bootHistorisCharts);
            } else {
                bootHistorisCharts();
            }
        })();
    </script>
</div>
