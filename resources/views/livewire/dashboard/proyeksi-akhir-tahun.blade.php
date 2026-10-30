<div x-data="{
    isModalOpen: false,
    closeModal() {
        this.isModalOpen = false;
    }
}"
@open-proyeksi-modal.window="isModalOpen = true"
@keydown.escape.window="closeModal()">

    <!-- Trigger Button in Dashboard -->
    <button @click="isModalOpen = true" type="button"
        class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-violet-700 dark:text-violet-300 bg-violet-50 dark:bg-violet-950/50 hover:bg-violet-100 dark:hover:bg-violet-900/60 border border-violet-200/80 dark:border-violet-800/60 rounded-xl shadow-xs transition-all cursor-pointer group">
        <svg class="w-4 h-4 text-violet-600 dark:text-violet-400 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
        </svg>
        <span>Lihat Proyeksi</span>
        @if ($p['is_current_year'])
            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $p['persentase_proyeksi'] >= 90 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300' }}">
                ~{{ $p['persentase_proyeksi'] }}%
            </span>
        @endif
    </button>

    <!-- Modal Dialog Backdrop & Container -->
    <div x-show="isModalOpen" x-cloak
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-5 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Dialog Card -->
        <div x-show="isModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @click.outside="closeModal()"
            class="relative w-full max-w-4xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">

            <!-- Decorative Top Gradient Line -->
            <div class="h-1.5 bg-gradient-to-r from-violet-600 via-indigo-600 to-sky-500 w-full shrink-0"></div>

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-violet-100 dark:bg-violet-950/70 text-violet-600 dark:text-violet-400 flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900 dark:text-white leading-tight">
                                Proyeksi &amp; Analisis Run-Rate Akhir Tahun
                            </h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-violet-100 text-violet-800 dark:bg-violet-950 dark:text-violet-300 border border-violet-200/60 dark:border-violet-800/60">
                                TA {{ $this->tahun }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            @if ($p['is_current_year'])
                                Estimasi s.d 31 Desember berbasis run-rate harian terkini dan tren historis retribusi.
                            @else
                                Data realisasi final tahun anggaran lampau (tutup buku).
                            @endif
                        </p>
                    </div>
                </div>

                <button @click="closeModal()" type="button"
                    class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Scrollable Content -->
            <div class="p-5 sm:p-6 overflow-y-auto space-y-6 text-xs text-slate-600 dark:text-slate-300">
                @if ($p['is_current_year'])
                    <!-- 3 Highlight Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5">
                        <!-- Card 1: Estimasi Akhir Tahun -->
                        <div class="p-4 rounded-xl bg-violet-50/60 dark:bg-violet-950/30 border border-violet-200/70 dark:border-violet-900/50 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[11px] font-bold text-violet-800 dark:text-violet-300 uppercase tracking-wider">
                                        Estimasi Penerimaan Final
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $p['persentase_proyeksi'] >= 90 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300' }}">
                                        ~{{ $p['persentase_proyeksi'] }}% Target
                                    </span>
                                </div>
                                <div class="text-2xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight">
                                    Rp. {{ number_format($p['proyeksi_run_rate']) }}
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">
                                    Metode Run-rate harian terkini s.d akhir Desember
                                </p>
                            </div>
                            <div class="pt-3 mt-3 border-t border-violet-200/60 dark:border-violet-900/40 flex items-center justify-between text-[11px]">
                                <span class="text-slate-500 dark:text-slate-400">Model Musiman (YoY):</span>
                                <span class="font-bold font-mono-num text-slate-800 dark:text-slate-200">
                                    Rp. {{ number_format($p['proyeksi_musiman']) }}
                                </span>
                            </div>
                        </div>

                        <!-- Card 2: Laju Harian (Run-Rate Speed) -->
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-800 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider block mb-2">
                                    Laju Harian (Run-Rate)
                                </span>
                                <div class="grid grid-cols-2 gap-2">
                                    <div class="p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800">
                                        <span class="text-[10px] text-slate-400 block">Laju Saat Ini</span>
                                        <span class="text-sm font-extrabold text-blue-600 dark:text-blue-400 font-mono-num block mt-0.5">
                                            Rp. {{ number_format($p['actual_daily_rate']) }}
                                        </span>
                                        <span class="text-[9px] text-slate-400">/hari</span>
                                    </div>
                                    <div class="p-2 rounded-lg bg-amber-50/70 dark:bg-amber-950/40 border border-amber-200/50 dark:border-amber-800/40">
                                        <span class="text-[10px] text-amber-700 dark:text-amber-300 block">Dibutuhkan</span>
                                        <span class="text-sm font-extrabold text-amber-700 dark:text-amber-300 font-mono-num block mt-0.5">
                                            Rp. {{ number_format($p['required_daily_rate']) }}
                                        </span>
                                        <span class="text-[9px] text-amber-600/80 dark:text-amber-400/80">/hari</span>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-3 mt-3 border-t border-slate-200/80 dark:border-slate-800 text-[11px] text-slate-500 dark:text-slate-400">
                                Sisa <strong class="text-slate-800 dark:text-slate-200 font-mono-num">{{ $p['days_remaining'] }} hari</strong> untuk menutup gap <strong class="text-slate-800 dark:text-slate-200 font-mono-num">Rp. {{ number_format(max(0, $p['gap'])) }}</strong>.
                            </div>
                        </div>

                        <!-- Card 3: Target & Capaian Berjalan -->
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-800 flex flex-col justify-between">
                            <div>
                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider block mb-2">
                                    Target Ketetapan APBD
                                </span>
                                <div class="text-2xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight">
                                    Rp. {{ number_format($p['target']) }}
                                </div>
                                <div class="mt-2 text-[11px] text-slate-500 dark:text-slate-400 flex items-center justify-between">
                                    <span>Realisasi Berjalan:</span>
                                    <span class="font-bold font-mono-num text-emerald-600 dark:text-emerald-400">
                                        Rp. {{ number_format($p['realisasi']) }} ({{ $p['persentase'] }}%)
                                    </span>
                                </div>
                            </div>
                            <div class="pt-3 mt-3 border-t border-slate-200/80 dark:border-slate-800">
                                <div class="w-full bg-slate-200 dark:bg-slate-700 h-2 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-blue-600 to-emerald-500 h-full rounded-full transition-all duration-500"
                                        style="width: {{ min(100, $p['persentase']) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Visual Bar Bulanan -->
                    <div class="p-4 sm:p-5 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                                Tren Historis &amp; Proyeksi Bulanan (Januari - Desember)
                            </span>
                            <div class="flex items-center gap-3 text-[11px] text-slate-500 dark:text-slate-400">
                                <span class="flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-xs bg-blue-600 inline-block"></span> Aktual
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-xs bg-violet-400 inline-block border border-dashed border-violet-500"></span> Proyeksi
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-12 gap-1.5 items-end h-32 pt-4 px-1">
                            @php
                                $maxMonthVal = max(array_map(fn($m) => max($m['actual'], $m['projected']), $p['monthly_trend'])) ?: 1;
                            @endphp
                            @foreach ($p['monthly_trend'] as $mt)
                                @php
                                    $val = $mt['is_projected'] && $mt['actual'] == 0 ? $mt['projected'] : $mt['actual'];
                                    $heightPct = min(100, max(8, round(($val / $maxMonthVal) * 100)));
                                @endphp
                                <div class="flex flex-col items-center gap-1.5 group relative h-full justify-end">
                                    <div class="w-full rounded-t-sm transition-all duration-200 group-hover:brightness-110 {{ $mt['is_projected'] && $mt['actual'] == 0 ? 'bg-violet-300 dark:bg-violet-800/70 border border-dashed border-violet-400' : 'bg-blue-600 dark:bg-blue-500' }}"
                                        style="height: {{ $heightPct }}%"
                                        title="{{ $mt['name'] }}: Rp. {{ number_format($val) }} {{ $mt['is_projected'] ? '(Proyeksi)' : '(Aktual)' }}">
                                    </div>
                                    <span class="text-[10px] font-mono-num text-slate-500 dark:text-slate-400">
                                        {{ substr($mt['name'], 0, 3) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Rekomendasi Kebijakan Callout -->
                    <div class="p-4 rounded-xl border {{ $p['persentase_proyeksi'] >= 95 ? 'bg-emerald-50/70 dark:bg-emerald-950/40 border-emerald-200 dark:border-emerald-800/50' : 'bg-amber-50/70 dark:bg-amber-950/40 border-amber-200 dark:border-amber-800/50' }}">
                        <div class="flex items-start gap-3">
                            <span class="text-lg">
                                {{ $p['persentase_proyeksi'] >= 95 ? '🎯' : '⚡' }}
                            </span>
                            <div>
                                <h4 class="text-xs font-bold {{ $p['persentase_proyeksi'] >= 95 ? 'text-emerald-800 dark:text-emerald-300' : 'text-amber-800 dark:text-amber-300' }}">
                                    Analisa &amp; Rekomendasi Operasional
                                </h4>
                                <p class="text-[11px] text-slate-600 dark:text-slate-300 mt-0.5 leading-relaxed">
                                    @if ($p['persentase_proyeksi'] >= 100)
                                        Tren laju penerimaan harian berada di jalur yang sangat optimal dan diproyeksikan <strong>melampaui target APBD</strong> pada akhir tahun. Pertahankan pengawasan lapangan dan efektivitas QRIS.
                                    @elseif ($p['persentase_proyeksi'] >= 90)
                                        Penerimaan berada pada level yang mendekati target (~{{ $p['persentase_proyeksi'] }}%). Untuk memastikan capaian 100%, diperlukan tambahan percepatan setoran rata-rata sebesar <strong>Rp. {{ number_format($p['required_daily_rate']) }}/hari</strong> selama {{ $p['days_remaining'] }} hari ke depan.
                                    @else
                                        Laju penerimaan harian saat ini (Rp. {{ number_format($p['actual_daily_rate']) }}/hari) masih di bawah laju yang dibutuhkan (Rp. {{ number_format($p['required_daily_rate']) }}/hari). Disarankan optimalisasi pengawasan titik parkir potensi tinggi dan penyelesaian anomali setoran juru parkir.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Historical / Closed Year -->
                    <div class="p-6 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-800 text-center space-y-3">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-blue-100 dark:bg-blue-950 text-blue-600 dark:text-blue-400">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-base font-bold text-slate-900 dark:text-white">
                                Realisasi Final Tahun Anggaran {{ $this->tahun }}
                            </h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-md mx-auto">
                                Tahun anggaran ini telah resmi tutup buku dengan total capaian akhir sebesar:
                            </p>
                        </div>
                        <div class="text-3xl font-extrabold text-blue-600 dark:text-blue-400 font-mono-num">
                            Rp. {{ number_format($p['realisasi']) }}
                        </div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-slate-200 dark:bg-slate-700 text-slate-800 dark:text-slate-200">
                            <span>Capaian Final: {{ $p['persentase'] }}% dari Target Rp. {{ number_format($p['target']) }}</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                <span class="text-[11px] text-slate-400">
                    Sistem Informasi Juru Parkir (SIJUKIR)
                </span>
                <div class="flex items-center gap-2">
                    <button @click="closeModal()" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 border border-slate-200/80 dark:border-slate-700 rounded-xl shadow-xs transition-colors cursor-pointer">
                        Tutup
                    </button>
                    <a href="{{ url('admin/dasboard/report/' . $this->tahun) }}" target="_blank"
                        class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-violet-600 hover:bg-violet-700 rounded-xl shadow-xs transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        <span>Unduh Laporan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
