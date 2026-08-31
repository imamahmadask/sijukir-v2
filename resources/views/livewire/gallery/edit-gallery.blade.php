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
            @gallery-edited.window="closeModal" role="dialog" id="modal" aria-modal="true"
            @keydown.escape.window="closeModal" @click.away="closeModal"
            class="w-full max-w-lg max-h-[90vh] flex flex-col bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">

            <form wire:submit.prevent="editGallery" class="flex flex-col h-full">
                <input type="hidden" name="" wire:model="galleryId">
                <div class="p-6 overflow-y-auto">
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100 dark:border-slate-800">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 rounded-xl bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                                    Edit Data Galeri
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Perbarui informasi atau gambar dokumentasi</p>
                            </div>
                        </div>
                        <button type="button" @click="closeModal" class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Judul Kegiatan
                            </label>
                            <input wire:model="judul" type="text" name="judul" placeholder="Masukkan judul kegiatan..."
                                class="form-input text-xs" />
                            @error('judul')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Deskripsi Kegiatan
                            </label>
                            <textarea wire:model="deskripsi" name="deskripsi" rows="2.5" placeholder="Masukkan deskripsi..."
                                class="form-input text-xs resize-none"></textarea>
                            @error('deskripsi')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                    Kategori
                                </label>
                                <select wire:model="kategori" name="kategori" class="form-select text-xs">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Pembagian Aksesoris">Pembagian Aksesoris</option>
                                    <option value="Rapat & Kunjungan">Rapat & Kunjungan</option>
                                    <option value="Razia Jukir">Razia Jukir</option>
                                    <option value="Sosialisasi">Sosialisasi</option>
                                    <option value="SP & Tipiring">SP & Tipiring</option>
                                    <option value="Uji Petik">Uji Petik</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                @error('kategori')
                                    <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                    Tanggal Kegiatan
                                </label>
                                <input wire:model="tanggal" type="date" name="tanggal"
                                    class="form-input text-xs" />
                                @error('tanggal')
                                    <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Upload Gambar Baru (Opsional)
                            </label>
                            <input wire:model="gambars" type="file" name="gambars" multiple
                                class="form-input text-xs file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/50 dark:file:text-blue-300 cursor-pointer" />
                            <div wire:loading wire:target="gambars" class="text-xs text-blue-600 dark:text-blue-400 mt-1">
                                Mengunggah gambar...
                            </div>
                            @error('gambars.*')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        @if ($gambarsLama)
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Foto Terpasang Saat Ini</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($gambarsLama as $gambar)
                                        <div class="relative w-16 h-16 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700">
                                            <img class="object-cover w-full h-full"
                                                src="/storage/{{ $gambar }}" alt="Foto Kegiatan">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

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
