<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Penerimaan Retribusi Parkir</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Rekap Transaksi Non-Tunai (QRIS)
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Monitoring pembayaran digital juru parkir melalui QRIS Merchant (QREN / BNTBS / BRI).
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                @livewire('non-tunai.create-non-tunai')
            @endif

            <button type="button" wire:click="exportNonTunai" wire:loading.attr="disabled" wire:target="exportNonTunai"
                class="inline-flex items-center justify-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-xl shadow-xs shadow-emerald-500/20 transition-all cursor-pointer disabled:opacity-50">
                <svg wire:loading.remove wire:target="exportNonTunai" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <svg wire:loading wire:target="exportNonTunai" class="w-4 h-4 text-white animate-spin" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                <span wire:loading.remove wire:target="exportNonTunai">Export Excel / CSV</span>
                <span wire:loading wire:target="exportNonTunai">Mengunduh...</span>
            </button>
        </div>
    </div>

    <!-- Kartu Metrik Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- Total Akumulasi Nilai Non-Tunai -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Nominal Non-Tunai</span>
                <span class="p-1.5 rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 font-mono-num">
                    Rp {{ number_format($non_tunais->sum('total')) }}
                </div>
                <p class="text-[11px] text-slate-400 mt-0.5">Akumulasi pada halaman ini</p>
            </div>
        </div>

        <!-- Total Kuantitas Transaksi Scan QRIS -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Total Scan Transaksi</span>
                <span
                    class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-bold text-slate-900 dark:text-white font-mono-num">
                    {{ number_format($non_tunais->sum('jumlah')) }}
                </div>
                <p class="text-[11px] text-slate-400 mt-0.5">Kali transaksi digital berhasil</p>
            </div>
        </div>

        <!-- Rentang Waktu Aktif -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Periode Waktu</span>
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
                <p class="text-[11px] text-slate-400 mt-1">Dapat difilter sesuai tanggal</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar Modern -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Search Input -->
            <div class="lg:col-span-2 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari merchant, NMID, ID..."
                    class="form-input pl-9 text-xs" />
            </div>

            <!-- Filter Vendor -->
            <div>
                <select wire:model.live="filter" class="form-select text-xs">
                    <option value="">Semua Vendor QRIS</option>
                    <option value="QR PTEN">QREN (PTEN)</option>
                    <option value="BNTBS">Bank NTB Syariah</option>
                    <option value="BRI">Bank BRI</option>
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
                <input wire:model.live="finish_date" type="date" class="form-input text-xs"
                    title="Tanggal Akhir" />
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
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="500">500</option>
                    <option value="1000">1000</option>
                </select>
                <span>merchant per halaman</span>
            </div>
            <div class="font-medium text-blue-600 dark:text-blue-400">
                Menampilkan {{ $non_tunais->count() }} data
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
                        <th class="py-3 px-4 w-12 text-center">No.</th>
                        <th class="py-3 px-4">Nama Merchant & ID</th>
                        <th class="py-3 px-4 text-center">Frekuensi Transaksi</th>
                        <th class="py-3 px-4 text-right">Total Akumulasi Nilai</th>
                        <th class="py-3 px-4">Vendor Penyelenggara</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @php $no = 1; @endphp
                    @forelse ($non_tunais as $nt)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-4 text-center font-mono-num text-slate-400">
                                {{ $no++ }}
                            </td>
                            <td class="py-3.5 px-4">
                                <a href="{{ route('non_tunai.detail', ['merchant_id' => $nt->merchant_id, 'start_date' => $start_date, 'finish_date' => $finish_date]) }}"
                                    class="font-semibold text-blue-600 dark:text-blue-400 hover:underline block text-xs">
                                    {{ $nt->merchant_name }}
                                </a>
                                <span class="text-[11px] font-mono-num text-slate-400">ID:
                                    {{ $nt->merchant_id }}</span>
                            </td>
                            <td
                                class="py-3.5 px-4 text-center font-mono-num font-semibold text-slate-900 dark:text-white">
                                {{ number_format($nt->jumlah) }} <span
                                    class="text-[11px] font-normal text-slate-400">trx</span>
                            </td>
                            <td
                                class="py-3.5 px-4 text-right font-mono-num font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                Rp {{ number_format($nt->total) }}
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ str_contains($nt->info, 'BNTBS') ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300' }}">
                                    {{ $nt->info }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <a href="{{ route('non_tunai.detail', ['merchant_id' => $nt->merchant_id, 'start_date' => $start_date, 'finish_date' => $finish_date]) }}"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950/60 rounded-lg transition-colors"
                                    title="Rincian Transaksi QRIS">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15A2.25 2.25 0 0 0 2.25 6.75v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                                </svg>
                                Tidak ada transaksi non-tunai pada periode dan filter ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr
                        class="border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 text-xs font-bold text-slate-800 dark:text-slate-200">
                        <td colspan="2" class="py-3 px-4">
                            Total Halaman Ini
                        </td>
                        <td class="py-3 px-4 text-center font-mono-num">
                            {{ number_format($non_tunais->sum('jumlah')) }} trx
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num text-blue-600 dark:text-blue-400">
                            Rp {{ number_format($non_tunais->sum('total')) }}
                        </td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($non_tunais->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $non_tunais->links() }}
            </div>
        @endif
    </div>
</div>
