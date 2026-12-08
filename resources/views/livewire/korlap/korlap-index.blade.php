<div>
    <div class="w-full min-w-0">
        <h2 class="mb-5 text-xl font-semibold text-gray-700 dark:text-gray-200">
            Koordinator Lapangan (Korlap)
        </h2>

        <x-flash-message />

        @if (Gate::allows('manage-data'))
            <div class="mb-5">
                <button @click="openModal" wire:click="createKorlap"
                    class="inline-flex items-center justify-between px-4 py-2 text-sm font-semibold leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple cursor-pointer">
                    <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                        </path>
                    </svg>
                    <span>Tambah Korlap</span>
                </button>
            </div>
        @endif

        <div class="w-full p-3 mb-3 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-4 text-xs text-gray-600 dark:text-gray-400">
                    <div>Total Korlap: <span class="font-bold text-gray-800 dark:text-gray-200">{{ $korlaps->count() }}</span> Orang</div>
                    <span>•</span>
                    <div>Total Titik Binaan: <span class="font-bold text-purple-600 dark:text-purple-400">{{ $jml }}</span> Titik</div>
                </div>
                <div class="w-full sm:w-64">
                    <div class="relative text-gray-500 focus-within:text-purple-600">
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

        <div class="w-full mb-3 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-300 dark:bg-gray-800">
                            <th class="px-4 py-3">Nama Korlap</th>
                            <th class="px-4 py-3">Telepon</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Area</th>
                            <th class="px-4 py-3">Jumlah Titik</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($korlaps as $korlap)
                            <tr class="text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 text-sm font-semibold">
                                    <a href="{{ url('admin/korlap/' . $korlap->id) }}" class="hover:text-purple-600 dark:hover:text-purple-400">
                                        {{ $korlap->nama }}
                                    </a>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $korlap->telepon ?: '-' }}
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    @if ($korlap->status == 'Active' || $korlap->status == 'aktif')
                                        <span class="px-2 py-1 font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                            Active
                                        </span>
                                    @else
                                        <span class="px-2 py-1 font-semibold leading-tight text-gray-700 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-100">
                                            {{ $korlap->status ?? 'Non-Active' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @forelse ($korlap->getArea() as $data)
                                        {{ $data->Area }}@if (!$loop->last)<br>@endif
                                    @empty
                                        -
                                    @endforelse
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold">
                                    {{ $korlap->lokasi->count() }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-1 text-sm">
                                        <a href="{{ url('admin/korlap/' . $korlap->id) }}"
                                            class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray"
                                            aria-label="View" title="Detail Korlap">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                <path fill-rule="evenodd"
                                                    d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                        @if (Gate::allows('manage-data'))
                                            <button @click="openModal" wire:click="getKorlap({{ $korlap->id }})"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                                aria-label="Edit" title="Edit Korlap">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <button @click="openModal" wire:click="deleteKorlap({{ $korlap->id }})"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                                aria-label="Delete" title="Hapus Korlap">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada data koordinator lapangan yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="italic font-bold text-gray-700 dark:text-gray-200 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                            <td class="px-4 py-3 text-sm">#Total: {{ $korlaps->count() }} (Korlap)</td>
                            <td class="px-4 py-3 text-sm"></td>
                            <td class="px-4 py-3 text-sm"></td>
                            <td class="px-4 py-3 text-sm"></td>
                            <td class="px-4 py-3 text-sm">{{ $jml }} Titik</td>
                            <td class="px-4 py-3 text-sm"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals -->
    @if ($korlapUpdate)
        @livewire('korlap.edit-korlap')
    @elseif ($korlapAdd)
        @livewire('korlap.create-korlap')
    @elseif ($korlapDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end bg-black/50 sm:items-center sm:justify-center">
            <div @korlap-deleted.window="closeModal" x-show="isModalOpen" @keydown.escape.window="closeModal"
                class="w-full px-6 py-4 overflow-hidden bg-white rounded-t-lg dark:bg-gray-800 sm:rounded-lg sm:m-4 sm:max-w-xl shadow-xl"
                role="dialog" id="modal">
                <form wire:submit.prevent="destroy({{ $korlapId }})">
                    <div class="mt-4 mb-6">
                        <p class="mb-2 text-lg font-semibold text-gray-700 dark:text-gray-300">
                            Yakin ingin menghapus data <i>{{ $korlap_name }}</i> ???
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
