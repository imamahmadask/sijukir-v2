<div class="space-y-6">
    <!-- Header Page -->
    <x-page-header eyebrow="Analisa Data Retribusi" title="Rekap Korlap Bulanan & Ranking Kinerja"
        description="Evaluasi dan pemeringkatan kinerja koordinator lapangan berdasarkan Skor Mutu (90%) dan Skor Beban Kerja (10%).">
            @if ($is_locked)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border border-rose-200/80 dark:border-rose-900/50">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>
                    <span>TERKUNCI (V{{ $version }})</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-900/50">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>OPEN DRAFT (V{{ $version }})</span>
                </span>
            @endif
    </x-page-header>

    <!-- Alert Notifikasi -->
    @if (session()->has('success'))
        <div class="flex items-center gap-3 p-3.5 rounded-lg text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-950/60 dark:border-emerald-800 dark:text-emerald-300">
            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="flex items-center gap-3 p-3.5 rounded-lg text-xs font-medium bg-rose-50 border border-rose-200 text-rose-800 dark:bg-rose-950/60 dark:border-rose-800 dark:text-rose-300">
            <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Lock / Revision Management Bar (Khusus Admin) -->
    @if(Auth::check() && Auth::user()->role == 'admin')
        <x-card class="p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div>
                <h4 class="text-xs font-bold text-gray-800 dark:text-white flex items-center gap-1.5">
                    <span>Manajemen Kunci Laporan Bulanan</span>
                </h4>
                <p class="text-[11px] text-gray-400">
                    Mengunci laporan akan membekukan perhitungan rekapitulasi agar tidak berubah ketika ada transaksi susulan.
                </p>
                @if($revision_reason)
                    <div class="text-[11px] text-amber-600 dark:text-amber-400 mt-1 font-medium">
                        Catatan Versi Ini: "{{ $revision_reason }}"
                    </div>
                @endif
            </div>

            <div>
                @if(!$is_locked && count($data) > 0)
                    <button wire:click="lockBulan" onclick="confirm('Yakin ingin mengunci laporan bulan ini? Data tidak akan terupdate otomatis lagi.') || event.stopImmediatePropagation()"
                        class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-lg shadow-xs shadow-rose-500/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        <span>Kunci Laporan Bulan Ini</span>
                    </button>
                @elseif($is_locked)
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <input type="text" wire:model="input_revision_reason" placeholder="Alasan revisi..."
                            class="form-input text-xs w-full sm:w-64" />
                        <button wire:click="buatRevisi"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 active:bg-amber-800 rounded-lg shadow-xs shadow-amber-500/20 transition-all cursor-pointer whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                            </svg>
                            <span>Buat Revisi (V{{ $version + 1 }})</span>
                        </button>
                    </div>
                    @error('input_revision_reason')
                        <span class="text-[10px] text-rose-500 block mt-1">{{ $message }}</span>
                    @enderror
                @endif
            </div>
        </x-card>
    @endif

    <!-- Filter Bar Modern -->
    <x-card class="p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Bulan -->
            <div>
                <input wire:model.live="bulan" type="month" class="form-input text-xs" title="Bulan Rekap" />
                @error('bulan')
                    <span class="text-[10px] text-rose-500 block mt-0.5">{{ $message }}</span>
                @enderror
            </div>

            <!-- Filter Kecamatan -->
            <div>
                <select wire:model.live="filterKecamatan" class="form-select text-xs">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($kecamatans as $kecamatan)
                        <option value="{{ $kecamatan->kode }}">{{ $kecamatan->Kecamatan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Status Kepegawaian -->
            <div>
                <select wire:model.live="filterStatus" class="form-select text-xs">
                    <option value="">Semua Status (ASN / Non-ASN)</option>
                    <option value="ASN">ASN</option>
                    <option value="Non-ASN">Non-ASN</option>
                </select>
            </div>

            <!-- Search -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama korlap / wilayah..."
                    class="form-input pl-9 text-xs" />
            </div>
        </div>

        <div class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-gray-500 dark:text-gray-400">
            <div>
                <span class="italic">
                    NOTE : Ranking berdasarkan Skor Akhir (Maksimal 9) = 90% Skor Mutu (Hijau = 9, Kuning = 3, Merah = 0) + 10% Skor Beban Kerja (acuan jukir terbanyak bulan ini: {{ $maxJukir }} Jukir).
                </span>
            </div>
            <div class="font-medium text-blue-600 dark:text-blue-400 shrink-0">
                Total Korlap: {{ count($data) }}
            </div>
        </div>
    </x-card>

    <!-- Data Table Card -->
    <x-card class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th class="py-3 px-4 w-12 text-center">Rank</th>
                        <th class="py-3 px-4">Nama Korlap & Status</th>
                        <th class="py-3 px-4">Wilayah Tugas</th>
                        <th class="py-3 px-4 text-center">Total Jukir</th>
                        <th class="py-3 px-4 text-center">Jukir Hijau</th>
                        <th class="py-3 px-4 text-center">Jukir Kuning</th>
                        <th class="py-3 px-4 text-center">Jukir Merah</th>
                        <th class="py-3 px-4 text-center">Skor Mutu</th>
                        <th class="py-3 px-4 text-center">Skor Beban</th>
                        <th class="py-3 px-4 text-center">Skor Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                    @forelse ($data as $index => $row)
                        <tr wire:key="korlap-bulan-{{ $row->korlap_id ?? $row->id ?? $index }}" class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="py-3.5 px-4 text-center font-mono-num font-bold {{ $index < 3 ? 'text-blue-600 dark:text-blue-400' : 'text-gray-400' }}">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-gray-800 dark:text-white">{{ $row->korlap }}</div>
                                <span class="text-[10px] px-1.5 py-0.5 mt-1 rounded bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 font-medium">
                                    {{ $row->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-gray-600 dark:text-gray-300">
                                {{ $row->wilayah }}
                            </td>
                            <td class="py-3.5 px-4 text-center font-mono-num font-semibold text-gray-800 dark:text-white">
                                {{ $row->jml_jukir }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold font-mono-num bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                    {{ $row->hijau }}
                                    <span class="font-normal opacity-80">({{ $row->jml_jukir > 0 ? number_format($row->ach_hijau, 2) : '0' }}%)</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold font-mono-num bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">
                                    {{ $row->kuning }}
                                    <span class="font-normal opacity-80">({{ $row->jml_jukir > 0 ? number_format($row->ach_kuning, 2) : '0' }}%)</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-bold font-mono-num bg-rose-100 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300">
                                    {{ $row->merah }}
                                    <span class="font-normal opacity-80">({{ $row->jml_jukir > 0 ? number_format($row->ach_merah, 2) : '0' }}%)</span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold font-mono-num bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200/60 dark:border-blue-900/40">
                                    {{ number_format($row->skor_mutu, 2) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold font-mono-num bg-indigo-100 text-indigo-700 dark:bg-indigo-950/60 dark:text-indigo-300 border border-indigo-200/60 dark:border-indigo-900/40">
                                    {{ number_format($row->skor_beban, 2) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-bold font-mono-num bg-purple-100 text-purple-800 dark:bg-purple-950/60 dark:text-purple-300 border border-purple-200/60 dark:border-purple-900/40">
                                    {{ number_format($row->skor_akhir, 2) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-10 text-center text-gray-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5" />
                                </svg>
                                Tidak ada data analisa rekap korlap untuk periode ini
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</div>
