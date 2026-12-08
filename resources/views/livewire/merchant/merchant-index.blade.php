<div>
    <div class="w-full min-w-0">
        <h2 class="mb-5 text-xl font-semibold text-gray-700 dark:text-gray-200">
            Data Merchant QRIS
        </h2>

        <!-- Alert Notifikasi -->
        <x-flash-message />

        <!-- Form Injeksi File Merchant -->
        <form wire:submit.prevent="injectMerchant">
            <div class="px-4 py-3 mb-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                <label class="block text-sm">
                    <span class="font-semibold text-gray-700 dark:text-gray-200">
                        Inject File Merchant <i class="text-xs font-light text-gray-500 dark:text-gray-400">(.xlsx .csv .xls)</i>
                    </span>
                    <div class="flex flex-col sm:flex-row gap-2 mt-1.5">
                        <input type="file" name="fileMerchant" wire:model="fileMerchant"
                            class="block w-full text-sm text-gray-700 dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray form-input file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-purple-50 file:text-purple-700 dark:file:bg-purple-900/50 dark:file:text-purple-200 cursor-pointer" />
                        <button type="submit"
                            class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple shrink-0 cursor-pointer">
                            <svg wire:loading wire:target="injectMerchant"
                                class="w-4 h-4 mr-2 text-white animate-spin"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            <span>Upload</span>
                        </button>
                    </div>
                </label>
                @error('fileMerchant')
                    <span class="text-xs italic text-red-500 mt-1 block"> {{ $message }} </span>
                @enderror

                <div wire:loading wire:target="injectMerchant"
                    class="mt-2 text-xs italic font-medium text-purple-700 dark:text-purple-400">
                    Sedang proses inject, jangan berpindah halaman . . .
                </div>
            </div>
        </form>

        <div class="my-3">
            <button @click="openModal" wire:click="createMerchant"
                class="inline-flex items-center justify-between px-4 py-2 text-sm font-semibold leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple cursor-pointer">
                <svg class="w-5 h-5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                <span>Tambah Merchant</span>
            </button>
        </div>

        <div class="w-full p-3 mb-3 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div class="w-full sm:w-28">
                    <select name="perPage" wire:model.live="perPage"
                        class="block w-full text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="500">500</option>
                        <option value="1000">1000</option>
                    </select>
                </div>
                <div class="flex flex-col sm:flex-row items-center gap-2">
                    <div class="w-full sm:w-44">
                        <select wire:model.live="filter" name="filter"
                            class="block w-full text-sm dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                            <option value="">Filter by</option>
                            <option value="QR PTEN">QREN</option>
                            <option value="BNTBS">BNTBS</option>
                        </select>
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
        </div>

        <div class="w-full mb-4 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-300 dark:bg-gray-800">
                            <th class="px-4 py-3">ID Merchant</th>
                            <th class="px-4 py-3">Merchant Name</th>
                            <th class="px-4 py-3">No. Rekening</th>
                            <th class="px-4 py-3">Tgl Terdaftar</th>
                            <th class="px-4 py-3">Vendor</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($merchants as $merchant)
                            <tr class="text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 text-sm font-mono font-semibold">
                                    {{ $merchant->id }}
                                </td>
                                <td class="px-4 py-3 text-sm font-medium">
                                    {{ $merchant->merchant_name }}
                                </td>
                                <td class="px-4 py-3 text-sm font-mono">
                                    {{ $merchant->no_rekening ?: '-' }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    {{ date('d-m-Y', strtotime($merchant->tgl_terdaftar)) }}
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $merchant->vendor == 'QR PTEN' ? 'text-blue-700 bg-blue-100 dark:text-blue-100 dark:bg-blue-700' : 'text-green-700 bg-green-100 dark:text-green-100 dark:bg-green-700' }}">
                                        {{ $merchant->vendor }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center space-x-1 text-sm">
                                        @if ($merchant->qris)
                                            <a href="{{ url('storage/' . $merchant->qris) }}" target="_blank"
                                                class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray"
                                                aria-label="View QRIS" title="Lihat QRIS">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" />
                                                </svg>
                                            </a>
                                        @else
                                            <span class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-gray-400 rounded-lg" title="QRIS belum diunggah">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                </svg>
                                            </span>
                                        @endif
                                        <button @click="openModal" wire:click="detailMerchant({{ $merchant->id }})"
                                            class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                            aria-label="Detail Merchant" title="Detail Merchant">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                                viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                <path fill-rule="evenodd"
                                                    d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                        <button @click="openModal" wire:click="getMerchant({{ $merchant->id }})"
                                            class="flex items-center justify-between px-2 py-2 text-sm font-medium leading-5 text-purple-600 rounded-lg dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-gray cursor-pointer"
                                            aria-label="Edit Merchant" title="Edit Merchant">
                                            <svg class="w-5 h-5" aria-hidden="true" fill="currentColor"
                                                viewBox="0 0 20 20">
                                                <path
                                                    d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada data merchant yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="italic font-bold text-gray-700 dark:text-gray-200 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                            <td class="px-4 py-3 text-sm">Total</td>
                            <td colspan="5" class="px-4 py-3 text-sm">{{ $this->totalJumlah }} (Merchant)</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mb-4">
            {{ $merchants->links() }}
        </div>
    </div>

    <!-- Modals -->
    @if ($merchantUpdate)
        @livewire('merchant.edit-merchant', ['merchantId' => $editMerchantId], key('edit-merchant-' . $editMerchantId . '-' . $editMerchantNonce))
    @elseif ($merchantDetail)
        @livewire('merchant.merchant-detail', ['merchantId' => $detailMerchantId], key('detail-merchant-' . $detailMerchantId . '-' . $detailMerchantNonce))
    @elseif ($merchantAdd)
        @livewire('merchant.create-merchant')
    @endif
</div>
