<div x-data="{ showTargetLama: false, openInfoTarget: false }">
    @php
        $d = $dashboard ?? $this->dashboard;
        $p = $persentase ?? $this->persentase;
        $t = $this->tahun;
    @endphp

    @if (session()->has('target_success'))
        <div
            class="p-3 mb-4 text-sm text-green-700 bg-green-100 rounded-lg dark:bg-green-700 dark:text-white flex items-center justify-between">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                        clip-rule="evenodd"></path>
                </svg>
                <span>{{ session('target_success') }}</span>
            </div>
            <button type="button" @click="$el.parentElement.remove()"
                class="text-green-800 dark:text-white font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    <div class="flex flex-wrap justify-between items-center mb-3 gap-2">
        <div class="flex flex-wrap items-center gap-2">
            <h3 class="text-lg font-semibold text-gray-700 dark:text-white mr-1">Perolehan</h3>
            @if (! empty($d['is_perubahan']))
                <button type="button" @click="showTargetLama = !showTargetLama; $dispatch('toggle-target-lama', { show: showTargetLama })"
                    class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full border shadow-sm transition-all focus:outline-none cursor-pointer"
                    :class="showTargetLama
                        ? 'bg-purple-100 text-purple-700 border-purple-300 dark:bg-purple-900/50 dark:text-purple-300 dark:border-purple-700'
                        : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700'">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span x-text="showTargetLama ? 'Sembunyikan Target Awal' : 'Lihat Target Awal (Murni)'"></span>
                </button>
            @endif
        </div>
        <p class="text-xs text-gray-600 dark:text-gray-400 italic">
            Update per : {{ $latestUpdate ? date('d F Y H:i:s', strtotime($latestUpdate)) : '-' }}
        </p>
    </div>

    <div class="grid gap-3 sm:gap-6 mb-6 grid-cols-1 sm:grid-cols-2 xl:grid-cols-4">
        {{-- Card 1: Target --}}
        <div @click.outside="openInfoTarget = false"
            class="relative flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-yellow-500 bg-yellow-100 rounded-full dark:text-yellow-100 dark:bg-yellow-500 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Target {{ $t }}
                </p>

                <div class="absolute top-0 right-0 mt-2 mr-2 flex items-center">
                    @if (! empty($d['is_perubahan']))
                        <button type="button" @click.stop="openInfoTarget = !openInfoTarget"
                            title="Klik untuk melihat detail informasi perubahan target"
                            class="inline-flex items-center px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 hover:bg-blue-200 rounded-full dark:bg-blue-700 dark:text-blue-100 dark:hover:bg-blue-600 transition-colors focus:outline-none cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                        </button>
                    @endif
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        <button type="button" wire:click="openModalTarget" title="Ubah / Sesuaikan Target (Khusus Admin)"
                            class="p-1 ml-1 text-gray-400 hover:text-purple-600 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 dark:hover:text-purple-400 transition-colors focus:outline-none cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                            </svg>
                        </button>
                    @endif
                </div>

                @if (! empty($d['is_perubahan']))
                    <div x-show="openInfoTarget" x-cloak
                        class="absolute right-0 top-10 z-30 w-72 max-w-[calc(100vw-3rem)] p-3 mt-1 mr-2 bg-white border border-gray-200 rounded-lg shadow-xl dark:bg-gray-800 dark:border-gray-600 text-xs">
                        <div class="flex items-center justify-between pb-2 mb-2 border-b border-gray-100 dark:border-gray-700">
                            <span class="font-bold text-gray-800 dark:text-gray-100 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="w-4 h-4 mr-1 text-blue-600 dark:text-blue-400 shrink-0" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Detail Perubahan Target
                            </span>
                            <button type="button" @click.stop="openInfoTarget = false"
                                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 font-bold text-sm leading-none cursor-pointer">&times;</button>
                        </div>
                        <div class="space-y-2 text-gray-600 dark:text-gray-300">
                            <div>
                                <span class="block text-xs text-gray-400 dark:text-gray-400">Tanggal Perubahan:</span>
                                <span class="font-semibold text-gray-800 dark:text-gray-100">
                                    {{ ! empty($d['tgl_perubahan_target']) ? date('d/m/Y', strtotime($d['tgl_perubahan_target'])) : '-' }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-xs text-gray-400 dark:text-gray-400">Dasar Hukum Perubahan:</span>
                                <p class="font-medium text-gray-800 dark:text-gray-100 leading-relaxed whitespace-normal break-words">
                                    {{ ! empty($d['dasar_hukum']) ? $d['dasar_hukum'] : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['target']) }}
                </p>
                @if (! empty($d['is_perubahan']))
                    <div x-show="showTargetLama" x-cloak
                        class="mt-2 pt-1.5 border-t border-gray-100 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400">
                        <span>Awal: Rp. {{ number_format($d['target_awal']) }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Card 2: Total Pencapaian --}}
        <div x-data="{ isOpen: false }" class="relative">
            <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800 h-full">
                <div class="p-3 mr-4 text-yellow-500 bg-yellow-100 rounded-full dark:text-yellow-100 dark:bg-yellow-500 shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                        Total Pencapaian
                    </p>
                    <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                        Rp. {{ number_format($d['total']) }}
                    </p>
                </div>
                @if ($t > 2022)
                    <div>
                        <button type="button" @click="isOpen = !isOpen"
                            class="absolute top-0 right-0 mt-2 mr-2 focus:outline-none text-gray-400 hover:text-gray-600 dark:text-gray-300 dark:hover:text-white cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                            </svg>
                        </button>
                        <div x-show="isOpen" x-cloak @click.outside="isOpen = false"
                            class="absolute right-0 top-10 z-20 w-64 max-w-[calc(100vw-3rem)] p-3 mr-2 bg-white border border-gray-200 rounded-lg shadow-lg dark:bg-gray-800 dark:border-gray-600">
                            <p class="text-xs font-medium text-gray-700 dark:text-gray-200 leading-relaxed">
                                Termasuk Pendapatan yang ditangguhkan tahun sebelumnya sebesar <b>(Rp.
                                    {{ number_format($d['ditangguhkan_sebelum'] ?? 0) }})</b> <br>
                                Dan sudah dikurangi dengan pendapatan yang ditangguhkan ke tahun setelahnya sebesar
                                <b>(Rp. {{ number_format($d['ditangguhkan_setelah'] ?? 0) }})</b>
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Card 3: Selisih Dari Target --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-yellow-500 bg-yellow-100 rounded-full dark:text-yellow-100 dark:bg-yellow-500 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Selisih Dari Target
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['selisihtarget']) }}
                </p>
                @if (! empty($d['is_perubahan']))
                    <div x-show="showTargetLama" x-cloak
                        class="mt-2 pt-1.5 border-t border-gray-100 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400">
                        <span>Awal: Rp. {{ number_format($d['selisih_awal'] ?? 0) }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Card 4: Persentase --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-yellow-500 bg-yellow-100 rounded-full dark:text-yellow-100 dark:bg-yellow-500 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0012 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-3-.52l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.988 5.988 0 01-2.031.352 5.988 5.988 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L18.75 4.971zm-16.5.52c.99-.203 1.99-.377 3-.52m0 0l2.62 10.726c.122.499-.106 1.028-.589 1.202a5.989 5.989 0 01-2.031.352 5.989 5.989 0 01-2.031-.352c-.483-.174-.711-.703-.59-1.202L5.25 4.971z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Persentase
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    {{ number_format($p, 2) }}%
                </p>
                @if (! empty($d['is_perubahan']))
                    <div x-show="showTargetLama" x-cloak
                        class="mt-2 pt-1.5 border-t border-gray-100 dark:border-gray-700 text-xs text-gray-500 dark:text-gray-400">
                        <span>Awal: {{ number_format($d['persentase_awal'] ?? 0, 2) }}%</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Card 5: Non-Tunai --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Non-Tunai
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['nonTunai']) }}
                </p>
            </div>
        </div>

        {{-- Card 6: Tunai --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Tunai
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['tunai']) }}
                </p>
            </div>
        </div>

        {{-- Card 7: Parkir Berlangganan --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Parkir Berlangganan
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['berlangganan']) }}
                </p>
            </div>
        </div>

        {{-- Card 8: Parkir Insidentil --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Parkir Insidentil
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['insidentil'] ?? 0) }}
                </p>
            </div>
        </div>

        {{-- Card 9: Jumlah Transaksi --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Jumlah Transaksi
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    {{ number_format($d['countTrx']) }}
                </p>
            </div>
        </div>

        {{-- Card 10: Total Netto --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Total Netto
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['netto']) }}
                </p>
            </div>
        </div>

        {{-- Card 11: Avg Pendapatan Harian --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                    <path fill-rule="evenodd"
                        d="M12 2.25a.75.75 0 01.75.75v.756a49.106 49.106 0 019.152 1 .75.75 0 01-.152 1.485h-1.918l2.474 10.124a.75.75 0 01-.375.84A6.723 6.723 0 0118.75 18a6.723 6.723 0 01-3.181-.795.75.75 0 01-.375-.84l2.474-10.124H12.75v13.28c1.293.076 2.534.343 3.697.776a.75.75 0 01-.262 1.453h-8.37a.75.75 0 01-.262-1.453c1.162-.433 2.404-.7 3.697-.775V6.24H6.332l2.474 10.124a.75.75 0 01-.375.84A6.723 6.723 0 015.25 18a6.723 6.723 0 01-3.181-.795.75.75 0 01-.375-.84L4.168 6.241H2.25a.75.75 0 01-.152-1.485 49.105 49.105 0 019.152-1V3a.75.75 0 01.75-.75zm4.878 13.543l1.872-7.662 1.872 7.662h-3.744zm-9.756 0L5.25 8.131l-1.872 7.662h3.744z"
                        clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Avg Pendapatan Harian
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    Rp. {{ number_format($d['average']) }}
                </p>
            </div>
        </div>

        {{-- Card 12: Avg Transaksi Harian --}}
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                    <path fill-rule="evenodd"
                        d="M12 2.25a.75.75 0 01.75.75v.756a49.106 49.106 0 019.152 1 .75.75 0 01-.152 1.485h-1.918l2.474 10.124a.75.75 0 01-.375.84A6.723 6.723 0 0118.75 18a6.723 6.723 0 01-3.181-.795.75.75 0 01-.375-.84l2.474-10.124H12.75v13.28c1.293.076 2.534.343 3.697.776a.75.75 0 01-.262 1.453h-8.37a.75.75 0 01-.262-1.453c1.162-.433 2.404-.7 3.697-.775V6.24H6.332l2.474 10.124a.75.75 0 01-.375.84A6.723 6.723 0 015.25 18a6.723 6.723 0 01-3.181-.795.75.75 0 01-.375-.84L4.168 6.241H2.25a.75.75 0 01-.152-1.485 49.105 49.105 0 019.152-1V3a.75.75 0 01.75-.75zm4.878 13.543l1.872-7.662 1.872 7.662h-3.744zm-9.756 0L5.25 8.131l-1.872 7.662h3.744z"
                        clip-rule="evenodd" />
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Avg Transaksi Harian
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    {{ number_format($d['averageTrx']) }}
                </p>
            </div>
        </div>
    </div>

    {{-- Modal Kelola / Ubah Target (Khusus Role Admin) --}}
    @if (auth()->check() && auth()->user()->role === 'admin' && $showModalTarget)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
            <div
                class="w-full max-w-lg bg-white rounded-xl shadow-2xl dark:bg-gray-800 overflow-hidden border border-gray-200 dark:border-gray-700"
                @click.outside="$wire.closeModalTarget()"
                @keydown.escape.window="$wire.closeModalTarget()">
                <div
                    class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800 dark:text-white">
                            Kelola Target Tahun {{ $t }}
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Revisi target berjalan dengan tetap menyimpan target awal (murni)
                        </p>
                    </div>
                    <button type="button" wire:click="closeModalTarget"
                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-xl font-bold cursor-pointer">
                        &times;
                    </button>
                </div>

                <div class="px-6 py-5 space-y-4 max-h-[75vh] overflow-y-auto">
                    {{-- Info Target Awal --}}
                    <div
                        class="p-3.5 bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <div class="flex items-start">
                            <div
                                class="p-1.5 mr-3 text-blue-600 bg-blue-100 rounded-full dark:bg-blue-800 dark:text-blue-200 shrink-0">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <span
                                    class="text-xs font-semibold text-blue-800 dark:text-blue-300 uppercase tracking-wide">Target
                                    Awal (Murni)</span>
                                <div class="text-base font-bold text-blue-900 dark:text-blue-100">
                                    Rp. {{ number_format((float) $form_target_awal) }}
                                </div>
                                <p class="text-xs text-blue-700 dark:text-blue-300 mt-0.5">
                                    Nilai ini tetap disimpan sebagai pembanding capaian versi lama.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Input Target Baru --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Target Baru / Perubahan (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" wire:model.live.debounce.300ms="form_target_baru"
                            class="form-input"
                            placeholder="Contoh: 13600000000">
                        @if ((float) $form_target_baru > 0 && (float) $form_target_awal > 0 && (float) $form_target_baru != (float) $form_target_awal)
                            <div class="mt-1 text-xs text-purple-600 dark:text-purple-400 font-medium">
                                Selisih perubahan: {{ (float) $form_target_baru > (float) $form_target_awal ? '+' : '' }}Rp.
                                {{ number_format((float) $form_target_baru - (float) $form_target_awal) }}
                            </div>
                        @endif
                        @error('form_target_baru')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tanggal Perubahan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Tanggal Penetapan Perubahan Target
                        </label>
                        <input type="date" wire:model="form_tgl_perubahan" class="form-input">
                        <span class="text-xs text-gray-500">Mencatat tanggal revisi target diberlakukan</span>
                    </div>

                    {{-- Dasar Hukum Perubahan --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Dasar Hukum Perubahan Target
                        </label>
                        <textarea wire:model="form_dasar_hukum" rows="2"
                            class="form-textarea"
                            placeholder="Contoh: Peraturan Daerah Kota Mataram No. X Tahun 2026 tentang Perubahan APBD TA 2026"></textarea>
                        <span class="text-xs text-gray-500">Keterangan regulasi / dasar hukum penetapan perubahan target</span>
                        @error('form_dasar_hukum')
                            <span class="text-xs text-red-500 block">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Distribusi Target Kategori --}}
                    <div class="pt-2 border-t border-gray-200 dark:border-gray-700">
                        <label class="block text-sm font-semibold text-gray-800 dark:text-gray-200 mb-2">
                            Alokasi Target per Kategori
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Target TJU (Rp)</label>
                                <input type="number" wire:model="form_target_tju" class="form-input">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">Target TKP (Rp)</label>
                                <input type="number" wire:model="form_target_tkp" class="form-input">
                            </div>
                        </div>
                        @php
                            $totalKategoriInput = (float) $form_target_tju + (float) $form_target_tkp;
                            $diffKategori = (float) $form_target_baru - $totalKategoriInput;
                        @endphp
                        <div
                            class="mt-2 text-xs flex justify-between items-center {{ $diffKategori == 0 ? 'text-green-600 dark:text-green-400' : 'text-orange-600 dark:text-orange-400' }}">
                            <span>Total Kategori: Rp. {{ number_format($totalKategoriInput) }}</span>
                            @if ($diffKategori != 0 && (float) $form_target_baru > 0)
                                <span class="font-medium">(Selisih: Rp. {{ number_format($diffKategori) }})</span>
                            @else
                                <span class="font-medium">✓ Sesuai Target Baru</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div
                    class="flex items-center justify-end px-6 py-4 bg-gray-50 dark:bg-gray-800 border-t border-gray-100 dark:border-gray-700 gap-3">
                    <button type="button" wire:click="closeModalTarget"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" wire:click="saveTargetPerubahan" wire:loading.attr="disabled"
                        class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple transition-colors flex items-center cursor-pointer">
                        <span wire:loading wire:target="saveTargetPerubahan"
                            class="inline-block w-4 h-4 mr-2 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                        Simpan Perubahan Target
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
