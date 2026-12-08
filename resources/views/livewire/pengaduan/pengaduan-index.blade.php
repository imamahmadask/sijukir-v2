<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Layanan Publik & Administrasi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                Pengaduan Masyarakat
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Monitoring laporan, aduan parkir, tindak lanjut, dan status penanganan keluhan masyarakat.
            </p>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    <x-flash-message />

    <!-- Executive Stat Cards (Dashboard Pattern) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Total Pengaduan -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Total Pengaduan</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-blue-100 dark:bg-blue-500 text-blue-500 dark:text-blue-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.502 49.188 49.188 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-gray-800 dark:text-white font-mono-num">{{ number_format($stats['total']) }}</span>
                <span class="text-[11px] sm:text-xs text-gray-400 font-medium">Laporan Masuk</span>
            </div>
        </x-card>

        <!-- Belum Diproses -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Belum Diproses</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-red-100 dark:bg-red-500 text-red-500 dark:text-red-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-rose-600 dark:text-rose-400 font-mono-num">{{ number_format($stats['belum']) }}</span>
                <span class="text-[11px] sm:text-xs text-rose-500 font-medium">Menunggu Verifikasi</span>
            </div>
        </x-card>

        <!-- Sedang Diproses -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Sedang Diproses</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-orange-100 dark:bg-orange-500 text-orange-500 dark:text-orange-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-amber-600 dark:text-amber-400 font-mono-num">{{ number_format($stats['proses']) }}</span>
                <span class="text-[11px] sm:text-xs text-amber-600 dark:text-amber-400 font-medium">Tindak Lanjut</span>
            </div>
        </x-card>

        <!-- Selesai Diproses -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Selesai Ditangani</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-green-100 dark:bg-green-500 text-green-500 dark:text-green-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-emerald-600 dark:text-emerald-400 font-mono-num">{{ number_format($stats['selesai']) }}</span>
                <span class="text-[11px] sm:text-xs text-emerald-600 dark:text-emerald-400 font-medium">Terselesaikan</span>
            </div>
        </x-card>
    </div>

    <!-- Filter Bar Responsive Toolbar -->
    <x-card class="p-3 sm:p-4">
        <div class="grid grid-cols-2 sm:flex sm:flex-row sm:items-center gap-2.5 sm:gap-3">
            <!-- Search Kolom -->
            <div class="relative col-span-2 sm:flex-1 min-w-0">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" name="search" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama pelapor, titik, isi aduan..."
                    class="form-input !pl-10 text-xs w-full" />

                @if(!empty($search))
                    <button type="button" wire:click="$set('search', '')"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>

            <!-- Status Filter Dropdown -->
            <div class="w-full sm:w-52 sm:shrink-0">
                <select name="filterStatus" wire:model.live="filterStatus" class="form-select text-xs w-full">
                    <option value="">Semua Status</option>
                    <option value="Belum Diproses">Belum Diproses</option>
                    <option value="Sedang Diproses">Sedang Diproses</option>
                    <option value="Selesai Diproses">Selesai Diproses</option>
                </select>
            </div>

            <!-- Per Page Selector Dropdown -->
            <div class="w-full sm:w-28 sm:shrink-0">
                <select name="perPage" wire:model.live="perPage" class="form-select text-xs w-full">
                    <option value="10">10 Baris</option>
                    <option value="25">25 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="100">100 Baris</option>
                </select>
            </div>

            <!-- Reset Filter Button -->
            @if(!empty($search) || !empty($filterStatus))
                <button type="button" wire:click="resetFilter" title="Reset Filter"
                    class="col-span-2 sm:col-span-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:text-rose-600 dark:hover:text-rose-400 bg-gray-100 dark:bg-gray-700 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-lg transition-all cursor-pointer shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Reset</span>
                </button>
            @endif

            <!-- Ringkasan Info Total Aduan -->
            <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400 shrink-0 whitespace-nowrap pl-2 hidden md:block">
                Total: <span class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">{{ $pengaduans->total() }}</span> Data
            </div>
        </div>
    </x-card>

    <!-- Data Table Card -->
    <x-card class="overflow-hidden">
        <!-- Tampilan Mobile: Card List (< md) -->
        <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($pengaduans as $pengaduan)
                <div class="p-3.5 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-gray-800 dark:text-white truncate">
                                {{ in_array(Auth::user()->role, ['admin', 'user'], true) ? $pengaduan->nama : \App\Support\PdpMasker::maskName($pengaduan->nama) }}
                            </p>
                            <p class="text-[11px] text-gray-400 font-mono">
                                {{ in_array(Auth::user()->role, ['admin', 'user'], true) ? $pengaduan->telepon : \App\Support\PdpMasker::maskPhone($pengaduan->telepon) }}
                                &bull; {{ date('d M Y', strtotime($pengaduan->created_at)) }}
                            </p>
                        </div>
                        <div class="shrink-0">
                            @if ($pengaduan->status == 'Selesai Diproses')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/60 rounded-lg dark:bg-emerald-950/40 dark:border-emerald-800/60 dark:text-emerald-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Selesai
                                </span>
                            @elseif ($pengaduan->status == 'Sedang Diproses')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold text-amber-700 bg-amber-50 border border-amber-200/60 rounded-lg dark:bg-amber-950/40 dark:border-amber-800/60 dark:text-amber-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Diproses
                                </span>
                            @elseif ($pengaduan->status == 'Belum Diproses')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold text-rose-700 bg-rose-50 border border-rose-200/60 rounded-lg dark:bg-rose-950/40 dark:border-rose-800/60 dark:text-rose-300">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Belum
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium text-gray-600 bg-gray-100 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                    {{ $pengaduan->status }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="text-xs">
                        <p class="font-semibold text-gray-700 dark:text-gray-200">{{ $pengaduan->titik }}</p>
                        <p class="text-[11px] text-gray-400">{{ $pengaduan->lokasi }}</p>
                    </div>

                    <p class="text-xs text-gray-600 dark:text-gray-300 line-clamp-2">
                        {{ $pengaduan->pesan }}
                    </p>

                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100 dark:border-gray-700/60">
                        <button @click="openModal" wire:click="detailPengaduan({{ $pengaduan->id }})"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 text-[11px] font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <span>Detail</span>
                        </button>
                        @if (Gate::allows('manage-data'))
                            <button @click="openModal" wire:click="getPengaduan({{ $pengaduan->id }})"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 text-[11px] font-semibold text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 border border-amber-200/60 dark:border-amber-800/60 hover:bg-amber-100 rounded-lg transition-colors cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                                <span>Tindak Lanjut</span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-gray-400">
                    Belum ada data pengaduan masuk.
                </div>
            @endforelse
        </div>

        <!-- Tampilan Desktop: Tabel Lengkap (>= md) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Tgl Pengaduan</th>
                        <th class="py-3.5 px-4">Nama Pelapor</th>
                        <th class="py-3.5 px-4">Titik Parkir & Lokasi</th>
                        <th class="py-3.5 px-4">Isi Pengaduan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                    @forelse ($pengaduans as $pengaduan)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="py-3 px-4 font-mono text-[11px] text-gray-600 dark:text-gray-300">
                                {{ date('d M Y', strtotime($pengaduan->created_at)) }}
                            </td>

                            <td class="py-3 px-4">
                                <p class="font-semibold text-gray-800 dark:text-white">
                                    {{ in_array(Auth::user()->role, ['admin', 'user'], true) ? $pengaduan->nama : \App\Support\PdpMasker::maskName($pengaduan->nama) }}
                                </p>
                                <p class="text-[11px] text-gray-400 font-mono">
                                    {{ in_array(Auth::user()->role, ['admin', 'user'], true) ? $pengaduan->telepon : \App\Support\PdpMasker::maskPhone($pengaduan->telepon) }}
                                </p>
                            </td>

                            <td class="py-3 px-4">
                                <p class="font-semibold text-gray-800 dark:text-white">
                                    {{ Str::limit($pengaduan->titik, 28) }}
                                </p>
                                <p class="text-[11px] text-gray-400">
                                    {{ Str::limit($pengaduan->lokasi, 30) }}
                                </p>
                            </td>

                            <td class="py-3 px-4 text-gray-600 dark:text-gray-300 max-w-xs">
                                <p class="truncate" title="{{ $pengaduan->pesan }}">
                                    {{ $pengaduan->pesan }}
                                </p>
                            </td>

                            <td class="py-3 px-4 text-center">
                                @if ($pengaduan->status == 'Selesai Diproses')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/60 rounded-lg dark:bg-emerald-950/40 dark:border-emerald-800/60 dark:text-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $pengaduan->status }}
                                    </span>
                                @elseif ($pengaduan->status == 'Sedang Diproses')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-amber-700 bg-amber-50 border border-amber-200/60 rounded-lg dark:bg-amber-950/40 dark:border-amber-800/60 dark:text-amber-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        {{ $pengaduan->status }}
                                    </span>
                                @elseif ($pengaduan->status == 'Belum Diproses')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-rose-700 bg-rose-50 border border-rose-200/60 rounded-lg dark:bg-rose-950/40 dark:border-rose-800/60 dark:text-rose-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        {{ $pengaduan->status }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-medium text-gray-600 bg-gray-100 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                        {{ $pengaduan->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button @click="openModal" wire:click="detailPengaduan({{ $pengaduan->id }})"
                                        class="p-1.5 text-gray-500 hover:text-purple-600 hover:bg-purple-50 dark:text-gray-400 dark:hover:text-blue-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                                        title="Detail Pengaduan">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </button>

                                    @if (Gate::allows('manage-data'))
                                        <button @click="openModal" wire:click="getPengaduan({{ $pengaduan->id }})"
                                            class="p-1.5 text-gray-500 hover:text-amber-600 hover:bg-amber-50 dark:text-gray-400 dark:hover:text-amber-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                                            title="Tindak Lanjut / Ubah Status">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">
                                Belum ada data pengaduan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200 dark:border-gray-700">
            {{ $pengaduans->links() }}
        </div>
    </x-card>

    <!-- Modals -->
    @if ($pengaduanUpdate)
        @livewire('pengaduan.edit-pengaduan', ['pengaduanId' => $editPengaduanId], key('edit-pengaduan-' . $editPengaduanId . '-' . $editPengaduanNonce))
    @elseif ($pengaduanDetail)
        @livewire('pengaduan.pengaduan-detail', ['pengaduanId' => $detailPengaduanId], key('detail-pengaduan-' . $detailPengaduanId . '-' . $detailPengaduanNonce))
    @endif
</div>
