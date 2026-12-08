<div>
    <div class="w-full min-w-0">
        <h2 class="mb-5 text-xl font-semibold text-gray-700 dark:text-gray-200">
            Transaksi Tunai
        </h2>

        <x-flash-message />

        @if (Gate::allows('manage-data'))
            <div class="mb-5">
                <button @click="openModal" wire:click="createTransTunai"
                    class="inline-flex items-center justify-between px-4 py-2 text-sm font-semibold leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple cursor-pointer">
                    <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                        </path>
                    </svg>
                    <span>Tambah Transaksi</span>
                </button>
            </div>
        @endif

        <!-- Filter Bar -->
        <div class="p-2 mb-3 rounded-lg shadow-md bg-white dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-6 lg:gap-3">
                <div class="flex items-center w-full p-1 rounded-md bg-cyan-400">
                    <select name="perPage" wire:model.live="perPage"
                        class="block w-full text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                        <option value="1000">1000</option>
                    </select>
                </div>
                <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="jenis_lokasi" name="jenis_lokasi"
                        class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-select">
                        <option value="">Semua Jenis</option>
                        @foreach ($jenis_lokasis as $jl)
                            <option value="{{ $jl }}">{{ $jl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="kategori" name="kategori"
                        class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col justify-center w-full p-1 rounded-md bg-cyan-400">
                    <input wire:model.live="start_date" type="date" name="start_date"
                        class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" />
                    @error('start_date')
                        <span class="text-xs italic text-red-700 bg-white px-1 rounded mt-0.5"> {{ $message }} </span>
                    @enderror
                </div>
                <div class="flex flex-col justify-center w-full p-1 rounded-md bg-cyan-400">
                    <input wire:model.live="finish_date" type="date" name="finish_date"
                        class="block w-full text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" />
                    @error('finish_date')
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
            <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-100">
                    List Data Transaksi Tunai
                    <span class="italic text-red-600 dark:text-yellow-400">
                        ({{ date('d-m-Y', strtotime($start_date)) }}) s/d ({{ date('d-m-Y', strtotime($finish_date)) }})
                    </span>
                </h3>
            </div>
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-300 dark:bg-gray-800">
                            <th class="px-4 py-3">No. Kwitansi</th>
                            <th class="px-4 py-3">Tgl. Transaksi</th>
                            <th class="px-4 py-3">Nama Jukir</th>
                            <th class="px-4 py-3">Titik Parkir</th>
                            <th class="px-4 py-3">Kategori Titik</th>
                            <th class="px-4 py-3">Jumlah</th>
                            <th class="px-4 py-3">Ket.</th>
                            @if (Gate::allows('manage-data'))
                                <th class="px-4 py-3">Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($trans_tunais as $trans_tunai)
                            <tr class="text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 text-sm font-semibold">
                                    {{ $trans_tunai->no_kwitansi }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ date('d-m-Y', strtotime($trans_tunai->tgl_transaksi)) }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <p class="text-sm font-semibold">
                                        <a href="{{ url('admin/jukir/' . $trans_tunai->jukir_id) }}"
                                            class="hover:text-purple-600 dark:hover:text-purple-400">
                                            {{ $trans_tunai->nama_jukir }}
                                        </a>
                                    </p>
                                    <p class="text-xs italic text-gray-600 dark:text-gray-400">
                                        {{ $trans_tunai->kode_jukir }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <p class="text-sm font-semibold">
                                        {{ $trans_tunai->titik_parkir }}
                                    </p>
                                    <p class="text-xs italic text-gray-600 dark:text-gray-400 max-w-xs truncate">
                                        {{ $trans_tunai->lokasi_parkir }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <p class="text-xs font-semibold">
                                        {{ $trans_tunai->jenis_lokasi }}
                                    </p>
                                    <p class="text-xs italic text-gray-600 dark:text-gray-400">
                                        {{ $trans_tunai->kategori }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold">
                                    Rp. {{ number_format($trans_tunai->jumlah_transaksi) }}
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <span class="px-2 py-1 italic font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                        Lunas
                                    </span>
                                </td>
                                @if (Gate::allows('manage-data'))
                                    <td class="px-4 py-3">
                                        <div class="flex items-center text-sm">
                                            @if ($trans_tunai->dokumen != null)
                                                <a href="{{ route('admin.berkas', ['path' => $trans_tunai->dokumen]) }}"
                                                    target="_blank"
                                                    class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray"
                                                    title="Lihat Bukti Setor">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                        stroke-width="2">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </a>
                                            @endif
                                            <button @click="openModal"
                                                wire:click="getTransTunai({{ $trans_tunai->id }})"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                                aria-label="Edit" title="Edit Transaksi">
                                                <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path
                                                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                    </path>
                                                </svg>
                                            </button>
                                            <button @click="openModal"
                                                wire:click="deleteTransTunai({{ $trans_tunai->id }})"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                                aria-label="Delete" title="Hapus Transaksi">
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
                                <td colspan="{{ Gate::allows('manage-data') ? '8' : '7' }}" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada data transaksi tunai pada kriteria ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="text-gray-700 dark:text-gray-200 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                            <td colspan="5" class="px-4 py-3 text-sm italic font-bold">
                                Total : {{ $trans_tunais->count() }} Transaksi
                            </td>
                            <td class="px-4 py-3 text-sm italic font-bold">
                                Rp. {{ number_format($trans_tunais->sum('jumlah_transaksi')) }}
                            </td>
                            <td colspan="{{ Gate::allows('manage-data') ? '2' : '1' }}" class="px-4 py-3"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mb-4">
            {{ $trans_tunais->links() }}
        </div>
    </div>

    <!-- Modal Form Tambah / Edit / Delete -->
    @if ($transTunaiUpdate)
        @livewire('tunai.edit-tunai')
    @elseif ($transTunaiAdd)
        @livewire('tunai.create-tunai')
    @elseif ($transTunaiDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end bg-black/50 sm:items-center sm:justify-center">
            <div @transaksi-deleted.window="closeModal" @keydown.escape.window="closeModal" x-show="isModalOpen"
                class="w-full px-6 py-4 overflow-hidden bg-white rounded-t-lg dark:bg-gray-800 sm:rounded-lg sm:m-4 sm:max-w-xl shadow-xl"
                role="dialog" id="modal">
                <form wire:submit.prevent="destroy({{ $transTunaiId }})">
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
