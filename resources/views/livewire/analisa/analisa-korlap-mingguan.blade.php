<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Analisa Data Retribusi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Analisa Kinerja Korlap Mingguan
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Monitoring progres mingguan, perbandingan target vs realisasi, dan grafik tren status jukir.
            </p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Tahun -->
            <div>
                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tahun</label>
                <select wire:model.live="year" class="form-select text-xs">
                    @for ($y = date('Y') + 1; $y >= 2024; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <!-- Bulan -->
            <div>
                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Bulan</label>
                <select wire:model.live="month" class="form-select text-xs">
                    @foreach (range(1, 12) as $m)
                        <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Minggu -->
            <div>
                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Periode Minggu</label>
                <select wire:model.live="filterMinggu" class="form-select text-xs">
                    <option value="1">Minggu 1 (Tgl 01–07)</option>
                    <option value="2">Minggu 2 (Tgl 08–14)</option>
                    <option value="3">Minggu 3 (Tgl 15–21)</option>
                    <option value="4">Minggu 4 (Tgl 22–31)</option>
                </select>
            </div>

            <!-- Kecamatan -->
            <div>
                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kecamatan</label>
                <select wire:model.live="filterKecamatan" class="form-select text-xs">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($kecamatans as $kec)
                        <option value="{{ $kec->id }}">{{ $kec->Kecamatan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Korlap -->
            <div>
                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Korlap</label>
                <select wire:model.live="filterKorlap" class="form-select text-xs">
                    <option value="">Semua Korlap</option>
                    @foreach ($list_korlap as $k)
                        <option value="{{ $k->id }}">{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Charts Container -->
    <div wire:ignore>
        <!-- Single Chart (Default / Single Korlap) -->
        <div id="chart-single" class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs" style="display: block;">
            <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-100 dark:border-slate-800">
                <p id="chart-single-title" class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">
                    {{ $chartMetadata['title'] ?? '' }}
                </p>
            </div>
            <div class="relative h-72">
                <canvas id="chartSingle"></canvas>
            </div>
        </div>

        <!-- Multi Chart (Kecamatan Mode - 3 Cards) -->
        <div id="chart-multi" class="grid grid-cols-1 gap-4 lg:grid-cols-3" style="display: none;">
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
                <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <p class="text-xs font-bold text-emerald-700 dark:text-emerald-400 uppercase">Jukir Hijau (Tercapai)</p>
                </div>
                <div class="relative h-60"><canvas id="chartHijau"></canvas></div>
            </div>
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
                <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <p class="text-xs font-bold text-amber-700 dark:text-amber-400 uppercase">Jukir Kuning (Kurang Setor)</p>
                </div>
                <div class="relative h-60"><canvas id="chartKuning"></canvas></div>
            </div>
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
                <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-100 dark:border-slate-800">
                    <span class="inline-block w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    <p class="text-xs font-bold text-rose-700 dark:text-rose-400 uppercase">Jukir Merah (Belum Setor)</p>
                </div>
                <div class="relative h-60"><canvas id="chartMerah"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                    Analisa Korlap — Minggu ke-{{ $filterMinggu }}, {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}
                </h3>
                <p class="text-xs text-slate-400">Rincian performa per Korlap pada pekan yang dipilih</p>
            </div>
            <span class="text-xs font-medium text-slate-500 dark:text-slate-400 font-mono-num">{{ $data->total() }} Korlap</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4">Nama Korlap</th>
                        <th class="py-3 px-2 text-center">Jukir</th>
                        <th class="py-3 px-2 text-center">Titik</th>
                        <th class="py-3 px-2 text-center text-emerald-600">Hijau</th>
                        <th class="py-3 px-2 text-center text-amber-600">Kuning</th>
                        <th class="py-3 px-2 text-center text-rose-600">Merah</th>
                        <th class="py-3 px-4 text-right">Target Minggu</th>
                        <th class="py-3 px-4 text-right">Realisasi</th>
                        <th class="py-3 px-4 text-right">Kompensasi</th>
                        <th class="py-3 px-4 text-right">Kurang Setor</th>
                        <th class="py-3 px-4 text-center">Capaian (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @forelse ($data as $item)
                        <tr wire:key="korlap-minggu-{{ $item->id }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4">
                                <span class="font-semibold text-slate-900 dark:text-white block">{{ $item->korlap->nama }}</span>
                                <span class="text-[11px] text-slate-400">
                                    {{ $item->korlap->lokasi->first()->area->Kecamatan ?? '—' }}
                                </span>
                            </td>
                            <td class="py-3 px-2 text-center">
                                <span class="font-mono-num font-semibold text-slate-700 dark:text-slate-300">{{ $item->jml_jukir }}</span>
                            </td>
                            <td class="py-3 px-2 text-center">
                                <span class="font-mono-num font-semibold text-slate-700 dark:text-slate-300">{{ $item->jml_titik }}</span>
                            </td>
                            <td class="py-3 px-2 text-center">
                                <span class="inline-flex items-center justify-center min-w-6 px-1.5 py-0.5 rounded-full text-[11px] font-bold font-mono-num bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    {{ $item->hijau }}
                                </span>
                            </td>
                            <td class="py-3 px-2 text-center">
                                <span class="inline-flex items-center justify-center min-w-6 px-1.5 py-0.5 rounded-full text-[11px] font-bold font-mono-num bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                    {{ $item->kuning }}
                                </span>
                            </td>
                            <td class="py-3 px-2 text-center">
                                <span class="inline-flex items-center justify-center min-w-6 px-1.5 py-0.5 rounded-full text-[11px] font-bold font-mono-num bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                    {{ $item->merah }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                Rp {{ number_format($item->potensi, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num font-bold text-emerald-600 dark:text-emerald-400 whitespace-nowrap">
                                Rp {{ number_format($item->pencapaian, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-slate-500 whitespace-nowrap">
                                Rp {{ number_format($item->kompensasi, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num whitespace-nowrap">
                                @if ($item->kurang_setor < 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                        -Rp {{ number_format(abs($item->kurang_setor), 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-emerald-600 dark:text-emerald-400 font-semibold">—</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                @php
                                    $ach = $item->ach;
                                    $barColor = $ach >= 100 ? 'bg-emerald-500' : ($ach >= 50 ? 'bg-amber-400' : 'bg-rose-500');
                                @endphp
                                <div class="flex items-center justify-center gap-2">
                                    <div class="w-16 bg-slate-100 rounded-full h-1.5 dark:bg-slate-800 overflow-hidden">
                                        <div class="h-1.5 rounded-full {{ $barColor }}" style="width: {{ min($ach, 100) }}%"></div>
                                    </div>
                                    <span class="font-bold text-[11px] font-mono-num text-slate-800 dark:text-slate-200">{{ number_format($ach, 1) }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="py-10 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/>
                                </svg>
                                <p class="text-xs">Data tidak ditemukan untuk periode minggu ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $data->links() }}
        </div>
    </div>

    {{-- ─── Chart.js ───────────────────────────────────────────────────── --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            'use strict';

            // ── Helpers ─────────────────────────────────────────────────────
            const isDark = () => document.documentElement.classList.contains('dark');
            const tickColor = () => isDark() ? '#9ca3af' : '#6b7280';
            const gridColor = () => isDark() ? '#374151' : '#e5e7eb';

            function baseOptions(suffix) {
                return {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, font: { size: 10 }, color: tickColor() }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => ` ${ctx.dataset.label}: ${ctx.parsed.y}${suffix}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: tickColor(),
                                precision: 0,
                                callback: v => v + (suffix === '%' ? '%' : '')
                            },
                            grid: { color: gridColor() }
                        },
                        x: {
                            ticks: { color: tickColor() },
                            grid: { display: false }
                        }
                    }
                };
            }

            // ── Chart registry ───────────────────────────────────────────────
            const charts = {};

            function destroyAll() {
                Object.values(charts).forEach(c => c && c.destroy());
                Object.keys(charts).forEach(k => delete charts[k]);
            }

            function makeChart(id, labels, datasets, suffix) {
                const canvas = document.getElementById(id);
                if (!canvas) return;
                charts[id] = new Chart(canvas.getContext('2d'), {
                    type: 'line',
                    data: { labels, datasets },
                    options: baseOptions(suffix)
                });
            }

            // ── Main init ────────────────────────────────────────────────────
            function initChart(chartData, metadata) {
                const type     = metadata.type    || 'line';
                const labels   = metadata.labels  || ['Minggu 1','Minggu 2','Minggu 3','Minggu 4'];
                const suffix   = metadata.suffix  || ' Jukir';
                const title    = metadata.title   || '';

                const elSingle = document.getElementById('chart-single');
                const elMulti  = document.getElementById('chart-multi');
                const elTitle  = document.getElementById('chart-single-title');

                destroyAll();

                if (type === 'status_trends') {
                    elSingle.style.display = 'none';
                    elMulti.style.display  = 'grid';

                    makeChart('chartHijau',  labels, chartData.hijau  || [], suffix);
                    makeChart('chartKuning', labels, chartData.kuning || [], suffix);
                    makeChart('chartMerah',  labels, chartData.merah  || [], suffix);

                } else {
                    elSingle.style.display = 'block';
                    elMulti.style.display  = 'none';
                    if (elTitle) elTitle.textContent = title;

                    const datasets = (Array.isArray(chartData) ? chartData : []).map(item => ({
                        label:           item.label || item.name,
                        data:            item.data,
                        borderColor:     item.borderColor,
                        backgroundColor: item.backgroundColor,
                        borderWidth:     item.borderWidth    || 2,
                        tension:         item.tension        || 0.4,
                        fill:            item.fill           ?? false,
                        pointRadius:     item.pointRadius    || 4,
                        pointHoverRadius:item.pointHoverRadius || 6,
                    }));

                    makeChart('chartSingle', labels, datasets, suffix);
                }
            }

            // ── Boot & Event Listeners ───────────────────────────────────────
            function runInit(chartData, metadata) {
                if (typeof Chart === 'undefined') {
                    setTimeout(() => runInit(chartData, metadata), 60);
                    return;
                }
                initChart(chartData, metadata);
            }

            const initialChartData = @json($chartData);
            const initialMetadata  = @json($chartMetadata ?? ['type'=>'line']);

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => runInit(initialChartData, initialMetadata));
            } else {
                runInit(initialChartData, initialMetadata);
            }

            // Livewire v3/v4 reactive update listener
            const handleUpdateEvent = (payload) => {
                if (!payload) return;
                // Livewire 3/4 detail can be [ { chartData, metadata } ] or { chartData, metadata }
                const data = Array.isArray(payload) ? payload[0] : payload;
                const chartData = data?.chartData ?? data?.[0]?.chartData;
                const metadata  = data?.metadata  ?? data?.[0]?.metadata ?? {};
                if (chartData) {
                    runInit(chartData, metadata);
                }
            };

            window.addEventListener('updateWeeklyChart', (e) => {
                handleUpdateEvent(e.detail);
            });

            document.addEventListener('livewire:initialized', () => {
                if (window.Livewire) {
                    window.Livewire.on('updateWeeklyChart', (payload) => {
                        handleUpdateEvent(payload);
                    });
                }
            });

            // Handle Theme Changes (Dark Mode)
            const themeObserver = new MutationObserver(() => {
                Object.values(charts).forEach(chart => {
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
                });
            });
            themeObserver.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['class']
            });
        })();
    </script>
</div>
