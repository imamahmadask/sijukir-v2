<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50">

        <!-- Modal Dialog -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @jukpem-added.window="closeModal"
            wire:ignore.self role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-w-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl overflow-hidden flex flex-col max-h-[92vh]">
            
            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-600 dark:text-purple-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white leading-tight">
                            Tambah Juru Parkir Pembantu
                        </h3>
                        <p class="text-[11px] text-gray-400">Daftarkan personel pembantu juru parkir resmi</p>
                    </div>
                </div>
                <button type="button" @click="closeModal"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 dark:hover:text-gray-200 dark:hover:bg-gray-700 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <form wire:submit.prevent="addJukpem" class="flex flex-col flex-1 overflow-hidden">
                <div class="p-5 sm:p-6 overflow-y-auto space-y-4 text-xs">
                    <div>
                        <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="nama" type="text" name="nama" placeholder="Masukkan nama lengkap jukir pembantu"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                        @error('nama')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                            NIK (Nomor Induk Kependudukan) <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="nik" type="text" name="nik" placeholder="16 digit NIK KTP"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                        @error('nik')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                            Jenis Kelamin <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex items-center gap-6 mt-1">
                            <label class="inline-flex items-center gap-2 cursor-pointer text-gray-700 dark:text-gray-300">
                                <input wire:model="jenis_kelamin" type="radio" name="jenis_kelamin" value="Laki-Laki"
                                    class="text-purple-600 focus:border-purple-400 focus:shadow-outline-purple rounded-full dark:bg-gray-700 dark:border-gray-600" />
                                <span>Laki-Laki</span>
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-gray-700 dark:text-gray-300">
                                <input wire:model="jenis_kelamin" type="radio" name="jenis_kelamin" value="Perempuan"
                                    class="text-purple-600 focus:border-purple-400 focus:shadow-outline-purple rounded-full dark:bg-gray-700 dark:border-gray-600" />
                                <span>Perempuan</span>
                            </label>
                        </div>
                        @error('jenis_kelamin')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                Tempat Lahir
                            </label>
                            <input wire:model="tempat_lahir" type="text" name="tempat_lahir" placeholder="Kota/Kabupaten Lahir"
                                class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                            @error('tempat_lahir')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                Tanggal Lahir
                            </label>
                            <input wire:model="tgl_lahir" type="date" name="tgl_lahir"
                                class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                            @error('tgl_lahir')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                            Alamat Domisili
                        </label>
                        <input wire:model="alamat" type="text" name="alamat" placeholder="Jalan, RT/RW, No. Rumah"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                        @error('alamat')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                Kelurahan
                            </label>
                            <input wire:model="kel_alamat" type="text" name="kel_alamat" placeholder="Kelurahan"
                                class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                            @error('kel_alamat')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                Kecamatan
                            </label>
                            <input wire:model="kec_alamat" type="text" name="kec_alamat" placeholder="Kecamatan"
                                class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                            @error('kec_alamat')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                Kota / Kab
                            </label>
                            <input wire:model="kab_kota_alamat" type="text" name="kab_kota_alamat" placeholder="Kota/Kab"
                                class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                            @error('kab_kota_alamat')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                Nomor Telepon / WA
                            </label>
                            <input wire:model="telepon" type="text" name="telepon" placeholder="08xxxxxxxxxx"
                                class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                            @error('telepon')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                Agama
                            </label>
                            <select name="agama" wire:model="agama"
                                class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all">
                                <option value="">-- Pilih Agama --</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Budha">Budha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                            @error('agama')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                            Foto Jukir Pembantu <span class="text-gray-400 font-normal">(Maks. 2MB)</span>
                        </label>
                        <input wire:model="foto" type="file" name="foto"
                            class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-purple-900/50 dark:file:text-purple-200 border border-gray-200 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 p-1" />
                        <div wire:loading wire:target="foto" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1 font-medium">Mengunggah file foto...</div>
                        @error('foto')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                        @if ($foto && $foto->extension() != 'pdf')
                            <div class="mt-2.5 p-2 rounded-lg border border-gray-200 dark:border-gray-600 inline-block bg-gray-50 dark:bg-gray-700">
                                <span class="block text-[10px] font-semibold text-gray-400 mb-1">Preview Foto</span>
                                <img src="{{ $foto->temporaryUrl() }}" class="h-24 w-24 object-cover rounded-lg">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-3 px-5 py-3.5 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 shrink-0">
                    <button @click="closeModal" type="button"
                        class="px-3.5 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 rounded-lg transition-all cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:shadow-outline-purple rounded-lg shadow-xs transition-all cursor-pointer">
                        Simpan Jukir Pembantu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
