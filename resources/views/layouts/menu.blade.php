<!-- Desktop sidebar -->
<aside class="z-20 flex-shrink-0 hidden bg-white border-r border-slate-200/80 dark:bg-slate-900 dark:border-slate-800 md:block transition-all duration-300 ease-in-out overflow-hidden"
       :class="isDesktopSidebarOpen ? 'w-64' : 'w-0 border-r-0'">
    <div class="w-64 h-full overflow-y-auto">
        @include('layouts._menus')
    </div>
</aside>

