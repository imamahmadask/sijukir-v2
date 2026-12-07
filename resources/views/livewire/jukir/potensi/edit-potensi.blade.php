<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50">

        <!-- Modal Dialog -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @potensi-edited.window="closeModal"
            wire:ignore.self role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-w-xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl overflow-hidden flex flex-col max-h-[92vh]">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-600 dark:text-purple-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white leading-tight">
                            Edit Jadwal & Potensi Jukir
                        </h3>
                        <p class="text-[11px] text-gray-400">Atur hari kerja, potensi harian/bulanan, dan uji petik</p>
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
            <form wire:submit.prevent="editPotensi" class="flex flex-col flex-1 overflow-hidden">
                <input type="hidden" name="" wire:model="jukirId">
                <div class="p-5 sm:p-6 overflow-y-auto space-y-4 text-xs">
                    <div>
                        <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                            Opsi Perubahan
                        </label>
                        <select name="opsi" wire:model.live="opsi"
                            class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all">
                            <option value="">-- Pilih Opsi Perubahan --</option>
                            <option value="now">Update Saat Ini</option>
                            <option value="periode">Update Periode</option>
                            <option value="all">Update Semua</option>
                        </select>
                        @error('opsi')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    @if ($opsi == 'periode')
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-lg bg-blue-50/50 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/50">
                            <div>
                                <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                    Periode Awal
                                </label>
                                <input wire:model="periode_awal" type="month" name="periode_awal"
                                    class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                @error('periode_awal')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                    Periode Akhir
                                </label>
                                <input wire:model="periode_akhir" type="month" name="periode_akhir"
                                    class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                @error('periode_akhir')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>

                        @if ($periode_akhir != null && $periode_akhir < $periode_now)
                            <div class="p-3.5 rounded-lg bg-blue-50/50 dark:bg-blue-950/30 border border-blue-100 dark:border-blue-900/50">
                                <label class="block mb-1 font-semibold text-blue-800 dark:text-blue-300">
                                    Potensi Bulanan saat Periode (Rp)
                                </label>
                                <input wire:model="potensi_periode" type="number" name="potensi_periode"
                                    placeholder="Contoh: 1500000"
                                    class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                @error('potensi_periode')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        @endif
                    @endif

                    @if ($opsi != 'periode' || $periode_akhir == $periode_now)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                    Hari Kerja (Seminggu)
                                </label>
                                <input wire:model.live="jml_hari_kerja" type="number" name="jml_hari_kerja"
                                    placeholder="Contoh: 6"
                                    class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                @error('jml_hari_kerja')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                    Hari Kerja (Sebulan)
                                </label>
                                <input wire:model="hari_kerja_bulan" type="number" name="hari_kerja_bulan"
                                    placeholder="Contoh: 26"
                                    class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                @error('hari_kerja_bulan')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>

                        @if ($this->jml_hari_kerja != 7)
                            <div>
                                <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                    Hari Libur Mingguan
                                </label>
                                <select name="hari_libur" wire:model="hari_libur" multiple="multiple"
                                    class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all">
                                    @foreach ($dayList as $data)
                                        <option value="{{ $data }}">{{ $data }}</option>
                                    @endforeach
                                </select>
                                <p class="text-[11px] text-gray-400 mt-1">Tahan tombol Ctrl / Cmd untuk memilih lebih dari satu hari</p>
                                @error('hari_libur')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                    Potensi Harian (Rp)
                                </label>
                                <input wire:model="potensi_harian" type="number" name="potensi_harian"
                                    placeholder="Contoh: 50000"
                                    class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                @error('potensi_harian')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div>
                                <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                    Potensi Bulanan (Rp)
                                </label>
                                <input wire:model="potensi_bulanan" type="number" name="potensi_bulanan"
                                    placeholder="Contoh: 1300000"
                                    class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                @error('potensi_bulanan')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-3 border-t border-gray-200 dark:border-gray-700 space-y-3">
                            <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Uji Petik Lapangan (UPL)</h4>
                            <div>
                                <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                    Tanggal PKH Uji Petik
                                </label>
                                <input wire:model="tgl_pkh_upl" type="date" name="tgl_pkh_upl"
                                    class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                @error('tgl_pkh_upl')
                                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                        Uji Petik Harian (Rp)
                                    </label>
                                    <input wire:model="uji_petik" type="number" name="uji_petik"
                                        placeholder="Contoh: 60000"
                                        class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                    @error('uji_petik')
                                        <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block mb-1.5 font-semibold text-gray-700 dark:text-gray-300">
                                        Potensi Bulanan UPL (Rp)
                                    </label>
                                    <input wire:model="potensi_bulanan_upl" type="number"
                                        name="potensi_bulanan_upl" placeholder="Contoh: 1560000"
                                        class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all" />
                                    @error('potensi_bulanan_upl')
                                        <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($ket_opsi)
                        <div class="p-3 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 text-[11px] text-gray-500 dark:text-gray-400">
                            <b>Catatan:</b> {{ $ket_opsi }}
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-3 px-5 py-3.5 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 shrink-0">
                    <button @click="closeModal" type="button"
                        class="px-3.5 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 rounded-lg transition-all cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:shadow-outline-purple rounded-lg shadow-xs transition-all cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
