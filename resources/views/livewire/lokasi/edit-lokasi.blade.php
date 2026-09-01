<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Dialog -->
        <div wire:ignore:self x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @lokasi-edited.window="closeModal"
            role="dialog" id="editLokasi" aria-modal="true" @keydown.escape.window="closeModal" @click.away="closeModal"
            class="w-full max-w-3xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[92vh]">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                            Edit Titik Parkir
                        </h3>
                        <p class="text-[11px] text-slate-400">Perbarui data lokasi: <span class="font-medium text-slate-700 dark:text-slate-200">{{ $titik_parkir }}</span></p>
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
            <form wire:submit.prevent="editLokasi" class="flex flex-col flex-1 overflow-hidden">
                <input type="hidden" name="" wire:model="lokasiId">
                <div class="p-5 sm:p-6 overflow-y-auto space-y-6 text-xs">

                    <!-- Section: Registrasi & Identitas Titik -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Identitas & Lokasi
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Tanggal Registrasi <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="tgl_registrasi" type="date" class="form-input text-xs" />
                                @error('tgl_registrasi')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Jenis Pendaftaran
                                </label>
                                <div class="flex items-center gap-4 mt-2">
                                    <label class="inline-flex items-center text-slate-700 dark:text-slate-300">
                                        <input wire:model="pendaftaran" type="radio" value="Baru" class="text-blue-600 focus:ring-blue-500" />
                                        <span class="ml-2">Baru</span>
                                    </label>
                                    <label class="inline-flex items-center text-slate-700 dark:text-slate-300">
                                        <input wire:model="pendaftaran" type="radio" value="Ulang" class="text-blue-600 focus:ring-blue-500" />
                                        <span class="ml-2">Registrasi Ulang</span>
                                    </label>
                                </div>
                                @error('pendaftaran')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Nama Titik Parkir <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="titik_parkir" type="text" placeholder="Contoh: Alfamart Cakra" class="form-input text-xs" />
                                @error('titik_parkir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Alamat Lokasi Parkir <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="lokasi_parkir" type="text" placeholder="Contoh: Jl. Panca Usaha No. 9" class="form-input text-xs" />
                                @error('lokasi_parkir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Kecamatan <span class="text-rose-500">*</span>
                                </label>
                                <select name="kecamatan" wire:model.live="kecamatan" class="form-select text-xs">
                                    <option value="">-- Pilih Kecamatan --</option>
                                    @foreach ($this->areas as $area)
                                        <option value="{{ $area->id }}">{{ $area->Kecamatan }}</option>
                                    @endforeach
                                </select>
                                @error('kecamatan')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Kelurahan <span class="text-rose-500">*</span>
                                </label>
                                <select name="kelurahan_id" wire:model="kelurahan_id" class="form-select text-xs" @if(empty($kecamatan)) disabled @endif>
                                    <option value="">-- Pilih Kelurahan --</option>
                                    @foreach ($this->kelurahans as $data)
                                        <option value="{{ $data->id }}">{{ $data->kelurahan }}</option>
                                    @endforeach
                                </select>
                                @error('kelurahan_id')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Koordinator Lapangan (Korlap) <span class="text-rose-500">*</span>
                                </label>
                                <select name="korlap" wire:model="korlap" class="form-select text-xs">
                                    <option value="">-- Pilih Korlap --</option>
                                    @foreach ($this->korlaps as $korlap)
                                        <option value="{{ $korlap->id }}">{{ $korlap->nama }}</option>
                                    @endforeach
                                </select>
                                @error('korlap')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Status Keaktifan
                                </label>
                                <select wire:model="is_active" name="is_active" class="form-select text-xs">
                                    <option value="1">Aktif</option>
                                    <option value="0">Non-Aktif</option>
                                </select>
                                @error('is_active')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Karakteristik Titik & Operasional -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Karakteristik & Operasional
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Jenis Lokasi Parkir
                                </label>
                                <div class="flex items-center gap-4 mt-2">
                                    <label class="inline-flex items-center text-slate-700 dark:text-slate-300">
                                        <input wire:model="jenis_lokasi" type="radio" value="TJU" class="text-blue-600 focus:ring-blue-500" />
                                        <span class="ml-2">TJU (Tepi Jalan Umum)</span>
                                    </label>
                                    <label class="inline-flex items-center text-slate-700 dark:text-slate-300">
                                        <input wire:model="jenis_lokasi" type="radio" value="TKP" class="text-blue-600 focus:ring-blue-500" />
                                        <span class="ml-2">TKP (Khusus Parkir)</span>
                                    </label>
                                </div>
                                @error('jenis_lokasi')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Kategori Lokasi
                                </label>
                                <select wire:model="kategori" name="kategori" class="form-select text-xs">
                                    <option value="Apotek">Apotek</option>
                                    <option value="Bank">Bank</option>
                                    <option value="Cafe">Cafe</option>
                                    <option value="Minimarket">Minimarket</option>
                                    <option value="Pasar-TJU">Pasar-TJU</option>
                                    <option value="Pasar-TKP">Pasar-TKP</option>
                                    <option value="Pertokoan">Pertokoan Umum</option>
                                    <option value="Rumah Makan">Rumah Makan/Warung</option>
                                    <option value="Taman-TJU">Taman-TJU</option>
                                    <option value="Taman-TKP">Taman-TKP</option>
                                    <option value="Pelataran PKL">Pelataran PKL</option>
                                </select>
                                @error('kategori')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Sisi Jalan
                                </label>
                                <input wire:model="sisi" type="text" placeholder="Contoh: Kiri / Kanan / Timur" class="form-input text-xs" />
                                @error('sisi')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Panjang / Luas (m / m²)
                                </label>
                                <input wire:model="panjang_luas" type="text" placeholder="Contoh: 15 m" class="form-input text-xs font-mono-num" />
                                @error('panjang_luas')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Waktu Pelayanan
                                </label>
                                <select wire:model="waktu_pelayanan" name="waktu_pelayanan" class="form-select text-xs">
                                    <option value="">-- Pilih Waktu Pelayanan --</option>
                                    <option value="Pagi-Siang">Pagi - Siang</option>
                                    <option value="Pagi-Sore">Pagi - Sore</option>
                                    <option value="Pagi-Malam">Pagi - Malam</option>
                                    <option value="Siang-Sore">Siang - Sore</option>
                                    <option value="Siang-Malam">Siang - Malam</option>
                                    <option value="Sore-Malam">Sore - Malam</option>
                                </select>
                                @error('waktu_pelayanan')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Hari Buka (Seminggu)
                                </label>
                                <input wire:model="hari_buka" type="number" placeholder="Contoh: 7" class="form-input text-xs font-mono-num" />
                                @error('hari_buka')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section: Dasar Ketetapan Hukum -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Dasar Ketetapan Hukum
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Dasar Ketetapan
                                </label>
                                <select wire:model.live="dasarKetetapan" name="dasarKetetapan" class="form-select text-xs">
                                    <option value="">-- Pilih Dasar --</option>
                                    <option value="PERWAL">PERWAL</option>
                                    <option value="SK WALIKOTA">SK WALIKOTA</option>
                                    <option value="SK KADIS">SK KADIS</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Nomor Ketetapan
                                </label>
                                <input wire:model="no_ketetapan" type="text" disabled placeholder="Nomor Ketetapan"
                                    class="form-input text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 cursor-not-allowed" />
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Tanggal Ketetapan
                                </label>
                                <input wire:model="tgl_ketetapan" type="date" disabled
                                    class="form-input text-xs bg-slate-100 dark:bg-slate-800 text-slate-500 cursor-not-allowed" />
                            </div>
                            @error('dasarKetetapan')
                                <div class="sm:col-span-3">
                                    <span class="text-[11px] text-rose-500 block"> {{ $message }} </span>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Section: Geospasial & Foto Lokasi -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Koordinat & Dokumentasi Titik
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Tautan Google Maps
                                </label>
                                <input wire:model="google_maps" name="google_maps" placeholder="https://maps.google.com/..." class="form-input text-xs" />
                                @error('google_maps')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Koordinat (Latitude & Longitude)
                                </label>
                                <input type="text" wire:model="kordinat" name="kordinat" placeholder="-8.5833, 116.1167"
                                    class="form-input text-xs font-mono-num" />
                                @error('kordinat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1">
                                    Foto Titik Lokasi Parkir
                                </label>
                                <input type="file" wire:model="gambar" name="gambar"
                                    class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />
                                <div wire:loading wire:target="gambar" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah foto...</div>
                                @if ($gambar && $gambar->extension() != 'pdf')
                                    <div class="mt-2 flex items-center gap-3 p-2 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-100 dark:border-slate-800">
                                        <img src="{{ $gambar->temporaryUrl() }}" class="w-16 h-16 rounded-lg object-cover border border-slate-200 dark:border-slate-700" alt="Preview Baru">
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Foto baru terpilih</span>
                                    </div>
                                @elseif ($gambar_asli)
                                    <div class="mt-2 flex items-center gap-3 p-2 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-100 dark:border-slate-800">
                                        <img src="/storage/{{ $gambar_asli }}" class="w-16 h-16 rounded-lg object-cover border border-slate-200 dark:border-slate-700" alt="Foto Saat Ini">
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400">Foto lokasi saat ini</span>
                                    </div>
                                @endif
                                @error('gambar')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                    Catatan / Keterangan Tambahan
                                </label>
                                <input type="text" wire:model="keterangan" name="keterangan" placeholder="Keterangan tambahan jika ada..."
                                    class="form-input text-xs" />
                                @error('keterangan')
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
                        <svg wire:loading wire:target="editLokasi" class="w-3.5 h-3.5 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Perbarui Titik Parkir</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
