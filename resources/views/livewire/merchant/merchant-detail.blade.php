<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50">

        <!-- Modal Dialog -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" @keydown.escape="closeModal"
            class="w-full max-w-lg bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl overflow-hidden flex flex-col"
            role="dialog" id="modal">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-600 dark:text-purple-100 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.614A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.015a2.993 2.993 0 0 0 2.25 1.015c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.79-1.921A3 3 0 0 1 8.877 2h6.246a3 3 0 0 1 2.208.97l1.79 1.922a3.004 3.004 0 0 1-.62 4.719" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white leading-tight">
                            Detail Merchant QRIS
                        </h3>
                        <p class="text-[11px] text-gray-400">Informasi profil mitra transaksi</p>
                    </div>
                </div>
                <button type="button" @click="closeModal"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 dark:hover:text-gray-200 dark:hover:bg-gray-700 transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Content -->
            <div class="p-5 space-y-4">
                <div class="rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/60">
                        <span class="text-gray-500 dark:text-gray-400 font-medium">Nama Merchant</span>
                        <span class="font-bold text-gray-800 dark:text-white">{{ $this->merchant_name }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3">
                        <span class="text-gray-500 dark:text-gray-400 font-medium">ID Merchant</span>
                        <span class="font-mono text-gray-700 dark:text-gray-300">{{ $this->merchantId }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/60">
                        <span class="text-gray-500 dark:text-gray-400 font-medium">NMID</span>
                        <span class="font-mono text-gray-700 dark:text-gray-300">{{ $this->nmid }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3">
                        <span class="text-gray-500 dark:text-gray-400 font-medium">Vendor Mitra</span>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">
                            {{ $this->vendor }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/60">
                        <span class="text-gray-500 dark:text-gray-400 font-medium">Nomor Rekening</span>
                        <span class="font-mono font-semibold text-gray-700 dark:text-gray-200">{{ $this->no_rekening }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3">
                        <span class="text-gray-500 dark:text-gray-400 font-medium">Tanggal Terdaftar</span>
                        <span class="text-gray-700 dark:text-gray-300">{{ date('d M Y', strtotime($this->tgl_terdaftar)) }}</span>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/60">
                        <span class="text-gray-500 dark:text-gray-400 font-medium">Wilayah / Area</span>
                        <span class="text-gray-700 dark:text-gray-300">{{ $this->area }}</span>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-end px-5 py-3.5 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                <button type="button" @click="closeModal"
                    class="px-4 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
