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
            @klarifikasi-edited.window="closeModal" @keydown.escape.window="closeModal"
            class="w-full max-w-2xl max-h-[90vh] flex flex-col bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden"
            role="dialog" id="modal" aria-modal="true">

            <!-- Modal Form -->
            <form wire:submit.prevent="editKlarifikasi" class="flex flex-col h-full">
                <input type="hidden" name="" wire:model="klarifikasiId">

                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-2.5">
                        <div class="p-2 rounded-xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                                Edit Surat Klarifikasi
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Perbarui data komitmen pembayaran kurang setor</p>
                        </div>
                    </div>
                    <button type="button" @click="closeModal" class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Scrollable Body -->
                <div class="p-6 overflow-y-auto space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Tanggal Klarifikasi
                            </label>
                            <input wire:model="tgl_klarifikasi" type="date" name="tgl_klarifikasi"
                                class="form-input text-xs" />
                            @error('tgl_klarifikasi')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Tipe Surat
                            </label>
                            <select name="tipe" wire:model="tipe" disabled
                                class="form-select text-xs bg-slate-50 dark:bg-slate-800/60 cursor-not-allowed">
                                <option>-- Pilih Tipe --</option>
                                <option value="Surat Kurang Setor">Surat Kurang Setor</option>
                                <option value="SP 1">SP 1</option>
                                <option value="SP 2">SP 2</option>
                                <option value="Surat Panggilan">Surat Panggilan</option>
                            </select>
                            @error('tipe')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                No. Surat
                            </label>
                            <input wire:model="no_surat" type="text" name="no_surat" disabled
                                class="form-input text-xs bg-slate-50 dark:bg-slate-800/60 cursor-not-allowed" />
                            @error('no_surat')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Juru Parkir
                            </label>
                            <input wire:model="selectedJukir" type="text" name="selectedJukir" disabled
                                class="form-input text-xs bg-slate-50 dark:bg-slate-800/60 cursor-not-allowed" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($riwayat as $index => $data)
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                    Kurang Setor {{ $data['tahun'] }} (Rp)
                                </label>
                                <input wire:model="riwayat.{{ $index }}.jumlah" type="number"
                                    name="riwayat.{{ $index }}.jumlah"
                                    class="form-input text-xs" />
                                @error('kurang_setor')
                                    <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Kompensasi (Rp)
                            </label>
                            <input wire:model="kompensasi" type="number" name="kompensasi"
                                placeholder="Masukkan nominal kompensasi jika ada..."
                                class="form-input text-xs" />
                            @error('kompensasi')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Total Kurang Setor (Rp)
                            </label>
                            <input wire:model="jml_kurang_setor" type="number" name="jml_kurang_setor"
                                class="form-input text-xs" />
                            @error('jml_kurang_setor')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Metode Pembayaran
                            </label>
                            <select name="cara_bayar" wire:model="cara_bayar" class="form-select text-xs">
                                <option>-- Pilih Cara Bayar --</option>
                                <option value="Cicil">Cicil</option>
                                <option value="Lunas">Lunas</option>
                                <option value="Nihil">Nihil</option>
                            </select>
                            @error('cara_bayar')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Batas Akhir Setor
                            </label>
                            <input wire:model="batas_setor" type="date" name="batas_setor"
                                class="form-input text-xs" />
                            @error('batas_setor')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    @if ($cara_bayar == 'Cicil')
                        <div wire:key="edit-klarifikasi-cicilan-wrapper" class="p-4 rounded-xl border border-blue-200/80 dark:border-blue-900/60 bg-blue-50/40 dark:bg-blue-950/20 space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                    Banyak Cicilan (2-3 kali)
                                </label>
                                <input wire:model="banyak_cicilan" type="number" name="banyak_cicilan"
                                    min="2" max="3" placeholder="Contoh: 2 atau 3"
                                    class="form-input text-xs" />
                                @error('banyak_cicilan')
                                    <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            @if ($banyak_cicilan > 0)
                                @if ($cicilan)
                                    @foreach ($cicilan as $index => $data)
                                        <div wire:key="edit-klarifikasi-cicilan-item-{{ $index }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-blue-200/50 dark:border-blue-900/40">
                                            <div>
                                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    Tanggal Cicilan {{ $index + 1 }}
                                                </label>
                                                <input wire:model="cicilan.{{ $index }}.tanggal"
                                                    type="date" name="cicilan.{{ $index }}.tanggal"
                                                    class="form-input text-xs" />
                                            </div>

                                            <div>
                                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    Jumlah Cicilan {{ $index + 1 }} (Rp)
                                                </label>
                                                <input wire:model="cicilan.{{ $index }}.jumlah"
                                                    type="number" name="cicilan.{{ $index }}.jumlah"
                                                    placeholder="Nominal cicilan..."
                                                    class="form-input text-xs" />
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    @for ($i = 1; $i <= $banyak_cicilan; $i++)
                                        <div wire:key="edit-klarifikasi-cicilan-new-{{ $i }}" class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-blue-200/50 dark:border-blue-900/40">
                                            <div>
                                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    Tanggal Cicilan {{ $i }}
                                                </label>
                                                <input wire:model="tgl_cicilan_{{ $i }}"
                                                    type="date" name="tgl_cicilan_{{ $i }}"
                                                    class="form-input text-xs" />
                                            </div>

                                            <div>
                                                <label class="block text-xs font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    Jumlah Cicilan {{ $i }} (Rp)
                                                </label>
                                                <input wire:model="jml_cicilan_{{ $i }}"
                                                    type="number" name="jml_cicilan_{{ $i }}"
                                                    placeholder="Nominal cicilan..."
                                                    class="form-input text-xs" />
                                            </div>
                                        </div>
                                    @endfor
                                @endif
                            @endif
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Keterangan Tambahan
                        </label>
                        <textarea class="form-textarea text-xs resize-none"
                            name="ket" wire:model="ket" rows="3" placeholder="Tambahkan catatan khusus bila ada..."></textarea>
                        @error('ket')
                            <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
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
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
