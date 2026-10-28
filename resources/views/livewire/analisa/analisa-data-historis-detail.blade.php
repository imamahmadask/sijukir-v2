<div>
    <div class="container grid mx-auto">

        {{-- Header: back button --}}
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <a href="{{ route('analisa.historis') }}"
                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-600 dark:hover:bg-gray-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Analisa Historis
            </a>
        </div>

        {{-- Tabs Tipe Data --}}
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach ($tipeList as $key => $label)
                @php
                    $isActive = $tipe === $key;
                    $isNon = str_contains($key, 'non_aktif');
                    $activeClass = $isNon
                        ? 'bg-red-600 text-white border-red-600'
                        : 'bg-blue-600 text-white border-blue-600';
                    $activeBadgeClass = $isNon ? 'bg-white text-red-700' : 'bg-white text-blue-700';
                @endphp
                <button wire:click="setTipe('{{ $key }}')"
                    class="px-4 py-2 text-sm font-medium border rounded-lg transition-colors duration-150 focus:outline-none
                    {{ $isActive ? $activeClass : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700' }}">
                    {{ $label }}
                    @if ($summary)
                        <span
                            class="ml-1 px-2 py-0.5 text-xs font-semibold rounded-full {{ $isActive ? $activeBadgeClass : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }}">
                            {{ number_format($summary->{$key} ?? 0, 0, ',', '.') }}
                        </span>
                    @endif
                </button>
            @endforeach
        </div>

        {{-- Stat Cards Summary (Potensi Bulanan & Tahunan) --}}
        <div class="grid gap-4 mb-4 md:grid-cols-3">
            {{-- Card 1: Total Data --}}
            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                <div
                    class="p-3 mr-4 {{ $isJukir ? 'text-orange-500 bg-orange-100 dark:text-orange-100 dark:bg-orange-500' : 'text-purple-500 bg-purple-100 dark:text-purple-100 dark:bg-purple-500' }} rounded-full">
                    @if ($isJukir)
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z">
                            </path>
                        </svg>
                    @else
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                            </path>
                        </svg>
                    @endif
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                        Total {{ $tipeList[$tipe] }}
                    </p>
                    <p class="text-xl font-bold text-gray-700 dark:text-gray-200">
                        {{ number_format($cardSummary['total_count'], 0, ',', '.') }}
                        <span
                            class="text-xs font-normal text-gray-500 dark:text-gray-400">{{ $isJukir ? 'Jukir' : 'Titik' }}</span>
                    </p>
                    <p class="text-[11px] text-gray-400 dark:text-gray-500 italic">Tahun {{ $tahun }}</p>
                </div>
            </div>

            {{-- Card 2: Potensi Bulanan --}}
            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                        Total Potensi Bulanan
                    </p>
                    <p class="text-xl font-bold text-blue-600 dark:text-blue-400">
                        Rp {{ number_format($cardSummary['potensi_bulanan'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-gray-400 dark:text-gray-500 italic">
                        {{ $tipe === 'titik_non_aktif' ? 'Jukir non-aktif tahun ' . $tahun : 'Akumulasi per bulan' }}
                    </p>
                </div>
            </div>

            {{-- Card 3: Potensi Tahunan --}}
            <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
                <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                        Total Potensi Tahunan
                    </p>
                    <p class="text-xl font-bold text-green-600 dark:text-green-400">
                        Rp {{ number_format($cardSummary['potensi_tahunan'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-gray-400 dark:text-gray-500 italic">Potensi bulanan × 12 bulan</p>
                </div>
            </div>
        </div>

        {{-- Filter Bar --}}
        <div class="p-4 mb-4 rounded-2xl shadow-xs bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-12">
                {{-- Search --}}
                <div class="flex items-center w-full sm:col-span-2 md:col-span-3 lg:col-span-3">
                    <div class="relative w-full text-slate-500">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-slate-400" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" wire:model.live.debounce.400ms="search"
                            placeholder="{{ $isJukir ? 'Cari nama jukir, kode, titik...' : 'Cari titik, lokasi...' }}"
                            class="form-input pl-9 pr-3 py-2 text-xs rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800" />
                    </div>
                </div>

                {{-- Filter Kecamatan --}}
                <div class="flex items-center w-full sm:col-span-1 lg:col-span-2">
                    <select wire:model.live="kecamatan" title="Filter Kecamatan"
                        class="form-select text-xs py-2 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                        <option value="">Semua Kecamatan</option>
                        @foreach ($kecamatanList as $kec)
                            <option value="{{ $kec->id }}">{{ $kec->Kecamatan }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Korlap --}}
                <div class="flex items-center w-full sm:col-span-1 lg:col-span-2">
                    <select wire:model.live="korlap" title="Filter Korlap"
                        class="form-select text-xs py-2 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                        <option value="">Semua Korlap</option>
                        @foreach ($korlapList as $k)
                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tahun --}}
                <div class="flex items-center w-full sm:col-span-1 lg:col-span-2">
                    <select wire:model.live="tahun"
                        class="form-select text-xs py-2 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                        @foreach ($years as $y)
                            <option value="{{ $y }}">Tahun {{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Sorting Tanggal --}}
                <div class="flex items-center w-full sm:col-span-1 lg:col-span-2">
                    <select wire:model.live="sort" title="Urutkan berdasarkan tanggal"
                        class="form-select text-xs py-2 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                        @foreach ($sortOptions as $value => $label)
                            <option value="{{ $value }}">Urut: {{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Per Page --}}
                <div class="flex items-center w-full sm:col-span-1 lg:col-span-1">
                    <select wire:model.live="perPage"
                        class="form-select text-xs py-2 rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800">
                        <option value="25">25/hal</option>
                        <option value="50">50/hal</option>
                        <option value="100">100/hal</option>
                    </select>
                </div>
            </div>

            {{-- Indikator Filter Aktif & Reset --}}
            @if ($search || $kecamatan || $korlap)
                <div class="flex flex-wrap items-center gap-2 px-2 pt-2 mt-2 text-xs border-t border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400">
                    <span class="font-medium">Filter aktif:</span>
                    @if ($search)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            Cari: "{{ $search }}"
                            <button type="button" wire:click="$set('search', '')" class="ml-1 text-blue-600 hover:text-blue-900 dark:text-blue-300 font-bold" title="Hapus pencarian">×</button>
                        </span>
                    @endif
                    @if ($kecamatan)
                        @php $activeKec = $kecamatanList->firstWhere('id', (int) $kecamatan); @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                            Kecamatan: {{ $activeKec->Kecamatan ?? $kecamatan }}
                            <button type="button" wire:click="$set('kecamatan', '')" class="ml-1 text-green-600 hover:text-green-900 dark:text-green-300 font-bold" title="Hapus filter kecamatan">×</button>
                        </span>
                    @endif
                    @if ($korlap)
                        @php $activeKor = $korlapList->firstWhere('id', (int) $korlap); @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                            Korlap: {{ $activeKor->nama ?? $korlap }}
                            <button type="button" wire:click="$set('korlap', '')" class="ml-1 text-purple-600 hover:text-purple-900 dark:text-purple-300 font-bold" title="Hapus filter korlap">×</button>
                        </span>
                    @endif
                    <button type="button" wire:click="resetFilter"
                        class="ml-auto text-xs font-semibold text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 hover:underline">
                        Reset Filter
                    </button>
                </div>
            @endif
        </div>

        {{-- Main Table --}}
        <div class="w-full mb-8 overflow-hidden bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="flex flex-wrap items-center justify-between px-4 pt-3">
                <h3 class="text-md font-semibold text-gray-700 dark:text-gray-200">
                    Daftar {{ $tipeList[$tipe] }} Tahun {{ $tahun }}
                    @if ($kecamatan)
                        @php $activeKec = $kecamatanList->firstWhere('id', (int) $kecamatan); @endphp
                        <span class="text-xs font-normal text-green-600 dark:text-green-400">(Kec. {{ $activeKec->Kecamatan ?? $kecamatan }})</span>
                    @endif
                    @if ($korlap)
                        @php $activeKor = $korlapList->firstWhere('id', (int) $korlap); @endphp
                        <span class="text-xs font-normal text-purple-600 dark:text-purple-400">(Korlap: {{ $activeKor->nama ?? $korlap }})</span>
                    @endif
                </h3>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    Total: <span class="font-semibold">{{ number_format($rows->total(), 0, ',', '.') }}</span> data
                    <span wire:loading class="ml-2 italic">memuat...</span>
                </span>
            </div>

            <hr class="my-2 border-2 border-indigo-500">

            <div class="w-full overflow-x-auto">
                <table class="w-full whitespace-no-wrap">
                    <thead>
                        @php
                            [$sortField, $sortDir] = explode('_', $sort);
                            $sortIcon = fn($field) => $sortField === $field
                                ? '<span class="text-purple-600 dark:text-purple-400">' .
                                    ($sortDir === 'asc' ? '↑' : '↓') .
                                    '</span>'
                                : '<span class="text-gray-400">↕</span>';
                            $sortableTh =
                                'px-4 py-3 cursor-pointer select-none hover:text-purple-600 dark:hover:text-purple-400';
                        @endphp
                        <tr
                            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                            <th class="px-4 py-3">No</th>
                            @if ($isJukir)
                                <th class="px-4 py-3">Jukir</th>
                                <th class="px-4 py-3">Titik / Lokasi</th>
                                <th class="px-4 py-3">Korlap</th>
                                <th class="px-4 py-3">Status</th>
                                <th wire:click="sortBy('aktif')" class="{{ $sortableTh }}">
                                    Tgl Perjanjian {!! $sortIcon('aktif') !!}
                                </th>
                                <th wire:click="sortBy('nonaktif')" class="{{ $sortableTh }}">
                                    Tgl Non-Aktif {!! $sortIcon('nonaktif') !!}
                                </th>
                                <th class="px-4 py-3 text-right">Potensi Bulanan</th>
                            @else
                                <th class="px-4 py-3">Titik Parkir</th>
                                <th class="px-4 py-3">Nama Jukir</th>
                                <th class="px-4 py-3">Korlap</th>
                                <th wire:click="sortBy('aktif')" class="{{ $sortableTh }}">
                                    Tgl Registrasi {!! $sortIcon('aktif') !!}
                                </th>
                                @if ($tipe === 'titik_non_aktif')
                                    <th wire:click="sortBy('nonaktif')" class="{{ $sortableTh }}">
                                        Tgl Non-Aktif {!! $sortIcon('nonaktif') !!}
                                    </th>
                                @endif
                                <th class="px-4 py-3 text-right">Jml Jukir</th>
                                <th class="px-4 py-3 text-right">Potensi Bulanan</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100 dark:divide-gray-700 dark:bg-gray-800">
                        @forelse ($rows as $index => $row)
                            <tr class="text-gray-700 dark:text-gray-300"
                                wire:key="row-{{ $tipe }}-{{ $row->id }}">
                                <td class="px-4 py-3 text-sm">{{ $rows->firstItem() + $index }}</td>
                                @if ($isJukir)
                                    <td class="px-4 py-3 text-sm">
                                        <a href="{{ route('jukir.detail', $row->id) }}" target="_blank"
                                            class="font-semibold text-purple-600 hover:text-purple-800 hover:underline dark:text-purple-400 dark:hover:text-purple-300"
                                            title="{{ $row->nama_jukir }}">
                                            {{ Str::limit($row->nama_jukir, 20) }}
                                        </a>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $row->merchant_name ?: ($row->kode_jukir ?: '-') }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        @if ($row->lokasi_id)
                                            <a href="{{ route('lokasi.detail', $row->lokasi_id) }}" target="_blank"
                                                class="text-xs font-semibold hover:underline"
                                                title="{{ $row->titik_parkir }}">{{ Str::limit($row->titik_parkir, 20) ?? '-' }}</a>
                                        @else
                                            <span class="text-xs">-</span>
                                        @endif
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $row->lokasi_parkir }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-3 text-xs">{{ $row->korlap }}
                                        <p class="text-xs italic text-gray-400 dark:text-gray-500">
                                            {{ $row->kecamatan }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        <div class="flex flex-col items-start gap-1">
                                            @if ($row->status)
                                                @php
                                                    $statusClass = match ($row->status) {
                                                        'Non-Tunai'
                                                            => 'text-green-700 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-600',
                                                        'Tunai'
                                                            => 'text-orange-700 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-600',
                                                        default
                                                            => 'text-gray-700 bg-gray-100 rounded-full dark:text-gray-200 dark:bg-gray-700',
                                                    };
                                                @endphp
                                                <span
                                                    class="px-2 py-0.5 font-semibold leading-tight {{ $statusClass }}">
                                                    {{ $row->status }}
                                                </span>
                                            @endif

                                            @if ($row->ket_jukir)
                                                @php
                                                    $ketClass = match ($row->ket_jukir) {
                                                        'Active'
                                                            => 'text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100',
                                                        'Non Active'
                                                            => 'text-red-700 bg-red-100 rounded-full dark:bg-red-700 dark:text-red-100',
                                                        default
                                                            => 'text-orange-700 bg-orange-100 rounded-full dark:bg-orange-700 dark:text-orange-100',
                                                    };
                                                @endphp
                                                <span
                                                    class="px-2 py-0.5 font-medium leading-tight {{ $ketClass }}">
                                                    {{ $row->ket_jukir }}
                                                </span>
                                            @endif

                                            @if (!$row->status && !$row->ket_jukir)
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        {{ $row->tgl_perjanjian ? \Carbon\Carbon::parse($row->tgl_perjanjian)->translatedFormat('d M Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        {{ $row->tgl_nonactive ? \Carbon\Carbon::parse($row->tgl_nonactive)->translatedFormat('d M Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 font-mono text-sm text-right">
                                        Rp {{ number_format($row->potensi_bulanan ?? 0, 0, ',', '.') }}
                                    </td>
                                @else
                                    <td class="px-4 py-3 text-sm">
                                        <a href="{{ route('lokasi.detail', $row->id) }}" target="_blank"
                                            class="font-semibold text-purple-600 hover:text-purple-800 hover:underline dark:text-purple-400 dark:hover:text-purple-300"
                                            title="{{ $row->titik_parkir }}">
                                            {{ Str::limit($row->titik_parkir, 20) }}
                                        </a>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $row->lokasi_parkir }}
                                        </p>
                                        @if ($row->jenis_lokasi)
                                            <p class="text-xs italic text-gray-400 dark:text-gray-500">
                                                {{ $row->jenis_lokasi }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        @php
                                            $jukirs = $jukirByLokasi[$row->id] ?? collect();
                                        @endphp
                                        @if ($jukirs->isEmpty())
                                            <span class="italic text-gray-400">-</span>
                                        @elseif ($jukirs->count() === 1)
                                            @php $j = $jukirs->first(); @endphp
                                            <div class="flex flex-col items-start gap-0.5">
                                                <a href="{{ route('jukir.detail', $j->id) }}" target="_blank"
                                                    class="font-semibold text-purple-600 hover:text-purple-800 hover:underline dark:text-purple-400 dark:hover:text-purple-300"
                                                    title="{{ $j->nama_jukir }}">
                                                    {{ Str::limit($j->nama_jukir, 20) }}
                                                </a>
                                                @if ($j->merchant_name || $j->kode_jukir)
                                                    <span
                                                        class="text-xs text-gray-500 dark:text-gray-400">{{ $j->merchant_name ?: $j->kode_jukir }}</span>
                                                @endif
                                                @if ($j->ket_jukir)
                                                    <span
                                                        class="mt-0.5 px-2 py-0.5 text-[10px] font-medium leading-tight rounded-full {{ $j->ket_jukir === 'Active' ? 'bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100' : 'bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100' }}">
                                                        {{ $j->ket_jukir }}
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                                                @foreach ($jukirs as $j)
                                                    <div
                                                        class="flex items-start gap-1.5 pb-1.5 border-b border-gray-100 dark:border-gray-700 last:border-b-0 last:pb-0">
                                                        <span
                                                            class="text-xs font-semibold text-gray-400 dark:text-gray-500">{{ $loop->iteration }}.</span>
                                                        <div class="flex flex-col items-start gap-0.5">
                                                            <a href="{{ route('jukir.detail', $j->id) }}"
                                                                target="_blank"
                                                                class="font-semibold text-purple-600 hover:text-purple-800 hover:underline dark:text-purple-400 dark:hover:text-purple-300"
                                                                title="{{ $j->nama_jukir }}">
                                                                {{ Str::limit($j->nama_jukir, 20) }}
                                                            </a>
                                                            @if ($j->merchant_name || $j->kode_jukir)
                                                                <span
                                                                    class="text-xs text-gray-500 dark:text-gray-400">{{ $j->merchant_name ?: $j->kode_jukir }}</span>
                                                            @endif
                                                            @if ($j->ket_jukir)
                                                                <span
                                                                    class="mt-0.5 px-2 py-0.5 text-[10px] font-medium leading-tight rounded-full {{ $j->ket_jukir === 'Active' ? 'bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100' : 'bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100' }}">
                                                                    {{ $j->ket_jukir }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs">{{ $row->korlap }}
                                        <p>{{ $row->kecamatan }}</p>
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        {{ $row->tgl_registrasi ? \Carbon\Carbon::parse($row->tgl_registrasi)->translatedFormat('d M Y') : '-' }}
                                    </td>
                                    @if ($tipe === 'titik_non_aktif')
                                        <td class="px-4 py-3 text-xs text-red-600">
                                            {{ $row->tgl_nonaktif ? \Carbon\Carbon::parse($row->tgl_nonaktif)->translatedFormat('d M Y') : '-' }}
                                        </td>
                                    @endif
                                    <td class="px-4 py-3 text-sm text-right font-semibold">{{ $row->jumlah_jukir }}
                                    </td>
                                    <td class="px-4 py-3 font-mono text-sm text-right">
                                        Rp {{ number_format($row->potensi_bulanan ?? 0, 0, ',', '.') }}
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10"
                                    class="px-4 py-6 text-sm text-center text-gray-500 dark:text-gray-400">
                                    Tidak ada data {{ strtolower($tipeList[$tipe]) }} pada tahun {{ $tahun }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div
                class="px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 uppercase border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                {{ $rows->links() }}
            </div>
        </div>
    </div>
</div>
