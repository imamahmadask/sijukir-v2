<div class="space-y-6 pb-8 mt-4" x-data="{ showTargetLama: false }" @toggle-target-lama.window="showTargetLama = $event.detail.show">
    @php
        $kategoriList = $kategoriData;
        $tkpList = $kategoriTKPData;
        $byMonthGrouped = $kategoriByMonth->groupBy('bulan');
        $tkpByMonthGrouped = $kategoriByMonthTKP->groupBy('bulan');
        $kategoriTargetSum = $kategoriList->sum('target');
        $kategoriTotalSum = $kategoriList->sum('total');
        $kategoriAchTotal = $kategoriTargetSum != 0 ? ($kategoriTotalSum / $kategoriTargetSum) * 100 : 0;
        $bulanTotalSum = $byBulan->sum('total');
        $bulanAchTotal = $bulanTotalSum > 0 && $target > 0 ? ($bulanTotalSum / $target) * 100 : 0;
        $triwulanTotalSum = $byTriwulan->sum('total');
        $triwulanAchTotal = $triwulanTotalSum > 0 && $target > 0 ? ($triwulanTotalSum / $target) * 100 : 0;
    @endphp

    <!-- 1. Data By Kategori -->
    <section x-data="{ view: 'list' }"
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200/80 dark:border-gray-700/70 shadow-xs overflow-hidden">
        <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-gray-100 dark:border-gray-700/60">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span>
                <h3 class="text-sm sm:text-base font-semibold text-gray-800 dark:text-gray-100 truncate">
                    Data By Kategori
                </h3>
            </div>
            <div class="inline-flex md:hidden h-7 rounded-md border border-gray-200 dark:border-gray-700 overflow-hidden text-[11px] shrink-0">
                <button type="button" @click="view = 'list'"
                    :class="view === 'list' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium cursor-pointer">List</button>
                <button type="button" @click="view = 'table'"
                    :class="view === 'table' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium border-l border-gray-200 dark:border-gray-700 cursor-pointer">Tabel</button>
            </div>
        </div>

        <!-- Mobile List View (No Horizontal Scroll) -->
        <div class="md:hidden" x-show="view === 'list'">
            <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @forelse ($kategoriList as $kategori)
                    <div wire:key="dash-kat-m-{{ $loop->index }}-{{ $kategori->kategori }}" x-data="{ open: false }">
                        <button type="button" @click="open = !open"
                            class="w-full px-4 py-3 text-left flex items-center justify-between gap-3 cursor-pointer hover:bg-gray-50/70 dark:hover:bg-gray-700/30">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $kategori->kategori }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    {{ number_format($kategori->jml_jukir ?? 0) }} Jukir &middot; {{ number_format($kategori->jml_titik ?? 0) }} Lokasi
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <div class="text-right">
                                    <p class="text-sm font-semibold font-mono-num text-gray-800 dark:text-gray-100">
                                        Rp {{ number_format($kategori->total) }}
                                    </p>
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                        {{ number_format($kategori->persentase, 2) }}%
                                    </span>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''"
                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                        <div x-show="open" x-cloak class="px-4 pb-3 pt-2.5 bg-gray-50/70 dark:bg-gray-900/40 border-t border-gray-100 dark:border-gray-700/50 grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                            <div>
                                <span class="text-gray-400 block">Target</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($kategori->target) }}</span>
                                @if (! empty($kategori->is_perubahan))
                                    <span x-show="showTargetLama" x-cloak class="block text-xs font-mono-num text-gray-500 dark:text-gray-400">
                                        Awal: Rp {{ number_format($kategori->target_awal) }}
                                    </span>
                                @endif
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block">Transaksi</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">{{ number_format($kategori->total_jml_trx) }} trx</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block">Tunai</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($kategori->total_tunai) }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block">Non-Tunai</span>
                                <span class="font-semibold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($kategori->total_non_tunai) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data kategori.</p>
                @endforelse
            </div>
            <div class="flex items-center justify-between px-4 py-2.5 bg-gray-50/80 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700/60 text-xs">
                <span class="font-semibold text-gray-600 dark:text-gray-300">Total</span>
                <div class="flex items-center gap-2">
                    <span class="font-bold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($kategoriTotalSum) }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                        {{ number_format($kategoriAchTotal, 2) }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- Desktop Minimalist Table -->
        <div class="overflow-x-auto" :class="view === 'list' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wider text-gray-500 uppercase bg-gray-50/80 dark:bg-gray-800/90 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700/60">
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Target</th>
                        <th class="px-4 py-3 text-right">Jukir</th>
                        <th class="px-4 py-3 text-right">Lokasi</th>
                        <th class="px-4 py-3 text-right">Tunai</th>
                        <th class="px-4 py-3 text-right">Transaksi</th>
                        <th class="px-4 py-3 text-right">Non Tunai</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Ach (%)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50 text-xs">
                    @forelse ($kategoriList as $kategori)
                        <tr wire:key="dash-kat-d-{{ $loop->index }}-{{ $kategori->kategori }}"
                            class="text-gray-700 dark:text-gray-200 hover:bg-gray-50/70 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-2.5 font-semibold text-gray-800 dark:text-gray-100">
                                {{ $kategori->kategori }}
                            </td>
                            <td class="px-4 py-2.5 text-right font-mono-num">
                                <span>Rp {{ number_format($kategori->target) }}</span>
                                @if (! empty($kategori->is_perubahan))
                                    <div x-show="showTargetLama" x-cloak class="text-xs text-gray-400">
                                        Awal: Rp {{ number_format($kategori->target_awal) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($kategori->jml_jukir ?? 0) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($kategori->jml_titik ?? 0) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($kategori->total_tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($kategori->total_jml_trx) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num font-medium">Rp {{ number_format($kategori->total_non_tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num font-semibold text-gray-900 dark:text-white">Rp {{ number_format($kategori->total) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                    {{ number_format($kategori->persentase, 2) }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="text-xs font-semibold text-gray-700 bg-gray-50/80 dark:text-gray-200 dark:bg-gray-800/90 border-t border-gray-200/80 dark:border-gray-700/70">
                        <td class="px-4 py-3">Total</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($kategoriTargetSum) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($kategoriList->sum('jml_jukir')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($kategoriList->sum('jml_titik')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($kategoriList->sum('total_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($kategoriList->sum('total_jml_trx')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($kategoriList->sum('total_non_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num text-gray-900 dark:text-white">Rp {{ number_format($kategoriTotalSum) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num text-rose-600 dark:text-rose-400">
                            {{ number_format($kategoriAchTotal, 2) }}%
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <!-- 2. Pendapatan TKP -->
    <section x-data="{ view: 'list' }"
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200/80 dark:border-gray-700/70 shadow-xs overflow-hidden">
        <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-gray-100 dark:border-gray-700/60">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                <h3 class="text-sm sm:text-base font-semibold text-gray-800 dark:text-gray-100 truncate">
                    Pendapatan TKP
                </h3>
            </div>
            <div class="inline-flex md:hidden h-7 rounded-md border border-gray-200 dark:border-gray-700 overflow-hidden text-[11px] shrink-0">
                <button type="button" @click="view = 'list'"
                    :class="view === 'list' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium cursor-pointer">List</button>
                <button type="button" @click="view = 'table'"
                    :class="view === 'table' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium border-l border-gray-200 dark:border-gray-700 cursor-pointer">Tabel</button>
            </div>
        </div>

        <!-- Mobile List View -->
        <div class="md:hidden" x-show="view === 'list'">
            <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @forelse ($tkpList as $tkp)
                    <div wire:key="dash-tkp-m-{{ $loop->index }}-{{ $tkp->sub_kategori }}" x-data="{ open: false }">
                        <button type="button" @click="open = !open"
                            class="w-full px-4 py-3 text-left flex items-center justify-between gap-3 cursor-pointer hover:bg-gray-50/70 dark:hover:bg-gray-700/30">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $tkp->sub_kategori }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    {{ number_format($tkp->jml_jukir) }} Jukir &middot; {{ number_format($tkp->jml_titik) }} Titik
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="text-sm font-semibold font-mono-num text-gray-800 dark:text-gray-100">
                                    Rp {{ number_format($tkp->total) }}
                                </span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''"
                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                        <div x-show="open" x-cloak class="px-4 pb-3 pt-2.5 bg-gray-50/70 dark:bg-gray-900/40 border-t border-gray-100 dark:border-gray-700/50 grid grid-cols-3 gap-3 text-xs">
                            <div>
                                <span class="text-gray-400 block">Tunai</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($tkp->total_tunai) }}</span>
                            </div>
                            <div class="text-center">
                                <span class="text-gray-400 block">Transaksi</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">{{ number_format($tkp->total_jml_trx) }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block">Non-Tunai</span>
                                <span class="font-semibold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($tkp->total_non_tunai) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data pendapatan TKP.</p>
                @endforelse
            </div>
            <div class="flex items-center justify-between px-4 py-2.5 bg-gray-50/80 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700/60 text-xs">
                <span class="font-semibold text-gray-600 dark:text-gray-300">Total</span>
                <span class="font-bold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($tkpList->sum('total')) }}</span>
            </div>
        </div>

        <!-- Desktop Minimalist Table -->
        <div class="overflow-x-auto" :class="view === 'list' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wider text-gray-500 uppercase bg-gray-50/80 dark:bg-gray-800/90 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700/60">
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Jml Jukir</th>
                        <th class="px-4 py-3 text-right">Jml Titik</th>
                        <th class="px-4 py-3 text-right">Tunai</th>
                        <th class="px-4 py-3 text-right">Transaksi</th>
                        <th class="px-4 py-3 text-right">Non-Tunai</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50 text-xs">
                    @forelse ($tkpList as $tkp)
                        <tr wire:key="dash-tkp-d-{{ $loop->index }}-{{ $tkp->sub_kategori }}"
                            class="text-gray-700 dark:text-gray-200 hover:bg-gray-50/70 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-2.5 font-semibold text-gray-800 dark:text-gray-100">{{ $tkp->sub_kategori }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($tkp->jml_jukir) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($tkp->jml_titik) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($tkp->total_tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($tkp->total_jml_trx) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($tkp->total_non_tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num font-semibold text-gray-900 dark:text-white">Rp {{ number_format($tkp->total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data pendapatan TKP.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="text-xs font-semibold text-gray-700 bg-gray-50/80 dark:text-gray-200 dark:bg-gray-800/90 border-t border-gray-200/80 dark:border-gray-700/70">
                        <td class="px-4 py-3">Total</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($tkpList->sum('jml_jukir')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($tkpList->sum('jml_titik')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($tkpList->sum('total_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($tkpList->sum('total_jml_trx')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($tkpList->sum('total_non_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num text-gray-900 dark:text-white">Rp {{ number_format($tkpList->sum('total')) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <!-- 3. Top Jukir Penyetor Terbanyak -->
    <section x-data="{ view: 'list' }"
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200/80 dark:border-gray-700/70 shadow-xs overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 border-b border-gray-100 dark:border-gray-700/60">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                <h3 class="text-sm sm:text-base font-semibold text-gray-800 dark:text-gray-100 truncate">
                    Top {{ $limitTopJukir }} Jukir Penyetor Terbanyak
                </h3>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <div class="flex items-center gap-1">
                    @foreach ([5, 10, 20] as $lim)
                        <button type="button" wire:click="setLimitTopJukir({{ $lim }})"
                            class="px-2 py-1 rounded-md text-[11px] font-semibold transition-colors cursor-pointer {{ $limitTopJukir === $lim ? 'bg-amber-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                            {{ $lim }}
                        </button>
                    @endforeach
                </div>
                <div class="inline-flex md:hidden h-7 rounded-md border border-gray-200 dark:border-gray-700 overflow-hidden text-[11px]">
                    <button type="button" @click="view = 'list'"
                        :class="view === 'list' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                        class="px-2 font-medium cursor-pointer">List</button>
                    <button type="button" @click="view = 'table'"
                        :class="view === 'table' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                        class="px-2 font-medium border-l border-gray-200 dark:border-gray-700 cursor-pointer">Tabel</button>
                </div>
            </div>
        </div>

        <!-- Mobile List View -->
        <div class="md:hidden divide-y divide-gray-100 dark:divide-gray-700/50" x-show="view === 'list'">
            @forelse ($topJukirs as $data)
                <div wire:key="dash-top-m-{{ $data->id }}" x-data="{ open: false }">
                    <div role="button" tabindex="0"
                        @click="open = !open"
                        @keydown.enter.self="open = !open"
                        @keydown.space.prevent.self="open = !open"
                        :aria-expanded="open.toString()"
                        class="px-4 py-3 flex items-center justify-between gap-3 cursor-pointer select-none hover:bg-gray-50/70 dark:hover:bg-gray-700/30">
                        <div class="flex items-center gap-2.5 min-w-0 flex-1">
                            <span class="w-5 h-5 rounded-full flex items-center justify-center text-[11px] font-bold font-mono-num shrink-0 {{ $loop->iteration <= 3 ? 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-400' }}">
                                {{ $loop->iteration }}
                            </span>
                            <div class="min-w-0">
                                <a href="/admin/jukir/{{ $data->id }}" target="_blank" @click.stop
                                    class="text-sm font-semibold text-gray-800 dark:text-gray-100 hover:text-purple-600 dark:hover:text-purple-400 block truncate">
                                    {{ $data->nama_jukir }}
                                </a>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $data->titik_parkir }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="text-sm font-semibold font-mono-num text-gray-800 dark:text-gray-100">
                                Rp {{ number_format($data->Total) }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''"
                                viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div x-show="open" x-cloak class="px-4 pb-3 pt-2.5 bg-gray-50/70 dark:bg-gray-900/40 border-t border-gray-100 dark:border-gray-700/50 grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                        <div>
                            <span class="text-gray-400 block">Merchant / Kode</span>
                            <span class="font-medium text-gray-700 dark:text-gray-200">{{ $data->status == 'Non-Tunai' ? $data->merchant_name : $data->kode_jukir }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-gray-400 block">Lokasi</span>
                            <span class="text-gray-700 dark:text-gray-200">{{ $data->lokasi_parkir }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Tunai</span>
                            <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($data->Tunai) }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-gray-400 block">Non-Tunai</span>
                            <span class="font-semibold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($data->Non_Tunai) }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data top jukir.</p>
            @endforelse
        </div>

        <!-- Desktop Minimalist Table -->
        <div class="overflow-x-auto" :class="view === 'list' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wider text-gray-500 uppercase bg-gray-50/80 dark:bg-gray-800/90 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700/60">
                        <th class="px-4 py-3">Jukir</th>
                        <th class="px-4 py-3">Titik Parkir</th>
                        <th class="px-4 py-3 text-right">Jumlah Tunai</th>
                        <th class="px-4 py-3 text-right">Jumlah Non-Tunai</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50 text-xs">
                    @forelse ($topJukirs as $data)
                        <tr wire:key="dash-top-d-{{ $data->id }}"
                            class="text-gray-700 dark:text-gray-200 hover:bg-gray-50/70 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-2.5">
                                <a href="/admin/jukir/{{ $data->id }}" target="_blank"
                                    class="font-semibold text-gray-800 dark:text-gray-100 hover:text-purple-600 dark:hover:text-purple-400">
                                    {{ $data->nama_jukir }}
                                </a>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $data->status == 'Non-Tunai' ? $data->merchant_name : $data->kode_jukir }}
                                </p>
                            </td>
                            <td class="px-4 py-2.5">
                                <p class="font-medium text-gray-800 dark:text-gray-100">{{ $data->titik_parkir }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $data->lokasi_parkir }}</p>
                            </td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($data->Tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($data->Non_Tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num font-semibold text-gray-900 dark:text-white">Rp {{ number_format($data->Total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data top jukir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- 4. Data by Area -->
    <section x-data="{ view: 'list' }"
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200/80 dark:border-gray-700/70 shadow-xs overflow-hidden">
        <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-gray-100 dark:border-gray-700/60">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rounded-full bg-purple-500 shrink-0"></span>
                <h3 class="text-sm sm:text-base font-semibold text-gray-800 dark:text-gray-100 truncate">
                    Data by Area
                </h3>
            </div>
            <div class="inline-flex md:hidden h-7 rounded-md border border-gray-200 dark:border-gray-700 overflow-hidden text-[11px] shrink-0">
                <button type="button" @click="view = 'list'"
                    :class="view === 'list' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium cursor-pointer">List</button>
                <button type="button" @click="view = 'table'"
                    :class="view === 'table' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium border-l border-gray-200 dark:border-gray-700 cursor-pointer">Tabel</button>
            </div>
        </div>

        <!-- Mobile List View -->
        <div class="md:hidden" x-show="view === 'list'">
            <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @forelse ($byArea as $area)
                    <div wire:key="dash-area-m-{{ $loop->index }}-{{ $area->area }}" x-data="{ open: false }">
                        <button type="button" @click="open = !open"
                            class="w-full px-4 py-3 text-left flex items-center justify-between gap-3 cursor-pointer hover:bg-gray-50/70 dark:hover:bg-gray-700/30">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $area->area }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                    {{ number_format($area->jukirs) }} Jukir &middot; {{ number_format($area->titik) }} Titik
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="text-sm font-semibold font-mono-num text-gray-800 dark:text-gray-100">
                                    Rp {{ number_format($area->total) }}
                                </span>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''"
                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                        <div x-show="open" x-cloak class="px-4 pb-3 pt-2.5 bg-gray-50/70 dark:bg-gray-900/40 border-t border-gray-100 dark:border-gray-700/50 grid grid-cols-3 gap-3 text-xs">
                            <div>
                                <span class="text-gray-400 block">Tunai</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($area->tunai) }}</span>
                            </div>
                            <div class="text-center">
                                <span class="text-gray-400 block">Trx Non-Tunai</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">{{ number_format($area->jml_trx) }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block">Non-Tunai</span>
                                <span class="font-semibold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($area->non_tunai) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data area.</p>
                @endforelse
            </div>
            <div class="flex items-center justify-between px-4 py-2.5 bg-gray-50/80 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700/60 text-xs">
                <span class="font-semibold text-gray-600 dark:text-gray-300">Total</span>
                <span class="font-bold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($byArea->sum('total')) }}</span>
            </div>
        </div>

        <!-- Desktop Minimalist Table -->
        <div class="overflow-x-auto" :class="view === 'list' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wider text-gray-500 uppercase bg-gray-50/80 dark:bg-gray-800/90 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700/60">
                        <th class="px-4 py-3">Area</th>
                        <th class="px-4 py-3 text-right">Jumlah Jukir</th>
                        <th class="px-4 py-3 text-right">Jumlah Titik</th>
                        <th class="px-4 py-3 text-right">Tunai</th>
                        <th class="px-4 py-3 text-right">Trx NonTunai</th>
                        <th class="px-4 py-3 text-right">NonTunai</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50 text-xs">
                    @forelse ($byArea as $area)
                        <tr wire:key="dash-area-d-{{ $loop->index }}-{{ $area->area }}"
                            class="text-gray-700 dark:text-gray-200 hover:bg-gray-50/70 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-2.5 font-semibold text-gray-800 dark:text-gray-100">{{ $area->area }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($area->jukirs) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($area->titik) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($area->tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($area->jml_trx) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($area->non_tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num font-semibold text-gray-900 dark:text-white">Rp {{ number_format($area->total) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data area.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="text-xs font-semibold text-gray-700 bg-gray-50/80 dark:text-gray-200 dark:bg-gray-800/90 border-t border-gray-200/80 dark:border-gray-700/70">
                        <td class="px-4 py-3">Total</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($byArea->sum('jukirs')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($byArea->sum('titik')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($byArea->sum('tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($byArea->sum('jml_trx')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($byArea->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num text-gray-900 dark:text-white">Rp {{ number_format($byArea->sum('total')) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <!-- 5. Data by Bulan -->
    <section x-data="{ view: 'list' }"
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200/80 dark:border-gray-700/70 shadow-xs overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 border-b border-gray-100 dark:border-gray-700/60">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                <h3 class="text-sm sm:text-base font-semibold text-gray-800 dark:text-gray-100 truncate">
                    Data by Bulan
                </h3>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <div class="inline-flex md:hidden h-7 rounded-md border border-gray-200 dark:border-gray-700 overflow-hidden text-[11px]">
                    <button type="button" @click="view = 'list'"
                        :class="view === 'list' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                        class="px-2 font-medium cursor-pointer">List</button>
                    <button type="button" @click="view = 'table'"
                        :class="view === 'table' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                        class="px-2 font-medium border-l border-gray-200 dark:border-gray-700 cursor-pointer">Tabel</button>
                </div>
                <button type="button" wire:click="exportBulan" title="Export Excel"
                    class="inline-flex items-center gap-1 h-7 px-2.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 dark:text-emerald-300 dark:bg-emerald-950/60 dark:hover:bg-emerald-900/60 border border-emerald-200/80 dark:border-emerald-800 rounded-md transition-colors cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5">
                        <path fill-rule="evenodd"
                            d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Excel</span>
                </button>
            </div>
        </div>

        <!-- Mobile List View -->
        <div class="md:hidden" x-show="view === 'list'">
            <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @forelse ($byBulan as $data)
                    @php
                        $achBulan = $data->total > 0 && $target > 0 ? ($data->total / $target) * 100 : 0;
                        $growth = $bulanGrowth[(int) $data->bulan] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                        $growthPct = $growth['pct'];
                        $growthBadgeClass = $growthPct === null
                            ? ''
                            : ($growthPct > 0
                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                : ($growthPct < 0
                                    ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                    : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'));
                    @endphp
                    <div wire:key="dash-bln-m-{{ $data->tahun }}-{{ $data->bulan }}" x-data="{ open: false }">
                        <button type="button" @click="open = !open"
                            class="w-full px-4 py-3 text-left flex items-center justify-between gap-3 cursor-pointer hover:bg-gray-50/70 dark:hover:bg-gray-700/30">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ date('M', mktime(0, 0, 0, $data->bulan, 1)) }} {{ $data->tahun }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 font-mono-num">
                                    {{ number_format($data->jml_trx) }} trx
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <div class="text-right">
                                    <p class="text-sm font-semibold font-mono-num text-gray-800 dark:text-gray-100">
                                        Rp {{ number_format($data->total) }}
                                    </p>
                                    <div class="flex items-center justify-end gap-1 mt-0.5">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            {{ number_format($achBulan, 2) }}%
                                        </span>
                                        @if ($growthPct !== null)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num {{ $growthBadgeClass }}">
                                                {{ $growthPct > 0 ? '↑ +' : ($growthPct < 0 ? '↓ ' : '') }}{{ number_format($growthPct, 2) }}%
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''"
                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                        <div x-show="open" x-cloak class="px-4 pb-3 pt-2.5 bg-gray-50/70 dark:bg-gray-900/40 border-t border-gray-100 dark:border-gray-700/50 grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                            <div>
                                <span class="text-gray-400 block">Berlangganan</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($data->berlangganan) }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block">Tunai</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($data->tunai) }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block">Trx Non-Tunai</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">{{ number_format($data->jml_trx) }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block">Non-Tunai</span>
                                <span class="font-semibold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($data->non_tunai) }}</span>
                            </div>
                            <div class="col-span-2 pt-2 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                                <span class="text-gray-400">Pertumbuhan vs {{ $growth['prev_label'] }}</span>
                                @if ($growthPct !== null)
                                    <span class="font-semibold font-mono-num {{ $growthPct > 0 ? 'text-emerald-600 dark:text-emerald-400' : ($growthPct < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-600 dark:text-gray-300') }}">
                                        {{ $growthPct > 0 ? '↑ +' : ($growthPct < 0 ? '↓ ' : '') }}{{ number_format($growthPct, 2) }}%
                                        <span class="font-normal text-gray-400">(Rp {{ number_format($growth['prev_total']) }})</span>
                                    </span>
                                @else
                                    <span class="text-gray-400">&mdash;</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data bulanan.</p>
                @endforelse
            </div>
            <div class="flex items-center justify-between px-4 py-2.5 bg-gray-50/80 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700/60 text-xs">
                <span class="font-semibold text-gray-600 dark:text-gray-300">Total</span>
                <div class="flex items-center gap-2">
                    <span class="font-bold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($bulanTotalSum) }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                        {{ number_format($bulanAchTotal, 2) }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- Desktop Minimalist Table -->
        <div class="overflow-x-auto" :class="view === 'list' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wider text-gray-500 uppercase bg-gray-50/80 dark:bg-gray-800/90 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700/60">
                        <th class="px-4 py-3">Bulan</th>
                        <th class="px-4 py-3 text-right">Berlangganan</th>
                        <th class="px-4 py-3 text-right">Tunai</th>
                        <th class="px-4 py-3 text-right">Trx NonTunai</th>
                        <th class="px-4 py-3 text-right">NonTunai</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Ach %</th>
                        <th class="px-4 py-3 text-right">MoM %</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50 text-xs">
                    @forelse ($byBulan as $data)
                        @php
                            $growth = $bulanGrowth[(int) $data->bulan] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                            $growthPct = $growth['pct'];
                            $growthBadgeClass = $growthPct === null
                                ? ''
                                : ($growthPct > 0
                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                    : ($growthPct < 0
                                        ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                        : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'));
                        @endphp
                        <tr wire:key="dash-bln-d-{{ $data->tahun }}-{{ $data->bulan }}"
                            class="text-gray-700 dark:text-gray-200 hover:bg-gray-50/70 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-2.5 font-semibold text-gray-800 dark:text-gray-100">
                                {{ date('M', mktime(0, 0, 0, $data->bulan, 1)) }} {{ $data->tahun }}
                            </td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($data->berlangganan) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($data->tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($data->jml_trx) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($data->non_tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num font-semibold text-gray-900 dark:text-white">Rp {{ number_format($data->total) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    {{ number_format($data->total > 0 && $target > 0 ? ($data->total / $target) * 100 : 0, 2) }}%
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-right font-mono-num">
                                @if ($growthPct !== null)
                                    <span title="Dibanding {{ $growth['prev_label'] }}: Rp {{ number_format($growth['prev_total']) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $growthBadgeClass }}">
                                        {{ $growthPct > 0 ? '↑ +' : ($growthPct < 0 ? '↓ ' : '') }}{{ number_format($growthPct, 2) }}%
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data bulanan.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="text-xs font-semibold text-gray-700 bg-gray-50/80 dark:text-gray-200 dark:bg-gray-800/90 border-t border-gray-200/80 dark:border-gray-700/70">
                        <td class="px-4 py-3">Total</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($byBulan->sum('berlangganan')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($byBulan->sum('tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($byBulan->sum('jml_trx')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($byBulan->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num text-gray-900 dark:text-white">Rp {{ number_format($bulanTotalSum) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num text-emerald-600 dark:text-emerald-400">
                            {{ number_format($bulanAchTotal, 2) }}%
                        </td>
                        <td class="px-4 py-3 text-right text-gray-400">&mdash;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <!-- 6. Data Kategori Per Bulan -->
    <section x-data="{ view: 'list', openTkp: {} }"
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200/80 dark:border-gray-700/70 shadow-xs overflow-hidden">
        <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-gray-100 dark:border-gray-700/60">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rounded-full bg-indigo-500 shrink-0"></span>
                <h3 class="text-sm sm:text-base font-semibold text-gray-800 dark:text-gray-100 truncate">
                    Data Kategori Per Bulan
                </h3>
            </div>
            <div class="inline-flex md:hidden h-7 rounded-md border border-gray-200 dark:border-gray-700 overflow-hidden text-[11px] shrink-0">
                <button type="button" @click="view = 'list'"
                    :class="view === 'list' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium cursor-pointer">List</button>
                <button type="button" @click="view = 'table'"
                    :class="view === 'table' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium border-l border-gray-200 dark:border-gray-700 cursor-pointer">Tabel</button>
            </div>
        </div>

        <!-- Mobile List View (Grouped by Month) -->
        <div class="md:hidden" x-show="view === 'list'">
            @forelse ($byMonthGrouped as $bln => $rows)
                @php
                    $subtotalGrowth = $kategoriMonthSubtotalGrowth[(int) $bln] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                    $subtotalPct = $subtotalGrowth['pct'];
                    $subtotalBadgeClass = $subtotalPct === null
                        ? ''
                        : ($subtotalPct > 0
                            ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                            : ($subtotalPct < 0
                                ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'));
                @endphp
                <div wire:key="dash-kbm-group-m-{{ $bln }}" class="border-b border-gray-100 dark:border-gray-700/50 last:border-b-0">
                    <div class="px-4 py-2 bg-gray-50/80 dark:bg-gray-900/40 flex items-center justify-between gap-2 text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">
                        <span>{{ date('F', mktime(0, 0, 0, $bln, 1)) }} {{ $rows->first()->tahun }}</span>
                        <div class="flex items-center gap-1.5 normal-case">
                            <span class="text-xs font-mono-num text-gray-600 dark:text-gray-300">Rp {{ number_format($rows->sum('total')) }}</span>
                            @if ($subtotalPct !== null)
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num {{ $subtotalBadgeClass }}">
                                    {{ $subtotalPct > 0 ? '↑ +' : ($subtotalPct < 0 ? '↓ ' : '') }}{{ number_format($subtotalPct, 2) }}%
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                        @foreach ($rows as $row)
                            @php
                                $tkpSubRows = $row->kategori === 'TKP' ? ($tkpByMonthGrouped[$bln] ?? collect()) : collect();
                                $katGrowth = $kategoriMonthGrowth[(int) $bln][$row->kategori] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                                $katPct = $katGrowth['pct'];
                                $katBadgeClass = $katPct === null
                                    ? ''
                                    : ($katPct > 0
                                        ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                        : ($katPct < 0
                                            ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                            : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'));
                            @endphp
                            <div wire:key="dash-kbm-m-{{ $bln }}-{{ $row->kategori }}" x-data="{ open: false }">
                                <button type="button" @click="open = !open"
                                    class="w-full px-4 py-2.5 text-left flex items-center justify-between gap-3 cursor-pointer hover:bg-gray-50/70 dark:hover:bg-gray-700/30">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ $row->kategori }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                            {{ number_format($row->jml_jukir) }} Jukir &middot; {{ number_format($row->jml_titik) }} Titik
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <div class="text-right">
                                            <p class="text-sm font-semibold font-mono-num text-gray-800 dark:text-gray-100">
                                                Rp {{ number_format($row->total) }}
                                            </p>
                                            @if ($katPct !== null)
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num mt-0.5 {{ $katBadgeClass }}">
                                                    {{ $katPct > 0 ? '↑ +' : ($katPct < 0 ? '↓ ' : '') }}{{ number_format($katPct, 2) }}%
                                                </span>
                                            @endif
                                        </div>
                                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''"
                                            viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                                <div x-show="open" x-cloak class="px-4 pb-3 pt-2 bg-gray-50/70 dark:bg-gray-900/40 border-t border-gray-100 dark:border-gray-700/50 space-y-2 text-xs">
                                    <div class="grid grid-cols-3 gap-3">
                                        <div>
                                            <span class="text-gray-400 block">Tunai</span>
                                            <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($row->tunai) }}</span>
                                        </div>
                                        <div class="text-center">
                                            <span class="text-gray-400 block">Trx</span>
                                            <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">{{ number_format($row->jml_trx) }}</span>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-gray-400 block">Non-Tunai</span>
                                            <span class="font-semibold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($row->non_tunai) }}</span>
                                        </div>
                                    </div>
                                    <div class="pt-2 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                                        <span class="text-gray-400">Pertumbuhan vs {{ $katGrowth['prev_label'] }}</span>
                                        @if ($katPct !== null)
                                            <span class="font-semibold font-mono-num {{ $katPct > 0 ? 'text-emerald-600 dark:text-emerald-400' : ($katPct < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-600 dark:text-gray-300') }}">
                                                {{ $katPct > 0 ? '↑ +' : ($katPct < 0 ? '↓ ' : '') }}{{ number_format($katPct, 2) }}%
                                                <span class="font-normal text-gray-400">(Rp {{ number_format($katGrowth['prev_total']) }})</span>
                                            </span>
                                        @else
                                            <span class="text-gray-400">&mdash;</span>
                                        @endif
                                    </div>
                                    @if ($tkpSubRows->isNotEmpty())
                                        <div class="pt-2 border-t border-gray-100 dark:border-gray-700/60 space-y-1">
                                            @foreach ($tkpSubRows as $sub)
                                                @php
                                                    $subGrowth = $kategoriTkpSubGrowth[(int) $bln][$sub->sub_kategori] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                                                    $subPct = $subGrowth['pct'];
                                                @endphp
                                                <div class="flex items-center justify-between gap-2 text-xs text-gray-500 dark:text-gray-400">
                                                    <span class="truncate">&#8627; {{ $sub->sub_kategori }} ({{ number_format($sub->jml_jukir) }} Jukir)</span>
                                                    <div class="flex items-center gap-1.5 shrink-0">
                                                        <span class="font-mono-num font-medium text-gray-700 dark:text-gray-200">Rp {{ number_format($sub->total) }}</span>
                                                        @if ($subPct !== null)
                                                            <span class="font-mono-num font-semibold {{ $subPct > 0 ? 'text-emerald-600 dark:text-emerald-400' : ($subPct < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-500 dark:text-gray-400') }}">
                                                                {{ $subPct > 0 ? '↑ +' : ($subPct < 0 ? '↓ ' : '') }}{{ number_format($subPct, 2) }}%
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data kategori per bulan.</p>
            @endforelse
            <div class="flex items-center justify-between px-4 py-2.5 bg-gray-50/80 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700/60 text-xs">
                <span class="font-semibold text-gray-600 dark:text-gray-300">Total</span>
                <span class="font-bold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($kategoriByMonth->sum('total')) }}</span>
            </div>
        </div>

        <!-- Desktop Minimalist Table (Valid Single tbody) -->
        <div class="overflow-x-auto" :class="view === 'list' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wider text-gray-500 uppercase bg-gray-50/80 dark:bg-gray-800/90 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700/60">
                        <th class="px-4 py-3">Bulan</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3 text-right">Jml Titik</th>
                        <th class="px-4 py-3 text-right">Jml Jukir</th>
                        <th class="px-4 py-3 text-right">Tunai</th>
                        <th class="px-4 py-3 text-right">Trx</th>
                        <th class="px-4 py-3 text-right">Non Tunai</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">MoM %</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50 text-xs">
                    @forelse ($byMonthGrouped as $bln => $rows)
                        @php
                            $subtotalGrowth = $kategoriMonthSubtotalGrowth[(int) $bln] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                            $subtotalPct = $subtotalGrowth['pct'];
                            $subtotalBadgeClass = $subtotalPct === null
                                ? ''
                                : ($subtotalPct > 0
                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                    : ($subtotalPct < 0
                                        ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                        : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'));
                        @endphp
                        <tr wire:key="dash-kbm-hdr-{{ $bln }}" class="bg-gray-50/70 dark:bg-gray-900/40">
                            <td colspan="9" class="px-4 py-1.5 text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">
                                {{ date('F', mktime(0, 0, 0, $bln, 1)) }} {{ $rows->first()->tahun }}
                            </td>
                        </tr>
                        @foreach ($rows as $row)
                            @php
                                $tkpSubRows = $row->kategori === 'TKP' ? ($tkpByMonthGrouped[$bln] ?? collect()) : collect();
                                $katGrowth = $kategoriMonthGrowth[(int) $bln][$row->kategori] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                                $katPct = $katGrowth['pct'];
                                $katBadgeClass = $katPct === null
                                    ? ''
                                    : ($katPct > 0
                                        ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                        : ($katPct < 0
                                            ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                            : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'));
                            @endphp
                            <tr wire:key="dash-kbm-d-{{ $bln }}-{{ $row->kategori }}"
                                class="text-gray-700 dark:text-gray-200 hover:bg-gray-50/70 dark:hover:bg-gray-700/30 transition-colors">
                                <td class="px-4 py-2 text-gray-500 dark:text-gray-400">{{ date('M', mktime(0, 0, 0, $row->bulan, 1)) }} {{ $row->tahun }}</td>
                                <td class="px-4 py-2 font-semibold text-gray-800 dark:text-gray-100">
                                    <div class="flex items-center gap-1">
                                        <span>{{ $row->kategori }}</span>
                                        @if ($tkpSubRows->isNotEmpty())
                                            <button type="button" @click="openTkp[{{ $bln }}] = !openTkp[{{ $bln }}]"
                                                class="ml-1 inline-flex items-center justify-center w-5 h-5 rounded text-indigo-500 hover:text-indigo-700 hover:bg-indigo-50 dark:text-indigo-300 dark:hover:bg-indigo-900/50 transition-colors cursor-pointer"
                                                :title="openTkp[{{ $bln }}] ? 'Sembunyikan sub-kategori' : 'Tampilkan sub-kategori'">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                                    class="w-3.5 h-3.5 transition-transform duration-200"
                                                    :class="openTkp[{{ $bln }}] ? 'rotate-180' : 'rotate-0'">
                                                    <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-2 text-right font-mono-num">{{ number_format($row->jml_titik) }}</td>
                                <td class="px-4 py-2 text-right font-mono-num">{{ number_format($row->jml_jukir) }}</td>
                                <td class="px-4 py-2 text-right font-mono-num">Rp {{ number_format($row->tunai) }}</td>
                                <td class="px-4 py-2 text-right font-mono-num">{{ number_format($row->jml_trx) }}</td>
                                <td class="px-4 py-2 text-right font-mono-num">Rp {{ number_format($row->non_tunai) }}</td>
                                <td class="px-4 py-2 text-right font-mono-num font-semibold text-gray-900 dark:text-white">Rp {{ number_format($row->total) }}</td>
                                <td class="px-4 py-2 text-right font-mono-num">
                                    @if ($katPct !== null)
                                        <span title="Dibanding {{ $katGrowth['prev_label'] }}: Rp {{ number_format($katGrowth['prev_total']) }}"
                                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $katBadgeClass }}">
                                            {{ $katPct > 0 ? '↑ +' : ($katPct < 0 ? '↓ ' : '') }}{{ number_format($katPct, 2) }}%
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-400">&mdash;</span>
                                    @endif
                                </td>
                            </tr>
                            @foreach ($tkpSubRows as $sub)
                                @php
                                    $subGrowth = $kategoriTkpSubGrowth[(int) $bln][$sub->sub_kategori] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                                    $subPct = $subGrowth['pct'];
                                @endphp
                                <tr wire:key="dash-kbm-sub-{{ $bln }}-{{ $loop->index }}-{{ $sub->sub_kategori }}"
                                    x-show="openTkp[{{ $bln }}]" x-cloak
                                    class="text-xs text-gray-500 dark:text-gray-400 bg-indigo-50/40 dark:bg-indigo-950/30">
                                    <td class="px-4 py-1.5"></td>
                                    <td class="pl-7 pr-4 py-1.5 italic text-indigo-600 dark:text-indigo-400">
                                        <span class="mr-1 opacity-60">&#8627;</span>{{ $sub->sub_kategori }}
                                    </td>
                                    <td class="px-4 py-1.5 text-right font-mono-num">{{ number_format($sub->jml_titik) }}</td>
                                    <td class="px-4 py-1.5 text-right font-mono-num">{{ number_format($sub->jml_jukir) }}</td>
                                    <td class="px-4 py-1.5 text-right font-mono-num">Rp {{ number_format($sub->tunai) }}</td>
                                    <td class="px-4 py-1.5 text-right font-mono-num">{{ number_format($sub->jml_trx) }}</td>
                                    <td class="px-4 py-1.5 text-right font-mono-num">Rp {{ number_format($sub->non_tunai) }}</td>
                                    <td class="px-4 py-1.5 text-right font-mono-num">Rp {{ number_format($sub->total) }}</td>
                                    <td class="px-4 py-1.5 text-right font-mono-num">
                                        @if ($subPct !== null)
                                            <span title="Dibanding {{ $subGrowth['prev_label'] }}: Rp {{ number_format($subGrowth['prev_total']) }}"
                                                class="font-semibold {{ $subPct > 0 ? 'text-emerald-600 dark:text-emerald-400' : ($subPct < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-500 dark:text-gray-400') }}">
                                                {{ $subPct > 0 ? '↑ +' : ($subPct < 0 ? '↓ ' : '') }}{{ number_format($subPct, 2) }}%
                                            </span>
                                        @else
                                            <span class="text-gray-400">&mdash;</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                        <tr wire:key="dash-kbm-subtot-{{ $bln }}" class="text-xs font-semibold text-gray-600 dark:text-gray-300 bg-gray-50/40 dark:bg-gray-800/50">
                            <td class="px-4 py-2" colspan="2">
                                Subtotal {{ date('F', mktime(0, 0, 0, $bln, 1)) }} {{ $rows->first()->tahun }}
                            </td>
                            <td class="px-4 py-2 text-right font-mono-num">{{ number_format($rows->sum('jml_titik')) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num">{{ number_format($rows->sum('jml_jukir')) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num">Rp {{ number_format($rows->sum('tunai')) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num">{{ number_format($rows->sum('jml_trx')) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num">Rp {{ number_format($rows->sum('non_tunai')) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($rows->sum('total')) }}</td>
                            <td class="px-4 py-2 text-right font-mono-num">
                                @if ($subtotalPct !== null)
                                    <span title="Dibanding {{ $subtotalGrowth['prev_label'] }}: Rp {{ number_format($subtotalGrowth['prev_total']) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $subtotalBadgeClass }}">
                                        {{ $subtotalPct > 0 ? '↑ +' : ($subtotalPct < 0 ? '↓ ' : '') }}{{ number_format($subtotalPct, 2) }}%
                                    </span>
                                @else
                                    <span class="text-gray-400">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data kategori per bulan.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="text-xs font-semibold text-gray-700 bg-gray-50/80 dark:text-gray-200 dark:bg-gray-800/90 border-t border-gray-200/80 dark:border-gray-700/70">
                        <td class="px-4 py-3" colspan="4">Total</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($kategoriByMonth->sum('tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($kategoriByMonth->sum('jml_trx')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($kategoriByMonth->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num text-gray-900 dark:text-white">Rp {{ number_format($kategoriByMonth->sum('total')) }}</td>
                        <td class="px-4 py-3 text-right text-gray-400">&mdash;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <!-- 7. Data by Triwulan -->
    <section x-data="{ view: 'list' }"
        class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200/80 dark:border-gray-700/70 shadow-xs overflow-hidden">
        <div class="flex items-center justify-between gap-2 px-4 py-3 border-b border-gray-100 dark:border-gray-700/60">
            <div class="flex items-center gap-2 min-w-0">
                <span class="w-2 h-2 rounded-full bg-teal-500 shrink-0"></span>
                <h3 class="text-sm sm:text-base font-semibold text-gray-800 dark:text-gray-100 truncate">
                    Data by Triwulan
                </h3>
            </div>
            <div class="inline-flex md:hidden h-7 rounded-md border border-gray-200 dark:border-gray-700 overflow-hidden text-[11px] shrink-0">
                <button type="button" @click="view = 'list'"
                    :class="view === 'list' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium cursor-pointer">List</button>
                <button type="button" @click="view = 'table'"
                    :class="view === 'table' ? 'bg-gray-800 text-white dark:bg-gray-100 dark:text-gray-900' : 'bg-white dark:bg-gray-800 text-gray-500 dark:text-gray-400'"
                    class="px-2.5 font-medium border-l border-gray-200 dark:border-gray-700 cursor-pointer">Tabel</button>
            </div>
        </div>

        <!-- Mobile List View -->
        <div class="md:hidden" x-show="view === 'list'">
            <div class="divide-y divide-gray-100 dark:divide-gray-700/50">
                @forelse ($byTriwulan as $data)
                    @php
                        $achTw = $data->total > 0 && $target > 0 ? ($data->total / $target) * 100 : 0;
                        $twGrowth = $triwulanGrowth[$loop->index] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                        $twPct = $twGrowth['pct'];
                        $twBadgeClass = $twPct === null
                            ? ''
                            : ($twPct > 0
                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                : ($twPct < 0
                                    ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                    : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'));
                    @endphp
                    <div wire:key="dash-tw-m-{{ $loop->index }}-{{ $data->label }}" x-data="{ open: false }">
                        <button type="button" @click="open = !open"
                            class="w-full px-4 py-3 text-left flex items-center justify-between gap-3 cursor-pointer hover:bg-gray-50/70 dark:hover:bg-gray-700/30">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $data->label }} {{ $tahun }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 font-mono-num">{{ number_format($data->jml_trx) }} trx</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <div class="text-right">
                                    <p class="text-sm font-semibold font-mono-num text-gray-800 dark:text-gray-100">
                                        Rp {{ number_format($data->total) }}
                                    </p>
                                    <div class="flex items-center justify-end gap-1 mt-0.5">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
                                            {{ number_format($achTw, 2) }}%
                                        </span>
                                        @if ($twPct !== null)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num {{ $twBadgeClass }}">
                                                {{ $twPct > 0 ? '↑ +' : ($twPct < 0 ? '↓ ' : '') }}{{ number_format($twPct, 2) }}%
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-gray-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''"
                                    viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                        <div x-show="open" x-cloak class="px-4 pb-3 pt-2.5 bg-gray-50/70 dark:bg-gray-900/40 border-t border-gray-100 dark:border-gray-700/50 grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                            <div>
                                <span class="text-gray-400 block">Berlangganan</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($data->berlangganan) }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block">Tunai</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">Rp {{ number_format($data->tunai) }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block">Trx Non-Tunai</span>
                                <span class="font-medium font-mono-num text-gray-700 dark:text-gray-200">{{ number_format($data->jml_trx) }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block">Non-Tunai</span>
                                <span class="font-semibold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($data->non_tunai) }}</span>
                            </div>
                            <div class="col-span-2 pt-2 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                                <span class="text-gray-400">Pertumbuhan vs {{ $twGrowth['prev_label'] }}</span>
                                @if ($twPct !== null)
                                    <span class="font-semibold font-mono-num {{ $twPct > 0 ? 'text-emerald-600 dark:text-emerald-400' : ($twPct < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-gray-600 dark:text-gray-300') }}">
                                        {{ $twPct > 0 ? '↑ +' : ($twPct < 0 ? '↓ ' : '') }}{{ number_format($twPct, 2) }}%
                                        <span class="font-normal text-gray-400">(Rp {{ number_format($twGrowth['prev_total']) }})</span>
                                    </span>
                                @else
                                    <span class="text-gray-400">&mdash;</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data triwulan.</p>
                @endforelse
            </div>
            <div class="flex items-center justify-between px-4 py-2.5 bg-gray-50/80 dark:bg-gray-800/90 border-t border-gray-100 dark:border-gray-700/60 text-xs">
                <span class="font-semibold text-gray-600 dark:text-gray-300">Total</span>
                <div class="flex items-center gap-2">
                    <span class="font-bold font-mono-num text-gray-800 dark:text-gray-100">Rp {{ number_format($triwulanTotalSum) }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-xs font-semibold font-mono-num bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
                        {{ number_format($triwulanAchTotal, 2) }}%
                    </span>
                </div>
            </div>
        </div>

        <!-- Desktop Minimalist Table -->
        <div class="overflow-x-auto" :class="view === 'list' ? 'hidden md:block' : 'block'">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wider text-gray-500 uppercase bg-gray-50/80 dark:bg-gray-800/90 dark:text-gray-400 border-b border-gray-100 dark:border-gray-700/60">
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3 text-right">Berlangganan</th>
                        <th class="px-4 py-3 text-right">Tunai</th>
                        <th class="px-4 py-3 text-right">Trx NonTunai</th>
                        <th class="px-4 py-3 text-right">NonTunai</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-right">Ach %</th>
                        <th class="px-4 py-3 text-right">QoQ %</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50 text-xs">
                    @forelse ($byTriwulan as $data)
                        @php
                            $twGrowth = $triwulanGrowth[$loop->index] ?? ['pct' => null, 'prev_total' => null, 'prev_label' => '-'];
                            $twPct = $twGrowth['pct'];
                            $twBadgeClass = $twPct === null
                                ? ''
                                : ($twPct > 0
                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300'
                                    : ($twPct < 0
                                        ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300'
                                        : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300'));
                        @endphp
                        <tr wire:key="dash-tw-d-{{ $loop->index }}-{{ $data->label }}"
                            class="text-gray-700 dark:text-gray-200 hover:bg-gray-50/70 dark:hover:bg-gray-700/30 transition-colors">
                            <td class="px-4 py-2.5 font-semibold text-gray-800 dark:text-gray-100">{{ $data->label }} {{ $tahun }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($data->berlangganan) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($data->tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">{{ number_format($data->jml_trx) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">Rp {{ number_format($data->non_tunai) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num font-semibold text-gray-900 dark:text-white">Rp {{ number_format($data->total) }}</td>
                            <td class="px-4 py-2.5 text-right font-mono-num">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-teal-50 text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">
                                    {{ number_format($data->total > 0 && $target > 0 ? ($data->total / $target) * 100 : 0, 2) }}%
                                </span>
                            </td>
                            <td class="px-4 py-2.5 text-right font-mono-num">
                                @if ($twPct !== null)
                                    <span title="Dibanding {{ $twGrowth['prev_label'] }}: Rp {{ number_format($twGrowth['prev_total']) }}"
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold {{ $twBadgeClass }}">
                                        {{ $twPct > 0 ? '↑ +' : ($twPct < 0 ? '↓ ' : '') }}{{ number_format($twPct, 2) }}%
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-xs text-gray-400">Belum ada data triwulan.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="text-xs font-semibold text-gray-700 bg-gray-50/80 dark:text-gray-200 dark:bg-gray-800/90 border-t border-gray-200/80 dark:border-gray-700/70">
                        <td class="px-4 py-3">Total</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($byTriwulan->sum('berlangganan')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($byTriwulan->sum('tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">{{ number_format($byTriwulan->sum('jml_trx')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num">Rp {{ number_format($byTriwulan->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num text-gray-900 dark:text-white">Rp {{ number_format($triwulanTotalSum) }}</td>
                        <td class="px-4 py-3 text-right font-mono-num text-teal-600 dark:text-teal-400">
                            {{ number_format($triwulanAchTotal, 2) }}%
                        </td>
                        <td class="px-4 py-3 text-right text-gray-400">&mdash;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>
</div>
