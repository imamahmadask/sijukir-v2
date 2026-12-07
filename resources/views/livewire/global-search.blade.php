<div x-data="{
        open: @entangle('isOpen'),
        activeIndex: 0,
        usingKeyboard: false,
        openSearch() {
            this.open = true;
            this.activeIndex = 0;
            this.usingKeyboard = false;
            this.$nextTick(() => {
                const el = this.$refs.searchInput;
                if (el) {
                    el.focus();
                    el.select();
                }
                this.scrollToActive();
            });
        },
        closeSearch() {
            this.open = false;
            this.activeIndex = 0;
            this.usingKeyboard = false;
            $wire.closeModal();
        },
        getItems() {
            return Array.from(this.$el.querySelectorAll('[data-search-item]'));
        },
        selectCurrent() {
            const items = this.getItems();
            if (items.length === 0) return;
            if (this.activeIndex < 0 || this.activeIndex >= items.length) {
                this.activeIndex = 0;
            }
            const active = items[this.activeIndex];
            if (active) {
                const url = active.getAttribute('href');
                this.closeSearch();
                if (url) {
                    window.location.href = url;
                } else {
                    active.click();
                }
            }
        },
        nextItem() {
            const items = this.getItems();
            if (items.length === 0) return;
            if (this.activeIndex < 0 || this.activeIndex >= items.length) {
                this.activeIndex = 0;
            } else {
                this.activeIndex = (this.activeIndex + 1) % items.length;
            }
            this.scrollToActive();
        },
        prevItem() {
            const items = this.getItems();
            if (items.length === 0) return;
            if (this.activeIndex < 0 || this.activeIndex >= items.length) {
                this.activeIndex = items.length - 1;
            } else {
                this.activeIndex = (this.activeIndex - 1 + items.length) % items.length;
            }
            this.scrollToActive();
        },
        scrollToActive() {
            this.$nextTick(() => {
                const container = this.$refs.resultsContainer;
                if (!container) return;
                const items = this.getItems();
                const active = items[this.activeIndex];
                if (!active) return;

                const cRect = container.getBoundingClientRect();
                const aRect = active.getBoundingClientRect();

                if (aRect.top < cRect.top) {
                    container.scrollTop -= (cRect.top - aRect.top);
                } else if (aRect.bottom > cRect.bottom) {
                    container.scrollTop += (aRect.bottom - cRect.bottom);
                }
            });
        },
        onKeyDown(e) {
            if (!this.open) return;

            if (e.key === 'ArrowDown' || e.key === 'Down') {
                e.preventDefault();
                this.usingKeyboard = true;
                this.nextItem();
            } else if (e.key === 'ArrowUp' || e.key === 'Up') {
                e.preventDefault();
                this.usingKeyboard = true;
                this.prevItem();
            } else if (e.key === 'Enter') {
                if (document.activeElement && document.activeElement.tagName === 'BUTTON') {
                    return;
                }
                e.preventDefault();
                this.selectCurrent();
            } else if (e.key === 'Escape') {
                e.preventDefault();
                this.closeSearch();
            }
        }
    }"
    @open-global-search.window="openSearch(); $wire.openModal();"
    @close-global-search.window="closeSearch()"
    @search-results-updated.window="activeIndex = 0; scrollToActive();"
    @keydown.window="onKeyDown($event)"
    @keydown.window.prevent.cmd.k="openSearch(); $wire.openModal();"
    @keydown.window.prevent.ctrl.k="openSearch(); $wire.openModal();"
    @keydown.window.slash="if (!['INPUT','TEXTAREA','SELECT'].includes($event.target.tagName)) { $event.preventDefault(); openSearch(); $wire.openModal(); }"
    class="relative">

    <!-- Modal Backdrop & Dialog -->
    <div x-show="open" x-cloak
        class="fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20 flex items-start justify-center"
        role="dialog" aria-modal="true">

        <!-- Backdrop -->
        <div x-show="open"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click="closeSearch()"
            class="fixed inset-0 bg-gray-900/45 dark:bg-black/55 backdrop-blur-sm transition-opacity"></div>

        <!-- Search Box Modal Container -->
        <div x-show="open"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full max-w-2xl overflow-hidden rounded-2xl bg-white dark:bg-gray-800 shadow-2xl border border-gray-200 dark:border-gray-700 transition-all z-10 mt-8 sm:mt-12">

            <!-- Search Input Header -->
            <div class="relative border-b border-gray-200 dark:border-gray-700">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                    <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text"
                    x-ref="searchInput"
                    id="global-search-input"
                    wire:key="global-search-input"
                    wire:model.live.debounce.200ms="query"
                    @input="activeIndex = 0; usingKeyboard = false;"
                    placeholder="Cari menu, nama jukir, nomor merchant, titik lokasi, atau korlap..."
                    class="h-14 w-full border-0 bg-transparent pl-11 pr-24 text-sm text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-0 focus:outline-none"
                    autocomplete="off" />

                <!-- Action / Loading indicator -->
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 gap-1.5">
                    <div wire:loading wire:target="query" class="flex items-center text-purple-600 dark:text-purple-400 mr-1">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    @if ($query)
                        <button type="button" wire:click="$set('query', '')" @click="activeIndex = 0; usingKeyboard = false; if ($refs.searchInput) $refs.searchInput.focus();"
                            class="p-1 rounded-md text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                    <button type="button" @click="closeSearch()"
                        class="px-2 py-1 text-xs font-semibold text-gray-500 bg-gray-100 dark:bg-gray-700 dark:text-gray-300 rounded-md border border-gray-200 dark:border-gray-600 hover:bg-gray-200 dark:hover:bg-gray-600 cursor-pointer">
                        ESC
                    </button>
                </div>
            </div>

            <!-- Results List Container -->
            <div x-ref="resultsContainer"
                @mousemove="usingKeyboard = false"
                class="max-h-96 overflow-y-auto p-2 space-y-4"
                wire:target="query"
                wire:loading.class="opacity-60 transition-opacity">
                @php $globalIndex = 0; @endphp
                @forelse ($results as $group => $items)
                    <div wire:key="group-{{ \Illuminate\Support\Str::slug($group) }}">
                        <div class="px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-gray-400 dark:text-gray-400">
                            {{ $group }}
                        </div>
                        <div class="space-y-1 mt-1">
                            @foreach ($items as $item)
                                @php
                                    $itemIndex = $globalIndex++;
                                @endphp
                                <a href="{{ $item['url'] }}"
                                    wire:key="item-{{ \Illuminate\Support\Str::slug($group) }}-{{ $loop->index }}-{{ md5($item['url'] . ($item['title'] ?? '')) }}"
                                    data-search-item
                                    data-index="{{ $itemIndex }}"
                                    @mouseenter="if (!usingKeyboard) activeIndex = {{ $itemIndex }}"
                                    :class="activeIndex === {{ $itemIndex }} ? 'bg-purple-100 dark:bg-purple-900 text-purple-900 dark:text-purple-100 ring-1 ring-purple-300 dark:ring-purple-700' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700'"
                                    class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs transition-colors group cursor-pointer">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div :class="activeIndex === {{ $itemIndex }} ? 'bg-purple-200 dark:bg-purple-800 text-purple-700 dark:text-purple-200' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 group-hover:bg-purple-100 dark:group-hover:bg-purple-900 group-hover:text-purple-600 dark:group-hover:text-purple-300'"
                                             class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-colors">
                                            @if (($item['icon'] ?? '') === 'home')
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'warning')
                                                <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'badge')
                                                <svg class="w-4 h-4 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'location')
                                                <svg class="w-4 h-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'qr')
                                                <svg class="w-4 h-4 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'chart')
                                                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'receipt')
                                                <svg class="w-4 h-4 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'cash')
                                                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'car')
                                                <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8m-8 4h8m-9 8h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'mail')
                                                <svg class="w-4 h-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'chat')
                                                <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'book')
                                                <svg class="w-4 h-4 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'user-check')
                                                <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            @else
                                                <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                            @endif
                                        </div>
                                        <div class="truncate">
                                            <div class="font-bold text-gray-900 dark:text-gray-100 truncate">
                                                {{ $item['title'] }}
                                            </div>
                                            @if (! empty($item['subtitle']))
                                                <div class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                                    {{ $item['subtitle'] }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    @if (! empty($item['badge']))
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 ml-2 shrink-0">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500 dark:text-gray-400">
                        <svg class="w-8 h-8 mx-auto text-gray-300 dark:text-gray-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <p class="text-xs font-semibold text-gray-700 dark:text-gray-300">Tidak ada hasil untuk "{{ $query }}"</p>
                        <p class="text-xs text-gray-400 mt-1">Coba gunakan kata kunci nama jukir, nomor merchant, nama jalan/titik, atau korlap.</p>
                    </div>
                @endforelse
            </div>

            <!-- Footer Shortcut Help -->
            <div class="flex items-center justify-between px-4 py-2.5 border-t border-gray-100 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 text-xs text-gray-500 dark:text-gray-400">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1">
                        <kbd class="px-1.5 py-0.5 rounded bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 font-mono text-xs">↑↓</kbd>
                        <span>Navigasi</span>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <kbd class="px-1.5 py-0.5 rounded bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 font-mono text-xs">↵</kbd>
                        <span>Pilih</span>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <kbd class="px-1.5 py-0.5 rounded bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 font-mono text-xs">ESC</kbd>
                        <span>Tutup</span>
                    </span>
                </div>
                <span class="text-xs text-gray-400">SIJUKIR Global Search</span>
            </div>
        </div>
    </div>
</div>
