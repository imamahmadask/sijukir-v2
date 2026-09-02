<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Penyedia Kanal Pembayaran Non-Tunai</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Data Merchant QRIS
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Kelola ID merchant QRIS, nomor rekening penampung, dan file QRIS.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <button @click="openModal" wire:click="createMerchant"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Merchant</span>
            </button>
        </div>
    </div>

    <!-- Alert Notifikasi -->
    @if (session()->has('message'))
        <div class="flex items-center gap-3 p-3.5 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-950/60 dark:border-emerald-800 dark:text-emerald-300">
            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- Form Injeksi File Merchant Masal (Clean Card Style) -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-5 shadow-xs">
        <div class="flex items-center gap-3 mb-3">
            <div class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Import / Inject Data Merchant</h3>
                <p class="text-xs text-slate-400">Dukung berkas Excel format <code class="text-blue-600">.xlsx</code>, <code class="text-blue-600">.xls</code>, atau <code class="text-blue-600">.csv</code></p>
            </div>
        </div>

        <form wire:submit.prevent="injectMerchant" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="relative flex-1 w-full">
                <input type="file" name="fileMerchant" wire:model="fileMerchant"
                    class="form-input text-xs file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300 cursor-pointer" />
                @error('fileMerchant')
                    <span class="text-[11px] text-rose-500 mt-1 block"> {{ $message }} </span>
                @enderror
            </div>

            <button type="submit"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs transition-colors cursor-pointer shrink-0">
                <svg wire:loading wire:target="injectMerchant" class="w-4 h-4 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Upload & Proses</span>
            </button>
        </form>

        <div wire:loading wire:target="injectMerchant" class="mt-2 text-xs font-medium text-blue-600 dark:text-blue-400">
            Sedang memproses inject data merchant, mohon tunggu sebentar...
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <!-- Search -->
            <div class="lg:col-span-6 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" name="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama merchant, ID merchant, no rekening..."
                    class="form-input !pl-10 text-xs" />
            </div>

            <!-- Filter Vendor -->
            <div class="lg:col-span-4">
                <select wire:model.live="filter" class="form-select text-xs">
                    <option value="">Semua Vendor / Bank</option>
                    <option value="QR PTEN">QREN (Telkom)</option>
                    <option value="BNTBS">Bank NTB Syariah</option>
                </select>
            </div>

            <!-- Per Page -->
            <div class="lg:col-span-2">
                <select wire:model.live="perPage" class="form-select text-xs">
                    <option value="50">50 Baris</option>
                    <option value="100">100 Baris</option>
                    <option value="500">500 Baris</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900 dark:text-white">Daftar Merchant Pembayaran Parkir</h3>
            <span class="text-xs text-slate-500 dark:text-slate-400 font-mono-num">Total: <b class="text-slate-900 dark:text-white">{{ $this->totalJumlah }}</b> Merchant</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/50 dark:bg-slate-800/40">
                        <th class="py-3 px-4">ID Merchant</th>
                        <th class="py-3 px-4">Nama Merchant</th>
                        <th class="py-3 px-4">No. Rekening</th>
                        <th class="py-3 px-4">Tgl Terdaftar</th>
                        <th class="py-3 px-4">Vendor</th>
                        <th class="py-3 px-4 text-center">QRIS</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @forelse ($merchants as $merchant)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="px-4 py-3 font-mono-num font-semibold text-slate-900 dark:text-white">
                                {{ $merchant->id }}
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-800 dark:text-slate-200">
                                {{ $merchant->merchant_name }}
                            </td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300 font-mono-num">
                                {{ $merchant->no_rekening ?: '-' }}
                            </td>
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300 font-mono-num whitespace-nowrap">
                                {{ date('d M Y', strtotime($merchant->tgl_terdaftar)) }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $merchant->vendor == 'QR PTEN' ? 'bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-800/50' }}">
                                    {{ $merchant->vendor }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if ($merchant->qris)
                                    <a href="{{ url('storage/' . $merchant->qris) }}" target="_blank"
                                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 19.375v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                        </svg>
                                        <span>Lihat QR</span>
                                    </a>
                                @else
                                    <span class="text-slate-400 dark:text-slate-500 text-[11px]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="inline-flex items-center gap-1">
                                    <button @click="openModal" wire:click="detailMerchant({{ $merchant->id }})"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:text-slate-400 dark:hover:text-blue-400 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                                        title="Detail Merchant">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </button>
                                    <button @click="openModal" wire:click="getMerchant({{ $merchant->id }})"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:text-slate-400 dark:hover:text-blue-400 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                                        title="Edit Merchant">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada data merchant yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/40 dark:bg-slate-900/40">
            {{ $merchants->links() }}
        </div>
    </div>

    <!-- Modals -->
    @if ($merchantUpdate)
        @livewire('merchant.edit-merchant')
    @elseif ($merchantDetail)
        @livewire('merchant.merchant-detail')
    @elseif ($merchantAdd)
        @livewire('merchant.create-merchant')
    @endif
</div>
