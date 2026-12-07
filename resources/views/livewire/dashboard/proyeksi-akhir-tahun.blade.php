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
        class="inline-flex items-center px-3 sm:px-3.5 py-2 text-xs font-semibold text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-900 hover:bg-blue-100 dark:hover:bg-blue-800 border border-blue-200 dark:border-blue-700 rounded-lg shadow-sm transition-all cursor-pointer">
        <svg class="w-4 h-4 mr-1.5 text-blue-600 dark:text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
        </svg>
        <span class="whitespace-nowrap">Lihat Proyeksi</span>
        @if ($p['is_current_year'])
            <span class="ml-1.5 inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 border border-blue-200 dark:border-blue-700 font-mono whitespace-nowrap">
                ~{{ $p['persentase_proyeksi'] }}%
            </span>
        @endif
    </button>

    <!-- Modal Dialog Backdrop & Container -->
    <div x-show="isModalOpen" x-cloak
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/50 dark:bg-black/70 backdrop-blur-sm">

        <div class="flex min-h-full items-start sm:items-center justify-center p-2 sm:p-5" @click.self="closeModal()">

            <!-- Modal Dialog Card -->
            <div x-show="isModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                @click.outside="closeModal()"
                class="relative w-full max-w-4xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-2xl overflow-hidden flex flex-col my-auto max-h-[calc(100vh-1rem)] sm:max-h-[90vh]">

                <!-- Decorative Top Gradient Line -->
                <div class="h-1.5 bg-gradient-to-r from-purple-600 to-blue-500 w-full shrink-0"></div>

                <!-- Modal Header -->
                <div class="flex items-center justify-between px-3.5 sm:px-6 py-3 sm:py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 shrink-0">
                    <div class="flex items-center min-w-0 pr-2">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 mr-2.5 sm:mr-3 rounded-lg bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 flex items-center justify-center shrink-0 shadow-sm">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-1 sm:gap-2">
                                <h3 class="text-sm sm:text-base font-bold text-gray-900 dark:text-white leading-tight">
                                    Proyeksi &amp; Analisis Run-Rate Akhir Tahun
                                </h3>
                                <span class="px-1.5 sm:px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 border border-blue-200 dark:border-blue-700 whitespace-nowrap">
                                    TA {{ $this->tahun }}
                                </span>
                            </div>
                            <p class="text-[11px] sm:text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate">
                                @if ($p['is_current_year'])
                                    Estimasi s.d 31 Desember berbasis tren harian.
                                @else
                                    Data realisasi final tahun anggaran lampau (tutup buku).
                                @endif
                            </p>
                        </div>
                    </div>

                    <button @click="closeModal()" type="button" aria-label="Tutup modal"
                        class="p-1.5 sm:p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600 rounded-lg transition-colors cursor-pointer text-xl font-bold leading-none shrink-0">
                        &times;
                    </button>
                </div>

                <!-- Modal Scrollable Content -->
                <div class="p-3.5 sm:p-6 overflow-y-auto flex-1 space-y-4 sm:space-y-6 text-xs text-gray-600 dark:text-gray-300">
                    @if ($p['is_current_year'])
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-3.5">
                            <!-- Card 1: Estimasi Akhir Tahun -->
                            <div class="p-3.5 sm:p-4 rounded-xl bg-blue-50 dark:bg-gray-700 border border-blue-200 dark:border-gray-600 flex flex-col justify-between shadow-xs">
                                <div>
                                    <div class="flex items-center justify-between gap-1 mb-2">
                                        <span class="text-[10px] sm:text-[11px] font-bold text-blue-800 dark:text-blue-300 uppercase tracking-wider">
                                            Estimasi Penerimaan Final
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold whitespace-nowrap {{ $p['persentase_proyeksi'] >= 90 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' }}">
                                            ~{{ $p['persentase_proyeksi'] }}%
                                        </span>
                                    </div>
                                    <div class="text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white font-mono tracking-tight break-all">
                                        Rp. {{ number_format($p['proyeksi_run_rate']) }}
                                    </div>
                                    <p class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 mt-1">
                                        Metode Run-rate harian terkini s.d akhir Desember
                                    </p>
                                </div>
                                <div class="pt-2.5 sm:pt-3 mt-2.5 sm:mt-3 border-t border-blue-200 dark:border-gray-600 flex items-center justify-between text-[10px] sm:text-[11px]">
                                    <span class="text-gray-500 dark:text-gray-400">Model Musiman:</span>
                                    <span class="font-bold font-mono text-gray-800 dark:text-gray-200">
                                        Rp. {{ number_format($p['proyeksi_musiman']) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Card 2: Laju Harian -->
                            <div class="p-3.5 sm:p-4 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 flex flex-col justify-between shadow-xs">
                                <div>
                                    <span class="text-[10px] sm:text-[11px] font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider block mb-2">
                                        Laju Harian (Run-Rate)
                                    </span>
                                    <div class="grid grid-cols-2 gap-2">
                                        <div class="p-2 rounded-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600">
                                            <span class="text-[10px] text-gray-400 block">Laju Saat Ini</span>
                                            <span class="text-xs sm:text-sm font-extrabold text-blue-600 dark:text-blue-400 font-mono block mt-0.5 truncate" title="Rp. {{ number_format($p['actual_daily_rate']) }}">
                                                Rp. {{ number_format($p['actual_daily_rate']) }}
                                            </span>
                                            <span class="text-[9px] text-gray-400">/hari</span>
                                        </div>
                                        <div class="p-2 rounded-lg bg-yellow-50 dark:bg-gray-800 border border-yellow-200 dark:border-yellow-700">
                                            <span class="text-[10px] text-yellow-700 dark:text-yellow-400 block font-medium">Dibutuhkan</span>
                                            <span class="text-xs sm:text-sm font-extrabold text-yellow-700 dark:text-yellow-400 font-mono block mt-0.5 truncate" title="Rp. {{ number_format($p['required_daily_rate']) }}">
                                                Rp. {{ number_format($p['required_daily_rate']) }}
                                            </span>
                                            <span class="text-[9px] text-yellow-600 dark:text-yellow-500">/hari</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="pt-2.5 sm:pt-3 mt-2.5 sm:mt-3 border-t border-gray-200 dark:border-gray-600 text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400">
                                    Sisa <strong class="text-gray-800 dark:text-gray-200 font-mono">{{ $p['days_remaining'] }} hari</strong> untuk menutup gap <strong class="text-gray-800 dark:text-gray-200 font-mono">Rp. {{ number_format(max(0, $p['gap'])) }}</strong>.
                                </div>
                            </div>

                            <!-- Card 3: Target & Capaian Berjalan -->
                            <div class="p-3.5 sm:p-4 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 flex flex-col justify-between shadow-xs">
                                <div>
                                    <span class="text-[10px] sm:text-[11px] font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wider block mb-2">
                                        Target Ketetapan APBD
                                    </span>
                                    <div class="text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white font-mono tracking-tight break-all">
                                        Rp. {{ number_format($p['target']) }}
                                    </div>
                                    <div class="mt-2 text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 flex flex-wrap items-center justify-between gap-1">
                                        <span>Realisasi Berjalan:</span>
                                        <span class="font-bold font-mono text-green-600 dark:text-green-400">
                                            Rp. {{ number_format($p['realisasi']) }} ({{ $p['persentase'] }}%)
                                        </span>
                                    </div>
                                </div>
                                <div class="pt-2.5 sm:pt-3 mt-2.5 sm:mt-3 border-t border-gray-200 dark:border-gray-600">
                                    <div class="w-full bg-gray-200 dark:bg-gray-800 h-2 rounded-full overflow-hidden">
                                        <div class="bg-gradient-to-r from-purple-600 to-green-500 h-full rounded-full transition-all duration-500"
                                            style="width: {{ min(100, $p['persentase']) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Visual Bar Bulanan -->
                        <div class="p-3.5 sm:p-5 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 shadow-xs space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-gray-700 dark:text-gray-200">
                                    Tren Bulanan (Januari - Desember)
                                </span>
                                <div class="flex items-center gap-3 text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400">
                                    <span class="flex items-center">
                                        <span class="w-2.5 h-2.5 mr-1.5 rounded-xs bg-blue-600 inline-block shrink-0"></span> Aktual
                                    </span>
                                    <span class="flex items-center">
                                        <span class="w-2.5 h-2.5 mr-1.5 rounded-xs bg-blue-200 dark:bg-blue-900 inline-block border border-dashed border-blue-400 dark:border-blue-500 shrink-0"></span> Proyeksi
                                    </span>
                                </div>
                            </div>

                            <div class="overflow-x-auto pb-1">
                                <div class="min-w-[300px] grid grid-cols-12 gap-1 sm:gap-1.5 items-end h-32 pt-4 px-1">
                                    @php
                                        $maxMonthVal = max(array_map(fn($m) => max($m['actual'], $m['projected']), $p['monthly_trend'])) ?: 1;
                                    @endphp
                                    @foreach ($p['monthly_trend'] as $mt)
                                        @php
                                            $val = $mt['is_projected'] && $mt['actual'] == 0 ? $mt['projected'] : $mt['actual'];
                                            $heightPct = min(100, max(8, round(($val / $maxMonthVal) * 100)));
                                        @endphp
                                        <div class="flex flex-col items-center gap-1 group relative h-full justify-end">
                                            <div class="w-full rounded-t-sm transition-all duration-200 hover:opacity-80 {{ $mt['is_projected'] && $mt['actual'] == 0 ? 'bg-blue-200 dark:bg-blue-900 border border-dashed border-blue-400 dark:border-blue-500' : 'bg-blue-600 dark:bg-blue-500' }}"
                                                style="height: {{ $heightPct }}%"
                                                title="{{ $mt['name'] }}: Rp. {{ number_format($val) }} {{ $mt['is_projected'] ? '(Proyeksi)' : '(Aktual)' }}">
                                            </div>
                                            <span class="text-[9px] sm:text-[10px] font-mono text-gray-500 dark:text-gray-400">
                                                <span class="sm:hidden">{{ substr($mt['name'], 0, 1) }}</span>
                                                <span class="hidden sm:inline">{{ substr($mt['name'], 0, 3) }}</span>
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Rekomendasi Kebijakan Callout -->
                        <div class="p-3.5 sm:p-4 rounded-xl border {{ $p['persentase_proyeksi'] >= 95 ? 'bg-green-50 dark:bg-gray-700 border-green-200 dark:border-green-700' : 'bg-yellow-50 dark:bg-gray-700 border-yellow-200 dark:border-yellow-700' }}">
                            <div class="flex items-start">
                                <span class="text-lg sm:text-xl mr-2.5 sm:mr-3 shrink-0">
                                    {{ $p['persentase_proyeksi'] >= 95 ? '🎯' : '⚡' }}
                                </span>
                                <div>
                                    <h4 class="text-xs font-bold {{ $p['persentase_proyeksi'] >= 95 ? 'text-green-800 dark:text-green-400' : 'text-yellow-800 dark:text-yellow-400' }}">
                                        Analisa &amp; Rekomendasi Operasional
                                    </h4>
                                    <p class="text-[11px] text-gray-700 dark:text-gray-300 mt-1 leading-relaxed">
                                        @if ($p['persentase_proyeksi'] >= 100)
                                            Tren laju penerimaan harian berada di jalur yang sangat optimal dan diproyeksikan <strong class="text-gray-900 dark:text-white">melampaui target APBD</strong> pada akhir tahun. Pertahankan pengawasan lapangan dan efektivitas QRIS.
                                        @elseif ($p['persentase_proyeksi'] >= 90)
                                            Penerimaan berada pada level yang mendekati target (~{{ $p['persentase_proyeksi'] }}%). Untuk memastikan capaian 100%, diperlukan tambahan percepatan setoran rata-rata sebesar <strong class="text-gray-900 dark:text-white">Rp. {{ number_format($p['required_daily_rate']) }}/hari</strong> selama {{ $p['days_remaining'] }} hari ke depan.
                                        @else
                                            Laju penerimaan harian saat ini (<span class="font-semibold text-gray-900 dark:text-white">Rp. {{ number_format($p['actual_daily_rate']) }}/hari</span>) masih di bawah laju yang dibutuhkan (<span class="font-semibold text-gray-900 dark:text-white">Rp. {{ number_format($p['required_daily_rate']) }}/hari</span>). Disarankan optimalisasi pengawasan titik parkir potensi tinggi dan penyelesaian anomali setoran juru parkir.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Historical / Closed Year -->
                        <div class="p-4 sm:p-6 rounded-xl bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-center space-y-3">
                            <div class="inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300">
                                <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm sm:text-base font-bold text-gray-900 dark:text-white">
                                    Realisasi Final Tahun Anggaran {{ $this->tahun }}
                                </h4>
                                <p class="text-[11px] sm:text-xs text-gray-500 dark:text-gray-400 mt-1 max-w-md mx-auto">
                                    Tahun anggaran ini telah resmi tutup buku dengan total capaian akhir sebesar:
                                </p>
                            </div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-blue-600 dark:text-blue-400 font-mono">
                                Rp. {{ number_format($p['realisasi']) }}
                            </div>
                            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gray-200 dark:bg-gray-800 text-gray-800 dark:text-gray-200">
                                <span>Capaian Final: {{ $p['persentase'] }}% dari Target Rp. {{ number_format($p['target']) }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-2.5 px-4 sm:px-6 py-3 sm:py-3.5 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700 shrink-0">
                    <span class="text-[10px] sm:text-[11px] text-gray-500 dark:text-gray-400 text-center sm:text-left">
                        Sistem Informasi Juru Parkir (SIJUKIR)
                    </span>
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <button @click="closeModal()" type="button"
                            class="flex-1 sm:flex-initial text-center justify-center px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 rounded-lg shadow-sm transition-colors cursor-pointer">
                            Tutup
                        </button>
                        <a href="{{ url('admin/dasboard/report/' . $this->tahun) }}" target="_blank"
                            class="flex-1 sm:flex-initial inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 rounded-lg shadow-sm transition-colors cursor-pointer whitespace-nowrap">
                            <svg class="w-3.5 h-3.5 mr-1.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                            </svg>
                            <span>Unduh Laporan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
