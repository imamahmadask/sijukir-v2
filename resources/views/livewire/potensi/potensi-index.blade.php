<div>
    <div class="container grid mx-auto">
        @if (session()->has('message'))
            <div class="flex items-center px-4 py-3 my-3 text-sm font-bold text-green-700 bg-green-200 rounded-full dark:bg-green-200"
                role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                    <path fill-rule="evenodd"
                        d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z"
                        clip-rule="evenodd" />
                </svg>

                <p>{{ session('message') }}</p>
            </div>
        @endif

        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
            <div class="mb-5">
                <button @click="openModal" wire:click="createPotensi"
                    class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    <svg class="w-5 h-5 mr-2" aria-hidden="true" fill="none" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>Tambah Potensi Baru</span>
                </button>
            </div>
        @endif

        <div class="p-2 mb-2 rounded-lg shadow-md flex-nowrap bg-cool-gray-50 dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-2 lg:grid-cols-4 lg:gap-4 lg:mx-4">
                <div class="flex items-center w-full p-1 rounded-md bg-cyan-400 lg:w-24">
                    <select name="perPage" wire:model="perPage"
                        class="block w-full text-sm md:w-36 dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
                <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400 lg:w-64">
                    <select wire:model="byArea" name="byArea"
                        class="block w-full text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Area by</option>
                        @foreach ($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->Kecamatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400 lg:w-64">
                    <select wire:model="byKorlap" name="byKorlap"
                        class="block w-full text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Korlap by</option>
                        @foreach ($korlaps as $korlap)
                            <option value="{{ $korlap->nama }}">{{ $korlap->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-end w-full p-1 rounded-md bg-cyan-400 lg:w-32">
                    <div class="relative w-full text-gray-500 focus-within:text-purple-600">
                        <div class="absolute inset-y-0 flex items-center pl-2">
                            <svg class="w-4 h-4" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" name="search" wire:model="search" placeholder="Search..."
                            class="block w-full pl-8 pr-2 text-sm text-black dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray form-input" />
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full mb-6 overflow-hidden rounded-lg shadow-md">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-200 dark:bg-gray-800">
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Titik</th>
                            <th class="px-4 py-3">Kec.</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Korlap</th>
                            <th class="px-4 py-3">Info By</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Hari Ujicoba</th>
                            <th class="px-4 py-3">Is Register?</th>
                            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                                <th class="px-4 py-3">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                        @foreach ($potensi as $data)
                            <tr class="text-gray-700 dark:text-gray-200">
                                <td class="px-4 py-3 text-sm">
                                    {{ \Carbon\Carbon::parse($data->tgl_terdata)->isoFormat('DD-MMM-Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center text-sm">
                                        <div>
                                            <p class="text-sm font-semibold hover:text-purple-600">
                                                <a href="{{ url('/admin/potensi/' . $data->id) }}">
                                                    {{ $data->titik }}
                                                </a>
                                            </p>
                                            <p class="text-xs italic dark:text-gray-300">
                                                ({{ $data->lokasi }})
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <p class="text-sm font-semibold">
                                        {{ $data->area->Kecamatan }}
                                    </p>
                                    <p class="text-xs italic dark:text-gray-300">
                                        ({{ $data->kelurahan->kelurahan }})
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <p class="text-sm font-semibold ">
                                        {{ $data->jenis_lokasi }}
                                    </p>
                                    <p class="text-xs italic dark:text-gray-300">
                                        ({{ $data->kategori }})
                                    </p>
                                </td>

                                <td class="px-4 py-3 text-sm">
                                    {{ $data->korlap->nama }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $data->info_by }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    @if ($data->status == 'Uji Coba')
                                        <p class="text-sm font-semibold">
                                            {{ $data->status }}
                                        </p>
                                        <p class="text-xs italic dark:text-gray-300">
                                            ({{ $data->tgl_ujicoba }})
                                        </p>
                                    @else
                                        {{ $data->status }}
                                    @endif

                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $data->status != 'Belum Ada Jukir' ? \Carbon\carbon::parse($data->tgl_ujicoba)->diffInDays(now()) : 0 }}
                                    Hari
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <span
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $data->is_register ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $data->is_register ? 'Ya' : 'Tidak' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center text-sm">
                                        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                                            <button @click="openModal" wire:click="getPotensi({{ $data->id }})"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray"
                                                aria-label="Edit">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <button @click="openModal"
                                                wire:click="deletePotensi({{ $data->id }})"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-gray-400 focus:outline-none focus:shadow-outline-gray"
                                                aria-label="Delete">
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
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td class="px-4 py-3 text-sm italic font-bold text-gray-700 dark:text-gray-200">
                                Total : # Titik
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mb-4">
            {{ $potensi->links() }}
        </div>
    </div>

    @if ($potensiUpdate)
        @livewire('potensi.edit-potensi')
    @elseif ($potensiAdd)
        @livewire('potensi.create-potensi')
    @elseif ($potensiDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-30 flex items-end bg-black bg-opacity-50 sm:items-center sm:justify-center">
            <!-- Modal -->
            <div @potensi-deleted.window="closeModal" x-show="isModalOpen"
                x-transition:enter="transition ease-out duration-150"
                x-transition:enter-start="opacity-0 transform translate-y-1/2" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0  transform translate-y-1/2" @click.away="closeModal"
                @keydown.escape="closeModal"
                class="w-full px-6 py-4 overflow-hidden bg-white rounded-t-lg dark:bg-gray-800 sm:rounded-lg sm:m-4 sm:max-w-xl"
                role="dialog" id="modal">
                <!-- Modal body -->
                <form wire:submit.prevent="destroy({{ $potensi_id }})">
                    <div class="mt-4 mb-6">
                        <!-- Modal title -->
                        <p class="mb-2 text-lg font-semibold text-gray-700 dark:text-gray-300">
                            Yakin ingin menghapus data ini???
                        </p>
                        <!-- Modal description -->
                        <p class="text-sm text-gray-700 dark:text-gray-400">
                            Data yang sudah dihapus akan hilang secara permanen dan tidak dapat dikembalikan lagi.
                            Harap berhati-hati.
                        </p>
                    </div>
                    <footer
                        class="flex flex-col items-center justify-end px-6 py-3 -mx-6 -mb-4 space-y-4 sm:space-y-0 sm:space-x-6 sm:flex-row bg-gray-50 dark:bg-gray-800">
                        <button type="button" @click="closeModal"
                            class="w-full px-5 py-3 text-sm font-medium leading-5 transition-colors duration-150 border border-gray-300 rounded-lg text-gray bg-gray-50 dark:text-gray-400 sm:px-4 sm:py-2 sm:w-auto active:bg-transparent hover:border-gray-500 focus:border-gray-500 active:text-gray-500 focus:outline-none focus:shadow-outline-gray">
                            Cancel
                        </button>
                        <button type="submit"
                            class="w-full px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-lg sm:w-auto sm:px-4 sm:py-2 active:bg-red-600 hover:bg-red-700 focus:outline-none focus:shadow-outline-red">
                            Delete
                        </button>
                    </footer>
                </form>
            </div>
        </div>
    @endif
</div>
