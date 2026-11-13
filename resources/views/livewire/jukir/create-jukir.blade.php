<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Dialog -->
        <div wire:ignore:self x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @jukir-added.window="closeModal" role="dialog"
            id="addJukir" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-w-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[92vh]">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.765Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                            Tambah Data Juru Parkir
                        </h3>
                        <p class="text-[11px] text-slate-400">Registrasi juru parkir baru dan penugasan titik parkir</p>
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
            <form wire:submit.prevent="addJukir" class="flex flex-col flex-1 overflow-hidden">
                <div class="p-5 sm:p-6 overflow-y-auto space-y-6 text-xs">

                    <!-- Section: Penempatan & Identitas Utama -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Penempatan & Identitas Jukir
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Lokasi Parkir Binaan <span class="text-rose-500">*</span>
                                </label>
                                <select name="lokasi_id" wire:model="lokasi_id" class="form-select text-xs">
                                    <option value="">-- Pilih Lokasi Parkir --</option>
                                    @foreach ($this->lokasis as $lokasi)
                                        <option value="{{ $lokasi->id }}">
                                            {{ $lokasi->titik_parkir }} - {{ $lokasi->lokasi_parkir }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lokasi_id')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Kode Jukir <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="kode_jukir" type="text" placeholder="Contoh: JK-001"
                                    class="form-input text-xs font-mono-num" />
                                @error('kode_jukir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    NIK Jukir <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="nik_jukir" type="text" placeholder="16 digit NIK..."
                                    class="form-input text-xs font-mono-num" />
                                @error('nik_jukir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Nama Lengkap Jukir <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="nama_jukir" type="text" placeholder="Nama lengkap..."
                                    class="form-input text-xs" />
                                @error('nama_jukir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Jenis Kelamin <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex items-center gap-4 mt-2">
                                    <label class="inline-flex items-center text-slate-700 dark:text-slate-300">
                                        <input wire:model="jenis_kelamin" type="radio" value="Laki-Laki" class="text-blue-600 focus:ring-blue-500" />
                                        <span class="ml-2">Laki-Laki</span>
                                    </label>
                                    <label class="inline-flex items-center text-slate-700 dark:text-slate-300">
                                        <input wire:model="jenis_kelamin" type="radio" value="Perempuan" class="text-blue-600 focus:ring-blue-500" />
                                        <span class="ml-2">Perempuan</span>
                                    </label>
                                </div>
                                @error('jenis_kelamin')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Tempat Lahir
                                </label>
                                <input wire:model="tempat_lahir" type="text" placeholder="Kota lahir..."
                                    class="form-input text-xs" />
                                @error('tempat_lahir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Tanggal Lahir
                                </label>
                                <input wire:model="tgl_lahir" type="date" class="form-input text-xs" />
                                @error('tgl_lahir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Agama
                                </label>
                                <select name="agama" wire:model="agama" class="form-select text-xs">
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
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Nomor Telepon / WA <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="telepon" type="text" placeholder="08xxxxxxxxxx"
                                    class="form-input text-xs font-mono-num" />
                                @error('telepon')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Alamat Domisili -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Alamat Domisili Jukir
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Alamat Lengkap / Jalan
                                </label>
                                <input wire:model="alamat" type="text" placeholder="Nama jalan, RT/RW, no rumah..."
                                    class="form-input text-xs" />
                                @error('alamat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Kelurahan
                                </label>
                                <input wire:model="kel_alamat" type="text" placeholder="Kelurahan..."
                                    class="form-input text-xs" />
                                @error('kel_alamat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Kecamatan
                                </label>
                                <input wire:model="kec_alamat" type="text" placeholder="Kecamatan..."
                                    class="form-input text-xs" />
                                @error('kec_alamat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Kabupaten / Kota
                                </label>
                                <input wire:model="kab_kota_alamat" type="text" placeholder="Kota Mataram..."
                                    class="form-input text-xs" />
                                @error('kab_kota_alamat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Perjanjian Kerja & Waktu Operasional -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Perjanjian Kerja & Waktu Operasional
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Nomor Perjanjian
                                </label>
                                <input wire:model="no_perjanjian" type="text" placeholder="Nomor SK/Perjanjian..."
                                    class="form-input text-xs" />
                                @error('no_perjanjian')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Tanggal Perjanjian
                                </label>
                                <input wire:model="tgl_perjanjian" type="date" class="form-input text-xs" />
                                @error('tgl_perjanjian')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Hari Kerja (Seminggu)
                                </label>
                                <input wire:model.live="jml_hari_kerja" type="number" min="1" max="7" placeholder="Contoh: 6"
                                    class="form-input text-xs font-mono-num" />
                                @error('jml_hari_kerja')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Hari Kerja (Sebulan)
                                </label>
                                <input wire:model="hari_kerja_bulan" type="number" placeholder="Contoh: 26"
                                    class="form-input text-xs font-mono-num" />
                                @error('hari_kerja_bulan')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Waktu Kerja
                                </label>
                                <select name="waktu_kerja" wire:model="waktu_kerja" class="form-select text-xs">
                                    <option value="">-- Pilih Waktu Kerja --</option>
                                    <option value="Pagi-Siang">Pagi - Siang</option>
                                    <option value="Pagi-Sore">Pagi - Sore</option>
                                    <option value="Pagi-Malam">Pagi - Malam</option>
                                    <option value="Siang-Sore">Siang - Sore</option>
                                    <option value="Siang-Malam">Siang - Malam</option>
                                    <option value="Sore-Malam">Sore - Malam</option>
                                </select>
                                @error('waktu_kerja')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            @if ((int) $jml_hari_kerja > 0 && (int) $jml_hari_kerja < 7)
                                <div wire:key="hari-libur-wrapper" class="sm:col-span-2 p-3 bg-amber-50/60 dark:bg-amber-950/20 rounded-xl border border-amber-200/70 dark:border-amber-900/40 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <label class="block font-semibold text-slate-700 dark:text-slate-200 text-xs">
                                            Pilih Hari Libur Mingguan <span class="text-rose-500">*</span>
                                        </label>
                                        <span class="text-[11px] font-medium text-amber-700 dark:text-amber-400">
                                            Wajib dipilih karena hari kerja < 7 hari
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2 pt-1">
                                        @foreach ($dayList as $data)
                                            <label class="relative flex items-center justify-center gap-2 p-2 rounded-lg border text-xs cursor-pointer transition-all {{ in_array($data, (array) $hari_libur) ? 'bg-blue-50 dark:bg-blue-950/50 border-blue-500 text-blue-700 dark:text-blue-300 font-semibold shadow-xs' : 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50' }}">
                                                <input type="checkbox" wire:model.live="hari_libur" value="{{ $data }}"
                                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500 text-xs" />
                                                <span>{{ $data }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('hari_libur')
                                        <span class="text-[11px] text-rose-500 mt-1 block font-medium"> {{ $message }} </span>
                                    @enderror
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Section: Potensi Pendapatan Parkir -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Potensi Pendapatan & Uji Petik
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Potensi Harian (Rp)
                                </label>
                                <input wire:model="potensi_harian" type="number" placeholder="Rp 0"
                                    class="form-input text-xs font-mono-num" />
                                @error('potensi_harian')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Potensi Bulanan (Rp)
                                </label>
                                <input wire:model="potensi_bulanan" type="number" placeholder="Rp 0"
                                    class="form-input text-xs font-mono-num" />
                                @error('potensi_bulanan')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Potensi Uji Petik (Rp)
                                </label>
                                <input wire:model="uji_petik" type="number" placeholder="Rp 0"
                                    class="form-input text-xs font-mono-num" />
                                @error('uji_petik')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Potensi Bulanan UPL (Rp)
                                </label>
                                <input wire:model="potensi_bulanan_upl" type="number" placeholder="Rp 0"
                                    class="form-input text-xs font-mono-num" />
                                @error('potensi_bulanan_upl')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Tanggal PKH Ujipetik
                                </label>
                                <input wire:model="tgl_pkh_upl" type="date" class="form-input text-xs" />
                                @error('tgl_pkh_upl')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Berkas & Foto -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Foto Profil & Berkas Pendukung
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1">
                                    Foto Jukir <span class="text-[11px] font-normal text-slate-400">(Maks. 2MB)</span>
                                </label>
                                <input wire:model="foto" type="file"
                                    class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />
                                <div wire:loading wire:target="foto" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah foto...</div>
                                @error('foto')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                                @if ($foto && $foto->extension() != 'pdf')
                                    <div class="mt-2 flex items-center gap-3 p-2 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-100 dark:border-slate-800">
                                        <img src="{{ $foto->temporaryUrl() }}" class="w-14 h-14 rounded-lg object-cover border border-slate-200 dark:border-slate-700" alt="Preview Foto">
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Pratinjau foto terpilih</span>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1">
                                    Dokumen Pendukung <span class="text-[11px] font-normal text-slate-400">(PDF / Gambar, Maks. 5MB)</span>
                                </label>
                                <input wire:model="document" type="file"
                                    class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />
                                <div wire:loading wire:target="document" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah dokumen...</div>
                                @error('document')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-2.5 px-5 sm:px-6 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                    <button @click="closeModal" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        <svg wire:loading wire:target="addJukir" class="w-3.5 h-3.5 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Simpan Data Jukir</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
