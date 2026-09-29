<!-- Feedback Modal-->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="p-4 modal-header bg-gradient-primary-to-secondary">
                <h5 class="text-white modal-title font-alt" id="feedbackModalLabel">Form Pengaduan</h5>
                <button class="btn-close btn-close-white" type="button" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            @if ($errors->any())
                <div class="m-3 mb-0 alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('add-pengaduan') }}" enctype="multipart/form-data">
                <div class="p-4 border-0 modal-body">
                    <p class="mb-3 fst-italic fw-light">
                        Harap mengisi data diri beserta laporan keluhan. Kami senantiasa selalu menjaga privasi dan
                        kerahasiaan data anda.
                    </p>
                    @csrf
                    <!-- Name input-->
                    <div class="mb-3 form-floating">
                        <input class="form-control" name="nama" id="name" type="text"
                            placeholder="Enter your name..." value="{{ old('nama') }}" required />
                        <label for="name">Nama Lengkap</label>
                        <div class="invalid-feedback" data-sb-feedback="name:required">A name is required.</div>
                    </div>

                    <!-- Phone number input-->
                    <div class="mb-3 form-floating">
                        <input class="form-control" name="telepon" id="telepon" type="tel" placeholder="(123) 456-7890"
                            value="{{ old('telepon') }}" required />
                        <label for="telepon">Nomor Telepon/WA</label>
                        <div class="invalid-feedback" data-sb-feedback="telepon:required">A phone number is required.</div>
                    </div>

                    <!-- Titik input-->
                    <div class="mb-3 form-floating">
                        <input class="form-control" name="titik" id="titik" type="text"
                            placeholder="Masukkan titik/lokasi parkir yang dilaporkan"
                            value="{{ old('titik', $data->titik_parkir ?? '') }}" required />
                        <label for="titik">Titik Parkir (Nama Toko/Kantor)</label>
                        <div class="invalid-feedback" data-sb-feedback="titik:required">A titik number is required.</div>
                    </div>

                    <!-- Lokasi input-->
                    <div class="mb-3 form-floating">
                        <input class="form-control" name="lokasi" id="lokasi" type="text"
                            placeholder="Masukkan lokasi parkir yang dilaporkan"
                            value="{{ old('lokasi', $data->lokasi_parkir ?? '') }}" required />
                        <label for="lokasi">Lokasi Parkir (Nama Jalan)</label>
                        <div class="invalid-feedback" data-sb-feedback="lokasi:required">A Lokasi number is required.</div>
                    </div>

                    <!-- Jenis Pengaduan input-->
                    <div class="mb-3 form-floating">
                        <select class="form-select" id="jenisPengaduan" name="jenis" aria-label="Jenis Pengaduan" required>
                            <option value="" disabled {{ old('jenis') ? '' : 'selected' }}>Pilih Jenis Pengaduan</option>
                            <option value="Tarif Parkir Tidak Sesuai" {{ old('jenis') == 'Tarif Parkir Tidak Sesuai' ? 'selected' : '' }}>Tarif Parkir Tidak Sesuai</option>
                            <option value="Pelayanan Jukir Tidak Sesuai" {{ old('jenis') == 'Pelayanan Jukir Tidak Sesuai' ? 'selected' : '' }}>Pelayanan Jukir Tidak Sesuai</option>
                            <option value="Lokasi Parkir Belum Terdaftar" {{ old('jenis') == 'Lokasi Parkir Belum Terdaftar' ? 'selected' : '' }}>Lokasi Parkir Belum Terdaftar</option>
                            <option value="Jukir Tidak Memakai Atribut (Rompi, QR, dll)" {{ old('jenis') == 'Jukir Tidak Memakai Atribut (Rompi, QR, dll)' ? 'selected' : '' }}>Jukir Tidak Memakai Atribut (Rompi, QR, dll)</option>
                            <option value="Lainnya" {{ old('jenis') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        <label for="jenisPengaduan">Jenis Pengaduan</label>
                    </div>

                    <!-- Message input-->
                    <div class="mb-3 form-floating">
                        <textarea class="form-control" name="pesan" id="message" placeholder="Enter your message here..."
                            style="height: 10rem" required>{{ old('pesan') }}</textarea>
                        <label for="message">Isi Detail Pengaduan</label>
                        <div class="invalid-feedback" data-sb-feedback="pesan:required">A message is required.</div>
                    </div>

                    <!-- Persetujuan Pelindungan Data Pribadi (UU No. 27 Tahun 2022) -->
                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" name="persetujuan_pdp" id="persetujuanPdp"
                            value="1" {{ old('persetujuan_pdp') ? 'checked' : '' }} required />
                        <label class="form-check-label small text-muted" for="persetujuanPdp">
                            Saya menyetujui pemrosesan data pribadi (Nama &amp; Nomor Telepon/WA) oleh UPTD Pengelolaan
                            Perparkiran Dinas Perhubungan Kota Mataram untuk keperluan verifikasi dan tindak lanjut
                            pengaduan sesuai <a href="{{ route('privacy.policy') }}" target="_blank"
                                rel="noopener noreferrer">Kebijakan Privasi &amp; Pelindungan Data Pribadi</a>.
                        </label>
                    </div>

                    <!-- Submit Button-->
                    <div class="d-grid">
                        <button class="btn btn-primary rounded-pill btn-lg" id="submitButton" type="submit">Submit</button>
                    </div>
                    <p class="mt-2 fst-italic fw-light">
                        Note: Wajib isikan nomor telpon anda untuk keperluan konfirmasi dari pihak Dinas Perhubungan.
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>
