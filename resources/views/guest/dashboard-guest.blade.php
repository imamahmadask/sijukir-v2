<main id="top">
    <!-- ============================== 1. HERO ============================== -->
    <section class="relative isolate overflow-hidden pt-28 pb-20 sm:pt-36 lg:pb-28">
        <div
            class="bg-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_70%)]">
        </div>
        <div
            class="absolute -top-40 left-1/2 -z-10 h-[36rem] w-[60rem] -translate-x-1/2 rounded-full bg-gradient-to-tr from-blue-500/30 via-sky-400/20 to-emerald-300/20 blur-3xl dark:from-blue-600/25 dark:via-sky-500/10 dark:to-emerald-400/10">
        </div>

        <div class="mx-auto grid max-w-7xl items-center gap-16 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7">
                <!-- Logos Instansi Resmi: Pemerintah Kota Mataram & Dinas Perhubungan -->
                <div class="reveal is-visible mb-5 flex flex-wrap items-center gap-3">
                    <div
                        class="inline-flex items-center gap-3 rounded-2xl border border-slate-200/90 bg-white/80 p-2 pr-4 shadow-xs backdrop-blur-md transition-all hover:border-blue-500/40 dark:border-slate-800 dark:bg-slate-900/80">
                        <div class="flex items-center gap-2.5">
                            <img src="{{ asset('img/logo-kota-mataram.webp') }}" width="34" height="44" fetchpriority="high"
                                alt="Logo Pemerintah Kota Mataram" class="h-10 sm:h-11 w-auto object-contain shrink-0">
                            <div class="h-7 w-px bg-slate-200 dark:bg-slate-700"></div>
                            <img src="{{ asset('img/logo-dishub.webp') }}" width="38" height="44" fetchpriority="high"
                                alt="Logo Dinas Perhubungan Kota Mataram"
                                class="h-10 sm:h-11 w-auto object-contain shrink-0">
                        </div>
                        <div class="flex flex-col text-left pl-0.5">
                            <span
                                class="text-xs font-bold uppercase tracking-wider text-slate-900 dark:text-white leading-tight">
                                Pemerintah Kota Mataram
                            </span>
                            <span class="text-[11px] font-semibold text-blue-600 dark:text-blue-400">
                                Dinas Perhubungan
                            </span>
                        </div>
                    </div>
                </div>

                <span class="eyebrow reveal is-visible">
                    <span class="relative flex size-2"><span
                            class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-75"></span><span
                            class="relative inline-flex size-2 rounded-full bg-emerald-500"></span></span>
                    Parkir Non-Tunai dengan QRIS
                </span>

                <h1
                    class="reveal is-visible mt-6 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl dark:text-white">
                    Parkir resmi, <br class="hidden sm:block">
                    <span
                        class="bg-gradient-to-r from-blue-600 via-sky-500 to-emerald-500 bg-clip-text text-transparent">transparan
                        &amp; terdata.</span>
                </h1>

                <p class="reveal is-visible mt-6 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg dark:text-slate-400">
                    <strong class="font-semibold text-slate-900 dark:text-white">SIJUKIR</strong> (Sistem Informasi Juru
                    Parkir) membantu pencatatan dan monitoring pengelolaan perparkiran di Kota Mataram — dari titik
                    parkir, juru parkir resmi, hingga retribusi non-tunai.
                </p>

                <div class="reveal is-visible mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#area"
                        class="group inline-flex items-center justify-center gap-2 rounded-full bg-blue-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-700 cursor-pointer">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        Cari Titik Parkir Resmi
                        <svg class="size-4 transition-transform group-hover:translate-x-0.5" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <button type="button" @click="reportOpen = true"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-300 bg-white/70 px-6 py-3.5 text-sm font-semibold text-slate-800 backdrop-blur transition hover:border-slate-400 hover:bg-white dark:border-slate-700 dark:bg-slate-900/60 dark:text-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                        Laporkan Pelanggaran
                    </button>
                </div>

                <dl
                    class="reveal is-visible mt-12 grid max-w-lg grid-cols-3 gap-6 border-t border-slate-200 pt-6 dark:border-slate-800">
                    <div>
                        <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Juru Parkir</dt>
                        <dd class="mt-1 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white"
                            data-count="{{ $dashboard['jukir'] }}">{{ number_format($dashboard['jukir']) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Titik Parkir</dt>
                        <dd class="mt-1 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white"
                            data-count="{{ $dashboard['lokasi'] }}">{{ number_format($dashboard['lokasi']) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-slate-500 dark:text-slate-400">Kecamatan</dt>
                        <dd class="mt-1 text-2xl font-extrabold tabular-nums text-slate-900 dark:text-white"
                            data-count="{{ $dashboard['kecamatan'] }}">{{ number_format($dashboard['kecamatan']) }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Hero visual: Phone mockup built in HTML -->
            <div class="relative mx-auto w-full max-w-sm lg:col-span-5">
                <div
                    class="absolute inset-0 -z-10 scale-110 rounded-full bg-gradient-to-tr from-blue-600/30 to-sky-400/30 blur-3xl">
                </div>

                <div
                    class="relative mx-auto w-72 rounded-[2.75rem] border-[10px] border-slate-900 bg-white shadow-2xl shadow-blue-900/20 dark:border-slate-800 dark:bg-slate-900">
                    <div
                        class="absolute left-1/2 top-2 h-5 w-24 -translate-x-1/2 rounded-full bg-slate-900 dark:bg-slate-800">
                    </div>
                    <div class="px-5 pt-10 pb-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Titik
                                    Parkir</p>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">Jl. Pejanggik</p>
                            </div>
                            <span
                                class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">RESMI</span>
                        </div>

                        <div class="mt-5 rounded-2xl bg-slate-50 p-4 dark:bg-slate-800/60">
                            <div id="hero-qr" class="mx-auto aspect-square w-full">
                            </div>
                            <p class="mt-3 text-center text-[10px] font-semibold tracking-[0.3em] text-slate-400">
                                JUKIR DISHUB 001 MTR</p>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-2 text-center">
                            <div class="rounded-xl border border-slate-200 p-2 dark:border-slate-700">
                                <p class="text-[10px] text-slate-500">Motor</p>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">Rp1.000</p>
                            </div>
                            <div
                                class="rounded-xl border border-blue-200 bg-blue-50 p-2 dark:border-blue-900 dark:bg-blue-950/40">
                                <p class="text-[10px] text-blue-600 dark:text-blue-400">Mobil</p>
                                <p class="text-sm font-bold text-blue-700 dark:text-blue-300">Rp2.000</p>
                            </div>
                        </div>
                        <div class="mt-4 rounded-full bg-blue-600 py-2.5 text-center text-xs font-semibold text-white">
                            Scan &amp; Bayar</div>
                    </div>
                </div>

                <!-- Floating Badges -->
                <div
                    class="animate-float absolute -left-6 top-24 flex items-center gap-3 rounded-2xl border border-slate-200/80 bg-white/90 p-3 pr-4 shadow-xl backdrop-blur sm:-left-14 dark:border-slate-700 dark:bg-slate-900/90">
                    <span class="flex size-9 items-center justify-center rounded-xl bg-emerald-500 text-white">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-slate-900 dark:text-white">Pembayaran berhasil</p>
                        <p class="text-[11px] text-slate-500">Retribusi Parkir Terdata</p>
                    </div>
                </div>
                <div
                    class="animate-float-delayed absolute -right-4 bottom-20 rounded-2xl border border-slate-200/80 bg-white/90 p-3 shadow-xl backdrop-blur sm:-right-12 dark:border-slate-700 dark:bg-slate-900/90">
                    <p class="text-[11px] font-medium text-slate-500">Transaksi Non-Tunai</p>
                    <p class="text-lg font-extrabold tabular-nums text-slate-900 dark:text-white">
                        {{ number_format($dashboard['non_tunai'], 0, ',', '.') }}</p>
                    <div class="mt-1 flex h-6 items-end gap-0.5">
                        <span class="w-1.5 rounded-sm bg-blue-200 h-2"></span><span
                            class="w-1.5 rounded-sm bg-blue-300 h-3"></span><span
                            class="w-1.5 rounded-sm bg-blue-300 h-2.5"></span><span
                            class="w-1.5 rounded-sm bg-blue-400 h-4"></span><span
                            class="w-1.5 rounded-sm bg-blue-500 h-3.5"></span><span
                            class="w-1.5 rounded-sm bg-blue-500 h-5"></span><span
                            class="w-1.5 rounded-sm bg-blue-600 h-6"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================== 2. KUTIPAN ============================== -->
    <section class="pb-4 sm:pb-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <figure
                class="reveal relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-8 text-white shadow-2xl shadow-blue-700/30 sm:p-14">
                <svg class="absolute -right-6 -top-6 size-48 text-white/10" fill="currentColor" viewBox="0 0 32 32">
                    <path
                        d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z" />
                </svg>
                <blockquote class="relative text-2xl font-semibold leading-snug tracking-tight sm:text-3xl">
                    “Sudah saatnya kita menuju era digitalisasi yang cerdas dan tepat guna, menuju institusi yang
                    terpercaya dan transparan.”
                </blockquote>
                <figcaption class="relative mt-10 flex items-center gap-4">
                    <img src="{{ asset('assets/img/kadishub.webp') }}" width="56" height="56" loading="lazy" decoding="async"
                        alt="Kepala Dinas Perhubungan Kota Mataram"
                        class="size-14 rounded-full object-cover ring-4 ring-white/20">
                    <div>
                        <p class="font-bold">Zulkarwin, S.S.T.P., M.M., MGPP</p>
                        <p class="text-sm text-blue-100">Kepala Dinas Perhubungan Kota Mataram</p>
                    </div>
                </figcaption>
            </figure>
        </div>
    </section>

    <!-- ============================== 3. DATA / BENTO STATS ============================== -->
    <section id="features" class="relative py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal mx-auto max-w-2xl text-center">
                <span class="eyebrow">Sekilas Data</span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Perparkiran Kota Mataram dalam angka</h2>
                <p class="mt-4 text-slate-600 dark:text-slate-400">Data diperbarui langsung dari sistem pencatatan UPTD
                    Pengelolaan Perparkiran.</p>
            </div>

            <!-- Bento Grid Layout: 2 Top Wide Cards + 4 Bottom Stat Cards -->
            <div class="mt-14 grid gap-5 md:grid-cols-2 lg:grid-cols-12">
                <!-- 1. Big Card: Jukir Resmi (with Icon & Real Photo Badge) -->
                <article
                    class="reveal group relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-blue-600 via-blue-600 to-sky-500 p-7 sm:p-8 text-white shadow-xl shadow-blue-600/20 lg:col-span-6 dark:border-blue-500/30">
                    <div
                        class="bg-grid absolute inset-0 opacity-20 [mask-image:linear-gradient(to_bottom,black,transparent)]">
                    </div>
                    <div class="relative flex h-full flex-col justify-between">
                        <!-- Top Bar: Icon + Foto Juru Parkir Rompi Resmi -->
                        <div class="flex items-start justify-between gap-4">
                            <span
                                class="flex size-12 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/25 backdrop-blur">
                                <svg class="size-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                </svg>
                            </span>

                            <!-- Ilustrasi Wajah Juru Parkir Resmi (Vector/Kartun) -->
                            <div
                                class="flex items-center gap-3 rounded-2xl bg-white/10 p-2 pr-3.5 ring-1 ring-white/20 backdrop-blur transition hover:bg-white/15">
                                <div
                                    class="relative size-12 sm:size-14 overflow-hidden rounded-xl bg-blue-900/40 shadow-inner ring-1 ring-white/30">
                                    <img src="{{ asset('img/jukir-avatar.webp') }}" width="56" height="56" loading="lazy" decoding="async"
                                        alt="Ilustrasi Juru Parkir Resmi" class="size-full object-cover">
                                </div>
                                <div class="text-left">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-emerald-400 px-2 py-0.5 text-[9px] font-black uppercase tracking-wider text-slate-950">
                                        <span class="size-1.5 rounded-full bg-white animate-pulse"></span>
                                        Petugas Resmi
                                    </span>
                                    <p class="mt-0.5 text-[11px] font-bold text-white">Juru Parkir Terdaftar</p>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Metrics -->
                        <div class="mt-8">
                            <p class="text-xs sm:text-sm font-semibold uppercase tracking-wider text-blue-100">Juru
                                Parkir Terdaftar Resmi</p>
                            <p class="mt-1 text-5xl sm:text-6xl font-black tracking-tight tabular-nums"
                                data-count="{{ $dashboard['jukir'] }}">{{ number_format($dashboard['jukir']) }}</p>
                            <p class="mt-2.5 max-w-lg text-xs sm:text-sm text-blue-100/90 leading-relaxed">
                                Setiap juru parkir resmi memiliki kartu tanda pengenal, rompi standar ber-scotlite
                                reflektif, peluit, dan barcode QRIS terdaftar atas nama Dinas Perhubungan Kota Mataram.
                            </p>
                        </div>
                    </div>
                </article>

                <!-- 2. Titik Parkir Resmi: Breakdown TKP & TJU -->
                <article
                    class="reveal group relative flex flex-col justify-between overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 sm:p-8 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/60 lg:col-span-6 dark:border-slate-800 dark:bg-slate-900 dark:hover:shadow-black/30">
                    <div>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex size-11 items-center justify-center rounded-2xl bg-sky-100 text-sky-600 dark:bg-sky-500/10 dark:text-sky-400">
                                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                </span>
                                <div>
                                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total
                                        Titik Parkir</span>
                                    <p class="text-3xl font-extrabold tabular-nums text-slate-900 dark:text-white"
                                        data-count="{{ $dashboard['lokasi'] }}">
                                        {{ number_format($dashboard['lokasi']) }}</p>
                                </div>
                            </div>
                            <a href="#area"
                                class="text-xs font-semibold text-blue-600 hover:underline dark:text-blue-400 flex items-center gap-1">
                                Lihat peta &rarr;
                            </a>
                        </div>

                        <!-- Sub Cards: TKP vs TJU -->
                        <div class="mt-6 grid grid-cols-2 gap-3.5">
                            <!-- TJU Card -->
                            <div
                                class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4 dark:border-slate-800 dark:bg-slate-800/40">
                                <div class="flex items-center justify-between">
                                    <span
                                        class="rounded-md bg-blue-100 px-2 py-0.5 text-[10px] font-bold text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">TJU</span>
                                    <span
                                        class="text-[11px] font-semibold text-slate-400">{{ $dashboard['tju_percent'] }}%</span>
                                </div>
                                <p class="mt-2 text-2xl font-black tabular-nums text-slate-900 dark:text-white"
                                    data-count="{{ $dashboard['tju'] }}">{{ number_format($dashboard['tju']) }}</p>
                                <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Tepi Jalan Umum
                                </p>
                            </div>

                            <!-- TKP Card -->
                            <div
                                class="rounded-2xl border border-slate-100 bg-slate-50/80 p-4 dark:border-slate-800 dark:bg-slate-800/40">
                                <div class="flex items-center justify-between">
                                    <span
                                        class="rounded-md bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-sky-700 dark:bg-sky-950/60 dark:text-sky-300">TKP</span>
                                    <span
                                        class="text-[11px] font-semibold text-slate-400">{{ $dashboard['tkp_percent'] }}%</span>
                                </div>
                                <p class="mt-2 text-2xl font-black tabular-nums text-slate-900 dark:text-white"
                                    data-count="{{ $dashboard['tkp'] }}">{{ number_format($dashboard['tkp']) }}</p>
                                <p class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Tempat Khusus
                                    Parkir</p>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Proportion Bar -->
                    <div class="mt-5 pt-3 border-t border-slate-100 dark:border-slate-800">
                        <div class="h-2.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800 flex">
                            <div class="h-full bg-blue-600 rounded-l-full"
                                style="width: {{ $dashboard['tju_percent'] }}%"
                                title="TJU: {{ number_format($dashboard['tju']) }} titik"></div>
                            <div class="h-full bg-sky-400 rounded-r-full"
                                style="width: {{ $dashboard['tkp_percent'] }}%"
                                title="TKP: {{ number_format($dashboard['tkp']) }} titik"></div>
                        </div>
                        <div
                            class="mt-2 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                            <span class="flex items-center gap-1.5"><span
                                    class="size-2 rounded-full bg-blue-600"></span>{{ number_format($dashboard['tju']) }}
                                Tepi Jalan Umum (TJU)</span>
                            <span class="flex items-center gap-1.5"><span
                                    class="size-2 rounded-full bg-sky-400"></span>{{ number_format($dashboard['tkp']) }}
                                Tempat Khusus Parkir (TKP)</span>
                        </div>
                    </div>
                </article>

                <!-- 3. Korlap (Koordinator Lapangan) Card -->
                <article
                    class="reveal rounded-3xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/60 lg:col-span-3 dark:border-slate-800 dark:bg-slate-900 dark:hover:shadow-black/30">
                    <div class="flex items-start justify-between">
                        <span
                            class="flex size-11 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        </span>
                        <span
                            class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">Pengawas</span>
                    </div>
                    <p class="mt-5 text-3xl font-extrabold tabular-nums text-slate-900 dark:text-white"
                        data-count="{{ $dashboard['korlap'] }}">{{ number_format($dashboard['korlap']) }}</p>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mt-1">Koordinator Lapangan
                    </p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Pengawas resmi operasional perparkiran
                        di {{ $dashboard['kecamatan'] }} kecamatan</p>
                </article>

                <!-- 4. Merchant Terdaftar Card -->
                <article
                    class="reveal rounded-3xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/60 lg:col-span-3 dark:border-slate-800 dark:bg-slate-900 dark:hover:shadow-black/30">
                    <div class="flex items-start justify-between">
                        <span
                            class="flex size-11 items-center justify-center rounded-2xl bg-teal-100 text-teal-600 dark:bg-teal-500/10 dark:text-teal-400">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75-.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.672 3h12.656a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72m-13.5 0c.328 0 .644-.055.938-.155m11.624 0c.328.1.644.155.938.155" />
                            </svg>
                        </span>
                        <span
                            class="rounded-full bg-teal-50 px-2.5 py-0.5 text-[10px] font-bold text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">QRIS
                            Aktif</span>
                    </div>
                    <p class="mt-5 text-3xl font-extrabold tabular-nums text-slate-900 dark:text-white"
                        data-count="{{ $dashboard['merchant'] }}">{{ number_format($dashboard['merchant']) }}</p>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mt-1">Merchant Terdaftar
                    </p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Akun merchant QRIS resmi terhubung ke
                        kas daerah</p>
                </article>

                <!-- 5. Transaksi Non-Tunai Card -->
                <article
                    class="reveal rounded-3xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/60 lg:col-span-3 dark:border-slate-800 dark:bg-slate-900 dark:hover:shadow-black/30">
                    <div class="flex items-start justify-between">
                        <span
                            class="flex size-11 items-center justify-center rounded-2xl bg-violet-100 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                            </svg>
                        </span>
                        <span
                            class="rounded-full bg-violet-50 px-2.5 py-0.5 text-[10px] font-bold text-violet-700 dark:bg-violet-950/60 dark:text-violet-300">Digital</span>
                    </div>
                    <p class="mt-5 text-3xl font-extrabold tabular-nums text-slate-900 dark:text-white"
                        data-count="{{ $dashboard['non_tunai'] }}">{{ number_format($dashboard['non_tunai']) }}</p>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mt-1">Transaksi QRIS</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Pembayaran retribusi non-tunai langsung
                        via QRIS jukir</p>
                </article>

                <!-- 6. Potensi Harian Card -->
                <article
                    class="reveal rounded-3xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-200/60 lg:col-span-3 dark:border-slate-800 dark:bg-slate-900 dark:hover:shadow-black/30">
                    <div class="flex items-start justify-between">
                        <span
                            class="flex size-11 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                            </svg>
                        </span>
                        <span
                            class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">Target
                            PAD</span>
                    </div>
                    <p class="mt-5 text-3xl font-extrabold tabular-nums text-slate-900 dark:text-white"><span
                            class="text-lg align-top">Rp</span><span
                            data-count="{{ (int) $dashboard['potensi'] }}">{{ number_format($dashboard['potensi'], 0, ',', '.') }}</span>
                    </p>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mt-1">Potensi Harian</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Kapasitas retribusi per hari dari
                        seluruh juru parkir</p>
                </article>
            </div>
        </div>
    </section>

    <!-- ============================== 4. CARA BAYAR + VIDEO ============================== -->
    <section id="panduan" class="relative overflow-hidden bg-slate-950 py-20 text-slate-300 sm:py-28">
        <div
            class="bg-grid absolute inset-0 opacity-25 [mask-image:radial-gradient(ellipse_at_center,black_30%,transparent_70%)]">
        </div>
        <div
            class="absolute -top-32 left-1/2 -z-0 h-96 w-[48rem] -translate-x-1/2 rounded-full bg-gradient-to-tr from-blue-600/25 via-sky-500/15 to-emerald-400/10 blur-3xl">
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Section Header (Centered) -->
            <div class="reveal mx-auto max-w-3xl text-center">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-sky-400/30 bg-sky-500/10 px-3.5 py-1 text-xs font-semibold text-sky-300 backdrop-blur">
                    <span class="size-2 rounded-full bg-sky-400 animate-pulse"></span>
                    Panduan Pembayaran QRIS
                </span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-5xl">
                    Tiga langkah mudah, tanpa uang kembalian.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-slate-400 sm:text-lg">
                    Pembayaran retribusi parkir lewat QRIS lebih cepat, transparan, dan tercatat otomatis langsung ke
                    kas daerah Kota Mataram tanpa biaya admin tambahan.
                </p>
            </div>

            <!-- 3 Steps Grid (Horizontal 3 Columns) -->
            <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Step 1 -->
                <div
                    class="reveal group relative flex flex-col justify-between rounded-3xl border border-white/10 bg-white/[0.03] p-7 backdrop-blur transition-all duration-300 hover:-translate-y-1 hover:border-blue-500/40 hover:bg-white/[0.06] hover:shadow-xl hover:shadow-blue-500/10">
                    <div>
                        <div class="flex items-center justify-between">
                            <span
                                class="flex size-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-blue-600 to-sky-500 text-sm font-black text-white shadow-md shadow-blue-500/25">
                                01
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tahap 1</span>
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-white group-hover:text-sky-300 transition-colors">
                            Parkir di Titik Resmi
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-400">
                            Cek titik parkir resmi melalui peta SIJUKIR dan pastikan juru parkir mengenakan rompi
                            standar serta kartu tanda pengenal resmi Dinas Perhubungan.
                        </p>
                    </div>
                    <div class="mt-6 flex items-center gap-2 text-xs font-semibold text-sky-400">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>Periksa identitas juru parkir</span>
                    </div>
                </div>

                <!-- Step 2 -->
                <div
                    class="reveal group relative flex flex-col justify-between rounded-3xl border border-white/10 bg-white/[0.03] p-7 backdrop-blur transition-all duration-300 hover:-translate-y-1 hover:border-sky-500/40 hover:bg-white/[0.06] hover:shadow-xl hover:shadow-sky-500/10">
                    <div>
                        <div class="flex items-center justify-between">
                            <span
                                class="flex size-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-sky-500 to-emerald-400 text-sm font-black text-white shadow-md shadow-sky-500/25">
                                02
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tahap 2</span>
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-white group-hover:text-emerald-300 transition-colors">
                            Scan QRIS Petugas
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-400">
                            Buka aplikasi m-Banking bank apa saja atau e-Wallet favorit Anda (GoPay, OVO, Dana,
                            ShopeePay, dll), lalu arahkan kamera ke barcode QRIS juru parkir.
                        </p>
                    </div>
                    <div class="mt-6 flex items-center gap-2 text-xs font-semibold text-emerald-400">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                        </svg>
                        <span>Mendukung seluruh aplikasi QRIS</span>
                    </div>
                </div>

                <!-- Step 3 -->
                <div
                    class="reveal group relative flex flex-col justify-between rounded-3xl border border-white/10 bg-white/[0.03] p-7 backdrop-blur transition-all duration-300 hover:-translate-y-1 hover:border-indigo-500/40 hover:bg-white/[0.06] hover:shadow-xl hover:shadow-indigo-500/10 sm:col-span-2 lg:col-span-1">
                    <div>
                        <div class="flex items-center justify-between">
                            <span
                                class="flex size-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-emerald-500 to-teal-400 text-sm font-black text-white shadow-md shadow-emerald-500/25">
                                03
                            </span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tahap 3</span>
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-white group-hover:text-teal-300 transition-colors">
                            Pembayaran Tercatat
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-slate-400">
                            Transaksi retribusi (Motor Rp1.000 / Mobil Rp2.000) terkonfirmasi seketika. Uang langsung
                            masuk kas daerah dan tercatat transparan di dashboard SIJUKIR.
                        </p>
                    </div>
                    <div class="mt-6 flex items-center gap-2 text-xs font-semibold text-teal-400">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>100% masuk kas PAD Kota Mataram</span>
                    </div>
                </div>
            </div>

            <!-- Video Showcase Section (Centered Theater Screen with Dead-Center Play Button) -->
            <div class="reveal mt-16 lg:mt-20">
                <div class="relative mx-auto max-w-4xl" x-data="{ playing: false }">
                    <!-- Ambient Glow Backdrop -->
                    <div
                        class="absolute -inset-4 rounded-[2.5rem] bg-gradient-to-tr from-blue-600/35 via-sky-500/25 to-indigo-500/20 blur-2xl">
                    </div>

                    <!-- Video Card Frame -->
                    <div class="relative overflow-hidden rounded-3xl border border-white/15 bg-slate-900 shadow-2xl">
                        <div class="aspect-video w-full">
                            <template x-if="!playing">
                                <button type="button" @click="playing = true"
                                    class="group relative block size-full text-left focus:outline-none cursor-pointer">
                                    <!-- Thumbnail Image (Absolute Inset-0) -->
                                    <img src="https://i.ytimg.com/vi/QVCUXjB5mpo/hqdefault.jpg" width="480" height="360" decoding="async"
                                        alt="Parkir Digital Menggunakan QRIS di Kota Mataram"
                                        class="absolute inset-0 size-full object-cover opacity-80 transition duration-500 group-hover:scale-105 group-hover:opacity-90"
                                        loading="lazy">

                                    <!-- Dark Gradient Overlay -->
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/25 to-transparent">
                                    </div>

                                    <!-- Centered Play Button (Dead-center absolute) -->
                                    <div
                                        class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-10 flex size-20 items-center justify-center rounded-full bg-white text-blue-600 shadow-2xl ring-8 ring-white/25 transition-all duration-300 group-hover:scale-110 group-hover:ring-white/40">
                                        <svg class="ml-1 size-8" viewBox="0 0 24 24" fill="currentColor">
                                            <path
                                                d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.347a1.125 1.125 0 0 1 0 1.972l-11.54 6.347a1.125 1.125 0 0 1-1.667-.986V5.653Z" />
                                        </svg>
                                    </div>

                                    <!-- Video Title & Details -->
                                    <div
                                        class="absolute bottom-5 left-6 right-6 z-10 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2">
                                        <div>
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-red-600/90 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur">
                                                <svg class="size-3" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z" />
                                                </svg>
                                                YouTube
                                            </span>
                                            <h4 class="mt-1.5 text-base sm:text-lg font-bold text-white drop-shadow">
                                                PARKIR DIGITAL MENGGUNAKAN QRIS DI KOTA MATARAM
                                            </h4>
                                            <p class="text-xs text-slate-300">UPTD Pengelolaan Perparkiran Dinas
                                                Perhubungan Kota Mataram</p>
                                        </div>
                                        <span class="text-xs font-semibold text-sky-300 group-hover:underline">
                                            Tonton Video &rarr;
                                        </span>
                                    </div>
                                </button>
                            </template>
                            <template x-if="playing">
                                <iframe class="size-full"
                                    src="https://www.youtube-nocookie.com/embed/QVCUXjB5mpo?autoplay=1"
                                    title="PARKIR DIGITAL MENGGUNAKAN QRIS DI KOTA MATARAM"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen></iframe>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================== 5. PENCAPAIAN ============================== -->
    <section id="achievement" class="py-20 sm:py-28" x-data="{ view: 'chart' }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
                <div>
                    <span class="eyebrow">Pencapaian {{ date('Y') }}</span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                        Realisasi retribusi parkir</h2>
                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400">
                        Data diperbarui per <span
                            class="font-semibold text-slate-700 dark:text-slate-300">{{ date('d M Y', strtotime($max_update ?? now())) }}</span>
                    </p>
                </div>
                <div
                    class="inline-flex rounded-full border border-slate-200 bg-slate-100 p-1 text-sm font-semibold dark:border-slate-800 dark:bg-slate-900">
                    <button type="button" @click="view = 'chart'"
                        class="rounded-full px-4 py-1.5 transition cursor-pointer"
                        :class="view === 'chart' ? 'bg-white text-slate-900 shadow-sm dark:bg-slate-700 dark:text-white' :
                            'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'">Grafik</button>
                    <button type="button" @click="view = 'table'"
                        class="rounded-full px-4 py-1.5 transition cursor-pointer"
                        :class="view === 'table' ? 'bg-white text-slate-900 shadow-sm dark:bg-slate-700 dark:text-white' :
                            'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'">Tabel</button>
                </div>
            </div>

            <div class="mt-10 grid gap-4 lg:grid-cols-3">
                <!-- Summary Card w/ Radial Progress -->
                <div
                    class="reveal rounded-3xl border border-slate-200 bg-white p-8 dark:border-slate-800 dark:bg-slate-900">
                    <div class="relative mx-auto size-48">
                        <svg class="size-full -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="52" fill="none" stroke-width="12"
                                class="stroke-slate-100 dark:stroke-slate-800" />
                            <circle cx="60" cy="60" r="52" fill="none" stroke-width="12"
                                stroke-linecap="round" stroke="url(#achievement-grad)" stroke-dasharray="326.7"
                                :stroke-dashoffset="326.7 - (326.7 * progress / 100)"
                                class="transition-[stroke-dashoffset] duration-[1.5s] ease-out" />
                            <defs>
                                <linearGradient id="achievement-grad" x1="0" x2="1">
                                    <stop offset="0%" stop-color="#2563eb" />
                                    <stop offset="100%" stop-color="#0ea5e9" />
                                </linearGradient>
                            </defs>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-4xl font-extrabold tabular-nums text-slate-900 dark:text-white"><span
                                    x-text="progress.toFixed(2)">{{ number_format($persentase, 2) }}</span>%</span>
                            <span class="text-xs font-medium text-slate-500 dark:text-slate-400">dari target</span>
                        </div>
                    </div>

                    <dl class="mt-8 space-y-4">
                        <div
                            class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3 dark:bg-slate-800/60">
                            <dt class="text-sm text-slate-500 dark:text-slate-400">Target {{ date('Y') }}</dt>
                            <dd class="font-bold tabular-nums text-slate-900 dark:text-white">
                                Rp{{ number_format($targets->target ?? 0, 0, ',', '.') }}</dd>
                        </div>
                        <div
                            class="flex items-center justify-between rounded-2xl bg-blue-50 px-4 py-3 dark:bg-blue-950/40">
                            <dt class="text-sm text-blue-700 dark:text-blue-300">Pencapaian</dt>
                            <dd class="font-bold tabular-nums text-blue-700 dark:text-blue-300">
                                Rp{{ number_format($total, 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <p class="mt-6 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                        <span class="font-semibold text-slate-700 dark:text-slate-300">Catatan:</span> Data pencapaian
                        termasuk pendapatan yang ditangguhkan pada tahun sebelumnya sebesar <strong
                            class="text-slate-700 dark:text-slate-300">Rp{{ number_format($ditangguhkan_sebelum, 0, ',', '.') }}</strong>
                        dan dikurangi pendapatan yang ditangguhkan ke tahun setelahnya sebesar <strong
                            class="text-slate-700 dark:text-slate-300">Rp{{ number_format($ditangguhkan_setelah, 0, ',', '.') }}</strong>.
                    </p>
                </div>

                <!-- Chart / Table Container -->
                <div
                    class="reveal rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 lg:col-span-2 dark:border-slate-800 dark:bg-slate-900">
                    <!-- Interactive Bar Chart -->
                    <div x-show="view === 'chart'" x-transition.opacity>
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white">Pendapatan Bulanan
                                {{ date('Y') }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">hover batang untuk nominal detail</p>
                        </div>
                        <div
                            class="mt-8 flex h-72 items-end gap-2 sm:gap-4 border-b border-slate-100 pb-2 dark:border-slate-800">
                            <template x-for="m in months" :key="m.name">
                                <div class="group relative flex h-full flex-1 flex-col items-center justify-end gap-2">
                                    <div class="pointer-events-none absolute -top-2 z-10 -translate-y-full whitespace-nowrap rounded-lg bg-slate-900 px-2.5 py-1.5 text-xs font-semibold text-white opacity-0 shadow-lg transition group-hover:opacity-100 dark:bg-white dark:text-slate-900"
                                        x-text="'Rp ' + m.total.toLocaleString('id-ID')"></div>
                                    <div class="w-full rounded-t-xl bg-gradient-to-t from-blue-600 to-sky-400 transition-all duration-1000 ease-out group-hover:from-blue-700 group-hover:to-sky-500"
                                        :style="`height: ${chartReady ? Math.max((m.total / maxMonth) * 100, 4) : 0}%`">
                                    </div>
                                    <span class="text-[11px] font-medium text-slate-500 dark:text-slate-400"
                                        x-text="m.name.slice(0, 3)"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Interactive Data Table -->
                    <div x-show="view === 'table'" x-cloak x-transition.opacity class="-mx-2 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr
                                    class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500 dark:border-slate-800 dark:text-slate-400">
                                    <th class="px-3 py-3 font-semibold">Tahun</th>
                                    <th class="px-3 py-3 font-semibold">Bulan</th>
                                    <th class="px-3 py-3 text-right font-semibold">Total</th>
                                    <th class="px-3 py-3 font-semibold">Kontribusi %</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                @forelse ($pendapatan as $item)
                                    <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                        <td class="px-3 py-3 font-medium text-slate-900 dark:text-white">
                                            {{ $item->tahun }}</td>
                                        <td class="px-3 py-3 font-medium text-slate-900 dark:text-white">
                                            {{ date('F', mktime(0, 0, 0, (int) $item->bulan, 1)) }}</td>
                                        <td class="px-3 py-3 text-right tabular-nums text-slate-900 dark:text-white">
                                            Rp{{ number_format($item->total, 0, ',', '.') }}</td>
                                        <td class="px-3 py-3">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="h-1.5 w-24 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                                    <div class="h-full rounded-full bg-blue-500"
                                                        style="width: {{ $targets->target > 0 ? min(($item->total / $targets->target) * 100 * 5, 100) : 0 }}%">
                                                    </div>
                                                </div>
                                                <span class="tabular-nums text-xs text-slate-500 dark:text-slate-400">
                                                    {{ number_format($targets->target > 0 ? ($item->total / $targets->target) * 100 : 0, 2) }}%
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-3 py-6 text-center text-sm text-slate-500">Belum
                                            ada data pencapaian pada tahun ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr
                                    class="border-t-2 border-slate-200 font-bold text-slate-900 dark:border-slate-700 dark:text-white">
                                    <td class="px-3 py-3" colspan="2">Total Realisasi</td>
                                    <td class="px-3 py-3 text-right tabular-nums">
                                        Rp{{ number_format($pendapatan->sum('total'), 0, ',', '.') }}</td>
                                    <td class="px-3 py-3 text-xs tabular-nums text-blue-600 dark:text-blue-400">
                                        {{ number_format($targets->target > 0 ? ($pendapatan->sum('total') / $targets->target) * 100 : 0, 2) }}%
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================== 6. PETA AREA PARKIR ============================== -->
    <section id="area" class="bg-slate-50 py-20 sm:py-28 dark:bg-slate-900/40">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="reveal mx-auto max-w-3xl text-center">
                <span class="eyebrow">Area Parkir</span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                    Temukan titik parkir resmi di sekitar Anda</h2>
                <p class="mt-4 text-slate-600 dark:text-slate-400">Pastikan Anda parkir di lokasi resmi dan membayar
                    retribusi kepada juru parkir yang terdaftar.</p>
            </div>

            <div
                class="reveal relative mt-12 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/30">
                <!-- Filter & Search Toolbar -->
                <div class="space-y-3 border-b border-slate-200 p-4 dark:border-slate-800">
                    <!-- Row 1: Tipe, Jenis Lokasi (TJU/TKP), Kategori, Kecamatan -->
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label for="filter-tipe"
                                class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Tampilkan
                            </label>
                            <select id="filter-tipe"
                                class="field rounded-full py-2 px-4 text-xs font-semibold cursor-pointer">
                                <option value="semua">Semua Lokasi</option>
                                <option value="retribusi_parkir">Retribusi Parkir</option>
                                <option value="pajak_parkir">Pajak Parkir</option>
                            </select>
                        </div>

                        <div>
                            <label for="filter-jenis-lokasi"
                                class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Jenis Lokasi
                            </label>
                            <select id="filter-jenis-lokasi"
                                class="field rounded-full py-2 px-4 text-xs font-semibold cursor-pointer">
                                <option value="">Semua Jenis (TJU &amp; TKP)</option>
                                <option value="TJU">TJU (Tepi Jalan Umum)</option>
                                <option value="TKP">TKP (Tempat Khusus Parkir)</option>
                            </select>
                        </div>

                        <div>
                            <label for="filter-kategori"
                                class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Kategori
                            </label>
                            <select id="filter-kategori"
                                class="field rounded-full py-2 px-4 text-xs font-semibold cursor-pointer">
                                <option value="">Semua Kategori</option>
                                <option value="Tepi Jalan Umum">Tepi Jalan Umum (TJU)</option>
                                <option value="Pertokoan (TJU)">Pertokoan (TJU)</option>
                                <option value="Pasar (TKP)">Pasar (TKP)</option>
                                <option value="Taman & Wisata (TKP)">Taman &amp; Wisata (TKP)</option>
                                <option value="TKP Khusus/Pelataran">TKP Khusus/Pelataran</option>
                            </select>
                        </div>

                        <div>
                            <label for="filter-kecamatan"
                                class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Kecamatan
                            </label>
                            <select id="filter-kecamatan"
                                class="field rounded-full py-2 px-4 text-xs font-semibold cursor-pointer">
                                <option value="">Semua Kecamatan</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 2: Nama Jalan, Cari Titik, Mode Toggle -->
                    <div class="grid grid-cols-1 gap-3 lg:grid-cols-12 lg:items-end">
                        <!-- Filter Nama Jalan -->
                        <div class="lg:col-span-5">
                            <label for="filter-jalan"
                                class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Nama Jalan (Lokasi Parkir)
                            </label>
                            <select id="filter-jalan"
                                class="field rounded-full py-2 px-4 text-xs font-semibold cursor-pointer">
                                <option value="">Semua Nama Jalan</option>
                            </select>
                        </div>

                        <!-- Search Input -->
                        <div class="lg:col-span-5">
                            <label for="map-search-input"
                                class="mb-1 block text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                                Cari Titik / Lokasi
                            </label>
                            <div class="relative">
                                <svg class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-slate-400"
                                    fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                                <input type="text" id="map-search-input" placeholder="Ketik nama titik atau nama jalan…"
                                    autocomplete="off" class="field rounded-full py-2 pl-10 pr-4 text-xs">
                                <div id="map-search-results"
                                    class="hidden absolute inset-x-0 top-full z-[1000] mt-2 max-h-64 overflow-y-auto rounded-2xl border border-slate-200 bg-white p-1.5 shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                                </div>
                            </div>
                        </div>

                        <!-- View Mode Toggle (Cluster vs Heatmap) -->
                        <div class="flex lg:col-span-2 lg:justify-end">
                            <div class="inline-flex w-full lg:w-auto justify-center p-1 bg-slate-100 dark:bg-slate-800 rounded-full shrink-0">
                                <button type="button" id="guest-btn-markers"
                                    class="flex-1 lg:flex-none px-3 py-1.5 text-xs font-semibold rounded-full bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs cursor-pointer transition-all">
                                    📌 Cluster
                                </button>
                                <button type="button" id="guest-btn-heat"
                                    class="flex-1 lg:flex-none px-3 py-1.5 text-xs font-semibold rounded-full text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer transition-all">
                                    🔥 Heatmap
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Summary & Reset -->
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-2.5 dark:border-slate-800">
                        <small id="map-filter-summary" class="text-xs text-slate-500 dark:text-slate-400"></small>
                        <button type="button" id="btn-reset-filter"
                            class="hidden inline-flex items-center gap-1.5 rounded-full border border-slate-300 bg-white px-3 py-1 text-xs font-semibold text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 cursor-pointer">
                            <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                            Reset Filter
                        </button>
                    </div>
                </div>

                <!-- Leaflet Map Container -->
                <div class="relative isolate z-0">
                    <div id="map" class="h-[650px] w-full" style="min-height: 550px;"></div>

                    <!-- Bottom Status Overlay -->
                    <div
                        class="pointer-events-none absolute inset-x-4 bottom-4 z-[500] flex flex-wrap items-end justify-between gap-3">
                        <div
                            class="pointer-events-auto flex items-center gap-4 rounded-2xl border border-slate-200 bg-white/90 px-4 py-2.5 text-xs font-medium text-slate-700 shadow-lg backdrop-blur dark:border-slate-700 dark:bg-slate-900/90 dark:text-slate-200">
                            <span class="flex items-center gap-2"><span
                                    class="size-3 rounded-full bg-blue-600 ring-2 ring-white dark:ring-slate-900"></span>Retribusi
                                Parkir</span>
                            <span class="flex items-center gap-2"><span
                                    class="size-3 rounded-full bg-rose-500 ring-2 ring-white dark:ring-slate-900"></span>Pajak
                                Parkir</span>
                            <span class="hidden text-slate-400 dark:text-slate-500 sm:inline">·</span>
                            <span class="hidden text-slate-600 dark:text-slate-300 sm:inline"><span id="visible-count-badge"
                                    class="font-bold text-slate-900 dark:text-white">0</span> lokasi ditampilkan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================== 7. TENTANG KAMI ============================== -->
    <section id="about" class="py-20 sm:py-28">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div class="reveal">
                <span class="eyebrow">Tentang Kami</span>
                <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">UPTD
                    Pengelolaan Perparkiran</h2>
                <p class="mt-2 font-medium text-blue-600 dark:text-blue-400">Dinas Perhubungan Kota Mataram</p>
                <div class="mt-6 space-y-4 leading-relaxed text-slate-600 dark:text-slate-400">
                    <p>Unit Pelaksana Teknis Dinas yang bertugas mengelola perparkiran di Kota Mataram, baik secara
                        manajemen pembukuan dan pencatatan maupun pengelolaan di lapangan. UPTD Parkir menerima
                        pendaftaran masyarakat yang ingin menjadi juru parkir resmi serta bertugas menarik dan
                        mengumpulkan retribusi parkir.</p>
                    <p>Penarikan retribusi kini menerapkan mekanisme <strong
                            class="text-slate-900 dark:text-white">Non-Tunai</strong> dengan <mark
                            class="rounded bg-sky-100 px-1 text-sky-800 font-bold dark:bg-sky-500/20 dark:text-sky-300">QRIS
                            (Quick Response Code Indonesian Standard)</mark> agar lebih mudah, transparan, dan
                        meningkatkan capaian PAD demi menunjang pembangunan Kota Mataram.</p>
                </div>

                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    <div
                        class="flex gap-3 rounded-2xl border border-slate-200 p-4 sm:col-span-2 dark:border-slate-800">
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alamat</p>
                            <p class="mt-0.5 text-sm font-medium text-slate-800 dark:text-slate-200">Jl. Ahmad Yani No.
                                9 Sayang-sayang, Cakranegara, Kota Mataram</p>
                        </div>
                    </div>
                    <a href="https://wa.me/62817797970" target="_blank" rel="noopener noreferrer"
                        class="group flex gap-3 rounded-2xl border border-slate-200 p-4 transition hover:border-emerald-300 hover:bg-emerald-50/50 dark:border-slate-800 dark:hover:border-emerald-500/40 dark:hover:bg-emerald-50/5">
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-white shadow-sm shadow-emerald-500/20">
                            <svg class="size-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.652-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.414z" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">WhatsApp</p>
                            <p
                                class="mt-0.5 text-sm font-medium text-slate-800 group-hover:text-emerald-600 dark:text-slate-200 dark:group-hover:text-emerald-400">
                                081-779-7970</p>
                        </div>
                    </a>
                    <a href="https://www.instagram.com/dishub_mataram/" target="_blank" rel="noopener noreferrer"
                        class="group flex gap-3 rounded-2xl border border-slate-200 p-4 transition hover:border-pink-300 hover:bg-pink-50/50 dark:border-slate-800 dark:hover:border-pink-500/40 dark:hover:bg-pink-50/5">
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-tr from-amber-400 via-pink-500 to-violet-600 text-white">
                            <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="currentColor">
                                <rect x="3" y="3" width="18" height="18" rx="5" />
                                <circle cx="12" cy="12" r="4" />
                                <circle cx="17.5" cy="6.5" r="0.75" fill="currentColor" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Instagram</p>
                            <p
                                class="mt-0.5 text-sm font-medium text-slate-800 group-hover:text-pink-600 dark:text-slate-200 dark:group-hover:text-pink-400">
                                @dishub_mataram</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="reveal relative isolate z-0 overflow-hidden rounded-3xl border border-slate-200 shadow-lg dark:border-slate-800">
                <div id="about-map" class="h-full min-h-[420px] w-full" role="region"
                    aria-label="Peta Lokasi Kantor Dinas Perhubungan Kota Mataram"></div>
            </div>
        </div>
    </section>

    <!-- ============================== 8. CTA PENGADUAN ============================== -->
    <section class="px-4 pb-20 sm:px-6 sm:pb-28 lg:px-8">
        <div
            class="reveal relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-slate-900 px-6 py-14 sm:px-14 dark:bg-slate-900 dark:ring-1 dark:ring-slate-800">
            <div class="bg-grid absolute inset-0 opacity-20"></div>
            <div class="absolute -bottom-24 -left-24 size-72 rounded-full bg-sky-500/30 blur-3xl"></div>
            <div class="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Menemukan tarif tidak
                        sesuai atau juru parkir tanpa atribut?</h2>
                    <p class="mt-3 text-slate-400">Laporkan kepada kami. Data diri Anda dijaga kerahasiaannya sesuai UU
                        No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.</p>
                </div>
                <button type="button" @click="reportOpen = true"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-6 py-3.5 text-sm font-bold text-slate-900 shadow-lg transition hover:scale-[1.02] hover:bg-slate-100 cursor-pointer">
                    Buat Pengaduan
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </div>
        </div>
    </section>
</main>

@push('scripts')
    <script>
        let markerGroup;
        let leafletMap;
        let guestHeatLayer = null;
        let guestMapMode = 'cluster';
        let mapBooted = false;
        let aboutMapBooted = false;
        const allMarkers = [];
        let locationsData = @json($loc ?? []);
        let pajakParkirData = @json($pajakParkir ?? []);

        const GUEST_MAP_CACHE = 'sijukir_guest_map_cache_v2';
        const GUEST_MAP_ETAG = 'sijukir_guest_map_etag_v2';

        async function fetchGuestMapData() {
            if (locationsData.length || pajakParkirData.length) {
                return { loc: locationsData, pajakParkir: pajakParkirData };
            }

            const cached = localStorage.getItem(GUEST_MAP_CACHE);
            const etag = localStorage.getItem(GUEST_MAP_ETAG);

            try {
                const headers = {};
                if (etag && cached) {
                    headers['If-None-Match'] = etag;
                }

                const res = await fetch(@json(route('guest.map-data')), { headers });

                if (res.status === 304 && cached) {
                    return JSON.parse(cached);
                }

                if (res.ok) {
                    const data = await res.json();
                    const newEtag = res.headers.get('ETag');
                    if (newEtag) localStorage.setItem(GUEST_MAP_ETAG, newEtag);
                    try {
                        localStorage.setItem(GUEST_MAP_CACHE, JSON.stringify(data));
                    } catch (e) {}
                    return data;
                }
            } catch (err) {
                if (cached) {
                    try { return JSON.parse(cached); } catch (e) {}
                }
            }

            return { loc: [], pajakParkir: [] };
        }

        function bootLandingMap() {
            if (!window.loadLeaflet) {
                setTimeout(bootLandingMap, 50);
                return;
            }
            if (mapBooted) return;
            const mapElement = document.getElementById('map');
            if (!mapElement) return;
            mapBooted = true;

            Promise.all([
                window.loadLeaflet({ fullscreen: true, heat: true, cluster: true }),
                fetchGuestMapData(),
            ]).then(([, payload]) => {
                locationsData = payload.loc || [];
                pajakParkirData = payload.pajakParkir || [];
                initLeafletMap();
            });
        }

        function bootAboutMap() {
            if (!window.loadLeaflet) {
                setTimeout(bootAboutMap, 50);
                return;
            }
            if (aboutMapBooted) return;
            const aboutMapElement = document.getElementById('about-map');
            if (!aboutMapElement) return;
            aboutMapBooted = true;

            window.loadLeaflet({ fullscreen: true }).then(() => {
                initAboutLeafletMap();
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            const areaSection = document.getElementById('area');
            if (areaSection) {
                if (window.location.hash === '#area') {
                    bootLandingMap();
                } else {
                    const ioArea = new IntersectionObserver((entries) => {
                        if (entries.some(e => e.isIntersecting)) {
                            ioArea.disconnect();
                            bootLandingMap();
                        }
                    }, { rootMargin: '350px 0px' });
                    ioArea.observe(areaSection);
                }
            }

            const aboutSection = document.getElementById('about');
            if (aboutSection) {
                if (window.location.hash === '#about') {
                    bootAboutMap();
                } else {
                    const ioAbout = new IntersectionObserver((entries) => {
                        if (entries.some(e => e.isIntersecting)) {
                            ioAbout.disconnect();
                            bootAboutMap();
                        }
                    }, { rootMargin: '350px 0px' });
                    ioAbout.observe(aboutSection);
                }
            }
        });

        function initAboutLeafletMap() {
            const aboutMapElement = document.getElementById('about-map');
            if (!aboutMapElement || typeof L === 'undefined') return;

            const officePosition = [-8.566331389459338, 116.13512979257797];

            const aboutMap = L.map(aboutMapElement, {
                scrollWheelZoom: false,
                fullscreenControl: true,
                fullscreenControlOptions: {
                    position: 'topleft'
                }
            }).setView(officePosition, 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(aboutMap);

            const officeIcon = L.divIcon({
                className: 'office-location-marker',
                html: '<span><svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg></span>',
                iconSize: [36, 36],
                iconAnchor: [18, 18],
                popupAnchor: [0, -18]
            });

            const popupContent = `
                <div class="p-1 font-sans">
                    <h6 class="font-bold text-sm text-slate-900 dark:text-white leading-snug">Dinas Perhubungan Kota Mataram</h6>
                    <p class="mt-0.5 text-xs font-medium text-blue-600 dark:text-blue-400">UPTD Pengelolaan Perparkiran</p>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-300">Jl. Ahmad Yani No. 9 Sayang-sayang Cakranegara, Kota Mataram</p>
                    <a href="https://www.openstreetmap.org/?mlat=-8.566331389459338&mlon=116.13512979257797#map=17/-8.566331389459338/116.13512979257797"
                        target="_blank" rel="noopener noreferrer"
                        class="mt-2 inline-block text-xs font-semibold text-blue-600 hover:underline dark:text-blue-400">Buka di OpenStreetMap &rarr;</a>
                </div>
            `;

            L.marker(officePosition, {
                icon: officeIcon,
                title: 'Dinas Perhubungan Kota Mataram'
            }).addTo(aboutMap).bindPopup(popupContent).openPopup();

            setTimeout(() => {
                aboutMap.invalidateSize();
            }, 300);
        }

        function initLeafletMap() {
            const mapElement = document.getElementById('map');
            if (!mapElement || typeof L === 'undefined') return;

            const initialPosition = [-8.58333, 116.11667];

            leafletMap = L.map(mapElement, {
                fullscreenControl: true,
                fullscreenControlOptions: {
                    position: 'topleft'
                }
            }).setView(initialPosition, 13);

            const map = leafletMap;

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            markerGroup = L.markerClusterGroup({
                chunkedLoading: true,
                maxClusterRadius: 40,
                spiderfyOnMaxZoom: true,
                showCoverageOnHover: false
            }).addTo(map);

            addLocationControl(map);
            setMarkers(map);
            initMapFilters(map);
            initSearchInput(map);
            initModeSwitcher(map);

            setTimeout(() => {
                map.invalidateSize();
            }, 300);
        }

        function addLocationControl(map) {
            const LocationControl = L.Control.extend({
                options: {
                    position: 'topright'
                },
                onAdd() {
                    const button = L.DomUtil.create('button',
                        'leaflet-control custom-map-control-button leaflet-location-button');
                    button.type = 'button';
                    button.innerHTML =
                        '<svg class="size-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg> Show Your Current Location';

                    L.DomEvent.disableClickPropagation(button);
                    L.DomEvent.on(button, 'click', () => showCurrentLocation(map, button));

                    return button;
                }
            });

            map.addControl(new LocationControl());
        }

        function showCurrentLocation(map, button) {
            if (!navigator.geolocation) {
                L.popup()
                    .setLatLng(map.getCenter())
                    .setContent("Error: Browser Anda tidak mendukung geolocation.")
                    .openOn(map);
                return;
            }

            if (button) {
                button.disabled = true;
                button.innerHTML =
                    '<svg class="size-4 animate-spin text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg> Locating...';
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    if (button) {
                        button.disabled = false;
                        button.innerHTML =
                            '<svg class="size-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg> Show Your Current Location';
                    }

                    const latLng = [position.coords.latitude, position.coords.longitude];

                    if (window.currentLocationMarker) {
                        map.removeLayer(window.currentLocationMarker);
                    }
                    if (window.currentLocationCircle) {
                        map.removeLayer(window.currentLocationCircle);
                    }

                    window.currentLocationCircle = L.circle(latLng, {
                        radius: position.coords.accuracy || 100,
                        color: '#3b82f6',
                        fillColor: '#3b82f6',
                        fillOpacity: 0.15,
                        weight: 1
                    }).addTo(map);

                    window.currentLocationMarker = L.circleMarker(latLng, {
                        radius: 8,
                        color: '#ffffff',
                        fillColor: '#3b82f6',
                        fillOpacity: 1,
                        weight: 3
                    }).addTo(map).bindPopup('Lokasi Anda saat ini').openPopup();

                    map.setView(latLng, 16);
                },
                (error) => {
                    if (button) {
                        button.disabled = false;
                        button.innerHTML =
                            '<svg class="size-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg> Show Your Current Location';
                    }

                    let errMsg = 'Gagal mengakses lokasi.';
                    if (error.code === error.PERMISSION_DENIED) {
                        errMsg = 'Izin lokasi ditolak oleh browser/perangkat.';
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        errMsg = 'Informasi lokasi tidak tersedia.';
                    } else if (error.code === error.TIMEOUT) {
                        errMsg = 'Waktu permintaan lokasi habis.';
                    }

                    L.popup()
                        .setLatLng(map.getCenter())
                        .setContent(errMsg)
                        .openOn(map);
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        }

        function setMarkers(map) {
            const locations = locationsData;
            const pajakParkir = pajakParkirData;

            const titikParkirIcon = L.icon({
                iconUrl: '/img/marker.png',
                iconSize: [46, 46],
                iconAnchor: [23, 46],
                popupAnchor: [0, -46]
            });

            const pajakParkirIcon = L.divIcon({
                className: 'pajak-parkir-marker',
                html: '<span></span>',
                iconSize: [25, 25],
                iconAnchor: [12.5, 12.5],
                popupAnchor: [0, -12.5]
            });

            locations.forEach(location => {
                const latLng = parseLatLng(location.kord_lat, location.kord_long);
                if (!latLng) return;

                const content = `
                <div class="p-1 font-sans">
                    <h5 class="font-bold text-sm text-slate-900 dark:text-white leading-snug">${escapeHtml(location.titik_parkir ?? '-')}</h5>
                    <div class="mt-1.5 text-xs text-slate-600 dark:text-slate-300 space-y-0.5 leading-relaxed">
                        <div><strong class="text-slate-800 dark:text-slate-100">Lokasi:</strong> ${escapeHtml(location.lokasi_parkir ?? '-')}</div>
                        <div><strong class="text-slate-800 dark:text-slate-100">Kelurahan:</strong> ${escapeHtml(location.kelurahan?.kelurahan ?? '-')}</div>
                        <div><strong class="text-slate-800 dark:text-slate-100">Kecamatan:</strong> ${escapeHtml(location.area?.Kecamatan ?? '-')}</div>
                        <div><strong class="text-slate-800 dark:text-slate-100">Jenis:</strong> ${escapeHtml(location.jenis_lokasi ?? '-')}</div>
                        <div><strong class="text-slate-800 dark:text-slate-100">Waktu:</strong> ${escapeHtml(location.waktu_pelayanan ?? '-')}</div>
                        <div><strong class="text-slate-800 dark:text-slate-100">Status:</strong> <span class="font-bold ${location.status === 'Non-Tunai' ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400'}">${escapeHtml(location.status ?? '-')}</span></div>
                    </div>
                    <a href="/guest/titik/${encodeURIComponent(location.slug)}" target="_blank"
                       class="leaflet-popup-btn mt-2.5 inline-flex w-full items-center justify-center gap-1 rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold !text-white shadow-sm hover:bg-blue-700 hover:!text-white transition"
                       style="color: #ffffff !important; text-decoration: none !important;">Lihat Detail Lokasi &rarr;</a>
                </div>
            `;

                const marker = L.marker(latLng, {
                    icon: titikParkirIcon,
                    title: location.titik_parkir ?? ''
                }).bindPopup(content, {
                    minWidth: 220
                });

                allMarkers.push({
                    type: 'retribusi_parkir',
                    kecamatan: location.area?.Kecamatan ?? '',
                    jenisLokasi: normalizeText(location.jenis_lokasi),
                    category: location.category_tag ?? 'Tepi Jalan Umum',
                    lokasiParkir: String(location.lokasi_parkir ?? '').trim(),
                    lokasiParkirNorm: normalizeText(location.lokasi_parkir),
                    slug: location.slug ?? '',
                    name: location.titik_parkir ?? '',
                    street: location.lokasi_parkir ?? '',
                    marker: marker,
                    latLng: latLng
                });
            });

            pajakParkir.forEach(item => {
                const latLng = parseLatLng(item.latitude, item.longitude);
                if (!latLng) return;

                const content = `
                <div class="p-1 font-sans">
                    <h5 class="font-bold text-sm text-rose-600 dark:text-rose-400">${escapeHtml(item.nama_objek ?? '-')}</h5>
                    <div class="mt-1 text-xs text-slate-600 dark:text-slate-300 space-y-0.5 leading-relaxed">
                        <div><strong class="text-slate-800 dark:text-slate-100">Alamat:</strong> ${escapeHtml(item.alamat_objek ?? '-')}</div>
                        <div><strong class="text-slate-800 dark:text-slate-100">Kecamatan:</strong> ${escapeHtml(item.kecamatan ?? '-')}</div>
                        <div class="mt-1"><span class="inline-block rounded bg-rose-100 dark:bg-rose-500/20 px-2 py-0.5 text-[10px] font-bold text-rose-700 dark:text-rose-300">Pajak Parkir</span></div>
                    </div>
                </div>
            `;

                const marker = L.marker(latLng, {
                    icon: pajakParkirIcon,
                    title: item.nama_objek ?? ''
                }).bindPopup(content, {
                    minWidth: 200
                });

                allMarkers.push({
                    type: 'pajak_parkir',
                    kecamatan: item.kecamatan ?? '',
                    jenisLokasi: '',
                    category: 'Pajak Parkir',
                    lokasiParkir: '',
                    lokasiParkirNorm: '',
                    alamatObjekNorm: normalizeText(item.alamat_objek),
                    slug: '',
                    name: item.nama_objek ?? '',
                    street: item.alamat_objek ?? '',
                    marker: marker,
                    latLng: latLng
                });
            });

            updateFilteredMarkers(map);
        }

        function initMapFilters(map) {
            const filterTipe = document.getElementById('filter-tipe');
            const filterJenisLokasi = document.getElementById('filter-jenis-lokasi');
            const filterKategori = document.getElementById('filter-kategori');
            const filterKecamatan = document.getElementById('filter-kecamatan');
            const filterJalan = document.getElementById('filter-jalan');
            const btnResetFilter = document.getElementById('btn-reset-filter');

            if (filterKecamatan) {
                const kecamatans = new Set();
                locationsData.forEach(loc => {
                    if (loc.area?.Kecamatan) kecamatans.add(loc.area.Kecamatan);
                });
                pajakParkirData.forEach(p => {
                    if (p.kecamatan) kecamatans.add(p.kecamatan);
                });

                Array.from(kecamatans)
                    .sort((a, b) => a.localeCompare(b, 'id'))
                    .forEach(kec => {
                        const opt = document.createElement('option');
                        opt.value = kec;
                        opt.textContent = kec;
                        filterKecamatan.appendChild(opt);
                    });
            }

            if (filterJalan) {
                const jalans = new Set();
                locationsData.forEach(loc => {
                    const jalanNorm = normalizeText(loc.lokasi_parkir);
                    if (jalanNorm) {
                        jalans.add(jalanNorm);
                    }
                });

                Array.from(jalans)
                    .sort((a, b) => a.localeCompare(b, 'id'))
                    .forEach(jalan => {
                        const opt = document.createElement('option');
                        opt.value = jalan;
                        opt.textContent = jalan;
                        filterJalan.appendChild(opt);
                    });
            }

            function syncRetribusiOnlyControls() {
                const isPajakOnly = filterTipe && filterTipe.value === 'pajak_parkir';

                if (filterJenisLokasi) {
                    if (isPajakOnly) {
                        filterJenisLokasi.value = '';
                        filterJenisLokasi.disabled = true;
                        filterJenisLokasi.title = 'Filter TJU/TKP hanya berlaku untuk Retribusi Parkir';
                    } else {
                        filterJenisLokasi.disabled = false;
                        filterJenisLokasi.title = '';
                    }
                }

                if (filterKategori) {
                    if (isPajakOnly) {
                        filterKategori.value = '';
                        filterKategori.disabled = true;
                        filterKategori.title = 'Filter Kategori hanya berlaku untuk Retribusi Parkir';
                    } else {
                        filterKategori.disabled = false;
                        filterKategori.title = '';
                    }
                }
            }

            function handleFilterChange() {
                syncRetribusiOnlyControls();
                applyAllFilters(map);
            }

            if (filterTipe) filterTipe.addEventListener('change', handleFilterChange);
            if (filterJenisLokasi) filterJenisLokasi.addEventListener('change', handleFilterChange);
            if (filterKategori) filterKategori.addEventListener('change', handleFilterChange);
            if (filterKecamatan) filterKecamatan.addEventListener('change', handleFilterChange);
            if (filterJalan) filterJalan.addEventListener('change', handleFilterChange);

            if (btnResetFilter) {
                btnResetFilter.addEventListener('click', () => {
                    if (filterTipe) filterTipe.value = 'semua';
                    if (filterJenisLokasi) {
                        filterJenisLokasi.value = '';
                        filterJenisLokasi.disabled = false;
                        filterJenisLokasi.title = '';
                    }
                    if (filterKategori) {
                        filterKategori.value = '';
                        filterKategori.disabled = false;
                        filterKategori.title = '';
                    }
                    if (filterKecamatan) filterKecamatan.value = '';
                    if (filterJalan) filterJalan.value = '';

                    const searchInput = document.getElementById('map-search-input');
                    const searchDropdown = document.getElementById('map-search-results');
                    if (searchInput) searchInput.value = '';
                    if (searchDropdown) {
                        searchDropdown.innerHTML = '';
                        searchDropdown.classList.add('hidden');
                    }

                    map.closePopup();
                    applyAllFilters(map, true);
                });
            }
        }

        function initModeSwitcher(map) {
            const btnMarkers = document.getElementById('guest-btn-markers');
            const btnHeat = document.getElementById('guest-btn-heat');
            if (!btnMarkers || !btnHeat) return;

            btnMarkers.addEventListener('click', () => {
                guestMapMode = 'cluster';
                btnMarkers.className = 'flex-1 lg:flex-none px-3 py-1.5 text-xs font-semibold rounded-full bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs cursor-pointer transition-all';
                btnHeat.className = 'flex-1 lg:flex-none px-3 py-1.5 text-xs font-semibold rounded-full text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer transition-all';
                applyAllFilters(map);
            });

            btnHeat.addEventListener('click', () => {
                guestMapMode = 'heat';
                btnHeat.className = 'flex-1 lg:flex-none px-3 py-1.5 text-xs font-semibold rounded-full bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs cursor-pointer transition-all';
                btnMarkers.className = 'flex-1 lg:flex-none px-3 py-1.5 text-xs font-semibold rounded-full text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer transition-all';
                applyAllFilters(map);
            });
        }

        function getCurrentFilters() {
            return {
                tipe: document.getElementById('filter-tipe')?.value || 'semua',
                jenisLokasi: normalizeText(document.getElementById('filter-jenis-lokasi')?.value || ''),
                kategori: document.getElementById('filter-kategori')?.value || '',
                kecamatan: document.getElementById('filter-kecamatan')?.value || '',
                jalan: normalizeText(document.getElementById('filter-jalan')?.value || '')
            };
        }

        function applyAllFilters(map, forceFitBounds = false) {
            updateFilteredMarkers(map, getCurrentFilters(), forceFitBounds);
        }

        function updateFilteredMarkers(map, filters = {}, forceFitBounds = false) {
            if (!markerGroup) return;

            const selectedTipe = filters.tipe || 'semua';
            const selectedJenisLokasi = normalizeText(filters.jenisLokasi);
            const selectedKategori = filters.kategori || '';
            const selectedKecamatan = filters.kecamatan || '';
            const selectedJalan = normalizeText(filters.jalan);

            markerGroup.clearLayers();
            if (guestHeatLayer) {
                map.removeLayer(guestHeatLayer);
                guestHeatLayer = null;
            }

            const bounds = [];
            const heatPoints = [];
            let retribusiCount = 0;
            let pajakCount = 0;

            allMarkers.forEach(item => {
                if (selectedTipe !== 'semua' && item.type !== selectedTipe) {
                    return;
                }

                if (selectedKecamatan !== '' && item.kecamatan !== selectedKecamatan) {
                    return;
                }

                if (selectedJenisLokasi !== '') {
                    if (item.type !== 'retribusi_parkir' || item.jenisLokasi !== selectedJenisLokasi) {
                        return;
                    }
                }

                if (selectedKategori !== '' && item.category !== selectedKategori) {
                    return;
                }

                if (selectedJalan !== '') {
                    if (item.type === 'retribusi_parkir') {
                        if (item.lokasiParkirNorm !== selectedJalan) {
                            return;
                        }
                    } else if (!item.alamatObjekNorm.includes(selectedJalan)) {
                        return;
                    }
                }

                bounds.push(item.latLng);
                heatPoints.push([item.latLng[0], item.latLng[1], 0.6]);
                if (guestMapMode === 'cluster') {
                    markerGroup.addLayer(item.marker);
                }

                if (item.type === 'retribusi_parkir') {
                    retribusiCount++;
                } else {
                    pajakCount++;
                }
            });

            if (guestMapMode === 'heat' && heatPoints.length > 0) {
                guestHeatLayer = L.heatLayer(heatPoints, { radius: 25, blur: 18, maxZoom: 16 }).addTo(map);
            }

            const total = retribusiCount + pajakCount;
            const badge = document.getElementById('visible-count-badge');
            if (badge) badge.textContent = total;

            updateFilterSummary(retribusiCount, pajakCount, {
                selectedTipe,
                selectedJenisLokasi,
                selectedKategori,
                selectedKecamatan,
                selectedJalan
            });

            const hasSpatialFilter = selectedKecamatan !== '' || selectedJalan !== '' || selectedJenisLokasi !== '' || selectedKategori !== '' || selectedTipe !== 'semua';
            if (bounds.length > 0 && (hasSpatialFilter || forceFitBounds)) {
                map.fitBounds(bounds, {
                    padding: [30, 30],
                    maxZoom: selectedJalan !== '' ? 16 : 15
                });
            }
        }

        function updateFilterSummary(retribusiCount, pajakCount, activeFilters) {
            const summaryEl = document.getElementById('map-filter-summary');
            const btnResetFilter = document.getElementById('btn-reset-filter');
            const total = retribusiCount + pajakCount;

            if (summaryEl) {
                if (total === 0) {
                    summaryEl.className = 'text-xs font-semibold text-rose-600 dark:text-rose-400';
                    summaryEl.textContent = 'Tidak ditemukan titik parkir yang sesuai dengan filter.';
                } else {
                    summaryEl.className = 'text-xs text-slate-500 dark:text-slate-400';
                    const details = [];
                    if (retribusiCount > 0) {
                        details.push(`${retribusiCount} Retribusi Parkir`);
                    }
                    if (pajakCount > 0) {
                        details.push(`${pajakCount} Pajak Parkir`);
                    }
                    const detailText = details.length > 0 ? ` (${details.join(', ')})` : '';
                    summaryEl.textContent = `Menampilkan ${total} lokasi${detailText}`;
                }
            }

            if (btnResetFilter) {
                const searchInput = document.getElementById('map-search-input');
                const hasSearchText = Boolean(searchInput && searchInput.value.trim() !== '');
                const hasActiveFilter =
                    activeFilters.selectedTipe !== 'semua' ||
                    activeFilters.selectedJenisLokasi !== '' ||
                    activeFilters.selectedKategori !== '' ||
                    activeFilters.selectedKecamatan !== '' ||
                    activeFilters.selectedJalan !== '' ||
                    hasSearchText;

                btnResetFilter.classList.toggle('hidden', !hasActiveFilter);
            }
        }

        function normalizeText(value) {
            return String(value ?? '').trim().toUpperCase();
        }

        function initSearchInput(map) {
            const input = document.getElementById('map-search-input');
            const dropdown = document.getElementById('map-search-results');
            if (!input || !dropdown) return;

            input.addEventListener('input', function() {
                const q = this.value.trim().toLowerCase();
                if (q.length < 2) {
                    dropdown.innerHTML = '';
                    dropdown.classList.add('hidden');
                    return;
                }

                const matches = allMarkers.filter(m => (m.name + ' ' + m.street + ' ' + m.kecamatan).toLowerCase()
                    .includes(q)).slice(0, 8);

                if (matches.length === 0) {
                    dropdown.innerHTML =
                        '<div class="p-3 text-xs text-slate-500 dark:text-slate-400 text-center">Tidak ditemukan lokasi yang cocok</div>';
                    dropdown.classList.remove('hidden');
                    return;
                }

                dropdown.innerHTML = '';
                matches.forEach(m => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className =
                        'flex w-full items-start gap-2.5 rounded-xl px-3 py-2 text-left hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer';
                    btn.innerHTML = `
                    <span class="mt-1 size-2 rounded-full ${m.type === 'retribusi_parkir' ? 'bg-blue-600' : 'bg-rose-500'} shrink-0"></span>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-bold text-slate-900 dark:text-white">${escapeHtml(m.name)}</div>
                        <div class="text-[11px] text-slate-500 dark:text-slate-400">${escapeHtml(m.street)} · ${escapeHtml(m.kecamatan)}</div>
                    </div>
                `;
                    btn.addEventListener('click', () => {
                        dropdown.classList.add('hidden');
                        input.value = m.name;
                        if (!markerGroup.hasLayer(m.marker)) {
                            m.marker.addTo(markerGroup);
                        }
                        map.setView(m.latLng, 18);
                        m.marker.openPopup();

                        const btnResetFilter = document.getElementById('btn-reset-filter');
                        if (btnResetFilter) {
                            btnResetFilter.classList.remove('hidden');
                        }
                    });
                    dropdown.appendChild(btn);
                });
                dropdown.classList.remove('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        }

        window.addEventListener('zoomToLocation', function(e) {
            const slug = e.detail.slug;
            const markerData = allMarkers.find(m => m.slug === slug);
            if (markerData && leafletMap) {
                if (markerGroup && !markerGroup.hasLayer(markerData.marker)) {
                    markerData.marker.addTo(markerGroup);
                }
                leafletMap.setView(markerData.latLng, 18);
                markerData.marker.openPopup();

                const btnResetFilter = document.getElementById('btn-reset-filter');
                if (btnResetFilter) {
                    btnResetFilter.classList.remove('hidden');
                }
            }
        });

        function parseLatLng(latitude, longitude) {
            const lat = parseFloat(latitude);
            const lng = parseFloat(longitude);
            if (!Number.isFinite(lat) || !Number.isFinite(lng)) return null;
            return [lat, lng];
        }

        function escapeHtml(value) {
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    </script>
@endpush
