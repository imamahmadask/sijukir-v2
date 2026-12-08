<div>
    <!-- Center Screen Blur Loading Overlay -->
    <div wire:loading.flex wire:target="tahun"
        class="fixed inset-0 z-[100] m-0 flex items-center justify-center w-screen h-screen min-h-dvh bg-black/50 backdrop-blur-xs transition-all duration-200"
        style="margin: 0 !important;">
        <div
            class="flex flex-col items-center gap-3 p-6 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 max-w-xs text-center mx-4">
            <div
                class="p-3 rounded-full bg-purple-100 dark:bg-purple-600 text-purple-600 dark:text-purple-100 flex items-center justify-center">
                <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-800 dark:text-white">Memuat Data Dashboard</h4>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Memperbarui data tahun anggaran...</p>
            </div>
        </div>
    </div>

    <h2 class="mb-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Dashboard
    </h2>

    <div class="flex flex-wrap items-center justify-between gap-2.5 mb-3">
        <div class="flex items-center rounded-md">
            <select name="tahun" wire:model.live="tahun"
                class="block w-24 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray cursor-pointer">
                @php
                    $maxYear = max((int) date('Y') + 1, 2026);
                @endphp
                @for ($y = 2022; $y <= $maxYear; $y++)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <!-- Button & Modal Proyeksi Akhir Tahun -->
            <livewire:dashboard.proyeksi-akhir-tahun :tahun="$tahun" wire:key="proyeksi-{{ $tahun }}" />

            <a href="{{ url('admin/dasboard/report/' . $this->tahun) }}" target="_blank"
                class="inline-flex items-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple shadow-sm">
                <svg class="w-4 h-4 mr-1 sm:mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span class="whitespace-nowrap">Download Report</span>
            </a>
        </div>
    </div>

    <!-- 1. PEROLEHAN (12 Kartu Windmill) -->
    <livewire:dashboard.kinerja-retribusi :tahun="$tahun" :latest-update="$latestUpdate?->date" wire:key="kinerja-{{ $tahun }}" />

    <!-- 2. RADAR ANOMALI SETORAN (Fitur v2 dalam Gaya Windmill) -->
    <livewire:dashboard.ringkasan-anomali :tahun="$tahun" wire:key="anomali-{{ $tahun }}" lazy />

    <hr class="mb-5 border-gray-200 dark:border-gray-700">

    <!-- 3. POTENSI TOTAL & POTENSI PER KATEGORI -->
    <livewire:dashboard.potensi-retribusi :tahun="$tahun" wire:key="potensi-{{ $tahun }}" lazy />

    <hr class="mb-5 border-gray-200 dark:border-gray-700">

    <!-- 4. LAINNYA (Jukir, Titik, Korlap, Pengaduan) -->
    <livewire:dashboard.strip-operasional :tahun="$tahun" wire:key="strip-{{ $tahun }}" lazy />

    <!-- 5. TABEL DATA BERURUTAN (Kategori, TKP, Top Jukir, Area, Bulan, Kategori/Bulan, Triwulan) -->
    <livewire:dashboard.data-center :tahun="$tahun" :bulan="$bulan" wire:key="datacenter-{{ $tahun }}" lazy />
</div>

@push('scripts')
    <script>
        window.addEventListener('download-report', event => {
            window.open(event.detail.url, '_blank');
        });
    </script>
@endpush
