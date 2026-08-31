<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>SIJUKIR</title>

    <!-- Meta Tag Open Graph -->
    <meta property="og:title" content="SIJUKIR - Sistem Informasi Juru Parkir" />
    <meta property="og:description"
        content="Aplikasi pendataan juru parkir dan pencatatan capaian retribusi parkir di Kota Mataram, serta monitoring kepatuhan juru parkir dalam penyetoran retribusi parkir." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://sijukir.mataramkota.go.id" />
    <meta property="og:image" content="https://sijukir.mataramkota.go.id/assets/img/Mockup1.webp" />
    <meta property="og:image:alt" content="Logo SIJUKIR" />
    <meta property="og:locale" content="id_ID" />

    <link rel="icon" href="{{ asset('img/favicon.png') }}">
    <!-- Bootstrap icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <!-- Google fonts-->
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,wght@0,600;1,600&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Mulish:ital,wght@0,300;0,500;0,600;0,700;1,300;1,500;1,600;1,700&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,400;1,400&amp;display=swap"
        rel="stylesheet" />

    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    {{-- <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script> --}}
    <style>
        #map {
            height: 700px;
            /* The height is 400 pixels */
            width: 100%;
            /* The width is the width of the web page */
        }

        .custom-map-control-button {
            background-color: #fff;
            border: 0;
            border-radius: 2px;
            box-shadow: 0 1px 4px -1px rgba(0, 0, 0, 0.3);
            margin: 10px;
            padding: 0 0.5em;
            font: 400 18px Roboto, Arial, sans-serif;
            overflow: hidden;
            height: 40px;
            cursor: pointer;
        }

        .custom-map-control-button:hover {
            background: rgb(235, 235, 235);
        }
    </style>
    @livewireStyles()
</head>

