<div class="space-y-6">
    <style>
        .leaflet-popup-content a.btn-popup-jukir,
        .leaflet-container .leaflet-popup-content a.btn-popup-jukir {
            color: #ffffff !important;
            background-color: #2563eb !important;
            text-decoration: none !important;
        }
        .leaflet-popup-content a.btn-popup-jukir:hover,
        .leaflet-container .leaflet-popup-content a.btn-popup-jukir:hover {
            background-color: #1d4ed8 !important;
            color: #ffffff !important;
        }
        .leaflet-popup-content a.btn-popup-titik,
        .leaflet-container .leaflet-popup-content a.btn-popup-titik {
            color: #334155 !important;
            background-color: #f1f5f9 !important;
            text-decoration: none !important;
            border: 1px solid #cbd5e1 !important;
        }
        .leaflet-popup-content a.btn-popup-titik:hover,
        .leaflet-container .leaflet-popup-content a.btn-popup-titik:hover {
            background-color: #e2e8f0 !important;
            color: #0f172a !important;
        }
    </style>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600 dark:hover:text-blue-400">Dashboard</a>
                <span>/</span>
                <span>Laporan &amp; Analisa</span>
                <span>/</span>
                <span class="text-slate-800 dark:text-slate-200 font-semibold">Peta GIS Analisa</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white flex items-center gap-2">
                <span>Peta GIS Analisa Wilayah &amp; Kepatuhan</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 dark:bg-indigo-950/70 dark:text-indigo-300 border border-indigo-200/60 dark:border-indigo-800/60">
                    Admin Analisa
                </span>
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                Visualisasi spasial sebaran titik parkir, pemetaan zonasi kepatuhan juru parkir, peringatan anomali setoran, dan heatmap kepadatan.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-500 dark:text-slate-400">Tahun Anggaran: <strong class="text-slate-800 dark:text-slate-200 font-mono-num">{{ $tahun }}</strong></span>
        </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-5 gap-3">
        <!-- Total Titik -->
        <x-card class="p-3.5">
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Total Titik Terdata</div>
            <div class="mt-1.5 text-2xl font-extrabold text-slate-900 dark:text-white font-mono-num">
                {{ number_format($mapPayload['stats']['total'] ?? 0) }}
            </div>
            <div class="text-[10px] text-slate-400 mt-0.5">Koordinat valid</div>
        </x-card>

        <!-- Patuh -->
        <x-card class="p-3.5 border-emerald-200/60 dark:border-emerald-900/60">
            <div class="text-[11px] font-bold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Patuh (&ge;90%)
            </div>
            <div class="mt-1.5 text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 font-mono-num">
                {{ number_format($mapPayload['stats']['patuh'] ?? 0) }}
            </div>
            <div class="text-[10px] text-slate-400 mt-0.5">Platinum &amp; Gold</div>
        </x-card>

        <!-- Sedang -->
        <x-card class="p-3.5 border-amber-200/60 dark:border-amber-900/60">
            <div class="text-[11px] font-bold text-amber-700 dark:text-amber-400 uppercase tracking-wider flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-500"></span> Sedang (75-89%)
            </div>
            <div class="mt-1.5 text-2xl font-extrabold text-amber-600 dark:text-amber-400 font-mono-num">
                {{ number_format($mapPayload['stats']['sedang'] ?? 0) }}
            </div>
            <div class="text-[10px] text-slate-400 mt-0.5">Silver Tier</div>
        </x-card>

        <!-- Pembinaan -->
        <x-card class="p-3.5 border-rose-200/60 dark:border-rose-900/60">
            <div class="text-[11px] font-bold text-rose-700 dark:text-rose-400 uppercase tracking-wider flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-rose-500"></span> Pembinaan (&lt;75%)
            </div>
            <div class="mt-1.5 text-2xl font-extrabold text-rose-600 dark:text-rose-400 font-mono-num">
                {{ number_format($mapPayload['stats']['pembinaan'] ?? 0) }}
            </div>
            <div class="text-[10px] text-slate-400 mt-0.5">Bronze &amp; Evaluasi</div>
        </x-card>

        <!-- Anomali Warning -->
        <x-card class="p-3.5 border-red-200/60 dark:border-red-900/60 col-span-2 sm:col-span-1">
            <div class="text-[11px] font-bold text-red-700 dark:text-red-400 uppercase tracking-wider flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-red-600 animate-ping"></span> Anomali Setoran
            </div>
            <div class="mt-1.5 text-2xl font-extrabold text-red-700 dark:text-red-400 font-mono-num">
                {{ number_format($mapPayload['stats']['anomali'] ?? 0) }}
            </div>
            <div class="text-[10px] text-rose-600 dark:text-rose-400 mt-0.5">Perlu inspeksi lapangan</div>
        </x-card>
    </div>

    <!-- Map & Filters Card -->
    <x-card class="overflow-hidden">
        <!-- Interactive Toolbar -->
        <div class="p-4 border-b border-slate-100 dark:border-slate-800 flex flex-col lg:flex-row lg:items-center justify-between gap-3 bg-slate-50/50 dark:bg-slate-900/40">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 flex-1">
                <!-- Search Input -->
                <div class="relative">
                    <input type="text" id="admin-map-search" placeholder="Cari titik, jukir, korlap..."
                        class="w-full pl-8 pr-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-blue-500">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                <!-- Kecamatan Filter -->
                <div>
                    <select id="admin-map-kecamatan"
                        class="w-full py-1.5 px-3 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Kecamatan</option>
                        @foreach ($areas as $a)
                            <option value="{{ $a->Kecamatan }}">{{ $a->Kecamatan }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Kategori Filter -->
                <div>
                    <select id="admin-map-kategori"
                        class="w-full py-1.5 px-3 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Kategori</option>
                        <option value="Tepi Jalan Umum">Tepi Jalan Umum (TJU)</option>
                        <option value="Pertokoan (TJU)">Pertokoan (TJU)</option>
                        <option value="Pasar (TKP)">Pasar (TKP)</option>
                        <option value="Taman & Wisata (TKP)">Taman &amp; Wisata (TKP)</option>
                        <option value="TKP Khusus/Pelataran">TKP Khusus/Pelataran</option>
                    </select>
                </div>

                <!-- Status Kepatuhan Filter -->
                <div>
                    <select id="admin-map-tier"
                        class="w-full py-1.5 px-3 text-xs rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Status Kepatuhan</option>
                        <option value="green">Patuh (&ge;90%)</option>
                        <option value="yellow">Sedang (75-89%)</option>
                        <option value="red">Pembinaan (&lt;75%)</option>
                        <option value="anomaly">Hanya Yang Anomali</option>
                    </select>
                </div>
            </div>

            <!-- View Mode Switch: Marker vs Heatmap -->
            <div class="flex items-center gap-1.5 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl shrink-0 self-start lg:self-auto">
                <button type="button" id="btn-mode-markers"
                    class="px-3 py-1 text-xs font-semibold rounded-lg transition-all bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs cursor-pointer">
                    📌 Marker
                </button>
                <button type="button" id="btn-mode-heatmap"
                    class="px-3 py-1 text-xs font-semibold rounded-lg transition-all text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer">
                    🔥 Heatmap
                </button>
            </div>
        </div>

        <!-- Map Container -->
        <div class="relative">
            <div id="admin-map" class="h-[650px] w-full" style="min-height: 600px;"></div>

            <!-- Map Legend Overlay -->
            <div class="absolute bottom-4 left-4 z-[500] p-3 rounded-2xl bg-white/95 dark:bg-slate-900/95 border border-slate-200 dark:border-slate-800 shadow-xl backdrop-blur text-xs space-y-1.5">
                <div class="font-bold text-slate-800 dark:text-slate-200 text-[11px] mb-1">Status Kepatuhan Titik</div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block shadow-xs"></span>
                    <span class="text-slate-600 dark:text-slate-300">Patuh &ge; 90%</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-amber-500 inline-block shadow-xs"></span>
                    <span class="text-slate-600 dark:text-slate-300">Sedang (75-89%)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-500 inline-block shadow-xs"></span>
                    <span class="text-slate-600 dark:text-slate-300">Pembinaan &lt; 75%</span>
                </div>
                <div class="flex items-center gap-2 pt-1 border-t border-slate-100 dark:border-slate-800">
                    <span class="w-3 h-3 rounded-full ring-2 ring-red-600 bg-rose-100 dark:bg-rose-950 inline-block"></span>
                    <span class="text-red-600 dark:text-red-400 font-semibold">Anomali Setoran</span>
                </div>
            </div>
        </div>
    </x-card>
</div>

@push('scripts')
<script>
    let adminMap = null;
    let clusterGroup = null;
    let heatLayer = null;
    let currentMode = 'markers';
    const rawMarkers = @json($mapPayload['markers'] ?? []);

    function initAdminGisMap() {
        if (!window.loadLeaflet) {
            setTimeout(initAdminGisMap, 50);
            return;
        }

        window.loadLeaflet({ fullscreen: true, heat: true, cluster: true }).then((L) => {
            const mapEl = document.getElementById('admin-map');
            if (!mapEl) return;

            adminMap = L.map(mapEl, {
                fullscreenControl: true,
            }).setView([-8.58333, 116.11667], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(adminMap);

            clusterGroup = L.markerClusterGroup({
                chunkedLoading: true,
                maxClusterRadius: 40,
                spiderfyOnMaxZoom: true,
                showCoverageOnHover: false
            }).addTo(adminMap);

            renderMarkers();
            setupFilterListeners();
        });
    }

    function createColorMarkerIcon(tier, hasAnomaly) {
        let color = '#10b981'; // green
        if (tier === 'yellow') color = '#f59e0b';
        if (tier === 'red') color = '#ef4444';

        const ringClass = hasAnomaly ? 'animation: pulse 1.5s infinite; border: 3px solid #dc2626;' : 'border: 2px solid #ffffff;';

        const html = `
            <div style="background-color: ${color}; width: 18px; height: 18px; border-radius: 9999px; ${ringClass} box-shadow: 0 2px 6px rgba(0,0,0,0.35);"></div>
        `;

        return L.divIcon({
            className: 'admin-marker-icon',
            html: html,
            iconSize: [22, 22],
            iconAnchor: [11, 11],
            popupAnchor: [0, -11]
        });
    }

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function renderMarkers() {
        if (!adminMap || !clusterGroup) return;

        clusterGroup.clearLayers();
        if (heatLayer) {
            adminMap.removeLayer(heatLayer);
            heatLayer = null;
        }

        const q = (document.getElementById('admin-map-search')?.value || '').toLowerCase().trim();
        const kec = document.getElementById('admin-map-kecamatan')?.value || '';
        const kat = document.getElementById('admin-map-kategori')?.value || '';
        const tier = document.getElementById('admin-map-tier')?.value || '';

        const filtered = rawMarkers.filter(m => {
            if (kec && m.kecamatan !== kec) return false;
            if (kat && m.category_tag !== kat) return false;
            if (tier) {
                if (tier === 'anomaly' && !m.has_anomaly) return false;
                if (tier !== 'anomaly' && m.tier !== tier) return false;
            }
            if (q) {
                const haystack = `${m.titik_parkir} ${m.lokasi_parkir} ${m.nama_jukir} ${m.merchant_name} ${m.korlap}`.toLowerCase();
                if (!haystack.includes(q)) return false;
            }
            return true;
        });

        if (currentMode === 'heatmap') {
            const heatPoints = filtered.map(m => [m.lat, m.lng, m.score > 0 ? 0.8 : 0.4]);
            heatLayer = L.heatLayer(heatPoints, { radius: 25, blur: 18, maxZoom: 16 }).addTo(adminMap);
        } else {
            filtered.forEach(m => {
                const icon = createColorMarkerIcon(m.tier, m.has_anomaly);

                const anomalyBox = m.has_anomaly ? `
                    <div class="p-2 mb-2 rounded-lg bg-rose-50 text-rose-800 text-[11px] border border-rose-200">
                        <div class="font-bold">⚠️ Terdeteksi Anomali:</div>
                        <div>${escapeHtml(m.anomaly_desc || 'Setoran bermasalah')}</div>
                    </div>
                ` : '';

                const popupHtml = `
                    <div class="p-1 font-sans text-xs min-w-[250px]">
                        <!-- 1. Titik -->
                        <h4 class="font-bold text-slate-900 text-sm leading-snug">${escapeHtml(m.titik_parkir)}</h4>
                        <p class="text-slate-500 text-[11px] mb-2.5">${escapeHtml(m.lokasi_parkir)} (${escapeHtml(m.kecamatan)})</p>

                        <div class="space-y-1.5 mb-3 text-slate-700">
                            <!-- 2. Nama Jukir (tanpa kode jukir) -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Nama Jukir:</span>
                                <div class="text-right truncate">
                                    <strong class="text-slate-900">${escapeHtml(m.nama_jukir)}</strong>
                                    ${m.jukir_status && m.jukir_status !== '-' ? `
                                        <span class="ml-1 text-[10px] px-1.5 py-0.5 rounded font-semibold ${m.jukir_status === 'Non-Tunai' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700'}">
                                            ${escapeHtml(m.jukir_status)}
                                        </span>
                                    ` : ''}
                                </div>
                            </div>

                            <!-- 3. Merchant Name -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Merchant Name:</span>
                                <strong class="text-slate-800 text-right truncate" title="${escapeHtml(m.merchant_name)}">${escapeHtml(m.merchant_name)}</strong>
                            </div>

                            <!-- 4. Korlap -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Korlap:</span>
                                <strong class="text-slate-800 text-right truncate">${escapeHtml(m.korlap)}</strong>
                            </div>

                            <!-- 5. Kategori / Jenis Titik -->
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-500 font-medium shrink-0">Kategori Titik:</span>
                                <span class="text-slate-800 text-right truncate font-medium">${escapeHtml(m.category_tag)}</span>
                            </div>

                            <!-- dst.. Status Kepatuhan & Potensi/Setoran -->
                            <div class="pt-1.5 border-t border-slate-100 flex justify-between items-center">
                                <span class="text-slate-500 font-medium">Kepatuhan:</span>
                                <span class="font-bold font-mono ${m.tier === 'green' ? 'text-emerald-600' : (m.tier === 'yellow' ? 'text-amber-600' : 'text-rose-600')}">
                                    ${m.score}% (${escapeHtml(m.badge_label)})
                                </span>
                            </div>

                            <div class="flex justify-between items-center text-[11px] text-slate-500">
                                <span>Potensi: Rp ${Number(m.potensi).toLocaleString('id-ID')}</span>
                                <span>Setor: Rp ${Number(m.setoran).toLocaleString('id-ID')}</span>
                            </div>
                        </div>

                        ${anomalyBox}

                        <div class="grid grid-cols-2 gap-1.5 pt-1 border-t border-slate-100">
                            <a href="/guest/titik/${encodeURIComponent(m.slug)}" target="_blank"
                                class="btn-popup-titik inline-flex items-center justify-center py-1.5 px-2 rounded-lg text-[11px] font-semibold transition-colors"
                                style="color: #334155 !important; background-color: #f1f5f9 !important; border: 1px solid #cbd5e1 !important; text-decoration: none !important;">
                                Detail Titik
                            </a>
                            ${m.jukir_id ? `
                                <a href="/admin/jukir/${m.jukir_id}" target="_blank"
                                    class="btn-popup-jukir inline-flex items-center justify-center py-1.5 px-2 rounded-lg text-[11px] font-semibold transition-colors shadow-xs"
                                    style="color: #ffffff !important; background-color: #2563eb !important; text-decoration: none !important;">
                                    Detail Jukir &rarr;
                                </a>
                            ` : ''}
                        </div>
                    </div>
                `;

                const marker = L.marker([m.lat, m.lng], { icon: icon }).bindPopup(popupHtml);
                clusterGroup.addLayer(marker);
            });
        }
    }

    function setupFilterListeners() {
        ['admin-map-search', 'admin-map-kecamatan', 'admin-map-kategori', 'admin-map-tier'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener(el.tagName === 'INPUT' ? 'input' : 'change', () => {
                    renderMarkers();
                });
            }
        });

        const btnMarkers = document.getElementById('btn-mode-markers');
        const btnHeatmap = document.getElementById('btn-mode-heatmap');

        if (btnMarkers && btnHeatmap) {
            btnMarkers.addEventListener('click', () => {
                currentMode = 'markers';
                btnMarkers.className = 'px-3 py-1 text-xs font-semibold rounded-lg transition-all bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs cursor-pointer';
                btnHeatmap.className = 'px-3 py-1 text-xs font-semibold rounded-lg transition-all text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer';
                renderMarkers();
            });

            btnHeatmap.addEventListener('click', () => {
                currentMode = 'heatmap';
                btnHeatmap.className = 'px-3 py-1 text-xs font-semibold rounded-lg transition-all bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-xs cursor-pointer';
                btnMarkers.className = 'px-3 py-1 text-xs font-semibold rounded-lg transition-all text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white cursor-pointer';
                renderMarkers();
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        initAdminGisMap();
    });
</script>
@endpush
