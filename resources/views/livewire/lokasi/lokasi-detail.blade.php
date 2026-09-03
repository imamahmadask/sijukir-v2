<div class="space-y-6">
    <!-- Breadcrumb & Navigation Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <a href="{{ route('lokasi.index') }}" class="hover:underline flex items-center gap-1.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                    <span>Titik Lokasi Parkir</span>
                </a>
                <span class="text-slate-300 dark:text-slate-600">/</span>
                <span class="text-slate-500 dark:text-slate-400">Detail Informasi</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                    {{ $lokasi->titik_parkir }}
                </h2>
                <!-- Status Keaktifan Badge -->
                <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $lokasi->is_active == '1' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/80 dark:border-emerald-800' : 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200/80 dark:border-rose-800' }}">
                    <span
                        class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $lokasi->is_active == '1' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ $lokasi->is_active == '1' ? 'Aktif' : 'Non-Aktif' }}
                </span>
                <!-- Status Pembayaran Badge -->
                <span
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $lokasi->status == 'Non-Tunai' ? 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200/80 dark:border-blue-800' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200/80 dark:border-amber-800' }}">
                    {{ $lokasi->status }}
                </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                <span>{{ $lokasi->lokasi_parkir }}, Kel. {{ $lokasi->kelurahan->kelurahan ?? '-' }}, Kec.
                    {{ $lokasi->area->Kecamatan ?? '-' }}</span>
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('lokasi.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200/80 hover:bg-slate-50 dark:bg-slate-900 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800 rounded-xl shadow-xs transition-all cursor-pointer">
                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Daftar</span>
            </a>

            @if ($lokasi->google_maps)
                <a href="{{ $lokasi->google_maps }}" target="_blank"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                    <span>Buka Google Maps</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Executive Stat Cards (Key Metrics) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Jenis Lokasi -->
        <div
            class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center gap-3.5">
            <div
                class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jenis &
                    Sisi</p>
                <h4 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white truncate">
                    @if ($lokasi->jenis_lokasi == 'TKP')
                        TKP (Tempat Khusus Parkir)
                    @elseif($lokasi->jenis_lokasi == 'TJU')
                        TJU (Tepi Jalan Umum)
                    @else
                        {{ $lokasi->jenis_lokasi ?? '-' }}
                    @endif
                </h4>
                <p class="text-[11px] text-slate-400">Sisi: {{ $lokasi->sisi ?? 'Dua Sisi' }}</p>
            </div>
        </div>

        <!-- Card 2: Panjang & Luas -->
        <div
            class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center gap-3.5">
            <div
                class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Dimensi
                    Area</p>
                <h4 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white truncate">
                    {{ $lokasi->panjang_luas ?? '0' }} <span class="text-xs font-normal text-slate-500">(m/m²)</span>
                </h4>
                <p class="text-[11px] text-slate-400">Kategori: {{ $lokasi->kategori ?? '-' }}</p>
            </div>
        </div>

        <!-- Card 3: Waktu Operasional -->
        <div
            class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center gap-3.5">
            <div
                class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jam
                    Pelayanan</p>
                <h4 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white truncate">
                    {{ $lokasi->waktu_pelayanan ?? '24 Jam' }}
                </h4>
                <p class="text-[11px] text-slate-400">Daftar: {{ $lokasi->pendaftaran ?? 'Baru' }}</p>
            </div>
        </div>

        <!-- Card 4: Koordinator Lapangan -->
        <div
            class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center gap-3.5">
            <div
                class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-950/60 text-indigo-600 dark:text-indigo-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Korlap
                    Bertugas</p>
                @if ($lokasi->korlap)
                    <a href="/admin/korlap/{{ $lokasi->korlap->id }}" target="_blank"
                        class="text-sm sm:text-base font-bold text-blue-600 hover:text-blue-700 dark:text-blue-400 truncate block">
                        {{ $lokasi->korlap->nama }}
                    </a>
                    <p class="text-[11px] text-slate-400 truncate">{{ $lokasi->korlap->wilayah ?? 'Korlap Wilayah' }}
                    </p>
                @else
                    <h4 class="text-sm sm:text-base font-bold text-slate-400">Belum Ditentukan</h4>
                    <p class="text-[11px] text-slate-400">-</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Visualizer: Dokumentasi & Peta Interaktif -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Foto Dokumentasi Titik -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden flex flex-col">
            <div
                class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-800/80 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">
                        Foto Dokumentasi Lapangan
                    </h3>
                </div>
                <span class="text-[11px] text-slate-400">Arsip Survei</span>
            </div>
            <div class="p-4 flex-1 flex items-center justify-center bg-slate-50/50 dark:bg-slate-950/40 min-h-[360px]">
                @if ($lokasi->gambar)
                    <div
                        class="relative group overflow-hidden rounded-xl border border-slate-200/80 dark:border-slate-800 shadow-sm max-h-[420px] w-full flex items-center justify-center bg-slate-900">
                        <img src="/storage/{{ $lokasi->gambar }}" alt="Foto {{ $lokasi->titik_parkir }}"
                            class="w-full h-[400px] object-cover object-center group-hover:scale-105 transition-transform duration-300">
                        <div
                            class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-slate-950/80 via-slate-950/30 to-transparent p-4 text-white text-xs">
                            <p class="font-bold">{{ $lokasi->titik_parkir }}</p>
                            <p class="text-[11px] text-slate-300 truncate">{{ $lokasi->lokasi_parkir }}</p>
                        </div>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-12 text-center text-slate-400">
                        <div
                            class="w-16 h-16 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-3 text-slate-400">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-slate-600 dark:text-slate-300">Belum ada foto dokumentasi
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Unggah foto melalui form edit lokasi</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Peta Interaktif Leaflet -->
        <div
            class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden flex flex-col">
            <div
                class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-800/80 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                    </svg>
                    <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider">
                        Pemetaan Spasial (Peta Lokasi)
                    </h3>
                </div>
            </div>
            <div class="p-4 flex-1">
                <div id="map-detail"
                    class="w-full h-[400px] rounded-xl border border-slate-200/80 dark:border-slate-800 z-10"></div>
            </div>
        </div>
    </div>

    <!-- Spesifikasi Teknis & Ketetapan Regulasi -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div
                    class="w-7 h-7 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                    Spesifikasi Teknis & Dasar Ketetapan Hukum
                </h3>
            </div>
            <span class="text-xs text-slate-400">Rincian Data Master</span>
        </div>

        <div
            class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-slate-100 dark:divide-slate-800">
            <!-- Kolom Kiri -->
            <div class="p-5 space-y-3.5 text-xs">
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-500 dark:text-slate-400">Tanggal Registrasi</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-200">
                        {{ $lokasi->tgl_registrasi ? date('d F Y', strtotime($lokasi->tgl_registrasi)) : '-' }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-slate-100 dark:border-slate-800/60">
                    <span class="text-slate-500 dark:text-slate-400">Sisi Parkir</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $lokasi->sisi ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-slate-100 dark:border-slate-800/60">
                    <span class="text-slate-500 dark:text-slate-400">Panjang / Luas Ukuran</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $lokasi->panjang_luas ?? '0' }}
                        (m/m²)</span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-slate-100 dark:border-slate-800/60">
                    <span class="text-slate-500 dark:text-slate-400">Jenis Lokasi Parkir</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-200">
                        @if ($lokasi->jenis_lokasi == 'TKP')
                            Tempat Khusus Parkir (TKP)
                        @elseif($lokasi->jenis_lokasi == 'TJU')
                            Tepi Jalan Umum (TJU)
                        @else
                            {{ $lokasi->jenis_lokasi ?? '-' }}
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-slate-100 dark:border-slate-800/60">
                    <span class="text-slate-500 dark:text-slate-400">Waktu Operasional</span>
                    <span
                        class="font-semibold text-slate-800 dark:text-slate-200">{{ $lokasi->waktu_pelayanan ?? '-' }}</span>
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="p-5 space-y-3.5 text-xs">
                <div class="flex justify-between items-center py-1">
                    <span class="text-slate-500 dark:text-slate-400">Jenis Pendaftaran</span>
                    <span
                        class="font-semibold text-slate-800 dark:text-slate-200">{{ $lokasi->pendaftaran ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-slate-100 dark:border-slate-800/60">
                    <span class="text-slate-500 dark:text-slate-400">Kategori Wilayah</span>
                    <span
                        class="font-semibold text-slate-800 dark:text-slate-200">{{ $lokasi->kategori ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-slate-100 dark:border-slate-800/60">
                    <span class="text-slate-500 dark:text-slate-400">Dasar Ketetapan / No. SK</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-200 text-right">
                        {{ $lokasi->dasar_ketetapan ?? '-' }} / {{ $lokasi->no_ketetapan ?? '-' }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-slate-100 dark:border-slate-800/60">
                    <span class="text-slate-500 dark:text-slate-400">Tanggal SK Ketetapan</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-200">
                        {{ $lokasi->tgl_ketetapan ? date('d F Y', strtotime($lokasi->tgl_ketetapan)) : '-' }}
                    </span>
                </div>
                <div class="flex justify-between items-center py-1 border-t border-slate-100 dark:border-slate-800/60">
                    <span class="text-slate-500 dark:text-slate-400">Koordinat (Lat, Long)</span>
                    <span class="font-mono text-slate-800 dark:text-slate-200">{{ $lokasi->kord_lat ?? '-' }},
                        {{ $lokasi->kord_long ?? '-' }}</span>
                </div>
            </div>
        </div>

        @if ($lokasi->keterangan)
            <div
                class="px-5 py-3.5 bg-slate-50/75 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-800 text-xs">
                <span class="font-semibold text-slate-700 dark:text-slate-300">Catatan Khusus:</span>
                <span class="text-slate-600 dark:text-slate-400 ml-1">{{ $lokasi->keterangan }}</span>
            </div>
        @endif
    </div>

    <!-- Tabel Penugasan Personel Juru Parkir -->
    <div
        class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div
                    class="w-7 h-7 rounded-lg bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white">
                        Daftar Penugasan Juru Parkir
                    </h3>
                    <p class="text-[11px] text-slate-400">Juru parkir utama & pembantu yang ditempatkan pada titik ini
                    </p>
                </div>
            </div>
            <span
                class="px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                {{ $lokasi->jukir->count() }} Personel
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr
                        class="bg-slate-50/75 dark:bg-slate-800/50 text-slate-500 dark:text-slate-400 font-semibold border-b border-slate-100 dark:border-slate-800 uppercase tracking-wider text-[11px]">
                        <th class="px-5 py-3">Jukir Utama</th>
                        <th class="px-5 py-3">Kode / Merchant</th>
                        <th class="px-5 py-3">Kanal Pembayaran</th>
                        <th class="px-5 py-3">Status Keaktifan</th>
                        <th class="px-5 py-3">Jukir Pembantu</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @if ($lokasi->is_jukir == 0 || $lokasi->jukir->count() == 0)
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-8 h-8 text-slate-300 dark:text-slate-600 mb-2" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                    <p class="font-medium text-slate-500 dark:text-slate-400">Belum ada juru parkir
                                        yang ditugaskan</p>
                                    <p class="text-[11px] text-slate-400">Tambahkan penugasan jukir melalui menu Data
                                        Jukir</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        @foreach ($lokasi->jukir as $jukir)
                            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40 transition-colors">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($jukir->foto)
                                            <img src="/storage/{{ $jukir->foto }}" alt="{{ $jukir->nama_jukir }}"
                                                class="w-9 h-9 rounded-xl object-cover border border-slate-200 dark:border-slate-700 shrink-0">
                                        @else
                                            <div
                                                class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-500 font-bold shrink-0">
                                                {{ strtoupper(substr($jukir->nama_jukir, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <a href="/admin/jukir/{{ $jukir->id }}" target="_blank"
                                                class="font-bold text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors block">
                                                {{ $jukir->nama_jukir }}
                                            </a>
                                            <span class="text-[11px] text-slate-400">NIK:
                                                {{ substr($jukir->nik_jukir, 0, 6) }}******</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 font-mono text-slate-700 dark:text-slate-300">
                                    @if ($jukir->status == 'Tunai')
                                        <span
                                            class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-[11px] font-semibold">
                                            {{ $jukir->kode_jukir }}
                                        </span>
                                    @else
                                        <span class="font-semibold text-blue-600 dark:text-blue-400">
                                            {{ $jukir->merchant->merchant_name ?? '-' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold {{ $jukir->status == 'Non-Tunai' ? 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                        {{ $jukir->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    @php
                                        $statusClasses = [
                                            'Active' =>
                                                'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/80 dark:border-emerald-800',
                                            'Pending' =>
                                                'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200/80 dark:border-amber-800',
                                            'Non Active' =>
                                                'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200/80 dark:border-rose-800',
                                        ];
                                        $statusClass =
                                            $statusClasses[$jukir->ket_jukir] ?? 'bg-slate-100 text-slate-700';
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $statusClass }}">
                                        <span
                                            class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $jukir->ket_jukir == 'Active' ? 'bg-emerald-500' : ($jukir->ket_jukir == 'Pending' ? 'bg-amber-500' : 'bg-rose-500') }}"></span>
                                        {{ $jukir->ket_jukir }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    @if ($jukir->jukir_pembantu && $jukir->jukir_pembantu->count() > 0)
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($jukir->jukir_pembantu as $data)
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                                    {{ $data->nama }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic text-[11px]">Tidak Ada</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="/admin/jukir/{{ $jukir->id }}" target="_blank"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-blue-600 hover:text-blue-700 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-950/50 transition-colors">
                                        <span>Detail</span>
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                document.querySelectorAll('.alert').forEach(function(el) {
                    el.style.transition = 'opacity 0.5s';
                    el.style.opacity = '0';
                    setTimeout(function() {
                        el.remove();
                    }, 500);
                });
            }, 4000);
        });

        document.addEventListener('DOMContentLoaded', initLeafletMap);

        function initLeafletMap() {
            const mapElement = document.getElementById('map-detail');
            if (!mapElement || typeof L === 'undefined') return;

            const locations = @json($kordinat);
            const lat = parseFloat(locations[0]);
            const lng = parseFloat(locations[1]);

            if (isNaN(lat) || isNaN(lng)) return;

            const latLng = [lat, lng];
            const map = L.map(mapElement).setView(latLng, 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            const titikParkirIcon = L.icon({
                iconUrl: '/img/marker.png',
                iconSize: [46, 46],
                iconAnchor: [23, 46],
                popupAnchor: [0, -46]
            });

            const content = `
                <h5>${escapeHtml(locations[2] ?? '-')}</h5>
                Lokasi: ${escapeHtml(locations[3] ?? '-')}
                <br><a href="${locations[4]}" target="_blank">Lihat di Google Maps</a>
            `;

            L.marker(latLng, {
                icon: titikParkirIcon,
                title: locations[2] ?? ''
            }).addTo(map).bindPopup(content).openPopup();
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
