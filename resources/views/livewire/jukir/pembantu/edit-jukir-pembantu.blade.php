<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Dialog -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @jukpem-edited.window="closeModal"
            wire:ignore.self role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal"
            @click.away="closeModal"
            class="w-full max-w-xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[92vh]">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                            Edit Juru Parkir Pembantu
                        </h3>
                        <p class="text-[11px] text-slate-400">Perbarui informasi data diri dan status jukir pembantu</p>
                    </div>
                </div>
                <button type="button" @click="closeModal"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:text-slate-200 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <form wire:submit.prevent="editJukpem" class="flex flex-col flex-1 overflow-hidden">
                <input type="hidden" name="" wire:model="jukpemId">
                <div class="p-5 sm:p-6 overflow-y-auto space-y-4 text-xs">
                    <div>
                        <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="nama" type="text" name="nama" placeholder="Nama Jukir Pembantu"
                            class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                        @error('nama')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                            NIK (Nomor Induk Kependudukan) <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="nik" type="text" name="nik" placeholder="Masukkan NIK Jukir"
                            class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                        @error('nik')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div>
                        <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                            Jenis Kelamin <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex items-center gap-6 mt-1">
                            <label class="inline-flex items-center gap-2 cursor-pointer text-slate-700 dark:text-slate-300">
                                <input wire:model="jenis_kelamin" type="radio" name="jenis_kelamin" value="Laki-Laki"
                                    class="text-blue-600 focus:ring-blue-500 rounded-full dark:bg-slate-800 dark:border-slate-700" />
                                <span>Laki-Laki</span>
                            </label>
                            <label class="inline-flex items-center gap-2 cursor-pointer text-slate-700 dark:text-slate-300">
                                <input wire:model="jenis_kelamin" type="radio" name="jenis_kelamin" value="Perempuan"
                                    class="text-blue-600 focus:ring-blue-500 rounded-full dark:bg-slate-800 dark:border-slate-700" />
                                <span>Perempuan</span>
                            </label>
                        </div>
                        @error('jenis_kelamin')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Tempat Lahir
                            </label>
                            <input wire:model="tempat_lahir" type="text" name="tempat_lahir" placeholder="Kota/Kabupaten Lahir"
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                            @error('tempat_lahir')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Tanggal Lahir
                            </label>
                            <input wire:model="tgl_lahir" type="date" name="tgl_lahir"
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                            @error('tgl_lahir')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                            Alamat Domisili
                        </label>
                        <input wire:model="alamat" type="text" name="alamat" placeholder="Jalan, RT/RW, No. Rumah"
                            class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                        @error('alamat')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Kelurahan
                            </label>
                            <input wire:model="kel_alamat" type="text" name="kel_alamat" placeholder="Kelurahan"
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                            @error('kel_alamat')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Kecamatan
                            </label>
                            <input wire:model="kec_alamat" type="text" name="kec_alamat" placeholder="Kecamatan"
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                            @error('kec_alamat')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Kota / Kab
                            </label>
                            <input wire:model="kab_kota_alamat" type="text" name="kab_kota_alamat" placeholder="Kota/Kab"
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                            @error('kab_kota_alamat')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Nomor Telepon / WA
                            </label>
                            <input wire:model="telepon" type="text" name="telepon" placeholder="08xxxxxxxxxx"
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                            @error('telepon')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Agama
                            </label>
                            <select name="agama" wire:model="agama"
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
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

                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Status Keaktifan
                            </label>
                            <select name="status" wire:model="status"
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                                <option value="">-- Pilih Status --</option>
                                <option value="1">Aktif</option>
                                <option value="0">Non-Aktif</option>
                            </select>
                            @error('status')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                            Foto Jukir Pembantu <span class="text-slate-400 font-normal">(Maks. 2MB)</span>
                        </label>
                        <input wire:model="foto" type="file" name="foto"
                            class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/50 dark:file:text-blue-300 border border-slate-200 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 p-1" />
                        <div wire:loading wire:target="foto" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1 font-medium">Mengunggah file foto...</div>
                        @error('foto')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                        @if ($foto)
                            @if ($foto->extension() != 'pdf')
                                <div class="mt-2.5 p-2 rounded-xl border border-slate-200 dark:border-slate-700 inline-block bg-slate-50 dark:bg-slate-800/50">
                                    <span class="block text-[10px] font-semibold text-slate-400 mb-1">Preview Foto Baru</span>
                                    <img src="{{ $foto->temporaryUrl() }}" class="h-24 w-24 object-cover rounded-lg">
                                </div>
                            @endif
                        @elseif ($foto_asli)
                            <div class="mt-2.5 p-2 rounded-xl border border-slate-200 dark:border-slate-700 inline-block bg-slate-50 dark:bg-slate-800/50">
                                <span class="block text-[10px] font-semibold text-slate-400 mb-1">Foto Saat Ini</span>
                                <img src="/storage/{{ $foto_asli }}" class="h-24 w-24 object-cover rounded-lg">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-3 px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                    <button @click="closeModal" type="button"
                        class="px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200/80 hover:bg-slate-50 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-200 rounded-xl transition-all cursor-pointer">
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
