<x-app-layout title="Registrasi Lokasi Parkir">
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto space-y-6">
        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('lokasi.index') }}"
                    class="p-2 text-slate-500 hover:text-slate-700 bg-white dark:bg-slate-800 dark:text-slate-400 dark:hover:text-slate-200 border border-slate-200/80 dark:border-slate-700 rounded-xl transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white tracking-tight">
                        Registrasi Titik Parkir Baru
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Daftarkan titik lokasi parkir baru atau perpanjangan izin operasional
                    </p>
                </div>
            </div>
        </div>

        @livewire('lokasi.create-lokasi')
    </div>
</x-app-layout>
