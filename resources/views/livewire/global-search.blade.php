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
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

        <!-- Search Box Modal Container -->
        <div x-show="open"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full max-w-2xl transform overflow-hidden rounded-2xl bg-white dark:bg-slate-900 shadow-2xl ring-1 ring-slate-900/10 dark:ring-slate-800 transition-all">

            <!-- Search Input Header -->
            <div class="relative border-b border-slate-200 dark:border-slate-800">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                    <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text"
                    x-ref="searchInput"
                    wire:key="global-search-input"
                    wire:model.live.debounce.200ms="query"
                    @input="activeIndex = 0; usingKeyboard = false;"
                    placeholder="Ketik untuk mencari jukir, titik lokasi, korlap, merchant, atau menu..."
                    class="h-14 w-full border-0 bg-transparent pl-11 pr-24 text-sm text-slate-900 dark:text-white placeholder-slate-400 focus:ring-0 focus:outline-none"
                    autocomplete="off" />

                <!-- Action / Loading indicator -->
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 gap-1.5">
                    <div wire:loading wire:target="query" class="flex items-center text-blue-600 dark:text-blue-400 mr-1">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    @if ($query)
                        <button type="button" wire:click="$set('query', '')" @click="activeIndex = 0; usingKeyboard = false; if ($refs.searchInput) $refs.searchInput.focus();"
                            class="p-1 rounded-md text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                    <button type="button" @click="closeSearch()"
                        class="px-2 py-1 text-[11px] font-semibold text-slate-500 bg-slate-100 dark:bg-slate-800 rounded-md border border-slate-200 dark:border-slate-700 hover:bg-slate-200 dark:hover:bg-slate-700">
                        ESC
                    </button>
                </div>
            </div>

            <!-- Results List Container -->
            <div x-ref="resultsContainer" @mousemove="usingKeyboard = false" class="max-h-96 overflow-y-auto p-2 space-y-4">
                @php $globalIndex = 0; @endphp
                @forelse ($results as $group => $items)
                    <div wire:key="group-{{ \Illuminate\Support\Str::slug($group) }}">
                        <div class="px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                            {{ $group }}
                        </div>
                        <div class="space-y-0.5 mt-1">
                            @foreach ($items as $item)
                                @php
                                    $itemIndex = $globalIndex++;
                                @endphp
                                <a href="{{ $item['url'] }}"
                                    wire:key="item-{{ \Illuminate\Support\Str::slug($group) }}-{{ $loop->index }}-{{ md5($item['url'] . ($item['title'] ?? '')) }}"
                                    data-search-item
                                    data-index="{{ $itemIndex }}"
                                    @mouseenter="if (!usingKeyboard) activeIndex = {{ $itemIndex }}"
                                    :class="activeIndex === {{ $itemIndex }} ? 'bg-blue-50 dark:bg-blue-950/60 text-blue-900 dark:text-blue-100 ring-1 ring-blue-300 dark:ring-blue-700' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800/60'"
                                    class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs transition-colors group cursor-pointer">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div :class="activeIndex === {{ $itemIndex }} ? 'bg-blue-100 dark:bg-blue-900/60 text-blue-600 dark:text-blue-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 group-hover:bg-blue-100 dark:group-hover:bg-blue-900/60 group-hover:text-blue-600 dark:group-hover:text-blue-300'"
                                            class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-colors">
                                            @if (($item['icon'] ?? '') === 'home')
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'warning')
                                                <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'badge')
                                                <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'location')
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            @elseif (($item['icon'] ?? '') === 'qr')
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" /></svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                            @endif
                                        </div>
                                        <div class="truncate">
                                            <div class="font-bold text-slate-900 dark:text-white truncate">
                                                {{ $item['title'] }}
                                            </div>
                                            @if (! empty($item['subtitle']))
                                                <div class="text-[11px] text-slate-500 dark:text-slate-400 truncate">
                                                    {{ $item['subtitle'] }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    @if (! empty($item['badge']))
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 ml-2 shrink-0">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-slate-500 dark:text-slate-400">
                        <svg class="w-8 h-8 mx-auto text-slate-300 dark:text-slate-600 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">Tidak ada hasil untuk "{{ $query }}"</p>
                        <p class="text-[11px] text-slate-400 mt-1">Coba gunakan kata kunci nama jukir, kode jukir, nama jalan, atau korlap.</p>
                    </div>
                @endforelse
            </div>

            <!-- Footer Shortcut Help -->
            <div class="flex items-center justify-between px-4 py-2.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/60 text-[11px] text-slate-500 dark:text-slate-400">
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1">
                        <kbd class="px-1.5 py-0.5 rounded bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 font-mono text-[10px]">↑↓</kbd>
                        <span>Navigasi</span>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <kbd class="px-1.5 py-0.5 rounded bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 font-mono text-[10px]">↵</kbd>
                        <span>Pilih</span>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <kbd class="px-1.5 py-0.5 rounded bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 font-mono text-[10px]">ESC</kbd>
                        <span>Tutup</span>
                    </span>
                </div>
                <span class="text-[10px] text-slate-400">SIJUKIR Global Search</span>
            </div>
        </div>
    </div>
</div>
