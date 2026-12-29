<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0 bg-black/50">

        <!-- Modal Dialog -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            @pengaduan-edited.window="closeModal"
            role="dialog" id="addJukir" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full max-w-2xl max-h-[90vh] flex flex-col bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden">

            <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="p-2 rounded-lg bg-blue-50 dark:bg-blue-950/50 border border-blue-200 dark:border-blue-800 text-blue-600 dark:text-blue-400">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Detail Laporan Pengaduan
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">ID Pengaduan: #{{ $this->pengaduanId }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if ($this->status == 'Selesai Diproses')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/60 rounded-lg dark:bg-emerald-950/40 dark:border-emerald-800/60 dark:text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ $this->status }}
                        </span>
                    @elseif ($this->status == 'Sedang Diproses')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-amber-700 bg-amber-50 border border-amber-200/60 rounded-lg dark:bg-amber-950/40 dark:border-amber-800/60 dark:text-amber-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            {{ $this->status }}
                        </span>
                    @elseif ($this->status == 'Belum Diproses')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-rose-700 bg-rose-50 border border-rose-200/60 rounded-lg dark:bg-rose-950/40 dark:border-rose-800/60 dark:text-rose-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                            {{ $this->status }}
                        </span>
                    @endif

                    <button type="button" @click="closeModal" class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Content Area Scrollable -->
            <div class="p-6 overflow-y-auto space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/60 rounded-lg border border-gray-200 dark:border-gray-700 space-y-2 text-xs">
                        <h5 class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Informasi Pelapor</h5>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Nama Pelapor:</span>
                            <span class="font-semibold text-gray-800 dark:text-white">{{ $this->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Telepon / WhatsApp:</span>
                            <span class="font-mono text-gray-700 dark:text-gray-300">{{ $this->telepon }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal Pengaduan:</span>
                            <span class="font-mono text-gray-700 dark:text-gray-300">{{ date('d M Y', strtotime($this->tgl_pengaduan)) }}</span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-gray-50 dark:bg-gray-700/60 rounded-lg border border-gray-200 dark:border-gray-700 space-y-2 text-xs">
                        <h5 class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Lokasi Kejadian</h5>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Titik Parkir:</span>
                            <span class="font-semibold text-gray-800 dark:text-white">{{ $this->titik }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Lokasi / Wilayah:</span>
                            <span class="text-gray-700 dark:text-gray-300">{{ $this->lokasi }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Jenis Aduan:</span>
                            <span class="font-medium text-blue-600 dark:text-blue-400">{{ $this->jenis ?? 'Umum' }}</span>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-gray-50 dark:bg-gray-700/60 rounded-lg border border-gray-200 dark:border-gray-700 text-xs space-y-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 block">Isi Pengaduan / Keluhan</span>
                    <p class="text-gray-700 dark:text-gray-200 leading-relaxed bg-white dark:bg-gray-800 p-3 rounded-lg border border-gray-200/60 dark:border-gray-700">
                        {{ $this->pesan }}
                    </p>
                </div>

                @if ($this->saran)
                    <div class="p-4 bg-emerald-50/60 dark:bg-emerald-950/30 rounded-lg border border-emerald-200/60 dark:border-emerald-800/60 text-xs space-y-1.5">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 dark:text-emerald-300 block">Catatan / Saran Petugas</span>
                        <p class="text-emerald-900 dark:text-emerald-200 leading-relaxed bg-white dark:bg-gray-800 p-3 rounded-lg border border-emerald-200/40 dark:border-emerald-800/40">
                            {{ $this->saran }}
                        </p>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    <div class="p-3 bg-gray-50/60 dark:bg-gray-700/50 rounded-lg border border-gray-200/60 dark:border-gray-700">
                        <span class="text-[10px] text-gray-400 uppercase tracking-wider block">Tgl Diproses</span>
                        <span class="font-mono font-medium text-gray-700 dark:text-gray-300 mt-0.5 block">
                            {{ $this->tgl_diproses ? date('d M Y', strtotime($this->tgl_diproses)) : '-' }}
                        </span>
                    </div>
                    <div class="p-3 bg-gray-50/60 dark:bg-gray-700/50 rounded-lg border border-gray-200/60 dark:border-gray-700">
                        <span class="text-[10px] text-gray-400 uppercase tracking-wider block">Tgl Selesai</span>
                        <span class="font-mono font-medium text-gray-700 dark:text-gray-300 mt-0.5 block">
                            {{ $this->tgl_selesai_proses ? date('d M Y', strtotime($this->tgl_selesai_proses)) : '-' }}
                        </span>
                    </div>
                    <div class="p-3 bg-gray-50/60 dark:bg-gray-700/50 rounded-lg border border-gray-200/60 dark:border-gray-700">
                        <span class="text-[10px] text-gray-400 uppercase tracking-wider block">Ditangani Oleh</span>
                        <span class="font-medium text-gray-700 dark:text-gray-300 mt-0.5 block truncate">
                            {{ $this->edited_by ?? '-' }}
                        </span>
                    </div>
                    <div class="p-3 bg-gray-50/60 dark:bg-gray-700/50 rounded-lg border border-gray-200/60 dark:border-gray-700">
                        <span class="text-[10px] text-gray-400 uppercase tracking-wider block">Dibaca Oleh</span>
                        <span class="font-medium text-gray-700 dark:text-gray-300 mt-0.5 block truncate">
                            {{ $this->read_by ?? ($this->read_at ? 'Sudah dibaca' : 'Belum dibaca') }}
                        </span>
                        @if ($this->read_at)
                            <span class="text-[10px] font-mono text-gray-400 block">
                                {{ date('d M Y H:i', strtotime($this->read_at)) }}
                            </span>
                        @endif
                    </div>
                </div>

                @if ($this->foto && $this->foto != '-')
                    <div class="text-xs">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-gray-400 block mb-2">Lampiran Bukti Foto</span>
                        <div class="rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-700 max-w-sm mx-auto">
                            <img src="{{ route('admin.berkas', ['path' => $this->foto]) }}" class="w-full h-auto object-cover max-h-72" alt="Lampiran Pengaduan">
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex items-center justify-end px-6 py-4 bg-gray-50 dark:bg-gray-800/80 border-t border-gray-200 dark:border-gray-700">
                <button @click="closeModal" aria-label="close" type="button"
                    class="px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-all cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
