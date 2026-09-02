<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Basis Data Titik Parkir</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Titik Lokasi Parkir
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Kelola titik parkir resmi, pemetaan wilayah, koordinator lapangan, dan status kepatuhan.
            </p>
        </div>

        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
            <div class="flex items-center gap-2">
                <button wire:click="createLokasi()" @click="openModal"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Titik Baru</span>
                </button>
            </div>
        @endif
    </div>

    <!-- Alert Notifikasi Flash Message -->
    @if (session()->has('message'))
        <div class="flex items-center gap-3 p-3.5 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-950/60 dark:border-emerald-800 dark:text-emerald-300">
            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- Alert Titik Tanpa Jukir -->
    @if ($count['isNoJukir'] > 0)
        <div class="flex items-center justify-between p-3.5 rounded-xl text-xs font-medium bg-amber-50 border border-amber-200 text-amber-900 dark:bg-amber-950/60 dark:border-amber-800/80 dark:text-amber-300">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
                <span>Terdapat <b>{{ $count['isNoJukir'] }}</b> titik parkir aktif yang belum memiliki juru parkir penanggung jawab.</span>
            </div>
            <button wire:click="$set('filter', '0')" class="underline font-bold text-amber-800 dark:text-amber-200 hover:text-amber-950">
                Filter Titik Kosong
            </button>
        </div>
    @endif

    <!-- 5 Kartu Metrik Ringkas Titik Lokasi -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <!-- Total Titik -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block">Total Titik</span>
            <div class="mt-1 text-xl font-bold text-slate-900 dark:text-white font-mono-num">{{ $count['total'] }}</div>
            <span class="text-[10px] text-blue-600 dark:text-blue-400 font-medium">Terdata di sistem</span>
        </div>

        <!-- TKP -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block">TKP (Khusus)</span>
            <div class="mt-1 text-xl font-bold text-slate-900 dark:text-white font-mono-num">{{ $count['tkp'] }}</div>
            <span class="text-[10px] text-slate-500 dark:text-slate-400 font-medium">Tempat khusus</span>
        </div>

        <!-- TJU -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block">TJU (Jalan Umum)</span>
            <div class="mt-1 text-xl font-bold text-slate-900 dark:text-white font-mono-num">{{ $count['tju'] }}</div>
            <span class="text-[10px] text-slate-500 dark:text-slate-400 font-medium">Tepi jalan umum</span>
        </div>

        <!-- Active -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block">Status Aktif</span>
            <div class="mt-1 text-xl font-bold text-emerald-600 dark:text-emerald-400 font-mono-num">{{ $count['active'] }}</div>
            <span class="text-[10px] text-emerald-600 dark:text-emerald-400 font-medium">Beroperasi</span>
        </div>

        <!-- Non-Active -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
            <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block">Non-Aktif</span>
            <div class="mt-1 text-xl font-bold text-rose-600 dark:text-rose-400 font-mono-num">{{ $count['non_active'] }}</div>
            <span class="text-[10px] text-rose-600 dark:text-rose-400 font-medium">Ditutup/Peralihan</span>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
            <!-- Search Input -->
            <div class="lg:col-span-4 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari titik lokasi, nama jalan..."
                    class="form-input !pl-10 text-xs" />
            </div>

            <!-- Filter Area -->
            <div class="lg:col-span-2">
                <select wire:model.live="byArea" class="form-select text-xs">
                    <option value="">Semua Kecamatan</option>
                    @foreach ($areas as $area)
                        <option value="{{ $area->id }}">{{ $area->Kecamatan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Korlap -->
            <div class="lg:col-span-2">
                <select wire:model.live="byKorlap" class="form-select text-xs">
                    <option value="">Semua Korlap</option>
                    @foreach ($korlaps as $korlap)
                        <option value="{{ $korlap->nama }}">{{ $korlap->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Kategori/Status Jukir -->
            <div class="lg:col-span-2">
                <select wire:model.live="filter" class="form-select text-xs">
                    <option value="">Semua Kategori</option>
                    <option value="Tunai">Tunai</option>
                    <option value="Non-Tunai">Non-Tunai</option>
                    <option value="TKP">TKP</option>
                    <option value="TJU">TJU</option>
                    <option value="1">Ada Jukir</option>
                    <option value="0">Tanpa Jukir</option>
                </select>
            </div>

            <!-- Status Aktif / Non-Aktif -->
            <div class="lg:col-span-1">
                <select wire:model.live="is_active" class="form-select text-xs">
                    <option value="">Status</option>
                    <option value="1">Aktif</option>
                    <option value="0">Non-Aktif</option>
                </select>
            </div>

            <!-- Per Page -->
            <div class="lg:col-span-1">
                <select wire:model.live="perPage" class="form-select text-xs">
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Daftar Titik Lokasi Parkir</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Menampilkan data titik parkir terdaftar dan personel yang bertugas.</p>
            </div>
            <div class="text-xs text-slate-500 dark:text-slate-400">
                Total: <span class="font-semibold text-slate-800 dark:text-slate-200 font-mono-num">{{ $lokasis->total() }}</span> Titik
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-600 dark:text-slate-300 font-semibold uppercase tracking-wider bg-slate-50/50 dark:bg-slate-800/40">
                        <th class="py-3 px-4">Titik Lokasi</th>
                        <th class="py-3 px-4">Wilayah</th>
                        <th class="py-3 px-3">Jenis</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-4">Korlap</th>
                        <th class="py-3 px-3 text-center">Jukir</th>
                        <th class="py-3 px-3 text-center">Status</th>
                        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                            <th class="py-3 px-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @forelse ($lokasis as $lokasi)
                        <tr class="hover:bg-blue-50/20 dark:hover:bg-slate-800/40 transition-colors">
                            <!-- Titik & Alamat -->
                            <td class="px-4 py-3">
                                <a href="{{ url('/admin/lokasi/' . $lokasi->id) }}"
                                    class="font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">
                                    {{ $lokasi->titik_parkir }}
                                </a>
                                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5 max-w-sm truncate">
                                    {{ $lokasi->lokasi_parkir }}
                                </p>
                            </td>

                            <!-- Wilayah -->
                            <td class="px-4 py-3">
                                <span class="font-semibold text-slate-800 dark:text-slate-200 block">{{ $lokasi->area->Kecamatan ?? '-' }}</span>
                                <span class="text-[10px] text-slate-500 dark:text-slate-400 block">{{ $lokasi->kelurahan->kelurahan ?? '-' }}</span>
                            </td>

                            <!-- Jenis & Kategori -->
                            <td class="px-3 py-3 text-slate-700 dark:text-slate-300">
                                {{ $lokasi->jenis_lokasi }}
                            </td>
                            <td class="px-3 py-3">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $lokasi->kategori == 'TKP' ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/70 dark:text-amber-300 border border-amber-200/50 dark:border-amber-800/50' : 'bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50' }}">
                                    {{ $lokasi->kategori }}
                                </span>
                            </td>

                            <!-- Korlap -->
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-300 font-medium">
                                {{ $lokasi->korlap->nama ?? '-' }}
                            </td>

                            <!-- Jukir Count -->
                            <td class="px-3 py-3 text-center font-mono-num">
                                @if ($lokasi->is_jukir == 1 && $lokasi->jukir->count() > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50">
                                        {{ $lokasi->jukir->count() }} Jukir
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-rose-50 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300 border border-rose-200/50 dark:border-rose-800/50">
                                        Kosong
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-3 py-3 text-center">
                                @if ($lokasi->is_active == '1')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200/50 dark:border-emerald-800/50">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border border-slate-200/50 dark:border-slate-700/50">
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>

                            <!-- Action Buttons -->
                            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                                <td class="px-4 py-3 text-center">
                                    <div class="inline-flex items-center gap-1">
                                        <button @click="openModal" wire:click="getLokasi({{ $lokasi->id }})"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:text-slate-400 dark:hover:text-blue-400 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                                            title="Edit Titik">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </button>
                                        <button @click="openModal" wire:click="deleteLokasi({{ $lokasi->id }})"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:text-slate-400 dark:hover:text-rose-400 dark:hover:bg-slate-800 transition-colors cursor-pointer"
                                            title="Hapus Titik">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="w-8 h-8 text-slate-300 dark:text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                    <span>Tidak ada data lokasi yang sesuai dengan filter.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="px-4 py-3 border-t border-slate-100 dark:border-slate-800 bg-slate-50/40 dark:bg-slate-900/40">
            {{ $lokasis->links() }}
        </div>
    </div>

    <!-- Modals (Create, Edit & Delete) -->
    @if ($lokasiCreate)
        @livewire('lokasi.create-lokasi')
    @elseif ($lokasiUpdate)
        @livewire('lokasi.edit-lokasi')
    @elseif ($lokasiDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
            <div @lokasi-deleted.window="closeModal" x-show="isModalOpen"
                @click.away="closeModal" @keydown.escape="closeModal"
                class="w-full max-w-md p-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xl"
                role="dialog" id="modal">
                <form wire:submit.prevent="destroy({{ $lokasiId }})">
                    <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400 mb-3">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 dark:bg-rose-950/60 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white">Konfirmasi Hapus</h3>
                            <p class="text-xs text-slate-400">Tindakan ini permanen</p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed mb-6">
                        Apakah Anda yakin ingin menghapus titik parkir <span class="font-semibold text-slate-900 dark:text-white">"{{ $titik_parkir }}"</span>? Seluruh data yang terkait akan terhapus dari sistem.
                    </p>
                    <div class="flex items-center justify-end gap-2">
                        <button type="button" @click="closeModal"
                            class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-xs transition-colors">
                            Hapus Titik
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
