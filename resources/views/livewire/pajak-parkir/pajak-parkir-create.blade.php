<div>
    <!-- Form Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <!-- Form Header -->
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                        Tambah Objek Pajak Parkir
                    </h3>
                    <p class="text-[11px] text-slate-400">Registrasi data objek pajak parkir swasta / off-street</p>
                </div>
            </div>
        </div>

        <form wire:submit.prevent="store">
            <div class="p-6 space-y-6 text-xs">

                <!-- Section: Profil Objek Pajak -->
                <div>
                    <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                        Informasi Objek Pajak
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Nama Objek Pajak <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="nama_objek" type="text" placeholder="Contoh: Mall Epicentrum / Parkir Ruko" class="form-input text-xs" />
                            @error('nama_objek')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Kecamatan <span class="text-rose-500">*</span>
                            </label>
                            <select wire:model="kecamatan" name="kecamatan" class="form-select text-xs">
                                <option value="">-- Pilih Kecamatan --</option>
                                <option value="Ampenan">Ampenan</option>
                                <option value="Mataram">Mataram</option>
                                <option value="Cakranegara">Cakranegara</option>
                                <option value="Selaparang">Selaparang</option>
                                <option value="Sandubaya">Sandubaya</option>
                                <option value="Sekarbela">Sekarbela</option>
                            </select>
                            @error('kecamatan')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Alamat Lengkap Objek <span class="text-rose-500">*</span>
                            </label>
                            <textarea wire:model="alamat_objek" placeholder="Masukkan alamat lengkap objek parkir..." rows="2" class="form-input text-xs"></textarea>
                            @error('alamat_objek')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Nama Pengelola / Penanggung Jawab
                            </label>
                            <input wire:model="nama_pengelola" type="text" placeholder="Nama Pengelola" class="form-input text-xs" />
                            @error('nama_pengelola')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Status Pengelolaan
                            </label>
                            <select wire:model.live="status_pengelolaan" name="status_pengelolaan" class="form-select text-xs">
                                <option value="">-- Pilih Status --</option>
                                <option value="Perorangan">Perorangan</option>
                                <option value="Pihak Ketiga">Pihak Ketiga</option>
                                <option value="Pemilik Usaha">Pemilik Usaha</option>
                            </select>
                            @error('status_pengelolaan')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                NPWPD <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="npwpd" type="text" placeholder="Nomor Pokok Wajib Pajak Daerah" class="form-input text-xs font-mono-num" />
                            @error('npwpd')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Jenis Tarif
                            </label>
                            <select wire:model="jenis_tarif" name="jenis_tarif" class="form-select text-xs">
                                <option value="">-- Pilih Jenis Tarif --</option>
                                <option value="Flat">Flat</option>
                                <option value="Progresif">Progresif</option>
                            </select>
                            @error('jenis_tarif')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section: Tarif & Kapasitas SRP -->
                <div>
                    <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                        Tarif & Kapasitas Ruang Parkir (SRP)
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Tarif Roda 2 (Rp)
                            </label>
                            <input wire:model="tarif_roda2" type="number" min="0" placeholder="Rp 0" class="form-input text-xs font-mono-num" />
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Tarif Roda 4 (Rp)
                            </label>
                            <input wire:model="tarif_roda4" type="number" min="0" placeholder="Rp 0" class="form-input text-xs font-mono-num" />
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Kapasitas SRP Roda 2 (Unit)
                            </label>
                            <input wire:model="srp_roda2" type="number" min="0" placeholder="0 Unit" class="form-input text-xs font-mono-num" />
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Kapasitas SRP Roda 4 (Unit)
                            </label>
                            <input wire:model="srp_roda4" type="number" min="0" placeholder="0 Unit" class="form-input text-xs font-mono-num" />
                        </div>
                    </div>
                </div>

                <!-- Section: Rekomendasi Teknis -->
                <div>
                    <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                        Rekomendasi Teknis
                    </h4>
                    <div class="space-y-3">
                        <div class="max-w-xs">
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Status Rekomendasi
                            </label>
                            <select wire:model="is_rekomendasi" name="is_rekomendasi" class="form-select text-xs">
                                <option value="0">Tidak Ada</option>
                                <option value="1">Ada Rekomendasi</option>
                            </select>
                            @error('is_rekomendasi')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        @if ($is_rekomendasi == 1)
                            <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-xl border border-slate-200/80 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                <div>
                                    <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                        Nomor Rekomendasi
                                    </label>
                                    <input wire:model="no_rekomendasi" type="text" placeholder="Nomor Surat Rekomendasi" class="form-input text-xs" />
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                        Tanggal Rekomendasi
                                    </label>
                                    <input wire:model="tgl_rekomendasi" type="date" class="form-input text-xs" />
                                </div>
                                <div>
                                    <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1">
                                        Berkas Rekomendasi (PDF)
                                    </label>
                                    <input wire:model="file_rekomendasi" type="file"
                                        class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />
                                    <div wire:loading wire:target="file_rekomendasi" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah berkas...</div>
                                    @error('file_rekomendasi')
                                        <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                    @enderror
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Section: Dokumentasi & Geospasial -->
                <div>
                    <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                        Dokumentasi & Lokasi Peta
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1">
                                Berkas Dokumen Pendukung
                            </label>
                            <input wire:model="file_document" type="file"
                                class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />
                            <div wire:loading wire:target="file_document" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah dokumen...</div>
                            @error('file_document')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1">
                                Foto Lokasi Parkir
                            </label>
                            <input wire:model="foto_lokasi" type="file"
                                class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />
                            <div wire:loading wire:target="foto_lokasi" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah foto...</div>
                            @if ($foto_lokasi)
                                <div class="mt-2 flex items-center gap-3 p-2 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-100 dark:border-slate-800">
                                    <img src="{{ $foto_lokasi->temporaryUrl() }}" class="w-14 h-14 rounded-lg object-cover border border-slate-200 dark:border-slate-700" alt="Preview">
                                    <span class="text-[11px] text-slate-500 dark:text-slate-400">Pratinjau foto terpilih</span>
                                </div>
                            @endif
                            @error('foto_lokasi')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Koordinat (Latitude & Longitude)
                            </label>
                            <input wire:model="coordinate" type="text" placeholder="-8.65097, 115.2191" class="form-input text-xs font-mono-num" />
                            @error('coordinate')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Tautan Google Maps
                            </label>
                            <input wire:model="link_google_maps" type="text" placeholder="https://maps.google.com/..." class="form-input text-xs" />
                            @error('link_google_maps')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Catatan / Keterangan Tambahan
                            </label>
                            <input wire:model="keterangan" type="text" placeholder="Keterangan tambahan jika ada..." class="form-input text-xs" />
                            @error('keterangan')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>

            <!-- Form Footer Actions -->
            <div class="flex items-center justify-end gap-2.5 px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                <a href="{{ route('pajak-parkir.index') }}"
                    class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                    <svg wire:loading wire:target="store" class="w-3.5 h-3.5 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Simpan Objek Pajak</span>
                </button>
            </div>
        </form>
    </div>
</div>
