<div>
    <div class="w-full min-w-0">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
            <h2 class="text-xl font-semibold text-gray-700 dark:text-gray-200">
                Rekap Transaksi Non-Tunai
            </h2>

            @if (Gate::allows('manage-data'))
                @livewire('non-tunai.create-non-tunai')
            @endif
        </div>

        <x-flash-message />

        <!-- Filter Bar -->
        <div class="p-2 mb-3 rounded-lg shadow-md bg-white dark:bg-gray-800">
            <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-5 lg:gap-3">
                <div class="flex items-center w-full p-1 rounded-md bg-cyan-400">
                    <select name="perPage" wire:model.live="perPage"
                        class="block w-full text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="10">10</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                        <option value="1000">1000</option>
                    </select>
                </div>
                <div class="flex justify-center w-full p-1 rounded-md bg-cyan-400">
                    <select wire:model.live="filter" name="filter"
                        class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="">Filter by</option>
                        <option value="QR PTEN">QREN</option>
                        <option value="BNTBS">BNTBS</option>
                        <option value="BRI">BRI</option>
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
            <div class="flex items-center justify-between px-4 py-2.5 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                    List Data Rekap Transaksi Non-Tunai
                    <span class="italic text-red-600 dark:text-yellow-400 block sm:inline sm:ml-1">
                        ({{ date('d-m-Y', strtotime($start_date)) }}) s/d ({{ date('d-m-Y', strtotime($finish_date)) }})
                    </span>
                </h3>
                <button
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-medium leading-5 text-white transition-colors duration-150 bg-green-600 border border-transparent rounded-md active:bg-green-600 hover:bg-green-700 focus:outline-none focus:shadow-outline-green cursor-pointer disabled:opacity-50"
                    type="button" wire:click="exportNonTunai" wire:loading.attr="disabled" wire:target="exportNonTunai" title="Export Excel">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                        <path fill-rule="evenodd"
                            d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm4.75 6.75a.75.75 0 011.5 0v2.546l.943-1.048a.75.75 0 011.114 1.004l-2.25 2.5a.75.75 0 01-1.114 0l-2.25-2.5a.75.75 0 111.114-1.004l.943 1.048V8.75z"
                            clip-rule="evenodd" />
                    </svg>
                    <span wire:loading.remove wire:target="exportNonTunai">Export</span>
                    <span wire:loading wire:target="exportNonTunai">...</span>
                </button>
            </div>

            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-300 dark:bg-gray-800">
                            <th class="px-4 py-3">No.</th>
                            <th class="px-4 py-3">Nama Merchant</th>
                            <th class="px-4 py-3 text-center">Jumlah Transaksi</th>
                            <th class="px-4 py-3">Total Nilai</th>
                            <th class="px-4 py-3">Vendor</th>
                            <th class="px-4 py-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @php $no = 1; @endphp
                        @forelse ($non_tunais as $non_tunai)
                            <tr class="text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 text-sm">
                                    {{ $no++ }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <p class="text-sm font-semibold">
                                        <a href="{{ route('non_tunai.detail', ['merchant_id' => $non_tunai->merchant_id, 'start_date' => $start_date, 'finish_date' => $finish_date]) }}"
                                            class="hover:text-purple-600 dark:hover:text-purple-400">
                                            {{ $non_tunai->merchant_name }}
                                        </a>
                                    </p>
                                    <p class="text-xs italic text-gray-600 dark:text-gray-400">
                                        ID: {{ $non_tunai->merchant_id }}
                                    </p>
                                </td>
                                <td class="px-4 py-3 text-sm text-center font-semibold">
                                    {{ number_format($non_tunai->jumlah) }}
                                </td>
                                <td class="px-4 py-3 text-sm font-semibold">
                                    Rp. {{ number_format($non_tunai->total) }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ $non_tunai->info }}
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="flex items-center text-sm">
                                        <a href="{{ route('non_tunai.detail', ['merchant_id' => $non_tunai->merchant_id, 'start_date' => $start_date, 'finish_date' => $finish_date]) }}"
                                            class="flex items-center px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray"
                                            aria-label="View" title="Rincian Transaksi">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                <path fill-rule="evenodd"
                                                    d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada transaksi non-tunai pada periode dan filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="italic text-gray-700 dark:text-gray-200 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                            <td class="px-4 py-3 text-sm font-bold">#</td>
                            <td class="px-4 py-3 text-sm font-bold">Total</td>
                            <td class="px-4 py-3 text-sm font-bold text-center">
                                {{ number_format($non_tunais->sum('jumlah')) }}
                            </td>
                            <td class="px-4 py-3 text-sm font-bold">
                                Rp. {{ number_format($non_tunais->sum('total')) }}
                            </td>
                            <td colspan="2" class="px-4 py-3 text-sm font-bold"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mb-4">
            {{ $non_tunais->links() }}
        </div>
    </div>
</div>
