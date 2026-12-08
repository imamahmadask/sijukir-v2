<header class="z-10 py-3.5 sm:py-4 bg-white shadow-md dark:bg-gray-800">
    <div class="container flex items-center justify-between h-full px-4 sm:px-6 mx-auto text-purple-600 dark:text-purple-300">
        <!-- Mobile hamburger -->
        <button type="button"
            class="p-1 mr-3 sm:mr-5 -ml-1 rounded-md md:hidden shrink-0 hover:bg-purple-50 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:shadow-outline-purple cursor-pointer"
            @click="toggleSideMenu" aria-label="Menu">
            <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                    clip-rule="evenodd"></path>
            </svg>
        </button>

        <!-- Desktop sidebar toggle -->
        <button type="button"
            class="hidden md:inline-flex items-center justify-center p-1 mr-4 -ml-1 rounded-md shrink-0 hover:bg-purple-50 dark:hover:bg-gray-700 transition-colors focus:outline-none focus:shadow-outline-purple cursor-pointer"
            @click="toggleDesktopSidebar"
            :aria-expanded="isDesktopSidebarOpen"
            :title="isDesktopSidebarOpen ? 'Sembunyikan Sidebar' : 'Tampilkan Sidebar'"
            aria-label="Toggle Sidebar">
            <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                    clip-rule="evenodd"></path>
            </svg>
        </button>

        <!-- Global Search / Command Palette trigger -->
        <div class="flex justify-center flex-1 min-w-0 lg:mr-32">
            <div class="relative w-full max-w-xl min-w-0 mr-3 sm:mr-6">
                <button type="button"
                    @click="$dispatch('open-global-search')"
                    class="w-full min-w-0 flex items-center justify-between px-3 sm:px-3.5 py-2 text-xs text-gray-500 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 dark:text-gray-300 rounded-lg transition-colors border border-gray-200 dark:border-gray-600 focus:outline-none focus:shadow-outline-purple cursor-pointer shadow-xs">
                    <div class="flex items-center gap-2 sm:gap-2.5 min-w-0 truncate">
                        <svg class="w-4 h-4 text-gray-400 dark:text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <span class="truncate">Cari jukir, titik, merchant, menu...</span>
                    </div>
                    <div class="hidden sm:flex items-center gap-1 pl-2 shrink-0">
                        <kbd class="px-1.5 py-0.5 text-[10px] font-semibold text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 rounded border border-gray-200 dark:border-gray-600 shadow-xs font-mono">Ctrl K</kbd>
                    </div>
                </button>
            </div>
        </div>

        <ul class="flex items-center shrink-0 gap-4 sm:gap-6">
            <!-- Theme toggler -->
            <li class="flex">
                <button class="rounded-md focus:outline-none focus:shadow-outline-purple cursor-pointer" @click="toggleTheme"
                    aria-label="Toggle color mode">
                    <svg x-show="!dark" x-cloak class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                    <svg x-show="dark" x-cloak class="w-5 h-5" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                            clip-rule="evenodd"></path>
                    </svg>
                </button>
            </li>

            <!-- Profile menu -->
            <li class="relative" @click.outside="closeProfileMenu">
                <button class="align-middle rounded-full focus:shadow-outline-purple focus:outline-none cursor-pointer"
                    @click="toggleProfileMenu" @keydown.escape="closeProfileMenu" aria-label="Account"
                    aria-haspopup="true">
                    <img class="object-cover w-8 h-8 rounded-full" src="{{ Auth::user()->profile_photo_url }}"
                        alt="{{ Auth::user()->name }}" aria-hidden="true" />
                </button>
                <ul x-show="isProfileMenuOpen" x-cloak
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @keydown.escape="closeProfileMenu"
                    class="absolute right-0 z-50 w-56 p-2 mt-2 space-y-2 text-gray-600 bg-white border border-gray-100 rounded-md shadow-md dark:border-gray-700 dark:text-gray-300 dark:bg-gray-700"
                    aria-label="submenu">
                    <li class="px-2 py-1.5 border-b border-gray-100 dark:border-gray-600">
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</p>
                        <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-semibold text-purple-700 bg-purple-100 rounded-full dark:bg-purple-600 dark:text-purple-100">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200 cursor-pointer">
                                <svg class="w-4 h-4 mr-3" aria-hidden="true" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1">
                                    </path>
                                </svg>
                                <span>{{ __('Logout') }}</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</header>
