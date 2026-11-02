<div>
    <!-- Center Screen Blur Loading Overlay -->
    <div wire:loading.flex wire:target="tahun"
        class="fixed inset-0 z-[100] m-0 flex items-center justify-center w-screen h-screen min-h-dvh bg-slate-900/50 dark:bg-slate-950/70 backdrop-blur-sm transition-all duration-200"
        style="margin: 0 !important;">
        <div
            class="flex flex-col items-center gap-3 p-6 bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200/80 dark:border-slate-800 max-w-xs text-center mx-4">
            <div
                class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Memuat Data Dashboard</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Memperbarui data dan grafik tahun anggaran...</p>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Header Controls: Tahun Anggaran & Download Laporan -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                    Dashboard Utama
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 flex flex-wrap items-center gap-2">
                    <span>Update data terakhir:</span>
                    <span class="font-medium text-slate-700 dark:text-slate-200">
                        {{ $latestUpdate ? date('d F Y H:i:s', strtotime($latestUpdate->date)) : '-' }}
                    </span>
                    <span
                        class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 font-medium border border-emerald-200/50 dark:border-emerald-800/50">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Terhubung
                    </span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Filter Tahun Anggaran -->
                <div
                    class="flex items-center gap-2 p-1 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-xl shadow-xs">
                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300 pl-2">Tahun:</span>
                    <select name="tahun" wire:model.live="tahun"
                        class="bg-transparent border-0 text-xs font-bold text-slate-900 dark:text-slate-100 py-1 pl-1 pr-6 focus:ring-0 cursor-pointer">
                        <option value="2022" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2022</option>
                        <option value="2023" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2023</option>
                        <option value="2024" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2024</option>
                        <option value="2025" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2025</option>
                        <option value="2026" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2026</option>
                    </select>
                </div>

                <!-- Button & Modal Proyeksi Akhir Tahun -->
                <livewire:dashboard.proyeksi-akhir-tahun :tahun="$tahun" wire:key="proyeksi-{{ $tahun }}" />

                <!-- Download PDF Report Button -->
                <a href="{{ url('admin/dasboard/report/' . $this->tahun) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-slate-800 rounded-xl shadow-xs transition-all cursor-pointer group">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400 group-hover:text-blue-700 dark:group-hover:text-blue-300 transition-colors" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span>Download PDF</span>
                </a>
            </div>
        </div>

        <!-- 1 & 2. RINGKASAN CAPAIAN & KINERJA RETRIBUSI -->
        <livewire:dashboard.kinerja-retribusi :tahun="$tahun" wire:key="kinerja-{{ $tahun }}" />

        <!-- 3. DETEKSI ANOMALI & RISIKO SETORAN -->
        <livewire:dashboard.ringkasan-anomali :tahun="$tahun" wire:key="anomali-{{ $tahun }}" lazy />

        <!-- 4. STRIP STATUS OPERASIONAL -->
        <livewire:dashboard.strip-operasional :tahun="$tahun" wire:key="strip-{{ $tahun }}" lazy />

        <!-- 5. POTENSI RETRIBUSI & METRIK KEUANGAN DAERAH -->
        <livewire:dashboard.potensi-retribusi :tahun="$tahun" wire:key="potensi-{{ $tahun }}" lazy />

        <!-- 6. SEGMENTED INTERACTIVE DATA CENTER -->
        <livewire:dashboard.data-center :tahun="$tahun" :bulan="$bulan" wire:key="datacenter-{{ $tahun }}" lazy />
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('download-report', event => {
            window.open(event.detail.url, '_blank');
        });
    </script>
@endpush
