<div>
    @php
        $hariLibur = is_array($jukir->hari_libur)
            ? $jukir->hari_libur
            : (is_string($jukir->hari_libur)
                ? json_decode($jukir->hari_libur, true)
                : []);
        $hariLibur = is_array($hariLibur) ? array_values(array_filter($hariLibur)) : [];
    @endphp
    <!-- Center Screen Blur Loading Overlay saat Filter Tahun -->
    <div wire:loading.flex wire:target="perYear"
        class="fixed inset-0 z-[100] m-0 flex items-center justify-center w-screen h-screen min-h-dvh bg-black/50 transition-all duration-200"
        style="margin: 0 !important;">
        <div
            class="flex flex-col items-center gap-3 p-6 bg-white dark:bg-gray-800 rounded-lg shadow-2xl border border-gray-200 dark:border-gray-700 max-w-xs text-center mx-4">
            <div
                class="w-12 h-12 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-xs">
                <svg class="w-6 h-6 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-gray-800 dark:text-white">Memuat Data Rincian</h4>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Memperbarui rincian perolehan bulanan...
                </p>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <!-- Breadcrumb & Navigation Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                    <a href="{{ route('jukir.index') }}" class="hover:underline flex items-center gap-1.5">
                        <span class="inline-block w-2 h-2 rounded-full bg-blue-600 dark:bg-blue-400"></span>
                        <span>Data Juru Parkir</span>
                    </a>
                    <span class="text-gray-300 dark:text-gray-500">/</span>
                    <span class="text-gray-500 dark:text-gray-400">Profil & Rekap Detail</span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('jukir.index') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-700 rounded-lg shadow-xs transition-all cursor-pointer">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span>Kembali ke Daftar</span>
                </a>

                @if (Gate::allows('manage-data'))
                    <button @click="openModal" wire:click="getJukir({{ $jukir->id }})"
                        class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-white bg-purple-600 hover:bg-purple-700 active:bg-purple-600 focus:outline-none focus:shadow-outline-purple rounded-lg shadow-xs transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                        <span>Edit Profil Jukir</span>
                    </button>
                @endif
            </div>
        </div>

        <!-- Hero Profile & Key Metrics Card -->
        <x-card class="overflow-hidden p-5 sm:p-6">
            <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
                <!-- Foto Profil Jukir -->
                <div class="relative shrink-0">
                    @if ($jukir->hasFoto())
                        <a href="{{ $jukir->foto_url }}" target="_blank" class="block cursor-pointer group">
                            <img class="w-32 h-32 sm:w-40 sm:h-40 rounded-lg object-cover object-top border-2 border-gray-200 dark:border-gray-600 shadow-md ring-4 ring-gray-100 dark:ring-gray-700 group-hover:opacity-95 transition-opacity"
                                src="{{ $jukir->foto_url }}"
                                onerror="this.onerror=null;this.src='{{ asset('img/noimage.jpg') }}';"
                                alt="{{ $jukir->nama_jukir }}">
                        </a>
                    @else
                        <img class="w-32 h-32 sm:w-40 sm:h-40 rounded-lg object-cover object-top border-2 border-gray-200 dark:border-gray-600 shadow-md ring-4 ring-gray-100 dark:ring-gray-700"
                            src="{{ asset('img/noimage.jpg') }}" alt="{{ $jukir->nama_jukir }}">
                    @endif
                    <div class="absolute -bottom-2 -right-2">
                        <span
                            class="inline-flex items-center justify-center p-1.5 rounded-lg text-white shadow-sm {{ $jukir->status == 'Non-Tunai' ? 'bg-blue-600' : 'bg-amber-600' }}"
                            title="{{ $jukir->status }}">
                            @if ($jukir->status == 'Non-Tunai')
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14.25 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 14.25 9.375v-4.5Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5Z" />
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6H2.25m0 0v8.25m0-8.25a60.07 60.07 0 0 1 15.797-2.101c.727-.198 1.453.342 1.453 1.096V4.5M3.75 4.5h16.5m0 0v.75A.75.75 0 0 1 21 6h.75m0 0v8.25m0-8.25a60.07 60.07 0 0 0-15.797-2.101c-.727-.198-1.453.342-1.453 1.096V4.5" />
                                </svg>
                            @endif
                        </span>
                    </div>
                </div>

                <!-- Identitas & Tautan Cepat -->
                <div class="flex-1 text-center md:text-left min-w-0">
                    <!-- Baris Nama & Status Badge -->
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2.5">
                        <h3 class="text-xl sm:text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                            {{ $jukir->nama_jukir }}
                        </h3>
                        @php
                            $statusStyles = [
                                'Active' =>
                                    'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/80 dark:border-emerald-800',
                                'Pending' =>
                                    'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200/80 dark:border-amber-800',
                                'Non Active' =>
                                    'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200/80 dark:border-rose-800',
                            ];
                            $statusStyle =
                                $statusStyles[$jukir->ket_jukir] ??
                                'bg-gray-100 text-gray-700 border border-gray-200';
                        @endphp
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusStyle }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $jukir->ket_jukir == 'Active' ? 'bg-emerald-500' : ($jukir->ket_jukir == 'Pending' ? 'bg-amber-500' : 'bg-rose-500') }}"></span>
                            {{ $jukir->ket_jukir }}
                            @if ($jukir->ket_jukir == 'Non Active' && $jukir->tgl_nonactive)
                                <span
                                    class="ml-1 font-normal opacity-80 text-[10px]">({{ date('d M Y', strtotime($jukir->tgl_nonactive)) }})</span>
                            @endif
                        </span>
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $jukir->status == 'Non-Tunai' ? 'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-400 border border-blue-200/80 dark:border-blue-800' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600' }}">
                            {{ $jukir->status }}
                        </span>

                        @php
                            $comp = $this->complianceScore;
                            $badge = $comp['badge'];
                        @endphp
                        <a href="{{ route('analisa.skor') }}?search={{ urlencode($jukir->nama_jukir) }}"
                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold border transition-transform hover:scale-105 {{ $badge->badgeClass() }}"
                            title="Skor Kepatuhan {{ $this->perYear }}: {{ $comp['score'] }}% (Klik untuk melihat leaderboard)">
                            <span>{{ $badge->icon() }}</span>
                            <span>{{ $badge->label() }} ({{ $comp['score'] }}%)</span>
                        </a>
                    </div>

                    <!-- Lokasi Penugasan -->
                    <div class="mt-2 flex items-center justify-center md:justify-start">
                        <a href="/admin/lokasi/{{ $jukir->lokasi->id }}" target="_blank"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm text-gray-600 dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 transition-colors group">
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-500 transition-colors shrink-0"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <span
                                class="font-semibold text-gray-700 dark:text-gray-200 group-hover:underline">{{ $jukir->lokasi->titik_parkir }}</span>
                            <span class="text-gray-400">•</span>
                            <span>{{ $jukir->lokasi->lokasi_parkir }}</span>
                            <svg class="w-3 h-3 text-gray-400 group-hover:text-blue-500 transition-colors shrink-0"
                                fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                        </a>
                    </div>

                    <!-- Info Merchant / Kode Jukir & Korlap -->
                    <div class="mt-2.5 flex flex-wrap items-center justify-center md:justify-start gap-2">
                        <span
                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg font-mono text-[11px] font-semibold bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-600">
                            <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5.25 8.25h13.5m-13.5 7.5h13.5" />
                            </svg>
                            <span>
                                @if ($jukir->status == 'Non-Tunai')
                                    Merchant: <strong
                                        class="font-bold text-gray-800 dark:text-white">{{ $jukir->merchant->merchant_name ?? '-' }}</strong>
                                @else
                                    Kode: <strong
                                        class="font-bold text-gray-800 dark:text-white">{{ $jukir->kode_jukir ?? '-' }}</strong>
                                @endif
                            </span>
                        </span>

                        @if (optional($jukir->lokasi)->korlap)
                            <span
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-400 border border-gray-200 dark:border-gray-600">
                                <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                                <span>Korlap: <strong
                                        class="font-semibold text-gray-700 dark:text-gray-200">{{ $jukir->lokasi->korlap->nama }}</strong></span>
                            </span>
                        @endif
                    </div>

                    <!-- Tombol Berkas Dokumen & QRIS -->
                    @if (($jukir->document && in_array(Auth::user()->role, ['admin', 'user'], true)) || ($jukir->status == 'Non-Tunai' && optional($jukir->merchant)->qris))
                        <div
                            class="mt-4 pt-3.5 border-t border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-center md:justify-start gap-2.5">
                            @if ($jukir->document && in_array(Auth::user()->role, ['admin', 'user'], true))
                                <a href="{{ route('admin.berkas', ['path' => $jukir->document]) }}" target="_blank"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-indigo-700 bg-indigo-50 hover:bg-indigo-100/80 dark:bg-indigo-950/60 dark:text-indigo-300 dark:hover:bg-indigo-900/50 border border-indigo-200/80 dark:border-indigo-800 shadow-2xs transition-all cursor-pointer">
                                    <svg class="w-4 h-4 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                    </svg>
                                    <span>Lihat Surat Perjanjian</span>
                                </a>
                            @endif

                            @if ($jukir->status == 'Non-Tunai' && optional($jukir->merchant)->qris)
                                <a href="{{ asset('/storage/' . $jukir->merchant->qris) }}" target="_blank"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100/80 dark:bg-emerald-950/60 dark:text-emerald-300 dark:hover:bg-emerald-900/50 border border-emerald-200/80 dark:border-emerald-800 shadow-2xs transition-all cursor-pointer">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M14.25 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 14.25 9.375v-4.5Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5Z" />
                                    </svg>
                                    <span>Unduh / Lihat QRIS</span>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </x-card>

        <!-- Section Biodata & Kontrak Kerja -->
        <x-card class="overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div
                        class="w-7 h-7 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-600 dark:text-purple-100 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                        Biodata Lengkap & Legalitas Kontrak
                    </h3>
                </div>
                <div class="flex items-center gap-2">
                    @if (Gate::allows('manage-data'))
                        <button @click="openModal" wire:click="getPotensi({{ $jukir->id }})"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 transition-all cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400" fill="none"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                            </svg>
                            <span>Atur Jadwal & Potensi</span>
                        </button>
                    @endif
                </div>
            </div>

            <div
                class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-200 dark:divide-gray-700">
                <!-- Data Pribadi -->
                <div class="p-5 space-y-3.5 text-xs">
                    <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Identitas Personal
                    </h4>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-gray-500 dark:text-gray-400">Nama Lengkap</span>
                        <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $jukir->nama_jukir }}</span>
                    </div>
                    <div
                        class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">NIK (KTP)</span>
                        <span class="font-mono font-semibold text-gray-700 dark:text-gray-200">
                            @if (Gate::allows('manage-data'))
                                {{ $jukir->nik_jukir }}
                            @else
                                {{ \App\Support\PdpMasker::maskNik($jukir->nik_jukir) }}
                            @endif
                        </span>
                    </div>
                    <div
                        class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Jenis Kelamin</span>
                        <span
                            class="font-semibold text-gray-700 dark:text-gray-200">{{ $jukir->jenis_kelamin }}</span>
                    </div>
                    <div
                        class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Tempat, Tanggal Lahir</span>
                        <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $jukir->tempat_lahir }},
                            {{ $jukir->tgl_lahir ? date('d F Y', strtotime($jukir->tgl_lahir)) : '-' }}</span>
                    </div>
                    <div
                        class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Nomor Telepon / WhatsApp</span>
                        <span
                            class="font-semibold text-gray-700 dark:text-gray-200">{{ in_array(Auth::user()->role, ['admin', 'user'], true) ? ($jukir->telepon ?? '-') : \App\Support\PdpMasker::maskPhone($jukir->telepon) }}</span>
                    </div>
                    <div
                        class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Alamat Domisili</span>
                        <span
                            class="font-semibold text-gray-700 dark:text-gray-200 text-right uppercase">{{ $jukir->alamat ?? '-' }},
                            {{ $jukir->kec_alamat }}, {{ $jukir->kab_kota_alamat }}</span>
                    </div>
                </div>

                <!-- Ketetapan Kontrak & Operasional -->
                <div class="p-5 space-y-3.5 text-xs">
                    <h4 class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-2">Administrasi
                        Perjanjian
                    </h4>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-gray-500 dark:text-gray-400">Nomor Surat Perjanjian</span>
                        <span
                            class="font-mono font-semibold text-gray-700 dark:text-gray-200">{{ $jukir->no_perjanjian ?? '-' }}</span>
                    </div>
                    <div
                        class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Tanggal Surat Perjanjian</span>
                        <span class="font-semibold text-gray-700 dark:text-gray-200">
                            {{ $jukir->tgl_perjanjian ? date('d F Y', strtotime($jukir->tgl_perjanjian)) : '-' }}
                        </span>
                    </div>
                    <div
                        class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Tanggal Awal Tapping (QRIS)</span>
                        <span class="font-semibold text-gray-700 dark:text-gray-200">
                            {{ $jukir->tgl_terbit_qr ? date('d F Y', strtotime($jukir->tgl_terbit_qr)) : '-' }}
                        </span>
                    </div>
                    <div
                        class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Hari Libur Mingguan</span>
                        <span class="font-semibold text-gray-700 dark:text-gray-200">
                            @if ($jukir->jml_hari_kerja != 7 && !empty($hariLibur))
                                @foreach ($hariLibur as $hari)
                                    <span
                                        class="px-1.5 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-[11px]">{{ $hari }}</span>
                                @endforeach
                            @else
                                <span class="text-gray-400">Tidak Ada Libur (7 Hari)</span>
                            @endif
                        </span>
                    </div>
                    @if ($jukir->old_merchant_id)
                        <div
                            class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                            <span class="text-gray-500 dark:text-gray-400">Merchant Lama</span>
                            <span class="font-semibold text-gray-700 dark:text-gray-200">
                                {{ optional($jukir->oldMerchant)->merchant_name }} ({{ $jukir->old_merchant_id }})
                            </span>
                        </div>
                    @endif
                    <div
                        class="flex justify-between items-center py-1 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-gray-500 dark:text-gray-400">Koordinator Wilayah</span>
                        <span class="font-semibold text-blue-600 dark:text-blue-400">
                            {{ $jukir->lokasi->korlap->nama ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </x-card>

        <!-- Executive Stat Cards (Potensi & Kerja) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <!-- Card 1: Hari & Jam Kerja -->
            <x-card class="p-4 flex items-center gap-3.5">
                <div
                    class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-500 text-blue-500 dark:text-blue-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 3v2.25M17.25 3v2.253M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Jadwal
                        Kerja</p>
                    <h4 class="text-sm sm:text-base font-bold text-gray-800 dark:text-white truncate">
                        {{ $jukir->jml_hari_kerja }} Hari <span
                            class="text-xs font-normal text-gray-400">/minggu</span>
                    </h4>
                </div>
            </x-card>

            <!-- Card 2: Hari Kerja per Bulan -->
            <x-card class="p-4 flex items-center gap-3.5">
                <div
                    class="w-10 h-10 rounded-full bg-orange-100 dark:bg-orange-500 text-orange-500 dark:text-orange-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6.75 3v2.25M17.25 3v2.253M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Hari
                        Kerja / Bulan</p>
                    <h4 class="text-sm sm:text-base font-bold text-gray-800 dark:text-white truncate">
                        {{ $jukir->hari_kerja_bulan ?? 0 }} Hari <span
                            class="text-xs font-normal text-gray-400">/bulan</span>
                    </h4>
                </div>
            </x-card>

            <!-- Card 3: Waktu Kerja -->
            <x-card class="p-4 flex items-center gap-3.5">
                <div
                    class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-500 text-green-500 dark:text-green-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Waktu Kerja</p>
                    <h4 class="text-sm sm:text-base font-bold text-gray-800 dark:text-white truncate">
                        {{ $jukir->waktu_kerja ?? 'Reguler' }}
                    </h4>
                </div>
            </x-card>

            <!-- Card 4: Hari Libur -->
            <x-card class="p-4 flex items-center gap-3.5">
                <div
                    class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-500 dark:text-purple-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Hari Libur</p>
                    @if (!empty($hariLibur))
                        <h4 class="text-sm sm:text-base font-bold text-emerald-600 dark:text-emerald-400 truncate"
                            title="{{ implode(', ', $hariLibur) }}">
                            {{ implode(', ', $hariLibur) }}
                        </h4>
                    @else
                        <h4 class="text-sm sm:text-base font-bold text-gray-400">Tidak Ada</h4>
                    @endif
                </div>
            </x-card>

            <!-- Card 5: Potensi Harian -->
            <x-card class="p-4 flex items-center gap-3.5">
                <div
                    class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-500 text-green-500 dark:text-green-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Potensi Harian</p>
                    <h4 class="text-sm sm:text-base font-bold text-gray-800 dark:text-white truncate">
                        Rp {{ number_format($jukir->potensi_harian) }}
                    </h4>
                </div>
            </x-card>

            <!-- Card 6: Potensi Bulanan -->
            <x-card class="p-4 flex items-center gap-3.5">
                <div
                    class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-500 text-blue-500 dark:text-blue-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Potensi Bulanan</p>
                    <h4 class="text-sm sm:text-base font-bold text-gray-800 dark:text-white truncate">
                        Rp {{ number_format($jukir->potensi_bulanan) }}
                    </h4>
                </div>
            </x-card>

            <!-- Card 7: Potensi UPL (Uji Petik) -->
            <x-card class="p-4 flex items-center gap-3.5">
                <div
                    class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-500 dark:text-purple-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Potensi Harian UPL</p>
                    @if ($jukir->uji_petik > 0)
                        <h4 class="text-sm sm:text-base font-bold text-emerald-600 dark:text-emerald-400 truncate">
                            Rp {{ number_format($jukir->uji_petik) }}
                        </h4>
                    @else
                        <h4 class="text-sm sm:text-base font-bold text-gray-400">Rp 0</h4>
                        <p class="text-[11px] text-gray-400">Belum ada uji petik</p>
                    @endif
                </div>
            </x-card>

            <x-card class="p-4 flex items-center gap-3.5">
                <div
                    class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-500 text-blue-500 dark:text-blue-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                        Potensi Bulanan UPL</p>
                    @if ($jukir->uji_petik > 0)
                        <h4 class="text-sm sm:text-base font-bold text-emerald-600 dark:text-emerald-400 truncate">
                            Rp {{ number_format($jukir->potensi_bulanan_upl) }}
                        </h4>
                    @else
                        <h4 class="text-sm sm:text-base font-bold text-gray-400">Rp 0</h4>
                        <p class="text-[11px] text-gray-400">Belum ada uji petik</p>
                    @endif
                </div>
            </x-card>
        </div>

        <!-- Grid 2 Kolom: Histori Jukir & Jukir Pembantu -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Card Histori Jukir -->
            <x-card class="overflow-hidden flex flex-col">
                <div
                    class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-600 dark:text-purple-100 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-gray-800 dark:text-white uppercase tracking-wider">
                                Histori Perjalanan & Izin Jukir
                            </h3>
                        </div>
                    </div>
                    @if (Gate::allows('manage-data'))
                        <button @click="openModal" wire:click="createHistori"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-blue-600 hover:text-blue-700 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-950/50 transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Tambah Histori</span>
                        </button>
                    @endif
                </div>

                <div class="p-5 flex-1 max-h-96 overflow-y-auto">
                    @if ($jukir->histori_Jukir && $jukir->histori_Jukir->count() > 0)
                        <div class="relative border-l-2 border-gray-200 dark:border-gray-700 ml-3 space-y-6">
                            @foreach ($jukir->histori_Jukir as $data)
                                <div class="relative pl-6">
                                    <span
                                        class="absolute -left-[9px] top-1 w-4 h-4 rounded-full border-2 border-white dark:border-gray-800 bg-blue-600 dark:bg-blue-500"></span>
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-xs font-bold text-gray-800 dark:text-white">
                                                {{ date('d M Y', strtotime($data->tgl_histori)) }}
                                            </span>
                                            <span
                                                class="px-2 py-0.5 rounded text-[11px] font-semibold {{ $data->jenis_histori == 'Jukir Libur' ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200/80 dark:border-amber-800' : 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300' }}">
                                                {{ $data->jenis_histori }}
                                                @if ($data->jenis_histori == 'Jukir Libur')
                                                    ({{ $data->jml_hari_libur }} Hari)
                                                @endif
                                            </span>
                                        </div>
                                        @if (Gate::allows('manage-data'))
                                            <div class="flex items-center gap-1 shrink-0">
                                                <button @click="openModal"
                                                    wire:click="getHistori({{ $data->id }})"
                                                    class="p-1 rounded text-gray-400 hover:text-purple-600 transition-colors"
                                                    title="Edit">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                                                    </svg>
                                                </button>
                                                <button @click="openModal"
                                                    wire:click="deleteHistori({{ $data->id }})"
                                                    class="p-1 rounded text-gray-400 hover:text-rose-600 transition-colors"
                                                    title="Hapus">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                        stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                    @if ($data->histori)
                                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">
                                            {{ $data->histori }}
                                        </p>
                                    @endif
                                    @if ($data->no_surat)
                                        <p class="text-[11px] text-gray-400 font-mono mt-0.5">
                                            No Surat: {{ $data->no_surat }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-8 text-center text-gray-400">
                            <svg class="w-8 h-8 text-gray-300 dark:text-gray-500 mb-2" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <p class="text-xs font-semibold text-gray-600 dark:text-gray-300">Belum ada histori jukir
                            </p>
                            <p class="text-[11px] text-gray-400">Catatan libur/mutasi akan muncul di sini</p>
                        </div>
                    @endif
                </div>
            </x-card>

            <!-- Card Jukir Pembantu -->
            <x-card class="overflow-hidden flex flex-col">
                <div
                    class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div
                            class="w-7 h-7 rounded-full bg-green-100 dark:bg-green-500 text-green-500 dark:text-green-100 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-gray-800 dark:text-white uppercase tracking-wider">
                                Personel Jukir Pembantu
                            </h3>
                        </div>
                    </div>
                    @if (Gate::allows('manage-data'))
                        <button @click="openModal" wire:click="createJukpem"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 dark:text-emerald-400 dark:hover:bg-emerald-950/50 transition-colors cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Tambah Pembantu</span>
                        </button>
                    @endif
                </div>

                <div class="p-5 flex-1 max-h-96 overflow-y-auto">
                    @if ($jukir->jukir_pembantu && $jukir->jukir_pembantu->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($jukir->jukir_pembantu as $data)
                                <div
                                    class="p-3 rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <a href="/storage/{{ $data->foto }}" target="_blank" class="shrink-0">
                                            @if ($data->foto)
                                                <img class="w-11 h-11 rounded-lg object-cover border border-gray-200 dark:border-gray-600"
                                                    src="/storage/{{ $data->foto }}"
                                                    onerror="this.onerror=null;this.src='{{ asset('img/noimage.jpg') }}';"
                                                    alt="{{ $data->nama }}">
                                            @else
                                                <div
                                                    class="w-11 h-11 rounded-lg bg-gray-200 dark:bg-gray-600 flex items-center justify-center font-bold text-gray-500 text-xs">
                                                    {{ strtoupper(substr($data->nama, 0, 2)) }}
                                                </div>
                                            @endif
                                        </a>
                                        <div class="min-w-0">
                                            @if (Gate::allows('manage-data'))
                                                <button @click="openModal" wire:click="getJukpem({{ $data->id }})"
                                                    class="text-xs font-bold text-gray-800 dark:text-white hover:text-purple-600 truncate block text-left">
                                                    {{ $data->nama }}
                                                </button>
                                            @else
                                                <span class="text-xs font-bold text-gray-800 dark:text-white truncate block text-left">
                                                    {{ $data->nama }}
                                                </span>
                                            @endif
                                            <span class="text-[11px] text-gray-400 font-mono block truncate">NIK:
                                                {{ in_array(Auth::user()->role, ['admin', 'user'], true) ? ($data->nik ?? '-') : \App\Support\PdpMasker::maskNik($data->nik) }}</span>
                                        </div>
                                    </div>
                                    @if (Gate::allows('manage-data'))
                                        <button @click="openModal" wire:click="deleteJukpem({{ $data->id }})"
                                            class="p-1.5 rounded-lg text-gray-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors shrink-0"
                                            title="Hapus">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-8 text-center text-gray-400">
                            <svg class="w-8 h-8 text-gray-300 dark:text-gray-500 mb-2" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <p class="text-xs font-semibold text-gray-600 dark:text-gray-300">Belum ada jukir
                                pembantu
                            </p>
                            <p class="text-[11px] text-gray-400">Klik tombol Tambah Pembantu jika jukir memiliki
                                pembantu
                            </p>
                        </div>
                    @endif
                </div>
            </x-card>
        </div>

        <!-- Riwayat Surat Peringatan (SP) & Klarifikasi -->
        <x-card class="overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div
                        class="w-7 h-7 shrink-0 rounded-full bg-orange-100 dark:bg-orange-500 text-orange-500 dark:text-orange-100 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Riwayat Surat Peringatan (SP) &amp; Klarifikasi
                        </h3>
                        <p class="text-[11px] text-gray-400">Rekam jejak teguran administratif dan status pelunasan
                            kurang setor</p>
                    </div>
                </div>
                <span
                    class="inline-flex items-center shrink-0 whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                    {{ $jukir->suratPeringatan->count() }} Surat
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr
                            class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 font-semibold border-b border-gray-200 dark:border-gray-700 uppercase tracking-wider text-[11px]">
                            <th class="px-4 py-3 whitespace-nowrap">No.</th>
                            <th class="px-4 py-3 whitespace-nowrap">Tipe SP</th>
                            <th class="px-4 py-3 whitespace-nowrap">Nomor &amp; Tgl Surat</th>
                            <th class="px-4 py-3 whitespace-nowrap">Tgl Klarifikasi</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Kurang Setor</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status Pembayaran</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($jukir->suratPeringatan as $index => $peringatan)
                            @php
                                $klarifikasi = $peringatan->surat_klarifikasi;
                                $tipeClass = match ($peringatan->tipe) {
                                    'Surat Panggilan' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-300 border-rose-200 dark:border-rose-800',
                                    'SP 2' => 'bg-orange-50 text-orange-700 dark:bg-orange-950/60 dark:text-orange-300 border-orange-200 dark:border-orange-800',
                                    default => 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-400 font-mono-num">{{ $index + 1 }}.</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $tipeClass }}">
                                        {{ $peringatan->tipe }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span
                                        class="font-semibold text-gray-800 dark:text-white block">{{ $peringatan->no_sp }}</span>
                                    <span
                                        class="text-[11px] text-gray-400">{{ date('d M Y', strtotime($peringatan->tanggal_sp)) }}</span>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($peringatan->is_confirmed)
                                        <span
                                            class="text-gray-700 dark:text-gray-300">{{ date('d M Y', strtotime($peringatan->surat_klarifikasi->tgl_klarifikasi)) }}</span>
                                    @else
                                        <span
                                            class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 shrink-0"></span>
                                            Belum Klarifikasi
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right font-semibold font-mono-num text-gray-700 dark:text-gray-200">
                                    @if ($peringatan->is_confirmed)
                                        Rp {{ number_format($peringatan->surat_klarifikasi->jml_kurang_setor) }}
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($peringatan->is_confirmed)
                                        @if ($peringatan->surat_klarifikasi->is_lunas == 1)
                                            <span
                                                class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 shrink-0"></span>
                                                Lunas
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 shrink-0"></span>
                                                Dalam Proses
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-gray-400 italic text-[11px]">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right">
                                    @if ($peringatan->is_confirmed)
                                        <a href="{{ url('admin/peringatan/' . $peringatan->surat_klarifikasi->id) }}"
                                            target="_blank"
                                            class="inline-flex items-center whitespace-nowrap gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-blue-600 hover:text-blue-700 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-950/50 transition-colors">
                                            <span>Buka Surat</span>
                                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                            </svg>
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-300 dark:text-gray-500 mb-2" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        <p class="font-medium text-gray-500 dark:text-gray-400">Tidak ada riwayat
                                            surat
                                            peringatan</p>
                                        <p class="text-[11px] text-gray-400">Juru parkir memiliki catatan disiplin
                                            yang
                                            baik</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <!-- Rekapitulasi Perolehan Tahunan -->
        <x-card class="overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div
                        class="w-7 h-7 shrink-0 rounded-full bg-purple-100 dark:bg-purple-500 text-purple-600 dark:text-purple-100 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Perolehan &amp; Setoran Tahunan
                        </h3>
                        <p class="text-[11px] text-gray-400">
                            @if ($jukir->status == 'Non-Tunai')
                                Merchant: {{ $jukir->merchant->merchant_name ?? '-' }}
                            @else
                                Kode Jukir: {{ $jukir->kode_jukir ?? '-' }}
                            @endif
                        </p>
                    </div>
                </div>
                <span class="shrink-0 whitespace-nowrap text-xs font-semibold text-gray-500 dark:text-gray-400">
                    Arsip Rekap Setoran
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr
                            class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 font-semibold border-b border-gray-200 dark:border-gray-700 uppercase tracking-wider text-[11px]">
                            <th class="px-4 py-3 whitespace-nowrap max-md:max-w-none max-md:overflow-visible">Tahun</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Jumlah Trx</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Potensi Tahunan</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Total Non-Tunai</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Bayar Kurang Setor</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Kompensasi</th>
                            <th class="px-4 py-3 whitespace-nowrap text-right">Kurang Setor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @php $rekapTahunList = $this->rekapTahunan; @endphp
                        @foreach ($rekapTahunList as $data)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-4 py-3 whitespace-nowrap max-md:max-w-none max-md:overflow-visible font-bold text-gray-800 dark:text-white font-mono-num">
                                    {{ $data->tahun }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right font-mono-num text-gray-700 dark:text-gray-300">
                                    {{ number_format($data->Jml_Trx) }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right font-mono-num font-semibold text-gray-700 dark:text-gray-200">
                                    Rp {{ number_format($data->Potensi) }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right font-mono-num font-semibold text-blue-600 dark:text-blue-400">
                                    Rp {{ number_format($data->NonTunai) }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right font-mono-num text-gray-700 dark:text-gray-300">
                                    Rp {{ number_format($jukir->jmlBayarKurangSetor($data->tahun)) }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right font-mono-num text-gray-700 dark:text-gray-300">
                                    Rp {{ number_format($jukir->jmlKompensasi($data->tahun)) }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-right">
                                    @php
                                        $kurangSetorVal =
                                            $data->tahun < 2025
                                                ? $data->Kurang_Setor + $jukir->jmlKompensasi($data->tahun)
                                                : $data->Kurang_Setor;
                                        $badgeTahunClass =
                                            (float) $data->NonTunai == 0
                                                ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200/80 dark:border-rose-800'
                                                : ($kurangSetorVal >= 0
                                                    ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/80 dark:border-emerald-800'
                                                    : 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200/80 dark:border-amber-800');
                                    @endphp
                                    <span
                                        class="inline-flex items-center whitespace-nowrap font-mono-num px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $badgeTahunClass }}">
                                        Rp {{ $kurangSetorVal >= 0 ? '+' . number_format($kurangSetorVal) : number_format($kurangSetorVal) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot
                        class="bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-700 font-bold text-gray-800 dark:text-white">
                        <tr>
                            <td class="px-4 py-3.5 whitespace-nowrap max-md:max-w-none max-md:overflow-visible">Total Keseluruhan</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num">
                                {{ number_format($rekapTahunList->sum('Jml_Trx')) }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num">Rp {{ number_format($rekapTahunList->sum('Potensi')) }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num text-blue-600 dark:text-blue-400">Rp {{ number_format($rekapTahunList->sum('NonTunai')) }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num">Rp {{ number_format($jukir->jmlBayarKurangSetorAll()) }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num">Rp {{ number_format($jukir->totalKompensasi()) }}</td>
                            <td
                                class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num font-bold {{ $this->kurangSetorWithKompensasi >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                Rp {{ number_format($this->kurangSetorWithKompensasi) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div
                class="px-5 py-3 bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 text-[11px] text-gray-500 dark:text-gray-400">
                Catatan: Jumlah hari izin sebanyak <b>{{ $jukir->totalHariLibur() }} hari</b> dengan total kompensasi
                <b>Rp {{ number_format($jukir->totalKompensasi()) }}</b>
            </div>
        </x-card>

        <!-- Rekapitulasi Perolehan Bulanan -->
        <x-card class="overflow-hidden">
            <div
                class="px-5 py-4 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div
                        class="w-7 h-7 shrink-0 rounded-full bg-green-100 dark:bg-green-500 text-green-500 dark:text-green-100 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 3v2.25M17.25 3v2.253M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                            Rincian Perolehan Bulanan
                        </h3>
                        <p class="text-[11px] text-gray-400">Monitoring kepatuhan setoran per bulan</p>
                    </div>
                </div>

                @if ($jukir->status == 'Non-Tunai')
                    <!-- Dropdown Pilihan Tahun -->
                    <div class="flex items-center gap-2.5 shrink-0">
                        <span class="text-xs whitespace-nowrap text-gray-500 dark:text-gray-400">Pilih Tahun:</span>
                        <div class="flex items-center gap-2">
                            <select name="perYear" wire:model.live="perYear" wire:loading.attr="disabled"
                                wire:target="perYear"
                                class="px-3 py-1.5 text-xs font-semibold rounded-lg border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 focus:outline-none focus:border-purple-400 focus:shadow-outline-purple transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                                <option value="2022">2022</option>
                                <option value="2023">2023</option>
                                <option value="2024">2024</option>
                                <option value="2025">2025</option>
                                <option value="2026">2026</option>
                            </select>
                            <div wire:loading wire:target="perYear"
                                class="flex items-center gap-1.5 text-xs text-blue-600 dark:text-blue-400">
                                <svg class="w-3.5 h-3.5 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <span class="text-[11px] font-medium hidden sm:inline">Memuat...</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            @if ($jukir->status == 'Non-Tunai')
                <div class="overflow-x-auto transition-opacity" wire:loading.class="opacity-40"
                    wire:target="perYear">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr
                                class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 font-semibold border-b border-gray-200 dark:border-gray-700 uppercase tracking-wider text-[11px]">
                                <th class="px-4 py-3 whitespace-nowrap max-md:max-w-none max-md:overflow-visible">Bulan</th>
                                <th class="px-4 py-3 whitespace-nowrap text-right">Jml Trx</th>
                                <th class="px-4 py-3 whitespace-nowrap text-right">Potensi Bulanan</th>
                                <th class="px-4 py-3 whitespace-nowrap text-right">Non-Tunai</th>
                                <th class="px-4 py-3 whitespace-nowrap text-right">Kompensasi</th>
                                <th class="px-4 py-3 whitespace-nowrap text-right">Kurang Setor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @php $rekapBulanList = $this->rekapBulanan; @endphp
                            @foreach ($rekapBulanList as $data)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap max-md:max-w-none max-md:overflow-visible font-semibold text-gray-800 dark:text-white">
                                        {{ date('F', mktime(0, 0, 0, $data->bulan, 1)) }} {{ $data->tahun }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right font-mono-num text-gray-700 dark:text-gray-300">
                                        {{ number_format($data->jml_trx) }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right font-mono-num text-gray-700 dark:text-gray-200">
                                        Rp {{ number_format($data->potensi) }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right font-mono-num font-semibold text-blue-600 dark:text-blue-400">
                                        Rp {{ number_format($data->non_tunai) }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right font-mono-num text-gray-700 dark:text-gray-300">
                                        Rp {{ number_format($jukir->jmlKompensasiMonth($data->bulan, $data->tahun)) }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right">
                                        @php
                                            $kurangSetorBulan =
                                                $data->tahun >= 2025
                                                    ? $data->kurang_setor
                                                    : $data->kurang_setor +
                                                        $jukir->jmlKompensasiMonth($data->bulan, $data->tahun);
                                            $badgeBulanClass =
                                                (float) $data->non_tunai == 0
                                                    ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/60 dark:text-rose-400 border border-rose-200/80 dark:border-rose-800'
                                                    : ($kurangSetorBulan >= 0
                                                        ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-400 border border-emerald-200/80 dark:border-emerald-800'
                                                        : 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-400 border border-amber-200/80 dark:border-amber-800');
                                        @endphp
                                        <span
                                            class="inline-flex items-center whitespace-nowrap font-mono-num px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $badgeBulanClass }}">
                                            Rp {{ $kurangSetorBulan >= 0 ? '+' . number_format($kurangSetorBulan) : number_format($kurangSetorBulan) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot
                            class="bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-700 font-bold text-gray-800 dark:text-white">
                            <tr>
                                <td class="px-4 py-3.5 whitespace-nowrap max-md:max-w-none max-md:overflow-visible">Total Tahun {{ $perYear }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num">
                                    {{ number_format($rekapBulanList->sum('jml_trx')) }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num">Rp {{ number_format($rekapBulanList->sum('potensi')) }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num text-blue-600 dark:text-blue-400">Rp {{ number_format($rekapBulanList->sum('non_tunai')) }}</td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num">Rp {{ number_format($this->jukir->jmlKompensasi($perYear)) }}</td>
                                @php
                                    $totalKurangSetorTahun = $this->kurangSetorWithKompensasiTahunan($perYear);
                                @endphp
                                <td
                                    class="px-4 py-3.5 whitespace-nowrap text-right font-mono-num font-bold {{ $totalKurangSetorTahun >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                    Rp {{ number_format($totalKurangSetorTahun) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div
                    class="px-5 py-3 bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 text-[11px] text-gray-500 dark:text-gray-400">
                    Catatan: Jumlah hari izin tahun {{ $perYear }} sebanyak
                    <b>{{ $jukir->jmlHariLibur($perYear) }} hari</b> dengan total kompensasi <b>Rp {{ number_format($jukir->jmlKompensasi($perYear)) }}</b>
                </div>
            @else
                <div class="p-6 text-center text-gray-400">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-300">Juru Parkir Masih Menggunakan
                        Sistem Tunai</p>
                    <p class="text-[11px] text-gray-400 mt-0.5">Rincian per bulan otomatis aktif saat dialihkan ke
                        metode
                        Non-Tunai (QRIS)</p>
                </div>
            @endif
        </x-card>

        <!-- Transaksi Non-Tunai Livewire Component -->
        @if ($jukir->merchant_id > 1000 && $jukir->status == 'Non-Tunai')
            <div class="mt-6">
                @livewire('non-tunai.non-tunai-detail', ['merchant_id' => $jukir->merchant_id])

                @if ($jukir->old_merchant_id)
                    <div class="mt-6">
                        @livewire('non-tunai.non-tunai-detail', ['merchant_id' => $jukir->old_merchant_id])
                    </div>
                @endif
            </div>
        @endif

        <!-- Modals Sub-Komponen -->
        @if ($jukpemUpdate)
            @livewire('jukir.pembantu.edit-jukir-pembantu')
        @elseif ($jukpemAdd)
            @livewire('jukir.pembantu.create-jukir-pembantu', ['jukir_id' => $jukir->id])
        @elseif ($historiUpdate)
            @livewire('jukir.histori.edit-histori-jukir')
        @elseif ($historiAdd)
            @livewire('jukir.histori.create-histori-jukir', ['jukir_id' => $jukir->id])
        @elseif ($historiDelete)
            <!-- Modal Konfirmasi Hapus Histori -->
            <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50">
                <div @histori-deleted.window="closeModal" x-show="isModalOpen"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                    @keydown.escape.window="closeModal"
                    class="w-full max-w-md bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl overflow-hidden"
                    role="dialog" id="modal">
                    <form wire:submit.prevent="destroyHistori({{ $historiId }})" class="p-6">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-500 text-red-500 dark:text-red-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                                    Hapus Data Histori Jukir?
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    Data riwayat yang dihapus tidak dapat dipulihkan kembali. Anda yakin ingin
                                    melanjutkan
                                    tindakan ini?
                                </p>
                            </div>
                        </div>
                        <div
                            class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" @click="closeModal"
                                class="px-3.5 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 rounded-lg transition-all cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-lg shadow-xs shadow-rose-500/20 transition-all cursor-pointer">
                                Ya, Hapus Histori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @elseif ($jukirUpdate)
            @livewire('jukir.edit-jukir')
        @elseif ($potensiUpdate)
            @livewire('jukir.potensi.edit-potensi', ['jukir_id' => $jukir->id])
        @elseif($jukpemDelete)
            <!-- Modal Konfirmasi Hapus Jukir Pembantu -->
            <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-black/50">
                <div @jukpem-deleted.window="closeModal" x-show="isModalOpen"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                    @keydown.escape.window="closeModal"
                    class="w-full max-w-md bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-xl overflow-hidden"
                    role="dialog" id="modal">
                    <form wire:submit.prevent="destroy({{ $jukpemId }})" class="p-6">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-10 h-10 rounded-full bg-red-100 dark:bg-red-500 text-red-500 dark:text-red-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-gray-800 dark:text-white">
                                    Hapus Jukir Pembantu?
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    Yakin ingin menghapus data <b>{{ $jukpemName }}</b>? Data yang sudah dihapus
                                    akan
                                    hilang secara permanen.
                                </p>
                            </div>
                        </div>
                        <div
                            class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <button type="button" @click="closeModal"
                                class="px-3.5 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 rounded-lg transition-all cursor-pointer">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 active:bg-rose-800 rounded-lg shadow-xs shadow-rose-500/20 transition-all cursor-pointer">
                                Ya, Hapus Pembantu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
