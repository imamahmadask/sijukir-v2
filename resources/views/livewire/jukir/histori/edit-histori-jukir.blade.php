<div>
    <div>
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs">

            <!-- Modal Dialog -->
            <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95" @histori-edited.window="closeModal"
                role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal"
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
                                Edit Histori Jukir
                            </h3>
                            <p class="text-[11px] text-slate-400">Perbarui catatan histori, cuti/izin, atau kompensasi</p>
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
                <form wire:submit.prevent="editHistori" class="flex flex-col flex-1 overflow-hidden">
                    <input type="hidden" name="" wire:model="historiId">
                    <div class="p-5 sm:p-6 overflow-y-auto space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                    Tanggal Kejadian / Histori <span class="text-rose-500">*</span>
                                </label>
                                <input wire:model="tgl_histori" type="date" name="tgl_histori"
                                    class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                                @error('tgl_histori')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                    No. Surat / Dasar Catatan
                                </label>
                                <input wire:model="no_surat" name="no_surat" placeholder="Nomor surat jika ada"
                                    class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                                @error('no_surat')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Jenis Histori <span class="text-rose-500">*</span>
                            </label>
                            <select name="jenis_histori" wire:model.live="jenis_histori"
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                                <option value="">-- Pilih Jenis Histori --</option>
                                <option value="Jukir Libur">Jukir Libur</option>
                                <option value="Ganti PKH">Ganti PKH</option>
                                <option value="Ganti Jukir">Ganti Jukir</option>
                                <option value="Jukir Berhenti">Jukir Berhenti</option>
                                <option value="Toko Pindah Lokasi">Toko Pindah Lokasi</option>
                                <option value="Toko Tutup">Toko Tutup</option>
                                <option value="QR Peralihan">QR Peralihan</option>
                                <option value="Kompensasi PKH">Kompensasi PKH</option>
                                <option value="Bayar Kurang Setor">Bayar Kurang Setor</option>
                                <option value="Penyesuaian PKH Sementara">Penyesuaian PKH Sementara</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            @error('jenis_histori')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        @if ($jenis_histori == 'Jukir Libur' || $jenis_histori == 'Kompensasi PKH')
                            <div wire:key="edit-histori-libur-wrapper" class="p-3.5 rounded-xl bg-blue-50/50 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/50 space-y-3">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                            Tanggal Mulai Libur
                                         </label>
                                         <input wire:model.live="tgl_awal_libur" name="tgl_awal_libur" type="date"
                                             class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                                         @error('tgl_awal_libur')
                                             <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                         @enderror
                                     </div>

                                     <div>
                                         <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                             Tanggal Selesai Libur
                                         </label>
                                         <input wire:model.live="tgl_akhir_libur" name="tgl_akhir_libur" type="date"
                                             class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                                         @error('tgl_akhir_libur')
                                             <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                         @enderror
                                     </div>
                                 </div>

                                 <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                     <div>
                                         <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                             Jumlah Hari Libur
                                         </label>
                                         <input wire:model.live="jml_hari_libur" name="jml_hari_libur" type="number" min="1"
                                             class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                                         @error('jml_hari_libur')
                                             <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                         @enderror
                                     </div>

                                     <div>
                                         <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                             Bulan Libur
                                         </label>
                                         <select name="bulan_libur" wire:model="bulan_libur"
                                             class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                                             <option value="">-- Pilih Bulan --</option>
                                             @foreach ([1=>'Januari', 2=>'Februari', 3=>'Maret', 4=>'April', 5=>'Mei', 6=>'Juni', 7=>'Juli', 8=>'Agustus', 9=>'September', 10=>'Oktober', 11=>'November', 12=>'Desember'] as $mNum => $mName)
                                                 <option value="{{ $mNum }}">{{ $mName }}</option>
                                             @endforeach
                                         </select>
                                         @error('bulan_libur')
                                             <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                         @enderror
                                     </div>

                                     <div>
                                         <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                             Tahun Libur
                                         </label>
                                         <select name="tahun_libur" wire:model="tahun_libur"
                                             class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                                             <option value="">-- Pilih Tahun --</option>
                                             @foreach (range(2022, 2026) as $yr)
                                                 <option value="{{ $yr }}">{{ $yr }}</option>
                                             @endforeach
                                         </select>
                                         @error('tahun_libur')
                                             <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                         @enderror
                                     </div>
                                 </div>

                                 <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                     <div>
                                         <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                             Potensi Harian Acuan (Rp)
                                         </label>
                                         <input wire:model.live.debounce.300ms="potensi_harian" type="number" name="potensi_harian"
                                            class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                                        @error('potensi_harian')
                                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                            Total Kompensasi (Rp)
                                            <span class="text-[11px] font-normal opacity-80">
                                                @if ($jenis_histori == 'Kompensasi PKH')
                                                    @if ($potensi_harian == $real_potensi_harian)
                                                        ({{ $jml_hari_libur }}x{{ number_format($potensi_harian) }})
                                                    @else
                                                        ({{ $jml_hari_libur }}x{{ number_format($kompensasi_pkh) }})
                                                    @endif
                                                @else
                                                    ({{ $jml_hari_libur }}x{{ number_format($potensi_harian) }})
                                                @endif
                                            </span>
                                        </label>
                                        <input wire:model="kompensasi" name="kompensasi" type="number"
                                            class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all" />
                                        @error('kompensasi')
                                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($jenis_histori == 'Bayar Kurang Setor')
                            <div wire:key="edit-histori-kurang-setor-wrapper" class="p-3.5 rounded-xl bg-amber-50/50 dark:bg-amber-950/30 border border-amber-100 dark:border-amber-900/50 space-y-3">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block mb-1 font-semibold text-amber-900 dark:text-amber-300">
                                            Tahun Kurang Setor
                                        </label>
                                        <select name="tahun_kurang_setor" wire:model="tahun_kurang_setor"
                                            class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all">
                                            <option value="">-- Pilih Tahun --</option>
                                            @foreach (range(2022, 2026) as $yr)
                                                <option value="{{ $yr }}">{{ $yr }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block mb-1 font-semibold text-amber-900 dark:text-amber-300">
                                            Tanggal Penyetoran
                                        </label>
                                        <input wire:model="tgl_setor" name="tgl_setor" type="date"
                                            class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all" />
                                    </div>
                                </div>

                                <div>
                                    <label class="block mb-1 font-semibold text-amber-900 dark:text-amber-300">
                                        Nominal Pembayaran (Rp)
                                    </label>
                                    <input wire:model="jumlah" name="jumlah" type="number" placeholder="Contoh: 250000"
                                        class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-all" />
                                </div>
                            </div>
                        @endif

                        <div>
                            <label class="block mb-1.5 font-semibold text-slate-700 dark:text-slate-300">
                                Deskripsi / Uraian Histori <span class="text-rose-500">*</span>
                            </label>
                            <textarea wire:model="histori" name="histori" rows="4" placeholder="Tuliskan keterangan detail mengenai histori ini..."
                                class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all"></textarea>
                            @error('histori')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        @if ($jenis_histori == 'Jukir Libur')
                            <div wire:key="edit-histori-note-libur" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-700 text-[11px] text-slate-500 dark:text-slate-400">
                                <b>Catatan:</b> Jika hari libur berada pada dua tahun yang berbeda, harap memisahkan historinya sesuai tahun masing-masing.
                            </div>
                        @elseif($jenis_histori == 'Kompensasi PKH')
                            <div wire:key="edit-histori-note-pkh" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/80 dark:border-slate-700 text-[11px] text-slate-500 dark:text-slate-400">
                                <b>Catatan:</b> Jumlah Kompensasi adalah hasil dari Jumlah Hari Izin dikalikan dengan (Potensi Harian dikurangi dengan Potensi Pengurangan PKH).
                            </div>
                        @endif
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
</div>
