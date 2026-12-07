<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-gray-950/50 backdrop-blur-xs">

        <!-- Modal Card -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-h-[90vh] flex flex-col bg-white dark:bg-gray-800 rounded-t-3xl sm:rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden sm:max-w-xl">

            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-gray-800 dark:text-white">
                        Detail Parkir Berlangganan
                    </h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        Rincian data kwitansi dan perizinan parkir berlangganan.
                    </p>
                </div>
                <button @click="closeModal" type="button"
                    class="p-1.5 text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 rounded-lg transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body Details -->
            <div class="p-6 space-y-4 overflow-y-auto max-h-[calc(90vh-140px)]">
                <!-- Info Box Kwitansi & Nominal -->
                <div class="p-4 rounded-lg bg-blue-50/60 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/50 flex items-center justify-between">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600 dark:text-blue-400">Nomor Kwitansi</span>
                        <div class="text-base font-bold font-mono-num text-gray-800 dark:text-white mt-0.5">
                            {{ $this->nomor ?? '-' }}
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Tgl: {{ $this->tgl_dikeluarkan ? date('d-m-Y', strtotime($this->tgl_dikeluarkan)) : '-' }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Nominal Setor</span>
                        <div class="text-xl font-bold font-mono-num text-emerald-600 dark:text-emerald-400 mt-0.5">
                            Rp {{ number_format($this->jumlah ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <!-- Grid Data -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="p-3 bg-gray-50 dark:bg-gray-700/60 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Nama Pemilik</span>
                        <p class="text-sm font-semibold text-gray-800 dark:text-white mt-1">{{ $this->nama ?? '-' }}</p>
                    </div>

                    <div class="p-3 bg-gray-50 dark:bg-gray-700/60 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Nomor Polisi</span>
                        <p class="text-sm font-bold font-mono-num text-blue-600 dark:text-blue-400 mt-1 uppercase">{{ $this->no_pol ?? '-' }}</p>
                    </div>

                    <div class="p-3 bg-gray-50 dark:bg-gray-700/60 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Jenis Kendaraan</span>
                        <p class="font-semibold text-gray-700 dark:text-gray-200 mt-1">{{ $this->jenis ?? '-' }}</p>
                    </div>

                    <div class="p-3 bg-gray-50 dark:bg-gray-700/60 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Status Permohonan</span>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                {{ $this->status ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="sm:col-span-2 p-3 bg-gray-50 dark:bg-gray-700/60 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Alamat Lengkap</span>
                        <p class="font-medium text-gray-700 dark:text-gray-200 mt-1">{{ $this->alamat ?: '-' }}</p>
                    </div>

                    <div class="sm:col-span-2 p-3 bg-gray-50 dark:bg-gray-700/60 border border-gray-200 dark:border-gray-700 rounded-lg">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Masa Berlaku ({{ $this->masa_berlaku ?? '-' }} Bulan)</span>
                        <div class="flex items-center gap-2 font-mono-num font-semibold text-gray-800 dark:text-white mt-1">
                            <span>{{ $this->awal_berlaku ? date('d M Y', strtotime($this->awal_berlaku)) : '-' }}</span>
                            <span class="text-gray-400">&rarr;</span>
                            <span>{{ $this->akhir_berlaku ? date('d M Y', strtotime($this->akhir_berlaku)) : '-' }}</span>
                        </div>
                    </div>

                    @if ($this->keterangan)
                        <div class="sm:col-span-2 p-3 bg-gray-50 dark:bg-gray-700/60 border border-gray-200 dark:border-gray-700 rounded-lg">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Keterangan Tambahan</span>
                            <p class="font-medium text-gray-700 dark:text-gray-300 mt-1 italic">{{ $this->keterangan }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3.5 bg-gray-50 dark:bg-gray-700/60 border-t border-gray-200 dark:border-gray-700 flex items-center justify-end">
                <button @click="closeModal" type="button"
                    class="px-4 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:text-gray-700 dark:hover:text-white rounded-lg border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
