<div>
    <div class="w-full min-w-0">
        <h2 class="mb-5 text-xl font-semibold text-gray-700 dark:text-gray-200">
            Juru Parkir
        </h2>

        <!-- Alert Notifikasi Flash Message -->
        <x-flash-message />

        @if (Gate::allows('manage-data'))
            <div class="mb-6">
                <button wire:click="createJukir()" @click="openModal"
                    class="inline-flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple cursor-pointer">
                    <svg class="w-5 h-5 mr-1.5" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                    <span>Tambah Jukir</span>
                </button>
            </div>
        @endif

        <!-- 8 Kartu Metrik Jukir bergaya Windmill -->
        <div class="grid grid-cols-2 gap-3 sm:gap-5 mb-5 lg:grid-cols-4">
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        Total Jukir
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['total'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        Active
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['active'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500 shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        Pending
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['pending'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-red-500 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-500 shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        Non-Active
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['non_active'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-teal-500 bg-teal-100 rounded-full dark:text-teal-100 dark:bg-teal-500 shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        Non Tunai
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['non_tunai'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-yellow-500 bg-yellow-100 rounded-full dark:text-yellow-100 dark:bg-yellow-500 shrink-0">
                    <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        Tunai
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['tunai'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-red-500 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-500 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        QREN
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['qren'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        BNTBS
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['bntbs'] }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="p-2 mb-3 rounded-lg shadow-md bg-white dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-6 lg:gap-3">
                <div class="flex items-center w-full p-1 rounded-md bg-cyan-400">
                    <select name="perPage" wire:model.live="perPage"
                        class="block w-full text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                        <option value="1000">1000</option>
                    </select>
                </div>
                <div class="flex justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="filterArea" name="filterArea"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Pilih Area</option>
                        <option value="AMP">Ampenan</option>
                        <option value="MTR">Mataram</option>
                        <option value="CKR">Cakranegara</option>
                        <option value="SDB">Sandubaya</option>
                        <option value="SLP">Selaparang</option>
                        <option value="SKB">Sekarbela</option>
                    </select>
                </div>
                <div class="flex justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="filterKorlap" name="filterKorlap"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Pilih Korlap</option>
                        @foreach ($korlaps as $korlap)
                            <option value="{{ $korlap->nama }}">{{ $korlap->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="filter" name="filter"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Filter</option>
                        <option value="T">Tunai</option>
                        <option value="N">Non-Tunai</option>
                        <option value="QR PTEN">QREN</option>
                        <option value="BNTBS">BNTBS</option>
                    </select>
                </div>
                <div class="flex justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="active" name="active"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Status</option>
                        <option value="Active">Active</option>
                        <option value="Pending">Pending</option>
                        <option value="Non Active">Non-Active</option>
                    </select>
                </div>
                <div class="flex items-center justify-end w-full p-1 rounded-md bg-cyan-400">
                    <div class="relative w-full text-gray-500 focus-within:text-purple-600">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-2 pointer-events-none">
                            <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" name="search" wire:model.live.debounce.300ms="search" placeholder="Search..."
                            class="block w-full !pl-8 pr-2 text-sm text-black dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray form-input" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table Container -->
        <div class="w-full mb-4 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="flex items-center justify-between border-b-2 border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                <h3 class="ml-4 text-sm font-semibold text-gray-700 dark:text-gray-100">
                    List Data Jukir
                </h3>
                <button
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 m-2 text-xs font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-md active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green cursor-pointer"
                    type="button" wire:click="exportJukir" title="Export Excel">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                        <path fill-rule="evenodd"
                            d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Export Excel</span>
                </button>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-300 dark:bg-gray-800">
                            <th class="px-4 py-3">Nama Jukir</th>
                            <th class="px-4 py-3">Titik Parkir</th>
                            <th class="px-4 py-3">Area</th>
                            <th class="px-4 py-3">Korlap</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Ket.</th>
                            <th class="px-4 py-3 text-center">Kepatuhan</th>
                            @if (Gate::allows('manage-data'))
                                <th class="px-4 py-3">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($jukirs as $jukir)
                            <tr class="text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center text-sm">
                                        <div>
                                            <p class="text-sm font-semibold hover:text-purple-600 dark:hover:text-purple-400">
                                                <a href="{{ url('admin/jukir/' . $jukir->id) }}">
                                                    {{ $jukir->nama_jukir }}
                                                </a>
                                            </p>
                                            <p class="text-xs italic text-gray-600 dark:text-gray-400">
                                                @if ($jukir->status == 'Non-Tunai')
                                                    {{ $jukir->merchant_name ?? '-' }}
                                                @else
                                                    {{ $jukir->kode_jukir ?? '-' }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    <p class="text-sm font-semibold">
                                        {{ $jukir->titik_parkir }}
                                    </p>
                                    <p class="text-xs italic text-gray-600 dark:text-gray-400 max-w-xs truncate">
                                        {{ $jukir->lokasi_parkir }}
                                    </p>
                                </td>

                                <td class="px-4 py-3 text-sm">
                                    {{ $jukir->Kecamatan }}
                                </td>

                                <td class="px-4 py-3 text-sm">
                                    {{ $jukir->nama }}
                                </td>

                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-1 font-semibold leading-tight rounded-full {{ $jukir->status == 'Non-Tunai' ? 'text-green-700 bg-green-100 dark:text-green-100 dark:bg-green-600' : 'text-orange-700 bg-orange-100 dark:text-orange-100 dark:bg-orange-600' }}">
                                        {{ $jukir->status }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-xs">
                                    @php
                                        $styles = [
                                            'Active' => 'text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100',
                                            'Pending' => 'text-orange-700 bg-orange-100 rounded-full dark:bg-orange-700 dark:text-orange-100',
                                            'Non Active' => 'text-red-700 bg-red-100 rounded-full dark:bg-red-700 dark:text-red-100',
                                        ];
                                        $style = $styles[$jukir->ket_jukir] ?? 'text-gray-700 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-100';
                                    @endphp
                                    <span class="px-2 py-1 font-semibold leading-tight {{ $style }}">
                                        {{ $jukir->ket_jukir }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @php
                                        $badgeInfo = $complianceScores[$jukir->id] ?? null;
                                        $badge = $badgeInfo['badge'] ?? null;
                                    @endphp
                                    @if ($badge)
                                        <a href="{{ route('analisa.skor') }}?search={{ urlencode($jukir->nama_jukir) }}"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-bold border transition-transform hover:scale-105 {{ $badge->badgeClass() }}"
                                            title="Skor Kepatuhan: {{ $badgeInfo['score'] }}%">
                                            <span>{{ $badge->icon() }}</span>
                                            <span>{{ $badge->label() }}</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>

                                @if (Gate::allows('manage-data'))
                                    <td class="px-4 py-3">
                                        <div class="flex items-center text-xs">
                                            <button @click="openModal" wire:click="getJukir({{ $jukir->id }})"
                                                class="flex items-center justify-between px-2 py-2 text-xs font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                                aria-label="Edit" title="Edit Jukir">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada data juru parkir yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="text-gray-700 dark:text-gray-200 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                            <td colspan="8" class="px-4 py-3 text-sm italic font-bold">
                                #Total : {{ $jukirs->total() }} Jukir
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mb-4">
            {{ $jukirs->links() }}
        </div>
    </div>

    <!-- Modals -->
    @if ($jukirUpdate)
        @livewire('jukir.edit-jukir', ['jukirId' => $editJukirId], key('edit-jukir-' . $editJukirId . '-' . $editNonce))
    @elseif ($jukirAdd)
        @livewire('jukir.create-jukir')
    @endif
</div>
