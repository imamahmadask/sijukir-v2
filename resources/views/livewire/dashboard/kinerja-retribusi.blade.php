<div class="space-y-6" x-data="{ isPenangguhanOpen: false, showTargetLama: false }">
    @php
        $d = $dashboard ?? $this->dashboard;
        $p = $persentase ?? $this->persentase;
        $t = $this->tahun;
    @endphp

    @if (session()->has('target_success'))
        <div class="p-3.5 mb-4 text-xs font-semibold text-emerald-800 bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 rounded-xl flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <span>{{ session('target_success') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 dark:text-emerald-300 font-bold">&times;</button>
        </div>
    @endif

    <!-- 1. RINGKASAN CAPAIAN & KINERJA RETRIBUSI (KONSISTEN 4 CARD PER BARIS) -->
    <div>
        <div class="flex flex-wrap items-center justify-between mb-3 gap-2">
            <div class="flex flex-wrap items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-600 inline-block"></span>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300">
                    Kinerja Retribusi &amp; Realisasi Anggaran (TA {{ $t }})
                </h3>
                @if (!empty($d['is_perubahan']))
                    <button type="button" @click="showTargetLama = !showTargetLama"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium rounded-full border shadow-xs transition-all focus:outline-none cursor-pointer"
                        :class="showTargetLama 
                            ? 'bg-blue-100 text-blue-700 border-blue-300 dark:bg-blue-900/50 dark:text-blue-300 dark:border-blue-700' 
                            : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-50 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700 dark:hover:bg-slate-750'">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <span x-text="showTargetLama ? 'Sembunyikan Target Awal' : 'Lihat Target Awal (Murni)'"></span>
                    </button>
                @endif
            </div>
            <span class="text-xs text-slate-500 dark:text-slate-400 font-medium">Ringkasan Eksekutif</span>
        </div>

        {{-- Row 1: 4 Card Kinerja APBD (Target, Realisasi, Capaian %, Selisih) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- Card 1: Target Retribusi --}}
            <x-card class="p-4 sm:p-5 relative overflow-visible transition-all hover:border-blue-500/40 flex flex-col justify-between" x-data="{ openInfoTarget: false }">
                <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600 rounded-t-2xl"></div>
                <div>
                    <div class="flex items-center justify-between relative">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Target Retribusi
                            </span>
                            @if (!empty($d['is_perubahan']))
                                <button type="button" @click.stop="openInfoTarget = !openInfoTarget"
                                    title="Klik untuk melihat detail informasi perubahan target"
                                    class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold text-blue-700 bg-blue-100 hover:bg-blue-200 rounded-full dark:bg-blue-900/60 dark:text-blue-300 dark:hover:bg-blue-800/80 transition-colors focus:outline-none cursor-pointer">
                                    <span>Perubahan</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                    </svg>
                                </button>
                            @endif
                        </div>

                        @if (!empty($d['is_perubahan']))
                            <div x-show="openInfoTarget" x-cloak @click.away="openInfoTarget = false"
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                class="absolute left-0 top-8 z-30 w-72 sm:w-80 p-3.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl shadow-xl text-xs text-left">
                                <div class="flex items-center justify-between pb-2 mb-2 border-b border-slate-100 dark:border-slate-800">
                                    <span class="font-bold text-slate-800 dark:text-slate-100 flex items-center gap-1.5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600 dark:text-blue-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Detail Perubahan Target
                                    </span>
                                    <button type="button" @click="openInfoTarget = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 font-bold text-sm leading-none cursor-pointer">&times;</button>
                                </div>
                                <div class="space-y-2 text-slate-600 dark:text-slate-300">
                                    <div>
                                        <span class="block text-[11px] text-slate-400 dark:text-slate-400">Tanggal Perubahan:</span>
                                        <span class="font-semibold text-slate-800 dark:text-slate-100">
                                            {{ !empty($d['tgl_perubahan_target']) ? date('d/m/Y', strtotime($d['tgl_perubahan_target'])) : '-' }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="block text-[11px] text-slate-400 dark:text-slate-400">Dasar Hukum Perubahan:</span>
                                        <p class="font-medium text-slate-800 dark:text-slate-100 leading-relaxed whitespace-normal break-words">
                                            {{ !empty($d['dasar_hukum']) ? $d['dasar_hukum'] : '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="flex items-center gap-1">
                            @if (auth()->check() && auth()->user()->role === 'admin')
                                <button type="button" wire:click="openModalTarget" title="Ubah / Sesuaikan Target (Khusus Admin)"
                                    class="p-1 text-slate-400 hover:text-blue-600 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 dark:hover:text-blue-400 transition-colors cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </button>
                            @endif
                            <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.143 2.143L15 7.5" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-xl xl:text-2xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight truncate"
                            title="Rp. {{ number_format($d['target']) }}">
                            Rp. {{ number_format($d['target']) }}
                        </div>
                        @if (!empty($d['is_perubahan']))
                            <div x-show="showTargetLama" x-cloak class="mt-1 text-xs text-slate-500 dark:text-slate-400 font-mono-num flex items-center justify-between">
                                <span>Target Awal:</span>
                                <span class="font-semibold text-slate-700 dark:text-slate-300">Rp. {{ number_format($d['target_awal']) }}</span>
                            </div>
                            <div x-show="showTargetLama" x-cloak class="text-[11px] font-mono-num flex items-center justify-between {{ ($d['target'] - $d['target_awal']) >= 0 ? 'text-blue-600 dark:text-blue-400' : 'text-rose-600 dark:text-rose-400' }}">
                                <span>Perubahan:</span>
                                <span>{{ ($d['target'] - $d['target_awal']) >= 0 ? '+' : '' }}Rp. {{ number_format($d['target'] - $d['target_awal']) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="mt-auto pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    <span>Ketetapan APBD</span>
                    <span class="px-2 py-0.5 rounded-md font-semibold text-[11px] bg-blue-50 dark:bg-blue-950/70 text-blue-700 dark:text-blue-300">
                        TA {{ $t }}
                    </span>
                </div>
            </x-card>

            {{-- Card 2: Realisasi Penerimaan --}}
            <x-card class="p-4 sm:p-5 relative overflow-hidden transition-all hover:border-blue-500/40 flex flex-col justify-between" x-data="{ isPenangguhanOpen: false }">
                <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Realisasi Penerimaan
                        </span>
                        <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-xl xl:text-2xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight truncate"
                            title="Rp. {{ number_format($d['total']) }}">
                            Rp. {{ number_format($d['total']) }}
                        </div>
                    </div>
                </div>
                <div class="mt-auto pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    @if ($t > 2022)
                        <button type="button" @click="isPenangguhanOpen = true"
                            class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition-colors focus:outline-none cursor-pointer">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                            <span>Rincian penangguhan</span>
                        </button>

                        <template x-teleport="body">
                            <div x-show="isPenangguhanOpen" x-cloak
                                @keydown.escape.window="isPenangguhanOpen = false"
                                class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs transition-opacity duration-200">
                                <div @click.away="isPenangguhanOpen = false"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                                    class="w-full max-w-md bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl p-5 space-y-4 text-left">
                                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-bold text-slate-900 dark:text-white">Rincian Koreksi Penangguhan</h4>
                                                <p class="text-[11px] text-slate-500 dark:text-slate-400">Penyesuaian realisasi anggaran TA {{ $t }}</p>
                                            </div>
                                        </div>
                                        <button type="button" @click="isPenangguhanOpen = false"
                                            class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition-colors cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="space-y-2.5">
                                        <div class="flex items-start justify-between gap-3 p-3 rounded-xl bg-emerald-50/60 dark:bg-emerald-950/30 border border-emerald-100 dark:border-emerald-900/40">
                                            <div>
                                                <span class="text-xs font-semibold text-slate-800 dark:text-slate-200 block">+ Ditangguhkan Tahun Sebelumnya</span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400">Masuk pengakuan realisasi TA {{ $t }}</span>
                                            </div>
                                            <span class="font-bold text-emerald-600 dark:text-emerald-400 font-mono-num shrink-0 text-right text-sm">
                                                Rp. {{ number_format($d['ditangguhkan_sebelum'] ?? 0) }}
                                            </span>
                                        </div>
                                        <div class="flex items-start justify-between gap-3 p-3 rounded-xl bg-rose-50/60 dark:bg-rose-950/30 border border-rose-100 dark:border-rose-900/40">
                                            <div>
                                                <span class="text-xs font-semibold text-slate-800 dark:text-slate-200 block">- Ditangguhkan ke Tahun Setelahnya</span>
                                                <span class="text-[11px] text-slate-500 dark:text-slate-400">Dialihkan ke pembukuan tahun berikutnya</span>
                                            </div>
                                            <span class="font-bold text-rose-600 dark:text-rose-400 font-mono-num shrink-0 text-right text-sm">
                                                Rp. {{ number_format($d['ditangguhkan_setelah'] ?? 0) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                                        <span class="font-medium text-slate-600 dark:text-slate-400">Total Netto Koreksi:</span>
                                        @php
                                            $nettoKoreksi = ($d['ditangguhkan_sebelum'] ?? 0) - ($d['ditangguhkan_setelah'] ?? 0);
                                        @endphp
                                        <span class="font-bold font-mono-num text-sm {{ $nettoKoreksi >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                            {{ $nettoKoreksi >= 0 ? '+' : '' }}Rp. {{ number_format($nettoKoreksi) }}
                                        </span>
                                    </div>
                                    <div>
                                        <button type="button" @click="isPenangguhanOpen = false"
                                            class="w-full py-2 px-3 text-xs font-semibold rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 transition-colors cursor-pointer">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    @else
                        <span>Penerimaan Bruto</span>
                    @endif

                    <span class="px-2 py-0.5 rounded-md font-semibold text-[11px] bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300">
                        Total Capaian
                    </span>
                </div>
            </x-card>

            {{-- Card 3: Persentase Capaian --}}
            <x-card class="p-4 sm:p-5 relative overflow-hidden transition-all hover:border-blue-500/40 flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Tingkat Capaian
                        </span>
                        @if ($p >= 100)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/40 dark:border-emerald-800/40">
                                Tercapai
                            </span>
                        @elseif ($p >= 70)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40">
                                Baik
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200/40 dark:border-amber-800/40">
                                Dalam Proses
                            </span>
                        @endif
                    </div>
                    <div class="mt-3">
                        <div class="text-xl xl:text-2xl font-extrabold text-blue-600 dark:text-blue-400 font-mono-num tracking-tight">
                            {{ number_format($p, 2) }}%
                        </div>
                        @if (!empty($d['is_perubahan']))
                            <div x-show="showTargetLama" x-cloak class="mt-1 text-xs text-slate-500 dark:text-slate-400 font-mono-num flex items-center justify-between">
                                <span>Capaian Target Awal:</span>
                                <span class="font-semibold text-slate-700 dark:text-slate-300">{{ number_format($d['persentase_awal'] ?? 0, 2) }}%</span>
                            </div>
                        @endif
                    </div>
                    <div class="mt-2.5 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-blue-600 via-blue-500 to-sky-400 transition-all duration-500"
                            style="width: {{ min(max($p, 0), 100) }}%;"></div>
                    </div>
                </div>
                <div class="mt-auto pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    @if (!empty($d['is_current_year']))
                        @php
                            $pacingDiff = (float) ($d['pacing_diff'] ?? 0);
                            $idealPacing = (float) ($d['ideal_pacing'] ?? 0);
                        @endphp
                        <span title="Pacing waktu berjalan vs capaian realisasi">
                            Ideal: <strong class="font-mono-num text-slate-700 dark:text-slate-200">{{ number_format($idealPacing, 1) }}%</strong>
                        </span>
                        <span class="font-mono-num font-bold text-[11px] {{ $pacingDiff >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                            {{ $pacingDiff >= 0 ? '+' : '' }}{{ number_format($pacingDiff, 1) }}% pacing
                        </span>
                    @else
                        <span>Progress APBD</span>
                        <span class="font-mono-num font-semibold text-blue-600 dark:text-blue-400 text-[11px]">
                            {{ min(max(number_format($p, 1), 0), 100) }}% target
                        </span>
                    @endif
                </div>
            </x-card>

            {{-- Card 4: Selisih dari Target (Sisa / Surplus) --}}
            <x-card class="p-4 sm:p-5 relative overflow-hidden transition-all hover:border-blue-500/40 flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 {{ $d['selisihtarget'] < 0 ? 'bg-blue-600' : 'bg-emerald-500' }}"></div>
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Selisih Target
                        </span>
                        <div class="w-8 h-8 rounded-xl {{ $d['selisihtarget'] < 0 ? 'bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400' : 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400' }} flex items-center justify-center shrink-0">
                            @if ($d['selisihtarget'] < 0)
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6 9 12.75l4.286-4.286a11.948 11.948 0 0 1 4.306 6.43l.776 2.898m0 0 3.182-5.511m-3.182 5.51-5.511-3.181" />
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                                </svg>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-xl xl:text-2xl font-extrabold font-mono-num tracking-tight truncate {{ $d['selisihtarget'] < 0 ? 'text-slate-900 dark:text-white' : 'text-emerald-600 dark:text-emerald-400' }}"
                            title="Rp. {{ number_format($d['selisihtarget']) }}">
                            Rp. {{ number_format($d['selisihtarget']) }}
                        </div>
                        @if (!empty($d['is_perubahan']))
                            <div x-show="showTargetLama" x-cloak class="mt-1 text-xs text-slate-500 dark:text-slate-400 font-mono-num flex items-center justify-between">
                                <span>Selisih Target Awal:</span>
                                <span class="font-semibold text-slate-700 dark:text-slate-300">Rp. {{ number_format($d['selisih_awal'] ?? 0) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="mt-auto pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs">
                    <span class="font-semibold flex items-center gap-1.5 {{ $d['selisihtarget'] < 0 ? 'text-blue-600 dark:text-blue-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $d['selisihtarget'] < 0 ? 'bg-blue-500' : 'bg-emerald-500' }}"></span>
                        {{ $d['selisihtarget'] < 0 ? 'Sisa Target' : 'Surplus' }}
                    </span>
                    <span class="text-blue-600 dark:text-blue-400 font-semibold text-[11px] font-mono-num">
                        {{ $p < 100 ? number_format(100 - $p, 1) . '% lagi' : 'Tuntas' }}
                    </span>
                </div>
            </x-card>

        </div>

        {{-- Row 2: 4 Card Analitis Kas & Aktivitas Transaksi (Netto, Volume Trx, Rerata Nominal, Rerata Trx) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">

            {{-- Card 5: Total Netto (Kas Daerah) --}}
            <x-card class="p-4 sm:p-5 relative overflow-hidden transition-all hover:border-blue-500/40 flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Total Netto Kas
                        </span>
                        <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-xl xl:text-2xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight truncate"
                            title="Rp. {{ number_format($d['netto']) }}">
                            Rp. {{ number_format($d['netto']) }}
                        </div>
                    </div>
                </div>
                <div class="mt-auto pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    <span>Masuk Kas Daerah</span>
                    <span class="font-mono-num font-semibold text-blue-600 dark:text-blue-400 text-[11px]">
                        {{ $d['total'] > 0 ? number_format(($d['netto'] / $d['total']) * 100, 1) : 0 }}% bruto
                    </span>
                </div>
            </x-card>

            {{-- Card 6: Total Volume Transaksi --}}
            <x-card class="p-4 sm:p-5 relative overflow-hidden transition-all hover:border-blue-500/40 flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Volume Transaksi
                        </span>
                        <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15A2.25 2.25 0 0 0 2.25 6.75v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <div class="text-xl xl:text-2xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight truncate"
                            title="{{ number_format($d['countTrx']) }}">
                            {{ number_format($d['countTrx']) }}
                        </div>
                        <span class="text-xs font-semibold text-slate-400 font-sans">trx</span>
                    </div>
                </div>
                <div class="mt-auto pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    <span>Non-Tunai (QRIS)</span>
                    <span class="inline-flex items-center gap-1 font-semibold text-blue-600 dark:text-blue-400 font-mono-num text-[11px]">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        Terverifikasi
                    </span>
                </div>
            </x-card>

            {{-- Card 7: Rata-rata Penerimaan Harian --}}
            <x-card class="p-4 sm:p-5 relative overflow-hidden transition-all hover:border-blue-500/40 flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Rerata Penerimaan
                        </span>
                        <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <div class="text-xl xl:text-2xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight truncate"
                            title="Rp. {{ number_format($d['average']) }}">
                            Rp. {{ number_format($d['average']) }}
                        </div>
                        <span class="text-xs font-semibold text-slate-400 font-sans">/hari</span>
                    </div>
                </div>
                <div class="mt-auto pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    <span>Estimasi Harian</span>
                    <span class="px-2 py-0.5 rounded-md font-semibold text-[11px] bg-blue-50 dark:bg-blue-950/70 text-blue-700 dark:text-blue-300 font-mono-num">
                        TA {{ $t }}
                    </span>
                </div>
            </x-card>

            {{-- Card 8: Rata-rata Transaksi Harian --}}
            <x-card class="p-4 sm:p-5 relative overflow-hidden transition-all hover:border-blue-500/40 flex flex-col justify-between">
                <div class="absolute top-0 left-0 right-0 h-1 bg-blue-600"></div>
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                            Rerata Transaksi
                        </span>
                        <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 flex items-baseline gap-1.5">
                        <div class="text-xl xl:text-2xl font-extrabold text-slate-900 dark:text-white font-mono-num tracking-tight truncate"
                            title="~{{ number_format($d['averageTrx']) }}">
                            ~{{ number_format($d['averageTrx']) }}
                        </div>
                        <span class="text-xs font-semibold text-slate-400 font-sans">trx/hari</span>
                    </div>
                </div>
                <div class="mt-auto pt-2.5 border-t border-slate-100 dark:border-slate-800/80 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                    <span>Aktivitas Harian</span>
                    <span class="inline-flex items-center gap-1 font-semibold text-blue-600 dark:text-blue-400 font-mono-num text-[11px]">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        Non-Tunai
                    </span>
                </div>
            </x-card>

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
            $totalPendapatanKanal = $d['nonTunai'] + $d['tunai'] + $d['berlangganan'] ?: 1;
            $pctNonTunai = ($d['nonTunai'] / $totalPendapatanKanal) * 100;
            $pctTunai = ($d['tunai'] / $totalPendapatanKanal) * 100;
            $pctLangganan = ($d['berlangganan'] / $totalPendapatanKanal) * 100;
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Non-Tunai (QRIS) -->
            <x-card class="p-4 transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Non-Tunai</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40 font-mono-num">
                        {{ number_format($pctNonTunai, 1) }}%
                    </span>
                </div>
                <div class="mt-3">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                        Rp. {{ number_format($d['nonTunai']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        <span class="font-semibold text-blue-600 dark:text-blue-400 font-mono-num">
                            {{ number_format($d['countTrx']) }}
                        </span> transaksi tercatat
                    </p>
                </div>
                <div class="mt-3 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: {{ min($pctNonTunai, 100) }}%"></div>
                </div>
            </x-card>

            <!-- Setoran Tunai -->
            <x-card class="p-4 transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Tunai</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40 font-mono-num">
                        {{ number_format($pctTunai, 1) }}%
                    </span>
                </div>
                <div class="mt-3">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                        Rp. {{ number_format($d['tunai']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Transaksi Migrasi Jukir Baru
                    </p>
                </div>
                <div class="mt-3 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 dark:bg-blue-500 rounded-full" style="width: {{ min($pctTunai, 100) }}%"></div>
                </div>
            </x-card>

            <!-- Parkir Berlangganan -->
            <x-card class="p-4 transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Parkir Berlangganan</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40 font-mono-num">
                        {{ number_format($pctLangganan, 1) }}%
                    </span>
                </div>
                <div class="mt-3">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                        Rp. {{ number_format($d['berlangganan']) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Stiker & Kartu Berlangganan
                    </p>
                </div>
                <div class="mt-3 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 dark:bg-blue-500 rounded-full" style="width: {{ min($pctLangganan, 100) }}%"></div>
                </div>
            </x-card>

            <!-- Parkir Insidentil -->
            @php
                $insidentilVal = (float) ($d['insidentil'] ?? 0);
                $insidentilPct = $d['total'] > 0 ? ($insidentilVal / $d['total']) * 100 : 0;
            @endphp
            <x-card class="p-4 transition-all hover:border-blue-500/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Parkir Insidentil</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/40 dark:border-blue-800/40 font-mono-num">
                        {{ number_format($insidentilPct, 1) }}%
                    </span>
                </div>
                <div class="mt-3">
                    <div class="text-xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                        Rp. {{ number_format($insidentilVal) }}
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                        Event Insidentil
                    </p>
                </div>
                <div class="mt-3 w-full h-1.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 dark:bg-blue-500 rounded-full" style="width: {{ min($insidentilPct, 100) }}%"></div>
                </div>
            </x-card>
        </div>
    </div>

    {{-- Modal Perubahan / Penyesuaian Target (Khusus Admin) --}}
    @if ($showModalTarget)
        <template x-teleport="body">
            <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs transition-opacity duration-200">
                <div class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl overflow-hidden text-left"
                    @click.away="$wire.closeModalTarget()"
                    @keydown.escape.window="$wire.closeModalTarget()">
                    {{-- Modal Header --}}
                    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-850">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-900 dark:text-white">
                                    Penetapan Perubahan Target TA {{ $t }}
                                </h4>
                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                    Target awal murni tetap tersimpan sebagai baseline historis
                                </p>
                            </div>
                        </div>
                        <button type="button" wire:click="closeModalTarget"
                            class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 flex items-center justify-center transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Modal Body --}}
                    <div class="p-6 space-y-4">
                        {{-- Info Baseline Target Awal --}}
                        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-700/80 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400 block uppercase tracking-wider">Target Awal (Murni)</span>
                                <span class="text-xs text-slate-500 dark:text-slate-400">Baseline awal tahun anggaran</span>
                            </div>
                            <span class="text-base font-extrabold font-mono-num text-slate-800 dark:text-slate-200">
                                Rp. {{ number_format((float) $form_target_awal) }}
                            </span>
                        </div>

                        {{-- Input Target Baru --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                                Nilai Target Baru / Perubahan (Rp) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" wire:model.live.debounce.300ms="form_target_baru"
                                class="w-full px-3.5 py-2 text-sm font-mono-num font-bold border border-slate-300 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition-shadow"
                                placeholder="Masukkan nilai target baru">
                            @if ((float) $form_target_baru > 0 && (float) $form_target_awal > 0 && (float) $form_target_baru != (float) $form_target_awal)
                                <div class="mt-1 text-xs font-mono-num font-medium {{ (float) $form_target_baru > (float) $form_target_awal ? 'text-blue-600 dark:text-blue-400' : 'text-rose-600 dark:text-rose-400' }}">
                                    Selisih perubahan: {{ (float) $form_target_baru > (float) $form_target_awal ? '+' : '' }}Rp. {{ number_format((float) $form_target_baru - (float) $form_target_awal) }}
                                </div>
                            @endif
                            @error('form_target_baru') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Tanggal Penetapan Perubahan --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                                Tanggal Penetapan Perubahan Target
                            </label>
                            <input type="date" wire:model="form_tgl_perubahan"
                                class="w-full px-3.5 py-2 text-sm border border-slate-300 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Mencatat tanggal penetapan surat/perda revisi target</span>
                        </div>

                        {{-- Dasar Hukum Perubahan --}}
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">
                                Dasar Hukum Perubahan Target
                            </label>
                            <textarea wire:model="form_dasar_hukum" rows="2"
                                class="w-full px-3.5 py-2 text-sm border border-slate-300 dark:border-slate-700 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                placeholder="Contoh: Peraturan Daerah Kota Samarinda No. X Tahun 2026 tentang Perubahan APBD TA 2026"></textarea>
                            <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Keterangan regulasi / dasar hukum penetapan perubahan target</span>
                            @error('form_dasar_hukum') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        {{-- Distribusi Alokasi Kategori --}}
                        <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-800 dark:text-slate-200 mb-2">
                                Alokasi Target per Kategori
                            </label>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 dark:text-slate-400 mb-1">Target TJU (Rp)</label>
                                    <input type="number" wire:model="form_target_tju"
                                        class="w-full px-3 py-1.5 text-xs font-mono-num border border-slate-300 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 dark:text-slate-400 mb-1">Target TKP (Rp)</label>
                                    <input type="number" wire:model="form_target_tkp"
                                        class="w-full px-3 py-1.5 text-xs font-mono-num border border-slate-300 dark:border-slate-700 rounded-lg bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </div>
                            </div>
                            @php
                                $totalKategoriInput = (float) $form_target_tju + (float) $form_target_tkp;
                                $diffKategori = (float) $form_target_baru - $totalKategoriInput;
                            @endphp
                            <div class="mt-2 text-xs flex justify-between items-center font-mono-num {{ $diffKategori == 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                <span>Total Kategori: Rp. {{ number_format($totalKategoriInput) }}</span>
                                @if ($diffKategori != 0 && (float) $form_target_baru > 0)
                                    <span class="font-semibold">(Selisih: Rp. {{ number_format($diffKategori) }})</span>
                                @else
                                    <span class="font-semibold">✓ Sesuai Target Baru</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Modal Footer --}}
                    <div class="flex items-center justify-end px-6 py-4 bg-slate-50 dark:bg-slate-850 border-t border-slate-100 dark:border-slate-800 gap-3">
                        <button type="button" wire:click="closeModalTarget"
                            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-800 border border-slate-300 dark:border-slate-700 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-750 transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="button" wire:click="saveTargetPerubahan" wire:loading.attr="disabled"
                            class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 rounded-xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors flex items-center gap-2 cursor-pointer shadow-xs disabled:opacity-50">
                            <span wire:loading wire:target="saveTargetPerubahan" class="inline-block w-3.5 h-3.5 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                            Simpan Perubahan Target
                        </button>
                    </div>
                </div>
            </div>
        </template>
    @endif
</div>
