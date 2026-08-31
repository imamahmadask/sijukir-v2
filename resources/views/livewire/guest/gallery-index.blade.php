<div>
    <h1 class="text-center">Galleries</h1>
    <div class="pt-5 album">
        <div class="container">
            <div class="row">
                <div class="mb-4 col-sm-4">
                    <select wire:model="filter" name="filter" class="form-select" aria-label="Default select example">
                        <option value="">Filter Kategori</option>
                        <option value="Pembagian Aksesoris">Pembagian Aksesoris</option>
                        <option value="Rapat & Kunjungan">Rapat & Kunjungan</option>
                        <option value="Razia Jukir">Razia Jukir</option>
                        <option value="Sosialisasi">Sosialisasi</option>
                        <option value="SP & Tipiring">SP & Tipiring</option>
                        <option value="Uji Petik">Uji Petik</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                @foreach ($galleries as $data)
                    <div class="col">
                        <div class="shadow-sm card">
                            @if ($data->gambar)
                                @foreach (array_slice($data->gambar, 0, 1) as $gambar)
                                    <img src="/storage/{{ $gambar }}" class="img-responsive mw-100" height="300"
                                        alt="">
                                @endforeach
                            @endif
                            <div class="card-body">
                                <p class="card-text fw-bold">{{ Str::limit($data->judul, 35) }}
                                    <br>
                                    <span class="fw-light fst-italic">
                                        {{ Str::limit($data->deskripsi, 35) }}
                                    </span>
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-secondary"
                                            wire:click="detailGallery({{ $data->id }})">View</button>
                                    </div>
                                    <small class="text-muted">
                                        {{ Carbon\Carbon::parse($data->tanggal)->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="my-4">
                {{ $galleries->links() }}
            </div>
        </div>
    </div>


    <div wire:ignore.self class="modal fade" id="viewGalleryModal" tabindex="-1" data-backdrop="static"
        data-keyboard="false" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $judul }}</h5>
                </div>
                <div class="modal-body">
                    <table class="table fw-light">
                        <tr class="">
                            <td>Deskripsi</td>
                            <td>:</td>
                            <td>{{ $deskripsi }}</td>
                        </tr>
                        <tr>
                            <td>Tanggal</td>
                            <td>:</td>
                            <td>{{ $tanggal }}</td>
                        </tr>
                        <tr>
                            <td>Kategori</td>
                            <td>:</td>
                            <td>{{ $kategori }}</td>
                        </tr>
                    </table>
                    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel"
                        data-bs-interval="false">
                        <div class="overflow-hidden carousel-inner">
                            @foreach ($gambars as $gambar)
                                @if ($loop->first)
                                    <div class="carousel-item active">
                                        <img src="/storage/{{ $gambar }}" class="d-block w-100" alt="">
                                    </div>
                                @else
                                    <div class="carousel-item">
                                        <img src="/storage/{{ $gambar }}" class="d-block w-100" alt="...">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
@push('scripts')
    <script>
        window.addEventListener('show-view-gallery-modal', event => {
            $('#viewGalleryModal').modal('show');
        });
    </script>
@endpush
