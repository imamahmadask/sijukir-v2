<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izin Pengelolaan Tempat Parkir Insidentil ({{ $data['jenis_izin'] }})</title>
    <style>
        @page {
            size: legal;
            margin: 1cm;
        }

        body {
            margin: 0;
            padding: 0;
        }

        .header {
            text-align: center;
        }

        .title {
            margin-top: 10px;
            text-align: center;
            font-size: 20px;
        }

        .content {
            margin: 10px;
            font-size: 18px;
        }

        .signature-container {
            text-align: right;
        }

        .signature {
            display: inline-block;
            text-align: center;
        }

        .footer {
            text-align: left;
        }

        .table {
            width: 100%;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('img/KOP DINAS.jpg') }}" alt="" width="100%">
        <div class="title">
            <strong><u>IZIN PENGELOLAAN TEMPAT PARKIR INSIDENTIL ({{ strtoupper($data['jenis_izin']) }})</u></strong>
        </div>
        <span style="font-size: 18px">No: {{ $data['no_surat'] }}</span>
    </div>
    <div class="content">
        <p>
            Yang bertandatangan di bawah ini:
        </p>
        <table class="table">
            <tr>
                <td style="width: 180px">
                    Nama
                </td>
                <td style="width: 10px">
                    :
                </td>
                <td>
                    Lalu Wirajaya, S.T., M.Si
                </td>
            </tr>
            <tr>
                <td>
                    NIP
                </td>
                <td>
                    :
                </td>
                <td>
                    197108121999021001
                </td>
            </tr>
            <tr>
                <td>
                    Jabatan
                </td>
                <td>
                    :
                </td>
                <td>
                    Plh. Kepala Dinas
                </td>
            </tr>
            <tr>
                <td>
                    Dinas
                </td>
                <td>
                    :
                </td>
                <td>
                    Perhubungan Kota Mataram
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
                    Jl. Ahmad Yani No. 9, Sayang–sayang, Cakranegara, Kota Mataram.
                </td>
            </tr>
        </table>
        <p style="text-align: justify">
            Memberikan <strong><i>Izin Pengelolaan Tempat Parkir Insidentil ({{ $data['jenis_izin'] }})</i></strong>
            kepada Penyelenggara/Pengelola/EO:</p>
        <table class="table">
            <tr>
                <td style="width: 180px">
                    Nama Pemohon
                </td>
                <td style="width: 10px">
                    :
                </td>
                <td>
                    {{ $data['nama'] }}
                </td>
            </tr>
            <tr>
                <td>
                    Nama Perusahaan
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ $data['nama_perusahaan'] }}
                </td>
            </tr>
            <tr>
                <td>
                    NPWP Perusahaan
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ $data['npwp_perusahaan'] }}
                </td>
            </tr>
            <tr>
                <td>
                    Alamat Perusahaan
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ $data['alamat_perusahaan'] }}
                </td>
            </tr>
        </table>
        @if ($data['jenis_izin'] == 'Retribusi')
            <p style="text-align: justify">Penyelenggara/Pengelola/EO telah memenuhi kewajibannya membayar retribusi
                parkir
                sesuai potensi sesuai dengan
                Perda No. 7 tahun 2015 tentang Pengelolaan Parkir, Perda No. 14 tahun 2011 tentang Retribusi Jasa Umum
                dan
                Perwal No. 9 tahun 2016 tentang Petunjuk Pelaksanaan Perda Kota Mataram No. 7 tahun 2015.</p>
        @endif
        <p>
            Izin pengelolaan parkir insidentil ({{ $data['jenis_izin'] }}) ini hanya berlaku untuk acara atau kegiatan:
            <br>
        </p>
        <table class="table">
            <tr>
                <td style="width: 180px">
                    Nama Acara
                </td>
                <td style="width: 10px">
                    :
                </td>
                <td>
                    {{ $data['nama_acara'] }}
                </td>
            </tr>
            <tr>
                <td>
                    Lokasi Acara
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ $data['lokasi_acara'] }}
                </td>
            </tr>
            <tr>
                <td>
                    Tanggal Acara
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ date('d-M-Y', strtotime($data['tgl_awal_acara'])) }} s/d
                    {{ date('d-M-Y', strtotime($data['tgl_akhir_acara'])) }}
                </td>
            </tr>
            <tr>
                <td>
                    Waktu Acara
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ $data['waktu_acara'] }}
                </td>
            </tr>
            <tr>
                <td>
                    Lokasi Parkir
                </td>
                <td>
                    :
                </td>
                <td>
                    {{ $data['lokasi_parkir'] }}
                </td>
            </tr>
            <tr>
                <td>
                    Potensi Parkir (1 hari)
                </td>
                <td>
                    :
                </td>
                <td>
                    <b>Roda 2</b> = {{ number_format($data['r2']) }} unit |
                    <b>Roda 4</b> = {{ number_format($data['r4']) }} unit
                </td>
            </tr>
            @if ($data['jumlah_hari'] > 1)
                <tr>
                    <td>
                        Potensi Parkir ({{ $data['jumlah_hari'] }} Hari)
                    </td>
                    <td>
                        :
                    </td>
                    <td>
                        <b>Roda 2</b> = {{ number_format($data['r2'] * $data['jumlah_hari']) }} unit |
                        <b>Roda 4</b> = {{ number_format($data['r4'] * $data['jumlah_hari']) }} unit
                    </td>
                </tr>
            @endif
        </table>
        <br>
        Demikian izin pengelolaan parkir insidentil ({{ $data['jenis_izin'] }}) ini diterbitkan untuk dapat
        dipergunakan sebagaimana mestinya.
        <div class="signature-container">
            <div class="signature">
                <p>
                    Mataram, {{ \Carbon\Carbon::parse($data['tgl_surat'])->isoFormat('DD MMMM Y') }}<br>
                    An. Kepala Dinas Perhubungan <br>
                    Kota Mataram
                </p>
                <br>
                <br>
                <p>
                    Lalu Wirajaya, S.T., M.Si<br>
                    Pembina Tingkat I <br>
                    NIP. 197108121999021001
                </p>
            </div>
        </div>
        <div class="footer">
            Tembusan: <br>
            1. Kepala BKD Kota Mataram <br>
            2. Kapolres Mataram di Mataram
        </div>
    </div>
</body>

</html>
