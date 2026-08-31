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
            @berlangganan-edited.window="closeModal"
            role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-h-[90vh] flex flex-col bg-white dark:bg-slate-900 rounded-t-3xl sm:rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden sm:max-w-2xl">

            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">
                        Ubah Data Parkir Berlangganan
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Perbarui informasi kwitansi atau masa berlaku retribusi parkir berlangganan.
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
            <form wire:submit.prevent="editBerlangganan" class="flex flex-col flex-1 overflow-hidden">
                <input type="hidden" wire:model="berlanggananId">
                <div class="p-6 space-y-4 overflow-y-auto max-h-[calc(90vh-140px)]">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Tanggal Kwitansi -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Tanggal Kwitansi <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="tgl_dikeluarkan" type="date"
                                class="form-input text-xs" />
                            @error('tgl_dikeluarkan')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- No Kwitansi -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Nomor Kwitansi <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="nomor" type="text" placeholder="No. Kwitansi"
                                class="form-input text-xs" />
                            @error('nomor')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Jenis Kendaraan -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Jenis Kendaraan <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="jenis" class="form-select text-xs">
                                <option value="0">-- Pilih Jenis Kendaraan --</option>
                                <option value="Mobil">Mobil</option>
                                <option value="Truk">Truk</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            @error('jenis')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Nominal Pembayaran -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Nominal Pembayaran (Rp) <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="jumlah" type="number" placeholder="Nominal Rp"
                                class="form-input text-xs font-mono-num" />
                            @error('jumlah')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Nama Pemilik -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Nama Pemilik / Wajib Retribusi <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="nama" type="text" placeholder="Nama lengkap pemilik"
                                class="form-input text-xs" />
                            @error('nama')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Nomor Polisi -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Nomor Polisi <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="no_pol" type="text" placeholder="Contoh: AB 1234 CD"
                                class="form-input text-xs uppercase" />
                            @error('no_pol')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="sm:col-span-2">
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Alamat Pemilik
                            </label>
                            <input wire:model="alamat" type="text" placeholder="Alamat domisili atau instansi"
                                class="form-input text-xs" />
                            @error('alamat')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Status Permohonan -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Status Permohonan
                            </label>
                            <select wire:model="status" class="form-select text-xs">
                                <option value="0">-- Pilih Status --</option>
                                <option value="Berkala">Berkala</option>
                                <option value="Numpang Uji">Numpang Uji</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            @error('status')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Masa Berlaku (Bulan) -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Masa Berlaku (Bulan) <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="masa_berlaku" type="number" placeholder="Contoh: 12"
                                class="form-input text-xs font-mono-num" />
                            @error('masa_berlaku')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tanggal Awal Berlaku -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Tanggal Awal Berlaku <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="awal_berlaku" type="date"
                                class="form-input text-xs" />
                            @error('awal_berlaku')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tanggal Akhir Berlaku -->
                        <div>
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Tanggal Akhir Berlaku
                            </label>
                            <input wire:model="akhir_berlaku" type="date" disabled
                                class="form-input text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 cursor-not-allowed" />
                            @error('akhir_berlaku')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Keterangan Tambahan -->
                        <div class="sm:col-span-2">
                            <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                Keterangan Tambahan
                            </label>
                            <input wire:model="keterangan" type="text" placeholder="Catatan opsional..."
                                class="form-input text-xs" />
                            @error('keterangan')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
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
                        <span>Perbarui Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
