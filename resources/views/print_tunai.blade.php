<!DOCTYPE html>
<html :class="{ 'theme-dark': dark }" x-data="data()" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Kwitansi Transaksi Tunai</title>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tailwind.output.css') }}" />

    @livewireStyles

    <style>
        #main {
            width: 720px;
            outline: 1px;
        }

        .kwitansi {
            font-size: 20px;
            text-align: center;
        }

        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        .column {
            margin-bottom: 10px;
            margin-top: 10px;
            float: left;
            width: 33.33%;
        }

        .center {
            text-align: center;
        }

        .left {
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .table {
            margin-top: 5px;
            margin-bottom: 5px;
            width: 100%;
            font-style: bold;
        }
    </style>
</head>

<body>
    <div class="flex h-screen bg-gray-50 dark:bg-gray-900" :class="{ 'overflow-hidden': isSideMenuOpen }">
        <div class="flex flex-col flex-1 w-full">
            <main class="h-full overflow-y-auto">
                <div id="main" class="mt-3 w-100">
                    <img src="{{ asset('img/kop-kwitansi.jpg') }}" alt="">

                    <div class="kwitansi">
                        <b>No. {{ $data['no_kwitansi'] }}</b>
                    </div>

                    <table class="table">
                        <tbody>
                            <tr>
                                <td>Terima Dari</td>
                                <td>:</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td>Nama Jukir</td>
                                <td>:</td>
                                <td>{{ $data['jukir']->nama_jukir }}</td>
                            </tr>
                            <tr>
                                <td>Lokasi</td>
                                <td>:</td>
                                <td>{{ $data['jukir']->lokasi->titik_parkir }}</td>
                            </tr>
                            <tr>
                                <td>Jumlah Setor</td>
                                <td>:</td>
                                <td>Rp. {{ number_format($data['jumlah_transaksi']) }} ,-</td>
                            </tr>
                            <tr>
                                <td>Terbilang</td>
                                <td>:</td>
                                <td class="capitalize">{{ Terbilang::make($data['jumlah_transaksi']) }} Rupiah</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="row">
                        <div class="column"></div>
                        <div class="column"></div>
                        <div class="column right">
                            Mataram, {{ date('d-M-Y', strtotime($data['tgl_transaksi'])) }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="column left">
                            Penyetor,
                            <br>
                            <br>
                            <br>
                            <br>
                            ({{ $data['jukir']->nama_jukir }})
                        </div>

                        <div class="column center">
                            Kepala UPTD Perparkiran,
                            <br>
                            <br>
                            <br>
                            <br>
                            (LALU MUHAMAD SOPANDI, S.Pi)
                        </div>

                        <div class="column right">
                            Penerima,
                            <br>
                            <br>
                            <br>
                            <br>
                            (ZULFIKRI)
                        </div>
                    </div>
                </div>
            </main>
        </div>

        @livewireScripts

    </div>
</body>

</html>
