<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 bg-slate-950/50 backdrop-blur-xs">

        <!-- Modal Card -->
        <div wire:ignore:self x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            @insidentil-edited.window="closeModal"
            role="dialog" id="editInsidentil" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-h-[90vh] flex flex-col bg-white dark:bg-slate-900 rounded-t-3xl sm:rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden sm:max-w-4xl">

            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">
                        Ubah Data Permohonan Insidentil
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Perbarui data pemohon, rincian acara, atau kalkulasi setoran parkir insidentil.
                    </p>
                </div>
                <button @click="closeModal" type="button"
                    class="p-1.5 text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 rounded-lg transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body Form -->
            <form wire:submit.prevent="editInsidentil" class="flex flex-col flex-1 overflow-hidden">
                <div class="p-6 space-y-6 overflow-y-auto max-h-[calc(90vh-140px)]">

                    <!-- Section 1: Identitas Pemohon / Pengelola -->
                    <div>
                        <h4 class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            <span>1. Identitas Pemohon / Pengelola</span>
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- Tanggal Pendaftaran -->
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Tanggal Pendaftaran <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="tgl_pendaftaran" type="date" class="form-input text-xs" />
                                @error('tgl_pendaftaran') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Nama Pengelola -->
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Nama Pengelola <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="nama" type="text" placeholder="Nama lengkap pengelola" class="form-input text-xs" />
                                @error('nama') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- NIK Pengelola -->
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    NIK Pengelola <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="nik" type="text" placeholder="16 digit NIK" class="form-input text-xs font-mono-num" />
                                @error('nik') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Alamat Pengelola -->
                            <div class="sm:col-span-3">
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Alamat Tempat Tinggal Pengelola
                                </label>
                                <input wire:model="alamat" type="text" placeholder="Alamat KTP / domisili pengelola" class="form-input text-xs" />
                                @error('alamat') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Tempat Lahir -->
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Tempat Lahir
                                </label>
                                <input wire:model="tempat_lahir" type="text" placeholder="Kota kelahiran" class="form-input text-xs" />
                                @error('tempat_lahir') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Tanggal Lahir -->
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Tanggal Lahir
                                </label>
                                <input wire:model="tgl_lahir" type="date" class="form-input text-xs" />
                                @error('tgl_lahir') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Jenis Kelamin -->
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Jenis Kelamin
                                </label>
                                <select wire:model="jk" class="form-select text-xs">
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                @error('jk') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Agama -->
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Agama
                                </label>
                                <input wire:model="agama" type="text" placeholder="Agama" class="form-input text-xs" />
                                @error('agama') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Pekerjaan -->
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Pekerjaan
                                </label>
                                <input wire:model="pekerjaan" type="text" placeholder="Pekerjaan" class="form-input text-xs" />
                                @error('pekerjaan') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Telepon -->
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    No. Telepon / WhatsApp <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="telepon" type="text" placeholder="08xxxxxxxxxx" class="form-input text-xs font-mono-num" />
                                @error('telepon') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Data Perusahaan / Penyelenggara -->
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                        <h4 class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            <span>2. Data Badan Usaha / Penyelenggara Acara</span>
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Nama Perusahaan / EO</label>
                                <input wire:model="nama_perusahaan" type="text" placeholder="PT / CV / Panitia" class="form-input text-xs" />
                                @error('nama_perusahaan') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Alamat Perusahaan</label>
                                <input wire:model="alamat_perusahaan" type="text" placeholder="Alamat kantor" class="form-input text-xs" />
                                @error('alamat_perusahaan') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Akta Perusahaan</label>
                                <input wire:model="akta_perusahaan" type="text" placeholder="Nomor akta notaris jika ada" class="form-input text-xs" />
                                @error('akta_perusahaan') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">NPWP Perusahaan</label>
                                <input wire:model="npwp_perusahaan" type="text" placeholder="Nomor Pokok Wajib Pajak" class="form-input text-xs font-mono-num" />
                                @error('npwp_perusahaan') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Data Acara & Lokasi Parkir -->
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                        <h4 class="text-xs font-bold text-purple-600 dark:text-purple-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                            <span>3. Rincian Kegiatan & Lokasi Parkir</span>
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Nama Acara <span class="text-rose-500">*</span></label>
                                <input wire:model="nama_acara" type="text" placeholder="Contoh: Konser Musik / Festival" class="form-input text-xs" />
                                @error('nama_acara') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Lokasi Acara <span class="text-rose-500">*</span></label>
                                <input wire:model="lokasi_acara" type="text" placeholder="Contoh: Lapangan Trirenggo" class="form-input text-xs" />
                                @error('lokasi_acara') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Waktu Acara</label>
                                <select wire:model="waktu_acara" class="form-select text-xs">
                                    <option value="">-- Pilih Waktu --</option>
                                    <option value="Pagi-Siang">Pagi - Siang</option>
                                    <option value="Pagi-Sore">Pagi - Sore</option>
                                    <option value="Pagi-Malam">Pagi - Malam</option>
                                    <option value="Siang-Sore">Siang - Sore</option>
                                    <option value="Siang-Malam">Siang - Malam</option>
                                    <option value="Sore-Malam">Sore - Malam</option>
                                </select>
                                @error('waktu_acara') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Jumlah Hari Acara <span class="text-rose-500">*</span></label>
                                <input wire:model="jumlah_hari" type="number" placeholder="Hari" class="form-input text-xs font-mono-num" />
                                @error('jumlah_hari') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tanggal Awal Acara <span class="text-rose-500">*</span></label>
                                <input wire:model="tgl_awal_acara" type="date" class="form-input text-xs" />
                                @error('tgl_awal_acara') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Tanggal Akhir Acara <span class="text-rose-500">*</span></label>
                                <input wire:model="tgl_akhir_acara" type="date" class="form-input text-xs" />
                                @error('tgl_akhir_acara') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Titik/Zona Parkir</label>
                                <input wire:model="lokasi_parkir" type="text" placeholder="Detail titik lahan parkir" class="form-input text-xs" />
                                @error('lokasi_parkir') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Luas Lahan Parkir (m2)</label>
                                <input wire:model="luas_lokasi" type="number" placeholder="Luas m2" class="form-input text-xs font-mono-num" />
                                @error('luas_lokasi') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kriteria Lokasi Parkir</label>
                                <select wire:model="kriteria_lokasi" class="form-select text-xs">
                                    <option value="">-- Pilih Kriteria --</option>
                                    <option value="Tepi Jalan Umum">Tepi Jalan Umum (TJU)</option>
                                    <option value="Tempat Khusus Parkir">Tempat Khusus Parkir (TKP)</option>
                                    <option value="Tempat Parkir Khusus">Tempat Parkir Khusus</option>
                                </select>
                                @error('kriteria_lokasi') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Potensi, Setoran & Status -->
                    <div class="pt-4 border-t border-slate-100 dark:border-slate-800">
                        <h4 class="text-xs font-bold text-amber-600 dark:text-amber-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                            <span>4. Kalkulasi Potensi, Setoran & Status</span>
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Jenis Izin</label>
                                <select wire:model="jenis_izin" class="form-select text-xs">
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Pajak">Pajak</option>
                                    <option value="Retribusi">Retribusi</option>
                                </select>
                                @error('jenis_izin') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Estimasi R2 (Unit)</label>
                                <input wire:model="r2" type="number" placeholder="Jumlah R2" class="form-input text-xs font-mono-num" />
                                @error('r2') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Estimasi R4 (Unit)</label>
                                <input wire:model="r4" type="number" placeholder="Jumlah R4" class="form-input text-xs font-mono-num" />
                                @error('r4') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Potensi Hitungan (Rp)</label>
                                <input wire:model="potensi" type="number" placeholder="Rp Potensi" class="form-input text-xs font-mono-num" />
                                @error('potensi') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Total Kewajiban Setoran (Rp) <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="setoran" type="number" placeholder="Nominal yang harus disetor" class="form-input text-xs font-mono-num font-bold text-emerald-600 dark:text-emerald-400" />
                                @error('setoran') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                    Upload Dokumen Baru <span class="text-slate-400 font-normal">(Opsional, Max 2MB)</span>
                                </label>
                                <input wire:model="dokumen" type="file" class="form-input text-xs" />
                                <div wire:loading wire:target="dokumen" class="text-[11px] text-blue-600 mt-1">Mengunggah file...</div>
                                @error('dokumen') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="{{ $this->jenis_izin === 'Pajak' ? 'sm:col-span-3' : 'sm:col-span-4' }}">
                                <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Keterangan Catatan Tambahan</label>
                                <input wire:model="keterangan" type="text" placeholder="Catatan permohonan..." class="form-input text-xs" />
                                @error('keterangan') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            @if ($this->jenis_izin === 'Pajak')
                                <div>
                                    <label class="block mb-1 text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status Pajak</label>
                                    <select wire:model="status" class="form-select text-xs">
                                        <option value="Pending">Pending</option>
                                        <option value="Succeed">Succeed</option>
                                    </select>
                                    @error('status') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="px-6 py-3.5 bg-slate-50/75 dark:bg-slate-800/40 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2.5">
                    <button @click="closeModal" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:text-slate-800 dark:hover:text-white rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        <span>Perbarui Permohonan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
