<div>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <label for="select2" class="form-label small text-secondary fw-semibold mb-1">
        <i class="bi bi-search me-1"></i>Cari Titik
    </label>
    <div wire:ignore>
        <select class="form-control select2-minimal" id="select2" name="select2" style="width: 100%;">
            <option value="">--Ketik Nama Lokasi/Jalan--</option>
            @foreach ($search as $data)
                <option value="{{ $data['slug'] }}">
                    {{ $data['titik_parkir'] }} - {{ $data['lokasi_parkir'] }}
                </option>
            @endforeach
        </select>
    </div>
</div>

@push('scripts')
    <script>
        function initSelect2Location() {
            if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
                const $select = $('#select2');
                if ($select.hasClass("select2-hidden-accessible")) {
                    $select.select2('destroy');
                }
                $select.select2({
                    placeholder: "--Ketik Nama Lokasi/Jalan--",
                    allowClear: true,
                    width: '100%',
                    language: {
                        noResults: function() {
                            return 'Titik parkir tidak ditemukan';
                        }
                    }
                });
                $select.off('change.zoomLocation').on('change.zoomLocation', function(e) {
                    var data = $(this).val();

                    if (data) {
                        window.dispatchEvent(new CustomEvent('zoomToLocation', {
                            detail: {
                                slug: data
                            }
                        }));
                    }
                });
            }
        }

        $(document).ready(function() {
            initSelect2Location();
        });
        document.addEventListener('livewire:navigated', function() {
            initSelect2Location();
        });
    </script>
    <style>
        /* Sembunyikan native select secara mutlak setelah Select2 aktif agar tidak muncul ganda */
        select#select2.select2-hidden-accessible {
            border: 0 !important;
            clip: rect(0 0 0 0) !important;
            -webkit-clip-path: inset(50%) !important;
            clip-path: inset(50%) !important;
            height: 1px !important;
            overflow: hidden !important;
            padding: 0 !important;
            position: absolute !important;
            width: 1px !important;
            white-space: nowrap !important;
        }

        .select2-container--default .select2-selection--single {
            border: 0 !important;
            border-radius: 50rem !important;
            height: 38px !important;
            padding: 5px 12px !important;
            background-color: #f8f9fa !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px !important;
            right: 8px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 28px !important;
            color: #495057 !important;
            font-size: 0.875rem !important;
            text-align: left;
            padding-right: 34px !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__clear {
            height: 28px;
            line-height: 28px;
            margin-right: 16px;
            color: #6c757d;
        }

        .select2-container {
            vertical-align: middle !important;
        }
    </style>
@endpush
