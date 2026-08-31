<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Dialog -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @korlap-edited.window="closeModal"
            role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal" @click.away="closeModal"
            class="w-full max-w-lg bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                            Edit Koordinator Lapangan
                        </h3>
                        <p class="text-[11px] text-slate-400">Perbarui data koordinator {{ $nama }}</p>
                    </div>
                </div>
                <button type="button" @click="closeModal"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:text-slate-200 dark:hover:bg-slate-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <form wire:submit.prevent="editKorlap" class="flex flex-col flex-1 overflow-hidden">
                <div class="p-5 overflow-y-auto space-y-4 text-xs">
                    <!-- Nama Lengkap -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="nama" type="text" placeholder="Masukkan nama lengkap..."
                            class="form-input text-xs" />
                        @error('nama')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <!-- Grid NIK & Telepon -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                NIK <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="nik" type="text" placeholder="16 digit NIK..."
                                class="form-input text-xs font-mono-num" />
                            @error('nik')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                No. Telepon / WA <span class="text-rose-500">*</span>
                            </label>
                            <input wire:model="telepon" type="text" placeholder="08xxxxxxxxxx"
                                class="form-input text-xs font-mono-num" />
                            @error('telepon')
                                <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                            @enderror
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Alamat Domisili
                        </label>
                        <input wire:model="alamat" type="text" placeholder="Alamat domisili lengkap..."
                            class="form-input text-xs" />
                        @error('alamat')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <!-- Status ASN -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                            Status Kepegawaian <span class="text-rose-500">*</span>
                        </label>
                        <select name="status" wire:model="status" class="form-select text-xs">
                            <option value="">-- Pilih Status --</option>
                            <option value="ASN">ASN (PNS / PPPK)</option>
                            <option value="Non-ASN">Non-ASN (Honorer / Kontrak)</option>
                        </select>
                        @error('status')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>

                    <!-- Foto Korlap -->
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-slate-200 mb-1">
                            Foto Profil Korlap <span class="text-[11px] font-normal text-slate-400">(Maks. 2MB)</span>
                        </label>
                        <input wire:model="foto" type="file"
                            class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />
                        @if (isset($foto) && is_string($foto))
                            <div class="mt-2 flex items-center gap-3 p-2 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-100 dark:border-slate-800">
                                <img src="/storage/{{ $foto }}" class="w-14 h-14 rounded-lg object-cover border border-slate-200 dark:border-slate-700" alt="Foto Saat Ini">
                                <span class="text-[11px] text-slate-500 dark:text-slate-400">Foto profil saat ini</span>
                            </div>
                        @elseif(isset($foto) && !is_string($foto))
                            <div class="mt-2 flex items-center gap-3 p-2 bg-slate-50 dark:bg-slate-800/60 rounded-xl border border-slate-100 dark:border-slate-800">
                                <img src="{{ $foto->temporaryUrl() }}" class="w-14 h-14 rounded-lg object-cover border border-slate-200 dark:border-slate-700" alt="Foto Baru">
                                <span class="text-[11px] text-slate-500 dark:text-slate-400">Foto baru terpilih</span>
                            </div>
                        @endif
                        @error('foto')
                            <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                        @enderror
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex items-center justify-end gap-2.5 px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                    <button @click="closeModal" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        <svg wire:loading wire:target="editKorlap" class="w-3.5 h-3.5 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Perbarui Korlap</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
