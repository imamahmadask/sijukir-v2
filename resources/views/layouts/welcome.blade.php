<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description"
        content="SIJUKIR (Sistem Informasi Juru Parkir) adalah aplikasi pendataan juru parkir, pencatatan capaian retribusi parkir, serta monitoring kepatuhan juru parkir di Kota Mataram." />
    <meta name="author" content="UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{ url()->current() }}" />

    <title>SIJUKIR - Sistem Informasi Juru Parkir Kota Mataram</title>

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

    <!-- Select2 CSS for location search -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        #map {
            height: 700px;
            width: 100%;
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
                    <li class="nav-item"><a class="nav-link me-lg-3"
                            href="https://drive.google.com/file/d/1xs1dtb53dRnBjDvKROrLPQyYox3n9WG1/view?usp=sharing"
                            target="_blank" rel="noopener noreferrer">Download</a>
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

    <!-- Feedback Modal-->
    @include('guest.feedback-modal')

    <!-- Footer-->
    @include('guest.footer')

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="{{ asset('js/scripts.js') }}"></script>

    <!-- jQuery & Select2 JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                if (typeof jQuery !== 'undefined') {
                    $(".alert").fadeTo(500, 0).slideUp(500, function() {
                        $(this).remove();
                    });
                } else {
                    document.querySelectorAll('.alert').forEach(function(el) {
                        el.style.transition = 'opacity 0.5s ease';
                        el.style.opacity = '0';
                        setTimeout(function() { el.remove(); }, 500);
                    });
                }
            }, 4000);
        });
    </script>

    @livewireScripts

    @stack('scripts')
</body>

</html>
