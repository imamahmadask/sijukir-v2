<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Penerimaan Retribusi Parkir</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Transaksi Setor Tunai
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Pencatatan dan rekonsiliasi setoran tunai harian juru parkir ke kas daerah.
            </p>
        </div>

        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
            <div class="flex items-center gap-2">
                <button @click="openModal" wire:click="createTransTunai"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Transaksi Tunai</span>
                </button>
            </div>
        @endif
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

    <!-- Kartu Metrik Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- Total Transaksi -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Transaksi</span>
                <span class="p-1.5 rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900 dark:text-white font-mono-num">
                    {{ $trans_tunais->total() }}</div>
                <p class="text-[11px] text-blue-600 dark:text-blue-400 font-medium mt-0.5">Kwitansi pembayaran tercatat
                </p>
            </div>
        </div>

        <!-- Total Setoran Terfilter -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Setoran Periode Ini</span>
                <span
                    class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 font-mono-num">
                    Rp {{ number_format($trans_tunais->sum('jumlah_transaksi')) }}
                </div>
                <p class="text-[11px] text-slate-400 mt-0.5">Akumulasi halaman ini</p>
            </div>
        </div>

        <!-- Rentang Tanggal Aktif -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Periode Tanggal</span>
                <span class="p-1.5 rounded-lg bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 9v7.5" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xs font-bold text-slate-800 dark:text-slate-200">
                    {{ date('d M Y', strtotime($start_date)) }} - {{ date('d M Y', strtotime($finish_date)) }}
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Gunakan filter untuk ubah rentang</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar Modern -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <!-- Search -->
            <div class="lg:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Cari jukir, titik, kwitansi..." class="form-input pl-9 text-xs" />
            </div>

            <!-- Jenis Lokasi -->
            <div>
                <select wire:model.live="jenis_lokasi" class="form-select text-xs">
                    <option value="">Semua Jenis (TJU/TKP)</option>
                    @foreach ($jenis_lokasis as $jl)
                        <option value="{{ $jl }}">{{ $jl }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Kategori -->
            <div>
                <select wire:model.live="kategori" class="form-select text-xs">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat }}">{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Start Date -->
            <div>
                <input wire:model.live="start_date" type="date" class="form-input text-xs" title="Tanggal Awal" />
                @error('start_date')
                    <span class="text-[10px] text-rose-500 block mt-0.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Finish Date -->
            <div>
                <input wire:model.live="finish_date" type="date" class="form-input text-xs" title="Tanggal Akhir" />
                @error('finish_date')
                    <span class="text-[10px] text-rose-500 block mt-0.5">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div
            class="flex items-center justify-between mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 text-[11px] text-slate-500 dark:text-slate-400">
            <div class="flex items-center gap-2">
                <span>Tampilkan:</span>
                <select wire:model.live="perPage" class="form-select py-1 px-2 text-[11px] w-20">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="500">500</option>
                </select>
                <span>data per halaman</span>
            </div>
            <div class="font-medium text-blue-600 dark:text-blue-400">
                Menampilkan {{ $trans_tunais->count() }} dari {{ $trans_tunais->total() }} data
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4">No. Kwitansi</th>
                        <th class="py-3 px-4">Tgl. Transaksi</th>
                        <th class="py-3 px-4">Juru Parkir</th>
                        <th class="py-3 px-4">Titik Parkir </th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-right">Nominal Setor</th>
                        <th class="py-3 px-4 text-center">Status</th>
                        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                            <th class="py-3 px-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @forelse ($trans_tunais as $tt)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td
                                class="py-3.5 px-4 font-mono-num font-semibold text-slate-900 dark:text-white whitespace-nowrap">
                                {{ $tt->no_kwitansi }}
                            </td>
                            <td class="py-3.5 px-4 font-mono-num text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                {{ date('d M Y', strtotime($tt->tgl_transaksi)) }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <a href="{{ url('admin/jukir/' . $tt->jukir_id) }}"
                                    class="font-semibold text-blue-600 dark:text-blue-400 hover:underline block">
                                    {{ $tt->nama_jukir }}
                                </a>
                                <span class="text-xs font-mono-num text-slate-400">{{ $tt->kode_jukir }}</span>
                            </td>
                            <td class="py-3.5 px-4 min-w-[200px]">
                                <div class="font-medium text-slate-900 dark:text-white leading-tight">
                                    {{ $tt->titik_parkir }}</div>
                                <div class="text-xs text-slate-400 truncate max-w-xs">{{ $tt->lokasi_parkir }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div>
                                    @if (($tt->jenis_lokasi ?? 'TJU') == 'TJU')
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200/60 dark:border-blue-800/60">
                                            {{ $tt->jenis_lokasi ?? 'TJU' }}
                                        </span>
                                    @elseif ($tt->jenis_lokasi == 'TKP')
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/60 dark:border-emerald-800/60">
                                            {{ $tt->jenis_lokasi }}
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                            {{ $tt->jenis_lokasi ?? '-' }}
                                        </span>
                                    @endif
                                </div>
                                @if ($tt->kategori)
                                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                        {{ $tt->kategori }}
                                    </div>
                                @endif
                            </td>
                            <td
                                class="py-3.5 px-4 text-right font-mono-num font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                Rp {{ number_format($tt->jumlah_transaksi) }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    Lunas
                                </span>
                            </td>
                            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        @if ($tt->dokumen)
                                            <a href="{{ route('admin.berkas', ['path' => $tt->dokumen]) }}" target="_blank"
                                                class="p-1.5 text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors"
                                                title="Lihat Bukti Setor">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.8" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                                </svg>
                                            </a>
                                        @endif
                                        <button @click="openModal" wire:click="getTransTunai({{ $tt->id }})"
                                            class="p-1.5 text-slate-400 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
                                            title="Edit Transaksi">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                                            </svg>
                                        </button>
                                        <button @click="openModal" wire:click="deleteTransTunai({{ $tt->id }})"
                                            class="p-1.5 text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
                                            title="Hapus Transaksi">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role == 'admin' || Auth::user()->role == 'user' ? '8' : '7' }}"
                                class="py-10 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                                </svg>
                                Tidak ada data transaksi tunai pada kriteria ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr
                        class="border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 text-xs font-bold text-slate-800 dark:text-slate-200">
                        <td colspan="5" class="py-3 px-4">
                            Subtotal Halaman Ini ({{ $trans_tunais->count() }} Transaksi)
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num text-emerald-600 dark:text-emerald-400">
                            Rp {{ number_format($trans_tunais->sum('jumlah_transaksi')) }}
                        </td>
                        <td colspan="{{ Auth::user()->role == 'admin' || Auth::user()->role == 'user' ? '2' : '1' }}">
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($trans_tunais->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $trans_tunais->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form Tambah / Edit / Delete -->
    @if ($transTunaiUpdate)
        @livewire('tunai.edit-tunai')
    @elseif ($transTunaiAdd)
        @livewire('tunai.create-tunai')
    @elseif ($transTunaiDelete)
        <!-- Modal Konfirmasi Hapus Data Tunai -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
            <div @transaksi-deleted.window="closeModal" @keydown.escape.window="closeModal" x-show="isModalOpen"
                x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden">
                <form wire:submit.prevent="destroy({{ $transTunaiId }})">
                    <div class="p-6">
                        <div
                            class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-4">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">
                            Hapus Transaksi Tunai?
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
                            Anda akan menghapus transaksi kwitansi <span
                                class="font-semibold text-slate-800 dark:text-slate-200">{{ $no_kwt }}</span>.
                            Data yang dihapus tidak dapat dipulihkan kembali.
                        </p>
                    </div>
                    <div
                        class="flex items-center justify-end gap-2.5 px-6 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                        <button type="button" @click="closeModal"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-xl shadow-xs shadow-rose-500/20 transition-all cursor-pointer">
                            Ya, Hapus Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
