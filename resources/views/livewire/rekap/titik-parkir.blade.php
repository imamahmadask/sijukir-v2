<div>
    <div class="container grid mx-auto">
        <!-- Stat Cards Per Tahun (2022 - 2026) -->
        <div class="grid gap-6 mb-6 md:grid-cols-2 xl:grid-cols-5">
            @foreach (['2022', '2023', '2024', '2025', '2026'] as $year)
                <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                    <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                            Jumlah Titik {{ $year }}
                        </p>
                        <p class="font-semibold text-gray-700 text-md dark:text-gray-200">
                            {{ $this->countTitik((int) $year) }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Filter Tahun -->
        <div class="p-2 mb-2 rounded-lg shadow-md flex-nowrap bg-white dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-2 lg:grid-cols-4 lg:gap-4 lg:mx-5">
                <div class="flex items-center w-full p-1 rounded-md bg-cyan-400 lg:w-40">
                    <select name="tahun" wire:model.live="tahun"
                        class="block w-full text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        @for ($y = date('Y') + 1; $y >= 2022; $y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>

        <!-- Tabel Rekap Bulanan Titik Parkir -->
        <div class="w-full mb-4 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="w-full overflow-x-auto">
                <div class="flex items-center justify-between">
                    <h3 class="m-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                        Rekap Bulanan Titik Parkir
                    </h3>
                </div>
                <hr class="border-gray-200 dark:border-gray-700">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-200 dark:bg-gray-800">
                            <th class="px-4 py-3">Tahun</th>
                            <th class="px-4 py-3">Bulan</th>
                            <th class="px-4 py-3 text-center">Jml Titik</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($lokasiData as $index => $data)
                            <tr wire:key="titik-stat-{{ $data->tahun }}-{{ $data->bulan }}-{{ $index }}"
                                class="text-gray-700 dark:text-gray-200">
                                <td class="px-4 py-3 text-sm">
                                    {{ $data->tahun }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ \Carbon\Carbon::create()->month($data->bulan)->translatedFormat('F') }}
                                </td>
                                <td class="px-4 py-3 text-sm text-center">
                                    {{ $data->jumlah_titik }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-sm text-center text-gray-500 dark:text-gray-400">
                                    Tidak ada data titik parkir pada tahun {{ $tahun }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="italic font-bold text-gray-700 border-t border-gray-200 dark:border-gray-700 dark:text-gray-200">
                            <td class="px-4 py-3 text-sm font-bold italic">#Total</td>
                            <td class="px-4 py-3 text-sm"></td>
                            <td class="px-4 py-3 text-sm font-bold italic text-center">
                                {{ $lokasiData->sum('jumlah_titik') }} Titik
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Filter Bulan -->
        <div class="p-2 mb-2 rounded-lg shadow-md flex-nowrap bg-white dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-2 lg:grid-cols-4 lg:gap-4 lg:mx-5">
                <div class="flex items-center w-full p-1 rounded-md bg-cyan-400 lg:w-40">
                    <select name="bulan" wire:model.live="bulan"
                        class="block w-full text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">All Bulan</option>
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
                </div>
            </div>
        </div>

        <!-- List Data Titik Baru Per Bulan -->
        <div class="w-full mb-3 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="w-full overflow-x-auto">
                <div
                    class="flex items-center justify-between border-b-2 border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                    <h3 class="ml-4 text-sm font-semibold text-gray-700 dark:text-gray-100">
                        List Data Titik Baru Per Bulan
                    </h3>
                    <button
                        class="px-2 py-1.5 m-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-md active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green"
                        type="button" wire:click="exportTitik" title="Export Excel">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                            class="w-5 h-5">
                            <path fill-rule="evenodd"
                                d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-200 dark:bg-gray-800">
                            <th class="px-4 py-3">Bulan</th>
                            <th class="px-4 py-3">Titik Parkir</th>
                            <th class="px-4 py-3">Kecamatan</th>
                            <th class="px-4 py-3">Korlap</th>
                            <th class="px-4 py-3">Nama Jukir</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($detailTitik as $data)
                            <tr wire:key="detail-titik-{{ $data->id }}" class="text-gray-700 dark:text-gray-200">
                                <td class="px-4 py-3 text-sm">
                                    {{ \Carbon\Carbon::parse($data->tgl_registrasi)->format('M-Y') }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div>
                                        <p class="text-sm font-semibold hover:text-purple-600">
                                            <a href="{{ url('/admin/lokasi/' . $data->id) }}" target="_blank">
                                                {{ $data->titik_parkir }}
                                            </a>
                                        </p>
                                        <p class="text-xs italic text-gray-500 dark:text-gray-300">
                                            ({{ $data->lokasi_parkir }})
                                        </p>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $data->area->Kecamatan ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $data->korlap->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if ($data->jukir && $data->jukir->count() > 0)
                                        <ul class="list-disc list-inside">
                                            @foreach ($data->jukir as $jukir)
                                                <li class="text-sm font-semibold hover:text-purple-600">
                                                    <a href="{{ url('/admin/jukir/' . $jukir->id) }}" target="_blank">
                                                        {{ $jukir->nama_jukir }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-xs italic text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-sm text-center text-gray-500 dark:text-gray-400">
                                    Tidak ada data titik baru untuk filter yang dipilih
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="italic font-bold text-gray-700 border-t border-gray-200 dark:border-gray-700 dark:text-gray-200">
                            <td class="px-4 py-3 text-sm font-bold italic">#Total : {{ $detailTitik->count() }} Titik</td>
                            <td colspan="4" class="px-4 py-3 text-sm"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
