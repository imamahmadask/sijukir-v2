<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Pendapatan Pajak Daerah</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Data Pajak Parkir
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Monitoring objek pajak parkir khusus, rekomendasi teknis, kapasitas SRP, dan penetapan tarif.
            </p>
        </div>

        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
            <div class="flex items-center gap-2">
                <a href="{{ route('pajak-parkir.create') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Objek Pajak</span>
                </a>
            </div>
        @endif
    </div>


    <!-- 4 Kartu Metrik Utama Objek Pajak (Clean Minimalist White/Blue) -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Objek -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Objek Pajak</span>
                <span class="p-1.5 rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900 dark:text-white font-mono-num">{{ $stats['total'] }}</div>
                <p class="text-[11px] text-blue-600 dark:text-blue-400 font-medium mt-0.5">Titik usaha terdaftar</p>
            </div>
        </div>

        <!-- Perorangan -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Perorangan</span>
                <span
                    class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900 dark:text-white font-mono-num">{{ $stats['perorangan'] }}
                </div>
                <p class="text-[11px] text-slate-400 mt-0.5">Pengelolaan pribadi</p>
            </div>
        </div>

        <!-- Pihak Ketiga -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pihak Ketiga (Vendor)</span>
                <span class="p-1.5 rounded-lg bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900 dark:text-white font-mono-num">
                    {{ $stats['pihak_ketiga'] }}</div>
                <p class="text-[11px] text-slate-400 mt-0.5">Kerjasama operator</p>
            </div>
        </div>

        <!-- Pemilik Usaha -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pemilik Usaha</span>
                <span class="p-1.5 rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.614A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.015a2.993 2.993 0 0 0 2.25 1.015c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.246-1.247A2.99 2.99 0 0 1 6.37 3h11.26a2.99 2.99 0 0 1 2.122.882l1.246 1.247a3.004 3.004 0 0 1-.621 4.72" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900 dark:text-white font-mono-num">
                    {{ $stats['pemilik_usaha'] }}</div>
                <p class="text-[11px] text-slate-400 mt-0.5">Fasilitas gedung sendiri</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <!-- Search -->
            <div class="lg:col-span-5 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama objek, pengelola, alamat..." class="form-input !pl-10 text-xs" />
            </div>

            <!-- Status Pengelolaan -->
            <div class="lg:col-span-3">
                <select wire:model.live="status_pengelolaan" class="form-select text-xs">
                    <option value="">Semua Status Pengelolaan</option>
                    <option value="Pemilik Usaha">Pemilik Usaha</option>
                    <option value="Pihak Ketiga">Pihak Ketiga</option>
                    <option value="Perorangan">Perorangan</option>
                </select>
            </div>

            <!-- Rekomendasi -->
            <div class="lg:col-span-2">
                <select wire:model.live="is_rekomendasi" class="form-select text-xs">
                    <option value="">Semua Rekomendasi</option>
                    <option value="1">Ada Rekomendasi</option>
                    <option value="0">Belum Ada</option>
                </select>
            </div>

            <!-- Per Page -->
            <div class="lg:col-span-2">
                <select wire:model.live="perPage" class="form-select text-xs">
                    <option value="10">10 Baris</option>
                    <option value="25">25 Baris</option>
                    <option value="50">50 Baris</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Data Table Container -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Daftar Objek Pajak Parkir</h3>
            <span class="text-xs text-slate-500 dark:text-slate-400 font-mono-num">Total: <b
                    class="text-slate-900 dark:text-white">{{ $pajakParkirs->total() }}</b> Objek</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr
                        class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/50 dark:bg-slate-800/40">
                        <th class="py-3 px-3 text-center">No</th>
                        <th class="py-3 px-4">Nama Objek & Alamat</th>
                        <th class="py-3 px-4">Pengelola</th>
                        <th class="py-3 px-3">Status Pengelolaan</th>
                        <th class="py-3 px-3 text-center">Kapasitas (SRP)</th>
                        <th class="py-3 px-3 text-right">Tarif</th>
                        <th class="py-3 px-3 text-center">Rekomendasi</th>
                        <th class="py-3 px-3 text-center">Dokumen</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @forelse ($pajakParkirs as $data)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-3 py-3 text-center font-mono-num text-slate-500 dark:text-slate-400">
                                {{ $loop->iteration + $pajakParkirs->firstItem() - 1 }}
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('pajak-parkir.detail', $data->id) }}"
                                    class="font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">
                                    {{ $data->nama_objek }}
                                </a>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5"
                                    title="{{ $data->alamat_objek }}">
                                    {{ Str::limit($data->alamat_objek, 40) }}
                                </p>
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-800 dark:text-slate-200">
                                {{ $data->nama_pengelola }}
                            </td>
                            <td class="px-3 py-3">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/50 dark:border-slate-700/50">
                                    {{ $data->status_pengelolaan }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-center font-mono-num">
                                <span class="text-xs text-slate-700 dark:text-slate-300 block">R2:
                                    <b>{{ $data->srp['roda2'] ?? 0 }}</b></span>
                                <span class="text-xs text-slate-700 dark:text-slate-300 block">R4:
                                    <b>{{ $data->srp['roda4'] ?? 0 }}</b></span>
                            </td>
                            <td class="px-3 py-3 text-right font-mono-num whitespace-nowrap">
                                <span class="text-xs text-slate-700 dark:text-slate-300 block">R2: Rp.
                                    {{ number_format($data->tarif['roda2'] ?? 0) }}</span>
                                <span class="text-xs text-slate-700 dark:text-slate-300 block">R4: Rp.
                                    {{ number_format($data->tarif['roda4'] ?? 0) }}</span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    @if ($data->is_rekomendasi == 1)
                                        <span
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-800/50">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Ada
                                        </span>
                                        @if ($data->file_rekomendasi)
                                            <a href="{{ Storage::url($data->file_rekomendasi) }}" target="_blank"
                                                class="p-1 rounded text-blue-600 hover:bg-blue-50 dark:hover:bg-slate-800"
                                                title="Unduh Rekomendasi">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                                </svg>
                                            </a>
                                        @endif
                                    @else
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300 border border-rose-200/50 dark:border-rose-800/50">
                                            Tidak Ada
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-3 py-3 text-center">
                                @if ($data->file_document)
                                    <a href="{{ Storage::url($data->file_document) }}" target="_blank"
                                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                                        </svg>
                                        <span>Berkas</span>
                                    </a>
                                @else
                                    <span class="text-slate-400 dark:text-slate-500 text-[11px]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('pajak-parkir.edit', $data->id) }}"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:text-slate-400 dark:hover:text-blue-400 dark:hover:bg-slate-800 transition-colors"
                                            title="Edit Objek Pajak">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </a>
                                        <button wire:click="delete({{ $data->id }})"
                                            onclick="confirm('Apakah Anda yakin ingin menghapus data objek pajak ini?') || event.stopImmediatePropagation()"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:text-slate-400 dark:hover:text-rose-400 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                                            title="Hapus Objek Pajak">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                @else
                                    <a href="{{ route('pajak-parkir.detail', $data->id) }}"
                                        class="p-1.5 inline-flex rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:text-slate-400 dark:hover:text-blue-400 dark:hover:bg-slate-800 transition-colors"
                                        title="Detail Objek Pajak">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada data objek pajak parkir yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/40 dark:bg-slate-900/40">
            {{ $pajakParkirs->links() }}
        </div>
    </div>
</div>
