<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50">

        <!-- Modal Dialog -->
        <div wire:ignore:self x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @jukir-edited.window="closeModal"
            role="dialog" id="editJukir" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-w-3xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl overflow-hidden flex flex-col max-h-[92vh]">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-orange-100 dark:bg-orange-500 text-orange-500 dark:text-orange-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white leading-tight">
                            Edit Data Juru Parkir
                        </h3>
                        <p class="text-[11px] text-gray-400">Perbarui profil {{ $nama_jukir }} ({{ $kode_jukir }})</p>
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
            <form wire:submit.prevent="editJukir" class="flex flex-col flex-1 overflow-hidden">
                <input type="hidden" name="" wire:model="jukirId">
                <div class="p-5 sm:p-6 overflow-y-auto space-y-6 text-xs">

                    <!-- Section: Penempatan, Status Transaksi & QRIS -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Penempatan & Metode Pembayaran
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Lokasi Parkir <span class="text-rose-500">*</span>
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Metode Pembayaran <span class="text-rose-500">*</span>
                                </label>
                                <select wire:model="status" name="status" @if ($status == 'Non-Tunai') disabled @endif
                                    class="form-select text-xs @if ($status == 'Non-Tunai') bg-gray-100 dark:bg-gray-700 text-gray-500 @endif">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Tunai">Tunai</option>
                                    <option value="Non-Tunai">Non-Tunai (QRIS)</option>
                                </select>
                                @error('status')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Status Keaktifan Jukir
                                </label>
                                <select name="ket_jukir" wire:model.live="ket_jukir" class="form-select text-xs">
                                    <option value="Active">Aktif</option>
                                    <option value="Non Active">Non-Aktif</option>
                                </select>
                                @error('ket_jukir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            @if ($ket_jukir == 'Non Active')
                                <div wire:key="non-active-section" class="sm:col-span-2 p-3.5 rounded-lg border border-amber-200/80 dark:border-amber-900/50 bg-amber-50/50 dark:bg-amber-950/30 space-y-3">
                                    <div>
                                        <div class="font-bold text-amber-800 dark:text-amber-300 mb-1 flex items-center gap-1.5">
                                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                            </svg>
                                            <span>Deteksi Otomatis Aktivitas Jukir</span>
                                        </div>
                                        <div class="text-[11px] text-gray-700 dark:text-gray-300 space-y-1">
                                            <p>
                                                &bull; Transaksi Terakhir:
                                                <span class="font-bold text-gray-800 dark:text-white">
                                                    {{ $last_trx_date ? date('d F Y', strtotime($last_trx_date)) : 'Belum pernah tercatat transaksi' }}
                                                </span>
                                            </p>
                                            @if ($zero_months_count > 0)
                                                <p wire:key="non-active-zero-months" class="text-rose-600 dark:text-rose-400">
                                                    &bull; Terdeteksi <strong>{{ $zero_months_count }} bulan</strong> berturut-turut tanpa setoran (Rp 0 / Merah):
                                                    <strong>{{ $zero_months_range_label }}</strong>
                                                </p>
                                            @else
                                                <p wire:key="non-active-no-zero-months" class="text-emerald-600 dark:text-emerald-400">
                                                    &bull; Tidak ada tunggakan bulan kosong (Rp 0) berturut-turut.
                                                </p>
                                            @endif
                                        </div>

                                        @if ($zero_months_count > 1)
                                            <div wire:key="non-active-free-checkbox" class="mt-2.5 pt-2.5 border-t border-amber-200/70 dark:border-amber-900/50">
                                                <label class="inline-flex items-center gap-2 cursor-pointer text-[11px] font-medium text-gray-700 dark:text-gray-200">
                                                    <input type="checkbox" wire:model.live="hapus_kurang_setor_bulan_kosong"
                                                        class="rounded text-purple-600 focus:border-purple-400 focus:shadow-outline-purple" />
                                                    <span>
                                                        Bebaskan kurang setor &amp; non-aktifkan sejak awal bulan kosong (<strong>{{ $zero_months_range_label }}</strong>)
                                                    </span>
                                                </label>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                        <div>
                                            <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">
                                                Bulan Mulai Efektif Non-Aktif
                                            </label>
                                            <input wire:model.live="bulan_mulai_nonactive" type="month" name="bulan_mulai_nonactive"
                                                class="form-input text-xs" />
                                            <span class="text-[10px] italic text-gray-500 dark:text-gray-400 mt-0.5 block">
                                                Kurang setor &amp; potensi dinolkan mulai bulan ini s/d bulan berjalan.
                                            </span>
                                        </div>

                                        <div>
                                            <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">
                                                Tanggal Non-Aktif (Otomatis / Opsional)
                                            </label>
                                            <input wire:model="tgl_nonactive" type="date" name="tgl_nonactive"
                                                class="form-input text-xs" />
                                            <span class="text-[10px] italic text-gray-500 dark:text-gray-400 mt-0.5 block">
                                                Terisi otomatis sesuai bulan mulai non-aktif.
                                            </span>
                                            @error('tgl_nonactive')
                                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($status == 'Non-Tunai')
                                <div wire:key="non-tunai-section" class="sm:col-span-2 p-3 bg-blue-50/50 dark:bg-blue-950/30 rounded-lg border border-blue-100 dark:border-blue-900/40 space-y-3">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" wire:model.live="migrasi_qr" id="migrasi_qr_edit"
                                            class="rounded text-purple-600 focus:border-purple-400 focus:shadow-outline-purple" />
                                        <label for="migrasi_qr_edit" class="font-semibold text-rose-600 dark:text-rose-400 cursor-pointer">
                                            Migrasi QRIS (Dari Vendor Qren ke BNTBS)
                                        </label>
                                    </div>

                                    @if (!$migrasi_qr)
                                        <div wire:key="merchant-normal-wrapper">
                                            <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                                Merchant QRIS Tertaut
                                            </label>
                                            <select name="merchant_id" wire:model="merchant_id" class="form-select text-xs">
                                                <option value="">-- Pilih Merchant --</option>
                                                @foreach ($this->merchants as $merchant)
                                                    <option value="{{ $merchant->id }}">
                                                        {{ $merchant->merchant_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('merchant_id')
                                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                            @enderror
                                        </div>
                                    @else
                                        <div wire:key="merchant-migration-wrapper" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            <div>
                                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                                    Merchant Lama
                                                </label>
                                                <select name="merchant_lama" wire:model="merchant_lama" class="form-select text-xs">
                                                    <option value="">-- Pilih Merchant Lama --</option>
                                                    @foreach ($this->merchants as $merchant)
                                                        <option value="{{ $merchant->id }}">
                                                            {{ $merchant->merchant_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('merchant_lama')
                                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                                @enderror
                                            </div>

                                            <div>
                                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                                    Merchant Baru
                                                </label>
                                                <select name="merchant_baru" wire:model="merchant_baru" class="form-select text-xs">
                                                    <option value="">-- Pilih Merchant Baru --</option>
                                                    @foreach ($this->merchants as $merchant)
                                                        <option value="{{ $merchant->id }}">
                                                            {{ $merchant->merchant_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('merchant_baru')
                                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                                @enderror
                                            </div>

                                            <div class="sm:col-span-2">
                                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                                    Tanggal & Waktu Migrasi
                                                </label>
                                                <input wire:model="tgl_migrasi_qr" type="datetime-local" class="form-input text-xs" />
                                                @error('tgl_migrasi_qr')
                                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endif

                                    <div>
                                        <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                            Tanggal Terbit QRIS
                                        </label>
                                        <input wire:model="tgl_terbit_qr" type="date" class="form-input text-xs" />
                                        @error('tgl_terbit_qr')
                                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Section: Identitas Jukir -->
                    <div>
                        <h4 class="text-[11px] font-bold tracking-wider uppercase text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                            Identitas Personal Jukir
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Kode Jukir <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="kode_jukir" type="text" placeholder="Kode Jukir"
                                    class="form-input text-xs font-mono-num" />
                                @error('kode_jukir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    NIK Jukir <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="nik_jukir" type="text" placeholder="16 digit NIK"
                                    class="form-input text-xs font-mono-num" />
                                @error('nik_jukir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Nama Lengkap <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="nama_jukir" type="text" placeholder="Nama Lengkap" class="form-input text-xs" />
                                @error('nama_jukir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Jenis Kelamin <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex items-center gap-4 mt-2">
                                    <label class="inline-flex items-center text-gray-700 dark:text-gray-300">
                                        <input wire:model="jenis_kelamin" type="radio" value="Laki-Laki" class="text-purple-600 focus:border-purple-400 focus:shadow-outline-purple" />
                                        <span class="ml-2">Laki-Laki</span>
                                    </label>
                                    <label class="inline-flex items-center text-gray-700 dark:text-gray-300">
                                        <input wire:model="jenis_kelamin" type="radio" value="Perempuan" class="text-purple-600 focus:border-purple-400 focus:shadow-outline-purple" />
                                        <span class="ml-2">Perempuan</span>
                                    </label>
                                </div>
                                @error('jenis_kelamin')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Tempat Lahir
                                </label>
                                <input wire:model="tempat_lahir" type="text" placeholder="Kota lahir" class="form-input text-xs" />
                                @error('tempat_lahir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Tanggal Lahir
                                </label>
                                <input wire:model="tgl_lahir" type="date" class="form-input text-xs" />
                                @error('tgl_lahir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Alamat Lengkap / Jalan
                                </label>
                                <input wire:model="alamat" type="text" placeholder="Nama jalan, RT/RW..." class="form-input text-xs" />
                                @error('alamat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Kelurahan
                                </label>
                                <input wire:model="kel_alamat" type="text" placeholder="Kelurahan" class="form-input text-xs" />
                                @error('kel_alamat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Kecamatan
                                </label>
                                <input wire:model="kec_alamat" type="text" placeholder="Kecamatan" class="form-input text-xs" />
                                @error('kec_alamat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Kabupaten / Kota
                                </label>
                                <input wire:model="kab_kota_alamat" type="text" placeholder="Kota Mataram" class="form-input text-xs" />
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
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Nomor Perjanjian <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="no_perjanjian" type="text" placeholder="Nomor SK/Perjanjian" class="form-input text-xs" />
                                @error('no_perjanjian')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Tanggal Perjanjian <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="tgl_perjanjian" type="date" class="form-input text-xs" />
                                @error('tgl_perjanjian')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1.5">
                                    Waktu Kerja <span class="text-rose-500">*</span>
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
                        </div>

                        <div class="mt-3 p-3 rounded-lg bg-blue-50/40 dark:bg-blue-950/20 border border-blue-100/60 dark:border-blue-900/40 text-[11px] text-blue-700 dark:text-blue-300 flex items-center gap-2">
                            <svg class="w-4 h-4 shrink-0 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                            <span>Untuk memperbarui <b>Potensi Pendapatan, Jadwal Hari Kerja, dan Hari Libur</b>, gunakan menu <b>Edit Potensi</b> pada halaman detail jukir.</span>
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
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">
                                    Foto Jukir <span class="text-[11px] font-normal text-gray-400">(Maks. 2MB)</span>
                                </label>
                                <input wire:model="foto" type="file"
                                    class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-purple-900/50 dark:file:text-purple-200 cursor-pointer" />
                                <div wire:loading wire:target="foto" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah foto...</div>
                                @if (isset($foto) && is_string($foto))
                                    <div wire:key="foto-preview-saved" class="mt-2 flex items-center gap-3 p-2 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <img src="/storage/{{ $foto }}" class="w-14 h-14 rounded-lg object-cover border border-gray-200 dark:border-gray-600" alt="Foto Saat Ini">
                                        <span class="text-[11px] text-gray-500 dark:text-gray-400">Foto profil saat ini</span>
                                    </div>
                                @elseif(isset($foto) && !is_string($foto) && $foto->extension() != 'pdf')
                                    <div wire:key="foto-preview-upload" class="mt-2 flex items-center gap-3 p-2 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <img src="{{ $foto->temporaryUrl() }}" class="w-14 h-14 rounded-lg object-cover border border-gray-200 dark:border-gray-600" alt="Foto Baru">
                                        <span class="text-[11px] text-gray-500 dark:text-gray-400">Foto baru terpilih</span>
                                    </div>
                                @endif
                                @error('foto')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">
                                    Dokumen Pendukung <span class="text-[11px] font-normal text-gray-400">(PDF / Gambar, Maks. 5MB)</span>
                                </label>
                                <input wire:model="document" type="file"
                                    class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 dark:file:bg-purple-900/50 dark:file:text-purple-200 cursor-pointer" />
                                <div wire:loading wire:target="document" class="text-[11px] text-blue-600 dark:text-blue-400 mt-1">Mengunggah berkas...</div>
                                @if (isset($document) && is_string($document))
                                    <div wire:key="document-preview-saved" class="mt-2 p-2 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-700">
                                        <a href="{{ route('admin.berkas', ['path' => $document]) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                            </svg>
                                            <span>Lihat Berkas Dokumen Saat Ini</span>
                                        </a>
                                    </div>
                                @endif
                                @error('document')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-2.5 px-5 sm:px-6 py-3.5 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 shrink-0">
                    <button @click="closeModal" type="button"
                        class="px-4 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:shadow-outline-purple rounded-lg shadow-xs transition-all cursor-pointer">
                        <svg wire:loading wire:target="editJukir" class="w-3.5 h-3.5 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Perbarui Data Jukir</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
