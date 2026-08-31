<!DOCTYPE html>
<html :class="{ 'theme-dark': dark }" x-data="data()" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>KARTU PARKIR BERLANGGANAN</title>

    <style>
        #main {
            width: 397px;
            height: 586px;
            border-style: groove;
            background-image: url('{{ asset('img/KARTU LANGGANAN PARKIR_001.png') }}');
            background-repeat: no-repeat;
            background-size: cover;
        }

        p.nomor {
            z-index: 100;
            position: absolute;
            font-size: 1em;
            font-weight: bold;
            left: 110px;
            top: 195px;
            width: 80%;
        }

        p.data {
            z-index: 100;
            position: absolute;
            font-size: 1em;
            font-weight: bold;
            left: 185px;
            top: 271px;
            width: 80%;
        }

        p.data2 {
            z-index: 100;
            position: absolute;
            font-size: 1em;
            font-weight: bold;
            left: 200px;
            top: 415px;
            width: 80%;
        }

        p.data3 {
            z-index: 100;
            position: absolute;
            font-size: 1em;
            font-weight: bold;
            left: 292px;
            top: 415px;
            width: 80%;
        }

        .ttd {
            z-index: 100;
            position: absolute;
            font-size: 1em;
            font-weight: bold;
            left: 100px;
            top: 525px;
            width: 80%;
        }
    </style>
</head>

<body>
    <div id="main">
        <p class="nomor">{{ $data['nomor'] }}</p>
        <p class="data">
            {{ $data['nama'] }}<br>
            {{ $data['no_pol'] }}<br>
            {{ $data['alamat'] }}<br>
            {{ date('d-m-Y', strtotime($data['awal_berlaku'])) }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            {{ date('d-m-Y', strtotime($data['akhir_berlaku'])) }}
        </p>
        <p class="data2">
            {{ date('d F', strtotime($data['tgl_dikeluarkan'])) }}
        </p>
        <p class="data3">
            {{ date('Y', strtotime($data['tgl_dikeluarkan'])) }}
        </p>
        <p class="ttd">
            <span style="text-align: center;">
                <u>
                    LALU MOH. SOPANDI S.Pi
                </u>
                <br>
                NIP. 19710506 199703 1 005
            </span>
        </p>
    </div>
</body>

</html>