<body id="page-top">
    <!-- Navigation-->
    <nav class="shadow-sm navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
        <div class="container px-5">
            <a class="navbar-brand fw-bold" href="#page-top">SIJUKIR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
                aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                Menu
                <i class="bi-list"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="my-3 navbar-nav ms-auto me-4 my-lg-0">
                    <li class="nav-item"><a class="nav-link me-lg-3" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link me-lg-3" href="#achievement">Achievement</a></li>
                    <li class="nav-item"><a class="nav-link me-lg-3" href="#area">Area</a></li>
                    <li class="nav-item"><a class="nav-link me-lg-3" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link me-lg-3" href="/guest/gallery">Galleries</a></li>
                    {{-- <li class="nav-item"><a class="nav-link me-lg-3" href="/guest/lomba">Lomba</a></li> --}}
                    <li class="nav-item"><a class="nav-link me-lg-3"
                            href="https://drive.google.com/file/d/1xs1dtb53dRnBjDvKROrLPQyYox3n9WG1/view?usp=sharing"
                            target="_blank">Download</a>
                    </li>
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item">
                                <a class="nav-link me-lg-3" href="{{ url('/admin/dashboard') }}">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link me-lg-3" href="{{ route('login') }}">Login</a>
                            </li>
                            {{-- @if (Route::has('register'))
                                <li class="nav-item"><a class="nav-link me-lg-3" href="{{ route('register') }}">Register</a>
                                </li>
                            @endif --}}
                        @endauth
                    @endif

                </ul>
                <button class="px-3 mb-2 btn btn-primary rounded-pill mb-lg-0" data-bs-toggle="modal"
                    data-bs-target="#feedbackModal">
                    <span class="d-flex align-items-center">
                        <i class="bi-chat-text-fill me-2"></i>
                        <span class="small">Kirim Pengaduan</span>
                    </span>
                </button>
            </div>
        </div>
    </nav>

    @include('guest.dashboard-guest')

    <!-- Footer-->
    <footer class="py-5 text-center bg-black">
        <div class="container px-5">
            <div class="text-white-50 small">
                <div>&copy; SIJUKIR {{ date('Y') }}</div>
                UPTD Pengelolaan Perparkiran<br>
                <a href="https://dishub.mataramkota.go.id/">DINAS PERHUBUNGAN KOTA MATARAM</a>
            </div>
        </div>
    </footer>
    <!-- Feedback Modal-->
    <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="p-4 modal-header bg-gradient-primary-to-secondary">
                    <h5 class="text-white modal-title font-alt" id="feedbackModalLabel">Form Pengaduan</h5>
                    <button class="btn-close btn-close-white" type="button" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                @if (count($errors) > 0)
                    <div class="alert alert-danger">
                        <ul>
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
                            kerahasiaan
                            data anda.
                        </p>
                        {{ csrf_field() }}
                        <!-- Name input-->
                        <div class="mb-3 form-floating">
                            <input class="form-control" name="nama" type="text"
                                placeholder="Enter your name..." data-sb-validations="required" />
                            <label for="name">Nama Lengkap</label>
                            <div class="invalid-feedback" data-sb-feedback="name:required">A name is required.</div>
                        </div>

                        <!-- Phone number input-->
                        <div class="mb-3 form-floating">
                            <input class="form-control" name="telepon" type="tel" placeholder="(123) 456-7890"
                                data-sb-validations="required" />
                            <label for="phone">Nomor Telepon/WA</label>
                            <div class="invalid-feedback" data-sb-feedback="telepon:required">A phone number is
                                required.
                            </div>
                        </div>

                        <!-- Titik number input-->
                        <div class="mb-3 form-floating">
                            <input class="form-control" name="titik" type="text"
                                placeholder="Masukkan titik/lokasi parkir yang dilaporkan"
                                data-sb-validations="required" />
                            <label for="phone">Titik Parkir (Nama Toko/Kantor)</label>
                            <div class="invalid-feedback" data-sb-feedback="titik:required">A titik number is
                                required.
                            </div>
                        </div>

                        <!-- Lokasi number input-->
                        <div class="mb-3 form-floating">
                            <input class="form-control" name="lokasi" type="text"
                                placeholder="Masukkan lokasi parkir yang dilaporkan" data-sb-validations="required" />
                            <label for="phone">Lokasi Parkir (Nama Jalan)</label>
                            <div class="invalid-feedback" data-sb-feedback="lokasi:required">A Lokasi number is
                                required.
                            </div>
                        </div>

                        <div class="mb-3 form-floating">
                            <select class="form-select" id="jenisPengduan" name="jenis"
                                aria-label="Jenis Pengaduan">
                                <option selected>Pilih Jenis Pengaduan</option>
                                <option value="Tarif Parkir Tidak Sesuai">Tarif Parkir Tidak Sesuai</option>
                                <option value="Pelayanan Jukir Tidak Sesuai">Pelayanan Jukir Tidak Sesuai</option>
                                <option value="Lokasi Parkir Belum Terdaftar">Lokasi Parkir Belum Terdaftar</option>
                                <option value="Jukir Tidak Memakai Atribut (Rompi, QR, dll)">Jukir Tidak Memakai
                                    Atribut (Rompi, QR, dll)</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                            <label for="jenisPengduan">Jenis Pengaduan</label>
                        </div>

                        <!-- Message input-->
                        <div class="mb-3 form-floating">
                            <textarea class="form-control" name="pesan" type="text" placeholder="Enter your message here..."
                                style="height: 10rem" data-sb-validations="required"></textarea>
                            <label for="message">Isi Detail Pengaduan</label>
                            <div class="invalid-feedback" data-sb-feedback="pesan:required">A message is required.
                            </div>
                        </div>

                        <!-- Message input-->
                        {{-- <div class="mb-3">
                            <label for="foto">Foto Lokasi (Jika Ada)</label>
                            <input class="form-control" type="file" name="foto"
                                data-sb-validations="required">
                            <div class="invalid-feedback" data-sb-feedback="foto:required">
                                A foto is required.
                            </div>
                        </div> --}}

                        <!-- Submit Button-->
                        <div class="d-grid"><button class="btn btn-primary rounded-pill btn-lg" id="submitButton"
                                type="submit">Submit</button>
                        </div>
                        <p class="mt-2 fst-italic fw-light">
                            Note: Wajib isikan nomor telpon anda untuk keperluan konfirmasi dari pihak Dinas
                            Perhubungan.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @livewireScripts

    @stack('scripts')

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="{{ asset('js/scripts.js') }}"></script>

    <script>
        $(document).ready(function() {
            window.setTimeout(function() {
                $(".alert").fadeTo(500, 0).slideUp(500, function() {
                    $(this).remove();
                });
            }, 4000);
        });
    </script>

</body>

</html>
