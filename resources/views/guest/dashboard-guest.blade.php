<div>
    <!-- Mashead header-->
    <header class="masthead">
        <div class="container px-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
                    <strong>Success!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row gx-5 align-items-center">
                <div class="col-lg-6">
                    <!-- Masthead device mockup feature-->
                    <img src="{{ asset('assets/img/Mockup1.webp') }}" class="img-fluid"
                        alt="Ilustrasi Aplikasi SIJUKIR Kota Mataram">
                </div>
                <div class="p-2 col-lg-6">
                    <!-- Mashead text and app badges-->
                    <div class="mb-5 text-center mb-lg-0 text-lg-end">
                        <h3 class="display-4 lh-4">Selamat Datang di </h3>
                        <h1 class="mb-3 display-1 lh-1">SIJUKIR</h1>
                        <p class="mb-5 lead fw-normal text-muted">
                            SIJUKIR (Sistem Informasi Juru Parkir) adalah aplikasi yang bertujuan untuk membantu
                            proses pencatatan dan monitoring kegiatan pengelolaan <i>per-Parkiran</i> di Kota Mataram.
                        </p>
                        <p>Powered & Designed by UPTD Pengelolaan Perparkiran<br>Dinas Perhubungan Kota Mataram</p>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Quote/testimonial aside-->
    <aside class="text-center bg-gradient-primary-to-secondary">
        <div class="container px-5">
            <div class="text-center">
                <img src="{{ asset('assets/img/kadishub.jpeg') }}" width="150" class="rounded-circle img-thumbnail"
                    alt="Kepala Dinas Perhubungan Kota Mataram">

            </div>
            <blockquote class="blockquote text-center text-white mt-4">
                <p class="mb-4 h2 fs-1">"Sudah saatnya kita menuju era digitalisasi yang cerdas dan tepat guna, menuju
                    institusi yang terpercaya dan transparan."
                </p>
                <footer class="blockquote-footer text-white">
                    <strong class="fs-5">
                        Zulkarwin, S.S.T.P., M.M., MGPP
                    </strong>
                    <cite title="Source Title">(Kepala Dinas Perhubungan Kota Mataram)</cite>
                </footer>
            </blockquote>
        </div>
    </aside>
    <!-- App features section-->
    <section id="features">
        <div class="container px-3">
            <div class="row gx-5 align-items-center">
                <div class="mb-5 col-lg-8 order-lg-1 mb-lg-0">
                    <div class="px-5 container-fluid">
                        <div class="row gx-5">
                            <div class="mb-5 col-md-6">
                                <!-- Feature item-->
                                <div class="text-center">
                                    <i class="mb-3 bi bi-emoji-smile icon-feature text-gradient d-block"></i>
                                    <h3 class="font-alt">Juru Parkir</h3>
                                    <p class="mb-0">Terdapat
                                        <span class="fw-bolder fst-italic fs-5">{{ number_format($dashboard['jukir']) }}
                                        </span>
                                        Juru Parkir yang terdaftar resmi di Kota Mataram.
                                    </p>
                                </div>
                            </div>
                            <div class="mb-5 col-md-6">
                                <!-- Feature item-->
                                <div class="text-center">
                                    <i class="mb-3 bi bi-geo-alt icon-feature text-gradient d-block"></i>
                                    <h3 class="font-alt">Titik Parkir</h3>
                                    <p class="mb-0">Terdapat
                                        <span
                                            class="fw-bolder fst-italic fs-5">{{ number_format($dashboard['lokasi']) }}
                                        </span>
                                        Titik Parkir terdaftar resmi di Kota Mataram.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-5 col-md-6 mb-md-0">
                                <!-- Feature item-->
                                <div class="text-center">
                                    <i class="mb-3 bi bi-qr-code-scan icon-feature text-gradient d-block"></i>
                                    <h3 class="font-alt">Transaksi Non Tunai</h3>
                                    <p class="mb-0">Terdapat
                                        <span
                                            class="fw-bolder fst-italic fs-5">{{ number_format($dashboard['non_tunai']) }}
                                        </span>
                                        Transaksi Non-Tunai yang diterima melalui QRIS Juru Parkir.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <!-- Feature item-->
                                <div class="text-center">
                                    <i class="mb-3 bi bi-cash-stack icon-feature text-gradient d-block"></i>
                                    <h3 class="font-alt">Potensi</h3>
                                    <p class="mb-0">Terdapat
                                        <span
                                            class="fw-bolder fst-italic fs-5">Rp.{{ number_format($dashboard['potensi']) }}
                                        </span>
                                        Potensi harian dari retribusi seluruh Juru Parkir.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 order-lg-0">
                    <!-- Features section device mockup-->
                    <img src="{{ asset('assets/img/Mockup2.webp') }}" class="img-fluid"
                        alt="Fitur Pembayaran Parkir Non-Tunai QRIS SIJUKIR">
                </div>
            </div>
            <div class="row my-5">
                <iframe width="1280" height="720" src="https://www.youtube-nocookie.com/embed/QVCUXjB5mpo"
                    title="PARKIR DIGITAL MENGGUNAKAN QRIS DI KOTA MATARAM" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen></iframe>
            </div>
        </div>

    </section>
    <!-- Basic features section-->
    <section class="bg-light" id="achievement">
        <h1 class="mb-5 text-center">Pencapaian</h1>
        <div class="container px-3">
            <div class="row">
                <div class="my-2 text-center col-md-4">
                    <div class="card">
                        <div class="card-header">Target {{ date('Y') }}</div>
                        <div class="card-body">
                            <h3 class="card-title">Rp. {{ number_format($targets->target) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="my-2 text-center col-md-4">
                    <div class="card">
                        <div class="card-header">Pencapaian {{ date('Y') }}</div>
                        <div class="card-body">
                            <h3 class="card-title">Rp. {{ number_format($total) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="my-2 text-center col-md-4">
                    <div class="card">
                        <div class="card-header">Realisasi Target {{ date('Y') }}</div>
                        <div class="card-body">
                            <h3 class="card-title">
                                {{ number_format($persentase, 2) }} %
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <small>
                <em>
                    Note : Data pencapaian yang ditampilkan termasuk pendapatan yang ditangguhkan pada tahun sebelumnya
                    sebesar
                    <strong>Rp. {{ number_format($ditangguhkan_sebelum) }}</strong> dan dikurangi pendapatan yang
                    ditangguhkan ke tahun setelahnya sebesar
                    <strong>Rp. {{ number_format($ditangguhkan_setelah) }}</strong>
                </em>
            </small>

            <div class="mt-5 table-responsive">
                <table class="table table-md table-striped table-hover table-bordered">
                    <caption>
                        <em>
                            Data Updated per
                            {{ date('d M Y', strtotime($max_update)) }}
                        </em>
                    </caption>
                    <thead>
                        <tr>
                            <th>Tahun</th>
                            <th>Bulan</th>
                            <th>Total</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendapatan as $data)
                            <tr>
                                <td>
                                    {{ $data->tahun }}
                                </td>
                                <td>
                                    {{ date('F', mktime(0, 0, 0, $data->bulan, 1)) }}
                                </td>
                                <td>
                                    Rp. {{ number_format($data->total) }}
                                </td>
                                <td>
                                    {{ number_format($targets->target > 0 ? ($data->total / $targets->target) * 100 : 0, 2) }}%
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th></th>
                            <th>Rp. {{ number_format($pendapatan->sum('total')) }}</th>
                            <th>{{ number_format($targets->target > 0 ? ($pendapatan->sum('total') / $targets->target) * 100 : 0, 2) }} %</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>

    <section id="area">
        <h1 class="mb-5 text-center">Area Parkir</h1>

        <!-- Filter & Search Panel -->
        <div class="container my-4">
            <div class="p-3 bg-white rounded-3 shadow-sm border mx-auto w-full">
                <div class="row g-3 align-items-center justify-content-center">
                    <!-- Filter Tipe Marker -->
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <div class="d-flex align-items-center w-100">
                            <label for="filter-tipe" class="text-secondary me-2 flex-shrink-0 mb-0">
                                <i class="bi bi-layers"></i> Tampilkan:
                            </label>
                            <select id="filter-tipe"
                                class="form-select form-select-sm bg-light border-0 rounded-pill px-3"
                                style="height: 38px; font-size: 0.875rem;">
                                <option value="semua">Semua</option>
                                <option value="retribusi_parkir">Retribusi Parkir</option>
                                <option value="pajak_parkir">Pajak Parkir</option>
                            </select>
                        </div>
                    </div>
                    <!-- Divider -->
                    <div class="col-auto d-none d-md-block text-muted px-0" style="opacity: 0.3;">|</div>
                    <!-- Filter Kecamatan -->
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="d-flex align-items-center w-100">
                            <label for="filter-kecamatan" class="text-secondary me-2 flex-shrink-0 mb-0">
                                <i class="bi bi-funnel"></i> Kecamatan:
                            </label>
                            <select id="filter-kecamatan"
                                class="form-select form-select-sm bg-light border-0 rounded-pill px-3"
                                style="height: 38px; font-size: 0.875rem;">
                                <option value="">Semua Kecamatan</option>
                            </select>
                        </div>
                    </div>
                    <!-- Divider -->
                    <div class="col-auto d-none d-md-block text-muted px-0" style="opacity: 0.3;">|</div>
                    <!-- Search Location Component -->
                    <div class="col-lg-4 col-md-5 col-sm-12">
                        @livewire('guest.search-location', ['search' => $loc])
                    </div>
                </div>
            </div>
        </div>

        <!--Google Maps-->
        <div id="map" class="mt-4"></div>
    </section>

    <!-- Call to action section-->
    <section class="cta" id="about">
        <div class="cta-content">
            <div class="container px-5">
                <h2 class="mb-4 text-white display-1 lh-1">
                    About Us
                </h2>
                <h4 class="mb-4 text-white">UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram</h4>
                <div class="row">
                    <p class="text-white">
                        Adalah Unit Pelaksana Teknis Dinas yang bertugas untuk mengelola perparkiran di Kota Mataram
                        baik
                        secara manajemen pembukuan dan pencatatan maupun pengelolaan di lapangan.
                        UPTD Parkir dapat menerima pendaftaran masyarakat yang ingin menjadi juru parkir resmi serta
                        bertugas menarik
                        dan mengumpulkan retribusi parkir di Kota Mataram.
                        <br><br>
                        Penarikan retribusi parkir saat ini sudah menerapkan mekanisme <strong>Non Tunai</strong> dengan
                        <mark><em>QRIS (Quick Response Indonesian Standard)</em></mark>.
                        Dengan menggunakan QRIS, retribusi parkir yang dibayarkan akan lebih mudah dan transparan
                        sehingga diharapkan dapat meningkatkan capaian PAD (Pendapatan Asli Daerah) demi menunjang
                        pembangunan di Kota
                        Mataram.
                    </p>
                    <p class="text-white">
                        Alamat : Jl. Ahmad Yani No. 9 Sayang-sayang Cakranegara, Kota Mataram.
                        <br>
                        Instagram : <a class="text-white" href="https://www.instagram.com/dishub_mataram/"
                            target="_blank" rel="noopener noreferrer">
                            @dishub_mataram
                        </a>
                    </p>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1658.7977748206927!2d116.13512979257797!3d-8.566331389459338!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dcdc0b5252a09f9%3A0xbcbba876413210c6!2sDinas%20Perhubungan%20Kota%20Mataram!5e0!3m2!1sen!2sid!4v1683876454821!5m2!1sen!2sid"
                        title="Peta Lokasi Kantor Dinas Perhubungan Kota Mataram"
                        width="100%" height="450px" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

                {{-- <a class="px-4 py-3 btn btn-outline-light rounded-pill" href="#" target="_blank">Download</a> --}}
            </div>
        </div>
    </section>

</div>
@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.fullscreen@3.0.0/Control.FullScreen.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet.fullscreen@3.0.0/Control.FullScreen.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', initLeafletMap);

        let markerGroup;
        let leafletMap;
        const allMarkers = [];
        const locationsData = @json($loc);
        const pajakParkirData = @json($pajakParkir);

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

            markerGroup = L.layerGroup().addTo(map);

            addLocationControl(map);
            setMarkers(map);
            initKecamatanFilter(map);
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
                    button.innerHTML = '<i class="bi bi-geo-alt"></i> Show Your Current Location';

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
                    .setContent("Error: Your browser doesn't support geolocation.")
                    .openOn(map);
                return;
            }

            if (button) {
                button.disabled = true;
                button.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Locating...';
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    if (button) {
                        button.disabled = false;
                        button.innerHTML = '<i class="bi bi-geo-alt"></i> Show Your Current Location';
                    }

                    const latLng = [position.coords.latitude, position.coords.longitude];

                    // Hapus marker/circle lokasi sebelumnya jika ada
                    if (window.currentLocationMarker) {
                        map.removeLayer(window.currentLocationMarker);
                    }
                    if (window.currentLocationCircle) {
                        map.removeLayer(window.currentLocationCircle);
                    }

                    // Tampilkan akurasi lingkaran
                    window.currentLocationCircle = L.circle(latLng, {
                        radius: position.coords.accuracy || 100,
                        color: '#3b82f6',
                        fillColor: '#3b82f6',
                        fillOpacity: 0.15,
                        weight: 1
                    }).addTo(map);

                    // Tampilkan titik marker lokasi pengguna
                    window.currentLocationMarker = L.circleMarker(latLng, {
                        radius: 8,
                        color: '#ffffff',
                        fillColor: '#3b82f6',
                        fillOpacity: 1,
                        weight: 3
                    }).addTo(map).bindPopup('Your Location.').openPopup();

                    map.setView(latLng, 16);
                },
                (error) => {
                    if (button) {
                        button.disabled = false;
                        button.innerHTML = '<i class="bi bi-geo-alt"></i> Show Your Current Location';
                    }

                    let errMsg = 'Error: The Geolocation service failed.';
                    if (error.code === error.PERMISSION_DENIED) {
                        errMsg =
                            'Error: Izin lokasi ditolak (pastikan Anda mengizinkan akses lokasi dan menggunakan HTTPS).';
                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                        errMsg = 'Error: Informasi lokasi tidak tersedia.';
                    } else if (error.code === error.TIMEOUT) {
                        errMsg = 'Error: Waktu permintaan lokasi habis.';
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
                iconSize: [31, 31],
                iconAnchor: [15.5, 15.5],
                popupAnchor: [0, -15.5]
            });

            locations.forEach(location => {
                const latLng = parseLatLng(location.kord_lat, location.kord_long);
                if (!latLng) return;

                const content = `
                    <h5>${escapeHtml(location.titik_parkir ?? '-')}</h5>
                    Lokasi: ${escapeHtml(location.lokasi_parkir ?? '-')}<br>
                    Kelurahan: ${escapeHtml(location.kelurahan?.kelurahan ?? '-')}<br>
                    Kecamatan: ${escapeHtml(location.area?.Kecamatan ?? '-')}<br>
                    Jenis: ${escapeHtml(location.jenis_lokasi ?? '-')}<br>
                    Waktu Pelayanan: ${escapeHtml(location.waktu_pelayanan ?? '-')}<br>
                    Status: ${escapeHtml(location.status ?? '-')}<br>
                    <a href="/guest/titik/${encodeURIComponent(location.slug)}" target="_blank">Lihat Detail Lokasi</a>
                `;

                const marker = L.marker(latLng, {
                    icon: titikParkirIcon,
                    title: location.titik_parkir ?? ''
                }).bindPopup(content);

                allMarkers.push({
                    type: 'retribusi_parkir',
                    kecamatan: location.area?.Kecamatan ?? '',
                    slug: location.slug ?? '',
                    marker: marker,
                    latLng: latLng
                });
            });

            pajakParkir.forEach(item => {
                const latLng = parseLatLng(item.latitude, item.longitude);
                if (!latLng) return;

                const content = `
                    <div class="p-2">
                        <h5 class="font-bold text-blue-600">${escapeHtml(item.nama_objek ?? '-')}</h5>
                        <p class="text-sm">Alamat: ${escapeHtml(item.alamat_objek ?? '-')}</p>
                        <p class="text-sm">Kecamatan: ${escapeHtml(item.kecamatan ?? '-')}</p>
                        <p class="text-xs text-gray-500 mt-1">Kategori: Pajak Parkir</p>
                    </div>
                `;

                const marker = L.marker(latLng, {
                    icon: pajakParkirIcon,
                    title: item.nama_objek ?? ''
                }).bindPopup(content);

                allMarkers.push({
                    type: 'pajak_parkir',
                    kecamatan: item.kecamatan ?? '',
                    marker: marker,
                    latLng: latLng
                });
            });

            // Tampilkan semua marker pada awalnya
            updateFilteredMarkers(map, '');
        }

        window.addEventListener('zoomToLocation', function(e) {
            const slug = e.detail.slug;
            const markerData = allMarkers.find(m => m.slug === slug);
            if (markerData && leafletMap) {
                // Ensure marker is added to the map even if filtered
                if (markerGroup && !markerGroup.hasLayer(markerData.marker)) {
                    markerData.marker.addTo(markerGroup);
                }
                leafletMap.setView(markerData.latLng, 18);
                markerData.marker.openPopup();
            }
        });

        function initKecamatanFilter(map) {
            const locations = locationsData;
            const pajakParkir = pajakParkirData;
            const filterSelect = document.getElementById('filter-kecamatan');
            const filterTipe = document.getElementById('filter-tipe');
            if (!filterSelect) return;

            // Cari daftar Kecamatan yang unik
            const kecamatans = new Set();
            locations.forEach(location => {
                if (location.area?.Kecamatan) {
                    kecamatans.add(location.area.Kecamatan);
                }
            });
            pajakParkir.forEach(item => {
                if (item.kecamatan) {
                    kecamatans.add(item.kecamatan);
                }
            });

            // Urutkan kecamatan secara alfabetis dan tambahkan opsi ke select
            Array.from(kecamatans).sort().forEach(kec => {
                const option = document.createElement('option');
                option.value = kec;
                option.textContent = kec;
                filterSelect.appendChild(option);
            });

            filterSelect.addEventListener('change', function() {
                const selectedTipe = filterTipe ? filterTipe.value : 'semua';
                updateFilteredMarkers(map, this.value, selectedTipe);
            });

            if (filterTipe) {
                filterTipe.addEventListener('change', function() {
                    updateFilteredMarkers(map, filterSelect.value, this.value);
                });
            }
        }

        function updateFilteredMarkers(map, selectedKecamatan, selectedTipe = 'semua') {
            if (!markerGroup) return;

            // Bersihkan marker dari layer group
            markerGroup.clearLayers();
            const bounds = [];

            allMarkers.forEach(item => {
                let tampilkan = false;

                if (selectedTipe === 'pajak_parkir') {
                    // Hanya tampilkan pajak parkir, dengan filter kecamatan
                    if (item.type === 'pajak_parkir') {
                        tampilkan = selectedKecamatan === '' || item.kecamatan === selectedKecamatan;
                    }
                } else if (selectedTipe === 'retribusi_parkir') {
                    // Hanya tampilkan retribusi parkir, dengan filter kecamatan
                    if (item.type === 'retribusi_parkir') {
                        tampilkan = selectedKecamatan === '' || item.kecamatan === selectedKecamatan;
                    }
                } else {
                    // "semua": tampilkan semua, dengan filter kecamatan
                    tampilkan = selectedKecamatan === '' || item.kecamatan === selectedKecamatan;
                }

                if (tampilkan) {
                    item.marker.addTo(markerGroup);
                    bounds.push(item.latLng);
                }
            });

            // Sesuaikan batas peta
            if (bounds.length > 0) {
                map.fitBounds(bounds, {
                    padding: [30, 30],
                    maxZoom: 15
                });
            }
        }

        function parseLatLng(latitude, longitude) {
            const lat = parseFloat(latitude);
            const lng = parseFloat(longitude);

            if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                return null;
            }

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
    <style>
        .leaflet-location-button {
            color: #212529;
            line-height: 40px;
            display: flex !important;
            align-items: center;
            gap: 6px;
        }

        .pajak-parkir-marker span {
            display: block;
            width: 25px;
            height: 25px;
            background: #e11d48;
            border: 3px solid #fff;
            border-radius: 999px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.35);
        }

        .leaflet-popup-content h5 {
            margin-bottom: 0.35rem;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .spin {
            animation: spin 1s linear infinite;
            display: inline-block;
        }
    </style>
@endpush()
