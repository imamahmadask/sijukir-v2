<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Dialog -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            @history-added.window="closeModal"
            role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal" @click.away="closeModal"
            class="w-full max-w-lg flex flex-col bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">

            <!-- Form -->
            <form wire:submit.prevent="addHistory" class="flex flex-col h-full">
                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-2.5">
                        <div class="p-2 rounded-xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                                Tambah History Klarifikasi
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Catat transaksi setoran/cicilan juru parkir</p>
                        </div>
                    </div>
                    <button type="button" @click="closeModal" class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Tanggal Setoran
                        </label>
                        <input wire:model="tanggal" type="date" name="tanggal"
                            class="form-input text-xs" />
                        @error('tanggal')
                            <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Jumlah Setor (Rp)
                        </label>
                        <input wire:model="jml_setor" type="number" name="jml_setor"
                            placeholder="Masukkan nominal setoran..."
                            class="form-input text-xs" />
                        @error('jml_setor')
                            <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Deskripsi Setoran
                        </label>
                        <input wire:model="deskripsi" type="text" name="deskripsi"
                            placeholder="Contoh: Cicilan ke-1 / Pelunasan SP"
                            class="form-input text-xs" />
                        @error('deskripsi')
                            <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Keterangan Lain (Opsional)
                        </label>
                        <input wire:model="keterangan" type="text" name="keterangan"
                            placeholder="Catatan tambahan bila ada..."
                            class="form-input text-xs" />
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end gap-2.5 px-6 py-4 bg-slate-50/80 dark:bg-slate-900/80 border-t border-slate-100 dark:border-slate-800">
                    <button @click="closeModal" aria-label="close" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        Simpan History
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
