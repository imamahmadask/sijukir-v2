<div class="py-4 text-gray-500 dark:text-gray-400">
    <a class="ml-6 text-lg font-bold text-gray-800 dark:text-gray-200" href="{{ url('/') }}" target="_blank">
        {{ config('app.name', 'SIJUKIR') }}
    </a>

    <ul class="mt-6">
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="ml-4">{{ __('Dashboard') }}</span>
        </x-sidebar-link>

        <x-sidebar-link :href="route('notifikasi')" :active="request()->routeIs('notifikasi')">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
            </svg>
            <span class="ml-4">{{ __('Notifikasi') }}</span>
        </x-sidebar-link>

        <li class="relative px-6 py-3">
            @if (request()->routeIs('analisa.*'))
                <span class="absolute inset-y-0 left-0 w-1 bg-purple-600 rounded-tr-lg rounded-br-lg" aria-hidden="true"></span>
            @endif
            <button type="button"
                class="inline-flex items-center justify-between w-full text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 cursor-pointer {{ request()->routeIs('analisa.*') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                @click="togglePagesMenu" aria-haspopup="true">
                <span class="inline-flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                    <span class="ml-4">Analisa</span>
                </span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': isPagesMenuOpen }" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd"></path>
                </svg>
            </button>
            <ul x-show="isPagesMenuOpen" x-cloak
                x-transition:enter="transition-all ease-in-out duration-200"
                x-transition:enter-start="opacity-25 max-h-0"
                x-transition:enter-end="opacity-100 max-h-screen"
                x-transition:leave="transition-all ease-in-out duration-150"
                x-transition:leave-start="opacity-100 max-h-screen"
                x-transition:leave-end="opacity-0 max-h-0"
                class="p-2 mt-2 space-y-2 overflow-hidden text-sm font-medium text-gray-500 rounded-md shadow-inner bg-gray-50 dark:text-gray-400 dark:bg-gray-900"
                aria-label="submenu">
                <x-sidebar-sublink :href="route('analisa.jukir')" :active="request()->routeIs('analisa.jukir')">
                    {{ __('Analisa Jukir') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.harian')" :active="request()->routeIs('analisa.harian')">
                    {{ __('Analisa Harian') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.minggu')" :active="request()->routeIs('analisa.minggu')">
                    {{ __('Analisa Mingguan') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.bulan')" :active="request()->routeIs('analisa.bulan')">
                    {{ __('Analisa Bulanan') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.tahun')" :active="request()->routeIs('analisa.tahun')">
                    {{ __('Analisa Tahunan') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.potensi')" :active="request()->routeIs('analisa.potensi')">
                    {{ __('Analisa Potensi') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.titik')" :active="request()->routeIs('analisa.titik')">
                    {{ __('Analisa Titik') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.kategori')" :active="request()->routeIs('analisa.kategori')">
                    {{ __('Analisa Kategori') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.historis')" :active="request()->routeIs('analisa.historis*')">
                    {{ __('Analisa Historis') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.total-jukir')" :active="request()->routeIs('analisa.total-jukir') || request()->routeIs('analisa.skor')">
                    {{ __('Analisa Total Jukir') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.qris')" :active="request()->routeIs('analisa.qris*')">
                    {{ __('Analisa QRIS') }}
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.anomali')" :active="request()->routeIs('analisa.anomali')">
                    <span class="inline-flex items-center justify-between w-full pr-1">
                        <span>{{ __('Deteksi Anomali') }}</span>
                        <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                    </span>
                </x-sidebar-sublink>
                <x-sidebar-sublink :href="route('analisa.peta')" :active="request()->routeIs('analisa.peta')">
                    {{ __('Peta GIS Analisa') }}
                </x-sidebar-sublink>
            </ul>
        </li>

        <x-sidebar-link :href="route('lokasi.index')" :active="request()->routeIs('lokasi.*')">
            <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round"
                stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span class="ml-4">{{ __('Lokasi') }}</span>
        </x-sidebar-link>

        <x-sidebar-link :href="route('jukir.index')" :active="request()->routeIs('jukir.*')">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="ml-4">{{ __('Jukir') }}</span>
        </x-sidebar-link>

        <x-sidebar-link :href="route('tunai')" :active="request()->routeIs('tunai')">
            <svg class="w-5 h-5 shrink-0" aria-hidden="true" fill="none" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                </path>
            </svg>
            <span class="ml-4">{{ __('Tunai') }}</span>
        </x-sidebar-link>

        <x-sidebar-link :href="route('non_tunai.index')" :active="request()->routeIs('non_tunai.*')">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                </path>
            </svg>
            <span class="ml-4">{{ __('Non-Tunai') }}</span>
        </x-sidebar-link>

        @if (Gate::allows('manage-data'))
            <x-sidebar-link :href="route('berlangganan')" :active="request()->routeIs('berlangganan')">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                </svg>
                <span class="ml-4">{{ __('Berlangganan') }}</span>
            </x-sidebar-link>

            <x-sidebar-link :href="route('insidentil.index')" :active="request()->routeIs('insidentil.*')">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-5 h-5 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
                <span class="ml-4">{{ __('Insidentil') }}</span>
            </x-sidebar-link>

            <x-sidebar-link :href="route('merchant')" :active="request()->routeIs('merchant')">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span class="ml-4">{{ __('Merchant') }}</span>
            </x-sidebar-link>
        @endif

        <x-sidebar-link :href="route('pajak-parkir.index')" :active="request()->routeIs('pajak-parkir.*')">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 14.25l1.282 1.48a.75.75 0 001.127.011l2.341-2.438m4.5 1.5l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
            </svg>
            <span class="ml-4">{{ __('Pajak Parkir') }}</span>
        </x-sidebar-link>

        <x-sidebar-link :href="route('korlap.index')" :active="request()->routeIs('korlap.*')">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="ml-4">{{ __('Korlap') }}</span>
        </x-sidebar-link>

        <x-sidebar-link :href="route('gallery')" :active="request()->routeIs('gallery')">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="w-5 h-5 shrink-0">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
            <span class="ml-4">{{ __('Gallery') }}</span>
        </x-sidebar-link>

        <x-sidebar-link :href="route('pengaduan')" :active="request()->routeIs('pengaduan')" class="justify-between">
            <span class="inline-flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                </svg>
                <span class="ml-4">{{ __('Pengaduan') }}</span>
            </span>
            @if (Auth::check() && Auth::user()->role === 'admin')
                @livewire('pengaduan.unread-badge')
            @endif
        </x-sidebar-link>

        <x-sidebar-link :href="route('peringatan.index')" :active="request()->routeIs('peringatan.*')">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <span class="ml-4">{{ __('Peringatan') }}</span>
        </x-sidebar-link>

        @if (Auth::user()->role == 'admin')
            <x-sidebar-link :href="route('users')" :active="request()->routeIs('users')">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="ml-4">{{ __('Users') }}</span>
            </x-sidebar-link>
        @endif

        <x-sidebar-link :href="route('panduan')" :active="request()->routeIs('panduan')">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span class="ml-4">{{ __('Panduan') }}</span>
        </x-sidebar-link>
    </ul>
</div>
