<div class="space-y-6">
    <!-- Header Page -->
    <x-page-header eyebrow="Administrasi & Sistem" title="Manajemen User"
        description="Pengelolaan akun pengguna, penetapan peran (role), dan hak akses sistem SIJUKIR.">
            <button wire:click="createUser()" @click="openModal"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:shadow-outline-purple rounded-lg shadow-xs transition-all cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah User Baru</span>
            </button>
    </x-page-header>

    <!-- Alert Notifikasi -->
    <x-flash-message />

    <!-- Executive Stat Cards (Dashboard Pattern) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Total Users -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Total Pengguna</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-blue-100 dark:bg-blue-500 text-blue-500 dark:text-blue-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-gray-800 dark:text-white font-mono-num">{{ number_format($stats['total']) }}</span>
                <span class="text-[11px] sm:text-xs text-gray-400 font-medium">Akun Terdaftar</span>
            </div>
        </x-card>

        <!-- Administrator -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Administrator</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-500 dark:text-purple-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-gray-800 dark:text-white font-mono-num">{{ number_format($stats['admin']) }}</span>
                <span class="text-[11px] sm:text-xs text-indigo-600 dark:text-indigo-400 font-medium">Hak Penuh</span>
            </div>
        </x-card>

        <!-- Staff User -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Staff Operasional</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-green-100 dark:bg-green-500 text-green-500 dark:text-green-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-gray-800 dark:text-white font-mono-num">{{ number_format($stats['user']) }}</span>
                <span class="text-[11px] sm:text-xs text-emerald-600 dark:text-emerald-400 font-medium">User Reguler</span>
            </div>
        </x-card>

        <!-- Korlap -->
        <x-card class="p-3.5 sm:p-5">
            <div class="flex items-center justify-between gap-1.5">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 leading-tight">Koordinator Lapangan</span>
                <span class="p-2 sm:p-2.5 rounded-full bg-orange-100 dark:bg-orange-500 text-orange-500 dark:text-orange-100 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                </span>
            </div>
            <div class="mt-2.5 sm:mt-3 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                <span class="text-xl sm:text-2xl font-black tracking-tight text-gray-800 dark:text-white font-mono-num">{{ number_format($stats['korlap']) }}</span>
                <span class="text-[11px] sm:text-xs text-amber-600 dark:text-amber-400 font-medium">Wilayah Lapangan</span>
            </div>
        </x-card>
    </div>

    <!-- Filter Bar Card -->
    <x-card class="p-3 sm:p-4">
        <div class="grid grid-cols-2 sm:flex sm:flex-row sm:items-center gap-2.5 sm:gap-3">
            <!-- Search Kolom -->
            <div class="relative col-span-2 sm:flex-1 min-w-0">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Cari nama atau email pengguna..."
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

            <!-- Role Filter Dropdown -->
            <div class="w-full sm:w-52 sm:shrink-0">
                <select wire:model.live="filterRole" class="form-select text-xs w-full">
                    <option value="">Semua Hak Akses</option>
                    <option value="admin">Administrator</option>
                    <option value="user">Staff Operasional (User)</option>
                    <option value="korlap">Koordinator Lapangan</option>
                </select>
            </div>

            <!-- Per Page Selector Dropdown -->
            <div class="w-full sm:w-28 sm:shrink-0">
                <select wire:model.live="perPage" class="form-select text-xs w-full">
                    <option value="10">10 Baris</option>
                    <option value="25">25 Baris</option>
                    <option value="50">50 Baris</option>
                    <option value="100">100 Baris</option>
                </select>
            </div>

            <!-- Reset Filter Button -->
            @if(!empty($search) || !empty($filterRole))
                <button type="button" wire:click="resetFilter" title="Reset Filter"
                    class="col-span-2 sm:col-span-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold text-gray-600 dark:text-gray-300 hover:text-rose-600 dark:hover:text-rose-400 bg-gray-100 dark:bg-gray-700 hover:bg-rose-50 dark:hover:bg-rose-950/30 rounded-lg transition-all cursor-pointer shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Reset</span>
                </button>
            @endif

            <!-- Info Total Akun -->
            <div class="text-[11px] font-medium text-gray-500 dark:text-gray-400 shrink-0 whitespace-nowrap pl-2 hidden md:block">
                Total: <span class="font-bold text-blue-600 dark:text-blue-400 font-mono-num">{{ $users->total() }}</span> Akun
            </div>
        </div>
    </x-card>

    <!-- Data Table Card -->
    <x-card class="overflow-hidden">
        <div class="p-3.5 sm:p-4 border-b border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-between gap-2 bg-gray-50 dark:bg-gray-800">
            <div class="flex items-center gap-2">
                <div class="p-1.5 rounded-lg bg-blue-50 dark:bg-blue-950/50 border border-blue-200/60 dark:border-blue-800/60 text-blue-600 dark:text-blue-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
                <h3 class="text-xs font-bold text-gray-800 dark:text-white uppercase tracking-wider">
                    Daftar Pengguna Sistem
                </h3>
            </div>
            <span class="px-2.5 py-1 text-[11px] font-semibold text-gray-600 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600/80 rounded-lg font-mono-num shadow-2xs">
                Total: {{ $users->total() }} Pengguna
            </span>
        </div>

        <!-- Tampilan Mobile: Card List (< md) -->
        <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($users as $user)
                <div class="p-3.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="relative w-9 h-9 rounded-full overflow-hidden shrink-0 border border-gray-200 dark:border-gray-600">
                            <img class="object-cover w-full h-full"
                                src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" loading="lazy" />
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-gray-800 dark:text-white truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 font-mono truncate">{{ $user->email }}</p>
                            <div class="mt-1">
                                @if ($user->role == 'admin')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold text-blue-700 bg-blue-50 border border-blue-200/60 rounded-md dark:bg-blue-950/40 dark:border-blue-800/60 dark:text-blue-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Administrator
                                    </span>
                                @elseif ($user->role == 'user')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/60 rounded-md dark:bg-emerald-950/40 dark:border-emerald-800/60 dark:text-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Staff User
                                    </span>
                                @elseif ($user->role == 'korlap')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[10px] font-semibold text-amber-700 bg-amber-50 border border-amber-200/60 rounded-md dark:bg-amber-950/40 dark:border-amber-800/60 dark:text-amber-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Koordinator Lapangan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium text-gray-600 bg-gray-100 rounded-md dark:bg-gray-700 dark:text-gray-400">
                                        {{ $user->role }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <button @click="openModal" wire:click="getUsers({{ $user->id }})"
                            class="p-2 text-gray-500 hover:text-blue-600 hover:bg-blue-50 dark:text-gray-400 dark:hover:text-blue-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                            title="Edit User">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        <button @click="openModal" wire:click="resetPasswordForm({{ $user->id }})"
                            class="p-2 text-gray-500 hover:text-amber-600 hover:bg-amber-50 dark:text-gray-400 dark:hover:text-amber-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                            title="Reset Password">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </button>
                        @if ((int) $user->id !== (int) auth()->id())
                            <button @click="openModal" wire:click="deleteUser({{ $user->id }})"
                                class="p-2 text-gray-500 hover:text-rose-600 hover:bg-rose-50 dark:text-gray-400 dark:hover:text-rose-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                                title="Hapus User">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-gray-400">
                    Belum ada data pengguna yang sesuai pencarian / filter.
                </div>
            @endforelse
        </div>

        <!-- Tampilan Desktop: Tabel Lengkap (>= md) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Nama Pengguna</th>
                        <th class="py-3.5 px-4">Email</th>
                        <th class="py-3.5 px-4 text-center">Role / Hak Akses</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="relative w-8 h-8 rounded-full overflow-hidden shrink-0 border border-gray-200 dark:border-gray-600">
                                        <img class="object-cover w-full h-full"
                                            src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" loading="lazy" />
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 dark:text-white">{{ $user->name }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3 px-4 text-gray-600 dark:text-gray-300 font-mono text-[11px]">
                                {{ $user->email }}
                            </td>

                            <td class="py-3 px-4 text-center">
                                @if ($user->role == 'admin')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-blue-700 bg-blue-50 border border-blue-200/60 rounded-lg dark:bg-blue-950/40 dark:border-blue-800/60 dark:text-blue-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Administrator
                                    </span>
                                @elseif ($user->role == 'user')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200/60 rounded-lg dark:bg-emerald-950/40 dark:border-emerald-800/60 dark:text-emerald-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Staff User
                                    </span>
                                @elseif ($user->role == 'korlap')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold text-amber-700 bg-amber-50 border border-amber-200/60 rounded-lg dark:bg-amber-950/40 dark:border-amber-800/60 dark:text-amber-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Koordinator Lapangan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-medium text-gray-600 bg-gray-100 rounded-lg dark:bg-gray-700 dark:text-gray-400">
                                        {{ $user->role }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-1.5">
                                    <button @click="openModal" wire:click="getUsers({{ $user->id }})"
                                        class="p-1.5 text-gray-500 hover:text-blue-600 hover:bg-blue-50 dark:text-gray-400 dark:hover:text-blue-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                                        title="Edit User">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>
                                    <button @click="openModal" wire:click="resetPasswordForm({{ $user->id }})"
                                        class="p-1.5 text-gray-500 hover:text-amber-600 hover:bg-amber-50 dark:text-gray-400 dark:hover:text-amber-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                                        title="Reset Password">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                        </svg>
                                    </button>
                                    @if ((int) $user->id !== (int) auth()->id())
                                        <button @click="openModal" wire:click="deleteUser({{ $user->id }})"
                                            class="p-1.5 text-gray-500 hover:text-rose-600 hover:bg-rose-50 dark:text-gray-400 dark:hover:text-rose-400 dark:hover:bg-gray-700 rounded-lg transition-colors cursor-pointer"
                                            title="Hapus User">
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
                            <td colspan="4" class="py-8 text-center text-gray-400">
                                Belum ada data pengguna yang sesuai pencarian / filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
                {{ $users->links() }}
            </div>
        @endif
    </x-card>

    <!-- Modals -->
    @if ($userUpdate && $editUserId)
        @livewire('users.edit-users', ['userId' => $editUserId], key('edit-user-'.$editUserId.'-'.$editUserNonce))
    @elseif ($userCreate)
        @livewire('users.create-users')
    @elseif ($userPasswordModal && $passwordUserId)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0 bg-black/50">
            <div @user-password-updated.window="closeModal" x-show="isModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                @keydown.escape.window="$wire.closePasswordModal(); closeModal()"
                x-data="{ showNew: false, showConfirm: false }"
                class="w-full max-w-lg bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
                role="dialog" aria-modal="true" id="modal-reset-password">
                <form wire:submit.prevent="updateUserPassword">
                    <div class="p-6">
                        <div class="flex items-center justify-between pb-4 mb-4 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-2.5">
                                <div class="p-2 rounded-lg bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800 text-amber-600 dark:text-amber-400">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">Reset Password User</h3>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $passwordUserName }} ({{ $passwordUserEmail }})</p>
                                </div>
                            </div>
                            <button type="button" wire:click="closePasswordModal" @click="closeModal"
                                class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="newPassword" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                    Password Baru
                                </label>
                                <div class="relative">
                                    <input id="newPassword" wire:model="newPassword" :type="showNew ? 'text' : 'password'"
                                        placeholder="Minimal 8 karakter" autocomplete="new-password"
                                        class="form-input text-xs pr-10" />
                                    <button type="button" @click="showNew = !showNew"
                                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer"
                                        :aria-label="showNew ? 'Sembunyikan password' : 'Tampilkan password'">
                                        <svg x-show="!showNew" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        <svg x-show="showNew" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                        </svg>
                                    </button>
                                </div>
                                @error('newPassword')
                                    <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label for="newPasswordConfirmation" class="block text-xs font-semibold text-gray-700 dark:text-gray-300 mb-1.5">
                                    Konfirmasi Password Baru
                                </label>
                                <div class="relative">
                                    <input id="newPasswordConfirmation" wire:model="newPasswordConfirmation" :type="showConfirm ? 'text' : 'password'"
                                        placeholder="Ulangi password baru" autocomplete="new-password"
                                        class="form-input text-xs pr-10" />
                                    <button type="button" @click="showConfirm = !showConfirm"
                                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer"
                                        :aria-label="showConfirm ? 'Sembunyikan konfirmasi password' : 'Tampilkan konfirmasi password'">
                                        <svg x-show="!showConfirm" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                        </svg>
                                    </button>
                                </div>
                                @error('newPasswordConfirmation')
                                    <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 px-6 py-4 bg-gray-50 dark:bg-gray-800/80 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" wire:click="closePasswordModal" @click="closeModal"
                            class="px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-all cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="updateUserPassword"
                            class="px-4 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 active:bg-amber-800 rounded-lg shadow-xs transition-all cursor-pointer disabled:opacity-60">
                            Simpan Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @elseif ($userDelete)
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4 sm:p-0 bg-black/50">
            <!-- Modal Dialog -->
            <div @user-deleted.window="closeModal" x-show="isModalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                @keydown.escape.window="$wire.closeDeleteModal(); closeModal()"
                class="w-full max-w-lg bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 overflow-hidden"
                role="dialog" id="modal">
                <form wire:submit.prevent="destroy">
                    <div class="p-6">
                        <div class="flex items-center gap-3 text-rose-600 dark:text-rose-400 mb-3">
                            <div class="p-2.5 rounded-lg bg-rose-50 dark:bg-rose-950/50 border border-rose-200 dark:border-rose-800">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-800 dark:text-white">
                                    Hapus Pengguna
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Konfirmasi tindakan penghapusan data</p>
                            </div>
                        </div>

                        <p class="text-xs text-gray-600 dark:text-gray-300 mt-2 leading-relaxed">
                            Apakah Anda yakin ingin menghapus akun user <strong class="text-gray-800 dark:text-white font-semibold">"{{ $user_name }}"</strong>? Tindakan ini permanen dan tidak dapat dibatalkan.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 px-6 py-4 bg-gray-50 dark:bg-gray-800/80 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" wire:click="closeDeleteModal" @click="closeModal"
                            class="px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-all cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="destroy"
                            class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-lg shadow-xs shadow-rose-500/20 transition-all cursor-pointer disabled:opacity-60">
                            Ya, Hapus Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
