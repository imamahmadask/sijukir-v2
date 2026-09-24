<div>
    <!-- Center Screen Blur Loading Overlay -->
    <div wire:loading.flex wire:target="tahun"
        class="fixed inset-0 z-[100] m-0 flex items-center justify-center w-screen h-screen min-h-dvh bg-slate-900/50 dark:bg-slate-950/70 backdrop-blur-sm transition-all duration-200"
        style="margin: 0 !important;">
        <div
            class="flex flex-col items-center gap-3 p-6 bg-white dark:bg-slate-900 rounded-2xl shadow-2xl border border-slate-200/80 dark:border-slate-800 max-w-xs text-center mx-4">
            <div
                class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Memuat Data Dashboard</h4>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Memperbarui data dan grafik tahun
                    anggaran...</p>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Header Controls: Tahun Anggaran & Download Laporan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Dashboard Utama
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 flex flex-wrap items-center gap-2">
                <span>Update data terakhir:</span>
                <span class="font-medium text-slate-700 dark:text-slate-200">
                    {{ $latestUpdate ? date('d F Y H:i:s', strtotime($latestUpdate->date)) : '-' }}
                </span>
                <span
                    class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 font-medium border border-emerald-200/50 dark:border-emerald-800/50">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Terhubung
                </span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Filter Tahun Anggaran -->
            <div
                class="flex items-center gap-2 p-1 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-xl shadow-xs">
                <span class="text-xs font-semibold text-slate-700 dark:text-slate-300 pl-2">Tahun:</span>
                <select name="tahun" wire:model.live="tahun"
                    class="bg-transparent border-0 text-xs font-bold text-slate-900 dark:text-slate-100 py-1 pl-1 pr-6 focus:ring-0 cursor-pointer">
                    <option value="2022" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2022
                    </option>
                    <option value="2023" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2023
                    </option>
                    <option value="2024" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2024
                    </option>
                    <option value="2025" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2025
                    </option>
                    <option value="2026" class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100">2026
                    </option>
                </select>
            </div>

            <!-- Download PDF Report Button -->
            <a href="{{ url('admin/dasboard/report/' . $this->tahun) }}" target="_blank"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-900 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200/80 dark:border-slate-800 rounded-xl shadow-xs transition-all cursor-pointer">
                <svg class="w-4 h-4 text-rose-600 dark:text-rose-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
                <span>Download PDF</span>
            </a>
        </div>
    </div>

    <!-- 1. HERO EXECUTIVE SUMMARY: Target vs Realisasi -->
    <div
        class="relative bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-6 shadow-xs">
        <!-- Top accent line -->
        <div
            class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-600 via-blue-500 to-sky-400 rounded-t-2xl">
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <!-- Left: Capaian & Target Utama -->
            <div class="lg:col-span-4 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Capaian
                        Realisasi Retribusi</span>
                    <span
                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50">
                        TA {{ $this->tahun }}
                    </span>
                </div>

                <div>
                    <div
                        class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight">
                        Rp. {{ number_format($this->dashboard['total']) }}
                    </div>
                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                        <span class="text-xs text-slate-500 dark:text-slate-400">dari target</span>
                        <span class="text-xs font-semibold text-slate-700 dark:text-slate-300 font-mono-num">
                            Rp. {{ number_format($this->dashboard['target']) }}
                        </span>
                        <span
                            class="text-xs font-bold px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/40 dark:border-emerald-800/40">
                            {{ number_format($this->persentase, 2) }}%
                        </span>
                    </div>
                </div>

                <!-- Tooltip Penangguhan Pendapatan -->
                @if ($this->tahun > 2022)
                    <div x-data="{ isOpen: false }" class="relative inline-block" @keydown.escape.window="isOpen = false">
                        <button type="button" @click="isOpen = !isOpen"
                            class="inline-flex items-center gap-1.5 text-xs text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium py-1 px-2 -ml-2 rounded-lg hover:bg-blue-50/60 dark:hover:bg-blue-950/40 transition-colors focus:outline-none cursor-pointer">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                            <span>Termasuk rincian pendapatan ditangguhkan</span>
                            <svg class="w-3 h-3 text-slate-400 dark:text-slate-400 transition-transform duration-200"
                                :class="isOpen ? 'rotate-180 text-blue-600 dark:text-blue-400' : ''" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>

                        <div x-show="isOpen" @click.away="isOpen = false"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95" x-cloak
                            class="absolute z-40 left-0 mt-2 w-80 max-w-[calc(100vw-3rem)] p-3.5 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-900/10 dark:shadow-black/50 text-xs space-y-2.5">

                            <div
                                class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-2">
                                <span class="font-semibold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    Rincian Koreksi Penangguhan
                                </span>
                                <button type="button" @click="isOpen = false"
                                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5 rounded focus:outline-none cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-2">
                                <div
                                    class="flex items-start justify-between gap-2 p-2 rounded-lg bg-emerald-50/50 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/40">
                                    <div>
                                        <span class="text-[11px] font-medium text-slate-700 dark:text-slate-300 block">
                                            + Ditangguhkan thn sebelumnya
                                        </span>
                                        <span class="text-[10px] text-slate-500 dark:text-slate-400">Masuk realisasi
                                            tahun ini</span>
                                    </div>
                                    <span
                                        class="font-bold text-emerald-600 dark:text-emerald-400 font-mono-num shrink-0 text-right">
                                        Rp. {{ number_format($this->dashboard['ditangguhkan_sebelum'] ?? 0) }}
                                    </span>
                                </div>

                                <div
                                    class="flex items-start justify-between gap-2 p-2 rounded-lg bg-rose-50/50 dark:bg-rose-950/30 border border-rose-100 dark:border-rose-900/40">
                                    <div>
                                        <span class="text-[11px] font-medium text-slate-700 dark:text-slate-300 block">
                                            - Ditangguhkan ke thn setelahnya
                                        </span>
                                        <span class="text-[10px] text-slate-500 dark:text-slate-400">Dialihkan ke tahun
                                            depan</span>
                                    </div>
                                    <span
                                        class="font-bold text-rose-600 dark:text-rose-400 font-mono-num shrink-0 text-right">
                                        Rp. {{ number_format($this->dashboard['ditangguhkan_setelah'] ?? 0) }}
                                    </span>
                                </div>
                            </div>

                            <div
                                class="pt-1 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-[11px]">
                                <span class="text-slate-600 dark:text-slate-400">Total Penyesuaian</span>
                                @php
                                    $nettoKoreksi =
                                        ($this->dashboard['ditangguhkan_sebelum'] ?? 0) -
                                        ($this->dashboard['ditangguhkan_setelah'] ?? 0);
                                @endphp
                                <span
                                    class="font-bold font-mono-num {{ $nettoKoreksi >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    {{ $nettoKoreksi >= 0 ? '+' : '' }}Rp. {{ number_format($nettoKoreksi) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Center: Progress Bar & Gap Analysis -->
            <div
                class="lg:col-span-5 border-y lg:border-y-0 lg:border-x border-slate-100 dark:border-slate-800 py-4 lg:py-0 lg:px-6 space-y-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-medium text-slate-600 dark:text-slate-400">Tingkat Capaian Tahunan</span>
                    <span class="font-bold text-blue-600 dark:text-blue-400 font-mono-num text-sm">
                        {{ number_format($this->persentase, 2) }}%
                    </span>
                </div>

                <!-- Modern Progress Track -->
                <div class="w-full h-3 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden p-0.5">
                    <div class="h-full rounded-full bg-gradient-to-r from-blue-600 via-blue-500 to-sky-400 transition-all duration-500"
                        style="width: {{ min(max($this->persentase, 0), 100) }}%;"></div>
                </div>

                <div class="grid grid-cols-2 gap-4 pt-1">
                    <div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Selisih Dari Target</p>
                        <p
                            class="text-sm font-bold {{ $this->dashboard['selisihtarget'] < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }} font-mono-num">
                            Rp. {{ number_format($this->dashboard['selisihtarget']) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Total Netto</p>
                        <p class="text-sm font-bold text-slate-900 dark:text-white font-mono-num">
                            Rp. {{ number_format($this->dashboard['netto']) }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right: Run-rate Rata-rata Harian -->
            <div class="lg:col-span-3 space-y-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">Aktivitas
                    Harian Rata-rata</span>

                <div class="space-y-2.5">
                    <div
                        class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
                        <div>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block">Avg. Penerimaan /
                                Hari</span>
                            <span class="text-sm font-bold text-slate-900 dark:text-white font-mono-num">
                                Rp. {{ number_format($this->dashboard['average']) }}
                            </span>
                        </div>
                        <div
                            class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                            </svg>
                        </div>
                    </div>

                    <div
                        class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-800">
                        <div>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block">Avg. Transaksi /
                                Hari</span>
                            <span class="text-sm font-bold text-slate-900 dark:text-white font-mono-num">
                                {{ number_format($this->dashboard['averageTrx']) }} trx
                            </span>
                        </div>
                        <div
                            class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. KANAL PENERIMAAN (4 Card Grid Minimalis) -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                Kanal Pembayaran & Penerimaan
            </h3>
            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Total 4 Komponen</span>
        </div>

        @php
            $totalPendapatanKanal =
                $this->dashboard['nonTunai'] + $this->dashboard['tunai'] + $this->dashboard['berlangganan'] ?: 1;
            $pctNonTunai = ($this->dashboard['nonTunai'] / $totalPendapatanKanal) * 100;
            $pctTunai = ($this->dashboard['tunai'] / $totalPendapatanKanal) * 100;
            $pctLangganan = ($this->dashboard['berlangganan'] / $totalPendapatanKanal) * 100;
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Non-Tunai (QRIS) -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Non-Tunai</span>
                    <span
                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40">
                        {{ number_format($pctNonTunai, 1) }}%
                    </span>
                </div>
                <div class="mt-3">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                        Rp. {{ number_format($this->dashboard['nonTunai']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        <span class="font-semibold text-slate-700 dark:text-slate-200 font-mono-num">
                            {{ number_format($this->dashboard['countTrx']) }}
                        </span> transaksi tercatat
                    </p>
                </div>
                <div class="mt-3 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ min($pctNonTunai, 100) }}%"></div>
                </div>
            </div>

            <!-- Setoran Tunai -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs transition-all hover:border-emerald-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Tunai</span>
                    <span
                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/40 dark:border-emerald-800/40">
                        {{ number_format($pctTunai, 1) }}%
                    </span>
                </div>
                <div class="mt-3">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                        Rp. {{ number_format($this->dashboard['tunai']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Transaksi Migrasi Jukir Baru
                    </p>
                </div>
                <div class="mt-3 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min($pctTunai, 100) }}%"></div>
                </div>
            </div>

            <!-- Parkir Berlangganan -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs transition-all hover:border-amber-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Parkir Berlangganan</span>
                    <span
                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200/40 dark:border-amber-800/40">
                        {{ number_format($pctLangganan, 1) }}%
                    </span>
                </div>
                <div class="mt-3">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                        Rp. {{ number_format($this->dashboard['berlangganan']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Stiker & Kartu Berlangganan
                    </p>
                </div>
                <div class="mt-3 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-amber-500 rounded-full" style="width: {{ min($pctLangganan, 100) }}%">
                    </div>
                </div>
            </div>

            <!-- Parkir Insidentil -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs transition-all hover:border-slate-400/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Parkir Insidentil</span>
                    <span
                        class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/50 dark:border-slate-700/50">
                        0.0%
                    </span>
                </div>
                <div class="mt-3">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                        Rp. 0
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Event Insidentil
                    </p>
                </div>
                <div class="mt-3 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-slate-400 dark:bg-slate-600 rounded-full" style="width: 0%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. STRIP OPERASIONAL: Jukir, Titik, Korlap, Aduan -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div
            class="grid grid-cols-2 sm:grid-cols-4 gap-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100 dark:divide-slate-800">
            <!-- Jukir Aktif -->
            <div class="flex items-center gap-3.5 px-2 pt-2 sm:pt-0">
                <div
                    class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block">Juru Parkir
                        (Aktif)</span>
                    <span
                        class="text-lg font-bold text-slate-900 dark:text-white font-mono-num">{{ $this->dashboard['countJukir'] }}</span>
                    <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-medium ml-1">Terdaftar</span>
                </div>
            </div>

            <!-- Titik Parkir -->
            <div class="flex items-center gap-3.5 px-2 pt-2 sm:pt-0 sm:pl-4">
                <div
                    class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block">Titik Parkir</span>
                    <span
                        class="text-lg font-bold text-slate-900 dark:text-white font-mono-num">{{ $this->dashboard['countLokasi'] }}</span>
                    <span class="text-[10px] text-blue-500 dark:text-blue-400 font-medium ml-1">Lokasi aktif</span>
                </div>
            </div>

            <!-- Korlap -->
            <div class="flex items-center gap-3.5 px-2 pt-2 sm:pt-0 sm:pl-4">
                <div
                    class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block">Korlap</span>
                    <span
                        class="text-lg font-bold text-slate-900 dark:text-white font-mono-num">{{ $this->dashboard['countKorlap'] }}</span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400 font-medium ml-1">Personel</span>
                </div>
            </div>

            <!-- Aduan Pengaduan -->
            <div class="flex items-center gap-3.5 px-2 pt-2 sm:pt-0 sm:pl-4">
                <div
                    class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                </div>
                <div>
                    <span class="text-xs text-slate-500 dark:text-slate-400 block">Jumlah Pengaduan</span>
                    <span
                        class="text-lg font-bold text-slate-900 dark:text-white font-mono-num">{{ $this->dashboard['countPengaduan'] }}</span>
                    <span class="text-[10px] text-amber-600 dark:text-amber-400 font-medium ml-1">Laporan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. POTENSI TOTAL (Harian, Bulanan, Tahunan, Potensi - Pendapatan) -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                Potensi Total
            </h3>
            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                Akumulasi Jukir Aktif TA {{ $this->tahun }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Potensi Harian -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs transition-all hover:border-sky-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Potensi Harian</span>
                    <div
                        class="w-8 h-8 rounded-xl bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight">
                        Rp. {{ number_format($this->dashboard['potensiHarian']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Akumulasi uji petik per hari
                    </p>
                </div>
            </div>

            <!-- Potensi Bulanan -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Potensi Bulanan</span>
                    <div
                        class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 3v2.25M17.25 3v2.253M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight">
                        Rp. {{ number_format($this->dashboard['potensiBulanan']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Estimasi 30 hari operasional
                    </p>
                </div>
            </div>

            <!-- Potensi Tahunan -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs transition-all hover:border-indigo-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Potensi Tahunan</span>
                    <div
                        class="w-8 h-8 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight">
                        Rp. {{ number_format($this->dashboard['potensiTahunan']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Target potensi retribusi {{ $this->tahun }}
                    </p>
                </div>
            </div>

            <!-- Potensi - Pendapatan -->
            @php
                $gapPotensi = $this->dashboard['potensiTidakMasuk'];
                $isDefisit = $gapPotensi < 0;
            @endphp
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs transition-all {{ $isDefisit ? 'hover:border-rose-500/30' : 'hover:border-emerald-500/30' }}">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">Potensi - Pendapatan</span>
                    <span
                        class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isDefisit ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300 border border-rose-200/40 dark:border-rose-800/40' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/40 dark:border-emerald-800/40' }}">
                        {{ $isDefisit ? 'Selisih' : 'Surplus' }}
                    </span>
                </div>
                <div class="mt-2">
                    <div
                        class="text-xl font-extrabold {{ $isDefisit ? 'text-rose-600 dark:text-rose-400' : 'text-emerald-600 dark:text-emerald-400' }} font-mono-num tracking-tight">
                        Rp. {{ number_format($gapPotensi) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Realisasi terhadap target potensi
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. POTENSI PER KATEGORI (Clean Modern Grouping) -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                Potensi Berdasarkan Kategori
            </h3>
            <span class="text-xs text-slate-500 dark:text-slate-400">
                Potensi Tahunan: <b class="text-slate-800 dark:text-slate-200 font-mono-num">Rp.
                    {{ number_format($this->dashboard['potensiTahunan']) }}</b>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- TJU (Tepi Jalan Umum) -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-blue-600 dark:text-blue-400">TJU (Tepi Jalan Umum)</span>
                    <span
                        class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40">
                        {{ number_format($this->dashboard['potensiTJU_Persen'] ?? 0, 1) }}%
                    </span>
                </div>
                <div class="mt-2 text-lg font-bold text-slate-900 dark:text-white font-mono-num">
                    Rp. {{ number_format($this->dashboard['potensiTJU_Tahunan'] ?? 0) }}
                </div>
                <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-[10px] block">Potensi Harian</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">
                            Rp. {{ number_format($this->dashboard['potensiTJU_Harian'] ?? 0) }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-[10px] block">Potensi Bulanan</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">
                            Rp. {{ number_format($this->dashboard['potensiTJU_Bulanan'] ?? 0) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- TKP (Tempat Khusus Parkir) -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-emerald-700 dark:text-emerald-300">TKP (Tempat Khusus
                        Parkir)</span>
                    <span
                        class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/50 dark:border-slate-700/50">
                        {{ number_format($this->dashboard['potensiTKP_Persen'] ?? 0, 1) }}%
                    </span>
                </div>
                <div class="mt-2 text-lg font-bold text-slate-900 dark:text-white font-mono-num">
                    Rp. {{ number_format($this->dashboard['potensiTKP_Tahunan'] ?? 0) }}
                </div>
                <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800 grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-[10px] block">Potensi Harian</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">
                            Rp. {{ number_format($this->dashboard['potensiTKP_Harian'] ?? 0) }}
                        </span>
                    </div>
                    <div>
                        <span class="text-slate-500 dark:text-slate-400 text-[10px] block">Potensi Bulanan</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">
                            Rp. {{ number_format($this->dashboard['potensiTKP_Bulanan'] ?? 0) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Rincian Kluster TKP (Pasar, Taman, Pelataran Toko) -->
            <div
                class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs flex flex-col justify-between">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Rincian Kluster TKP</span>
                    <span class="text-[10px] text-blue-600 dark:text-blue-400 font-semibold">3 Kluster</span>
                </div>
                <div class="space-y-2 text-xs">
                    <!-- 1. Pasar Tradisional -->
                    <div class="flex items-center justify-between relative" x-data="{ isOpen: false }"
                        @keydown.escape.window="isOpen = false">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-600 dark:text-slate-300">1. Pasar Tradisional</span>
                            <button type="button" @click="isOpen = !isOpen"
                                class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 p-0.5 rounded hover:bg-blue-50 dark:hover:bg-slate-800 transition-colors focus:outline-none cursor-pointer"
                                title="Lihat rincian potensi harian & bulanan">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                </svg>
                            </button>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                            Rp. {{ number_format($this->dashboard['potensiPasarTKP_Tahunan'] ?? 0) }}
                        </span>

                        <!-- Popup Modal / Dropdown -->
                        <div x-show="isOpen" @click.away="isOpen = false"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95" x-cloak
                            class="absolute z-40 right-0 top-full mt-1.5 w-64 max-w-[calc(100vw-2.5rem)] p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-900/10 dark:shadow-black/50 text-xs space-y-2">

                            <div
                                class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-1.5">
                                <span class="font-semibold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    Pasar Tradisional
                                </span>
                                <button type="button" @click="isOpen = false"
                                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5 rounded focus:outline-none cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-1.5">
                                <div
                                    class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi Harian:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($this->dashboard['potensiPasarTKP_Harian'] ?? 0) }}
                                    </span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi
                                        Bulanan:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($this->dashboard['potensiPasarTKP_Bulanan'] ?? 0) }}
                                    </span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-1.5 rounded-lg bg-blue-50/60 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/40">
                                    <span class="text-[11px] font-semibold text-blue-700 dark:text-blue-300">Potensi
                                        Tahunan:</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-300 font-mono-num">
                                        Rp. {{ number_format($this->dashboard['potensiPasarTKP_Tahunan'] ?? 0) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Pelataran Toko -->
                    <div class="flex items-center justify-between relative" x-data="{ isOpen: false }"
                        @keydown.escape.window="isOpen = false">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-600 dark:text-slate-300">2. Pelataran Toko</span>
                            <button type="button" @click="isOpen = !isOpen"
                                class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 p-0.5 rounded hover:bg-blue-50 dark:hover:bg-slate-800 transition-colors focus:outline-none cursor-pointer"
                                title="Lihat rincian potensi harian & bulanan">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                </svg>
                            </button>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                            Rp. {{ number_format($this->dashboard['potensiPelataranToko_Tahunan'] ?? 0) }}
                        </span>

                        <!-- Popup Modal / Dropdown -->
                        <div x-show="isOpen" @click.away="isOpen = false"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95" x-cloak
                            class="absolute z-40 right-0 top-full mt-1.5 w-64 max-w-[calc(100vw-2.5rem)] p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-900/10 dark:shadow-black/50 text-xs space-y-2">

                            <div
                                class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-1.5">
                                <span class="font-semibold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    Pelataran Toko
                                </span>
                                <button type="button" @click="isOpen = false"
                                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5 rounded focus:outline-none cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-1.5">
                                <div
                                    class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi Harian:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($this->dashboard['potensiPelataranToko_Harian'] ?? 0) }}
                                    </span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi
                                        Bulanan:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($this->dashboard['potensiPelataranToko_Bulanan'] ?? 0) }}
                                    </span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-1.5 rounded-lg bg-blue-50/60 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/40">
                                    <span class="text-[11px] font-semibold text-blue-700 dark:text-blue-300">Potensi
                                        Tahunan:</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-300 font-mono-num">
                                        Rp. {{ number_format($this->dashboard['potensiPelataranToko_Tahunan'] ?? 0) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Taman / Fasum Kota -->
                    <div class="flex items-center justify-between relative" x-data="{ isOpen: false }"
                        @keydown.escape.window="isOpen = false">
                        <div class="flex items-center gap-1.5">
                            <span class="text-slate-600 dark:text-slate-300">3. Taman Wisata Kota</span>
                            <button type="button" @click="isOpen = !isOpen"
                                class="text-blue-500 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 p-0.5 rounded hover:bg-blue-50 dark:hover:bg-slate-800 transition-colors focus:outline-none cursor-pointer"
                                title="Lihat rincian potensi harian & bulanan">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                </svg>
                            </button>
                        </div>
                        <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                            Rp. {{ number_format($this->dashboard['potensiTamanTKP_Tahunan'] ?? 0) }}
                        </span>

                        <!-- Popup Modal / Dropdown -->
                        <div x-show="isOpen" @click.away="isOpen = false"
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                            x-transition:leave-end="opacity-0 translate-y-1 scale-95" x-cloak
                            class="absolute z-40 right-0 top-full mt-1.5 w-64 max-w-[calc(100vw-2.5rem)] p-3 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-900/10 dark:shadow-black/50 text-xs space-y-2">

                            <div
                                class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 pb-1.5">
                                <span class="font-semibold text-slate-900 dark:text-white flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    Taman / Fasum Kota
                                </span>
                                <button type="button" @click="isOpen = false"
                                    class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-0.5 rounded focus:outline-none cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-1.5">
                                <div
                                    class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi Harian:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($this->dashboard['potensiTamanTKP_Harian'] ?? 0) }}
                                    </span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-1.5 rounded-lg bg-slate-50 dark:bg-slate-900/60 border border-slate-100 dark:border-slate-800">
                                    <span class="text-[11px] text-slate-600 dark:text-slate-400">Potensi
                                        Bulanan:</span>
                                    <span class="font-bold text-slate-900 dark:text-white font-mono-num">
                                        Rp. {{ number_format($this->dashboard['potensiTamanTKP_Bulanan'] ?? 0) }}
                                    </span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-1.5 rounded-lg bg-blue-50/60 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900/40">
                                    <span class="text-[11px] font-semibold text-blue-700 dark:text-blue-300">Potensi
                                        Tahunan:</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-300 font-mono-num">
                                        Rp. {{ number_format($this->dashboard['potensiTamanTKP_Tahunan'] ?? 0) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 6. SEGMENTED INTERACTIVE DATA CENTER (Clean Tabbed Tables) -->
    <div x-data="{ currentTab: 'kategori' }"
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <!-- Tab Navigation Header -->
        <div
            class="flex flex-col sm:flex-row sm:items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 gap-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">Rincian Data Operasional</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Pilih tab di bawah untuk melihat rincian
                    kategori, peringkat jukir, kecamatan, atau tren waktu.</p>
            </div>

            <!-- Segmented Control Buttons -->
            <div class="inline-flex p-1 bg-slate-100 dark:bg-slate-800/80 rounded-xl overflow-x-auto max-w-full">
                <button type="button" @click="currentTab = 'kategori'"
                    :class="currentTab === 'kategori' ?
                        'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' :
                        'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all whitespace-nowrap cursor-pointer">
                    Per Kategori
                </button>
                <button type="button" @click="currentTab = 'jukir'"
                    :class="currentTab === 'jukir' ?
                        'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' :
                        'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all whitespace-nowrap cursor-pointer">
                    Top Jukir
                </button>
                <button type="button" @click="currentTab = 'area'"
                    :class="currentTab === 'area' ?
                        'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' :
                        'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all whitespace-nowrap cursor-pointer">
                    Per Wilayah Area
                </button>
                <button type="button" @click="currentTab = 'bulan'"
                    :class="currentTab === 'bulan' ?
                        'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs' :
                        'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                    class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-all whitespace-nowrap cursor-pointer">
                    Tren Bulanan & Triwulan
                </button>
            </div>
        </div>

        <!-- TAB 1: DATA BY KATEGORI -->
        <div x-show="currentTab === 'kategori'" class="overflow-x-auto">
            <div
                class="px-6 py-3 bg-slate-50/50 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800 dark:text-slate-200">Realisasi per Kategori Retribusi</span>
                <span class="text-slate-500 dark:text-slate-400">Tahun {{ $this->tahun }}</span>
            </div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr
                        class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-right">Target</th>
                        <th class="py-3 px-3 text-center">Jukir</th>
                        <th class="py-3 px-3 text-center">Lokasi</th>
                        <th class="py-3 px-4 text-right">Tunai</th>
                        <th class="py-3 px-3 text-right">Trx Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Total</th>
                        <th class="py-3 px-4 text-center">Ach (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @php
                        $kategoriList = $this->kategoriData;
                        $kategoriTargetSum = $kategoriList->sum('target');
                        $kategoriTotalSum = $kategoriList->sum('total');
                    @endphp
                    @foreach ($kategoriList as $kategori)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                                {{ $kategori->kategori }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                Rp. {{ number_format($kategori->target) }}
                            </td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $kategori->jml_jukir ?? 0 }}</td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $kategori->jml_titik ?? 0 }}</td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                Rp. {{ number_format($kategori->total_tunai) }}
                            </td>
                            <td class="px-3 py-3 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                {{ number_format($kategori->total_jml_trx) }}
                            </td>
                            <td
                                class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                Rp. {{ number_format($kategori->total_non_tunai) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                Rp. {{ number_format($kategori->total) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/80 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50">
                                    {{ number_format($kategori->persentase, 2) }} %
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr
                        class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                        <td class="px-4 py-3"># Total</td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($kategoriTargetSum) }}
                        </td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($kategoriList->sum('jml_jukir')) }}
                        </td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($kategoriList->sum('jml_titik')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($kategoriList->sum('total_tunai')) }}
                        </td>
                        <td class="px-3 py-3 text-right font-mono-num">
                            {{ number_format($kategoriList->sum('total_jml_trx')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">
                            Rp. {{ number_format($kategoriList->sum('total_non_tunai')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($kategoriTotalSum) }}
                        </td>
                        <td class="px-4 py-3 text-center font-mono-num text-blue-600 dark:text-blue-400">
                            @if ($kategoriTargetSum != 0)
                                {{ number_format(($kategoriTotalSum / $kategoriTargetSum) * 100, 2) }} %
                            @else
                                0.00 %
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>

            <!-- Sub-table: Pendapatan TKP -->
            <div
                class="px-6 py-3 mt-6 bg-slate-50/50 dark:bg-slate-800/40 border-y border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800 dark:text-slate-200">Rincian Pendapatan Tempat Khusus Parkir
                    (TKP)</span>
                <span class="text-slate-500 dark:text-slate-400">Sub-kategori</span>
            </div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr
                        class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                        <th class="py-3 px-4">Sub Kategori</th>
                        <th class="py-3 px-3 text-center">Jukir</th>
                        <th class="py-3 px-3 text-center">Titik</th>
                        <th class="py-3 px-4 text-right">Tunai</th>
                        <th class="py-3 px-3 text-right">Transaksi</th>
                        <th class="py-3 px-4 text-right">Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @php
                        $tkpList = $this->kategoriTKPData;
                    @endphp
                    @foreach ($tkpList as $tkp)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">
                                {{ $tkp->sub_kategori }}</td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $tkp->jml_jukir }}</td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $tkp->jml_titik }}</td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                Rp. {{ number_format($tkp->total_tunai) }}
                            </td>
                            <td class="px-3 py-3 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                {{ number_format($tkp->total_jml_trx) }}
                            </td>
                            <td
                                class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                Rp. {{ number_format($tkp->total_non_tunai) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                Rp. {{ number_format($tkp->total) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr
                        class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                        <td class="px-4 py-3"># Total TKP</td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($tkpList->sum('jml_jukir')) }}
                        </td>
                        <td class="px-3 py-3 text-center font-mono-num">
                            {{ number_format($tkpList->sum('jml_titik')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($tkpList->sum('total_tunai')) }}
                        </td>
                        <td class="px-3 py-3 text-right font-mono-num">
                            {{ number_format($tkpList->sum('total_jml_trx')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">
                            Rp. {{ number_format($tkpList->sum('total_non_tunai')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">
                            Rp. {{ number_format($tkpList->sum('total')) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- TAB 2: TOP JUKIR (LEADERBOARD) -->
        <div x-show="currentTab === 'jukir'" class="overflow-x-auto" style="display: none;">
            <div
                class="px-6 py-3 bg-slate-50/50 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800 dark:text-slate-200">Top 5 Juru Parkir Penyetor Terbanyak</span>
                <span class="text-slate-500 dark:text-slate-400">Peringkat Kinerja</span>
            </div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr
                        class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                        <th class="py-3 px-4 text-center w-12">Rank</th>
                        <th class="py-3 px-4">Juru Parkir</th>
                        <th class="py-3 px-4">Titik Parkir</th>
                        <th class="py-3 px-4 text-right">Tunai</th>
                        <th class="py-3 px-4 text-right">Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Total Setoran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @foreach ($this->topJukirs() as $index => $data)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 text-center">
                                @if ($index === 0)
                                    <span
                                        class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-300 font-bold text-xs">🥇</span>
                                @elseif ($index === 1)
                                    <span
                                        class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-200 text-slate-700 dark:bg-slate-700 dark:text-slate-200 font-bold text-xs">🥈</span>
                                @elseif ($index === 2)
                                    <span
                                        class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-700/20 text-amber-900 dark:text-amber-300 font-bold text-xs">🥉</span>
                                @else
                                    <span
                                        class="text-xs font-bold text-slate-500 dark:text-slate-400 font-mono-num">#{{ $index + 1 }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="/admin/jukir/{{ $data->id }}" target="_blank"
                                    class="font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">
                                    {{ $data->nama_jukir }}
                                </a>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 font-mono-num mt-0.5">
                                    @if ($data->status == 'Non-Tunai')
                                        {{ $data->merchant_name }}
                                    @else
                                        {{ $data->kode_jukir }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800 dark:text-slate-200">
                                    {{ $data->titik_parkir }}</div>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">
                                    {{ $data->lokasi_parkir }}</p>
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                Rp. {{ number_format($data->Tunai) }}
                            </td>
                            <td
                                class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                Rp. {{ number_format($data->Non_Tunai) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                Rp. {{ number_format($data->Total) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- TAB 3: DATA BY AREA KECAMATAN -->
        <div x-show="currentTab === 'area'" class="overflow-x-auto" style="display: none;">
            <div
                class="px-6 py-3 bg-slate-50/50 dark:bg-slate-800/40 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                <span class="font-bold text-slate-800 dark:text-slate-200">Realisasi Berdasarkan Wilayah
                    Kecamatan</span>
                <span class="text-slate-500 dark:text-slate-400">Kota Mataram</span>
            </div>
            <table class="w-full text-left text-xs">
                <thead>
                    <tr
                        class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                        <th class="py-3 px-4">Area Kecamatan</th>
                        <th class="py-3 px-3 text-center">Jukir</th>
                        <th class="py-3 px-3 text-center">Titik</th>
                        <th class="py-3 px-4 text-right">Tunai</th>
                        <th class="py-3 px-3 text-right">Trx Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Non-Tunai</th>
                        <th class="py-3 px-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @foreach ($byArea as $area)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 font-semibold text-slate-900 dark:text-white">{{ $area->area }}
                            </td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $area->jukirs }}</td>
                            <td class="px-3 py-3 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ $area->titik }}</td>
                            <td class="px-4 py-3 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                Rp. {{ number_format($area->tunai) }}
                            </td>
                            <td class="px-3 py-3 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                {{ number_format($area->jml_trx) }}
                            </td>
                            <td
                                class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                Rp. {{ number_format($area->non_tunai) }}
                            </td>
                            <td class="px-4 py-3 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                Rp. {{ number_format($area->total) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr
                        class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                        <td class="px-4 py-3"># Total Area</td>
                        <td class="px-3 py-3 text-center font-mono-num">{{ number_format($byArea->sum('jukirs')) }}
                        </td>
                        <td class="px-3 py-3 text-center font-mono-num">{{ number_format($byArea->sum('titik')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp. {{ number_format($byArea->sum('tunai')) }}
                        </td>
                        <td class="px-3 py-3 text-right font-mono-num">{{ number_format($byArea->sum('jml_trx')) }}
                        </td>
                        <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">Rp.
                            {{ number_format($byArea->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp. {{ number_format($byArea->sum('total')) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- TAB 4: BULANAN & TRIWULAN -->
        <div x-show="currentTab === 'bulan'" class="p-6 space-y-6" style="display: none;">
            <!-- Realisasi Per Triwulan (Cards) -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                        Realisasi Per Triwulan
                    </h4>
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Q1 - Q4 Tahun
                        {{ $this->tahun }}</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($byTriwulan as $q)
                        <div
                            class="p-4 rounded-xl border border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-800 dark:text-slate-200">{{ $q->label }}</span>
                                <span class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">
                                    {{ number_format($q->total > 0 && $this->dashboard['target'] > 0 ? ($q->total / $this->dashboard['target']) * 100 : 0, 2) }}%
                                </span>
                            </div>
                            <div class="mt-2 text-base font-extrabold text-slate-900 dark:text-white font-mono-num">
                                Rp. {{ number_format($q->total) }}
                            </div>
                            <div
                                class="mt-2 pt-2 border-t border-slate-200/60 dark:border-slate-800 text-[11px] text-slate-600 dark:text-slate-400 flex justify-between">
                                <span>Non-Tunai:</span>
                                <span class="font-mono-num font-semibold text-slate-800 dark:text-slate-200">Rp.
                                    {{ number_format($q->non_tunai) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Tabel Data Per Bulan -->
            <div class="border border-slate-200/80 dark:border-slate-800 rounded-xl overflow-hidden">
                <div
                    class="px-4 py-3 bg-slate-50/80 dark:bg-slate-800/60 border-b border-slate-200/80 dark:border-slate-800 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Rincian Perolehan Per
                        Bulan</span>
                    <button type="button" wire:click="exportBulan"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 dark:bg-emerald-950/70 dark:text-emerald-300 rounded-lg border border-emerald-200/60 dark:border-emerald-800/60 transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z"
                                clip-rule="evenodd" />
                        </svg>
                        <span>Export CSV</span>
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr
                                class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                                <th class="py-2.5 px-4">Bulan</th>
                                <th class="py-2.5 px-4 text-right">Berlangganan</th>
                                <th class="py-2.5 px-4 text-right">Tunai</th>
                                <th class="py-2.5 px-3 text-right">Trx Non-Tunai</th>
                                <th class="py-2.5 px-4 text-right">Non-Tunai</th>
                                <th class="py-2.5 px-4 text-right">Total</th>
                                <th class="py-2.5 px-4 text-center">Ach (%)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                            @foreach ($byBulan as $data)
                                <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                                    <td class="px-4 py-2.5 font-semibold text-slate-900 dark:text-white">
                                        {{ date('F', mktime(0, 0, 0, $data->bulan, 1)) }} {{ $data->tahun }}
                                    </td>
                                    <td
                                        class="px-4 py-2.5 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                        Rp. {{ number_format($data->berlangganan) }}
                                    </td>
                                    <td
                                        class="px-4 py-2.5 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                        Rp. {{ number_format($data->tunai) }}
                                    </td>
                                    <td
                                        class="px-3 py-2.5 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                        {{ number_format($data->jml_trx) }}
                                    </td>
                                    <td
                                        class="px-4 py-2.5 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                        Rp. {{ number_format($data->non_tunai) }}
                                    </td>
                                    <td
                                        class="px-4 py-2.5 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                        Rp. {{ number_format($data->total) }}
                                    </td>
                                    <td
                                        class="px-4 py-2.5 text-center font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                        {{ number_format($data->total > 0 && $this->dashboard['target'] > 0 ? ($data->total / $this->dashboard['target']) * 100 : 0, 2) }}
                                        %
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr
                                class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                                <td class="px-4 py-3"># Total Tahunan</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp.
                                    {{ number_format($byBulan->sum('berlangganan')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp.
                                    {{ number_format($byBulan->sum('tunai')) }}</td>
                                <td class="px-3 py-3 text-right font-mono-num">
                                    {{ number_format($byBulan->sum('jml_trx')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">Rp.
                                    {{ number_format($byBulan->sum('non_tunai')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp.
                                    {{ number_format($byBulan->sum('total')) }}</td>
                                <td class="px-4 py-3 text-center font-mono-num text-blue-600 dark:text-blue-400">
                                    {{ number_format($byBulan->sum('total') > 0 && $this->dashboard['target'] > 0 ? ($byBulan->sum('total') / $this->dashboard['target']) * 100 : 0, 2) }}
                                    %
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Tabel Kategori Per Bulan (dengan Sub-kategori TKP Alpine Collapse) -->
            <div class="border border-slate-200/80 dark:border-slate-800 rounded-xl overflow-hidden mt-6">
                <div
                    class="px-4 py-3 bg-slate-50/80 dark:bg-slate-800/60 border-b border-slate-200/80 dark:border-slate-800">
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Rincian Kategori Per
                        Bulan</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr
                                class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/30 dark:bg-slate-800/20">
                                <th class="py-2.5 px-4">Bulan</th>
                                <th class="py-2.5 px-4">Kategori</th>
                                <th class="py-2.5 px-3 text-center">Titik</th>
                                <th class="py-2.5 px-3 text-center">Jukir</th>
                                <th class="py-2.5 px-4 text-right">Tunai</th>
                                <th class="py-2.5 px-3 text-right">Trx</th>
                                <th class="py-2.5 px-4 text-right">Non-Tunai</th>
                                <th class="py-2.5 px-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                            @php
                                $byMonth = $this->kategoriByMonth->groupBy('bulan');
                                $tkpByMonth = $this->kategoriByMonthTKP->groupBy('bulan');
                            @endphp
                            @foreach ($byMonth as $bulan => $rows)
                                <tr class="bg-blue-50/60 dark:bg-blue-950/40">
                                    <td colspan="8"
                                        class="px-4 py-1.5 text-xs font-bold text-blue-700 dark:text-blue-300 uppercase tracking-wider">
                                        {{ date('F', mktime(0, 0, 0, $bulan, 1)) }} {{ $rows->first()->tahun }}
                                    </td>
                                </tr>
                                @foreach ($rows as $row)
                                    @if ($row->kategori === 'TKP')
                                        @php
                                            $tkpSubRows = isset($tkpByMonth[$bulan]) ? $tkpByMonth[$bulan] : collect();
                                        @endphp
                        <tbody x-data="{ open: false }">
                            <tr class="hover:bg-blue-50/30 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-4 py-2 text-slate-500 dark:text-slate-400 font-medium">
                                    {{ date('M', mktime(0, 0, 0, $row->bulan, 1)) }} - {{ $row->tahun }}
                                </td>
                                <td class="px-4 py-2 font-semibold text-slate-900 dark:text-white">
                                    <div class="flex items-center gap-1">
                                        <span>{{ $row->kategori }}</span>
                                        @if ($tkpSubRows->isNotEmpty())
                                            <button type="button" @click="open = !open"
                                                class="ml-1 inline-flex items-center justify-center w-5 h-5 rounded text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/50 transition-all focus:outline-none cursor-pointer"
                                                :title="open ? 'Sembunyikan' : 'Tampilkan sub-kategori'">
                                                <svg class="w-3.5 h-3.5 transition-transform duration-200"
                                                    :class="open ? 'rotate-180' : 'rotate-0'" viewBox="0 0 20 20"
                                                    fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-2 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                    {{ number_format($row->jml_titik) }}</td>
                                <td class="px-3 py-2 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                    {{ number_format($row->jml_jukir) }}</td>
                                <td class="px-4 py-2 text-right font-mono-num text-slate-700 dark:text-slate-300">Rp.
                                    {{ number_format($row->tunai) }}</td>
                                <td class="px-3 py-2 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                    {{ number_format($row->jml_trx) }}</td>
                                <td
                                    class="px-4 py-2 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                    Rp. {{ number_format($row->non_tunai) }}</td>
                                <td
                                    class="px-4 py-2 text-right font-mono-num font-bold text-slate-900 dark:text-white">
                                    Rp. {{ number_format($row->total) }}</td>
                            </tr>
                            @foreach ($tkpSubRows as $sub)
                                <tr x-show="open" x-cloak
                                    class="text-slate-600 dark:text-slate-300 bg-slate-50/50 dark:bg-slate-800/50 hover:bg-slate-100 dark:hover:bg-slate-800/80">
                                    <td class="px-4 py-1.5 text-xs"></td>
                                    <td class="pl-7 pr-4 py-1.5 text-xs text-blue-600 dark:text-blue-400 font-medium">
                                        <span class="mr-1 opacity-50">↳</span>{{ $sub->sub_kategori }}
                                    </td>
                                    <td
                                        class="px-3 py-1.5 text-center font-mono-num text-slate-700 dark:text-slate-300">
                                        {{ number_format($sub->jml_titik) }}</td>
                                    <td
                                        class="px-3 py-1.5 text-center font-mono-num text-slate-700 dark:text-slate-300">
                                        {{ number_format($sub->jml_jukir) }}</td>
                                    <td
                                        class="px-4 py-1.5 text-right font-mono-num text-slate-700 dark:text-slate-300">
                                        Rp. {{ number_format($sub->tunai) }}</td>
                                    <td
                                        class="px-3 py-1.5 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                        {{ number_format($sub->jml_trx) }}</td>
                                    <td class="px-4 py-1.5 text-right font-mono-num text-blue-600 dark:text-blue-400">
                                        Rp. {{ number_format($sub->non_tunai) }}</td>
                                    <td
                                        class="px-4 py-1.5 text-right font-mono-num font-semibold text-slate-900 dark:text-white">
                                        Rp. {{ number_format($sub->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    @else
                        <tr class="hover:bg-blue-50/30 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-2 text-slate-500 dark:text-slate-400 font-medium">
                                {{ date('M', mktime(0, 0, 0, $row->bulan, 1)) }} - {{ $row->tahun }}
                            </td>
                            <td class="px-4 py-2 font-semibold text-slate-900 dark:text-white">{{ $row->kategori }}
                            </td>
                            <td class="px-3 py-2 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ number_format($row->jml_titik) }}</td>
                            <td class="px-3 py-2 text-center font-mono-num text-slate-800 dark:text-slate-200">
                                {{ number_format($row->jml_jukir) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num text-slate-700 dark:text-slate-300">Rp.
                                {{ number_format($row->tunai) }}</td>
                            <td class="px-3 py-2 text-right font-mono-num text-slate-600 dark:text-slate-300">
                                {{ number_format($row->jml_trx) }}</td>
                            <td
                                class="px-4 py-2 text-right font-mono-num text-blue-600 dark:text-blue-400 font-semibold">
                                Rp. {{ number_format($row->non_tunai) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num font-bold text-slate-900 dark:text-white">Rp.
                                {{ number_format($row->total) }}</td>
                        </tr>
                        @endif
                        @endforeach
                        <!-- Subtotal per Month -->
                        <tr
                            class="text-xs font-semibold text-blue-900 dark:text-blue-200 bg-blue-100/50 dark:bg-blue-950/60">
                            <td class="px-4 py-2" colspan="2">
                                Subtotal {{ date('F', mktime(0, 0, 0, $bulan, 1)) }} - {{ $row->tahun }}
                            </td>
                            <td class="px-3 py-2 text-center font-mono-num">
                                {{ number_format($rows->sum('jml_titik')) }}</td>
                            <td class="px-3 py-2 text-center font-mono-num">
                                {{ number_format($rows->sum('jml_jukir')) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num">Rp.
                                {{ number_format($rows->sum('tunai')) }}</td>
                            <td class="px-3 py-2 text-right font-mono-num">{{ number_format($rows->sum('jml_trx')) }}
                            </td>
                            <td class="px-4 py-2 text-right font-mono-num">Rp.
                                {{ number_format($rows->sum('non_tunai')) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num">Rp.
                                {{ number_format($rows->sum('total')) }}</td>
                        </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                            <tr
                                class="bg-slate-50 dark:bg-slate-800/70 font-bold text-slate-900 dark:text-white border-t border-slate-200 dark:border-slate-800">
                                <td class="px-4 py-3" colspan="4"># Total Semua Bulan</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp.
                                    {{ number_format($this->kategoriByMonth->sum('tunai')) }}</td>
                                <td class="px-3 py-3 text-right font-mono-num">
                                    {{ number_format($this->kategoriByMonth->sum('jml_trx')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num text-blue-600 dark:text-blue-400">Rp.
                                    {{ number_format($this->kategoriByMonth->sum('non_tunai')) }}</td>
                                <td class="px-4 py-3 text-right font-mono-num">Rp.
                                    {{ number_format($this->kategoriByMonth->sum('total')) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@push('scripts')
    <script>
        window.addEventListener('download-report', event => {
            window.open(event.detail.url, '_blank');
        });
    </script>
@endpush
