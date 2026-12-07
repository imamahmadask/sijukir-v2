<div x-data="{ showTargetLama: false }" @toggle-target-lama.window="showTargetLama = $event.detail.show">
    @php
        $kategoriList = $kategoriData;
        $tkpList = $kategoriTKPData;
        $byMonthGrouped = $kategoriByMonth->groupBy('bulan');
        $tkpByMonthGrouped = $kategoriByMonthTKP->groupBy('bulan');
    @endphp

    <!-- 1. Table By Kategori -->
    <h3 class="mt-4 mb-2 text-xl font-semibold text-gray-700 dark:text-gray-200">
        Data By Kategori
    </h3>
    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-red-800 uppercase bg-red-200 border-b dark:border-gray-700 dark:text-white dark:bg-red-500">
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Target</th>
                        <th class="px-4 py-3">Jukir</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Tunai</th>
                        <th class="px-4 py-3">Transaksi</th>
                        <th class="px-4 py-3">Non Tunai</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Ach (%)</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @foreach ($kategoriList as $kategori)
                        <tr class="text-gray-700 dark:text-gray-200">
                            <td class="px-4 py-2 text-sm font-semibold">
                                {{ $kategori->kategori }}
                            </td>
                            <td class="px-4 py-2 text-sm">
                                <span class="font-medium">Rp. {{ number_format($kategori->target) }}</span>
                                @if (! empty($kategori->is_perubahan))
                                    <div x-show="showTargetLama" x-cloak class="text-xs text-gray-500 dark:text-gray-400">
                                        Awal: Rp. {{ number_format($kategori->target_awal) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-2 text-sm">{{ $kategori->jml_jukir ?? 0 }}</td>
                            <td class="px-4 py-2 text-sm">{{ $kategori->jml_titik ?? 0 }}</td>
                            <td class="px-4 py-2 text-sm">Rp. {{ number_format($kategori->total_tunai) }}</td>
                            <td class="px-4 py-2 text-sm">{{ number_format($kategori->total_jml_trx) }}</td>
                            <td class="px-4 py-2 text-sm font-semibold">Rp. {{ number_format($kategori->total_non_tunai) }}</td>
                            <td class="px-4 py-2 text-sm font-semibold">Rp. {{ number_format($kategori->total) }}</td>
                            <td class="px-4 py-2 text-sm font-semibold">{{ number_format($kategori->persentase, 2) }} %</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="text-sm italic font-semibold text-gray-700 bg-red-50 dark:text-gray-800 dark:bg-red-100">
                        <td class="px-4 py-3"># Total</td>
                        <td class="px-4 py-3">Rp. {{ number_format($kategoriList->sum('target')) }}</td>
                        <td class="px-4 py-3">{{ number_format($kategoriList->sum('jml_jukir')) }}</td>
                        <td class="px-4 py-3">{{ number_format($kategoriList->sum('jml_titik')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($kategoriList->sum('total_tunai')) }}</td>
                        <td class="px-4 py-3">{{ number_format($kategoriList->sum('total_jml_trx')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($kategoriList->sum('total_non_tunai')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($kategoriList->sum('total')) }}</td>
                        <td class="px-4 py-3">
                            @if ($kategoriList->sum('target') != 0)
                                {{ number_format(($kategoriList->sum('total') / $kategoriList->sum('target')) * 100, 2) }} %
                            @else
                                0.00 %
                            @endif
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- 2. Pendapatan TKP -->
    <h3 class="mt-8 mb-2 text-xl font-semibold text-gray-700 dark:text-gray-200">
        Pendapatan TKP
    </h3>
    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-blue-800 uppercase bg-blue-200 border-b dark:border-gray-700 dark:text-white dark:bg-blue-700">
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Jml Jukir</th>
                        <th class="px-4 py-3">Jml Titik</th>
                        <th class="px-4 py-3">Tunai</th>
                        <th class="px-4 py-3">Transaksi</th>
                        <th class="px-4 py-3">Non-Tunai</th>
                        <th class="px-4 py-3">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @foreach ($tkpList as $tkp)
                        <tr class="text-gray-700 dark:text-gray-200">
                            <td class="px-4 py-2 text-sm font-semibold">{{ $tkp->sub_kategori }}</td>
                            <td class="px-4 py-2 text-sm font-semibold">{{ $tkp->jml_jukir }}</td>
                            <td class="px-4 py-2 text-sm font-semibold">{{ $tkp->jml_titik }}</td>
                            <td class="px-4 py-2 text-sm">Rp. {{ number_format($tkp->total_tunai) }}</td>
                            <td class="px-4 py-2 text-sm">{{ number_format($tkp->total_jml_trx) }}</td>
                            <td class="px-4 py-2 text-sm">Rp. {{ number_format($tkp->total_non_tunai) }}</td>
                            <td class="px-4 py-2 text-sm font-semibold">Rp. {{ number_format($tkp->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="text-sm italic font-semibold text-gray-700 bg-blue-50 dark:text-gray-800 dark:bg-blue-100">
                        <td class="px-4 py-3"># Total</td>
                        <td class="px-4 py-3">{{ number_format($tkpList->sum('jml_jukir')) }}</td>
                        <td class="px-4 py-3">{{ number_format($tkpList->sum('jml_titik')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($tkpList->sum('total_tunai')) }}</td>
                        <td class="px-4 py-3">{{ number_format($tkpList->sum('total_jml_trx')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($tkpList->sum('total_non_tunai')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($tkpList->sum('total')) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- 3. Top Jukir Penyetor Terbanyak -->
    <div class="flex flex-wrap items-center justify-between gap-2 mt-8 mb-2">
        <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-200">
            Top {{ $limitTopJukir }} Jukir Penyetor Terbanyak
        </h3>
        <div class="flex items-center gap-1">
            @foreach ([5, 10, 20] as $lim)
                <button type="button" wire:click="setLimitTopJukir({{ $lim }})"
                    class="px-2.5 py-1 rounded-md text-xs font-semibold transition-colors cursor-pointer {{ $limitTopJukir === $lim ? 'bg-purple-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                    Top {{ $lim }}
                </button>
            @endforeach
        </div>
    </div>
    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-orange-800 uppercase bg-orange-200 border-b dark:border-gray-700 dark:text-white dark:bg-orange-700">
                        <th class="px-4 py-3">Jukir</th>
                        <th class="px-4 py-3">Titik Parkir</th>
                        <th class="px-4 py-3">Jumlah Tunai</th>
                        <th class="px-4 py-3">Jumlah Non-Tunai</th>
                        <th class="px-4 py-3">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @foreach ($topJukirs as $data)
                        <tr class="text-gray-700 dark:text-gray-200">
                            <td class="px-4 py-2 text-sm font-semibold">
                                <a href="/admin/jukir/{{ $data->id }}" target="_blank" class="hover:text-purple-600 dark:hover:text-purple-400">
                                    {{ $data->nama_jukir }}
                                </a>
                                <p class="mt-1 text-xs italic font-light dark:text-gray-300">
                                    @if ($data->status == 'Non-Tunai')
                                        {{ $data->merchant_name }}
                                    @else
                                        {{ $data->kode_jukir }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-4 py-2 text-sm font-semibold">
                                {{ $data->titik_parkir }}
                                <p class="mt-1 text-xs italic font-light dark:text-gray-300">
                                    {{ $data->lokasi_parkir }}
                                </p>
                            </td>
                            <td class="px-4 py-2 text-sm">Rp. {{ number_format($data->Tunai) }}</td>
                            <td class="px-4 py-2 text-sm">Rp. {{ number_format($data->Non_Tunai) }}</td>
                            <td class="px-4 py-2 text-sm font-semibold">Rp. {{ number_format($data->Total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. Table by Area -->
    <h3 class="mt-8 mb-2 text-xl font-semibold text-gray-700 dark:text-gray-200">
        Data by Area
    </h3>
    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-purple-800 uppercase bg-purple-200 border-b dark:border-gray-700 dark:text-white dark:bg-purple-700">
                        <th class="px-4 py-3">Area</th>
                        <th class="px-4 py-3">Jumlah Jukir</th>
                        <th class="px-4 py-3">Jumlah Titik</th>
                        <th class="px-4 py-3">Tunai</th>
                        <th class="px-4 py-3">Trx NonTunai</th>
                        <th class="px-4 py-3">NonTunai</th>
                        <th class="px-4 py-3">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @foreach ($byArea as $area)
                        <tr class="text-gray-700 dark:text-gray-200">
                            <td class="px-4 py-3 text-sm font-semibold">{{ $area->area }}</td>
                            <td class="px-4 py-3 text-sm">{{ $area->jukirs }}</td>
                            <td class="px-4 py-3 text-sm">{{ $area->titik }}</td>
                            <td class="px-4 py-3 text-sm">Rp. {{ number_format($area->tunai) }}</td>
                            <td class="px-4 py-3 text-sm">{{ number_format($area->jml_trx) }}</td>
                            <td class="px-4 py-3 text-sm">Rp. {{ number_format($area->non_tunai) }}</td>
                            <td class="px-4 py-3 text-sm font-semibold">Rp. {{ number_format($area->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="text-sm italic font-semibold text-gray-700 bg-purple-50 dark:text-gray-800 dark:bg-purple-100">
                        <td class="px-4 py-3"># Total</td>
                        <td class="px-4 py-3">{{ number_format($byArea->sum('jukirs')) }}</td>
                        <td class="px-4 py-3">{{ number_format($byArea->sum('titik')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byArea->sum('tunai')) }}</td>
                        <td class="px-4 py-3">{{ number_format($byArea->sum('jml_trx')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byArea->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byArea->sum('total')) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- 5. Table by Bulan -->
    <div class="flex items-center justify-between mb-2 mt-8">
        <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-200">
            Data by Bulan
        </h3>
        <button
            class="ml-3 px-2 py-1 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-md active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green cursor-pointer"
            type="button" wire:click="exportBulan" title="Export Excel">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                <path fill-rule="evenodd"
                    d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z"
                    clip-rule="evenodd" />
            </svg>
        </button>
    </div>
    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-green-800 uppercase bg-green-200 border-b dark:border-gray-700 dark:text-white dark:bg-green-700">
                        <th class="px-4 py-3">Bulan</th>
                        <th class="px-4 py-3">Berlangganan</th>
                        <th class="px-4 py-3">Tunai</th>
                        <th class="px-4 py-3">Trx NonTunai</th>
                        <th class="px-4 py-3">NonTunai</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Ach %</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @foreach ($byBulan as $data)
                        <tr class="text-gray-700 dark:text-gray-200">
                            <td class="px-4 py-3 text-sm font-semibold">
                                {{ date('M', mktime(0, 0, 0, $data->bulan, 1)) }} {{ $data->tahun }}
                            </td>
                            <td class="px-4 py-3 text-sm">Rp. {{ number_format($data->berlangganan) }}</td>
                            <td class="px-4 py-3 text-sm">Rp. {{ number_format($data->tunai) }}</td>
                            <td class="px-4 py-3 text-sm">{{ number_format($data->jml_trx) }}</td>
                            <td class="px-4 py-3 text-sm">Rp. {{ number_format($data->non_tunai) }}</td>
                            <td class="px-4 py-3 text-sm font-semibold">Rp. {{ number_format($data->total) }}</td>
                            <td class="px-4 py-3 text-sm font-semibold">
                                {{ number_format($data->total > 0 && $target > 0 ? ($data->total / $target) * 100 : 0, 2) }} %
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="text-sm italic font-semibold text-gray-700 bg-green-50 dark:text-gray-800 dark:bg-green-100">
                        <td class="px-4 py-3"># Total</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byBulan->sum('berlangganan')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byBulan->sum('tunai')) }}</td>
                        <td class="px-4 py-3">{{ number_format($byBulan->sum('jml_trx')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byBulan->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byBulan->sum('total')) }}</td>
                        <td class="px-4 py-3">
                            {{ number_format($byBulan->sum('total') > 0 && $target > 0 ? ($byBulan->sum('total') / $target) * 100 : 0, 2) }} %
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- 6. Table Kategori By Month -->
    <h3 class="mt-8 mb-2 text-xl font-semibold text-gray-700 dark:text-gray-200">
        Data Kategori Per Bulan
    </h3>
    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-indigo-800 uppercase bg-indigo-200 border-b dark:border-gray-700 dark:text-white dark:bg-indigo-700">
                        <th class="px-4 py-3">Bulan</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Jml Titik</th>
                        <th class="px-4 py-3">Jml Jukir</th>
                        <th class="px-4 py-3">Tunai</th>
                        <th class="px-4 py-3">Trx</th>
                        <th class="px-4 py-3">Non Tunai</th>
                        <th class="px-4 py-3">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @foreach ($byMonthGrouped as $bln => $rows)
                        <tr class="bg-indigo-50 dark:bg-indigo-900">
                            <td colspan="8" class="px-4 py-1 text-xs font-bold text-indigo-700 dark:text-indigo-300 uppercase tracking-wider">
                                {{ date('F', mktime(0, 0, 0, $bln, 1)) }} {{ $rows->first()->tahun }}
                            </td>
                        </tr>
                        @foreach ($rows as $row)
                            @if ($row->kategori === 'TKP')
                                @php
                                    $tkpSubRows = isset($tkpByMonthGrouped[$bln]) ? $tkpByMonthGrouped[$bln] : collect();
                                @endphp
                                <tbody x-data="{ open: false }" class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                                    <tr class="text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-700">
                                        <td class="px-4 py-2 text-sm">{{ date('M', mktime(0, 0, 0, $row->bulan, 1)) }} - {{ $row->tahun }}</td>
                                        <td class="px-4 py-2 text-sm font-semibold">
                                            <div class="flex items-center gap-1">
                                                {{ $row->kategori }}
                                                @if ($tkpSubRows->isNotEmpty())
                                                    <button type="button" @click="open = !open"
                                                        class="ml-1 inline-flex items-center justify-center w-5 h-5 rounded text-indigo-500 hover:text-indigo-700 hover:bg-indigo-100 dark:text-indigo-300 dark:hover:bg-indigo-800 transition-colors duration-150 focus:outline-none cursor-pointer"
                                                        :title="open ? 'Sembunyikan sub-kategori' : 'Tampilkan sub-kategori'">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                                            class="w-3.5 h-3.5 transition-transform duration-200"
                                                            :class="open ? 'rotate-180' : 'rotate-0'">
                                                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-4 py-2 text-sm">{{ number_format($row->jml_titik) }}</td>
                                        <td class="px-4 py-2 text-sm">{{ number_format($row->jml_jukir) }}</td>
                                        <td class="px-4 py-2 text-sm">Rp. {{ number_format($row->tunai) }}</td>
                                        <td class="px-4 py-2 text-sm">{{ number_format($row->jml_trx) }}</td>
                                        <td class="px-4 py-2 text-sm">Rp. {{ number_format($row->non_tunai) }}</td>
                                        <td class="px-4 py-2 text-sm">Rp. {{ number_format($row->total) }}</td>
                                    </tr>
                                    @foreach ($tkpSubRows as $sub)
                                        <tr x-show="open" x-cloak
                                            x-transition:enter="transition ease-out duration-150"
                                            x-transition:enter-start="opacity-0 -translate-y-1"
                                            x-transition:enter-end="opacity-100 translate-y-0"
                                            x-transition:leave="transition ease-in duration-100"
                                            x-transition:leave-start="opacity-100 translate-y-0"
                                            x-transition:leave-end="opacity-0 -translate-y-1"
                                            class="text-gray-500 dark:text-gray-400 bg-indigo-50 dark:bg-indigo-950 hover:bg-indigo-100 dark:hover:bg-indigo-900">
                                            <td class="px-4 py-1 text-xs"></td>
                                            <td class="pl-7 pr-4 py-1 text-xs italic text-indigo-500 dark:text-indigo-400">
                                                <span class="mr-1 opacity-60">↳</span>{{ $sub->sub_kategori }}
                                            </td>
                                            <td class="px-4 py-1 text-xs">{{ number_format($sub->jml_titik) }}</td>
                                            <td class="px-4 py-1 text-xs">{{ number_format($sub->jml_jukir) }}</td>
                                            <td class="px-4 py-1 text-xs">Rp. {{ number_format($sub->tunai) }}</td>
                                            <td class="px-4 py-1 text-xs">{{ number_format($sub->jml_trx) }}</td>
                                            <td class="px-4 py-1 text-xs">Rp. {{ number_format($sub->non_tunai) }}</td>
                                            <td class="px-4 py-1 text-xs">Rp. {{ number_format($sub->total) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            @else
                                <tr class="text-gray-700 dark:text-gray-200 hover:bg-indigo-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-2 text-sm">{{ date('M', mktime(0, 0, 0, $row->bulan, 1)) }} - {{ $row->tahun }}</td>
                                    <td class="px-4 py-2 text-sm font-semibold">{{ $row->kategori }}</td>
                                    <td class="px-4 py-2 text-sm">{{ number_format($row->jml_titik) }}</td>
                                    <td class="px-4 py-2 text-sm">{{ number_format($row->jml_jukir) }}</td>
                                    <td class="px-4 py-2 text-sm">Rp. {{ number_format($row->tunai) }}</td>
                                    <td class="px-4 py-2 text-sm">{{ number_format($row->jml_trx) }}</td>
                                    <td class="px-4 py-2 text-sm">Rp. {{ number_format($row->non_tunai) }}</td>
                                    <td class="px-4 py-2 text-sm">Rp. {{ number_format($row->total) }}</td>
                                </tr>
                            @endif
                        @endforeach
                        <tr class="text-xs font-semibold italic text-indigo-800 bg-indigo-100 dark:text-indigo-200 dark:bg-indigo-800">
                            <td class="px-4 py-2" colspan="2">
                                Subtotal {{ date('F', mktime(0, 0, 0, $bln, 1)) }} - {{ $rows->first()->tahun }}
                            </td>
                            <td class="px-4 py-2">{{ number_format($rows->sum('jml_titik')) }}</td>
                            <td class="px-4 py-2">{{ number_format($rows->sum('jml_jukir')) }}</td>
                            <td class="px-4 py-2">Rp. {{ number_format($rows->sum('tunai')) }}</td>
                            <td class="px-4 py-2">{{ number_format($rows->sum('jml_trx')) }}</td>
                            <td class="px-4 py-2">Rp. {{ number_format($rows->sum('non_tunai')) }}</td>
                            <td class="px-4 py-2">Rp. {{ number_format($rows->sum('total')) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="text-sm italic font-semibold text-gray-700 bg-indigo-50 dark:text-gray-800 dark:bg-indigo-100">
                        <td class="px-4 py-3" colspan="4"># Total</td>
                        <td class="px-4 py-3">Rp. {{ number_format($kategoriByMonth->sum('tunai')) }}</td>
                        <td class="px-4 py-3">{{ number_format($kategoriByMonth->sum('jml_trx')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($kategoriByMonth->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($kategoriByMonth->sum('total')) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- 7. Table by Triwulan -->
    <h3 class="text-xl font-semibold text-gray-700 dark:text-gray-200 mt-8 mb-2">
        Data by Triwulan
    </h3>
    <div class="w-full overflow-hidden rounded-lg shadow-md mb-8">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-teal-800 uppercase bg-teal-200 border-b dark:border-gray-700 dark:text-white dark:bg-teal-700">
                        <th class="px-4 py-3">Periode</th>
                        <th class="px-4 py-3">Berlangganan</th>
                        <th class="px-4 py-3">Tunai</th>
                        <th class="px-4 py-3">Trx NonTunai</th>
                        <th class="px-4 py-3">NonTunai</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Ach %</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @foreach ($byTriwulan as $data)
                        <tr class="text-gray-700 dark:text-gray-200">
                            <td class="px-4 py-3 text-sm font-semibold">{{ $data->label }} {{ $tahun }}</td>
                            <td class="px-4 py-3 text-sm">Rp. {{ number_format($data->berlangganan) }}</td>
                            <td class="px-4 py-3 text-sm">Rp. {{ number_format($data->tunai) }}</td>
                            <td class="px-4 py-3 text-sm">{{ number_format($data->jml_trx) }}</td>
                            <td class="px-4 py-3 text-sm">Rp. {{ number_format($data->non_tunai) }}</td>
                            <td class="px-4 py-3 text-sm font-semibold">Rp. {{ number_format($data->total) }}</td>
                            <td class="px-4 py-3 text-sm font-semibold">
                                {{ number_format($data->total > 0 && $target > 0 ? ($data->total / $target) * 100 : 0, 2) }} %
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="text-sm italic font-semibold text-gray-700 bg-teal-50 dark:text-gray-800 dark:bg-teal-100">
                        <td class="px-4 py-3"># Total</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byTriwulan->sum('berlangganan')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byTriwulan->sum('tunai')) }}</td>
                        <td class="px-4 py-3">{{ number_format($byTriwulan->sum('jml_trx')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byTriwulan->sum('non_tunai')) }}</td>
                        <td class="px-4 py-3">Rp. {{ number_format($byTriwulan->sum('total')) }}</td>
                        <td class="px-4 py-3">
                            {{ number_format($byTriwulan->sum('total') > 0 && $target > 0 ? ($byTriwulan->sum('total') / $target) * 100 : 0, 2) }} %
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
