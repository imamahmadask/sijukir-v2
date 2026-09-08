<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>QRIS Non-Tunai</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Notifikasi Transaksi
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Monitoring notifikasi transaksi parkir masuk secara real-time.
            </p>
        </div>

        <div x-data="{
            pusherStatus: 'connecting',
            statusLabel() {
                if (this.pusherStatus === 'connected') return 'Webhook Listener Aktif';
                if (this.pusherStatus === 'connecting') return 'Menghubungkan Pusher...';
                return 'Webhook Listener Terputus';
            }
        }"
            @pusher-status-change.window="pusherStatus = $event.detail"
            class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 px-3 py-1.5 rounded-xl shadow-xs">
            <span class="w-2 h-2 rounded-full"
                :class="{
                    'bg-emerald-500 animate-pulse': pusherStatus === 'connected',
                    'bg-amber-500 animate-pulse': pusherStatus === 'connecting',
                    'bg-slate-400': pusherStatus === 'disconnected'
                }"></span>
            <span x-text="statusLabel()"></span>
        </div>
    </div>

    <!-- 6 Metrik Ringkasan Transaksi (Clean Modern Card Style) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <!-- 1. Pendapatan Hari Ini -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-blue-500" style="background-color: #3b82f6;"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Pendapatan Hari Ini</span>
                <span class="p-1.5 rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-950/60 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                    Rp. {{ number_format($this->rekap['jml_today'] ?? 0) }}
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium mt-1 truncate">
                    Akumulasi hari ini
                </p>
            </div>
        </div>

        <!-- 2. Volume Trx Hari Ini -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500" style="background-color: #10b981;"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Volume Trx Hari Ini</span>
                <span
                    class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60 dark:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                    {{ number_format($this->rekap['count_today'] ?? 0) }} <span
                        class="text-xs font-normal text-slate-500 dark:text-slate-400">trx</span>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 truncate">
                    Semua nominal sukses
                </p>
            </div>
        </div>

        <!-- 3. Jml Jukir Bertransaksi Hari ini -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500" style="background-color: #0ea5e9;"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">Jukir Aktif Hari Ini</span>
                <span class="p-1.5 rounded-lg bg-sky-50 text-sky-600 dark:bg-sky-950/60 dark:text-sky-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                    {{ number_format($this->rekap['count_jukir'] ?? 0) }} <span
                        class="text-xs font-normal text-slate-500 dark:text-slate-400">personel</span>
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 truncate">
                    Setoran Non-Tunai
                </p>
            </div>
        </div>

        <!-- 4. Volume Trx Rp 1.000 -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500" style="background-color: #f59e0b;"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Volume Rp 1.000 (R2)</span>
                <span class="p-1.5 rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-950/60 dark:text-amber-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                    {{ number_format($this->rekap['count_today_1000'] ?? 0) }} <span
                        class="text-xs font-normal text-slate-500 dark:text-slate-400">trx</span>
                </div>
                <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400 mt-1 gap-1">
                    <span class="truncate">Rp. {{ number_format($this->rekap['jml_today_1000'] ?? 0) }}</span>
                    <span class="font-mono-num text-xs text-amber-600 dark:text-amber-400 shrink-0 font-medium"
                        title="Total volume transaksi Rp 1.000 pada rentang filter tanggal aktif">
                        Filter: {{ number_format($this->rekap['count_period_1000'] ?? 0) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- 5. Volume Trx Rp 2.000 -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-purple-500" style="background-color: #8b5cf6;"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">Volume Rp 2.000 (R4)</span>
                <span class="p-1.5 rounded-lg bg-purple-50 text-purple-600 dark:bg-purple-950/60 dark:text-purple-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V3.75m0 3.75h3.75m-3.75 0H7.5m9 0V3.75m-9 3.75V3.75m0 3.75H4.125c-.621 0-1.125.504-1.125 1.125v5.625" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                    {{ number_format($this->rekap['count_today_2000'] ?? 0) }} <span
                        class="text-xs font-normal text-slate-500 dark:text-slate-400">trx</span>
                </div>
                <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400 mt-1 gap-1">
                    <span class="truncate">Rp. {{ number_format($this->rekap['jml_today_2000'] ?? 0) }}</span>
                    <span class="font-mono-num text-xs text-purple-600 dark:text-purple-400 shrink-0 font-medium"
                        title="Total volume transaksi Rp 2.000 pada rentang filter tanggal aktif">
                        Filter: {{ number_format($this->rekap['count_period_2000'] ?? 0) }}
                    </span>
                </div>
            </div>
        </div>        

        <!-- 6. Pendapatan 7 Hari Terakhir -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-1 bg-indigo-500" style="background-color: #6366f1;"></div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">Pendapatan 7 Hari Terakhir</span>
                <span class="p-1.5 rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </span>
            </div>
            <div class="mt-3">
                <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                    Rp. {{ number_format($this->rekap['jml_lastweek'] ?? 0) }}
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1 truncate">
                    Tren 1 minggu lalu
                </p>
            </div>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <!-- Per Page -->
            <div class="lg:col-span-3">
                <select wire:model.live="perPage" class="form-select text-xs w-full">
                    <option value="50">50 Data</option>
                    <option value="100">100 Data</option>
                    <option value="500">500 Data</option>
                </select>
            </div>

            <!-- Filter Nominal -->
            <div class="lg:col-span-2">
                <select wire:model.live="filterStatis" class="form-select text-xs w-full">
                    <option value="">Semua Nominal</option>
                    <option value="1000">Rp 1.000</option>
                    <option value="2000">Rp 2.000</option>
                </select>
            </div>

            <!-- Start Date -->
            <div class="lg:col-span-2">
                <input type="date" wire:model.live="start_date" class="form-input text-xs" />
            </div>

            <!-- Finish Date -->
            <div class="lg:col-span-2">
                <input type="date" wire:model.live="finish_date" class="form-input text-xs" />
            </div>

            <!-- Search -->
            <div class="lg:col-span-3 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama jukir, merchant, titik..." class="form-input !pl-10 text-xs" />
            </div>
        </div>
    </div>

    <!-- Data Table Container -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <div
            class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Daftar Notifikasi Transaksi QRIS</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Periode: <span
                        class="font-semibold text-blue-600 dark:text-blue-400">{{ date('d M Y', strtotime($start_date)) }}</span>
                    s/d <span
                        class="font-semibold text-blue-600 dark:text-blue-400">{{ date('d M Y', strtotime($finish_date)) }}</span>
                </p>
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-400">
                Menampilkan <span
                    class="font-semibold text-slate-800 dark:text-slate-200">{{ $notifikasis->count() }}</span> data
                pada halaman ini
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr
                        class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/50 dark:bg-slate-800/40">
                        <th class="py-3 px-4">Juru Parkir</th>
                        <th class="py-3 px-4">Titik Parkir</th>
                        <th class="py-3 px-4">Waktu Transaksi</th>
                        <th class="py-3 px-4 text-right">Nominal</th>
                        <th class="py-3 px-4">Issuer / Bank</th>
                        <th class="py-3 px-4">Pengirim (Sender)</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @forelse ($notifikasis as $notifikasi)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3">
                                @if ($notifikasi->jukir_id)
                                    <a href="{{ url('admin/jukir/' . $notifikasi->jukir_id) }}" target="_blank"
                                        class="font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">
                                        {{ $notifikasi->nama_jukir }}
                                    </a>
                                @else
                                    <span class="font-semibold text-slate-500 dark:text-slate-400 italic">
                                        {{ $notifikasi->nama_jukir ?: '(Jukir belum dipetakan)' }}
                                    </span>
                                @endif
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 font-mono-num">
                                    {{ $notifikasi->merchant_name }}
                                </p>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="font-semibold text-slate-800 dark:text-slate-200 block">{{ $notifikasi->titik_parkir ?: '-' }}</span>
                                <span
                                    class="text-[10px] text-slate-500 dark:text-slate-400 block truncate max-w-xs">{{ $notifikasi->lokasi_parkir ?: '-' }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300 font-mono-num whitespace-nowrap">
                                <div>{{ \Carbon\Carbon::parse($notifikasi->tgl_transaksi)->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-500 dark:text-slate-400">
                                    {{ \Carbon\Carbon::parse($notifikasi->tgl_transaksi)->format('H:i:s') }} WITA</div>
                            </td>
                            <td
                                class="px-4 py-3 text-right font-mono-num font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                Rp. {{ number_format($notifikasi->jumlah) }}
                            </td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300">
                                <span
                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200/50 dark:border-slate-700/50">
                                    {{ Str::limit($notifikasi->issuer_name, 18) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300">
                                {{ Str::limit($notifikasi->sender_name ?: '-', 18) }}
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                @if ($notifikasi->status == 0)
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-800/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> SUCCEED
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300 border border-rose-200/50 dark:border-rose-800/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> FAILED
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="w-8 h-8 text-slate-300 dark:text-slate-600" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <span>Tidak ada data notifikasi transaksi pada periode ini.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($notifikasis->isNotEmpty())
                    <tfoot>
                        <tr
                            class="bg-slate-50 dark:bg-slate-900/80 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                            <td class="px-4 py-3" colspan="3"># Subtotal Halaman Ini</td>
                            <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">
                                Rp. {{ number_format($notifikasis->sum('jumlah')) }}
                            </td>
                            <td class="px-4 py-3" colspan="3"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/40 dark:bg-slate-900/40">
            {{ $notifikasis->links() }}
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/pusher-js@8.4.0/dist/web/pusher.min.js"></script>
    <script>
        (function() {
            if (window._qrisPusherInitialized) {
                return;
            }
            window._qrisPusherInitialized = true;

            const pusherKey = @json(config('broadcasting.connections.pusher.key'));
            const pusherCluster = @json(config('broadcasting.connections.pusher.options.cluster') ?: 'ap1');

            if (!pusherKey) {
                console.error('[Pusher] PUSHER_APP_KEY belum dikonfigurasi di server!');
                window.dispatchEvent(new CustomEvent('pusher-status-change', {
                    detail: 'disconnected'
                }));
                return;
            }

            const pusherClient = new Pusher(pusherKey, {
                cluster: pusherCluster,
                forceTLS: true
            });

            // Pantau status koneksi untuk indikator UI
            pusherClient.connection.bind('connected', function() {
                window.dispatchEvent(new CustomEvent('pusher-status-change', {
                    detail: 'connected'
                }));
            });

            pusherClient.connection.bind('connecting', function() {
                window.dispatchEvent(new CustomEvent('pusher-status-change', {
                    detail: 'connecting'
                }));
            });

            pusherClient.connection.bind('disconnected', function() {
                window.dispatchEvent(new CustomEvent('pusher-status-change', {
                    detail: 'disconnected'
                }));
            });

            pusherClient.connection.bind('failed', function() {
                window.dispatchEvent(new CustomEvent('pusher-status-change', {
                    detail: 'disconnected'
                }));
            });

            // Fungsi pemutar nada dering notifikasi transaksi (Web Audio API sintetis)
            function playNotificationSound() {
                try {
                    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContextClass) return;
                    const ctx = new AudioContextClass();
                    const now = ctx.currentTime;

                    const osc1 = ctx.createOscillator();
                    const osc2 = ctx.createOscillator();
                    const gain = ctx.createGain();

                    osc1.type = 'sine';
                    osc1.frequency.setValueAtTime(587.33, now); // D5
                    osc1.frequency.exponentialRampToValueAtTime(880, now + 0.12); // A5

                    osc2.type = 'sine';
                    osc2.frequency.setValueAtTime(880, now + 0.12); // A5
                    osc2.frequency.exponentialRampToValueAtTime(1174.66, now + 0.28); // D6

                    gain.gain.setValueAtTime(0.2, now);
                    gain.gain.exponentialRampToValueAtTime(0.01, now + 0.45);

                    osc1.connect(gain);
                    osc2.connect(gain);
                    gain.connect(ctx.destination);

                    osc1.start(now);
                    osc1.stop(now + 0.15);
                    osc2.start(now + 0.12);
                    osc2.stop(now + 0.45);
                } catch (e) {
                    console.warn('[Pusher Audio] Web Audio blocked or not permitted:', e);
                }
            }

            // Tampilkan Toast Notifikasi via komponen x-toast-notification
            function showTransactionToast(payload) {
                const notif = payload?.notifikasi || payload || {};
                const nominal = notif.jumlah ? 'Rp ' + Number(notif.jumlah).toLocaleString('id-ID') : 'Rp -';
                const merchant = notif.merchant_name || 'Merchant Parkir';
                const sender = notif.sender_name ? ' • Pengirim: ' + notif.sender_name : '';

                window.dispatchEvent(new CustomEvent('toast', {
                    detail: {
                        type: 'success',
                        title: 'Transaksi QRIS Masuk: ' + nominal,
                        message: merchant + sender,
                        duration: 6000
                    }
                }));
            }

            // Callback ketika event QRIS diterima
            function handleQrisNotification(eventName, data) {
                playNotificationSound();
                showTransactionToast(data);

                if (window.Livewire) {
                    window.Livewire.dispatch('qris-notif-received', data);
                }
            }

            // Berlangganan channel public qris-notifications
            const channel = pusherClient.subscribe('qris-notifications');

            channel.bind('notif.qris', function(data) {
                handleQrisNotification('notif.qris', data);
            });

            channel.bind('App\\Events\\QrisNotificationReceived', function(data) {
                handleQrisNotification('App\\Events\\QrisNotificationReceived', data);
            });
        })();
    </script>
@endpush
