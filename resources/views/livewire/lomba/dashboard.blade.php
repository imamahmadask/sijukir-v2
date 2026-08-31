<div>
    <div class="container grid mx-auto">
        <div class="p-2 mb-2 rounded-lg shadow-md flex-nowrap bg-cool-gray-50 dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-2 lg:grid-cols-4 lg:gap-4 lg:mx-4">
                <div class="flex items-center justify-start w-full p-1 rounded-md bg-cyan-400 lg:w-64">
                    <!-- Select box untuk tahun -->
                    <select wire:model="tahun" name="tahun"
                        class="block w-full text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="2023">2023</option>
                    </select>
                </div>
                <div class="flex items-center w-full p-1 rounded-md bg-cyan-400 lg:w-24">
                    <!-- Select box untuk bulan -->
                    <select name="bulan" wire:model="bulan"
                        class="block w-full text-sm md:w-36 dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        @foreach ($month as $data)
                            <option value={{ $data }}>{{ date('F', mktime(0, 0, 0, $data, 1)) }}</option>
                        @endforeach
                        <option value="all">All</option>
                    </select>
                </div>
                <div class="flex flex-grow items-center justify-end">

                </div>
                <div class="flex flex-grow items-center justify-end">
                    <!-- Button download di akhir container -->
                    <button
                        class="ml-2 px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
                        type="button" wire:click="export">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                            <path fill-rule="evenodd"
                                d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="text-sm my-3 dark:text-white">
            Kategori 1 : Potensi harian <b>Rp. 100.000 - Rp. 400.000</b> Minimal <b>50x</b> taping.<br>
            Kategori 2 : Potensi harian <b>Rp. 35.000 - Rp. 100.000</b> Minimal <b>35x</b> taping.<br>
            Kategori 3 : Potensi harian <b>Rp. 10.000 - Rp. 35.000</b> Minimal <b>25x</b> taping.
        </div>
        <hr>
        <!-- Kategori 1 -->
        <h3 class="my-2 text-md font-semibold text-gray-700 dark:text-gray-200">
            Top Kategori 1
            <span class="italic text-xs text-gray-500 dark:text-gray-100">
                @if ($bulan == 'all')
                    ({{ $bulanName }} {{ $tahun }})
                @else
                    ({{ date('F', mktime(0, 0, 0, $bulanName, 1)) }}-{{ $tahun }})
                @endif
            </span>
        </h3>
        <div class="w-full overflow-hidden rounded-lg shadow-md">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-red-800 uppercase bg-red-200 border-b dark:border-gray-700 dark:text-red-800 dark:bg-red-200">
                            <th class="px-4 py-3">Jukir</th>
                            <th class="px-4 py-3">Titik Parkir</th>
                            <th class="px-4 py-3">Korlap</th>
                            <th class="px-4 py-3">Potensi</th>
                            <th class="px-4 py-3">Jml Taping</th>
                            <th class="px-4 py-3">Jml Non-Tunai</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @foreach ($this->topTrxJukirs(1) as $data)
                            <tr class="text-gray-700 dark:text-gray-200">
                                <td class="px-4 text-sm font-semibold">
                                    <a href="/admin/jukir/{{ $data->id }}" target="_blank"
                                        class="hover:text-purple-600">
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
                                <td class="px-4 py-2 text-sm">
                                    {{ $data->nama }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    Rp. {{ number_format($data->PotensiHarian) }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    {{ number_format($data->Trx) }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    Rp. {{ number_format($data->Non_Tunai) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kategori 2 -->
        <h3 class="mt-5 mb-2 text-md font-semibold text-gray-700 dark:text-gray-200">
            Top Kategori 2
            <span class="italic text-xs text-gray-500 dark:text-gray-100">
                @if ($bulan == 'all')
                    ({{ $bulanName }}-{{ $tahun }})
                @else
                    ({{ date('F', mktime(0, 0, 0, $bulanName, 1)) }}-{{ $tahun }})
                @endif
            </span>
        </h3>
        <div class="w-full overflow-hidden rounded-lg shadow-md">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-yellow-800 uppercase bg-yellow-200 border-b dark:border-gray-700 dark:text-yellow-800 dark:bg-yellow-200">
                            <th class="px-4 py-3">Jukir</th>
                            <th class="px-4 py-3">Titik Parkir</th>
                            <th class="px-4 py-3">Korlap</th>
                            <th class="px-4 py-3">Potensi</th>
                            <th class="px-4 py-3">Jml Taping</th>
                            <th class="px-4 py-3">Jml Non-Tunai</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @foreach ($this->topTrxJukirs(2) as $data)
                            <tr class="text-gray-700 dark:text-gray-200">
                                <td class="px-4 text-sm font-semibold">
                                    <a href="/admin/jukir/{{ $data->id }}" target="_blank"
                                        class="hover:text-purple-600">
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
                                <td class="px-4 py-2 text-sm">
                                    {{ $data->nama }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    Rp. {{ number_format($data->PotensiHarian) }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    {{ number_format($data->Trx) }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    Rp. {{ number_format($data->Non_Tunai) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kategori 3 -->
        <h3 class="mt-5 mb-2 text-md font-semibold text-gray-700 dark:text-gray-200">
            Top Kategori 3
            <span class="italic text-xs text-gray-500 dark:text-gray-100">
                @if ($bulan == 'all')
                    ({{ $bulanName }}-{{ $tahun }})
                @else
                    ({{ date('F', mktime(0, 0, 0, $bulanName, 1)) }}-{{ $tahun }})
                @endif
            </span>
        </h3>
        <div class="w-full overflow-hidden rounded-lg shadow-md mb-2">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-green-800 uppercase bg-green-200 border-b dark:border-gray-700 dark:text-green-800 dark:bg-green-200">
                            <th class="px-4 py-3">Jukir</th>
                            <th class="px-4 py-3">Titik Parkir</th>
                            <th class="px-4 py-3">Korlap</th>
                            <th class="px-4 py-3">Potensi</th>
                            <th class="px-4 py-3">Jml Taping</th>
                            <th class="px-4 py-3">Jml Non-Tunai</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @foreach ($this->topTrxJukirs(3) as $data)
                            <tr class="text-gray-700 dark:text-gray-200">
                                <td class="px-4 text-sm font-semibold">
                                    <a href="/admin/jukir/{{ $data->id }}" target="_blank"
                                        class="hover:text-purple-600">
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
                                <td class="px-4 py-2 text-sm">
                                    {{ $data->nama }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    Rp. {{ number_format($data->PotensiHarian) }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    {{ number_format($data->Trx) }}
                                </td>
                                <td class="px-4 py-2 text-sm">
                                    Rp. {{ number_format($data->Non_Tunai) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <hr class="border-indigo-700 my-5 border-2">
        {{-- <div class="flex flex-grow items-center justify-end">
            <!-- Button download di akhir container -->
            <button
                class="ml-2 px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
                type="button" wire:click="exportKorlap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                    <path fill-rule="evenodd"
                        d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z"
                        clip-rule="evenodd" />
                </svg>
            </button>
        </div>
        <!-- Kategori 3 -->
        <h3 class="mb-2 text-md font-semibold text-gray-700 dark:text-gray-200">
            Top Korlap
            <span class="italic text-xs text-gray-500 dark:text-gray-100">
                @if ($bulan == 'all')
                    ({{ $bulanName }}-{{ $tahun }})
                @else
                    ({{ date('F', mktime(0, 0, 0, $bulanName, 1)) }}-{{ $tahun }})
                @endif
            </span>
        </h3> --}}

        <div class="flex items-center justify-between mb-2">
            <h3 class="text-md font-semibold text-gray-700 dark:text-gray-200">
                Top Korlap
                <span class="italic text-xs text-gray-500 dark:text-gray-100">
                    @if ($bulan == 'all')
                        ({{ $bulanName }}-{{ $tahun }})
                    @else
                        ({{ date('F', mktime(0, 0, 0, $bulanName, 1)) }}-{{ $tahun }})
                    @endif
                </span>
            </h3>
            <div class="flex items-center">
                <button
                    class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-md active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
                    type="button" wire:click="exportKorlap">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                        <path fill-rule="evenodd"
                            d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="w-full overflow-hidden rounded-lg shadow-md">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-indigo-800 uppercase bg-indigo-200 border-b dark:border-gray-700 dark:text-indigo-800 dark:bg-indigo-200">
                            <th class="px-4 py-3">Korlap</th>
                            <th class="px-4 py-3 text-center">Kat. 1</th>
                            <th class="px-4 py-3 text-center">Kat. 2</th>
                            <th class="px-4 py-3 text-center">Kat. 3</th>
                            <th class="px-4 py-3 text-center">Jml Jukir</th>
                            <th class="px-4 py-3 text-center">Potensi</th>
                            <th class="px-4 py-3 text-center">Target (70%)</th>
                            <th class="px-4 py-3 text-center">Perolehan</th>
                            <th class="px-4 py-3 text-center">Ach %</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @foreach ($this->korlap() as $data)
                            <tr class="text-gray-700 dark:text-gray-200">
                                <td class="px-4 text-sm font-semibold">
                                    {{ $data->korlap->nama }}
                                </td>
                                <td class="px-4 py-2 text-sm text-center">
                                    {{ $data->kategori_1 }}
                                </td>
                                <td class="px-4 py-2 text-sm text-center">
                                    {{ $data->kategori_2 }}
                                </td>
                                <td class="px-4 py-2 text-sm text-center">
                                    {{ $data->kategori_3 }}
                                </td>
                                <td class="px-4 py-2 text-sm text-center">
                                    {{ number_format($data->total_jukir) }}
                                </td>
                                <td class="px-4 py-2 text-sm text-center">
                                    {{ number_format($data->potensi_tap) }}
                                </td>
                                <td class="px-4 py-2 text-sm text-center">
                                    {{ number_format($data->target_tap) }}
                                </td>
                                <td class="px-4 py-2 text-sm text-center">
                                    {{ number_format($data->perolehan_tap) }}
                                </td>
                                <td class="px-4 py-2 text-sm text-center">
                                    {{ number_format($data->persentase, 2) }} %
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th
                                class="px-4 py-2 text-sm font-semibold tracking-wide text-left text-gray-700 bg-gray-100 border-b dark:border-gray-700 dark:text-gray-700">
                                Total
                            </th>
                            <th
                                class="px-4 py-2 text-sm font-semibold tracking-wide text-center text-gray-700  bg-gray-100 border-b dark:border-gray-700 dark:text-gray-700">
                                {{ $this->korlap()->sum('kategori_1') }}
                            </th>
                            <th
                                class="px-4 py-2 text-sm font-semibold tracking-wide text-center text-gray-700 bg-gray-100 border-b dark:border-gray-700 dark:text-gray-700">
                                {{ $this->korlap()->sum('kategori_2') }}
                            </th>
                            <th
                                class="px-4 py-2 text-sm font-semibold tracking-wide text-center text-gray-700 bg-gray-100 border-b dark:border-gray-700 dark:text-gray-700">
                                {{ $this->korlap()->sum('kategori_3') }}
                            </th>
                            <th
                                class="px-4 py-2 text-sm font-semibold tracking-wide text-center text-gray-700 bg-gray-100 border-b dark:border-gray-700 dark:text-gray-700">
                                {{ $this->korlap()->sum('total_jukir') }}
                            </th>
                            <th
                                class="px-4 py-2 text-sm font-semibold tracking-wide text-center text-gray-700 bg-gray-100 border-b dark:border-gray-700 dark:text-gray-700">
                                {{ number_format($this->korlap()->sum('potensi_tap')) }}
                            </th>
                            <th
                                class="px-4 py-2 text-sm font-semibold tracking-wide text-center text-gray-700 bg-gray-100 border-b dark:border-gray-700 dark:text-gray-700">
                                {{ number_format($this->korlap()->sum('target_tap')) }}
                            </th>
                            <th
                                class="px-4 py-2 text-sm font-semibold tracking-wide text-center text-gray-700 bg-gray-100 border-b dark:border-gray-700 dark:text-gray-700">
                                {{ number_format($this->korlap()->sum('perolehan_tap')) }}
                            </th>
                            <th
                                class="px-4 py-2 text-sm font-semibold tracking-wide text-center text-gray-700 bg-gray-100 border-b dark:border-gray-700 dark:text-gray-700">
                                {{ number_format($this->korlap()->average('persentase'), 2) }}
                                %
                            </th>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
