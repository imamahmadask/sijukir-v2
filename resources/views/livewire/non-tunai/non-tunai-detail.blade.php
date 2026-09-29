<div class="space-y-6">
    <!-- Header Page & Tombol Kembali -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('non_tunai.index', ['start_date' => $start_date, 'finish_date' => $finish_date]) }}"
                class="p-2 text-slate-500 hover:text-slate-700 bg-white dark:bg-slate-800 dark:text-slate-400 dark:hover:text-slate-200 border border-slate-200/80 dark:border-slate-700 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-0.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                    <span>Rincian Transaksi QRIS Merchant</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                    {{ $merchant_name }}
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    ID Merchant: <span class="font-mono-num font-semibold text-slate-700 dark:text-slate-300">{{ $merchant_id }}</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Filter Bar Periode & Limit -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
            <!-- Tanggal Awal -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-1">
                    Tanggal Awal
                </label>
                <input wire:model.live="start_date" type="date" class="form-input text-xs" />
                @error('start_date')
                    <span class="text-[10px] text-rose-500 block mt-0.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tanggal Akhir -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-1">
                    Tanggal Akhir
                </label>
                <input wire:model.live="finish_date" type="date" class="form-input text-xs" />
                @error('finish_date')
                    <span class="text-[10px] text-rose-500 block mt-0.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Limit Data -->
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 dark:text-slate-400 mb-1">
                    Per Halaman
                </label>
                <select wire:model.live="perPage" class="form-select text-xs">
                    <option value="10">10 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="100">100 Baris</option>
                    <option value="500">500 Baris</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Data Transaksi -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4 w-12 text-center">No.</th>
                        <th class="py-3 px-4">Waktu Transaksi</th>
                        <th class="py-3 px-4">Syslog / Ref ID</th>
                        <th class="py-3 px-4">Issuer (Dompet/Bank)</th>
                        <th class="py-3 px-4">Nama Pengirim</th>
                        <th class="py-3 px-4 text-right">Nominal (Rp)</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @php $no = 1; @endphp
                    @forelse ($this->detailTransNonTunai($merchant_id) as $data)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4 text-center font-mono-num text-slate-400">
                                {{ $no++ }}
                            </td>
                            <td class="py-3 px-4 font-mono-num text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($data->tgl_transaksi)->tz('Asia/Makassar')->format('d M Y H:i:s') }}
                            </td>
                            <td class="py-3 px-4 font-mono-num text-slate-500 dark:text-slate-400">
                                {{ $data->syslog ?? '-' }}
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-800 dark:text-slate-200">
                                {{ $data->issuer_name ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">
                                {{ in_array(Auth::user()->role, ['admin', 'user'], true) ? ($data->sender_name ?? '-') : \App\Support\PdpMasker::maskName($data->sender_name) }}
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                Rp {{ number_format($data->total_nilai) }}
                            </td>
                            <td class="py-3 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    {{ $data->status ?? 'Success' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                                </svg>
                                Tidak ada rekaman transaksi QRIS pada rentang waktu ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t border-slate-200 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 text-xs font-bold text-slate-800 dark:text-slate-200">
                        <td colspan="5" class="py-3 px-4">
                            Total Pada Periode Terpilih
                        </td>
                        <td class="py-3 px-4 text-right font-mono-num text-blue-600 dark:text-blue-400">
                            Rp {{ number_format($this->detailTransNonTunai($merchant_id)->sum('total_nilai')) }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($this->detailTransNonTunai($merchant_id)->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $this->detailTransNonTunai($merchant_id)->links() }}
            </div>
        @endif
    </div>
</div>
