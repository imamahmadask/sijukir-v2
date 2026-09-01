<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Rekapitulasi Data Titik Parkir</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Statistik & Dinamika Titik Parkir
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Perkembangan jumlah titik parkir tahunan dan rincian registrasi titik baru per bulan.
            </p>
        </div>
    </div>

    <!-- Stat Cards Per Tahun (2022 - 2026) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
        @foreach (['2022', '2023', '2024', '2025', '2026'] as $year)
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tahun {{ $year }}</span>
                    <div class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-2 text-xl font-bold font-mono-num text-slate-900 dark:text-white">
                    {{ $this->countTitik((int)$year) }} <span class="text-xs font-normal text-slate-400">Titik</span>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Section 1: Rekap Bulanan Titik Parkir -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/50">
            <div class="flex items-center gap-2">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                    Rekapitulasi Bulanan Titik Parkir
                </h3>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tahun:</span>
                <select wire:model.live="tahun" class="form-select text-xs py-1.5 px-3">
                    @for ($y = date('Y') + 1; $y >= 2022; $y--)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endfor
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4 w-32">Tahun</th>
                        <th class="py-3 px-4">Bulan</th>
                        <th class="py-3 px-4 text-center w-40">Jumlah Titik</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($lokasiData as $index => $data)
                        <tr wire:key="titik-stat-{{ $data->tahun }}-{{ $data->bulan }}-{{ $index }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4 font-mono-num font-semibold text-slate-600 dark:text-slate-300">
                                {{ $data->tahun }}
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-900 dark:text-white">
                                {{ \Carbon\Carbon::create()->month($data->bulan)->translatedFormat('F') }}
                            </td>
                            <td class="py-3 px-4 text-center font-mono-num font-bold text-blue-600 dark:text-blue-400">
                                {{ $data->jumlah_titik }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-slate-400">
                                Tidak ada data titik parkir pada tahun {{ $tahun }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t border-slate-200 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-xs font-bold text-slate-900 dark:text-white">
                        <td colspan="2" class="py-3 px-4">Total Titik (Tahun {{ $tahun }})</td>
                        <td class="py-3 px-4 text-center font-mono-num text-blue-600 dark:text-blue-400">
                            {{ $lokasiData->sum('jumlah_titik') }} Titik
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Section 2: Data Titik Baru Per Bulan -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/50">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                    Rincian Titik Parkir Baru Terdaftar
                </h3>
                <p class="text-[11px] text-slate-400">Daftar lokasi dan juru parkir yang baru teregistrasi pada periode terpilih</p>
            </div>
            <div class="flex items-center gap-2">
                <select wire:model.live="bulan" class="form-select text-xs py-1.5 px-3">
                    <option value="">Semua Bulan</option>
                    <option value="1">Januari</option>
                    <option value="2">Februari</option>
                    <option value="3">Maret</option>
                    <option value="4">April</option>
                    <option value="5">Mei</option>
                    <option value="6">Juni</option>
                    <option value="7">Juli</option>
                    <option value="8">Agustus</option>
                    <option value="9">September</option>
                    <option value="10">Oktober</option>
                    <option value="11">November</option>
                    <option value="12">Desember</option>
                </select>

                <button wire:click="exportTitik" type="button"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-xl shadow-xs transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Export Excel</span>
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                        <th class="py-3 px-4 w-28">Bulan Reg</th>
                        <th class="py-3 px-4">Titik & Lokasi Parkir</th>
                        <th class="py-3 px-4">Kecamatan</th>
                        <th class="py-3 px-4">Korlap</th>
                        <th class="py-3 px-4">Nama Jukir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($detailTitik as $data)
                        <tr wire:key="detail-titik-{{ $data->id }}" class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4 font-mono-num text-slate-500 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($data->tgl_registrasi)->format('M Y') }}
                            </td>
                            <td class="py-3 px-4">
                                <a href="{{ url('/admin/lokasi/' . $data->id) }}" target="_blank"
                                    class="font-semibold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                    {{ $data->titik_parkir }}
                                </a>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $data->lokasi_parkir }}
                                </div>
                            </td>
                            <td class="py-3 px-4 text-slate-700 dark:text-slate-300">
                                {{ $data->area->Kecamatan ?? '-' }}
                            </td>
                            <td class="py-3 px-4 font-medium text-slate-800 dark:text-slate-200">
                                {{ $data->korlap->nama ?? '-' }}
                            </td>
                            <td class="py-3 px-4">
                                @if($data->jukir && $data->jukir->count() > 0)
                                    <div class="space-y-1">
                                        @foreach ($data->jukir as $jukir)
                                            <div>
                                                <a href="{{ url('/admin/jukir/' . $jukir->id) }}" target="_blank"
                                                    class="font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 hover:underline">
                                                    {{ $jukir->nama_jukir }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 italic">Belum ada jukir</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">
                                Tidak ada data titik baru untuk filter yang dipilih
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="border-t border-slate-200 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-xs font-bold text-slate-900 dark:text-white">
                        <td colspan="5" class="py-3 px-4">
                            Total Titik Baru: {{ $detailTitik->count() }} Titik
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
