# SIJUKIR v2 - Sistem Informasi Manajemen Juru Parkir

<p align="center">
  <strong>Sistem Informasi Manajemen Juru Parkir (SIJUKIR) Versi 2</strong><br>
  Platform terintegrasi untuk pendataan titik lokasi parkir, manajemen juru parkir (jukir), monitoring setoran tunai & non-tunai (QRIS), serta penertiban retribusi parkir.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Livewire-4.x-FB70A9?style=for-the-badge&logo=livewire&logoColor=white" alt="Livewire 4">
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+">
</p>

---

## 📌 Fitur Utama

### 1. Manajemen Juru Parkir (Jukir) & Koordinator Lapangan (Korlap)
- **Data Induk Jukir**: Pendaftaran jukir utama dan jukir pembantu, integrasi QRIS, riwayat penugasan, dan status keaktifan.
- **Profil Detail Jukir**: Riwayat histori, catatan mutasi, status ketetapan, dan target perorangan.
- **Struktur Korlap**: Pemetaan wilayah koordinasi pengawas terhadap titik parkir dan jukir binaan.

### 2. Pengelolaan Titik & Objek Parkir
- **Titik Lokasi Parkir (On-Street)**: Pemetaan geografis (latitude/longitude & link Google Maps), jenis lokasi, waktu operasional, dan kapasitas.
- **Registrasi & Potensi Baru**: Formulir permohonan titik lokasi baru dan survei pendataan potensi titik parkir.
- **Pajak Parkir (Off-Street)**: Pendataan objek pajak parkir khusus (gedung, mall, hotel, RS), tarif roda 2/4, dan status rekomendasi.

### 3. Transaksi & Penerimaan Retribusi
- **Transaksi Tunai**: Pencatatan setoran retribusi tunai harian dengan bukti cetak struk/tanda terima PDF.
- **Transaksi Non-Tunai (QRIS Merchant)**: Monitoring transaksi non-tunai per merchant secara real-time via webhook/API & rekapitulasi berkala.
- **Parkir Berlangganan**: Registrasi kendaraan berlangganan (mobil, truk), pencetakan stiker resmi, dan tanda bukti pembayaran.
- **Parkir Insidentil**: Pengelolaan perizinan dan retribusi parkir kegiatan/acara temporer (event, pasar malam, dll.).

### 4. Penertiban, Evaluasi & Aduan
- **Surat Peringatan & Klarifikasi**: Penerbitan Surat Peringatan (SP 1, 2, 3), komitmen pelunasan kurang setor, dan pencetakan dokumen klarifikasi.
- **Analisa Data Retribusi**:
  - Analisa Jukir per Korlap
  - Rekapitulasi capaian mingguan, bulanan, dan tahunan
  - Analisa potensi vs realisasi pendapatan
  - Tren historis multi-tahun (2022 - 2026) dengan fitur sinkronisasi otomatis
- **Layanan Pengaduan**: Penampungan dan penanganan laporan keluhan masyarakat terkait juru parkir atau tarif retribusi.
- **Lomba Jukir Teladan**: Dashboard klasemen dan penilaian jukir berprestasi.

---

## 🛠️ Tech Stack & Arsitektur

- **Backend**: [Laravel 13](https://laravel.com)
- **Frontend / Reactivity**: [Livewire 4](https://livewire.laravel.com) (Arsitektur *Full-Page Components* tanpa file pembungkus perantara)
- **Styling**: [Tailwind CSS](https://tailwindcss.com) + Alpine.js
- **PDF & Export Generator**: 
  - [Barryvdh DomPDF](https://github.com/barryvdh/laravel-dompdf) (Dokumen SP, KPB, & bukti setoran)
  - [Maatwebsite Excel](https://github.com/SpartnerNL/Laravel-Excel) (Export laporan analisa ke spreadsheet)
- **Peta & GIS**: Leaflet.js / OpenStreetMap & Google Maps integration
- **Database**: MySQL / MariaDB

---

## 🚀 Panduan Instalasi Lokal

### Prasyarat
- PHP >= 8.3 (dengan ekstensi: `bcmath`, `ctype`, `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `gd`)
- Composer >= 2.x
- Node.js >= 18.x & NPM
- MySQL / MariaDB (misalnya via Laragon atau XAMPP)

### Langkah-langkah

1. **Clone Repositori**:
   ```bash
   git clone https://github.com/imamahmadask/sijukir-v2.git
   cd sijukir-v2
   ```

2. **Install Dependencies PHP**:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**:
   Salin `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan sesuaikan koneksi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sijukir_v2
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key**:
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Storage Symlink**:
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

6. **Install Dependencies Frontend & Build Assets**:
   ```bash
   npm install
   npm run build
   ```

7. **Jalankan Aplikasi**:
   Jika menggunakan Laragon, aplikasi dapat langsung diakses melalui virtual host (misal: `http://sijukir-v2.test`).
   Atau jalankan server development Laravel:
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses di `http://localhost:8000`.

---

## 👤 Hak Akses & Role Pengguna

Aplikasi memiliki manajemen hak akses berbasis role:
- **Admin**: Akses penuh ke seluruh konfigurasi, user management, sinkronisasi historis, penertiban, dan pelaporan.
- **User (Staf Operasional)**: Akses operasional harian (registrasi titik, merchant, jukir, pembayaran tunai/non-tunai, pengaduan).
- **Korlap**: Akses monitoring titik dan jukir wilayah binaan masing-masing.

---

## 📄 Lisensi

Aplikasi ini dikembangkan untuk keperluan tata kelola retribusi parkir daerah. Seluruh hak cipta dilindungi undang-undang.
