<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0 bg-black/50">

        <!-- Modal Dialog -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            @gallery-added.window="closeModal" role="dialog" id="modal" aria-modal="true"
            @keydown.escape.window="closeModal"
            class="w-full max-w-lg bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">
            
            <form wire:submit.prevent="addGallery">
                <div class="p-6">
                    <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 rounded-lg bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                                    Tambah Galeri Baru
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Upload dokumentasi kegiatan lapangan</p>
                            </div>
                        </div>
                        <button type="button" @click="closeModal" class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                Judul Kegiatan
                            </label>
                            <input wire:model="judul" type="text" name="judul" placeholder="Contoh: Pembagian Rompi Jukir Kec. Klojen..."
                                class="form-input text-xs" />
                            @error('judul')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                Deskripsi Kegiatan
                            </label>
                            <textarea wire:model="deskripsi" name="deskripsi" rows="2.5" placeholder="Keterangan singkat kegiatan..."
                                class="form-input text-xs resize-none"></textarea>
                            @error('deskripsi')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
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
                                <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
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
                            <label class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                Upload Foto Dokumentasi
                            </label>
                            <input wire:model="gambars" type="file" name="gambars" multiple
                                class="form-input text-xs file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-purple-900/50 dark:file:text-purple-200 cursor-pointer" />
                            <div wire:loading wire:target="gambars" class="text-xs text-blue-600 dark:text-blue-400 mt-1">
                                Mengunggah gambar...
                            </div>
                            @error('gambars.*')
                                <span class="text-xs text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 px-6 py-4 bg-gray-50 dark:bg-gray-800/80 border-t border-gray-200 dark:border-gray-700">
                    <button @click="closeModal" aria-label="close" type="button"
                        class="px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-all cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:shadow-outline-purple rounded-lg shadow-xs transition-all cursor-pointer">
                        Simpan Galeri
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
