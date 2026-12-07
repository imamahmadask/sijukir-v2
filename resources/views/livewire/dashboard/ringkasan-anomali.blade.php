<div>
    @if ($isCurrent && $data['total_anomalies'] > 0)
        <div class="p-4 mb-6 bg-white dark:bg-gray-800 border-l-4 border-orange-500 rounded-lg shadow-md space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center">
                    <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500 shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-200 flex flex-wrap items-center gap-2">
                            <span>Radar Anomali Setoran (7 Hari Terakhir)</span>
                            <span class="px-2 py-0.5 text-xs font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full dark:text-white dark:bg-orange-600">
                                {{ $data['total_anomalies'] }} Jukir Terdeteksi
                            </span>
                        </h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Data cut-off: {{ date('d M Y', strtotime($data['ref_date'])) }} — Terdeteksi potensi penurunan atau berhentinya setoran QRIS.
                        </p>
                    </div>
                </div>

                <a href="{{ route('analisa.anomali') }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-xs font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple shrink-0">
                    <span>Lihat Rincian Radar</span>
                    <svg class="w-3.5 h-3.5 ml-1.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-gray-100 dark:border-gray-700">
                <!-- Tipe 1: Berhenti Bayar -->
                <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">Berhenti Menyetor (7 Hari)</span>
                        <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                    </div>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span class="text-lg font-bold text-red-600 dark:text-red-400">
                            {{ $data['counts'][\App\Services\AnomalyDetectionService::RULE_STOP_PAYING] }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">jukir aktif</span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Nihil setoran seminggu padahal sebelumnya aktif</p>
                </div>

                <!-- Tipe 2: Penurunan Drastis >= 50% -->
                <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">Penurunan Setoran ≥ 50%</span>
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                    </div>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span class="text-lg font-bold text-orange-600 dark:text-orange-400">
                            {{ $data['counts'][\App\Services\AnomalyDetectionService::RULE_DROP_50] }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">jukir aktif</span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Anjlok dibanding rerata 4 minggu sebelumnya</p>
                </div>

                <!-- Tipe 3: Kronis > 35 Hari -->
                <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-gray-600 dark:text-gray-300">Anomali Kronis (&gt;35 Hari)</span>
                        <span class="w-2.5 h-2.5 rounded-full bg-gray-400"></span>
                    </div>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span class="text-lg font-bold text-gray-700 dark:text-gray-200">
                            {{ $data['counts'][\App\Services\AnomalyDetectionService::RULE_CHRONIC] }}
                        </span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">jukir aktif</span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Status jukir aktif namun nihil transaksi QRIS</p>
                </div>
            </div>
        </div>
    @endif
</div>
