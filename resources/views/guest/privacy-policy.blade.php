@extends('layouts.guest-layout')

@section('title', 'Kebijakan Privasi & Pelindungan Data Pribadi')

@section('content')
    <div class="my-4 col-lg-10 mx-auto">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 fw-bold mb-2">Kebijakan Privasi &amp; Pelindungan Data Pribadi</h1>
                <p class="text-muted small mb-4">
                    Sistem Informasi Juru Parkir (SIJUKIR) &mdash; UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram
                </p>

                <h2 class="h5 fw-bold mt-4">1. Dasar Hukum &amp; Komitmen Kami</h2>
                <p>
                    UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram berkomitmen melindungi Data Pribadi
                    masyarakat, Juru Parkir, Koordinator Lapangan, serta wajib retribusi/pajak parkir sesuai dengan
                    ketentuan <strong>Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)</strong>
                    dan <strong>Peraturan Pemerintah Nomor 71 Tahun 2019 tentang Penyelenggaraan Sistem dan Transaksi
                        Elektronik (PP PSTE)</strong>.
                </p>

                <h2 class="h5 fw-bold mt-4">2. Jenis Data Pribadi yang Dikumpulkan</h2>
                <ul>
                    <li>
                        <strong>Layanan Pengaduan Masyarakat:</strong> Nama lengkap, nomor telepon/WhatsApp, lokasi/titik
                        parkir yang dilaporkan, rincian keluhan, dan foto bukti pendukung (opsional).
                    </li>
                    <li>
                        <strong>Administrasi Juru Parkir &amp; Koordinator Lapangan:</strong> Nama lengkap, Nomor Induk
                        Kependudukan (NIK), tempat/tanggal lahir, alamat domisili, nomor telepon, foto profil, dan
                        dokumen perjanjian kerja sama.
                    </li>
                    <li>
                        <strong>Layanan Parkir Berlangganan, Insidentil &amp; QRIS Non-Tunai:</strong> Data identitas
                        pemohon/penanggung jawab, nomor polisi kendaraan, dokumen permohonan, serta metadata transaksi
                        pembayaran non-tunai (QRIS).
                    </li>
                </ul>

                <h2 class="h5 fw-bold mt-4">3. Tujuan Pemrosesan Data Pribadi</h2>
                <p>Data Pribadi yang dikumpulkan hanya diproses untuk tujuan pelaksanaan tugas pemerintahan dan pelayanan publik di bidang perparkiran, meliputi:</p>
                <ul>
                    <li>Verifikasi, konfirmasi, dan tindak lanjut atas laporan atau pengaduan masyarakat;</li>
                    <li>Pendataan, pembinaan, dan pengawasan operasional Juru Parkir resmi di Kota Mataram;</li>
                    <li>Penerbitan izin parkir insidentil, parkir berlangganan, dan rekonsiliasi transaksi retribusi daerah.</li>
                </ul>

                <h2 class="h5 fw-bold mt-4">4. Pembatasan Akses &amp; Keamanan Data</h2>
                <p>
                    Kami menerapkan langkah-langkah teknis dan organisasi berupa pembatasan hak akses berbasis peran
                    (<em>Role-Based Access Control</em>), penyamaran data sensitif (<em>Data Masking</em>) seperti NIK,
                    nomor telepon, dan identitas pelapor bagi petugas yang tidak berwenang, serta minimisasi data pada
                    halaman publik.
                </p>

                <h2 class="h5 fw-bold mt-4">5. Hak Subjek Data Pribadi</h2>
                <p>
                    Sesuai UU PDP, Anda berhak untuk mendapatkan informasi kejelasan identitas, meminta pembaruan atau
                    perbaikan kesalahan data pribadi, serta menarik kembali persetujuan pemrosesan data pengaduan dengan
                    menghubungi kantor UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram.
                </p>

                <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="small text-muted">Kontak Resmi: Dinas Perhubungan Kota Mataram (@dishub_mataram)</span>
                    <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
@endsection
