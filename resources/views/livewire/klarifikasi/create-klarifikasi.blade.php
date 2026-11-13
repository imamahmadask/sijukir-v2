<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Dialog -->
        <div wire:ignore:self x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @klarifikasi-added.window="closeModal" role="dialog" id="modal" aria-modal="true"
            @keydown.escape.window="closeModal; $wire.$dispatch('closeModal')"
            class="w-full max-w-3xl max-h-[92vh] flex flex-col bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">

            <!-- Modal Form -->
            <form wire:submit.prevent="addKlarifikasi" class="flex flex-col flex-1 overflow-hidden">
                <!-- Modal Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                                Tambah Surat Klarifikasi
                            </h3>
                            <p class="text-[11px] text-slate-400">Entri komitmen pembayaran dan klarifikasi kurang setor juru parkir</p>
                        </div>
                    </div>
                    <button type="button" @click="closeModal; $wire.$dispatch('closeModal')"
                        class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:text-slate-200 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Modal Body Scrollable -->
                <div class="p-6 overflow-y-auto space-y-4 text-xs">
                    <!-- SP Details Bar -->
                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                Juru Parkir
                            </label>
                            <input type="text" value="{{ $nama_jukir }}" readonly
                                class="form-input text-xs bg-white dark:bg-slate-900 font-semibold text-slate-800 dark:text-slate-100 cursor-not-allowed" />
                            <input type="hidden" wire:model="selectedJukir" />
                            @error('selectedJukir')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                No. Surat Rujukan SP
                            </label>
                            <input wire:model="no_surat" type="text" readonly
                                class="form-input text-xs bg-white dark:bg-slate-900 font-mono text-slate-700 dark:text-slate-300 cursor-not-allowed" />
                            @error('no_surat')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Row: Tanggal Klarifikasi & Tipe Surat -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Tanggal Klarifikasi <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="tgl_klarifikasi" type="date" class="form-input text-xs" />
                            @error('tgl_klarifikasi')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Tipe Surat <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="tipe" class="form-select text-xs">
                                <option value="Surat Kurang Setor">Surat Kurang Setor</option>
                                <option value="SP 1">SP 1</option>
                                <option value="SP 2">SP 2</option>
                                <option value="Surat Panggilan">Surat Panggilan</option>
                                <option value="Surat Pemberhentian">Surat Pemberhentian</option>
                            </select>
                            @error('tipe')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Breakdown Kurang Setor Per Tahun -->
                    <div class="p-3.5 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/40 dark:bg-slate-800/20 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400">
                                📊 Rincian Kurang Setor Per Tahun (Rp)
                            </span>
                            <span class="text-[10px] text-slate-400">Otomatis terisi dari histori</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                            @foreach ($tahun as $th)
                                <div>
                                    <label class="block text-[10px] font-semibold text-slate-500 dark:text-slate-400 mb-1">
                                        Tahun {{ $th }}
                                    </label>
                                    <input type="number" wire:model.live.debounce.300ms="kurang_setor_{{ $th }}" min="0"
                                        class="form-input text-xs font-mono-num text-right" placeholder="0" />
                                    @error('kurang_setor_'.$th)
                                        <span class="text-[10px] text-rose-500 mt-0.5 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Nominal Kurang Setor & Kompensasi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Kompensasi / Potongan (Rp)
                            </label>
                            <input wire:model.live.debounce.300ms="kompensasi" type="number" min="0"
                                placeholder="0 jika tidak ada kompensasi" class="form-input text-xs font-mono-num" />
                            @error('kompensasi')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Total Kurang Setor Akhir (Rp) <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="jml_kurang_setor" type="number" min="0"
                                placeholder="Total kekurangan yang harus disetor..." class="form-input text-xs font-bold font-mono-num text-rose-600 dark:text-rose-400" />
                            @error('jml_kurang_setor')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Metode Pembayaran & Batas Akhir -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Metode Pembayaran <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model.live="cara_bayar" class="form-select text-xs">
                                <option value="Lunas">Lunas (Langsung Diselesaikan)</option>
                                <option value="Cicil">Cicil (Bertahap)</option>
                                <option value="Nihil">Nihil (Tidak Ada Tunggakan)</option>
                            </select>
                            @error('cara_bayar')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Batas Akhir Setor <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="batas_setor" type="date" class="form-input text-xs" />
                            @error('batas_setor')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Bagian Cicilan jika Cara Bayar = Cicil -->
                    @if ($cara_bayar === 'Cicil')
                        <div wire:key="klarifikasi-cicilan-wrapper" class="p-4 rounded-xl border border-blue-200/80 dark:border-blue-900/60 bg-blue-50/40 dark:bg-blue-950/20 space-y-4">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    Skema Pembayaran Cicilan
                                </label>
                                <div class="flex items-center gap-2">
                                    <span class="text-[11px] text-slate-500 dark:text-slate-400">Banyak Kali:</span>
                                    <select wire:model.live="banyak_cicilan" class="form-select text-xs py-1 px-2.5">
                                        <option value="2">2 Kali Cicilan</option>
                                        <option value="3">3 Kali Cicilan</option>
                                    </select>
                                </div>
                            </div>
                            @error('banyak_cicilan')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror

                            @for ($i = 1; $i <= (int) $banyak_cicilan; $i++)
                                <div wire:key="klarifikasi-cicilan-row-{{ $i }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-blue-200/50 dark:border-blue-900/40">
                                    <div>
                                        <label class="block text-[11px] font-medium text-slate-700 dark:text-slate-300 mb-1">
                                            Jatuh Tempo Cicilan Ke-{{ $i }}
                                        </label>
                                        <input wire:model="tgl_cicilan_{{ $i }}" type="date" class="form-input text-xs" />
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-medium text-slate-700 dark:text-slate-300 mb-1">
                                            Nominal Cicilan Ke-{{ $i }} (Rp)
                                        </label>
                                        <input wire:model="jml_cicilan_{{ $i }}" type="number" min="0"
                                            placeholder="Nominal cicilan..." class="form-input text-xs font-mono-num" />
                                    </div>
                                </div>
                            @endfor
                        </div>
                    @endif

                    <!-- Keterangan Tambahan -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Keterangan Tambahan / Catatan Berita Acara
                        </label>
                        <textarea class="form-textarea text-xs resize-none"
                            wire:model="ket" rows="3"
                            placeholder="Contoh: Kurang setor akan dicicil per bulan oleh jukir pengganti a.n ..."></textarea>
                        @error('ket')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-2.5 px-6 py-4 bg-slate-50/80 dark:bg-slate-900/80 border-t border-slate-100 dark:border-slate-800 shrink-0">
                    <button @click="closeModal; $wire.$dispatch('closeModal')" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 disabled:opacity-50 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        <svg wire:loading wire:target="addKlarifikasi" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Simpan Klarifikasi</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
