<div class="space-y-6">
    <!-- Header Page & Tombol Kembali -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('insidentil.index') }}"
                class="p-2 text-gray-500 hover:text-gray-700 bg-white dark:bg-gray-700 dark:text-gray-400 dark:hover:text-gray-200 border border-gray-200 dark:border-gray-600 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-0.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                    <span>Detail Izin Parkir Insidentil</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300">{{ $insidentil->jenis_izin }}</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                    {{ $insidentil->nama_acara }}
                </h2>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                    {{ $insidentil->lokasi_acara }} &bull; {{ date('d M Y', strtotime($insidentil->tgl_awal_acara)) }} s/d {{ date('d M Y', strtotime($insidentil->tgl_akhir_acara)) }} ({{ $insidentil->jumlah_hari }} Hari)
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            @if ($insidentil->dokumen && $insidentil->dokumen != '-')
                <a href="{{ route('admin.berkas', ['path' => $insidentil->dokumen]) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600/60 rounded-lg shadow-xs transition-all">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                    <span>Lihat Berkas Dokumen</span>
                </a>
            @endif

            @if ($insidentil->status == 'Succeed')
                <a href="{{ url('/admin/insidentil/print/' . $insidentil->id) }}" target="_blank"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:shadow-outline-purple rounded-lg shadow-xs transition-all">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                    </svg>
                    <span>Cetak Surat Izin</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Informasi Detail Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Card Data Pemohon & Perusahaan -->
        <x-card class="p-6 space-y-4">
            <div class="flex items-center gap-2 pb-3 border-b border-gray-200 dark:border-gray-700">
                <div class="w-7 h-7 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-600 dark:text-purple-100 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-gray-800 dark:text-white">Identitas Pemohon</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-gray-400 block mb-0.5">Nama Lengkap</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->nama }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Nomor Induk Kependudukan (NIK)</span>
                    <span class="font-mono-num font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->nik ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Jenis Kelamin</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->jk ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Tempat, Tanggal Lahir</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->tempat_lahir ?? '-' }}, {{ $insidentil->tgl_lahir ? date('d M Y', strtotime($insidentil->tgl_lahir)) : '-' }}</span>
                </div>
                <div class="sm:col-span-2">
                    <span class="text-gray-400 block mb-0.5">Alamat Pemohon</span>
                    <span class="font-medium text-gray-700 dark:text-gray-200">{{ $insidentil->alamat ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Nomor Telepon</span>
                    <span class="font-mono-num font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->telepon ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Pekerjaan</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->pekerjaan ?? '-' }}</span>
                </div>
            </div>

            <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                <h4 class="text-xs font-bold text-gray-700 dark:text-gray-300 mb-3">Badan Usaha / Penyelenggara</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-gray-400 block mb-0.5">Nama Perusahaan</span>
                        <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->nama_perusahaan ?? 'Perorangan' }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block mb-0.5">NPWP Perusahaan</span>
                        <span class="font-mono-num font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->npwp_perusahaan ?? '-' }}</span>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-gray-400 block mb-0.5">Alamat Kantor / Perusahaan</span>
                        <span class="font-medium text-gray-700 dark:text-gray-200">{{ $insidentil->alamat_perusahaan ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </x-card>

        <!-- Card Data Acara & Lokasi Parkir -->
        <x-card class="p-6 space-y-4">
            <div class="flex items-center gap-2 pb-3 border-b border-gray-200 dark:border-gray-700">
                <div class="w-7 h-7 rounded-full bg-green-100 dark:bg-green-500 text-green-500 dark:text-green-100 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-gray-800 dark:text-white">Rincian Acara & Lokasi</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-gray-400 block mb-0.5">Nama Acara</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->nama_acara }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Lokasi Acara</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->lokasi_acara }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Waktu Operasional Acara</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->waktu_acara ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Durasi Penyelenggaraan</span>
                    <span class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">{{ $insidentil->jumlah_hari }} Hari</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Lokasi Khusus Parkir</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->lokasi_parkir ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Estimasi Luas Lokasi</span>
                    <span class="font-mono-num font-semibold text-gray-700 dark:text-gray-200">{{ number_format($insidentil->luas_lokasi) }} m²</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Kriteria Lokasi Parkir</span>
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $insidentil->kriteria_lokasi ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block mb-0.5">Status Pengesahan</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold {{ $insidentil->status == 'Succeed' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' }}">
                        {{ $insidentil->status }}
                    </span>
                </div>
            </div>

            @if ($insidentil->status == 'Succeed')
                <div class="pt-4 border-t border-gray-200 dark:border-gray-700 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-gray-400 block mb-0.5">Nomor Surat Keputusan</span>
                        <span class="font-mono-num font-bold text-gray-800 dark:text-white">{{ $insidentil->no_surat }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 block mb-0.5">Tanggal Surat Diterbitkan</span>
                        <span class="font-mono-num text-gray-700 dark:text-gray-200">{{ \Carbon\Carbon::parse($insidentil->tgl_surat)->format('d M Y') }}</span>
                    </div>
                </div>
            @endif
        </x-card>
    </div>

    <!-- Potensi & Setoran Retribusi (Jika Ada) -->
    @if ($insidentil->jenis_izin == 'Retribusi')
        <x-card class="p-6">
            <div class="flex items-center gap-2 pb-4 border-b border-gray-200 dark:border-gray-700 mb-4">
                <div class="w-7 h-7 rounded-full bg-orange-100 dark:bg-orange-500 text-orange-500 dark:text-orange-100 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Perhitungan Potensi & Kewajiban Setoran</h3>
                    <p class="text-[11px] text-gray-400">Rincian potensi harian dan total nominal retribusi yang wajib disetorkan</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
                <div class="p-3 sm:p-3.5 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-700">
                    <span class="text-[11px] text-gray-400 block">Potensi Roda 2 / Hari</span>
                    <span class="text-sm sm:text-base font-bold font-mono-num text-gray-800 dark:text-white mt-1 block break-words">
                        {{ number_format($insidentil->r2) }} knd
                    </span>
                </div>
                <div class="p-3 sm:p-3.5 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-700">
                    <span class="text-[11px] text-gray-400 block">Potensi Roda 4 / Hari</span>
                    <span class="text-sm sm:text-base font-bold font-mono-num text-gray-800 dark:text-white mt-1 block break-words">
                        {{ number_format($insidentil->r4) }} knd
                    </span>
                </div>
                <div class="p-3 sm:p-3.5 rounded-lg bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-700">
                    <span class="text-[11px] text-gray-400 block">Total Potensi ({{ $insidentil->jumlah_hari }} Hari)</span>
                    <span class="text-sm sm:text-base font-bold font-mono-num text-gray-800 dark:text-white mt-1 block break-words">
                        Rp {{ number_format($insidentil->potensi) }}
                    </span>
                </div>
                <div class="p-3 sm:p-3.5 rounded-lg bg-blue-50/70 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/50">
                    <span class="text-[11px] text-blue-600 dark:text-blue-400 font-semibold block">Wajib Setor Kas Daerah</span>
                    <span class="text-sm sm:text-base font-bold font-mono-num text-blue-700 dark:text-blue-300 mt-1 block break-words">
                        Rp {{ number_format($insidentil->setoran) }}
                    </span>
                </div>
            </div>

            <!-- Tabel Riwayat Pembayaran / Transaksi Insidentil -->
            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <h4 class="text-xs font-bold text-gray-800 dark:text-white uppercase tracking-wider">
                        Riwayat Pembayaran Retribusi
                    </h4>
                    @if ($insidentil->status == 'Unpaid')
                        <button @click="openModal" wire:click="createTransInsidentil"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple rounded-lg transition-all cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Input Pembayaran</span>
                        </button>
                    @endif
                </div>

                @if ($insidentil->status == 'Unpaid')
                    <div class="p-4 rounded-lg border border-amber-200 dark:border-amber-900/50 bg-amber-50/60 dark:bg-amber-950/20 text-xs text-amber-800 dark:text-amber-300 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            </svg>
                            <span>Retribusi izin ini belum dibayarkan. Silakan tambahkan transaksi pembayaran untuk memvalidasi izin.</span>
                        </div>
                    </div>
                @else
                    <div class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-700 text-[11px] font-bold text-gray-500 uppercase whitespace-nowrap">
                                        <th class="py-2.5 px-4">Tgl Transaksi</th>
                                        <th class="py-2.5 px-4">ID Transaksi / Ref</th>
                                        <th class="py-2.5 px-4">Penerbit (Issuer)</th>
                                        <th class="py-2.5 px-4 text-right">Nominal Setor</th>
                                        <th class="py-2.5 px-4 text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse ($insidentil->trans_insidentil as $trx)
                                        <tr>
                                            <td class="py-2.5 px-4 font-mono-num text-gray-700 dark:text-gray-300 whitespace-nowrap">{{ $trx->tgl_transaksi }}</td>
                                            <td class="py-2.5 px-4 font-mono-num text-gray-500 whitespace-nowrap">{{ $trx->trx_id }}</td>
                                            <td class="py-2.5 px-4 text-gray-700 dark:text-gray-200 whitespace-nowrap">{{ $trx->issuer ?? '-' }}</td>
                                            <td class="py-2.5 px-4 text-right font-mono-num font-bold text-gray-800 dark:text-white whitespace-nowrap">Rp {{ number_format($trx->jumlah) }}</td>
                                            <td class="py-2.5 px-4 text-center whitespace-nowrap">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                                    {{ $trx->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-6 text-center text-gray-400">Belum ada rincian transaksi</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </x-card>
    @endif

    <!-- Modals Transaksi Insidentil -->
    @if ($transInsidentilAdd)
        @livewire('insidentil.transaksi.create-trans-insidentil', ['insidentil_id' => $insidentil->id])
    @elseif ($transInsidentilUpdate)
        @livewire('insidentil.transaksi.edit-trans-insidentil')
    @endif
</div>
