<!-- Responsive navbar-->
<ul class="my-3 navbar-nav ms-auto me-4 my-lg-0">
    <li class="nav-item"><a class="nav-link me-lg-3" href="/#features">Features</a></li>
    <li class="nav-item"><a class="nav-link me-lg-3" href="/#achievement">Achievement</a></li>
    <li class="nav-item"><a class="nav-link me-lg-3" href="/#area">Area</a></li>
    <li class="nav-item"><a class="nav-link me-lg-3" href="/#about">About</a></li>
    <li class="nav-item"><a class="nav-link me-lg-3" href="/guest/gallery">Galleries</a></li>
    {{-- <li class="nav-item"><a class="nav-link me-lg-3" href="/guest/lomba">Lomba</a></li> --}}
</ul>
@if (Route::currentRouteName() == 'detailTitik')
    <button class="px-3 mb-2 btn btn-primary rounded-pill mb-lg-0" data-bs-toggle="modal"
        data-bs-target="#feedbackModal">
        <span class="d-flex align-items-center">
            <i class="bi-chat-text-fill me-2"></i>
            <span class="small">
                Adukan Jukir di Lokasi Ini
            </span>
        </span>
    </button>
@endif
