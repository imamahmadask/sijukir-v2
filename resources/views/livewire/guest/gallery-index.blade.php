<div x-data="{ showModal: false, currentSlide: 0 }" x-init="$watch('showModal', value => document.body.classList.toggle('overflow-hidden', value))"
    x-on:show-view-gallery-modal.window="showModal = true; currentSlide = 0" @keydown.escape.window="showModal = false"
    class="py-10 sm:py-16">

    <!-- Header Banner Section -->
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl text-center">
            <span class="eyebrow">Dokumentasi &amp; Transparansi</span>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl dark:text-white">
                Galeri Kegiatan Perparkiran
            </h1>
            <p class="mt-4 text-base text-slate-600 sm:text-lg dark:text-slate-400">
                Dokumentasi pengawasan lapangan, sosialisasi QRIS non-tunai, pembinaan juru parkir, hingga operasi
                penertiban demi terciptanya perparkiran tertib dan nyaman di Kota Mataram.
            </p>
        </div>

        <!-- Filter & Search Controls -->
        <div
            class="mt-12 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between border-b border-slate-200 pb-8 dark:border-slate-800">
            <!-- Category Pills Filter -->
            <div class="flex flex-wrap items-center gap-1.5 overflow-x-auto pb-2 lg:pb-0">
                @php
                    $categories = [
                        'Semua',
                        'Sosialisasi',
                        'Razia Jukir',
                        'Pembagian Aksesoris',
                        'Uji Petik',
                        'Rapat & Kunjungan',
                        'SP & Tipiring',
                        'Lainnya',
                    ];
                @endphp
                @foreach ($categories as $cat)
                    @php
                        $isActive = ($filter === '' && $cat === 'Semua') || $filter === $cat;
                    @endphp
                    <button type="button" wire:click="setFilter('{{ $cat === 'Semua' ? '' : $cat }}')"
                        class="rounded-full px-4 py-2 text-xs font-semibold transition cursor-pointer {{ $isActive ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25' : 'border border-slate-200 bg-white text-slate-600 hover:border-slate-300 hover:text-slate-900 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 dark:hover:text-white' }}">
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            <!-- Search Input -->
            <div class="relative w-full sm:w-72 shrink-0">
                <svg class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-slate-400"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari kegiatan…"
                    class="field rounded-full pl-10 pr-9 text-xs">
                <div wire:loading wire:target="search, filter, setFilter, resetFilter"
                    class="absolute right-3.5 top-1/2 -translate-y-1/2">
                    <svg class="size-3.5 animate-spin text-blue-600 dark:text-blue-400" fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Grid -->
    <section class="mx-auto mt-10 max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($galleries->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $data)
                    @php
                        $firstImg = !empty($data->gambar) && is_array($data->gambar) ? $data->gambar[0] ?? null : null;
                        $firstImgUrl = $firstImg && file_exists(public_path('storage/' . $firstImg))
                            ? asset('storage/' . $firstImg)
                            : asset('assets/img/bg-parking-sm.webp');
                        $imgCount = !empty($data->gambar) && is_array($data->gambar) ? count($data->gambar) : 0;
                    @endphp
                    <div wire:key="gallery-card-{{ $data->id }}">
                        <article wire:click="detailGallery({{ $data->id }})"
                            class="card group flex h-full flex-col overflow-hidden cursor-pointer transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-slate-200/60 dark:hover:shadow-black/40">
                            <!-- Image Container with category chip -->
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 dark:bg-slate-800">
                                <img src="{{ $firstImgUrl }}"
                                    alt="{{ $data->judul }}" width="640" height="400"
                                    @if ($loop->index < 3) fetchpriority="high" @else loading="lazy" @endif
                                    decoding="async"
                                    class="size-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent opacity-0 transition-opacity group-hover:opacity-100">
                                </div>

                                <!-- Category Badge -->
                                <span
                                    class="absolute top-3 left-3 rounded-full bg-slate-900/80 px-3 py-1 text-[11px] font-bold text-white backdrop-blur">
                                    {{ $data->kategori ?? 'Umum' }}
                                </span>

                                <!-- Photo Count Chip (if multiple images) -->
                                @if ($imgCount > 1)
                                    <span
                                        class="absolute bottom-3 right-3 flex items-center gap-1 rounded-full bg-slate-900/80 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur">
                                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                        <span>{{ $imgCount }} Foto</span>
                                    </span>
                                @endif
                            </div>

                            <!-- Card Body -->
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-center justify-between text-xs text-slate-400">
                                    <span class="font-medium text-slate-500 dark:text-slate-400">
                                        {{ \Carbon\Carbon::parse($data->tanggal)->translatedFormat('d M Y') }}
                                    </span>
                                    <span
                                        class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                                        {{ \Carbon\Carbon::parse($data->tanggal)->diffForHumans() }}
                                    </span>
                                </div>

                                <h3
                                    class="mt-2 text-base font-bold text-slate-900 line-clamp-2 group-hover:text-blue-600 transition-colors dark:text-white dark:group-hover:text-blue-400">
                                    {{ $data->judul }}
                                </h3>

                                <p class="mt-2 text-xs leading-relaxed text-slate-500 line-clamp-2 dark:text-slate-400">
                                    {{ $data->deskripsi }}
                                </p>

                                <div
                                    class="mt-auto pt-4 flex items-center justify-between border-t border-slate-100 dark:border-slate-800">
                                    <span
                                        class="text-xs font-bold text-blue-600 group-hover:underline dark:text-blue-400">
                                        Lihat Selengkapnya &rarr;
                                    </span>
                                    <span class="text-[11px] text-slate-400">UPTD Parkir</span>
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <!-- Modern Pagination -->
            <div class="mt-12 border-t border-slate-200 pt-6 dark:border-slate-800">
                {{ $galleries->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="my-16 text-center">
                <div
                    class="mx-auto flex size-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-500">
                    <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-base font-bold text-slate-900 dark:text-white">Dokumentasi Tidak Ditemukan</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Coba kata kunci pencarian lain atau pilih
                    kategori Semua.</p>
                <button type="button" wire:click="resetFilter"
                    class="mt-4 rounded-full bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 cursor-pointer transition">
                    Reset Filter
                </button>
            </div>
        @endif
    </section>

    <!-- Detailed Gallery Modal with Carousel -->
    <div x-show="showModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
        role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="absolute inset-0 bg-slate-950/75 backdrop-blur-md"
            @click="showModal = false"></div>

        <!-- Modal Dialog -->
        <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95 translate-y-4"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95 translate-y-4"
            class="relative flex max-h-[92vh] w-full max-w-3xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800"
            @click.stop>

            <!-- Header -->
            <div class="flex items-center justify-between border-b border-slate-200 p-5 sm:px-6 dark:border-slate-800">
                <div class="flex items-center gap-2.5">
                    <span
                        class="rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                        {{ $kategori ?: 'Umum' }}
                    </span>
                    <span class="text-xs text-slate-400 dark:text-slate-500">{{ $tanggal }}</span>
                </div>
                <button type="button" @click="showModal = false"
                    class="rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-slate-200 transition cursor-pointer">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Content (Carousel + Description) -->
            <div class="overflow-y-auto p-5 sm:p-6 space-y-6">
                <!-- Carousel Container -->
                <div class="relative overflow-hidden rounded-2xl bg-black aspect-[16/10]">
                    @if (!empty($gambars) && count($gambars) > 0)
                        @foreach ($gambars as $idx => $img)
                            <div x-show="currentSlide === {{ $idx }}" x-transition.opacity.duration.300ms
                                class="size-full flex items-center justify-center">
                                <img src="{{ asset('storage/' . $img) }}" loading="lazy" decoding="async"
                                    onerror="this.onerror=null; this.src='{{ asset('assets/img/bg-parking.webp') }}';"
                                    alt="{{ $judul }}" class="size-full object-contain">
                            </div>
                        @endforeach

                        @if (count($gambars) > 1)
                            <!-- Nav Arrows -->
                            <div>
                                <button type="button"
                                    @click="currentSlide = (currentSlide - 1 + {{ count($gambars) }}) % {{ count($gambars) }}"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-slate-900/60 p-2 text-white backdrop-blur transition hover:bg-slate-900 cursor-pointer">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </button>
                                <button type="button"
                                    @click="currentSlide = (currentSlide + 1) % {{ count($gambars) }}"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-slate-900/60 p-2 text-white backdrop-blur transition hover:bg-slate-900 cursor-pointer">
                                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                    </svg>
                                </button>

                                <!-- Slide Indicators -->
                                <div
                                    class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center gap-1.5 rounded-full bg-slate-900/60 px-2.5 py-1 backdrop-blur">
                                    @foreach ($gambars as $idx => $img)
                                        <button type="button" @click="currentSlide = {{ $idx }}"
                                            class="size-1.5 rounded-full transition-all cursor-pointer"
                                            :class="currentSlide === {{ $idx }} ? 'bg-white w-4' : 'bg-white/50'"></button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="size-full flex items-center justify-center">
                            <img src="{{ asset('assets/img/bg-parking.webp') }}" alt="{{ $judul }}" loading="lazy" decoding="async"
                                class="size-full object-contain">
                        </div>
                    @endif
                </div>

                <!-- Text Detail -->
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900 sm:text-2xl dark:text-white">
                        {{ $judul }}
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300 whitespace-pre-line">
                        {{ $deskripsi }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading State Indicator for detail view -->
    <div wire:loading wire:target="detailGallery"
        class="fixed inset-0 z-[90] flex items-center justify-center bg-slate-950/20 backdrop-blur-[2px]">
        <div
            class="flex items-center gap-2.5 rounded-2xl bg-white px-5 py-3 shadow-xl dark:bg-slate-900 text-sm font-semibold text-slate-700 dark:text-slate-200 border border-slate-200/60 dark:border-slate-800">
            <svg class="size-5 animate-spin text-blue-600 dark:text-blue-400" xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                    stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
            <span>Memuat detail...</span>
        </div>
    </div>
</div>
