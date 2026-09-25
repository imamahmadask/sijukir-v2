<div class="space-y-6">
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                <span>Administrasi & Penertiban</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                Daftar SP & Klarifikasi
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Pengawasan surat peringatan (SP), surat panggilan, dan pencatatan klarifikasi kurang setor juru parkir.
            </p>
        </div>

        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
            <div class="flex items-center gap-2">
                <button @click="openModal" wire:click="createKlarifikasiPeringatan"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Peringatan Manual</span>
                </button>
            </div>
        @endif
    </div>

    <!-- Alert Notifikasi -->
    @if (session()->has('message'))
        <div
            class="flex items-center gap-3 p-3.5 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-800 dark:bg-emerald-950/60 dark:border-emerald-800 dark:text-emerald-300">
            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <!-- Executive Stat Cards (Dashboard Pattern) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total SP -->
        <div
            class="p-5 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total
                    Surat SP</span>
                <span
                    class="p-2 rounded-xl bg-blue-50 dark:bg-blue-950/50 text-blue-600 dark:text-blue-400 border border-blue-100 dark:border-blue-900/50">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span
                    class="text-2xl font-black tracking-tight text-slate-900 dark:text-white font-mono-num">{{ number_format($stats['total']) }}</span>
                <span class="text-xs text-slate-400 font-medium">Surat Diterbitkan</span>
            </div>
        </div>

        <!-- Belum Klarifikasi -->
        <div
            class="p-5 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Belum
                    Klarifikasi</span>
                <span
                    class="p-2 rounded-xl bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 border border-rose-100 dark:border-rose-900/50">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span
                    class="text-2xl font-black tracking-tight text-rose-600 dark:text-rose-400 font-mono-num">{{ number_format($stats['belum']) }}</span>
                <span class="text-xs text-rose-500 font-medium">Perlu Tindak Lanjut</span>
            </div>
        </div>

        <!-- Sudah Klarifikasi -->
        <div
            class="p-5 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Sudah
                    Klarifikasi</span>
                <span
                    class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900/50">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span
                    class="text-2xl font-black tracking-tight text-emerald-600 dark:text-emerald-400 font-mono-num">{{ number_format($stats['sudah']) }}</span>
                <span class="text-xs text-emerald-600 dark:text-emerald-400 font-medium">Terverifikasi</span>
            </div>
        </div>

        <!-- Kurang Setor -->
        <div
            class="p-5 bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total
                    Kurang Setor</span>
                <span
                    class="p-2 rounded-xl bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-900/50">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-1">
                <span class="text-xs font-semibold text-slate-400">Rp</span>
                <span
                    class="text-xl sm:text-2xl font-black tracking-tight text-slate-900 dark:text-white font-mono-num">{{ number_format($stats['kurang_setor']) }}</span>
            </div>
        </div>
    </div>

    <!-- Upload Inject Card -->
    @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-xs">
            <form wire:submit.prevent="injectPeringatan">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h4
                            class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                            </svg>
                            <span>Import / Inject Data Surat Peringatan</span>
                        </h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Unggah berkas rekap SP dalam format <span
                                class="font-mono text-slate-700 dark:text-slate-300">.xlsx, .csv, .xls</span>
                        </p>
                    </div>

                    <div class="w-full md:w-auto flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="relative flex-1 sm:w-80">
                            <input type="file" name="filePeringatan" wire:model="filePeringatan"
                                class="form-input text-xs file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/50 dark:file:text-blue-300 cursor-pointer" />
                        </div>
                        <button type="submit" wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 disabled:opacity-50 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer shrink-0">
                            <svg wire:loading wire:target="injectPeringatan" class="w-3.5 h-3.5 animate-spin"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            <span>Upload File</span>
                        </button>
                    </div>
                </div>

                @error('filePeringatan')
                    <span class="text-xs text-rose-500 mt-2 block"> {{ $message }} </span>
                @enderror

                <div wire:loading wire:target="injectPeringatan"
                    class="mt-2 text-xs font-medium text-blue-600 dark:text-blue-400">
                    Sedang memproses dan mengimpor data surat peringatan, mohon tunggu...
                </div>
            </form>
        </div>
    @endif

    <!-- Filter Bar Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl p-4 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div>
                <label
                    class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Tampilkan</label>
                <select name="perPage" wire:model.live="perPage" class="form-select text-xs">
                    <option value="25">25 Baris</option>
                    <option value="100">100 Baris</option>
                    <option value="500">500 Baris</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Tahun
                    SP</label>
                <select name="tahun_sp" wire:model.live="tahun_sp" class="form-select text-xs">
                    <option value="">Semua Tahun</option>
                    <option value="2022">2022</option>
                    <option value="2023">2023</option>
                    <option value="2024">2024</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Tipe
                    Surat</label>
                <select name="filterTipe" wire:model.live="filterTipe" class="form-select text-xs">
                    <option value="">Semua Tipe</option>
                    <option value="Surat Kurang Setor">Surat Kurang Setor</option>
                    <option value="SP 1">SP 1</option>
                    <option value="SP 2">SP 2</option>
                    <option value="Surat Panggilan">Surat Panggilan</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Korlap</label>
                <select name="filterKorlap" wire:model.live="filterKorlap" class="form-select text-xs">
                    <option value="">Semua Korlap</option>
                    @foreach ($korlaps as $korlap)
                        <option value="{{ $korlap->id . '' . $korlap->nama }}">{{ $korlap->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Status
                    Klarifikasi</label>
                <select wire:model.live="filterConfirmed" name="filterConfirmed" class="form-select text-xs">
                    <option value="">Semua Status</option>
                    <option value="1">Sudah Klarifikasi</option>
                    <option value="0">Belum Klarifikasi</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Cari
                    Data</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <input type="text" name="search" wire:model.live.debounce.300ms="search"
                        placeholder="No. SP / Jukir / Titik..." class="form-input pl-9 text-xs" />
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table Card -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Tipe / Nomor SP</th>
                        <th class="py-3.5 px-4">Nama Jukir & Merchant</th>
                        <th class="py-3.5 px-4">Lokasi & Titik Parkir</th>
                        <th class="py-3.5 px-4">Korlap</th>
                        <th class="py-3.5 px-4 text-right">Kurang Setor</th>
                        <th class="py-3.5 px-4 text-center">Klarifikasi</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                    @forelse ($peringatans as $peringatan)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3 px-4">
                                <span
                                    class="inline-flex items-center px-2 py-0.5 text-[11px] font-semibold rounded-md {{ str_contains($peringatan->tipe, 'SP') ? 'bg-amber-50 text-amber-700 border border-amber-200/60 dark:bg-amber-950/40 dark:border-amber-800/60 dark:text-amber-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                    {{ $peringatan->tipe }}
                                </span>
                                <p class="text-[11px] font-mono text-slate-500 dark:text-slate-400 mt-1">
                                    {{ $peringatan->no_sp }}
                                </p>
                            </td>

                            <td class="py-3 px-4">
                                <a href="{{ url('admin/jukir/' . $peringatan->jukir_id) }}" target="_blank"
                                    class="font-semibold text-blue-600 dark:text-blue-400 hover:underline block">
                                    {{ Str::limit($peringatan->nama_jukir, 22) }}
                                </a>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $peringatan->merchant_name ?? '-' }}
                                </p>
                            </td>

                            <td class="py-3 px-4">
                                <p class="font-semibold text-slate-900 dark:text-white">
                                    {{ Str::limit($peringatan->titik_parkir, 22) }}
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $peringatan->lokasi_parkir }}
                                </p>
                            </td>

                            <td class="py-3 px-4 text-slate-700 dark:text-slate-300">
                                {{ $peringatan->nama }}
                            </td>

                            <td
                                class="py-3 px-4 text-right font-mono-num font-semibold {{ $peringatan->is_confirmed ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                                @if ($peringatan->is_confirmed)
                                    Rp {{ number_format($peringatan->jml_kurang_setor, 0, ',', '.') }}
                                @else
                                    Rp {{ number_format($peringatan->kurang_setor, 0, ',', '.') }}
                                @endif
                            </td>

                            <td class="py-3 px-4 text-center">
                                @if ($peringatan->is_confirmed == 1)
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/60 rounded-lg dark:bg-emerald-950/40 dark:border-emerald-800/60 dark:text-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Sudah
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-rose-700 bg-rose-50 border border-rose-200/60 rounded-lg dark:bg-rose-950/40 dark:border-rose-800/60 dark:text-rose-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Belum
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if ($peringatan->is_confirmed)
                                        <a href="/admin/peringatan/{{ $peringatan->klarifikasi_id }}"
                                            class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-blue-50 dark:text-slate-400 dark:hover:text-blue-400 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
                                            title="Lihat Klarifikasi">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            </svg>
                                        </a>
                                    @else
                                        @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                                            <button @click="openModal"
                                                wire:click="createKlarifikasi({{ $peringatan->peringatan_id }})"
                                                class="p-1.5 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 dark:text-slate-400 dark:hover:text-emerald-400 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
                                                title="Input Klarifikasi">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.8" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                            </button>
                                        @endif
                                    @endif

                                    @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                                        <button @click="openModal"
                                            wire:click="deletePeringatan({{ $peringatan->peringatan_id }})"
                                            class="p-1.5 text-slate-500 hover:text-rose-600 hover:bg-rose-50 dark:text-slate-400 dark:hover:text-rose-400 dark:hover:bg-slate-800 rounded-lg transition-colors cursor-pointer"
                                            title="Hapus SP">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.8" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                Tidak ada data surat peringatan yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($peringatans->count() > 0)
                    <tfoot>
                        <tr
                            class="border-t border-slate-200/80 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/30 text-xs font-semibold text-slate-700 dark:text-slate-300">
                            <td colspan="4" class="py-3 px-4">
                                Total {{ $peringatans->count() }} Data pada Halaman Ini
                            </td>
                            <td class="py-3 px-4 text-right font-mono-num text-rose-600 dark:text-rose-400">
                                Rp {{ number_format($peringatans->sum('kurang_setor'), 0, ',', '.') }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <div class="p-4 border-t border-slate-100 dark:border-slate-800">
            {{ $peringatans->links() }}
        </div>
    </div>

    <!-- Modals -->
    @if ($klarifikasiAdd)
        @livewire('klarifikasi.create-klarifikasi')
    @elseif ($klarifikasiPeringatanAdd)
        @livewire('klarifikasi.create-klarifikasi-with-peringatan')
    @elseif ($peringatanDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0 bg-slate-900/60 backdrop-blur-xs">
            <!-- Modal Dialog -->
            <div @peringatan-deleted.window="closeModal" x-show="isModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                @keydown.escape="closeModal"
                class="w-full max-w-lg bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden"
                role="dialog" id="modal">
                <form wire:submit.prevent="destroy({{ $peringatan_id }})">
                    <div class="p-6">
                        <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400 mb-3">
                            <div
                                class="p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900 dark:text-white">
                                    Hapus Surat Peringatan
                                </h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Konfirmasi penghapusan berkas SP
                                </p>
                            </div>
                        </div>

                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">
                            Apakah Anda yakin ingin menghapus data surat peringatan juru parkir <strong
                                class="text-slate-900 dark:text-white font-semibold">"{{ $nama_jukir }}"</strong>?
                            Data yang dihapus tidak dapat dipulihkan.
                        </p>
                    </div>

                    <div
                        class="flex items-center justify-end gap-2.5 px-6 py-4 bg-slate-50/80 dark:bg-slate-900/80 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="closeModal"
                            class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-xl shadow-xs shadow-rose-500/20 transition-all cursor-pointer">
                            Ya, Hapus SP
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
