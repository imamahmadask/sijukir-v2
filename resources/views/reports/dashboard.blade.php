<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Report</title>
    <style>
        @page {
            size: F4;
            margin: 20mm;
        }

        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .content {
            margin: 0 auto;
            padding: 5px;
            max-width: 195mm;
            /* Sesuai F4 (215mm - margin) */
        }

        h1,
        h3,
        h5 {
            margin: 0;
        }

        .header {
            margin-bottom: 10px;
        }

        .row::after {
            width: 100%;
            content: "";
            display: table;
            clear: both;
            margin-top: 10px;
        }

        .col {
            float: left;
            width: 25%;
            padding: 5px;
            box-sizing: border-box;
        }

        .card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
        }

        .card-table {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
        }

        .col-25 {
            width: 25%;
        }

        .col-50 {
            width: 50%;
        }

        .col-100 {
            width: 100%;
        }

        .text-white {
            color: #fff;
        }

        .bg-primary {
            background-color: #007bff;
        }

        .bg-success {
            background-color: #28a745;
        }

        .bg-info {
            background-color: #17a2b8;
        }

        .bg-warning {
            background-color: rgb(204, 50, 3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>

<body>
    <div class="content">
        <div class="header">
            <img src="{{ public_path('img/kop-dinas-new.jpeg') }}" alt="" style="width: 100%;">
            <h2 style="text-align: center;">SIJUKIR DASHBOARD REPORT {{ $data['tahun'] }}</h2>
        </div>

        <div class="row">
            <div class="col">
                <div class="card bg-primary text-white">
                    <h5>Target {{ $data['tahun'] }} @if(!empty($data['is_perubahan'])) (Perubahan) @endif</h5>
                    <h3>Rp. {{ number_format($data['target'], 0, ',', '.') }}</h3>
                    @if(!empty($data['is_perubahan']))
                        <small>Awal: Rp. {{ number_format($data['target_awal'], 0, ',', '.') }}</small><br>
                        @if(!empty($data['dasar_hukum']))
                            <small>Dasar: {{ $data['dasar_hukum'] }}</small><br>
                        @endif
                    @endif
                    <small>Selisih : {{ number_format($data['selisihtarget'], 0, ',', '.') }}</small>
                </div>
            </div>
            <div class="col">
                <div class="card bg-success text-white">
                    <h5>Total Pendapatan</h5>
                    <h3>Rp. {{ number_format($data['total'], 0, ',', '.') }}</h3>
                    <small>Jml Trx : {{ number_format($data['countTrx'], 0, ',', '.') }}</small>
                </div>
            </div>
            <div class="col">
                <div class="card bg-warning text-white">
                    <h5>Total Non Tunai</h5>
                    <h3>Rp. {{ number_format($data['nonTunai'], 0, ',', '.') }}</h3>
                    <small>Average : {{ number_format($data['average'], 0, ',', '.') }}/hari</small>
                </div>
            </div>
            <div class="col">
                <div class="card bg-info text-white">
                    <h5>Achievment</h5>
                    <h3>{{ number_format($data['persentase'], 2) }}%</h3>
                    @if(!empty($data['is_perubahan']))
                        <small>Awal: {{ number_format($data['persentase_awal'], 2) }}%</small>
                    @endif
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card bg-primary text-white">
                    <h5>Potensi Harian</h5>
                    <h3>Rp. {{ number_format($data['potensiHarian'], 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col">
                <div class="card bg-success text-white">
                    <h5>Potensi Bulanan</h5>
                    <h3>Rp. {{ number_format($data['potensiBulanan'], 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col">
                <div class="card bg-warning text-white">
                    <h5>Potensi Tahunan</h5>
                    <h3>Rp. {{ number_format($data['potensiTahunan'], 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col">
                <div class="card bg-info text-white">
                    <h5>Potensi - Pendapatan</h5>
                    <h3>Rp. {{ number_format($data['potensiTidakMasuk'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="card bg-primary text-white">
                    <h5>Total Juru Parkir <i>(aktif)</i></h5>
                    <h3>{{ number_format($data['countJukir'], 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col">
                <div class="card bg-success text-white">
                    <h5>Lokasi Parkir <i>(aktif)</i></h5>
                    <h3>{{ number_format($data['countLokasi'], 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col">
                <div class="card bg-warning text-white">
                    <h5>Jumlah Korlap</h5>
                    <h3>{{ number_format($data['countKorlap'], 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top: 5px;">
            <div class="col-100">
                <div class="card-table">
                    <h5>Pendapatan By Kategori</h5>
                    <table>
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Jukir</th>
                                <th>Titik</th>
                                <th>Tunai</th>
                                <th>Jml Trx</th>
                                <th>Non Tunai</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['getKategori'] as $d)
                                <tr>
                                    <td>{{ $d->kategori }}</td>
                                    <td>{{ $d->jml_jukir }}</td>
                                    <td>{{ $d->jml_titik }}</td>
                                    <td>Rp. {{ number_format($d->total_tunai) }}</td>
                                    <td>{{ number_format($d->total_jml_trx) }}</td>
                                    <td>Rp. {{ number_format($d->total_non_tunai) }}</td>
                                    <td>Rp. {{ number_format($d->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background-color: #808080; font-weight: bold; color: white;">
                                <td>Total</td>
                                <td>{{ $data['getKategori']->sum('jml_jukir') }}</td>
                                <td>{{ $data['getKategori']->sum('jml_titik') }}</td>
                                <td>Rp. {{ number_format($data['getKategori']->sum('total_tunai')) }}</td>
                                <td>{{ number_format($data['getKategori']->sum('total_jml_trx')) }}</td>
                                <td>Rp. {{ number_format($data['getKategori']->sum('total_non_tunai')) }}</td>
                                <td>Rp. {{ number_format($data['getKategori']->sum('total')) }}</td>
                            </tr style="background-color: #808080; font-weight: bold; color: white;">
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-100">
                <div class="card-table">
                    <h5>Pendapatan TKP</h5>
                    <table>
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Jukir</th>
                                <th>Titik</th>
                                <th>Tunai</th>
                                <th>Jml Trx</th>
                                <th>Non Tunai</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['getKategoriTKP'] as $d)
                                <tr>
                                    <td>{{ $d->sub_kategori }}</td>
                                    <td>{{ $d->jml_jukir }}</td>
                                    <td>{{ $d->jml_titik }}</td>
                                    <td>Rp. {{ number_format($d->total_tunai) }}</td>
                                    <td>{{ number_format($d->total_jml_trx) }}</td>
                                    <td>Rp. {{ number_format($d->total_non_tunai) }}</td>
                                    <td>Rp. {{ number_format($d->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background-color: #808080; font-weight: bold; color: white;">
                                <td>Total</td>
                                <td>{{ $data['getKategoriTKP']->sum('jml_jukir') }}</td>
                                <td>{{ $data['getKategoriTKP']->sum('jml_titik') }}</td>
                                <td>Rp. {{ number_format($data['getKategoriTKP']->sum('total_tunai')) }}</td>
                                <td>{{ number_format($data['getKategoriTKP']->sum('total_jml_trx')) }}</td>
                                <td>Rp. {{ number_format($data['getKategoriTKP']->sum('total_non_tunai')) }}</td>
                                <td>Rp. {{ number_format($data['getKategoriTKP']->sum('total')) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-100">
                <div class="card-table">
                    <h5>Pendapatan Per Kecamatan</h5>
                    <table>
                        <thead>
                            <tr>
                                <th>Area</th>
                                <th>Jukir</th>
                                <th>Tunai</th>
                                <th>Jml Trx</th>
                                <th>Non Tunai</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['byArea'] as $d)
                                <tr>
                                    <td>{{ $d->area }}</td>
                                    <td>{{ number_format($d->jukirs) }}</td>
                                    <td>Rp. {{ number_format($d->tunai) }}</td>
                                    <td>{{ number_format($d->jml_trx) }}</td>
                                    <td>Rp. {{ number_format($d->non_tunai) }}</td>
                                    <td>Rp. {{ number_format($d->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background-color: #808080; font-weight: bold; color: white;">
                                <td>Total</td>
                                <td>{{ number_format($data['byArea']->sum('jukirs')) }}</td>
                                <td>Rp. {{ number_format($data['byArea']->sum('tunai')) }}</td>
                                <td>{{ number_format($data['byArea']->sum('jml_trx')) }}</td>
                                <td>Rp. {{ number_format($data['byArea']->sum('non_tunai')) }}</td>
                                <td>Rp. {{ number_format($data['byArea']->sum('total')) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-100">
                <div class="card-table">
                    <h5>Pendapatan Per Bulan</h5>
                    <table>
                        <thead>
                            <tr>
                                <th>Bulan</th>
                                <th>Berlangganan</th>
                                <th>Tunai</th>
                                <th>Jml Trx</th>
                                <th>Non Tunai</th>
                                <th>Total</th>
                                <th>Ach</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['byBulan'] as $d)
                                <tr>
                                    <td>{{ date('M', mktime(0, 0, 0, $d->bulan, 1)) }} {{ $d->tahun }}</td>
                                    <td>Rp. {{ number_format($d->berlangganan) }}</td>
                                    <td>Rp. {{ number_format($d->tunai) }}</td>
                                    <td>{{ number_format($d->jml_trx) }}</td>
                                    <td>Rp. {{ number_format($d->non_tunai) }}</td>
                                    <td>Rp. {{ number_format($d->total) }}</td>
                                    <td>{{ number_format(($d->total / $data['target']) * 100, 2) }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background-color: #808080; font-weight: bold; color: white;">
                                <td>Total</td>
                                <td>Rp. {{ number_format($data['byBulan']->sum('berlangganan')) }}</td>
                                <td>Rp. {{ number_format($data['byBulan']->sum('tunai')) }}</td>
                                <td>{{ number_format($data['byBulan']->sum('jml_trx')) }}</td>
                                <td>Rp. {{ number_format($data['byBulan']->sum('non_tunai')) }}</td>
                                <td>Rp. {{ number_format($data['byBulan']->sum('total')) }}</td>
                                <td>
                                    {{ number_format(($data['byBulan']->sum('total') / $data['target']) * 100, 2) }}%
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <small>
            <i>
                Data update per: {{ date('d F Y h:m:s', strtotime($data['latestUpdate']['date'])) }}
            </i>
        </small>
        <div class="row" style="margin-top: 10px;">
            <div class="col-100" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="text-align: left;">

                </div>
                <div style="text-align: right;">
                    Mengetahui,<br>
                    Kepala Dinas Perhubungan Kota Mataram<br><br><br><br><br>
                    <u><b>Zulkarwin, S.STP., M.M., MGPP.</b></u><br>
                    NIP. 19790711 199810 1 001
                </div>
            </div>
        </div>
    </div>
</body>

</html>
