@extends('layouts.guest-layout')

@section('title', $data->titik_parkir . ' — Detail Titik Parkir')

@section('content')
    <!-- Breadcrumbs & Header Section -->
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6 pb-4">
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 dark:text-slate-400">
                <a href="{{ url('/') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Beranda</a>
                <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" />
                </svg>
                <a href="{{ url('/#area') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition">Titik
                    Parkir</a>
                <svg class="size-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7" />
                </svg>
                <span
                    class="text-slate-900 font-semibold dark:text-white truncate max-w-xs sm:max-w-md">{{ $data->titik_parkir }}</span>
            </nav>

            <!-- Header Content -->
            <div
                class="mt-4 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between border-b border-slate-200 pb-8 dark:border-slate-800">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="eyebrow">
                            <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Titik Parkir Resmi Terdaftar
                        </span>
                        @if ($data->status == 'Non-Tunai')
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-400">
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                Metode QRIS Aktif
                            </span>
                        @else
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800 dark:bg-amber-950/60 dark:text-amber-400">
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                Metode Tunai &amp; Karcis Resmi
                            </span>
                        @endif
                    </div>

                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl dark:text-white">
                        {{ $data->titik_parkir }}</h1>
                    <p class="mt-2 flex items-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                        <svg class="size-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>{{ $data->lokasi_parkir }}, Kelurahan {{ $data->kelurahan->kelurahan ?? '-' }}, Kecamatan
                            {{ $data->area->Kecamatan ?? '-' }}</span>
                    </p>
                </div>

                <!-- Header Action Buttons -->
                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" @click="openReport()"
                        class="inline-flex items-center gap-2.5 rounded-full bg-rose-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-rose-600/25 transition hover:bg-rose-700 hover:shadow-rose-600/35 cursor-pointer">
                        <svg class="size-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        Adukan Jukir di Lokasi Ini
                    </button>
                    <a href="{{ url('/#area') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                        Kembali ke Peta
                    </a>
                </div>
            </div>
        </section>

        <!-- Main Details Grid (Photo + Specifications + Map) -->
        <section class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12">
                <!-- Left: Foto & Spesifikasi Tarif (5 Cols) -->
                <div class="space-y-6 lg:col-span-6 xl:col-span-5">
                    @php
                        $lokasiFotoExists =
                            !empty($data->gambar) && file_exists(public_path('storage/' . $data->gambar));
                        $lokasiFotoCardUrl = $lokasiFotoExists
                            ? asset('storage/' . $data->gambar)
                            : asset('assets/img/bg-parking-sm.webp');
                        $lokasiFotoUrl = $lokasiFotoExists
                            ? asset('storage/' . $data->gambar)
                            : asset('assets/img/bg-parking.webp');
                    @endphp

                    <!-- Photo Card with zoom indicator -->
                    <div class="card overflow-hidden group relative">
                        <div class="aspect-[4/3] w-full bg-slate-100 overflow-hidden relative cursor-pointer dark:bg-slate-800"
                            @click="imageModal = true">
                            <img src="{{ $lokasiFotoCardUrl }}" alt="{{ $data->titik_parkir }}" width="640" height="427" fetchpriority="high" decoding="async"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent opacity-80">
                            </div>
                            <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-white">
                                <span class="rounded-lg bg-slate-900/80 px-2.5 py-1 text-xs font-semibold backdrop-blur">
                                    Dokumentasi Lokasi
                                </span>
                                <span
                                    class="flex items-center gap-1.5 text-xs font-medium text-slate-200 group-hover:text-white">
                                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607ZM10.5 7.5v6m3-3h-6" />
                                    </svg>
                                    Klik untuk perbesar
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Specification Card -->
                    <div class="card p-6">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Informasi &amp; Ketentuan Parkir</h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Berdasarkan ketetapan resmi Dinas
                            Perhubungan Kota Mataram</p>

                        <div class="mt-5 grid grid-cols-2 gap-3">
                            <!-- Tarif Motor -->
                            <div
                                class="rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/50">
                                <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Tarif Roda 2
                                    (Motor)</span>
                                <p class="mt-1 text-2xl font-black text-slate-900 dark:text-white">Rp1.000<span
                                        class="text-xs font-normal text-slate-400"> / kali</span></p>
                                <span
                                    class="mt-2 inline-block rounded bg-blue-100 px-2 py-0.5 text-[10px] font-bold text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">Wajib
                                    Karcis / QRIS</span>
                            </div>
                            <!-- Tarif Mobil -->
                            <div
                                class="rounded-2xl border border-blue-200 bg-blue-50/70 p-4 dark:border-blue-900/60 dark:bg-blue-950/30">
                                <span class="text-xs font-medium text-blue-700 dark:text-blue-300">Tarif Roda 4
                                    (Mobil)</span>
                                <p class="mt-1 text-2xl font-black text-blue-700 dark:text-blue-300">Rp2.000<span
                                        class="text-xs font-normal text-blue-500/70"> / kali</span></p>
                                <span
                                    class="mt-2 inline-block rounded bg-blue-200 px-2 py-0.5 text-[10px] font-bold text-blue-800 dark:bg-blue-900 dark:text-blue-200">Wajib
                                    Karcis / QRIS</span>
                            </div>
                        </div>

                        <dl class="mt-5 divide-y divide-slate-100 text-sm dark:divide-slate-800">
                            <div class="flex justify-between py-2.5">
                                <dt class="text-slate-500 dark:text-slate-400">Jenis Lokasi</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white">
                                    @if ($data->jenis_lokasi == 'TJU')
                                        Tepi Jalan Umum (TJU)
                                    @elseif ($data->jenis_lokasi == 'TKP')
                                        Tempat Khusus Parkir (TKP)
                                    @else
                                        {{ $data->jenis_lokasi ?? '-' }}
                                    @endif
                                </dd>
                            </div>
                            <div class="flex justify-between py-2.5">
                                <dt class="text-slate-500 dark:text-slate-400">Waktu Pelayanan</dt>
                                <dd class="font-semibold text-slate-900 dark:text-white">
                                    {{ $data->waktu_pelayanan ?: '08:00 - 22:00 WITA' }}
                                </dd>
                            </div>
                            <div class="flex justify-between py-2.5">
                                <dt class="text-slate-500 dark:text-slate-400">Status Pembayaran</dt>
                                <dd
                                    class="font-semibold {{ $data->status == 'Non-Tunai' ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                    Non-Tunai (QRIS)
                                </dd>
                            </div>
                            <div class="flex justify-between py-2.5">
                                <dt class="text-slate-500 dark:text-slate-400">Dasar Regulasi</dt>
                                <dd class="font-medium text-slate-700 dark:text-slate-300">
                                    Perwal No. 10 Tahun 2026
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Right: Map View Card (7 Cols) -->
                <div class="space-y-6 lg:col-span-6 xl:col-span-7">
                    <div class="card overflow-hidden flex flex-col h-full min-h-[460px] isolate relative z-0">
                        <div
                            class="flex items-center justify-between border-b border-slate-200 p-4 sm:px-6 dark:border-slate-800">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Peta Lokasi Titik Parkir</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Koordinat akurat titik pelayanan
                                    parkir resmi</p>
                            </div>
                            @php
                                $gmapsUrl = !empty($data->google_maps)
                                    ? $data->google_maps
                                    : 'https://maps.google.com/?q=' .
                                        ($kordinat[0] ?? $data->kord_lat) .
                                        ',' .
                                        ($kordinat[1] ?? $data->kord_long);
                            @endphp
                            <a href="{{ $gmapsUrl }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-blue-600 transition hover:bg-slate-100 hover:text-blue-700 dark:border-slate-700 dark:bg-slate-800 dark:text-blue-400 dark:hover:bg-slate-700">
                                <span>Buka Google Maps</span>
                                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                </svg>
                            </a>
                        </div>
                        <div class="relative flex-1 min-h-[380px]">
                            <div id="map-detail" class="h-full w-full"></div>
                        </div>
                        <div
                            class="border-t border-slate-200 bg-slate-50 px-6 py-3 text-xs text-slate-500 flex items-center justify-between dark:border-slate-800 dark:bg-slate-800/40">
                            <span>Lat: <strong
                                    class="font-mono text-slate-700 dark:text-slate-300">{{ $data->kord_lat ?? '-' }}</strong>,
                                Long: <strong
                                    class="font-mono text-slate-700 dark:text-slate-300">{{ $data->kord_long ?? '-' }}</strong></span>
                            <span class="text-emerald-600 font-semibold flex items-center gap-1.5 dark:text-emerald-400">
                                <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span> Titik Terverifikasi
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Official Parking Attendants Section (Juru Parkir Resmi) -->
        <section class="mx-auto mt-14 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="card p-6 sm:p-8">
                <div
                    class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between border-b border-slate-200 pb-5 dark:border-slate-800">
                    <div>
                        <span class="eyebrow">Pengawas Lapangan</span>
                        <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">Daftar Juru
                            Parkir Resmi di Titik Ini</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Setiap juru parkir wajib mengenakan
                            atribut resmi: Rompi SIJUKIR dan Tanda Pengenal / QRIS</p>
                    </div>
                    <span
                        class="inline-flex items-center gap-1.5 self-start rounded-full bg-blue-50 px-3.5 py-1.5 text-xs font-semibold text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">
                        Total Jukir: <strong>{{ $data->jukir->count() }} Petugas</strong>
                    </span>
                </div>

                <!-- Juru Parkir Cards Grid -->
                <div class="mt-6 space-y-6">
                    @forelse ($data->jukir as $jukir)
                        <div
                            class="rounded-2xl border border-slate-200 bg-slate-50/50 p-5 sm:p-6 transition hover:border-blue-300 dark:border-slate-800 dark:bg-slate-800/40 dark:hover:border-blue-900">
                            <div class="flex flex-col gap-6 md:flex-row md:items-start">
                                <!-- Photo & Badge -->
                                <div
                                    class="flex flex-row items-center gap-4 md:flex-col md:items-center md:gap-3 md:w-44 shrink-0">
                                    <div
                                        class="relative size-24 md:size-28 rounded-2xl overflow-hidden border-2 border-white shadow-md ring-2 ring-slate-200 dark:ring-slate-700">
                                        @php
                                            $jukirFotoExists =
                                                !empty($jukir->foto) &&
                                                file_exists(public_path('storage/' . $jukir->foto));
                                        @endphp
                                        @if ($jukirFotoExists)
                                            <img src="/storage/{{ $jukir->foto }}" alt="{{ $jukir->nama_jukir }}" width="112" height="112" loading="lazy" decoding="async"
                                                class="size-full object-cover">
                                        @else
                                            <div
                                                class="flex size-full items-center justify-center bg-slate-200 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                                <svg class="size-12" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                                </svg>
                                            </div>
                                        @endif
                                        <span
                                            class="absolute bottom-1 right-1 size-3.5 rounded-full border-2 border-white {{ $jukir->ket_jukir == 'Active' ? 'bg-emerald-500' : 'bg-amber-500' }}"
                                            title="{{ $jukir->ket_jukir }}"></span>
                                    </div>
                                    <div class="text-center">
                                        @if ($jukir->ket_jukir == 'Active')
                                            <span
                                                class="rounded-full bg-emerald-100 px-3 py-1 text-[11px] font-bold text-emerald-800 dark:bg-emerald-950 dark:text-emerald-400">Aktif</span>
                                        @else
                                            <span
                                                class="rounded-full bg-amber-100 px-3 py-1 text-[11px] font-bold text-amber-800 dark:bg-amber-950 dark:text-amber-400">{{ $jukir->ket_jukir }}</span>
                                        @endif
                                        <span
                                            class="block text-[11px] text-slate-400 mt-1 font-mono">JUKIR-{{ str_pad($jukir->id, 3, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </div>

                                <!-- Detail Information Table -->
                                <div class="flex-1 space-y-4">
                                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                                        <div>
                                            <span
                                                class="text-xs font-semibold uppercase tracking-wider text-blue-600 dark:text-blue-400">Juru
                                                Parkir Utama</span>
                                            <h3 class="text-xl font-bold text-slate-900 dark:text-white">
                                                {{ $jukir->nama_jukir }}</h3>
                                        </div>
                                        <span
                                            class="rounded-xl bg-white px-3 py-1 text-xs font-medium text-slate-600 shadow-sm border border-slate-200 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300">
                                            Terdaftar:
                                            <strong>{{ !empty($jukir->tgl_perjanjian) ? date('d M Y', strtotime($jukir->tgl_perjanjian)) : '-' }}</strong>
                                        </span>
                                    </div>

                                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 text-sm">
                                        <div
                                            class="rounded-xl bg-white p-3 border border-slate-200/80 dark:bg-slate-800 dark:border-slate-700">
                                            <span class="text-xs text-slate-400 block">Waktu / Shift Kerja</span>
                                            <strong
                                                class="font-semibold text-slate-800 dark:text-slate-100">{{ $jukir->waktu_kerja ?: '-' }}</strong>
                                        </div>
                                        <div
                                            class="rounded-xl bg-white p-3 border border-slate-200/80 dark:bg-slate-800 dark:border-slate-700">
                                            <span class="text-xs text-slate-400 block">Hari Kerja Mingguan</span>
                                            @php
                                                $liburList = json_decode($jukir->hari_libur, true);
                                                if (!is_array($liburList)) {
                                                    $liburList = !empty($jukir->hari_libur) ? [$jukir->hari_libur] : [];
                                                }
                                            @endphp
                                            <strong class="font-semibold text-slate-800 dark:text-slate-100">
                                                @if ($jukir->jml_hari_kerja == 7 || empty($liburList))
                                                    {{ $jukir->jml_hari_kerja ?? 7 }} Hari (Setiap Hari)
                                                @else
                                                    {{ $jukir->jml_hari_kerja }} Hari ({{ implode(', ', $liburList) }}
                                                    Libur)
                                                @endif
                                            </strong>
                                        </div>
                                        <div
                                            class="rounded-xl bg-white p-3 border border-slate-200/80 dark:bg-slate-800 dark:border-slate-700">
                                            <span class="text-xs text-slate-400 block">Kategori Pembayaran</span>
                                            @if ($data->status == 'Non-Tunai')
                                                <strong class="font-semibold text-emerald-600 dark:text-emerald-400">
                                                    QRIS
                                                </strong>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Collapsible Jukir Pembantu (if any) -->
                                    @if ($jukir->jukir_pembantu && $jukir->jukir_pembantu->count() > 0)
                                        <div class="pt-2" x-data="{ openPembantu: false }">
                                            <button type="button" @click="openPembantu = !openPembantu"
                                                class="inline-flex items-center gap-2 text-xs font-bold text-blue-600 hover:text-blue-700 dark:text-blue-400 cursor-pointer">
                                                <span
                                                    x-text="openPembantu ? 'Tutup Daftar Jukir Pembantu' : 'Lihat Jukir Pembantu ({{ $jukir->jukir_pembantu->count() }})'"></span>
                                                <svg class="size-3.5 transition-transform duration-200"
                                                    :class="openPembantu && 'rotate-180'" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                                </svg>
                                            </button>

                                            <div x-show="openPembantu" x-cloak x-transition.opacity
                                                class="mt-3 grid gap-3 sm:grid-cols-2">
                                                @foreach ($jukir->jukir_pembantu as $pembantu)
                                                    <div
                                                        class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800">
                                                        @php
                                                            $pembantuFotoExists =
                                                                !empty($pembantu->foto) &&
                                                                file_exists(public_path('storage/' . $pembantu->foto));
                                                        @endphp
                                                        @if ($pembantuFotoExists)
                                                            <img src="/storage/{{ $pembantu->foto }}" width="44" height="44" loading="lazy" decoding="async"
                                                                alt="{{ $pembantu->nama }}"
                                                                class="size-11 rounded-lg object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                                        @else
                                                            <div
                                                                class="flex size-11 items-center justify-center rounded-lg bg-blue-100 text-blue-700 font-bold text-sm ring-1 ring-slate-200 dark:bg-blue-950 dark:text-blue-300 dark:ring-slate-700">
                                                                {{ strtoupper(substr($pembantu->nama ?? 'JP', 0, 2)) }}
                                                            </div>
                                                        @endif
                                                        <div class="flex-1 min-w-0">
                                                            <p
                                                                class="truncate text-sm font-bold text-slate-900 dark:text-white">
                                                                {{ $pembantu->nama }}</p>
                                                            <p class="text-[11px] text-slate-500">Juru Parkir Pembantu</p>
                                                        </div>
                                                        <span
                                                            class="rounded bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-400">Aktif</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div
                            class="rounded-2xl border border-dashed border-slate-300 bg-slate-50/50 p-8 text-center dark:border-slate-800 dark:bg-slate-800/30">
                            <p class="text-sm font-semibold text-slate-600 dark:text-slate-400">Belum ada juru parkir aktif
                                yang terdata di titik ini.</p>
                            <p class="text-xs text-slate-400 mt-1">Silakan laporkan kepada petugas apabila Anda menemui
                                oknum juru parkir tanpa rompi resmi.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Help Banner & Call to action -->
        <section class="mx-auto my-12 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-slate-200 bg-slate-900 p-8 text-white shadow-xl dark:border-slate-800">
                <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div class="space-y-1 max-w-2xl">
                        <span class="text-xs font-semibold uppercase tracking-wider text-sky-400">Pengawasan Bersama
                            Masyarakat</span>
                        <h3 class="text-xl font-bold text-white sm:text-2xl">Juru parkir tidak memberikan karcis atau
                            menagih di luar tarif resmi?</h3>
                        <p class="text-sm text-slate-300">Laporan Anda langsung masuk ke Command Center Dinas Perhubungan
                            Kota Mataram untuk ditindaklanjuti.</p>
                    </div>
                    <button type="button" @click="openReport()"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-rose-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg transition hover:bg-rose-700 cursor-pointer">
                        Laporkan Titik Ini
                    </button>
                </div>
            </div>
        </section>

        <!-- Image Lightbox Modal -->
        <div x-show="imageModal" x-cloak
            class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/85 p-4 backdrop-blur"
            @click="imageModal = false">
            <div class="relative max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-slate-900" @click.stop>
                <div class="flex items-center justify-between border-b border-slate-200 p-4 dark:border-slate-800">
                    <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $data->titik_parkir }}</p>
                    <button type="button" @click="imageModal = false"
                        class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 cursor-pointer">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <img src="{{ $lokasiFotoUrl }}" alt="{{ $data->titik_parkir }}" loading="lazy" decoding="async"
                    class="max-h-[75vh] w-full object-contain">
            </div>
        </div>
@endsection

@push('scripts')
    <script>
        function bootDetailMap() {
            if (!window.loadLeaflet) {
                setTimeout(bootDetailMap, 50);
                return;
            }
            window.loadLeaflet().then(initDetailMap);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bootDetailMap);
        } else {
            bootDetailMap();
        }

        function initDetailMap() {
            const mapElement = document.getElementById('map-detail');
            if (!mapElement || typeof L === 'undefined') return;

            const lat = {{ (float) ($kordinat[0] ?? ($data->kord_lat ?? 0)) }};
            const lng = {{ (float) ($kordinat[1] ?? ($data->kord_long ?? 0)) }};

            if (!lat || !lng || isNaN(lat) || isNaN(lng)) return;

            const latLng = [lat, lng];
            const map = L.map(mapElement, {
                scrollWheelZoom: false,
                attributionControl: true
            }).setView(latLng, 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const titikParkirIcon = L.icon({
                iconUrl: '/img/marker.png',
                iconSize: [46, 46],
                iconAnchor: [23, 46],
                popupAnchor: [0, -42]
            });

            const popupHtml = `
                <div class="space-y-1 p-1 font-sans">
                    <span class="inline-block rounded bg-blue-100 dark:bg-blue-500/20 px-2 py-0.5 text-[10px] font-bold text-blue-700 dark:text-blue-300">TITIK PARKIR RESMI</span>
                    <p class="!m-0 text-sm font-bold text-slate-900 dark:text-white">${escapeHtml(@json($data->titik_parkir))}</p>
                    <p class="!m-0 text-xs text-slate-500 dark:text-slate-300">${escapeHtml(@json($data->lokasi_parkir))}</p>
                </div>
            `;

            L.marker(latLng, {
                icon: titikParkirIcon,
                title: @json($data->titik_parkir)
            }).addTo(map).bindPopup(popupHtml).openPopup();
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }
    </script>
@endpush
