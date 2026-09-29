<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SURAT PERNYATAAN MEMBAYAR KURANG SETOR RETRIBUSI PARKIR</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        @page {
            width: 215mm;
            height: 330mm;
            margin: 0.5cm;
        }

        body {
            font-family: 'Times New Roman', Times, serif
        }
    </style>
</head>

<body class="flex flex-col items-center justify-center">
    <div class="text-center">
        <img src="{{ asset('img/KOP UPTD.png') }}" alt="" width="100%">
        <div class="text-center underline mt-2 text-lg">
            <strong>SURAT PERNYATAAN MEMBAYAR KURANG SETOR RETRIBUSI PARKIR</strong>
        </div>
        <span class="text-base">No: {{ $data['no_surat'] }}</span>
    </div>
    <div class="mx-5 my-2 text-base">
        Yang bertandatangan di bawah ini:
        <table class="table">
            <tr>
                <td class="w-56">
                    Nama
                </td>
                <td class="w-3">
                    :
                </td>
                <td>
                    <b>{{ $data['jukir']['nama_jukir'] }}</b>
                </td>
            </tr>
            <tr>
                <td>
                    Kode Jukir
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ $data['jukir']['merchant']['merchant_name'] }}
                </td>
            </tr>
            <tr>
                <td>
                    KTP
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ in_array(auth()->user()?->role, ['admin', 'user'], true) ? $data['jukir']['nik_jukir'] : \App\Support\PdpMasker::maskNik($data['jukir']['nik_jukir'] ?? null) }}
                </td>
            </tr>
            <tr>
                <td>
                    Alamat
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ $data['jukir']['alamat'] }}
                </td>
            </tr>
            <tr>
                <td>
                    Titik Lokasi Parkir
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ $data['jukir']['lokasi']['titik_parkir'] }} - {{ $data['jukir']['lokasi']['lokasi_parkir'] }}
                    <b class="uppercase">({{ $data['jukir']['lokasi']['area']['Kecamatan'] }})</b>
                </td>
            </tr>
            <tr>
                <td>
                    Dasar
                </td>
                <td>
                    :
                </td>
                <td>
                    Peraturan Daerah Kota Mataram Nomor 7 Tahun 2015 tentang Pengelolaan Perparkiran dan Peraturan
                    Walikota Nomor 9 Tahun 2016 tentang Petunjuk Pelaksanaan Pasal 29
                </td>
            </tr>
        </table>

        <p class="text-justify my-2 leading-relaxed">
            Pada hari ini {{ \Carbon\Carbon::parse($data['tgl_klarifikasi'])->isoFormat('dddd') }} tanggal
            {{ \Carbon\Carbon::parse($data['tgl_klarifikasi'])->isoFormat('D') }} bulan
            {{ \Carbon\Carbon::parse($data['tgl_klarifikasi'])->isoFormat('MMMM') }} tahun
            {{ \Carbon\Carbon::parse($data['tgl_klarifikasi'])->isoFormat('Y') }} yang bersangkutan memiliki kurang
            setor dengan rincian sebagai berikut:
        </p>
        <table class="border-collapse w-full text-center border-2 border-black mb-1">
            <thead>
                <tr>
                    @foreach ($data['riwayat'] as $riwayat)
                        <th class="border border-black">
                            {{ $riwayat['tahun'] }}
                        </th>
                    @endforeach
                    <th class="border border-black">
                        Total
                    </th>
                </tr>
            </thead>
            <tbody>
                @php
                    $total = 0;
                @endphp
                <tr>
                    @foreach ($data['riwayat'] as $riwayat)
                        <td class="border border-black">
                            Rp. {{ number_format($riwayat['jumlah']) }}
                        </td>
                        @php
                            $total += $riwayat['jumlah'];
                        @endphp
                    @endforeach
                    <td class="border border-black">
                        Rp. {{ number_format($total) }}
                    </td>
                </tr>
            </tbody>
        </table>
        <p class="text-justify mb-2 leading-relaxed">
            Yang bersangkutan akan membayar kurang setor sejumlah : <b>Rp.
                {{ number_format($data['jml_kurang_setor']) }}</b> dengan
            kompensasi sejumlah Rp.{{ number_format($data['kompensasi']) }} secara : <b
                class="uppercase">{{ $data['cara_bayar'] }}</b> <br>
            Terhitung tanggal hari ini hingga tanggal
            <i>{{ date('d F Y', strtotime($data['batas_setor'])) }}</i>.<br>
            @if ($data['cara_bayar'] == 'Cicil')
                @php
                    $i = 1;
                @endphp
                Dengan rincian cicilan sebanyak {{ $data['banyak_cicilan'] }} kali : <br>
                @foreach ($data['cicilan'] as $cicilan)
                    - Cicilan {{ $i++ }} : {{ date('d F Y', strtotime($cicilan['tanggal'])) }} sejumlah Rp.
                    {{ number_format($cicilan['jumlah']) }} <br>
                @endforeach
            @endif

        </p>
        <p>
            Demikian Surat Pernyataan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.
        </p>

        <div class="text-right mt-3">
            <div class="inline-block text-center">
                <p class="mb-5">
                    Mataram, {{ \Carbon\Carbon::parse($data['tgl_klarifikasi'])->isoFormat('DD MMMM Y') }} <br>
                    Yang Membuat Pernyataan,
                </p>
                <br>
                <p class="mt-5">
                    <span class="font-bold underline">{{ $data['jukir']['nama_jukir'] }}</span><br>
                    {{ $data['jukir']['merchant']['merchant_name'] }}
                </p>
            </div>
        </div>
        <div class="w-full mt-4">
            <img src="{{ asset('img/ttd-01.jpg') }}" alt="">
        </div>
    </div>
</body>

</html>
