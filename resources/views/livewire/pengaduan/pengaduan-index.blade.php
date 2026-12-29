<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Layanan Publik &amp; Administrasi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                Pengaduan Masyarakat
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Monitoring laporan, aduan parkir, tindak lanjut, dan status penanganan keluhan masyarakat.
            </p>
        </div>

        @if ($isAdmin && $unreadCount > 0)
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" wire:click="markAllAsRead"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-lg shadow-xs transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    <span>Tandai Semua Dibaca ({{ $unreadCount > 99 ? '99+' : $unreadCount }})</span>
                </button>
            </div>
        @endif
    </div>

    <!-- Alert Notifikasi -->
    <x-flash-message />

    <!-- Executive Stat Cards (Clickable Filters) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Total Pengaduan -->
        <button type="button" wire:click="setFilterStatus('all')" class="text-left w-full cursor-pointer focus:outline-none">
            <x-card class="p-3.5 sm:p-5 h-full transition-all {{ $filterStatus === 'all' ? 'ring-2 ring-blue-500/70' : 'hover:ring-1 hover:ring-blue-300' }}">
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
                    @if ($isAdmin && $stats['belum_dibaca'] > 0)
                        <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-bold text-white bg-rose-600 rounded-full">
                            {{ $stats['belum_dibaca'] > 99 ? '99+' : $stats['belum_dibaca'] }} baru
                        </span>
                    @else
                        <span class="text-[11px] sm:text-xs text-gray-400 font-medium">Laporan Masuk</span>
                    @endif
                </div>
            </x-card>
        </button>

        <!-- Belum Diproses -->
        <button type="button" wire:click="setFilterStatus('Belum Diproses')" class="text-left w-full cursor-pointer focus:outline-none">
            <x-card class="p-3.5 sm:p-5 h-full transition-all {{ $filterStatus === 'Belum Diproses' ? 'ring-2 ring-rose-500/70' : 'hover:ring-1 hover:ring-rose-300' }}">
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
        </button>

        <!-- Sedang Diproses -->
        <button type="button" wire:click="setFilterStatus('Sedang Diproses')" class="text-left w-full cursor-pointer focus:outline-none">
            <x-card class="p-3.5 sm:p-5 h-full transition-all {{ $filterStatus === 'Sedang Diproses' ? 'ring-2 ring-amber-500/70' : 'hover:ring-1 hover:ring-amber-300' }}">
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
        </button>

        <!-- Selesai Diproses -->
        <button type="button" wire:click="setFilterStatus('Selesai Diproses')" class="text-left w-full cursor-pointer focus:outline-none">
            <x-card class="p-3.5 sm:p-5 h-full transition-all {{ $filterStatus === 'Selesai Diproses' ? 'ring-2 ring-emerald-500/70' : 'hover:ring-1 hover:ring-emerald-300' }}">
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
        </button>
    </div>

    <!-- Filter Bar Responsive Toolbar -->
    <x-card class="p-3 sm:p-4 space-y-3">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5">
            <!-- Search Kolom -->
            <div class="relative sm:col-span-2 {{ $isAdmin ? 'lg:col-span-4' : 'lg:col-span-5' }} min-w-0">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" name="search" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama pelapor, titik, isi aduan..."
                    class="form-input !pl-10 pr-8 text-xs w-full" />

                @if ($search !== '')
                    <button type="button" wire:click="clearSearch" aria-label="Hapus pencarian"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>

            <!-- Status Filter Dropdown -->
            <div class="lg:col-span-2">
                <select name="filterStatus" wire:model.live="filterStatus" class="form-select text-xs w-full">
                    <option value="all">Semua Status</option>
                    <option value="Belum Diproses">Belum Diproses</option>
                    <option value="Sedang Diproses">Sedang Diproses</option>
                    <option value="Selesai Diproses">Selesai Diproses</option>
                </select>
            </div>

            @if ($isAdmin)
                <!-- Read Filter Dropdown (Admin) -->
                <div class="lg:col-span-2">
                    <select name="filterRead" wire:model.live="filterRead" class="form-select text-xs w-full">
                        <option value="all">Semua (Baca)</option>
                        <option value="unread">Belum Dibaca ({{ $stats['belum_dibaca'] }})</option>
                        <option value="read">Sudah Dibaca</option>
                    </select>
                </div>
            @endif

            <!-- Tanggal Mulai & Akhir -->
            <div class="lg:col-span-2">
                <input type="date" name="start_date" wire:model.live="start_date" class="form-input text-xs w-full" title="Dari tanggal" />
            </div>
            <div class="lg:col-span-2">
                <input type="date" name="finish_date" wire:model.live="finish_date" class="form-input text-xs w-full" title="Sampai tanggal" />
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-gray-100 dark:border-gray-700/60">
            <div class="flex flex-wrap items-center gap-2">
                <select name="perPage" wire:model.live="perPage" class="form-select text-xs w-28">
                    <option value="10">10 Baris</option>
                    <option value="25">25 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="100">100 Baris</option>
                </select>

                @if ($hasActiveFilter)
                    <button type="button" wire:click="resetFilters"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:text-rose-600 dark:hover:text-rose-400 bg-gray-100 dark:bg-gray-700 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-lg transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <span>Reset Filter</span>
                    </button>
                @endif
            </div>

            <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400 whitespace-nowrap">
                Menampilkan <span class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">{{ $pengaduans->total() }}</span> Data
            </div>
        </div>
    </x-card>

    <!-- Data Table Card -->
    <x-card class="overflow-hidden">
        <!-- Tampilan Mobile: Card List (< md) -->
        <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($pengaduans as $pengaduan)
                @php
                    $isUnread = $isAdmin && $pengaduan->isUnread();
                    $displayNama = in_array(Auth::user()->role, ['admin', 'user'], true) ? $pengaduan->nama : \App\Support\PdpMasker::maskName($pengaduan->nama);
                    $displayTelepon = in_array(Auth::user()->role, ['admin', 'user'], true) ? $pengaduan->telepon : \App\Support\PdpMasker::maskPhone($pengaduan->telepon);
                @endphp
                <div wire:key="pengaduan-card-{{ $pengaduan->id }}"
                    class="p-4 space-y-2.5 {{ $isUnread ? 'bg-rose-50 dark:bg-rose-950/30 border-l-4 border-l-rose-500' : 'bg-white dark:bg-gray-800' }}">
                    <!-- Baris Atas: Tanggal/Baru & Status -->
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            @if ($isUnread)
                                <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full">
                                    BARU
                                </span>
                            @endif
                            <span class="text-xs text-gray-500 dark:text-gray-300 {{ $isUnread ? 'font-semibold text-gray-800 dark:text-white' : '' }}">
                                {{ date('d M Y', strtotime($pengaduan->created_at)) }}
                            </span>
                        </div>

                        <div class="text-xs">
                            @if ($pengaduan->status == 'Selesai Diproses')
                                <span class="px-2 py-0.5 font-semibold leading-tight text-emerald-700 bg-emerald-100 rounded-full dark:bg-emerald-700 dark:text-emerald-100">
                                    {{ $pengaduan->status }}
                                </span>
                            @elseif ($pengaduan->status == 'Sedang Diproses')
                                <span class="px-2 py-0.5 font-semibold leading-tight text-amber-700 bg-amber-100 rounded-full dark:text-white dark:bg-amber-600">
                                    {{ $pengaduan->status }}
                                </span>
                            @elseif ($pengaduan->status == 'Belum Diproses')
                                <span class="px-2 py-0.5 font-semibold leading-tight text-rose-700 bg-rose-100 rounded-full dark:text-white dark:bg-rose-600">
                                    {{ $pengaduan->status }}
                                </span>
                            @else
                                <span class="px-2 py-0.5 font-medium leading-tight text-gray-600 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-300">
                                    {{ $pengaduan->status }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Pelapor & Lokasi -->
                    <div>
                        <p class="text-sm font-semibold text-gray-800 break-words dark:text-gray-100">
                            {{ $displayNama }}
                            <span class="text-xs font-normal italic text-gray-500 dark:text-gray-300">
                                ({{ $displayTelepon }})
                            </span>
                        </p>
                        <p class="mt-0.5 text-xs text-gray-600 break-words dark:text-gray-300">
                            <span class="font-semibold">{{ $pengaduan->titik }}</span>
                            &mdash; {{ $pengaduan->lokasi }}
                        </p>
                    </div>

                    <!-- Isi Pengaduan -->
                    <div>
                        @if ($pengaduan->jenis)
                            <span class="inline-block mb-1 px-2 py-0.5 text-xs font-medium text-blue-700 bg-blue-100 rounded-full dark:bg-blue-700 dark:text-blue-100">
                                {{ $pengaduan->jenis }}
                            </span>
                        @endif
                        <p class="text-sm leading-relaxed break-words line-clamp-3 {{ $isUnread ? 'font-semibold text-gray-900 dark:text-white' : 'text-gray-700 dark:text-gray-200' }}">
                            {{ $pengaduan->pesan }}
                        </p>
                    </div>

                    <!-- Tombol Aksi Mobile -->
                    <div class="flex flex-wrap items-center justify-end gap-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                        <button @click="openModal" wire:click="detailPengaduan({{ $pengaduan->id }})"
                            class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-purple-700 bg-purple-100 rounded-md hover:bg-purple-200 dark:bg-purple-700 dark:text-white cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                            </svg>
                            Detail
                        </button>

                        @if (Gate::allows('manage-data'))
                            <button @click="openModal" wire:click="getPengaduan({{ $pengaduan->id }})"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-100 cursor-pointer">
                                <svg class="w-4 h-4 mr-1" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                </svg>
                                Edit
                            </button>
                        @endif

                        @if ($isAdmin)
                            <button type="button" wire:click="toggleReadStatus({{ $pengaduan->id }})"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-md cursor-pointer {{ $isUnread ? 'text-rose-700 bg-rose-100 hover:bg-rose-200 dark:bg-rose-600 dark:text-white' : 'text-gray-600 bg-gray-100 hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-200' }}">
                                {{ $isUnread ? 'Tandai Dibaca' : 'Tandai Baru' }}
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-xs text-center text-gray-500 dark:text-gray-400">
                    Tidak ada data pengaduan ditemukan.
                </div>
            @endforelse

            <!-- Footer Total Mobile -->
            <div class="flex items-center justify-between px-4 py-3 text-xs italic font-bold text-gray-700 bg-gray-50 dark:bg-gray-800 dark:text-gray-200">
                <span>Menampilkan</span>
                <span>{{ $pengaduans->total() }} (Pengaduan)</span>
            </div>
        </div>

        <!-- Tampilan Desktop: Tabel Lengkap (>= md) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Tgl Pengaduan</th>
                        <th class="py-3.5 px-4">Nama Pelapor</th>
                        <th class="py-3.5 px-4">Titik Parkir &amp; Lokasi</th>
                        <th class="py-3.5 px-4">Isi Pengaduan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                    @forelse ($pengaduans as $pengaduan)
                        @php
                            $isUnread = $isAdmin && $pengaduan->isUnread();
                        @endphp
                        <tr wire:key="pengaduan-row-{{ $pengaduan->id }}"
                            class="transition-colors {{ $isUnread ? 'bg-blue-50/70 dark:bg-blue-950/25 hover:bg-blue-100/70 dark:hover:bg-blue-950/40' : 'hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
                            <td class="py-3 px-4 font-mono text-[11px] text-gray-600 dark:text-gray-300 {{ $isUnread ? 'border-l-4 border-l-blue-600' : '' }}">
                                <div class="flex items-center gap-1.5">
                                    @if ($isUnread)
                                        <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0" title="Belum dibaca"></span>
                                    @endif
                                    <span>{{ date('d M Y', strtotime($pengaduan->created_at)) }}</span>
                                </div>
                                @if ($isUnread)
                                    <span class="inline-flex items-center mt-1 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-white bg-rose-600 rounded-full">
                                        Baru
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4">
                                <p class="{{ $isUnread ? 'font-bold' : 'font-semibold' }} text-gray-800 dark:text-white">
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
                                <div class="flex items-center justify-center gap-1">
                                    @if ($isAdmin)
                                        <button type="button" wire:click="toggleReadStatus({{ $pengaduan->id }})"
                                            class="p-1.5 text-gray-500 hover:text-blue-600 hover:bg-blue-50 dark:text-gray-400 dark:hover:text-blue-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                                            title="{{ $isUnread ? 'Tandai Sudah Dibaca' : 'Tandai Belum Dibaca' }}">
                                            @if ($isUnread)
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 0 1-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 0 0 1.183 1.981l6.478 3.488m8.839 2.51-4.66-2.51m0 0-1.023-.55a2.25 2.25 0 0 0-2.134 0l-1.022.55m0 0-4.661 2.51m16.5 1.615a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V8.844a2.25 2.25 0 0 1 1.183-1.981l7.5-4.039a2.25 2.25 0 0 1 2.134 0l7.5 4.039a2.25 2.25 0 0 1 1.183 1.98V19.5Z" />
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                                </svg>
                                            @endif
                                        </button>
                                    @endif

                                    <button @click="openModal" wire:click="detailPengaduan({{ $pengaduan->id }})"
                                        class="p-1.5 text-gray-500 hover:text-blue-600 hover:bg-blue-50 dark:text-gray-400 dark:hover:text-blue-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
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
