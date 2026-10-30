<header class="sticky top-0 z-10 flex h-16 w-full border-b border-slate-200/80 bg-white/90 backdrop-blur-md dark:border-slate-800/80 dark:bg-slate-900/90 transition-colors duration-200">
    <div class="flex flex-1 items-center justify-between px-4 sm:px-6 lg:px-8">
        <!-- Sidebar Toggle Buttons (Desktop & Mobile) -->
        <div class="flex items-center gap-3">
            <!-- Mobile hamburger (visible on mobile only) -->
            <button class="inline-flex items-center justify-center p-2 text-slate-600 rounded-lg md:hidden hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800 focus:outline-none cursor-pointer transition-colors"
                @click="toggleSideMenu" aria-label="Buka Menu Mobile" title="Menu Mobile">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>

            <!-- Desktop Sidebar Toggle (visible on desktop) -->
            <button class="hidden md:inline-flex items-center justify-center p-2 text-slate-600 rounded-lg hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800 focus:outline-none cursor-pointer transition-colors"
                @click="toggleDesktopSidebar" aria-label="Toggle Sidebar" :title="isDesktopSidebarOpen ? 'Sembunyikan Sidebar' : 'Tampilkan Sidebar'">
                <!-- Icon sidebar collapse / expand -->
                <svg class="w-5 h-5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                </svg>
            </button>

            <!-- Current Date / Context Status -->
            <div class="hidden sm:flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-400">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>SIJUKIR Kota Mataram</span>
                <span class="text-slate-300 dark:text-slate-600">•</span>
                <span>{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <!-- Global Command Palette Trigger -->
            <button type="button"
                @click="$dispatch('open-global-search')"
                class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 text-xs text-slate-500 bg-slate-100/80 hover:bg-slate-200/80 dark:bg-slate-800/80 dark:hover:bg-slate-700/80 dark:text-slate-400 rounded-xl transition-all cursor-pointer border border-slate-200/50 dark:border-slate-700/50 hover:border-slate-300 dark:hover:border-slate-600 shadow-2xs">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>Cari jukir, titik, menu...</span>
                <kbd class="px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-900 rounded border border-slate-200 dark:border-slate-700 shadow-2xs font-mono">Ctrl K</kbd>
            </button>

            <!-- Theme toggler -->
            <button class="p-2 text-slate-600 rounded-lg hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-slate-800 transition-colors cursor-pointer"
                @click="toggleTheme" aria-label="Toggle color mode" title="Ganti Tema">
                <!-- Moon icon (shows in light mode) -->
                <svg x-show="!dark" x-cloak class="w-5 h-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                </svg>
                <!-- Sun icon (shows in dark mode) -->
                <svg x-show="dark" x-cloak class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-6.75 0 3.75 3.75 0 0 1 7.5 0Z" />
                </svg>
            </button>

            <!-- Profile menu -->
            <div class="relative" @click.outside="closeProfileMenu">
                <button class="flex items-center gap-3 p-1 text-sm rounded-full focus:outline-none ring-2 ring-transparent hover:ring-blue-500/30 transition cursor-pointer"
                    @click="toggleProfileMenu" @keydown.escape="closeProfileMenu" aria-label="Account" aria-haspopup="true">
                    <img class="object-cover w-8 h-8 rounded-full border border-slate-200 dark:border-slate-700 shadow-sm"
                        src="{{ Auth::user()->profile_photo_url }}"
                        alt="{{ Auth::user()->name }}" />
                    <span class="hidden lg:flex items-center text-xs font-semibold text-slate-700 dark:text-slate-200">
                        {{ Auth::user()->name }}
                        <svg class="w-3.5 h-3.5 ml-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </span>
                </button>

                <div x-show="isProfileMenuOpen"
                    x-cloak
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 z-50 w-56 p-1.5 mt-2 origin-top-right bg-white rounded-xl shadow-lg ring-1 ring-slate-900/10 border border-slate-100 dark:border-slate-800 dark:bg-slate-900 focus:outline-none"
                    style="display: none;">
                    <div class="px-3 py-2.5 border-b border-slate-100 dark:border-slate-800">
                        <p class="text-xs font-semibold text-slate-800 dark:text-slate-100 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 truncate mb-1.5">{{ Auth::user()->email }}</p>
                        <span class="inline-flex items-center px-2 py-0.5 text-[11px] font-medium rounded-full bg-blue-50 text-blue-700 dark:bg-blue-950/80 dark:text-blue-300 border border-blue-200/50 dark:border-blue-800/50">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit"
                            class="flex w-full items-center gap-2 px-3 py-2 text-xs font-medium text-rose-600 rounded-lg hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/40 transition-colors cursor-pointer">
                            <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span>Keluar (Logout)</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<livewire:global-search />
