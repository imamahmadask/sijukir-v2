<div class="space-y-6">
    <!-- Breadcrumb & Navigation Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                <a href="{{ route('korlap.index') }}" class="hover:underline flex items-center gap-1.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                    <span>Data Koordinator Lapangan</span>
                </a>
                <span class="text-slate-300 dark:text-slate-600">/</span>
                <span class="text-slate-500 dark:text-slate-400">Profil & Rekap Wilayah</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                    {{ $korlap->nama }}
                </h2>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $korlap->status == 'Active' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/80 dark:border-emerald-800' : 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200/80 dark:border-rose-800' }}">
                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $korlap->status == 'Active' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ $korlap->status ?? 'Active' }}
                </span>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                <span>Wilayah Koordinasi:</span>
                <span class="font-semibold text-slate-700 dark:text-slate-200">
                    @php $areas = $korlap->getArea(); @endphp
                    @if(count($areas) > 0)
                        {{ implode(', ', array_map(fn($a) => $a->Area, $areas)) }}
                    @else
                        Belum Ditetapkan
                    @endif
                </span>
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('korlap.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200/80 hover:bg-slate-50 dark:bg-slate-900 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800 rounded-xl shadow-xs transition-all cursor-pointer">
                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Daftar</span>
            </a>

            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'user')
                <button @click="openModal" wire:click="getKorlap({{ $korlap->id }})"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    </svg>
                    <span>Edit Profil Korlap</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Executive Stat Cards (Key Metrics) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Jumlah Titik Parkir -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Titik Parkir</p>
                <h4 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white font-mono-num">
                    {{ $korlap->getJumlahLokasi() }} <span class="text-xs font-normal text-slate-500">Titik</span>
                </h4>
                <p class="text-[10px] text-slate-400">Total titik terdaftar</p>
            </div>
        </div>

        <!-- Card 2: Jumlah Jukir Binaan -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jukir Binaan</p>
                <h4 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white font-mono-num">
                    {{ $korlap->getJumlahJukir() }} <span class="text-xs font-normal text-slate-500">Orang</span>
                </h4>
                <p class="text-[10px] text-slate-400">Jukir status aktif</p>
            </div>
        </div>

        <!-- Card 3: Potensi Retribusi -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-950/60 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Potensi Bulanan</p>
                <h4 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white font-mono-num">
                    Rp {{ number_format($korlap->getJumlahPotensi()) }}
                </h4>
                <p class="text-[10px] text-slate-400">Target ketetapan</p>
            </div>
        </div>

        <!-- Card 4: Total Setoran -->
        <div class="p-4 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 shadow-xs flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <div class="min-w-0">
                <p class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Setoran</p>
                <h4 class="text-base sm:text-lg font-bold text-violet-600 dark:text-violet-400 font-mono-num">
                    Rp {{ number_format($korlap->getSetoran()) }}
                </h4>
                <p class="text-[10px] text-slate-400">Akumulasi penerimaan</p>
            </div>
        </div>
    </div>

    <!-- Hero Profile & Biodata Card -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden p-5 sm:p-6">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
            <!-- Foto Profil Korlap -->
            <div class="relative shrink-0">
                @if ($korlap->foto)
                    <img class="w-32 h-32 sm:w-40 sm:h-40 rounded-2xl object-cover object-top border-2 border-slate-200/80 dark:border-slate-700 shadow-md ring-4 ring-slate-100 dark:ring-slate-800"
                        src="/storage/{{ $korlap->foto }}" alt="{{ $korlap->nama }}">
                @else
                    <div class="w-32 h-32 sm:w-40 sm:h-40 rounded-2xl bg-slate-100 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 shadow-md ring-4 ring-slate-100 dark:ring-slate-800 flex items-center justify-center text-3xl font-bold text-slate-400">
                        {{ strtoupper(substr($korlap->nama, 0, 2)) }}
                    </div>
                @endif
                <div class="absolute -bottom-2 -right-2">
                    <span class="inline-flex items-center justify-center p-1.5 rounded-xl text-white shadow-sm {{ $korlap->status == 'Active' ? 'bg-emerald-600' : 'bg-rose-600' }}" title="{{ $korlap->status }}">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </span>
                </div>
            </div>

            <!-- Rincian Biodata -->
            <div class="flex-1 text-center md:text-left min-w-0 w-full">
                <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mb-1.5">
                    <span class="px-2.5 py-0.5 rounded-md font-mono text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                        ID: {{ $korlap->id }}
                    </span>
                    <span class="text-xs text-slate-400">•</span>
                    <span class="text-xs text-slate-500 dark:text-slate-400 font-mono-num">NIK: {{ in_array(Auth::user()->role, ['admin', 'user'], true) ? ($korlap->nik ?? '-') : \App\Support\PdpMasker::maskNik($korlap->nik) }}</span>
                </div>

                <h3 class="text-xl sm:text-2xl font-bold text-slate-900 dark:text-white">
                    {{ $korlap->nama }}
                </h3>

                <!-- Grid Biodata Detail -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mt-4 pt-4 border-t border-slate-100 dark:border-slate-800 text-left text-xs">
                    <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-0.5">Nomor Telepon / WA</span>
                        <div class="flex items-center gap-1.5 font-semibold text-slate-800 dark:text-slate-200">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                            </svg>
                            <span class="font-mono-num">{{ in_array(Auth::user()->role, ['admin', 'user'], true) ? ($korlap->telepon ?: '-') : \App\Support\PdpMasker::maskPhone($korlap->telepon) }}</span>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50/70 dark:bg-slate-800/40 border border-slate-100 dark:border-slate-800 sm:col-span-2">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block mb-0.5">Alamat Tempat Tinggal</span>
                        <div class="flex items-start gap-1.5 font-medium text-slate-700 dark:text-slate-300">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <span>{{ $korlap->alamat ?: '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Titik & Lokasi Parkir Binaan -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 sm:px-6 sm:py-4 border-b border-slate-100 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <span>Titik Lokasi Parkir Binaan</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-400">
                        {{ $korlap->getJumlahLokasi() }} Titik
                    </span>
                </h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                    Daftar titik lokasi operasional yang berada di bawah pengawasan {{ $korlap->nama }}.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200/80 dark:border-slate-800 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4 w-12 text-center">No.</th>
                        <th class="py-3 px-4">Titik Parkir & Alamat</th>
                        <th class="py-3 px-4">Kecamatan / Kelurahan</th>
                        <th class="py-3 px-4">Juru Parkir Bertugas</th>
                        <th class="py-3 px-4 text-right">Total Setoran</th>
                        <th class="py-3 px-4 text-center">Metode</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @php 
                        $lokasis = $korlap->getLokasi(); 
                        $no = 1;
                    @endphp
                    @forelse ($lokasis as $lokasi)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-800/40 transition-colors">
                            <td class="py-3.5 px-4 text-center font-mono-num text-slate-400">
                                {{ $no++ }}
                            </td>
                            <td class="py-3.5 px-4">
                                <a href="{{ url('admin/lokasi/' . $lokasi->id) }}" class="font-semibold text-blue-600 dark:text-blue-400 hover:underline block text-xs">
                                    {{ $lokasi->titik_parkir }}
                                </a>
                                <span class="text-[11px] text-slate-400 block">{{ $lokasi->lokasi_parkir }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="font-semibold text-slate-800 dark:text-slate-200 block">{{ $lokasi->area->Kecamatan ?? '-' }}</span>
                                <span class="text-[11px] text-slate-400">Kel. {{ $lokasi->kelurahan->kelurahan ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if ($lokasi->jukir->count() == 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                                        Belum Ada Jukir
                                    </span>
                                @else
                                    <div class="space-y-1">
                                        @foreach ($lokasi->jukir as $jukir)
                                            <div class="flex items-center gap-1.5 text-[11px]">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $jukir->ket_jukir == 'Active' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                                <a href="{{ url('admin/jukir/' . $jukir->id) }}" class="font-semibold text-slate-700 dark:text-slate-200 hover:text-blue-600 dark:hover:text-blue-400 hover:underline">
                                                    {{ $jukir->nama_jukir }}
                                                </a>
                                                @if ($jukir->status == 'Non-Tunai')
                                                    <span class="text-[10px] text-blue-600 dark:text-blue-400 font-mono">({{ $jukir->merchant->merchant_name ?? 'QRIS' }})</span>
                                                @else
                                                    <span class="text-[10px] text-slate-400 font-mono">({{ $jukir->kode_jukir ?? 'Tunai' }})</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono-num font-bold text-slate-900 dark:text-white whitespace-nowrap">
                                Rp {{ number_format($lokasi->getSetoran()) }}
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $lokasi->status == 'Non-Tunai' ? 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300' }}">
                                    {{ $lokasi->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <a href="{{ url('admin/lokasi/' . $lokasi->id) }}"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950/60 rounded-lg transition-colors"
                                    title="Lihat Detail Titik Parkir">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                Belum ada titik lokasi parkir binaan untuk koordinator ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($lokasis->count() > 0)
                    <tfoot>
                        <tr class="font-bold text-slate-900 dark:text-white bg-slate-50/80 dark:bg-slate-900/60 border-t border-slate-200/80 dark:border-slate-800">
                            <td colspan="4" class="py-3.5 px-4 text-right uppercase tracking-wider text-[11px] text-slate-500 dark:text-slate-400">
                                Total Perolehan Akumulasi:
                            </td>
                            <td class="py-3.5 px-4 text-right font-mono-num font-bold text-sm text-blue-600 dark:text-blue-400 whitespace-nowrap">
                                Rp {{ number_format($korlap->getSetoran()) }}
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    <!-- Peta Sebaran Titik Parkir Binaan (Leaflet GIS) -->
    @if ($korlap->lokasi->count() > 0)
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden p-5 sm:p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                        </svg>
                        <span>Peta Sebaran Titik Parkir Binaan</span>
                    </h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Pemetaan visual koordinat geografis seluruh titik parkir dalam pengawasan {{ $korlap->nama }}.
                    </p>
                </div>
            </div>
            <div id="map" class="border border-slate-200 dark:border-slate-800 shadow-inner"></div>
        </div>
    @endif

    <!-- Modals Edit Korlap -->
    @if ($korlapUpdate)
        @livewire('korlap.edit-korlap')
    @endif
</div>

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', initLeafletMap);

        function initLeafletMap() {
            const mapElement = document.getElementById('map');
            if (!mapElement || typeof L === 'undefined') return;

            const initialPosition = [-8.58333, 116.11667];
            const map = L.map(mapElement).setView(initialPosition, 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            setMarkers(map);
        }

        function setMarkers(map) {
            const locations = @json($korlap->lokasi->toArray());
            const bounds = [];
            
            const titikParkirIcon = L.icon({
                iconUrl: '/img/marker.png',
                iconSize: [46, 46],
                iconAnchor: [23, 46],
                popupAnchor: [0, -46]
            });

            locations.forEach(location => {
                const lat = parseFloat(location.kord_lat);
                const lng = parseFloat(location.kord_long);

                if (isNaN(lat) || isNaN(lng)) return;

                const latLng = [lat, lng];
                const content = `
                    <div class="p-1">
                        <h4 class="font-bold text-sm text-slate-900">${escapeHtml(location.titik_parkir ?? '-')}</h4>
                        <p class="text-xs text-slate-600 mb-2">${escapeHtml(location.lokasi_parkir ?? '-')}</p>
                        <a href="/admin/lokasi/${location.id}" class="inline-block px-2.5 py-1 text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-950/60 rounded-lg transition-colors">Lihat Detail Titik</a>
                    </div>
                `;

                L.marker(latLng, {
                    icon: titikParkirIcon,
                    title: location.titik_parkir ?? ''
                }).addTo(map).bindPopup(content);

                bounds.push(latLng);
            });

            if (bounds.length > 0) {
                map.fitBounds(bounds, {
                    padding: [30, 30],
                    maxZoom: 15
                });
            }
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
