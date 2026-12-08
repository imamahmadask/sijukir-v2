<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Dokumentasi & Administrasi</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                Galeri Dokumentasi
            </h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                Dokumentasi foto kegiatan lapangan, sosialisasi, razia, pembagian atribut jukir, dan uji petik.
            </p>
        </div>

        @if (Gate::allows('manage-data'))
            <div class="flex items-center gap-2">
                <button wire:click="createGallery()" @click="openModal"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:shadow-outline-purple rounded-lg shadow-xs transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Galeri Baru</span>
                </button>
            </div>
        @endif
    </div>

    <!-- Alert Notifikasi -->
    <x-flash-message />

    <!-- Executive Stat Cards (Dashboard Pattern) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Total Kegiatan -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Total Dokumentasi</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-blue-100 dark:bg-blue-500 text-blue-500 dark:text-blue-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-gray-800 dark:text-white font-mono-num">{{ number_format($stats['total']) }}</span>
                <span class="text-[11px] sm:text-xs text-gray-400 font-medium">Kegiatan Tercatat</span>
            </div>
        </x-card>

        <!-- Total Foto Terarsip -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Total Foto Berkas</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-green-100 dark:bg-green-500 text-green-500 dark:text-green-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-emerald-600 dark:text-emerald-400 font-mono-num">{{ number_format($stats['foto_count']) }}</span>
                <span class="text-[11px] sm:text-xs text-emerald-600 dark:text-emerald-400 font-medium">Foto Terarsip</span>
            </div>
        </x-card>

        <!-- Ragam Kategori -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Ragam Kategori</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-500 dark:text-purple-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-purple-600 dark:text-purple-400 font-mono-num">{{ number_format($stats['kategori_count']) }}</span>
                <span class="text-[11px] sm:text-xs text-purple-600 dark:text-purple-400 font-medium">Jenis Kegiatan</span>
            </div>
        </x-card>

        <!-- Kegiatan Terkini -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Kegiatan Terkini</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-orange-100 dark:bg-orange-500 text-orange-500 dark:text-orange-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 9v7.5" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-base sm:text-lg font-black tracking-tight text-gray-800 dark:text-white font-mono">
                    {{ $stats['latest_date'] ? date('d M Y', strtotime($stats['latest_date'])) : '-' }}
                </span>
                <span class="text-[11px] sm:text-xs text-gray-400 font-medium">Update Terakhir</span>
            </div>
        </x-card>
    </div>

    <!-- Filter Bar Responsive Toolbar -->
    <x-card class="p-3 sm:p-4">
        <div class="grid grid-cols-2 sm:flex sm:flex-row sm:items-center gap-2.5 sm:gap-3">
            <!-- Search Kolom -->
            <div class="relative col-span-2 sm:flex-1 min-w-0">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" name="search" wire:model.live.debounce.300ms="search"
                    placeholder="Cari judul kegiatan, deskripsi..."
                    class="form-input !pl-10 text-xs w-full" />

                @if(!empty($search))
                    <button type="button" wire:click="$set('search', '')"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                @endif
            </div>

            <!-- Kategori Filter Dropdown -->
            <div class="w-full sm:w-52 sm:shrink-0">
                <select name="filterKategori" wire:model.live="filterKategori" class="form-select text-xs w-full">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Per Page Selector Dropdown -->
            <div class="w-full sm:w-28 sm:shrink-0">
                <select name="perPage" wire:model.live="perPage" class="form-select text-xs w-full">
                    <option value="10">10 Baris</option>
                    <option value="25">25 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="100">100 Baris</option>
                </select>
            </div>

            <!-- Reset Filter Button -->
            @if(!empty($search) || !empty($filterKategori))
                <button type="button" wire:click="resetFilter" title="Reset Filter"
                    class="col-span-2 sm:col-span-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:text-rose-600 dark:hover:text-rose-400 bg-gray-100 dark:bg-gray-700 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-lg transition-all cursor-pointer shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Reset</span>
                </button>
            @endif

            <!-- Ringkasan Info Total Album -->
            <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400 shrink-0 whitespace-nowrap pl-2 hidden md:block">
                Total: <span class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">{{ $galleries->total() }}</span> Kegiatan
            </div>
        </div>
    </x-card>

    <!-- Data Table Card -->
    <x-card class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Judul & Deskripsi Kegiatan</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Foto Dokumentasi</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                    @forelse ($galleries as $gallery)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-gray-800 dark:text-white">
                                    {{ Str::limit($gallery->judul, 60) }}
                                </p>
                                <p class="text-[11px] text-gray-400 mt-0.5 max-w-md line-clamp-2">
                                    {{ Str::limit($gallery->deskripsi, 90) }}
                                </p>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-medium rounded-lg bg-blue-50 text-blue-700 border border-blue-200/60 dark:bg-blue-950/40 dark:border-blue-800/60 dark:text-blue-300">
                                    {{ $gallery->kategori }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px] text-gray-600 dark:text-gray-300">
                                {{ date('d M Y', strtotime($gallery->tanggal)) }}
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="flex items-center -space-x-2 overflow-hidden">
                                    @if ($gallery->gambar)
                                        @foreach (array_slice($gallery->gambar, 0, 4) as $gambar)
                                            <img class="inline-block w-10 h-10 rounded-lg object-cover ring-2 ring-white dark:ring-gray-900 shadow-xs"
                                                src="/storage/{{ $gambar }}" alt="Foto Kegiatan" loading="lazy">
                                        @endforeach
                                        @if (count($gallery->gambar) > 4)
                                            <span class="flex items-center justify-center w-10 h-10 rounded-lg bg-gray-100 dark:bg-gray-700 text-[11px] font-bold text-gray-600 dark:text-gray-300 ring-2 ring-white dark:ring-gray-900">
                                                +{{ count($gallery->gambar) - 4 }}
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-[11px] text-gray-400 italic">Tanpa Foto</span>
                                    @endif
                                </div>
                            </td>

                            <td class="py-3.5 px-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if (Gate::allows('manage-data'))
                                        <button @click="openModal" wire:click="getGallery({{ $gallery->id }})"
                                            class="p-1.5 text-gray-500 hover:text-purple-600 hover:bg-purple-50 dark:text-gray-400 dark:hover:text-blue-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                                            title="Edit Galeri">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </button>

                                        <button @click="openModal" wire:click="deleteGallery({{ $gallery->id }})"
                                            class="p-1.5 text-gray-500 hover:text-rose-600 hover:bg-rose-50 dark:text-gray-400 dark:hover:text-rose-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                                            title="Hapus Galeri">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-gray-400">
                                Belum ada data galeri dokumentasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200 dark:border-gray-700">
            {{ $galleries->links() }}
        </div>
    </x-card>

    <!-- Modals -->
    @if ($galleryAdd)
        @livewire('gallery.create-gallery')
    @elseif($galleryUpdate)
        @livewire('gallery.edit-gallery')
    @elseif ($galleryDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0 bg-black/50">
            <!-- Modal Dialog -->
            <div @gallery-deleted.window="closeModal" x-show="isModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                @keydown.escape="closeModal"
                class="w-full max-w-lg bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
                role="dialog" id="modal">
                <form wire:submit.prevent="destroy({{ $galleryId }})">
                    <div class="p-6">
                        <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400 mb-3">
                            <div class="p-2.5 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-800 dark:text-white">
                                    Hapus Galeri Kegiatan
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Konfirmasi penghapusan album dokumentasi</p>
                            </div>
                        </div>

                        <p class="text-xs text-gray-600 dark:text-gray-300 mt-2 leading-relaxed">
                            Apakah Anda yakin ingin menghapus galeri kegiatan <strong class="text-gray-800 dark:text-white font-semibold">"{{ $judul }}"</strong>? Semua foto terkait akan dihapus secara permanen.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 px-6 py-4 bg-gray-50 dark:bg-gray-800/80 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" @click="closeModal"
                            class="px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-all cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-lg shadow-xs shadow-rose-500/20 transition-all cursor-pointer">
                            Ya, Hapus Galeri
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
