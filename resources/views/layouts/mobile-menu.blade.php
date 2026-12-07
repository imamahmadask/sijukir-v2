<!-- Mobile sidebar -->
<!-- Backdrop -->
<div x-show="isSideMenuOpen" x-cloak
    x-transition:enter="transition ease-in-out duration-150"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in-out duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="closeSideMenu"
    class="fixed inset-0 z-10 flex items-end bg-black/50 sm:items-center sm:justify-center md:hidden">
</div>
<aside
    class="fixed inset-y-0 z-20 shrink-0 w-64 mt-16 overflow-y-auto bg-white dark:bg-gray-800 md:hidden"
    x-show="isSideMenuOpen" x-cloak
    x-transition:enter="transition ease-in-out duration-150"
    x-transition:enter-start="opacity-0 -translate-x-20"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in-out duration-150"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 -translate-x-20"
    @click.outside="closeSideMenu"
    @keydown.escape.window="closeSideMenu">
    @include('layouts._menus')
</aside>
