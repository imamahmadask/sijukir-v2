<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Manajemen Personel Lapangan</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Data Juru Parkir
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Kelola data profil jukir, penempatan titik lokasi, kode identitas, dan kanal pembayaran.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <!-- Export Excel Button -->
            <button type="button" wire:click="exportJukir"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200/80 hover:bg-slate-50 dark:bg-slate-900 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800 rounded-xl shadow-xs transition-all cursor-pointer">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>Export Excel</span>
            </button>

            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                <button wire:click="createJukir()" @click="openModal"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Jukir</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Alert Notifikasi Flash Message -->
    @if (session()->has('message'))
        <div
            class="flex items-center gap-3 p-3.5 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-950/60 dark:border-emerald-800 dark:text-emerald-300">
            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- 7 Kartu Metrik Jukir (Clean Minimalist White/Blue) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
        <!-- Total Jukir -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 block">Total Jukir</span>
            <div class="mt-1 text-lg font-bold text-slate-900 dark:text-white font-mono-num">{{ $count['total'] }}</div>
            <span class="text-[10px] text-blue-600 dark:text-blue-400 font-medium">Terdaftar</span>
        </div>

        <!-- Aktif -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 block">Status Aktif</span>
            <div class="mt-1 text-lg font-bold text-emerald-600 dark:text-emerald-400 font-mono-num">
                {{ $count['active'] }}</div>
            <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-medium">Bertugas</span>
        </div>

        <!-- Pending -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 block">Pending</span>
            <div class="mt-1 text-lg font-bold text-amber-600 dark:text-amber-400 font-mono-num">{{ $count['pending'] }}
            </div>
            <span class="text-[10px] text-amber-600 dark:text-amber-400 font-medium">Verifikasi</span>
        </div>

        <!-- Non-Aktif -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 block">Non-Aktif</span>
            <div class="mt-1 text-lg font-bold text-rose-600 dark:text-rose-400 font-mono-num">
                {{ $count['non_active'] }}</div>
            <span class="text-[10px] text-rose-600 dark:text-rose-400 font-medium">Tidak bertugas</span>
        </div>

        <!-- Non-Tunai -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 block">Non-Tunai</span>
            <div class="mt-1 text-lg font-bold text-blue-600 dark:text-blue-400 font-mono-num">{{ $count['non_tunai'] }}
            </div>
            <span class="text-[10px] text-blue-600 dark:text-blue-400 font-medium">QRIS Ready</span>
        </div>

        <!-- Tunai -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 block">Tunai</span>
            <div class="mt-1 text-lg font-bold text-slate-700 dark:text-slate-300 font-mono-num">{{ $count['tunai'] }}
            </div>
            <span class="text-[10px] text-slate-500 dark:text-slate-400 font-medium">Pendaftaran Baru</span>
        </div>

        <!-- BNTBS -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-3.5 shadow-xs">
            <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 block">Bank NTB Syariah</span>
            <div class="mt-1 text-lg font-bold text-slate-900 dark:text-white font-mono-num">
                {{ $count['bntbs'] }}
            </div>
            <span class="text-[10px] text-sky-600 dark:text-sky-400 font-medium">Akun Merchant</span>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <!-- Search -->
            <div class="lg:col-span-4 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama jukir, kode, titik parkir..." class="form-input !pl-10 text-xs" />
            </div>

            <!-- Filter Area -->
            <div class="lg:col-span-2">
                <select wire:model.live="filterArea" class="form-select text-xs">
                    <option value="">Semua Kecamatan</option>
                    <option value="AMP">Ampenan</option>
                    <option value="MTR">Mataram</option>
                    <option value="CKR">Cakranegara</option>
                    <option value="SDB">Sandubaya</option>
                    <option value="SLP">Selaparang</option>
                    <option value="SKB">Sekarbela</option>
                </select>
            </div>

            <!-- Filter Korlap -->
            <div class="lg:col-span-2">
                <select wire:model.live="filterKorlap" class="form-select text-xs">
                    <option value="">Semua Korlap</option>
                    @foreach ($korlaps as $korlap)
                        <option value="{{ $korlap->nama }}">{{ $korlap->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Metode / Provider -->
            <div class="lg:col-span-2">
                <select wire:model.live="filter" class="form-select text-xs">
                    <option value="">Semua Kanal</option>
                    <option value="T">Tunai</option>
                    <option value="N">Non-Tunai</option>
                    <option value="QR PTEN">QREN</option>
                    <option value="BNTBS">BNTBS</option>
                </select>
            </div>

            <!-- Status Jukir -->
            <div class="lg:col-span-1">
                <select wire:model.live="active" class="form-select text-xs">
                    <option value="">Status</option>
                    <option value="Active">Aktif</option>
                    <option value="Pending">Pending</option>
                    <option value="Non Active">Non-Aktif</option>
                </select>
            </div>

            <!-- Per Page -->
            <div class="lg:col-span-1">
                <select wire:model.live="perPage" class="form-select text-xs">
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Data Table Container -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Daftar Personel Juru Parkir</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Menampilkan jukir resmi yang terdaftar di Kota
                    Mataram.</p>
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-400">
                Total: <span
                    class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">{{ $jukirs->total() }}</span>
                Jukir
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr
                        class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/50 dark:bg-slate-800/40">
                        <th class="py-3 px-4">Nama Jukir</th>
                        <th class="py-3 px-4">Titik Parkir</th>
                        <th class="py-3 px-3">Wilayah</th>
                        <th class="py-3 px-4">Korlap</th>
                        <th class="py-3 px-3 text-center">Metode</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                            <th class="py-3 px-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @forelse ($jukirs as $jukir)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <!-- Nama & Merchant/Kode -->
                            <td class="px-4 py-3">
                                <a href="{{ url('admin/jukir/' . $jukir->id) }}"
                                    class="font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">
                                    {{ $jukir->nama_jukir }}
                                </a>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 font-mono-num">
                                    @if ($jukir->status == 'Non-Tunai')
                                        {{ $jukir->merchant_name ?? '-' }}
                                    @else
                                        {{ $jukir->kode_jukir ?? '-' }}
                                    @endif
                                </p>
                            </td>

                            <!-- Titik Parkir -->
                            <td class="px-4 py-3">
                                <span
                                    class="font-semibold text-slate-800 dark:text-slate-200 block">{{ $jukir->titik_parkir }}</span>
                                <span
                                    class="text-[10px] text-slate-500 dark:text-slate-400 block max-w-xs truncate">{{ $jukir->lokasi_parkir }}</span>
                            </td>

                            <!-- Wilayah -->
                            <td class="px-3 py-3 text-slate-700 dark:text-slate-300">
                                {{ $jukir->Kecamatan }}
                            </td>

                            <!-- Korlap -->
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300 font-medium">
                                {{ $jukir->nama }}
                            </td>

                            <!-- Kanal / Metode -->
                            <td class="px-3 py-3 text-center">
                                @if ($jukir->status == 'Non-Tunai')
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Non-Tunai
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200/50 dark:border-amber-800/50">
                                        Tunai
                                    </span>
                                @endif
                            </td>

                            <!-- Status Keaktifan -->
                            <td class="px-3 py-3 text-center">
                                @if ($jukir->ket_jukir == 'Active')
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-800/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @elseif ($jukir->ket_jukir == 'Pending')
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200/50 dark:border-amber-800/50">
                                        Pending
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/50 dark:border-slate-700/50">
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>

                            <!-- Action -->
                            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                                <td class="px-4 py-3 text-center">
                                    <div class="inline-flex items-center gap-1">
                                        <button @click="openModal" wire:click="getJukir({{ $jukir->id }})"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:text-slate-400 dark:hover:text-blue-400 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                                            title="Edit Jukir">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="w-8 h-8 text-slate-300 dark:text-slate-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                    <span>Tidak ada data juru parkir yang ditemukan.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/40 dark:bg-slate-900/40">
            {{ $jukirs->links() }}
        </div>
    </div>

    <!-- Modals -->
    @if ($jukirUpdate)
        @livewire('jukir.edit-jukir')
    @elseif ($jukirAdd)
        @livewire('jukir.create-jukir')
    @endif
</div>
