<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Dialog -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @merchant-added.window="closeModal"
            role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal" @click.away="closeModal"
            class="w-full max-w-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                            Tambah Merchant QRIS
                        </h3>
                        <p class="text-[11px] text-slate-400">Pendaftaran akun merchant transaksi non-tunai</p>
                    </div>
                </div>
                <button type="button" @click="closeModal"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:text-slate-200 dark:hover:bg-slate-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <form wire:submit.prevent="addMerchant" class="flex flex-col flex-1 overflow-hidden">
                <div class="p-5 overflow-y-auto space-y-4 text-xs">
                    <!-- ID Merchant & NMID -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                ID Merchant <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="merchant_id" type="text" placeholder="Contoh: 10000000000000000"
                                class="form-input text-xs font-mono-num" />
                            @error('merchant_id')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                NMID <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="nmid" type="text" placeholder="Contoh: ID1020000000000"
                                class="form-input text-xs font-mono-num" />
                            @error('nmid')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Merchant Name -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Nama Merchant <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="merchant_name" type="text" placeholder="Masukkan nama merchant resmi..."
                            class="form-input text-xs" />
                        @error('merchant_name')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <!-- Tanggal Terdaftar & No Rekening -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Tanggal Terdaftar <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="tgl_terdaftar" type="date" class="form-input text-xs" />
                            @error('tgl_terdaftar')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Nomor Rekening <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="no_rekening" type="text" placeholder="Nomor rekening penampungan..."
                                class="form-input text-xs font-mono-num" />
                            @error('no_rekening')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Vendor & Area -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Vendor Mitra <span class="text-rose-500">*</span>
                            </label>
                            <select name="vendor" wire:model="vendor" class="form-select text-xs">
                                <option value="">-- Pilih Vendor --</option>
                                <option value="BNTBS">Bank NTB Syariah</option>
                            </select>
                            @error('vendor')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Wilayah / Kecamatan <span class="text-rose-500">*</span>
                            </label>
                            <select name="area" wire:model="area" class="form-select text-xs">
                                <option value="">-- Pilih Wilayah --</option>
                                @foreach ($this->areas as $area)
                                    <option value="{{ $area->id }}">{{ $area->Kecamatan }}</option>
                                @endforeach
                            </select>
                            @error('area')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <!-- File QRIS PDF/Image -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1">
                            Berkas QRIS <span class="text-[11px] font-normal text-slate-400">(PDF / Gambar, Maks. 2MB)</span>
                        </label>
                        <input wire:model="qris" type="file"
                            class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />
                        <div wire:loading wire:target="qris" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah berkas...</div>
                        @error('qris')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-2.5 px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                    <button @click="closeModal" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        <svg wire:loading wire:target="addMerchant" class="w-3.5 h-3.5 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Simpan Merchant</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
