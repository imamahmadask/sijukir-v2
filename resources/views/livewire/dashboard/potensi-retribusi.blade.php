<div>
    @php
        $d = $dashboard ?? $this->dashboard;
    @endphp

    <h3 class="text-lg font-semibold mb-2 text-gray-700 dark:text-white">Potensi Total</h3>

    <div class="grid gap-3 sm:gap-6 mb-6 grid-cols-1 sm:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Potensi Harian
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['potensiHarian'] ?? 0) }}
                </p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Potensi Bulanan
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['potensiBulanan'] ?? 0) }}
                </p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Potensi Tahunan
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['potensiTahunan'] ?? 0) }}
                </p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Potensi - Pendapatan
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['potensiTidakMasuk'] ?? 0) }}
                </p>
            </div>
        </div>
    </div>

    <hr class="mb-5 border-gray-200 dark:border-gray-700">

    <h3 class="text-lg font-semibold mb-2 text-gray-700 dark:text-white">Potensi Per Kategori</h3>

    <div class="grid gap-3 sm:gap-6 mb-6 grid-cols-1 sm:grid-cols-2 xl:grid-cols-2">
        <!-- TJU -->
        <div x-data="{ isOpen: false }" class="relative">
            <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                        Potensi TJU (Tahunan)
                    </p>
                    <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                        Rp. {{ number_format($d['potensiTJU_Tahunan'] ?? 0) }}
                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">
                            ({{ number_format($d['potensiTJU_Persen'] ?? 0, 2) }}%)
                        </span>
                    </p>
                </div>
            </div>
            <div>
                <button type="button" @click="isOpen = !isOpen"
                    class="absolute top-0 right-0 mt-2 mr-2 focus:outline-none text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-white cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                </button>
                <div x-show="isOpen" x-cloak @click.outside="isOpen = false"
                    class="absolute z-10 w-64 max-w-[calc(100vw-3rem)] p-3 bg-white border border-gray-200 rounded-lg shadow-lg dark:bg-gray-800 dark:border-gray-600 right-0 mt-1 mr-2">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2 border-b border-gray-100 dark:border-gray-700 pb-1">
                        Detail Potensi TJU
                    </p>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Harian</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiTJU_Harian'] ?? 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Bulanan</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiTJU_Bulanan'] ?? 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TKP -->
        <div x-data="{ isOpen: false }" class="relative">
            <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                        Potensi TKP (Tahunan)
                    </p>
                    <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                        Rp. {{ number_format($d['potensiTKP_Tahunan'] ?? 0) }}
                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">
                            ({{ number_format($d['potensiTKP_Persen'] ?? 0, 2) }}%)
                        </span>
                    </p>
                </div>
            </div>
            <div>
                <button type="button" @click="isOpen = !isOpen"
                    class="absolute top-0 right-0 mt-2 mr-2 focus:outline-none text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-white cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                </button>
                <div x-show="isOpen" x-cloak @click.outside="isOpen = false"
                    class="absolute z-10 w-64 max-w-[calc(100vw-3rem)] p-3 bg-white border border-gray-200 rounded-lg shadow-lg dark:bg-gray-800 dark:border-gray-600 right-0 mt-1 mr-2">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2 border-b border-gray-100 dark:border-gray-700 pb-1">
                        Detail Potensi TKP
                    </p>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Harian</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiTKP_Harian'] ?? 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Bulanan</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiTKP_Bulanan'] ?? 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid gap-6 mb-6 md:grid-cols-3 xl:grid-cols-3">
        <!-- Pasar-TKP -->
        <div x-data="{ isOpen: false }" class="relative">
            <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                        Pasar - TKP (Tahunan)
                    </p>
                    <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                        Rp. {{ number_format($d['potensiPasarTKP_Tahunan'] ?? 0) }}
                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">
                            ({{ number_format($d['potensiPasarTKP_Persen'] ?? 0, 2) }}%)
                        </span>
                    </p>
                </div>
            </div>
            <div>
                <button type="button" @click="isOpen = !isOpen"
                    class="absolute top-0 right-0 mt-2 mr-2 focus:outline-none text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-white cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                </button>
                <div x-show="isOpen" x-cloak @click.outside="isOpen = false"
                    class="absolute z-10 w-64 max-w-[calc(100vw-3rem)] p-3 bg-white border border-gray-200 rounded-lg shadow-lg dark:bg-gray-800 dark:border-gray-600 right-0 mt-1 mr-2">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2 border-b border-gray-100 dark:border-gray-700 pb-1">
                        Detail Potensi Pasar - TKP
                    </p>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Harian</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiPasarTKP_Harian'] ?? 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Bulanan</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiPasarTKP_Bulanan'] ?? 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Taman-TKP -->
        <div x-data="{ isOpen: false }" class="relative">
            <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </div>
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                        Taman - TKP (Tahunan)
                    </p>
                    <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                        Rp. {{ number_format($d['potensiTamanTKP_Tahunan'] ?? 0) }}
                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">
                            ({{ number_format($d['potensiTamanTKP_Persen'] ?? 0, 2) }}%)
                        </span>
                    </p>
                </div>
            </div>
            <div>
                <button type="button" @click="isOpen = !isOpen"
                    class="absolute top-0 right-0 mt-2 mr-2 focus:outline-none text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-white cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                </button>
                <div x-show="isOpen" x-cloak @click.outside="isOpen = false"
                    class="absolute z-10 w-64 max-w-[calc(100vw-3rem)] p-3 bg-white border border-gray-200 rounded-lg shadow-lg dark:bg-gray-800 dark:border-gray-600 right-0 mt-1 mr-2">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2 border-b border-gray-100 dark:border-gray-700 pb-1">
                        Detail Potensi Taman - TKP
                    </p>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Harian</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiTamanTKP_Harian'] ?? 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Bulanan</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiTamanTKP_Bulanan'] ?? 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pelataran Toko -->
        <div x-data="{ isOpen: false }" class="relative">
            <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-3 mr-4 text-teal-500 bg-teal-100 rounded-full dark:text-teal-100 dark:bg-teal-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                        Pelataran Toko (Tahunan)
                    </p>
                    <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                        Rp. {{ number_format($d['potensiPelataranToko_Tahunan'] ?? 0) }}
                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">
                            ({{ number_format($d['potensiPelataranToko_Persen'] ?? 0, 2) }}%)
                        </span>
                    </p>
                </div>
            </div>
            <div>
                <button type="button" @click="isOpen = !isOpen"
                    class="absolute top-0 right-0 mt-2 mr-2 focus:outline-none text-gray-400 dark:text-gray-300 hover:text-gray-600 dark:hover:text-white cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                    </svg>
                </button>
                <div x-show="isOpen" x-cloak @click.outside="isOpen = false"
                    class="absolute z-10 w-64 max-w-[calc(100vw-3rem)] p-3 bg-white border border-gray-200 rounded-lg shadow-lg dark:bg-gray-800 dark:border-gray-600 right-0 mt-1 mr-2">
                    <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 mb-2 border-b border-gray-100 dark:border-gray-700 pb-1">
                        Detail Potensi Pelataran Toko
                    </p>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Harian</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiPelataranToko_Harian'] ?? 0) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Bulanan</span>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">Rp. {{ number_format($d['potensiPelataranToko_Bulanan'] ?? 0) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
