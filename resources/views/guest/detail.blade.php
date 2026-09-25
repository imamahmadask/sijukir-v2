@extends('layouts.guest-layout')

@section('title', $data->titik_parkir)

@section('content')
    <div class="my-5 row gx-4 gx-lg-5 align-items-center">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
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

        <div class="p-3 col-lg-6">
            <div class="text-center">
                <img class="mb-2 rounded img-fluid w-50 mh-25 thumbnail zoom" src="/storage/{{ $data->gambar }}"
                    alt="..." />
                <h3 class="font-weight-light">{{ $data->titik_parkir }}</h3>
                <p class="fst-italic fw-normal">
                    {{ $data->lokasi_parkir }},
                    Kelurahan {{ $data->kelurahan->kelurahan }}, Kecamatan {{ $data->area->Kecamatan }}.</p>
            </div>
            <div class="table table-responsive">
                <div class="table-responsive">
                    <table class="table">
                        <tbody>
                            <tr>
                                <td>Status</td>
                                <td>
                                    @if ($data->status == 'Non-Tunai')
                                        : <mark class="text-white fst-italic bg-success">
                                            {{ $data->status }}
                                        </mark>
                                    @elseif ($data->status == 'Tunai')
                                        : <mark class="fst-italic bg-warning">
                                            {{ $data->status }}
                                        </mark>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Jenis Lokasi</td>
                                <td>
                                    @if ($data->jenis_lokasi == 'TJU')
                                        : Tepi Jalan Umum <br>
                                    @elseif ($data->jenis_lokasi == 'TKP')
                                        : Tempat Khusus Parkir <br>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td>Tarif Parkir Motor</td>
                                <td>: Rp. 1000,-</td>
                            </tr>
                            <tr>
                                <td>Tarif Parkir Mobil</td>
                                <td>: Rp. 2000,-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="p-3 col-lg-6">
            <div id="map"></div>
        </div>

        @if ($data->is_jukir == 0)
            Belum Ada Jukir
        @else
            <div class="container py-4 my-4">
                @foreach ($data->jukir as $jukir)
                    <div class="my-2 row bg-light">
                        <div class="text-center content- col-sm-4">
                            <img src="/storage/{{ $jukir->foto }}" alt="" width="200" class="img-thumbnail">
                        </div>
                        <div class="col-sm-8">
                            <table class="table">
                                <thead>
                                    <th>Item</th>
                                    <th>Data</th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Jukir Utama</td>
                                        <td>{{ $jukir->nama_jukir }}</td>
                                    </tr>
                                    <tr>
                                        <td>Status Jukir</td>
                                        <td>
                                            @if ($jukir->ket_jukir == 'Active')
                                                <mark class="text-white fst-italic bg-success">
                                                    {{ $jukir->ket_jukir }}
                                                </mark>
                                            @elseif ($jukir->ket_jukir == 'Pending')
                                                <mark class="fst-italic bg-warning">
                                                    {{ $jukir->ket_jukir }}
                                                </mark>
                                            @endif

                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Terdaftar</td>
                                        <td>{{ date('d-M-Y', strtotime($jukir->tgl_perjanjian)) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Jml Hari Kerja (Seminggu)</td>
                                        <td>
                                            {{ $jukir->jml_hari_kerja }} Hari
                                            @if ($jukir->jml_hari_kerja != 7)
                                                (@foreach (json_decode($jukir->hari_libur) as $hari)
                                                    {{ $hari }}
                                                @endforeach Libur)
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Waktu Kerja</td>
                                        <td>
                                            {{ $jukir->waktu_kerja }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jukir Pembantu</td>
                                        @if ($jukir->jukir_pembantu->count() > 0)
                                            <td>
                                                <button class="btn btn-primary" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#jukpembantu-collapse{{ $jukir->id }}"
                                                    aria-expanded="false" aria-controls="jukpembantu-collapse">
                                                    Lihat Jukir Pembantu
                                                </button>
                                                @foreach ($jukir->jukir_pembantu as $data)
                                                    <div class="collapse mt-2"
                                                        id="jukpembantu-collapse{{ $jukir->id }}">
                                                        <div class="list-group">
                                                            <a href="/storage/{{ $data->foto }}"
                                                                class="list-group-item list-group-item-action"
                                                                target="_blank">
                                                                <div class="row">
                                                                    <div class="col-md-2">
                                                                        <img src="/storage/{{ $data->foto }}"
                                                                            alt="" width="200px"
                                                                            class="img-thumbnail">
                                                                    </div>
                                                                    <div class="col-md-10 d-flex align-items-center">
                                                                        {{ $data->nama }}
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </td>
                                        @else
                                            <td>
                                                Tidak Ada Jukir Pembantu
                                            </td>
                                        @endif
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', initLeafletMap);

        function initLeafletMap() {
            const mapElement = document.getElementById('map');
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
@endpush()
