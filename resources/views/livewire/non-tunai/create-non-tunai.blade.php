<div x-data="{
    isModalOpen: false,
    isProcessing: false,
    closeModal() {
        if (this.isProcessing) {
            return;
        }
        this.isModalOpen = false;
    }
}"
@close-modal.window="isProcessing = false; isModalOpen = false"
@import-error.window="isProcessing = false">

    <!-- Trigger Button -->
    <button @click="isModalOpen = true; isProcessing = false" type="button"
        class="inline-flex items-center justify-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200/80 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700/60 rounded-xl shadow-xs transition-all cursor-pointer">
        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
        </svg>
        <span>Import Settlement QRIS</span>
    </button>

    <!-- Modal Dialog Backdrop & Container -->
    <div x-show="isModalOpen" x-cloak
        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        :class="{ 'cursor-wait': isProcessing }"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Card -->
        <div x-show="isModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @keydown.escape.window="closeModal()"
            class="relative w-full max-w-lg bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden flex flex-col max-h-[90vh]">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                            Import Settlement QRIS
                        </h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Unggah berkas rekonsiliasi transaksi non-tunai</p>
                    </div>
                </div>
                <!-- Close Button (Hidden during processing) -->
                <button type="button" @click="closeModal()" wire:loading.remove wire:target="addTransNonTunai"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:text-slate-200 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- STATE 1: DEDICATED PROCESSING VIEW (Only shown while addTransNonTunai is active) -->
            <div wire:loading.flex wire:target="addTransNonTunai"
                class="flex-col items-center justify-center text-center p-8 sm:p-12 w-full flex-1">
                
                <!-- Spinner Icon -->
                <div class="w-16 h-16 rounded-2xl bg-blue-50 dark:bg-blue-950/60 border border-blue-200/80 dark:border-blue-800/80 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-md shadow-blue-500/10 ring-4 ring-blue-100 dark:ring-blue-900/30 mx-auto mb-5">
                    <svg class="w-8 h-8 animate-spin text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>

                <!-- Status Heading & Description -->
                <h3 class="text-base font-bold text-slate-900 dark:text-white tracking-tight">
                    Menginjeksi Data Settlement
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 max-w-sm leading-relaxed mx-auto">
                    Sedang memproses baris transaksi, memvalidasi data merchant, dan menyinkronkan setoran jukir ke sistem...
                </p>

                <!-- Animated Line Progress -->
                <div class="w-56 sm:w-64 h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden mt-6 relative shadow-inner mx-auto">
                    <div class="h-full bg-blue-600 rounded-full animate-pulse w-full"></div>
                </div>

                <!-- Caution Pill -->
                <div class="mt-6 px-3.5 py-1.5 rounded-full bg-amber-50 dark:bg-amber-950/50 border border-amber-200/80 dark:border-amber-800/80 text-amber-700 dark:text-amber-300 text-[11px] font-medium inline-flex items-center gap-1.5 shadow-2xs mx-auto">
                    <svg class="w-3.5 h-3.5 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <span>Mohon tunggu sejenak & jangan tutup halaman</span>
                </div>
            </div>

            <!-- STATE 2: FORM VIEW (Completely hidden while addTransNonTunai is active) -->
            <div wire:loading.remove wire:target="addTransNonTunai" class="flex flex-col flex-1 overflow-hidden">
                <form wire:submit.prevent="addTransNonTunai" @submit="isProcessing = true" class="flex flex-col flex-1 overflow-hidden">
                    <div class="p-5 sm:p-6 space-y-4 flex-1 overflow-y-auto">
                        <!-- Informational Box: Format & Latest Import -->
                        <div class="p-3.5 sm:p-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200/70 dark:border-slate-700/60 space-y-2">
                            <div class="flex items-start gap-2.5 text-xs text-slate-600 dark:text-slate-300">
                                <svg class="w-4 h-4 text-blue-500 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                </svg>
                                <div>
                                    <p class="font-semibold text-slate-800 dark:text-slate-200">Format Berkas yang Didukung</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5 leading-relaxed">
                                        Berkas ekspor settlement dari portal merchant QREN / PTEN atau Bank Persepsi berformat <span class="font-semibold text-blue-600 dark:text-blue-400">.xls</span>, <span class="font-semibold text-blue-600 dark:text-blue-400">.xlsx</span>, <span class="font-semibold text-blue-600 dark:text-blue-400">.csv</span>, atau <span class="font-semibold text-blue-600 dark:text-blue-400">.txt</span> (Maks. 20MB).
                                    </p>
                                </div>
                            </div>

                            @if ($latestFile)
                                <div class="pt-2 border-t border-slate-200/60 dark:border-slate-700/60 flex flex-wrap items-center justify-between gap-1 text-[11px] text-slate-500 dark:text-slate-400">
                                    <span>Terakhir diimpor:</span>
                                    <span class="font-medium font-mono text-slate-800 dark:text-slate-200">{{ $latestFile->filename }} ({{ date('d M Y H:i', strtotime($latestFile->date)) }})</span>
                                </div>
                            @endif
                        </div>

                        <!-- File Input Box -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-200 mb-1.5">
                                Pilih File Settlement <span class="text-rose-500">*</span>
                            </label>

                            <div class="relative group" x-data>
                                <!-- Hidden Native File Input -->
                                <input type="file" x-ref="fileInput" wire:model="file_non_tunai" accept=".xls,.xlsx,.csv,.txt" class="hidden" />

                                <!-- Sub-state A: Uploading File to Server (Temporary Upload) -->
                                <div wire:loading.flex wire:target="file_non_tunai"
                                    class="border-2 border-dashed border-blue-400 dark:border-blue-500 bg-blue-50/30 dark:bg-blue-950/20 rounded-xl p-6 flex-col items-center justify-center min-h-[140px] text-center">
                                    <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-2 shadow-xs mx-auto">
                                        <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </div>
                                    <p class="text-xs font-bold text-slate-800 dark:text-slate-200">
                                        Mengunggah Berkas ke Server...
                                    </p>
                                    <p class="text-[11px] text-blue-600 dark:text-blue-400 mt-0.5 font-medium">
                                        Mohon tunggu sebentar
                                    </p>
                                </div>

                                <!-- Sub-state B: Idle / File Ready -->
                                <div wire:loading.remove wire:target="file_non_tunai">
                                    @if ($file_non_tunai)
                                        <!-- Selected File Card (Clean Horizontal Layout) -->
                                        <div class="p-3.5 sm:p-4 bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200/80 dark:border-emerald-800/80 rounded-xl flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <div class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                                    </svg>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white truncate">
                                                        {{ is_string($file_non_tunai) ? $file_non_tunai : $file_non_tunai->getClientOriginalName() }}
                                                    </p>
                                                    <div class="flex items-center gap-1.5 text-[11px] text-emerald-600 dark:text-emerald-400 mt-0.5">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                        </svg>
                                                        <span>Berkas Siap Diinjeksi</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <button type="button" @click="$refs.fileInput.click()"
                                                    class="px-2.5 py-1 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg hover:bg-slate-50 transition-colors cursor-pointer shadow-xs">
                                                    Ganti
                                                </button>
                                                <button type="button" wire:click="resetFile"
                                                    class="px-2.5 py-1 text-xs font-semibold text-rose-600 dark:text-rose-400 hover:text-rose-700 bg-rose-50 dark:bg-rose-950/50 border border-rose-200/80 dark:border-rose-900/50 rounded-lg hover:bg-rose-100 transition-colors cursor-pointer">
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    @else
                                        <!-- Empty Dropzone -->
                                        <div @click="$refs.fileInput.click()"
                                            class="border-2 border-dashed border-slate-200 dark:border-slate-700 hover:border-blue-400 dark:hover:border-blue-500 bg-slate-50/50 dark:bg-slate-800/30 hover:bg-blue-50/30 dark:hover:bg-blue-950/20 rounded-xl p-6 text-center transition-all cursor-pointer flex flex-col items-center justify-center min-h-[140px] group">
                                            <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-2 group-hover:scale-110 transition-transform shadow-xs mx-auto">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                                </svg>
                                            </div>
                                            <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">
                                                <span class="text-blue-600 dark:text-blue-400 group-hover:underline">Pilih Berkas Settlement</span>
                                                <span class="text-slate-400 font-normal">atau seret berkas ke sini</span>
                                            </p>
                                            <p class="text-[11px] text-slate-400 mt-1">
                                                Format .xls, .xlsx, .csv, atau .txt (Maks. 20 MB)
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @error('file_non_tunai')
                                <span class="text-[11px] text-rose-500 mt-1.5 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="flex items-center justify-end gap-2.5 px-5 sm:px-6 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                        <button type="button" @click="closeModal()"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            @disabled(!$file_non_tunai)
                            class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                            </svg>
                            <span>Mulai Inject & Sinkron</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
