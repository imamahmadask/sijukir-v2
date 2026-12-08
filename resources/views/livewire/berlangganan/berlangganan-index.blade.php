<div>
    <div class="w-full min-w-0">
        <h2 class="mb-6 text-xl font-semibold text-gray-700 dark:text-gray-200">
            Parkir Berlangganan
        </h2>

        <x-flash-message />

        <div class="mb-5">
            <button @click="openModal" wire:click="createBerlangganan"
                class="inline-flex items-center justify-between px-4 py-2 text-sm font-semibold leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple cursor-pointer">
                <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                <span>Tambah Data</span>
            </button>
        </div>

        <!-- 3 Kartu Metrik Berlangganan bergaya Windmill -->
        <div class="grid gap-4 mb-5 grid-cols-1 lg:grid-cols-3">
            <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-3 mr-3 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="mb-1 text-sm font-semibold text-gray-600 dark:text-gray-300">
                        Total
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        Rp. {{ number_format($total) }}
                    </p>
                </div>
            </div>
            <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-3 mr-3 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="mb-1 text-sm font-semibold text-gray-600 dark:text-gray-300">
                        Mobil
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        Rp. {{ number_format($Tmobil) }}
                    </p>
                </div>
            </div>
            <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-3 mr-3 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="mb-1 text-sm font-semibold text-gray-600 dark:text-gray-300">
                        Truck
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        Rp. {{ number_format($Ttruck) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="p-2 mb-3 rounded-lg shadow-md bg-white dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4 lg:gap-3">
                <div class="flex items-center w-full p-1 rounded-md bg-cyan-400">
                    <select name="perPage" wire:model.live="perPage"
                        class="block w-full text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                    </select>
                </div>
                <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="filter" name="filter"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Filter by</option>
                        <option value="Truk">Truk</option>
                        <option value="Mobil">Mobil</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="flex flex-col justify-center w-full p-1 rounded-md bg-cyan-400">
                    <input wire:model.live="bulan" type="month" name="bulan"
                        class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" />
                    @error('bulan')
                        <span class="text-xs italic text-red-700 bg-white px-1 rounded mt-0.5"> {{ $message }} </span>
                    @enderror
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

        <!-- Data Table -->
        <div class="w-full mb-4 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-300 dark:bg-gray-800">
                            <th class="px-4 py-3">Nomor</th>
                            <th class="px-4 py-3">Tgl Kwitansi</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Jumlah</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($berlangganan as $data)
                            <tr class="text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 text-sm font-semibold">
                                    {{ $data->nomor }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ date('d-m-Y', strtotime($data->tgl_dikeluarkan)) }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center text-sm">
                                        <div class="text-gray-700 dark:text-gray-200">
                                            <p class="font-semibold">{{ $data->nama }}</p>
                                            <p class="text-xs italic text-gray-600 dark:text-gray-400">
                                                ({{ $data->no_pol }})
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $data->jenis }}
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold">
                                    Rp. {{ number_format($data->jumlah) }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center text-sm">
                                        <a href="{{ url('admin/berlangganan/print/' . $data->id) }}"
                                            class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray"
                                            aria-label="print" target="_blank" title="Cetak Kwitansi">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                        <button @click="openModal"
                                            wire:click="detailBerlangganan({{ $data->id }})"
                                            class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                            aria-label="View" title="Detail">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                <path fill-rule="evenodd"
                                                    d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                        <button @click="openModal" wire:click="getBerlangganan({{ $data->id }})"
                                            class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                            aria-label="Edit" title="Edit">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button @click="openModal"
                                            wire:click="deleteBerlangganan({{ $data->id }})"
                                            class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                            aria-label="Delete" title="Hapus">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada data pelanggan parkir berlangganan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                            <td colspan="4" class="px-4 py-3 text-sm italic font-bold text-gray-700 dark:text-gray-200">
                                #Total : {{ $berlangganan->count() }}
                            </td>
                            <td class="px-4 py-3 text-sm italic font-bold text-gray-700 dark:text-gray-200">
                                Rp. {{ number_format($berlangganan->sum('jumlah')) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mb-4">
            {{ $berlangganan->links() }}
        </div>
    </div>

    <!-- Modals (Add / Edit / Detail / Delete) -->
    @if ($berlanggananAdd)
        @livewire('berlangganan.create-berlangganan')
    @elseif ($berlanggananUpdate)
        @livewire('berlangganan.edit-berlangganan', ['berlanggananId' => $editBerlanggananId], key('edit-berlangganan-' . $editBerlanggananId . '-' . $editBerlanggananNonce))
    @elseif ($berlanggananDetail)
        @livewire('berlangganan.berlangganan-detail', ['berlanggananId' => $detailBerlanggananId], key('detail-berlangganan-' . $detailBerlanggananId . '-' . $detailBerlanggananNonce))
    @elseif ($berlanggananDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end bg-black/50 sm:items-center sm:justify-center">
            <div @transaksi-deleted.window="closeModal" @keydown.escape.window="closeModal" x-show="isModalOpen"
                class="w-full px-6 py-4 overflow-hidden bg-white rounded-t-lg dark:bg-gray-800 sm:rounded-lg sm:m-4 sm:max-w-xl shadow-xl"
                role="dialog" id="modal">
                <form wire:submit.prevent="destroy({{ $berlanggananId }})">
                    <div class="mt-4 mb-6">
                        <p class="mb-2 text-lg font-semibold text-gray-700 dark:text-gray-300">
                            Yakin ingin menghapus data <i>{{ $no_kwt }}</i> ???
                        </p>
                        <p class="text-sm text-gray-700 dark:text-gray-400">
                            Data yang sudah dihapus akan hilang secara permanen dan tidak dapat dikembalikan lagi. Harap berhati-hati.
                        </p>
                    </div>
                    <footer class="flex flex-col items-center justify-end px-6 py-3 -mx-6 -mb-4 space-y-4 sm:space-y-0 sm:space-x-4 sm:flex-row bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" @click="closeModal"
                            class="w-full px-5 py-3 text-sm font-medium leading-5 transition-colors duration-150 border border-gray-300 rounded-lg text-gray-700 bg-white dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 sm:px-4 sm:py-2 sm:w-auto hover:border-gray-500 focus:outline-none focus:shadow-outline-gray cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit"
                            class="w-full px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-lg sm:w-auto sm:px-4 sm:py-2 active:bg-red-600 hover:bg-red-700 focus:outline-none focus:shadow-outline-red cursor-pointer">
                            Delete
                        </button>
                    </footer>
                </form>
            </div>
        </div>
    @endif
</div>
