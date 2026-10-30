<div>
    @if ($isCurrent && $data['total_anomalies'] > 0)
        <div class="p-4 sm:p-5 rounded-2xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200/80 dark:border-amber-800/60 shadow-xs space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-xs shadow-amber-500/20">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-amber-950 dark:text-amber-200 flex items-center gap-2">
                            <span>Radar Anomali Setoran (7 Hari Terakhir)</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-200 text-amber-900 dark:bg-amber-900/80 dark:text-amber-200 font-mono-num">
                                {{ $data['total_anomalies'] }} Jukir Terdeteksi
                            </span>
                        </h4>
                        <p class="text-xs text-amber-800/80 dark:text-amber-300/80 mt-0.5">
                            Data cut-off: {{ date('d M Y', strtotime($data['ref_date'])) }} — Terdeteksi potensi penurunan atau berhentinya setoran QRIS.
                        </p>
                    </div>
                </div>

                <a href="{{ route('analisa.anomali') }}"
                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-amber-600 hover:bg-amber-700 active:bg-amber-800 rounded-xl shadow-xs transition-colors cursor-pointer shrink-0">
                    <span>Lihat Rincian Radar</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                <!-- Tipe 1: Berhenti Bayar -->
                <div class="p-3 rounded-xl bg-white/90 dark:bg-slate-900/80 border border-amber-200/60 dark:border-amber-800/40">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300">Berhenti Menyetor (7 Hari)</span>
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                    </div>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span class="text-xl font-extrabold text-rose-600 dark:text-rose-400 font-mono-num">
                            {{ $data['counts'][\App\Services\AnomalyDetectionService::RULE_STOP_PAYING] }}
                        </span>
                        <span class="text-[11px] text-slate-400">jukir aktif</span>
                    </div>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Nihil setoran seminggu padahal sebelumnya aktif</p>
                </div>

                <!-- Tipe 2: Penurunan Drastis >= 50% -->
                <div class="p-3 rounded-xl bg-white/90 dark:bg-slate-900/80 border border-amber-200/60 dark:border-amber-800/40">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300">Penurunan Setoran ≥ 50%</span>
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    </div>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span class="text-xl font-extrabold text-amber-600 dark:text-amber-400 font-mono-num">
                            {{ $data['counts'][\App\Services\AnomalyDetectionService::RULE_DROP_50] }}
                        </span>
                        <span class="text-[11px] text-slate-400">jukir aktif</span>
                    </div>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Anjlok dibanding rerata 4 minggu sebelumnya</p>
                </div>

                <!-- Tipe 3: Kronis > 35 Hari -->
                <div class="p-3 rounded-xl bg-white/90 dark:bg-slate-900/80 border border-amber-200/60 dark:border-amber-800/40">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-600 dark:text-slate-300">Anomali Kronis (>35 Hari)</span>
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                    </div>
                    <div class="mt-1 flex items-baseline gap-1">
                        <span class="text-xl font-extrabold text-slate-700 dark:text-slate-300 font-mono-num">
                            {{ $data['counts'][\App\Services\AnomalyDetectionService::RULE_CHRONIC] }}
                        </span>
                        <span class="text-[11px] text-slate-400">jukir aktif</span>
                    </div>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">Status jukir aktif namun nihil transaksi QRIS</p>
                </div>
            </div>
        </div>
    @endif
</div>
