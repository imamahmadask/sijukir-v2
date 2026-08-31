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
        </div>
        <div>
            <a href="{{ route('korlap.index') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200/80 rounded-xl shadow-xs hover:bg-slate-50 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-700/70 transition-all">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </div>

    <div>
        <div class="container flex flex-col items-center px-4 py-4 mx-auto xl:flex-row">
            <div class="flex justify-center xl:w-1/2">
                <img class="h-52 w-52 sm:w-[28rem] sm:h-[28rem] flex-shrink-0 object-cover object-top rounded-full border bg-white"
                    src="/storage/{{ $korlap->foto }}" alt="">
            </div>

            <div class="flex flex-col items-center mt-3 text-center xl:items-start xl:w-1/2 xl:mt-0">
                <h2 class="text-3xl font-bold tracking-tight text-gray-800 xl:text-4xl dark:text-white">
                    {{ $korlap->nama }}
                </h2>
                <h2 class="text-xl font-semibold tracking-tight text-gray-800 xl:text-4xl dark:text-white">
                    Area :
                    @foreach ($korlap->getArea($korlap->id) as $data)
                        ({{ $data->Area }})
                    @endforeach
                </h2>
            </div>
        </div>

        <div class="w-full mb-6 overflow-hidden">
            <div class="w-full overflow-x-auto">
                <section class="py-1 bg-blueGray-50">
                    <div class="w-full px-1 mx-auto mt-6 lg:w-8/12">
                        <div
                            class="relative flex flex-col w-full min-w-0 mb-6 break-words border-0 rounded-lg shadow-lg bg-blueGray-100 dark:bg-gray-700">
                            <div class="px-6 py-6 mb-0 bg-white rounded-t dark:bg-gray-800 dark:text-white">
                                <div class="flex justify-between text-center">
                                    <h6 class="text-lg font-bold text-blueGray-700">
                                        Data Korlap
                                    </h6>
                                </div>
                            </div>
                            <div class="flex-auto px-4 py-10 pt-0 lg:px-10">
                                <h6 class="mt-3 mb-6 text-sm font-bold uppercase text-blueGray-400 dark:text-gray-50">
                                    Biodata
                                </h6>
                                <div class="flex flex-wrap">
                                    <div class="w-full px-4 lg:w-6/12">
                                        <div class="relative w-full mb-3">
                                            <label
                                                class="block mb-2 text-xs font-bold uppercase text-blueGray-600 dark:text-gray-50">
                                                Nama Lengkap
                                            </label>
                                            <input type="text" readonly
                                                class="w-full px-3 py-3 text-sm transition-all duration-150 ease-linear bg-white border-0 rounded shadow dark:bg-gray-600 dark:text-gray-50 placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                value="{{ $korlap->nama }}">
                                        </div>
                                    </div>
                                    <div class="w-full px-4 lg:w-6/12">
                                        <div class="relative w-full mb-3">
                                            <label
                                                class="block mb-2 text-xs font-bold uppercase text-blueGray-600 dark:text-gray-50">
                                                NIK
                                            </label>
                                            <input type="text" readonly
                                                class="w-full px-3 py-3 text-sm transition-all duration-150 ease-linear bg-white border-0 rounded shadow dark:bg-gray-600 dark:text-gray-50 placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                value="{{ $korlap->nik }}">
                                        </div>
                                    </div>
                                    <div class="w-full px-4 lg:w-6/12">
                                        <div class="relative w-full mb-3">
                                            <label
                                                class="block mb-2 text-xs font-bold uppercase text-blueGray-600 dark:text-gray-50">
                                                Alamat
                                            </label>
                                            <input type="text" readonly
                                                class="w-full px-3 py-3 text-sm transition-all duration-150 ease-linear bg-white border-0 rounded shadow dark:bg-gray-600 dark:text-gray-50 placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                value="{{ $korlap->alamat }}">
                                        </div>
                                    </div>
                                    <div class="w-full px-4 lg:w-6/12">
                                        <div class="relative w-full mb-3">
                                            <label
                                                class="block mb-2 text-xs font-bold uppercase text-blueGray-600 dark:text-gray-50">
                                                No. Telepon
                                            </label>
                                            <input type="text" readonly
                                                class="w-full px-3 py-3 text-sm transition-all duration-150 ease-linear bg-white border-0 rounded shadow dark:bg-gray-600 dark:text-gray-50 placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                value="{{ $korlap->telepon }}">
                                        </div>
                                    </div>
                                    <div class="w-full px-4 lg:w-6/12">
                                        <div class="relative w-full mb-3">
                                            <label
                                                class="block mb-2 text-xs font-bold uppercase text-blueGray-600 dark:text-gray-50">
                                                Status
                                            </label>
                                            <input type="text" readonly
                                                class="w-full px-3 py-3 text-sm transition-all duration-150 ease-linear bg-white border-0 rounded shadow dark:bg-gray-600 dark:text-gray-50 placeholder-blueGray-300 text-blueGray-600 focus:outline-none focus:ring"
                                                value="{{ $korlap->status }}">
                                        </div>
                                    </div>
                                </div>

                                @if ($korlap->lokasi->count() > 0)
                                    <hr class="mt-4 border-b-1 border-blueGray-300">
                                    <h6
                                        class="mt-3 mb-6 text-sm font-bold uppercase text-blueGray-400 dark:text-gray-50">
                                        Titik & Lokasi Parkir
                                    </h6>
                                    <div class="flex flex-wrap">
                                        <div class="w-full mb-6 overflow-hidden rounded-lg shadow-md">
                                            <div class="w-full overflow-x-auto">
                                                <table class="w-full whitespace-no-wrap rounded-md shadow-md">
                                                    <thead>
                                                        <tr
                                                            class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-200 dark:bg-gray-800">
                                                            <th class="px-3 py-3 text-center">No</th>
                                                            <th class="px-3 py-3">Titik Parkir</th>
                                                            <th class="px-3 py-3">Area</th>
                                                            <th class="px-3 py-3">Jukir Utama</th>
                                                            <th class="px-3 py-3">Total Perolehan</th>
                                                            <th class="px-3 py-3">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody
                                                        class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                                                        <?php $i = 1; ?>
                                                        @foreach ($korlap->getLokasi() as $lokasi)
                                                            <tr class="text-gray-800 dark:text-gray-200">
                                                                <td class="px-3 py-3 text-sm text-center">
                                                                    {{ $i++ }}.
                                                                </td>
                                                                <td class="px-3 py-3">
                                                                    <div class="flex items-center text-sm">
                                                                        <div class="text-gray-800 dark:text-gray-200">
                                                                            <p class="text-sm font-semibold">
                                                                                <a href="/admin/lokasi/{{ $lokasi->id }}"
                                                                                    target="_blank"
                                                                                    class="hover:text-indigo-600 dark:hover:text-indigo-500">
                                                                                    {{ $lokasi->titik_parkir }}
                                                                                </a>
                                                                            </p>
                                                                            <p
                                                                                class="text-xs italic dark:text-gray-300">
                                                                                ({{ $lokasi->lokasi_parkir }})
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td class="px-3 py-3 text-sm">
                                                                    <div class="flex items-center text-sm">
                                                                        <div class="text-gray-800 dark:text-gray-200">
                                                                            <p class="text-sm font-semibold">
                                                                                {{ $lokasi->area->Kecamatan }}
                                                                            </p>
                                                                            <p
                                                                                class="text-xs italic dark:text-gray-300">
                                                                                (Kel.
                                                                                {{ $lokasi->kelurahan->kelurahan }})
                                                                            </p>
                                                                        </div>
                                                                    </div>

                                                                </td>
                                                                <td class="px-3 py-3 text-sm">
                                                                    @if ($lokasi->jukir->count() == 0)
                                                                        Belum Ada Jukir
                                                                    @else
                                                                        @foreach ($lokasi->jukir as $jukir)
                                                                            <ul class="list-disc">
                                                                                <li class="mb-1">
                                                                                    <p
                                                                                        class="font-semibold dark:text-gray-300">
                                                                                        <a href="/admin/jukir/{{ $jukir->id }}"
                                                                                            class="hover:text-indigo-700 dark:hover:text-indigo-500">
                                                                                            {{ $jukir->nama_jukir }}
                                                                                        </a>
                                                                                    </p>
                                                                                    <p
                                                                                        class="text-xs italic dark:text-gray-300">
                                                                                        @if ($jukir->status == 'Non-Tunai')
                                                                                            ({{ $jukir->merchant->merchant_name }})
                                                                                        @else
                                                                                            ({{ $jukir->kode_jukir }})
                                                                                        @endif
                                                                                    </p>
                                                                                </li>
                                                                            </ul>
                                                                        @endforeach
                                                                    @endif
                                                                </td>
                                                                <td class="px-3 py-3 text-sm">
                                                                    Rp.
                                                                    {{ number_format($lokasi->getSetoran()) }}
                                                                </td>
                                                                <td class="px-3 py-3 text-xs">
                                                                    @if ($lokasi->status == 'Non-Tunai')
                                                                        <span
                                                                            class="px-2 py-1 italic font-semibold leading-tight text-green-700 bg-green-100 rounded-full dark:bg-green-700 dark:text-green-100">
                                                                            {{ $lokasi->status }}
                                                                        </span>
                                                                    @else
                                                                        <span
                                                                            class="px-2 py-1 font-semibold leading-tight text-orange-700 bg-orange-100 rounded-full dark:text-white dark:bg-orange-600">
                                                                            {{ $lokasi->status }}
                                                                        </span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="italic font-bold text-gray-700 dark:text-gray-200">
                                                            <td class="px-4 py-3 text-sm">Total:</td>
                                                            <td class="px-4 py-3 text-sm">
                                                                {{ $korlap->getJumlahLokasi() }} (Titik)
                                                            </td>
                                                            <td class="px-4 py-3 text-sm"></td>
                                                            <td class="px-4 py-3 text-sm">
                                                                {{ $korlap->getJumlahJukir() }} (Jukir)
                                                            </td>
                                                            <td class="px-4 py-3 text-sm">
                                                                Rp.
                                                                {{ number_format($korlap->getSetoran()) }}
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="mt-4 border-b-1 border-blueGray-300">

                                    <h6
                                        class="mt-3 mb-6 text-sm font-bold uppercase text-blueGray-400 dark:text-gray-50">
                                        Map Titik
                                    </h6>
                                    <div class="flex flex-wrap">
                                        <div id="map"></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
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
            const locations = {!! json_encode($korlap->lokasi->toArray()) !!};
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
                    <h4 class="text-lg font-semibold">${escapeHtml(location.titik_parkir ?? '-')}</h4>
                    Lokasi: ${escapeHtml(location.lokasi_parkir ?? '-')}<br>
                    <a href="/guest/titik/${encodeURIComponent(location.slug)}" target="_blank" class="font-normal text-indigo-600 hover:underline hover:text-indigo-800 dark:hover:text-indigo-800">Lihat Detail Lokasi</a>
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
