<div>
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center w-100 gap-2">
        <div class="d-flex align-items-center flex-grow-1 w-100">
            <label for="select2" class="text-secondary me-2 flex-shrink-0 mb-0"><i class="bi bi-search"></i> Cari
                Titik:</label>
            <div class="flex-grow-1" wire:ignore>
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
    </div>
</div>

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#select2').select2({
                placeholder: "--Ketik Nama Lokasi/Jalan--",
                allowClear: true
            });
            $('#select2').on('change', function(e) {
                var data = $('#select2').select2("val");
                @this.set('selected', data);

                if (data) {
                    window.dispatchEvent(new CustomEvent('zoomToLocation', {
                        detail: {
                            slug: data
                        }
                    }));
                }
            });
        });
    </script>
    <style>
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
        }

        .select2-container {
            vertical-align: middle !important;
        }
    </style>
@endpush
