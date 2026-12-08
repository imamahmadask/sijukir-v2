<div>
    <div class="w-full min-w-0">
        <h2 class="mb-6 text-xl font-semibold text-gray-700 dark:text-gray-200">
            Lokasi Parkir
        </h2>

        <!-- Alert Notifikasi Flash Message -->
        <x-flash-message />

        @if (Gate::allows('manage-data'))
            <div class="mb-5">
                <button wire:click="createLokasi()" @click="openModal"
                    class="inline-flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple cursor-pointer">
                    <svg class="w-5 h-5 mr-2" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>Tambah Lokasi</span>
                </button>
            </div>
        @endif

        <!-- 5 Kartu Metrik Lokasi bergaya Windmill -->
        <div class="grid grid-cols-2 gap-3 mb-5 sm:grid-cols-3 lg:grid-cols-5">
            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-3 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        Total Titik
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['total'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-3 text-yellow-500 bg-yellow-100 rounded-full dark:text-yellow-100 dark:bg-yellow-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        TKP
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['tkp'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-3 text-teal-500 bg-teal-100 rounded-full dark:text-teal-100 dark:bg-teal-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="mb-0.5 sm:mb-1 text-xs sm:text-sm font-semibold text-gray-600 dark:text-gray-300 truncate">
                        TJU
                    </p>
                    <p class="text-lg font-bold text-gray-700 dark:text-gray-200">
                        {{ $count['tju'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center p-3 sm:p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-3 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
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
                <div class="p-2 sm:p-3 mr-2.5 sm:mr-3 text-red-500 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-500 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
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
        </div>

        <!-- Warning Banner Titik Tanpa Jukir -->
        @if ($count['isNoJukir'] > 0)
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-4 mb-5 text-sm font-semibold text-gray-900 bg-yellow-300 rounded-lg shadow-md">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z" />
                    </svg>
                    <span class="ml-2">Terdapat {{ $count['isNoJukir'] }} Lokasi yang belum memiliki Juru Parkir!</span>
                </div>
                <button wire:click="$set('filter', '0')" class="text-xs underline font-bold text-gray-900 hover:text-purple-800 cursor-pointer">
                    Filter Titik Kosong &rarr;
                </button>
            </div>
        @endif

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
                <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="byArea" name="byArea"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Area by</option>
                        @foreach ($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->Kecamatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="byKorlap" name="byKorlap"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Korlap by</option>
                        @foreach ($korlaps as $korlap)
                            <option value="{{ $korlap->nama }}">{{ $korlap->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="filter" name="filter"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Filter by</option>
                        <option value="Tunai">Tunai</option>
                        <option value="Non-Tunai">Non-Tunai</option>
                        <option value="TKP">TKP</option>
                        <option value="TJU">TJU</option>
                        <option value="1">Is Jukir</option>
                        <option value="0">No Jukir</option>
                    </select>
                </div>
                <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="is_active" name="is_active"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Status</option>
                        <option value="1">Active</option>
                        <option value="0">Non-Active</option>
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
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-300 dark:bg-gray-800">
                            <th class="px-4 py-3">Titik</th>
                            <th class="px-4 py-3">Area</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Korlap</th>
                            <th class="px-4 py-3">Jukir</th>
                            <th class="px-4 py-3">Status</th>
                            @if (Gate::allows('manage-data'))
                                <th class="px-4 py-3">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($lokasis as $lokasi)
                            <tr class="text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center text-sm">
                                        <div>
                                            <p class="text-sm font-semibold hover:text-purple-600 dark:hover:text-purple-400">
                                                <a href="{{ url('/admin/lokasi/' . $lokasi->id) }}">
                                                    {{ $lokasi->titik_parkir }}
                                                </a>
                                            </p>
                                            <p class="text-xs italic text-gray-600 dark:text-gray-400 max-w-sm truncate">
                                                ({{ $lokasi->lokasi_parkir }})
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <p class="text-sm font-semibold">
                                        {{ $lokasi->area->Kecamatan ?? '-' }}
                                    </p>
                                    <p class="text-xs italic text-gray-600 dark:text-gray-400">
                                        ({{ $lokasi->kelurahan->kelurahan ?? '-' }})
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $lokasi->jenis_lokasi }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $lokasi->kategori }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $lokasi->korlap->nama ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if ($lokasi->is_jukir == 1 && $lokasi->jukir->count() > 0)
                                        {{ $lokasi->jukir->count() }} Jukir
                                    @else
                                        <span class="px-2 py-0.5 text-xs font-semibold text-red-700 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-700">
                                            No Jukir
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-1 font-semibold leading-tight rounded-full {{ $lokasi->is_active == '1' ? 'text-green-700 bg-green-100 dark:text-green-100 dark:bg-green-600' : 'text-orange-700 bg-orange-100 dark:text-orange-100 dark:bg-orange-600' }}">
                                        {{ $lokasi->is_active == '1' ? 'Active' : 'Non-Active' }}
                                    </span>
                                </td>
                                @if (Gate::allows('manage-data'))
                                    <td class="px-4 py-3">
                                        <div class="flex items-center text-sm">
                                            <button @click="openModal" wire:click="getLokasi({{ $lokasi->id }})"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                                aria-label="Edit" title="Edit Titik">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <button @click="openModal" wire:click="deleteLokasi({{ $lokasi->id }})"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                                aria-label="Delete" title="Hapus Titik">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada data lokasi yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                            <td colspan="8" class="px-4 py-3 text-sm italic font-bold text-gray-700 dark:text-gray-200">
                                Total : {{ $lokasis->total() }} Titik
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mb-4">
            {{ $lokasis->links() }}
        </div>
    </div>

    <!-- Modals (Create, Edit & Delete) -->
    @if ($lokasiCreate)
        @livewire('lokasi.create-lokasi')
    @elseif ($lokasiUpdate)
        @livewire('lokasi.edit-lokasi', ['lokasiId' => $editLokasiId], key('edit-lokasi-' . $editLokasiId . '-' . $editLokasiNonce))
    @elseif ($lokasiDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end bg-black/50 sm:items-center sm:justify-center">
            <div @lokasi-deleted.window="closeModal" x-show="isModalOpen" @keydown.escape.window="closeModal"
                class="w-full px-6 py-4 overflow-hidden bg-white rounded-t-lg dark:bg-gray-800 sm:rounded-lg sm:m-4 sm:max-w-xl shadow-xl"
                role="dialog" id="modal">
                <form wire:submit.prevent="destroy({{ $lokasiId }})">
                    <div class="mt-4 mb-6">
                        <p class="mb-2 text-lg font-semibold text-gray-700 dark:text-gray-300">
                            Yakin ingin menghapus data <i>{{ $titik_parkir }}</i> ???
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
