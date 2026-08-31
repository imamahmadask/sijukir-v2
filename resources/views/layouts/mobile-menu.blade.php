<!-- Mobile sidebar -->
<!-- Backdrop -->
<div x-show="isSideMenuOpen"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-xs md:hidden"
     @click="closeSideMenu">
</div>
<aside class="fixed inset-y-0 left-0 z-40 flex-shrink-0 w-72 overflow-y-auto bg-white border-r border-slate-200 dark:bg-slate-900 dark:border-slate-800 md:hidden shadow-2xl transition-all"
       x-show="isSideMenuOpen"
       x-transition:enter="transition ease-out duration-200"
       x-transition:enter-start="-translate-x-full"
       x-transition:enter-end="translate-x-0"
       x-transition:leave="transition ease-in duration-150"
       x-transition:leave-start="translate-x-0"
       x-transition:leave-end="-translate-x-full"
       @keydown.escape.window="closeSideMenu">
    @include('layouts._menus')
</aside>
