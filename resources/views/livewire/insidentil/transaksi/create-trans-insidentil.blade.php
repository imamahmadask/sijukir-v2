<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-950/50 backdrop-blur-xs">

        <!-- Modal Card -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            @transinsidentil-added.window="closeModal"
            role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-h-[90vh] flex flex-col bg-white dark:bg-slate-900 rounded-t-3xl sm:rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden sm:max-w-lg">

            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">
                        Tambah Transaksi Insidentil
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Catat bukti setoran / pembayaran retribusi parkir insidentil.
                    </p>
                </div>
                <button @click="closeModal" type="button"
                    class="p-1.5 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 rounded-lg transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body Form -->
            <form wire:submit.prevent="addTransInsidentil" class="flex flex-col flex-1 overflow-hidden">
                <div class="p-6 space-y-4 overflow-y-auto max-h-[calc(90vh-140px)]">
                    <!-- Waktu Transaksi -->
                    <div>
                        <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            Waktu Transaksi <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="tgl_transaksi" type="datetime-local"
                            class="form-input text-xs" />
                        @error('tgl_transaksi')
                            <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Trx ID -->
                    <div>
                        <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            ID Transaksi (Trx ID) <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="trx_id" type="text" placeholder="Contoh: TRX-2026-XXXX"
                            class="form-input text-xs font-mono-num" />
                        @error('trx_id')
                            <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Issuer / Bank / Channel -->
                    <div>
                        <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            Issuer / Metode / Bank <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="issuer" type="text" placeholder="Contoh: QRIS BPD DIY / Bank Mandiri / Tunai"
                            class="form-input text-xs" />
                        @error('issuer')
                            <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Nominal Jumlah -->
                    <div>
                        <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                            Nominal Setor (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="jumlah" type="number" placeholder="Contoh: 500000"
                            class="form-input text-xs font-mono-num font-bold text-emerald-600 dark:text-emerald-400" />
                        @error('jumlah')
                            <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-3.5 bg-slate-50/75 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2.5">
                    <button @click="closeModal" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:text-slate-800 dark:hover:text-white rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        <span>Simpan Transaksi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
