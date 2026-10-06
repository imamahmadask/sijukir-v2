@extends('layouts.guest-layout')

@section('title', 'Kebijakan Privasi & Pelindungan Data Pribadi')

@section('content')
<div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <div class="card p-6 sm:p-10 shadow-sm">
        <div class="border-b border-slate-200 pb-6 dark:border-slate-800">
            <span class="eyebrow mb-3">Dokumen Regulasi Resmi</span>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl dark:text-white">Kebijakan Privasi &amp; Pelindungan Data Pribadi</h1>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Sistem Informasi Juru Parkir (SIJUKIR) &mdash; UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram
            </p>
        </div>

        <div class="mt-8 space-y-6 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">1. Dasar Hukum &amp; Komitmen Kami</h2>
                <p class="mt-2">
                    UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram berkomitmen melindungi Data Pribadi
                    masyarakat, Juru Parkir, Koordinator Lapangan, serta wajib retribusi/pajak parkir sesuai dengan
                    ketentuan <strong class="text-slate-900 dark:text-white">Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)</strong>
                    dan <strong class="text-slate-900 dark:text-white">Peraturan Pemerintah Nomor 71 Tahun 2019 tentang Penyelenggaraan Sistem dan Transaksi Elektronik (PP PSTE)</strong>.
                </p>
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">2. Jenis Data Pribadi yang Dikumpulkan</h2>
                <ul class="mt-2 list-disc space-y-2 pl-5">
                    <li>
                        <strong class="text-slate-900 dark:text-white">Layanan Pengaduan Masyarakat:</strong> Nama lengkap, nomor telepon/WhatsApp, lokasi/titik
                        parkir yang dilaporkan, rincian keluhan, dan foto bukti pendukung (opsional).
                    </li>
                    <li>
                        <strong class="text-slate-900 dark:text-white">Administrasi Juru Parkir &amp; Koordinator Lapangan:</strong> Nama lengkap, Nomor Induk
                        Kependudukan (NIK), tempat/tanggal lahir, alamat domisili, nomor telepon, foto profil, dan
                        dokumen perjanjian kerja sama.
                    </li>
                    <li>
                        <strong class="text-slate-900 dark:text-white">Layanan Parkir Berlangganan, Insidentil &amp; QRIS Non-Tunai:</strong> Data identitas
                        pemohon/penanggung jawab, nomor polisi kendaraan, dokumen permohonan, serta metadata transaksi
                        pembayaran non-tunai (QRIS).
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">3. Tujuan Pemrosesan Data Pribadi</h2>
                <p class="mt-2">Data Pribadi yang dikumpulkan hanya diproses untuk tujuan pelaksanaan tugas pemerintahan dan pelayanan publik di bidang perparkiran, meliputi:</p>
                <ul class="mt-2 list-disc space-y-1.5 pl-5">
                    <li>Verifikasi, konfirmasi, dan tindak lanjut atas laporan atau pengaduan masyarakat;</li>
                    <li>Pendataan, pembinaan, dan pengawasan operasional Juru Parkir resmi di Kota Mataram;</li>
                    <li>Penerbitan izin parkir insidentil, parkir berlangganan, dan rekonsiliasi transaksi retribusi daerah.</li>
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">4. Pembatasan Akses &amp; Keamanan Data</h2>
                <p class="mt-2">
                    Kami menerapkan langkah-langkah teknis dan organisasi berupa pembatasan hak akses berbasis peran
                    (<em>Role-Based Access Control</em>), penyamaran data sensitif (<em>Data Masking</em>) seperti NIK,
                    nomor telepon, dan identitas pelapor bagi petugas yang tidak berwenang, serta minimisasi data pada
                    halaman publik.
                </p>
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">5. Hak Subjek Data Pribadi</h2>
                <p class="mt-2">
                    Sesuai UU PDP, Anda berhak untuk mendapatkan informasi kejelasan identitas, meminta pembaruan atau
                    perbaikan kesalahan data pribadi, serta menarik kembali persetujuan pemrosesan data pengaduan dengan
                    menghubungi kantor UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram.
                </p>
            </div>
        </div>

        <div class="mt-10 flex flex-col gap-4 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
            <span class="text-xs text-slate-500 dark:text-slate-400">Kontak Resmi: Dinas Perhubungan Kota Mataram (@dishub_mataram)</span>
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-2.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                <svg class="size-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
