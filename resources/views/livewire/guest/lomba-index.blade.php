<div>
    <h1 class="text-center text-primary fw-bold mb-4">LOMBA JURU PARKIR DIGITAL</h1>

    <div class="row">
        <div class="col-md-8">
            <p class="mt-2 mb-4 fs-5">
                Lomba ini diselenggarakan oleh Dinas Perhubungan Kota Mataram bekerjasama dengan
                Bank Indonesia perwakilan NTB pada 1 Maret - 31 Oktober 2023. Lomba ini bertujuan meningkatkan pelayanan
                parkir
                digital non tunai di Kota Mataram dengan memanfaatkan penggunaan
                <b class="text-danger">QRIS (Quick Response Indonesian Standard)</b>. <br>
                Retribusi parkir yang dibayarkan secara non tunai dengan menggunakan QRIS memiliki
                banyak manfaat diantaranya mempermudah proses pembayaran retribusi langsung ke kas daerah, meminimalisir
                kebocoran dan transparansi dari retribusi parkir di Kota Mataram.
            </p>
            <p class="fs-5">
                <b>Kategori 1</b> : Potensi <span class="italic fw-bold">Rp. 100.000 - Rp. 400.000</span> minimal 50x
                taping.<br>
                <b>Kategori 2</b> : Potensi <span class="italic fw-bold">Rp. 35.000 - Rp. 100.000</span> minimal 35x
                taping.<br>
                <b>Kategori 3</b> : Potensi <span class="italic fw-bold">Rp. 10.000 - Rp. 35.000</span> minimal 25x
                taping.
            </p>
        </div>
        <div class="col-md-4 text-center">
            <a href="https://drive.google.com/file/d/1Ow-pKqgV4s_wnJl3JfPwT3Qea5C8fuso/view" target="_blank">
                <img src="{{ asset('img/lomba jukir.webp') }}" alt="Flayer Lomba Jukir Digital"
                    class="img-fluid w-75 img-thumbnail">
            </a>
        </div>
    </div>
    <hr>
    <h4 class="text-center mb-4 fw-bold">
        Klasemen Lomba Juru Parkir <br>
        <span class="italic text-secondary fs-5">
            @if ($bulan == 'all')
                ({{ $bulanName }} {{ $tahun }})
            @else
                ({{ date('F', mktime(0, 0, 0, $bulanName, 1)) }}-{{ $tahun }})
            @endif
        </span>
    </h4>
    <div class="container">
        <div class="row">
            <div class="mb-4 col-sm-4">
                <select wire:model="tahun" name="tahun" class="form-select" aria-label="Select Tahun">
                    <option selected>Pilih Tahun</option>
                    <option value="2023">2023</option>
                </select>
            </div>
            <div class="mb-4 col-sm-4">
                <select wire:model="bulan" name="bulan" class="form-select" aria-label="Select Bulan">
                    <option selected>Pilih Bulan</option>
                    <option value="3">Maret</option>
                    <option value="4">April</option>
                    <option value="5">Mei</option>
                    <option value="6">Juni</option>
                    <option value="7">Juli</option>
                    <option value="8">Agustus</option>
                    <option value="9">September</option>
                    <option value="10">Oktober</option>
                    <option value="all">ALL</option>
                </select>
            </div>
        </div>

        <h5 class="fw-bold">Jukir Kategori 1</h5>
        <div class="row my-2">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>QR</th>
                            <th>Nama</th>
                            <th>Titik</th>
                            <th>Korlap</th>
                            <th>Potensi</th>
                            <th>Jml Taping</th>
                            <th>Total Setor</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                    @endphp
                    <tbody>
                        @foreach ($this->topTrxJukirs(1) as $data)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>
                                    @if ($data->status == 'Non-Tunai')
                                        {{ $data->merchant_name }}
                                    @else
                                        {{ $data->kode_jukir }}
                                    @endif
                                </td>
                                <td>{{ $data->nama_jukir }}</td>
                                <td>{{ $data->titik_parkir }}</td>
                                <td>{{ $data->nama }}</td>
                                <td>Rp. {{ number_format($data->PotensiHarian) }}</td>
                                <td>{{ number_format($data->Trx) }}</td>
                                <td>Rp. {{ number_format($data->Non_Tunai) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <h5 class="fw-bold">Jukir Kategori 2</h5>
        <div class="row my-2">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>QR</th>
                            <th>Nama</th>
                            <th>Titik</th>
                            <th>Korlap</th>
                            <th>Potensi</th>
                            <th>Jml Taping</th>
                            <th>Total Setor</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                    @endphp
                    <tbody>
                        @foreach ($this->topTrxJukirs(2) as $data)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>
                                    @if ($data->status == 'Non-Tunai')
                                        {{ $data->merchant_name }}
                                    @else
                                        {{ $data->kode_jukir }}
                                    @endif
                                </td>
                                <td>{{ $data->nama_jukir }}</td>
                                <td>{{ $data->titik_parkir }}</td>
                                <td>{{ $data->nama }}</td>
                                <td>Rp. {{ number_format($data->PotensiHarian) }}</td>
                                <td>{{ number_format($data->Trx) }}</td>
                                <td>Rp. {{ number_format($data->Non_Tunai) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <h5 class="fw-bold">Jukir Kategori 3</h5>
        <div class="row my-2">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>QR</th>
                            <th>Nama</th>
                            <th>Titik</th>
                            <th>Korlap</th>
                            <th>Potensi</th>
                            <th>Jml Taping</th>
                            <th>Total Setor</th>
                        </tr>
                    </thead>
                    @php
                        $i = 1;
                    @endphp
                    <tbody>
                        @foreach ($this->topTrxJukirs(3) as $data)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>
                                    @if ($data->status == 'Non-Tunai')
                                        {{ $data->merchant_name }}
                                    @else
                                        {{ $data->kode_jukir }}
                                    @endif
                                </td>
                                <td>{{ $data->nama_jukir }}</td>
                                <td>{{ $data->titik_parkir }}</td>
                                <td>{{ $data->nama }}</td>
                                <td>Rp. {{ number_format($data->PotensiHarian) }}</td>
                                <td>{{ number_format($data->Trx) }}</td>
                                <td>Rp. {{ number_format($data->Non_Tunai) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
