<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Administrasi & Penertiban</span>
            </div>
            <div class="flex items-center gap-3">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                    Detail Klarifikasi SP
                </h2>
                @if ($suratKlarifikasi->is_lunas == 1)
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/60 rounded-lg dark:bg-emerald-950/40 dark:border-emerald-800/60 dark:text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Lunas
                    </span>
                @else
                    <span
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200/60 rounded-lg dark:bg-amber-950/40 dark:border-amber-800/60 dark:text-amber-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        Proses Pembayaran
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Jukir : <a href="{{ url('admin/jukir/' . $suratKlarifikasi->jukir->id) }}"
                    class="font-semibold text-blue-600 dark:text-blue-400 hover:underline"
                    target="_blank">{{ $suratKlarifikasi->jukir->nama_jukir }}</a>
                @if ($suratKlarifikasi->jukir->merchant)
                    ({{ $suratKlarifikasi->jukir->merchant->merchant_name }})
                @endif
                <br>
                Titik: <span
                    class="text-blue-600 dark:text-blue-400">{{ $suratKlarifikasi->jukir->lokasi->titik_parkir }} -
                    {{ $suratKlarifikasi->jukir->lokasi->lokasi_parkir }}</span>
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('peringatan.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl shadow-xs transition-all cursor-pointer">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Daftar SP</span>
            </a>

            <a href="{{ url('/admin/klarifikasi/print/' . $suratKlarifikasi->id) }}" target="_blank"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl shadow-xs transition-all cursor-pointer">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                <span>Cetak Lembar SP</span>
            </a>

            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                <button @click="openModal" wire:click="getKlarifikasi({{ $suratKlarifikasi->id }})"
                    class="p-2 text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:text-slate-400 dark:hover:text-blue-400 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 rounded-xl transition-all cursor-pointer"
                    title="Edit Klarifikasi">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
                <button @click="openModal" wire:click="deleteKlarifikasi({{ $suratKlarifikasi->id }})"
                    class="p-2 text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:text-slate-400 dark:hover:text-rose-400 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 rounded-xl transition-all cursor-pointer"
                    title="Hapus Klarifikasi">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                </button>
            @endif
        </div>
    </div>

    <!-- Data Overview Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Summary Info Table -->
        <div
            class="lg:col-span-2 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">
                    Informasi Klarifikasi Surat Peringatan
                </h3>
                <span class="text-[11px] font-mono text-slate-400">
                    {{ $suratKlarifikasi->surat_peringatan->no_sp }}
                </span>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                <div class="flex items-center justify-between p-3.5 hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <span class="text-slate-500 dark:text-slate-400">Tipe Surat</span>
                    <span
                        class="font-semibold text-slate-900 dark:text-white">{{ $suratKlarifikasi->surat_peringatan->tipe }}</span>
                </div>
                <div class="flex items-center justify-between p-3.5 hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <span class="text-slate-500 dark:text-slate-400">Tanggal Klarifikasi</span>
                    <span
                        class="font-mono text-slate-700 dark:text-slate-300">{{ date('d F Y', strtotime($suratKlarifikasi->tgl_klarifikasi)) }}</span>
                </div>

                @foreach ($suratKlarifikasi->riwayat as $riwayat)
                    <div
                        class="flex items-center justify-between p-3.5 hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                        <span class="text-slate-500 dark:text-slate-400">Kurang Setor Tahun
                            {{ $riwayat['tahun'] }}</span>
                        <span class="font-mono-num font-semibold text-rose-600 dark:text-rose-400">Rp
                            {{ number_format($riwayat['jumlah'], 0, ',', '.') }}</span>
                    </div>
                @endforeach

                <div class="flex items-center justify-between p-3.5 hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <span class="text-slate-500 dark:text-slate-400">Kompensasi</span>
                    <span class="font-mono-num font-semibold text-slate-700 dark:text-slate-300">Rp
                        {{ number_format($suratKlarifikasi->kompensasi, 0, ',', '.') }}</span>
                </div>

                <div class="flex items-center justify-between p-3.5 bg-slate-50/75 dark:bg-slate-900/50">
                    <span class="font-bold text-slate-900 dark:text-white">Jumlah Kurang Setor Final</span>
                    <span class="font-mono-num font-bold text-rose-600 dark:text-rose-400 text-sm">Rp
                        {{ number_format($suratKlarifikasi->jml_kurang_setor, 0, ',', '.') }}</span>
                </div>

                <div class="flex items-center justify-between p-3.5 hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <span class="text-slate-500 dark:text-slate-400">Total Telah Disetor</span>
                    <span class="font-mono-num font-bold text-emerald-600 dark:text-emerald-400">Rp
                        {{ number_format($suratKlarifikasi->total_bayar, 0, ',', '.') }}</span>
                </div>

                @if ($suratKlarifikasi->is_lunas == 0)
                    <div class="flex items-center justify-between p-3.5 bg-rose-50/40 dark:bg-rose-950/20">
                        <span class="font-bold text-rose-700 dark:text-rose-400">Sisa Kurang Setor</span>
                        <span class="font-mono-num font-bold text-rose-700 dark:text-rose-400">
                            Rp
                            {{ number_format($suratKlarifikasi->jml_kurang_setor - $suratKlarifikasi->total_bayar, 0, ',', '.') }}
                        </span>
                    </div>
                @endif

                <div class="flex items-center justify-between p-3.5 hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <span class="text-slate-500 dark:text-slate-400">Batas Waktu Penyetoran</span>
                    <span
                        class="font-mono text-slate-700 dark:text-slate-300">{{ date('d F Y', strtotime($suratKlarifikasi->batas_setor)) }}</span>
                </div>

                <div class="flex items-center justify-between p-3.5 hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                    <span class="text-slate-500 dark:text-slate-400">Metode Pembayaran</span>
                    <span class="font-semibold text-slate-900 dark:text-white">
                        @if ($suratKlarifikasi->cara_bayar == 'Lunas')
                            Lunas Sekaligus
                        @elseif($suratKlarifikasi->cara_bayar == 'Cicil')
                            Cicilan ({{ $suratKlarifikasi->banyak_cicilan }}x)
                        @else
                            NIHIL
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Notes & Metadata Card -->
        <div class="space-y-4">
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs text-xs space-y-3">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white">Keterangan
                    Tambahan</h4>
                <p
                    class="text-slate-600 dark:text-slate-300 leading-relaxed bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-200/60 dark:border-slate-800">
                    {{ $suratKlarifikasi->ket ?: 'Tidak ada catatan tambahan.' }}
                </p>

                <div class="pt-3 border-t border-slate-100 dark:border-slate-800 text-[11px] text-slate-400 space-y-1">
                    <div>Dibuat oleh: <strong
                            class="text-slate-700 dark:text-slate-300">{{ $suratKlarifikasi->created_by }}</strong>
                    </div>
                    <div>Waktu: <span class="font-mono">{{ $suratKlarifikasi->created_at }}</span></div>
                    @if ($suratKlarifikasi->edited_by)
                        <div class="pt-1">Diubah terakhir: <strong
                                class="text-slate-700 dark:text-slate-300">{{ $suratKlarifikasi->edited_by }}</strong>
                            ({{ $suratKlarifikasi->updated_at }})</div>
                    @endif
                </div>
            </div>

            @if ($suratKlarifikasi->cara_bayar == 'Cicil')
                <div
                    class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs text-xs space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white">Jadwal
                        Cicilan
                    </h4>
                    <div class="space-y-2">
                        @php $i = 1; @endphp
                        @foreach ($suratKlarifikasi->cicilan as $cicilan)
                            <div
                                class="flex items-center justify-between p-2.5 bg-slate-50 dark:bg-slate-800/40 rounded-lg border border-slate-200/60 dark:border-slate-800">
                                <div>
                                    <span class="font-semibold text-slate-900 dark:text-white">Cicilan
                                        #{{ $i++ }}</span>
                                    <span
                                        class="text-[11px] text-slate-400 block font-mono">{{ date('d M Y', strtotime($cicilan['tanggal'])) }}</span>
                                </div>
                                <span class="font-mono-num font-bold text-slate-700 dark:text-slate-300">
                                    Rp {{ number_format($cicilan['jumlah'], 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- History Setoran Card -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">
                    Riwayat Pembayaran / Setoran
                </h3>
            </div>

            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                <button @click="openModal" wire:click="createHistoryKlarifikasi"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Setoran</span>
                </button>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4">Tanggal Setor</th>
                        <th class="py-3 px-4 text-right">Jumlah Setor</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4">Keterangan Lain</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @forelse ($suratKlarifikasi->histori_klarifikasi as $history)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4 font-mono text-[11px] text-slate-600 dark:text-slate-300">
                                {{ date('d M Y', strtotime($history->tanggal)) }}
                            </td>
                            <td
                                class="py-3 px-4 text-right font-mono-num font-semibold text-emerald-600 dark:text-emerald-400">
                                Rp {{ number_format($history->jml_setor, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-slate-800 dark:text-slate-200">
                                {{ $history->deskripsi }}
                            </td>
                            <td class="py-3 px-4 text-slate-500 dark:text-slate-400 text-[11px]">
                                {{ $history->keterangan ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button @click="openModal" wire:click="getHistory({{ $history->id }})"
                                    class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:text-slate-400 dark:hover:text-blue-400 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
                                    title="Edit Setoran">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">
                                Belum ada riwayat setoran pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modals -->
    @if ($historyUpdate)
        @livewire('klarifikasi.histori.edit-histori-klarifikasi')
    @elseif ($historyAdd)
        @livewire('klarifikasi.histori.create-histori-klarifikasi', ['surat_klarifikasi_id' => $suratKlarifikasi->id])
    @elseif ($klarifikasiUpdate)
        @livewire('klarifikasi.edit-klarifikasi')
    @elseif ($klarifikasiDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0 bg-slate-900/60 backdrop-blur-xs">
            <!-- Modal Dialog -->
            <div @klarifikasi-deleted.window="closeModal" x-show="isModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                @keydown.escape="closeModal"
                class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden"
                role="dialog" id="modal">
                <form wire:submit.prevent="destroy({{ $klarifikasiId }})">
                    <div class="p-6">
                        <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400 mb-3">
                            <div
                                class="p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">
                                    Hapus Data Klarifikasi
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Konfirmasi penghapusan data
                                    klarifikasi</p>
                            </div>
                        </div>

                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                            Apakah Anda yakin ingin menghapus klarifikasi untuk juru parkir <strong
                                class="text-slate-900 dark:text-white font-semibold">"{{ $nama_jukir }}"</strong>?
                            Data yang dihapus tidak dapat dipulihkan.
                        </p>
                    </div>

                    <div
                        class="flex items-center justify-end gap-2.5 px-6 py-4 bg-slate-50/80 dark:bg-slate-900/80 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="closeModal"
                            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-xl shadow-xs shadow-rose-500/20 transition-all cursor-pointer">
                            Ya, Hapus Klarifikasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
