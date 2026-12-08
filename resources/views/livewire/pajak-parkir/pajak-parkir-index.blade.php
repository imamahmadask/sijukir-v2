<div>
    <div class="w-full min-w-0">
        <h2 class="mb-6 text-xl font-semibold text-gray-700 dark:text-gray-200">
            Pajak Parkir
        </h2>

        <x-flash-message />

        @if (Gate::allows('manage-data'))
            <div class="mb-5">
                <a href="{{ route('pajak-parkir.create') }}"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    <svg class="w-5 h-5 mr-2" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Data Pajak</span>
                </a>
            </div>
        @endif

        <!-- Summary Cards (8 Kartu Windmill) -->
        <div class="grid gap-3 sm:gap-5 mb-6 grid-cols-2 xl:grid-cols-4">
            <!-- Card 1: Total -->
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 leading-tight">Total Objek</p>
                    <p class="text-xl font-semibold text-gray-700 dark:text-gray-200">{{ $stats['total'] }}</p>
                </div>
            </div>

            <!-- Card 2: Perorangan -->
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 leading-tight">Perorangan</p>
                    <p class="text-xl font-semibold text-gray-700 dark:text-gray-200">{{ $stats['perorangan'] }}</p>
                </div>
            </div>

            <!-- Card 3: Pihak Ketiga -->
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 leading-tight">Pihak Ketiga</p>
                    <p class="text-xl font-semibold text-gray-700 dark:text-gray-200">{{ $stats['pihak_ketiga'] }}</p>
                </div>
            </div>

            <!-- Card 4: Pemilik Usaha -->
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-gray-500 bg-gray-100 rounded-full dark:text-gray-100 dark:bg-gray-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 leading-tight">Pemilik Usaha</p>
                    <p class="text-xl font-semibold text-gray-700 dark:text-gray-200">{{ $stats['pemilik_usaha'] }}</p>
                </div>
            </div>

            <!-- Card 5: Rekomendasi Pihak Ketiga -->
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 leading-tight">Rekomendasi Pihak Ketiga</p>
                    <p class="text-xl font-semibold text-gray-700 dark:text-gray-200">{{ $stats['rekomendasi_pihak_ketiga'] }}</p>
                </div>
            </div>

            <!-- Card 6: Rekomendasi Perorangan -->
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 leading-tight">Rekomendasi Perorangan</p>
                    <p class="text-xl font-semibold text-gray-700 dark:text-gray-200">{{ $stats['rekomendasi_perorangan'] }}</p>
                </div>
            </div>

            <!-- Card 7: Tidak Ada Rekomendasi Pihak Ketiga -->
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-red-500 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-500 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 leading-tight">Tidak Ada Rekomendasi Pihak Ketiga</p>
                    <p class="text-xl font-semibold text-gray-700 dark:text-gray-200">{{ $stats['tidak_rekomendasi_pihak_ketiga'] }}</p>
                </div>
            </div>

            <!-- Card 8: Tidak Ada Rekomendasi Perorangan -->
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-4 text-red-500 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-500 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-medium text-gray-600 dark:text-gray-400 leading-tight">Tidak Ada Rekomendasi Perorangan</p>
                    <p class="text-xl font-semibold text-gray-700 dark:text-gray-200">{{ $stats['tidak_rekomendasi_perorangan'] }}</p>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="p-3 mb-3 rounded-lg shadow-md bg-white dark:bg-gray-800">
            <div class="flex flex-col space-y-3 md:flex-row md:items-center md:justify-between md:space-y-0">
                <div class="flex items-center space-x-2">
                    <select wire:model.live="perPage"
                        class="block w-24 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>

                <div class="flex flex-col space-y-3 md:flex-row md:items-center md:space-x-3 md:space-y-0">
                    <div class="flex items-center">
                        <select wire:model.live="status_pengelolaan"
                            class="block w-full md:w-48 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                            <option value="">Status Pengelolaan</option>
                            <option value="Pemilik Usaha">Pemilik Usaha</option>
                            <option value="Pihak Ketiga">Pihak Ketiga</option>
                            <option value="Perorangan">Perorangan</option>
                        </select>
                    </div>

                    <div class="flex items-center">
                        <select wire:model.live="is_rekomendasi"
                            class="block w-full md:w-48 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                            <option value="">Rekomendasi</option>
                            <option value="1">Ada</option>
                            <option value="0">Tidak Ada</option>
                        </select>
                    </div>

                    <div class="relative w-full md:w-64 text-gray-500 focus-within:text-purple-600">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-2 pointer-events-none">
                            <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search..."
                            class="block w-full !pl-8 pr-2 text-sm text-black dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray form-input" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="w-full mb-6 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-300 dark:bg-gray-800">
                            <th class="px-4 py-3 text-center">No</th>
                            <th class="px-4 py-3">Nama Objek</th>
                            <th class="px-4 py-3">Pengelola</th>
                            <th class="px-4 py-3">Status Pengelolaan</th>
                            <th class="px-4 py-3 text-center">SRP</th>
                            <th class="px-4 py-3 text-center">Tarif</th>
                            <th class="px-4 py-3">Rekomendasi</th>
                            <th class="px-4 py-3 text-center">Dokumen</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($pajakParkirs as $data)
                            <tr class="text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 text-sm text-center">
                                    {{ $loop->iteration + $pajakParkirs->firstItem() - 1 }}
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold hover:text-purple-600 dark:hover:text-purple-400">
                                    <a href="{{ route('pajak-parkir.detail', $data->id) }}">
                                        {{ $data->nama_objek }}
                                    </a>
                                    <div class="text-xs text-gray-500 dark:text-gray-400 font-normal" title="{{ $data->alamat_objek }}">
                                        {{ Str::limit($data->alamat_objek, 35) }}
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $data->nama_pengelola }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $data->status_pengelolaan }}
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-0.5 font-semibold leading-tight text-green-700 dark:text-green-400 block">
                                        Roda 2: {{ $data->srp['roda2'] ?? 0 }} Unit
                                    </span>
                                    <span class="px-2 py-0.5 font-semibold leading-tight text-green-700 dark:text-green-400 block">
                                        Roda 4: {{ $data->srp['roda4'] ?? 0 }} Unit
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-0.5 font-semibold leading-tight text-purple-700 dark:text-purple-400 block">
                                        Roda 2: Rp. {{ number_format($data->tarif['roda2'] ?? 0) }}
                                    </span>
                                    <span class="px-2 py-0.5 font-semibold leading-tight text-purple-700 dark:text-purple-400 block">
                                        Roda 4: Rp. {{ number_format($data->tarif['roda4'] ?? 0) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="flex items-center space-x-2">
                                        @if ($data->is_rekomendasi == 1)
                                            <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                                Ada
                                            </span>
                                            @if ($data->file_rekomendasi)
                                                <a href="{{ Storage::url($data->file_rekomendasi) }}"
                                                    class="p-1 text-green-600 dark:text-green-400 hover:bg-green-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                                                    title="Lihat Rekomendasi" target="_blank">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                                    </svg>
                                                </a>
                                            @endif
                                        @else
                                            <span class="px-2 py-1 font-semibold leading-tight text-red-700 bg-red-100 rounded-full dark:bg-red-700 dark:text-red-100">
                                                Tidak Ada
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-xs text-center">
                                    <div class="flex items-center justify-center">
                                        @if ($data->file_document)
                                            <a href="{{ Storage::url($data->file_document) }}"
                                                class="p-1.5 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                                                title="Lihat Dokumen" target="_blank">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </a>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    @if (Gate::allows('manage-data'))
                                        <div class="flex items-center justify-center text-sm">
                                            <a href="{{ route('pajak-parkir.edit', $data->id) }}"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray"
                                                aria-label="Edit" title="Edit Objek Pajak">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg>
                                            </a>
                                            <button wire:click="delete({{ $data->id }})"
                                                onclick="confirm('Apakah Anda yakin ingin menghapus data objek pajak ini?') || event.stopImmediatePropagation()"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                                aria-label="Delete" title="Hapus Objek Pajak">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-center">
                                            <a href="{{ route('pajak-parkir.detail', $data->id) }}"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700"
                                                title="Detail Objek Pajak">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                                </svg>
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada data objek pajak parkir yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mb-4">
            {{ $pajakParkirs->links() }}
        </div>
    </div>
</div>
