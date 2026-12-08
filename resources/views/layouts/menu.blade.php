<!-- Desktop sidebar -->
<aside data-desktop-sidebar
    class="z-20 shrink-0 hidden md:block overflow-y-auto overflow-x-hidden bg-white dark:bg-gray-800 transition-all duration-200 ease-in-out border-r"
    :class="isDesktopSidebarOpen ? 'w-64 border-gray-200/70 dark:border-gray-700/70' : 'w-0 border-transparent pointer-events-none'"
    :aria-hidden="!isDesktopSidebarOpen">
    <div class="w-64">
        @include('layouts._menus')
    </div>
</aside>
