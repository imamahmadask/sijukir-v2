<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50">

        <!-- Modal Dialog -->
        <div wire:ignore:self x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @lokasi-added.window="closeModal"
            role="dialog" id="createLokasi" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-w-3xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl overflow-hidden flex flex-col max-h-[92vh]">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-600 dark:text-purple-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white leading-tight">
                            Tambah Titik Parkir Baru
                        </h3>
                        <p class="text-[11px] text-gray-400">Daftarkan titik lokasi parkir resmi ke dalam sistem</p>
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
            <form wire:submit.prevent="addLokasi" class="flex flex-col flex-1 overflow-hidden">
                <div class="p-5 sm:p-6 overflow-y-auto space-y-6 text-xs">

                    <!-- Section: Registrasi & Identitas Titik -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Identitas & Wilayah Titik Parkir
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Tanggal Registrasi <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="tgl_registrasi" type="date" class="form-input text-xs" />
                                @error('tgl_registrasi')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Jenis Pendaftaran
                                </label>
                                <div class="flex items-center gap-4 mt-2">
                                    <label class="inline-flex items-center text-gray-700 dark:text-gray-300">
                                        <input wire:model="pendaftaran" type="radio" value="Baru" class="text-purple-600 focus:border-purple-400 focus:shadow-outline-purple" />
                                        <span class="ml-2">Baru</span>
                                    </label>
                                    <label class="inline-flex items-center text-gray-700 dark:text-gray-300">
                                        <input wire:model="pendaftaran" type="radio" value="Ulang" class="text-purple-600 focus:border-purple-400 focus:shadow-outline-purple" />
                                        <span class="ml-2">Registrasi Ulang</span>
                                    </label>
                                </div>
                                @error('pendaftaran')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Nama Titik Parkir <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="titik_parkir" type="text" placeholder="Contoh: Alfamart Cakra" class="form-input text-xs" />
                                @error('titik_parkir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Alamat Lokasi Parkir <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="lokasi_parkir" type="text" placeholder="Contoh: Jl. Panca Usaha No. 9" class="form-input text-xs" />
                                @error('lokasi_parkir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Kelurahan <span class="text-rose-500">*</span>
                                </label>
                                <select name="kelurahan" wire:model="kelurahan" class="form-select text-xs" @if(empty($kecamatan)) disabled @endif>
                                    <option value="">-- Pilih Kelurahan --</option>
                                    @foreach ($this->kelurahans as $data)
                                        <option value="{{ $data->id }}">{{ $data->kelurahan }}</option>
                                    @endforeach
                                </select>
                                @error('kelurahan')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Jenis Lokasi Parkir
                                </label>
                                <div class="flex items-center gap-4 mt-2">
                                    <label class="inline-flex items-center text-gray-700 dark:text-gray-300">
                                        <input wire:model="jenis_lokasi" type="radio" value="TJU" class="text-purple-600 focus:border-purple-400 focus:shadow-outline-purple" />
                                        <span class="ml-2">TJU (Tepi Jalan Umum)</span>
                                    </label>
                                    <label class="inline-flex items-center text-gray-700 dark:text-gray-300">
                                        <input wire:model="jenis_lokasi" type="radio" value="TKP" class="text-purple-600 focus:border-purple-400 focus:shadow-outline-purple" />
                                        <span class="ml-2">TKP (Khusus Parkir)</span>
                                    </label>
                                </div>
                                @error('jenis_lokasi')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Kategori Lokasi <span class="text-rose-500">*</span>
                                </label>
                                <select wire:model="kategori" name="kategori" class="form-select text-xs">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Pertokoan">Pertokoan</option>
                                    <option value="Pasar Tradisional">Pasar Tradisional</option>
                                    <option value="Mall/Modern Market">Mall / Modern Market</option>
                                    <option value="Resto/Cafe">Restoran / Cafe</option>
                                    <option value="Sekolah/Bimbel">Sekolah / Lembaga Pendidikan</option>
                                    <option value="Rumah Sakit/Klinik">Rumah Sakit / Fasilitas Kesehatan</option>
                                    <option value="Tempat Ibadah">Tempat Ibadah</option>
                                    <option value="Perkantoran">Perkantoran Swasta / Pemerintah</option>
                                    <option value="Taman-TKP">Taman-TKP</option>
                                    <option value="Pelataran PKL">Pelataran PKL</option>
                                </select>
                                @error('kategori')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Sisi Jalan
                                </label>
                                <input wire:model="sisi" type="text" placeholder="Contoh: Kiri / Kanan / Timur" class="form-input text-xs" />
                                @error('sisi')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Panjang / Luas (m / m²)
                                </label>
                                <input wire:model="panjang_luas" type="text" placeholder="Contoh: 10/100" class="form-input text-xs font-mono-num" />
                                @error('panjang_luas')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Jumlah Hari Buka (Seminggu)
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Nomor Ketetapan
                                </label>
                                <input wire:model="no_ketetapan" type="text" disabled placeholder="Nomor Ketetapan"
                                    class="form-input text-xs bg-gray-100 dark:bg-gray-700 text-gray-500 cursor-not-allowed" />
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Tanggal Ketetapan
                                </label>
                                <input wire:model="tgl_ketetapan" type="date" disabled
                                    class="form-input text-xs bg-gray-100 dark:bg-gray-700 text-gray-500 cursor-not-allowed" />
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Tautan Google Maps
                                </label>
                                <input type="text" wire:model="google_maps" name="google_maps" placeholder="https://maps.google.com/..." class="form-input text-xs" />
                                @error('google_maps')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Koordinat (Latitude & Longitude)
                                </label>
                                <input type="text" wire:model="kordinat" name="kordinat" placeholder="-8.5833, 116.1167" class="form-input text-xs font-mono-num" />
                                @error('kordinat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">
                                    Foto Titik Lokasi Parkir
                                </label>
                                <input type="file" wire:model="gambar" name="gambar"
                                    class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-purple-900/50 dark:file:text-purple-200 cursor-pointer" />
                                <div wire:loading wire:target="gambar" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah foto...</div>
                                @if ($gambar && $gambar->extension() != 'pdf')
                                    <div class="mt-2 flex items-center gap-3 p-2 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <img src="{{ $gambar->temporaryUrl() }}" class="w-16 h-16 rounded-lg object-cover border border-gray-200 dark:border-gray-600" alt="Preview Foto">
                                        <span class="text-[11px] text-gray-500 dark:text-gray-400">Pratinjau foto terpilih</span>
                                    </div>
                                @endif
                                @error('gambar')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Catatan / Keterangan Tambahan
                                </label>
                                <input type="text" wire:model="keterangan" name="keterangan" placeholder="Keterangan tambahan lokasi jika ada..." class="form-input text-xs" />
                                @error('keterangan')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer (Sticky) -->
                <div class="flex items-center justify-between px-5 py-3.5 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 shrink-0">
                    <p class="text-[11px] text-gray-400"><span class="text-rose-500">*</span> Wajib diisi</p>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="closeModal"
                            class="px-4 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                            class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:shadow-outline-purple rounded-lg shadow-xs transition-all cursor-pointer">
                            <span wire:loading.remove wire:target="addLokasi">Simpan Titik Parkir</span>
                            <span wire:loading wire:target="addLokasi">Menyimpan...</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
