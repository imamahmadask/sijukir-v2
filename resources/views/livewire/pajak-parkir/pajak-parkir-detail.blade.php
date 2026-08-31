<div>
    <div class="space-y-5">
        <!-- Detail Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300">
                        {{ $pajakParkir->jenis_tarif ?? 'Pajak Parkir' }}
                    </span>
                    <span class="text-xs text-slate-400">NPWPD: {{ $pajakParkir->npwpd ?? '-' }}</span>
                </div>
                <h2 class="text-xl font-bold text-slate-900 dark:text-white mt-1">
                    {{ $pajakParkir->nama_objek }}
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    {{ $pajakParkir->alamat_objek }} (Kec. {{ $pajakParkir->kecamatan }})
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('pajak-parkir.index') }}"
                    class="px-3.5 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl transition-colors">
                    Kembali
                </a>
                <a href="{{ route('pajak-parkir.edit', $pajakParkir->id) }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-xl shadow-xs shadow-blue-500/20 transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                    </svg>
                    <span>Edit Data</span>
                </a>
            </div>
        </div>

        <!-- Media: Foto & Peta Leaflet -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Foto Lokasi Card -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs">
                <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Foto Lokasi Pajak Parkir</span>
                </div>
                <div class="h-72 bg-slate-100 dark:bg-slate-800 flex items-center justify-center overflow-hidden">
                    @if ($pajakParkir->foto_lokasi)
                        <a href="{{ Storage::url($pajakParkir->foto_lokasi) }}" target="_blank" class="w-full h-full">
                            <img src="{{ Storage::url($pajakParkir->foto_lokasi) }}"
                                class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </a>
                    @else
                        <div class="text-center text-slate-400">
                            <svg class="h-12 w-12 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 00-2 2z" />
                            </svg>
                            <span class="text-xs">Foto tidak tersedia</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Peta Lokasi Card -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl overflow-hidden shadow-xs flex flex-col">
                <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800 dark:text-slate-200">Titik Geospasial</span>
                    @if ($pajakParkir->link_google_maps)
                        <a href="{{ $pajakParkir->link_google_maps }}" target="_blank"
                            class="text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:underline">
                            Buka di Google Maps ↗
                        </a>
                    @endif
                </div>
                <div class="h-72 w-full flex-1">
                    <div id="map-detail" class="w-full h-full z-0"></div>
                </div>
            </div>
        </div>

        <!-- Detail Table Card -->
        <div class="bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800 dark:text-slate-200">
                    Rincian Objek Pajak Parkir
                </h3>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-3 px-5 py-3 bg-white dark:bg-slate-900">
                    <span class="font-semibold text-slate-500 dark:text-slate-400">Pengelola & Status</span>
                    <span class="sm:col-span-2 font-medium text-slate-900 dark:text-white">
                        {{ $pajakParkir->nama_pengelola ?? '-' }} ({{ $pajakParkir->status_pengelolaan ?? '-' }})
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 px-5 py-3 bg-slate-50/30 dark:bg-slate-800/20">
                    <span class="font-semibold text-slate-500 dark:text-slate-400">Tarif Parkir (R2 / R4)</span>
                    <span class="sm:col-span-2 font-semibold text-blue-600 dark:text-blue-400">
                        Rp {{ number_format($pajakParkir->tarif['roda2'] ?? 0) }} / Rp {{ number_format($pajakParkir->tarif['roda4'] ?? 0) }}
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 px-5 py-3 bg-white dark:bg-slate-900">
                    <span class="font-semibold text-slate-500 dark:text-slate-400">Kapasitas SRP (R2 / R4)</span>
                    <span class="sm:col-span-2 font-medium text-emerald-600 dark:text-emerald-400">
                        {{ number_format($pajakParkir->srp['roda2'] ?? 0) }} Unit R2 &bull; {{ number_format($pajakParkir->srp['roda4'] ?? 0) }} Unit R4
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 px-5 py-3 bg-slate-50/30 dark:bg-slate-800/20">
                    <span class="font-semibold text-slate-500 dark:text-slate-400">Status Rekomendasi</span>
                    <span class="sm:col-span-2">
                        @if ($pajakParkir->is_rekomendasi == 1)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                Ada Rekomendasi
                            </span>
                            @if ($pajakParkir->no_rekomendasi)
                                <span class="ml-2 text-slate-600 dark:text-slate-300 font-mono-num">No. {{ $pajakParkir->no_rekomendasi }} ({{ $pajakParkir->tgl_rekomendasi }})</span>
                            @endif
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                                Tidak Ada
                            </span>
                        @endif
                    </span>
                </div>
                @if ($pajakParkir->file_rekomendasi)
                    <div class="grid grid-cols-1 sm:grid-cols-3 px-5 py-3 bg-white dark:bg-slate-900">
                        <span class="font-semibold text-slate-500 dark:text-slate-400">Berkas Rekomendasi</span>
                        <span class="sm:col-span-2">
                            <a href="{{ Storage::url($pajakParkir->file_rekomendasi) }}" target="_blank"
                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 rounded-lg font-semibold hover:underline">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                Unduh / Lihat Rekomendasi
                            </a>
                        </span>
                    </div>
                @endif
                @if ($pajakParkir->file_document)
                    <div class="grid grid-cols-1 sm:grid-cols-3 px-5 py-3 bg-slate-50/30 dark:bg-slate-800/20">
                        <span class="font-semibold text-slate-500 dark:text-slate-400">Dokumen Pendukung</span>
                        <span class="sm:col-span-2">
                            <a href="{{ Storage::url($pajakParkir->file_document) }}" target="_blank"
                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-300 rounded-lg font-semibold hover:underline">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                Unduh / Lihat Dokumen
                            </a>
                        </span>
                    </div>
                @endif
                <div class="grid grid-cols-1 sm:grid-cols-3 px-5 py-3 bg-white dark:bg-slate-900">
                    <span class="font-semibold text-slate-500 dark:text-slate-400">Koordinat</span>
                    <span class="sm:col-span-2 font-mono-num text-slate-700 dark:text-slate-300">
                        {{ $pajakParkir->latitude ?? '-' }}, {{ $pajakParkir->longitude ?? '-' }}
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 px-5 py-3 bg-slate-50/30 dark:bg-slate-800/20">
                    <span class="font-semibold text-slate-500 dark:text-slate-400">Catatan / Keterangan</span>
                    <span class="sm:col-span-2 text-slate-700 dark:text-slate-300">
                        {{ $pajakParkir->keterangan ?? '-' }}
                    </span>
                </div>
            </div>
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

            const locations = {!! json_encode($kordinat) !!};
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
