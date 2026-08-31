<div>
    <div x-show="isModalOpen"
        x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Card -->
        <div x-show="isModalOpen"
            x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
            @transaksi-added.window="closeModal"
            @keydown.escape.window="closeModal" @click.away="closeModal"
            role="dialog" aria-modal="true"
            class="w-full max-w-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden max-h-[90vh] flex flex-col">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                            Tambah Transaksi Setor Tunai
                        </h3>
                        <p class="text-[11px] text-slate-400">
                            Pencatatan bukti kwitansi setoran tunai juru parkir
                        </p>
                    </div>
                </div>
                <button type="button" @click="closeModal"
                    class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body Form (Scrollable) -->
            <form wire:submit.prevent="addTransTunai" class="flex flex-col flex-1 overflow-hidden">
                <div class="flex-1 overflow-y-auto p-6 space-y-4 text-xs">
                    <!-- Tipe Transaksi: Migrasi vs Non-Migrasi -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Tipe Transaksi
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all {{ $type === 'Non-Migrasi' ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/30 text-blue-900 dark:text-blue-200' : 'border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
                                <input wire:model.live="type" type="radio" name="type" value="Non-Migrasi"
                                    class="text-blue-600 focus:ring-blue-500 border-slate-300" />
                                <div>
                                    <div class="font-semibold text-xs">Non-Migrasi (Reguler)</div>
                                    <div class="text-[10px] text-slate-400">Juru parkir tunai murni</div>
                                </div>
                            </label>

                            <label class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all {{ $type === 'Migrasi' ? 'border-blue-600 bg-blue-50/50 dark:bg-blue-950/30 text-blue-900 dark:text-blue-200' : 'border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
                                <input wire:model.live="type" type="radio" name="type" value="Migrasi"
                                    class="text-blue-600 focus:ring-blue-500 border-slate-300" />
                                <div>
                                    <div class="font-semibold text-xs">Migrasi (QRIS)</div>
                                    <div class="text-[10px] text-slate-400">Jukir beralih metode QRIS</div>
                                </div>
                            </label>
                        </div>
                        @error('type')
                            <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Pilih Juru Parkir -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Pilih Juru Parkir <span class="text-rose-500">*</span>
                        </label>
                        <select wire:model.live="selectedJukir" class="form-select text-xs">
                            <option value="0">-- Pilih Jukir --</option>
                            @if ($type == 'Non-Migrasi')
                                @foreach ($jukirs as $jukir)
                                    <option value="{{ $jukir->id }}">
                                        {{ $jukir->nama_jukir }} - ({{ $jukir->lokasi->titik_parkir ?? '-' }})
                                    </option>
                                @endforeach
                            @elseif($type == 'Migrasi')
                                @foreach ($jukirs as $jukir)
                                    <option value="{{ $jukir->id }}">
                                        {{ $jukir->merchant->merchant_name ?? '-' }} — {{ $jukir->nama_jukir }} ({{ $jukir->lokasi->titik_parkir ?? '-' }})
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        @error('selectedJukir')
                            <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Nomor Kwitansi & Tanggal Transaksi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Nomor Kwitansi <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="no_kwitansi" type="text" placeholder="Contoh: KWT-2026-001"
                                class="form-input text-xs font-mono-num uppercase" />
                            @error('no_kwitansi')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Tanggal Bayar / Setor <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="tgl_transaksi" type="date" class="form-input text-xs" />
                            @error('tgl_transaksi')
                                <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Informasi Tambahan untuk Tipe Migrasi -->
                    @if ($type == 'Migrasi')
                        <div class="p-3.5 rounded-xl border border-blue-200/80 dark:border-blue-900/40 bg-blue-50/40 dark:bg-blue-950/20 space-y-3">
                            <div class="text-[11px] font-bold uppercase text-blue-700 dark:text-blue-400">
                                Rincian Perjanjian Migrasi QRIS
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">
                                        Tanggal Perjanjian
                                    </label>
                                    <input wire:model="tgl_perjanjian" type="date" disabled
                                        class="form-input text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 cursor-not-allowed" />
                                </div>
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">
                                        Tanggal Terbit QR
                                    </label>
                                    <input wire:model="tgl_terbit_qr" type="date" disabled
                                        class="form-input text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 cursor-not-allowed" />
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">
                                        Jumlah Hari Kerja
                                    </label>
                                    <input wire:model="jml_hari_kerja" type="text" disabled
                                        class="form-input text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 cursor-not-allowed font-mono-num" />
                                </div>
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-500 dark:text-slate-400 mb-1">
                                        Potensi Harian
                                    </label>
                                    <div class="relative">
                                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 text-xs">Rp</span>
                                        <input wire:model="potensi_harian" type="number" disabled
                                            class="form-input pl-9 text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 cursor-not-allowed font-mono-num" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Nominal Bayar / Setor Tunai -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Nominal Setor Tunai (Rp) <span class="text-rose-500">*</span>
                            <span class="text-[11px] font-normal text-slate-400 ml-1">(Setor Tunai Kas Daerah 30%)</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-xs font-bold text-slate-400">Rp</span>
                            <input wire:model="jumlah_transaksi" type="number" placeholder="Contoh: 150000"
                                class="form-input pl-11 text-xs font-mono-num font-semibold text-slate-900 dark:text-white" />
                        </div>
                        <span class="text-[10px] text-slate-400 block mt-1">Masukkan nominal angka murni tanpa tanda titik (.) atau koma (,)</span>
                        @error('jumlah_transaksi')
                            <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Upload Dokumen Bukti Setor -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Dokumen / Bukti Setoran Bank <span class="text-slate-400 font-normal">(Maks. 2MB)</span>
                        </label>
                        <div x-data="{ isUploading: false, progress: 0 }"
                            x-on:livewire-upload-start="isUploading = true"
                            x-on:livewire-upload-finish="isUploading = false"
                            x-on:livewire-upload-error="isUploading = false"
                            x-on:livewire-upload-progress="progress = $event.detail.progress">
                            <input wire:model="dokumen" type="file"
                                class="block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />

                            <div x-show="isUploading" class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-1.5 mt-2 overflow-hidden">
                                <div class="bg-blue-600 h-1.5 rounded-full transition-all duration-300" :style="'width: ' + progress + '%'"></div>
                            </div>
                        </div>
                        <div wire:loading wire:target="dokumen" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Mengunggah dokumen bukti setor...</span>
                        </div>
                        @error('dokumen')
                            <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Keterangan Tambahan -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Keterangan Tambahan
                        </label>
                        <input wire:model="keterangan" type="text" placeholder="Catatan transaksi jika ada..."
                            class="form-input text-xs" />
                        @error('keterangan')
                            <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Modal Footer Actions -->
                <div class="flex items-center justify-end gap-2.5 px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                    <button type="button" @click="closeModal"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        <svg wire:loading wire:target="addTransTunai" class="w-3.5 h-3.5 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Simpan Transaksi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
