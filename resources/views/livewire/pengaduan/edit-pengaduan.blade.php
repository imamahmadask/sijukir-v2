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
            @click.away="closeModal" @pengaduan-edited.window="closeModal" @keydown.escape="closeModal"
            class="w-full max-w-xl bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden"
            role="dialog" id="modal">

            <form wire:submit.prevent="editPengaduan">
                <input type="hidden" name="" wire:model="pengaduanId">
                <div class="p-6">
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100 dark:border-slate-800">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 rounded-xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                                    Tindak Lanjut Pengaduan
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Update status proses dan beri saran/catatan</p>
                            </div>
                        </div>
                        <button type="button" @click="closeModal" class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Summary Info Box -->
                    <div class="p-3.5 bg-slate-50/80 dark:bg-slate-800/40 rounded-xl border border-slate-200/80 dark:border-slate-800 space-y-2 text-xs mb-4">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Tgl Lapor:</span>
                            <span class="font-medium text-slate-700 dark:text-slate-300 font-mono">{{ date('d M Y', strtotime($this->tgl_pengaduan)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Pelapor:</span>
                            <span class="font-semibold text-slate-900 dark:text-white">{{ $this->nama }} ({{ $this->telepon }})</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Titik / Lokasi:</span>
                            <span class="font-medium text-slate-700 dark:text-slate-300">{{ $this->titik }} - {{ $this->lokasi }}</span>
                        </div>
                        <div class="pt-2 border-t border-slate-200/60 dark:border-slate-700/60">
                            <span class="text-slate-400 block mb-1">Isi Laporan:</span>
                            <p class="text-slate-700 dark:text-slate-300 italic bg-white dark:bg-slate-900 p-2.5 rounded-lg border border-slate-200/60 dark:border-slate-800 leading-relaxed">
                                "{{ $this->pesan }}"
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Status Penanganan
                            </label>
                            <select name="status" wire:model="status"
                                @if ($this->status == 'Selesai Diproses') disabled @endif
                                class="form-select text-xs">
                                <option value="Belum Diproses">Belum Diproses</option>
                                <option value="Sedang Diproses">Sedang Diproses</option>
                                <option value="Selesai Diproses">Selesai Diproses</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Saran & Tindak Lanjut Petugas
                            </label>
                            <textarea name="saran" wire:model="saran" rows="3" placeholder="Tuliskan catatan tindak lanjut..."
                                class="form-input text-xs resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 px-6 py-4 bg-slate-50/80 dark:bg-slate-900/80 border-t border-slate-100 dark:border-slate-800">
                    <button @click="closeModal" aria-label="close" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        Simpan Tindak Lanjut
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
