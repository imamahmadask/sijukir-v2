<?php

namespace App\Livewire\Jukir;

use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryJukirTitikTahun;
use App\Jobs\UpdateSummaryKategori;
use App\Models\Jukir;
use App\Models\Lokasi;
use App\Models\SummaryArea;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Support\PdpMasker;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateJukir extends Component
{
    use WithFileUploads;

    public $areas = null;

    public $kode_jukir;

    public $nik_jukir;

    public $nama_jukir;

    public $tempat_lahir;

    public $tgl_lahir;

    public $alamat;

    public $kel_alamat;

    public $kec_alamat;

    public $telepon;

    public $agama;

    public $jenis_jukir;

    public $foto;

    public $lokasi_id;

    public $status;

    public $jenis_kelamin;

    public $no_perjanjian;

    public $kab_kota_alamat;

    public $tgl_pkh_upl;

    public $tgl_perjanjian;

    public $tgl_akhir_perjanjian;

    public $potensi_harian;

    public $potensi_bulanan;

    public $merchant_id;

    public $document;

    public $ket_jukir;

    public $tgl_terbit_qr;

    public $jml_hari_kerja;

    public $waktu_kerja;

    public $hari_kerja_bulan;

    public $uji_petik = 0;

    public $potensi_bulanan_upl = 0;

    public $jukir_id;

    public $year;

    public $bulan;

    public $hari_libur = [];

    public $jukir_utama;

    public $dayList = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
    ];

    public $array_bln = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    // rules untuk validasi form
    protected function rules()
    {
        $rules = [
            'lokasi_id' => 'required',
            'kode_jukir' => 'required|min:7|unique:jukirs,kode_jukir',
            'nik_jukir' => [
                'required',
                'min:16',
                'numeric',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $hash = PdpMasker::hashIdentifier((string) $value);
                    $exists = Jukir::where('nik_hash', $hash)
                        ->orWhere('nik_jukir', (string) $value)
                        ->exists();
                    if ($exists) {
                        $fail('NIK Jukir sudah terdaftar.');
                    }
                },
            ],
            'nama_jukir' => 'required',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'kel_alamat' => 'required',
            'kec_alamat' => 'required',
            'kab_kota_alamat' => 'required',
            'telepon' => 'required|numeric',
            'agama' => 'required',
            'waktu_kerja' => 'required',
            'jenis_kelamin' => 'required',
            'no_perjanjian' => 'required',
            'tgl_perjanjian' => 'required|date|before_or_equal:today',
            'potensi_harian' => 'required|numeric|min:0',
            'potensi_bulanan' => 'required|numeric|min:0',
            'uji_petik' => 'nullable|integer|min:0',
            'potensi_bulanan_upl' => 'nullable|integer|min:0',
            'tgl_pkh_upl' => 'nullable|date',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2000',
            'document' => 'required|mimes:pdf|max:5000',
            'jml_hari_kerja' => 'required|numeric|min:1|max:7',
            'hari_kerja_bulan' => 'required|numeric|min:1|max:31',
        ];

        if ((int) $this->jml_hari_kerja > 0 && (int) $this->jml_hari_kerja < 7) {
            $rules['hari_libur'] = 'required|array|min:1';
        }

        return $rules;
    }

    // pesan error khusus
    protected $messages = [
        'lokasi_id.required' => 'Lokasi Parkir wajib dipilih',
        'document.mimes' => 'File document harus tipe PDF!',
        'hari_libur.required' => 'Hari libur wajib dipilih jika hari kerja kurang dari 7 hari.',
        'hari_libur.min' => 'Pilih minimal 1 hari libur.',
    ];

    // realtime validation form
    public function updated($field)
    {
        $this->validateOnly($field);
    }

    // tambah data jukir ke database
    public function addJukir()
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'user'], true), 403, 'Akses tidak diizinkan.');

        $this->validate();

        // setting tanggal akhir 6 bulan dari tgl perjanjian
        $this->tgl_akhir_perjanjian = Carbon::create($this->tgl_perjanjian)->addMonths(6);

        $this->setFotoJukir();

        $this->setDocumentJukir();

        $this->setYearAndMonth();

        $this->merchant_id = random_int(1, 1000);

        $jukir = Jukir::create([
            'kode_jukir' => $this->kode_jukir,
            'nik_jukir' => $this->nik_jukir,
            'nama_jukir' => $this->nama_jukir,
            'tempat_lahir' => $this->tempat_lahir,
            'tgl_lahir' => $this->tgl_lahir,
            'alamat' => $this->alamat,
            'kel_alamat' => $this->kel_alamat,
            'kec_alamat' => $this->kec_alamat,
            'kab_kota_alamat' => $this->kab_kota_alamat,
            'telepon' => $this->telepon,
            'agama' => $this->agama,
            'jenis_jukir' => 'Jukir Utama',
            'status' => 'Tunai',
            'jenis_kelamin' => $this->jenis_kelamin,
            'merchant_id' => $this->merchant_id,
            'no_perjanjian' => $this->no_perjanjian,
            'tgl_perjanjian' => $this->tgl_perjanjian,
            'tgl_akhir_perjanjian' => $this->tgl_akhir_perjanjian,
            'potensi_harian' => $this->potensi_harian,
            'potensi_bulanan' => $this->potensi_bulanan,
            'uji_petik' => ($this->uji_petik === '' || $this->uji_petik === null) ? 0 : (int) $this->uji_petik,
            'tgl_pkh_upl' => ($this->tgl_pkh_upl === '' || $this->tgl_pkh_upl === null) ? null : $this->tgl_pkh_upl,
            'potensi_bulanan_upl' => ($this->potensi_bulanan_upl === '' || $this->potensi_bulanan_upl === null) ? 0 : (int) $this->potensi_bulanan_upl,
            'foto' => $this->foto,
            'document' => $this->document,
            'lokasi_id' => $this->lokasi_id,
            'ket_jukir' => 'Pending',
            'jml_hari_kerja' => $this->jml_hari_kerja,
            'hari_kerja_bulan' => $this->hari_kerja_bulan,
            'waktu_kerja' => $this->waktu_kerja,
            'hari_libur' => ((int) $this->jml_hari_kerja < 7 && is_array($this->hari_libur)) ? json_encode(array_values($this->hari_libur)) : json_encode([]),
            'area_id' => Lokasi::find($this->lokasi_id)?->area_id,
        ]);

        // update is Jukir menjadi 1 di tabel lokasi
        $this->changeIsJukirLokasiBaru($this->lokasi_id);

        // Buat Summary Jukir
        $this->createSummaryJukir($jukir->id);

        $this->updateJukirsByArea($jukir->id);

        $this->dispatch('jukirAdded');

        $this->clearForm();

        $this->dispatch('jukir-added');
        $this->dispatch('notify', type: 'success', message: 'Data Jukir berhasil ditambahkan!');
        session()->flash('message', 'Data Jukir berhasil ditambahkan!');
    }

    private function setFotoJukir()
    {
        $this->foto = $this->foto->store('foto_jukir', 'public');
    }

    private function setDocumentJukir()
    {
        $this->document = $this->document->store('document_jukir', 'local');
    }

    private function setYearAndMonth()
    {
        $this->year = Carbon::parse($this->tgl_perjanjian)->format('Y');
        $this->bulan = Carbon::parse($this->tgl_perjanjian)->format('m');
    }

    // clear form
    public function clearForm()
    {
        $this->kode_jukir = '';
        $this->nik_jukir = '';
        $this->nama_jukir = '';
        $this->tempat_lahir = '';
        $this->tgl_lahir = '';
        $this->alamat = '';
        $this->kel_alamat = '';
        $this->kec_alamat = '';
        $this->telepon = '';
        $this->agama = '';
        $this->jenis_jukir = '';
        $this->lokasi_id = '';
        $this->merchant_id = '';
        $this->jenis_kelamin = '';
        $this->no_perjanjian = '';
        $this->tgl_perjanjian = '';
        $this->potensi_harian = '';
        $this->potensi_bulanan = '';
        $this->uji_petik = 0;
        $this->tgl_pkh_upl = null;
        $this->potensi_bulanan_upl = 0;
        $this->kab_kota_alamat = '';
        $this->jukir_id = '';
        $this->foto = '';
        $this->jml_hari_kerja = '';
        $this->hari_kerja_bulan = '';
        $this->hari_libur = [];
        $this->waktu_kerja = '';
        $this->areas = null;
    }

    public function render()
    {
        return view('livewire.jukir.create-jukir');
    }

    #[Computed]
    public function lokasis(): Collection
    {
        return Lokasi::select('id', 'titik_parkir', 'lokasi_parkir')
            ->orderBy('titik_parkir', 'asc')
            ->get();
    }

    public function mount(): void
    {
        $this->no_perjanjian = '550/'.sprintf('%04s', Jukir::count() + 1).'/UPTD.P/PK/'.$this->array_bln[date('n')].'/'.Carbon::now()->format('Y');
    }

    public function updatedJmlHariKerja($value)
    {
        if ((int) $value === 7) {
            $this->hari_libur = [];
        }

        if ($value > 0) {
            $this->hari_kerja_bulan = (int) $value * 4;
            if ($this->potensi_harian > 0) {
                $this->potensi_bulanan = $this->hari_kerja_bulan * $this->potensi_harian;
            }
            if ($this->uji_petik > 0) {
                $this->potensi_bulanan_upl = $this->hari_kerja_bulan * $this->uji_petik;
            }
        }
    }

    public function updatedHariKerjaBulan($value)
    {
        if (is_numeric($value) && $value > 0 && is_numeric($this->potensi_harian) && $this->potensi_harian > 0) {
            $this->potensi_bulanan = (int) $this->hari_kerja_bulan * (int) $this->potensi_harian;
        }
        if (is_numeric($value) && $value > 0 && is_numeric($this->uji_petik) && $this->uji_petik > 0) {
            $this->potensi_bulanan_upl = (int) $this->hari_kerja_bulan * (int) $this->uji_petik;
        }
    }

    public function updatedPotensiHarian($value)
    {
        if (is_numeric($value) && $value > 0 && is_numeric($this->hari_kerja_bulan) && $this->hari_kerja_bulan > 0) {
            $this->potensi_bulanan = (int) $this->hari_kerja_bulan * (int) $this->potensi_harian;
        }
    }

    public function updatedUjiPetik($value)
    {
        if ($value === '' || $value === null) {
            $this->uji_petik = 0;
            $this->potensi_bulanan_upl = 0;

            return;
        }

        if (is_numeric($value) && $value > 0 && is_numeric($this->hari_kerja_bulan) && $this->hari_kerja_bulan > 0) {
            $this->potensi_bulanan_upl = (int) $this->hari_kerja_bulan * (int) $this->uji_petik;
        }
    }

    public function changeIsJukirLokasiBaru($id)
    {
        $lokasi = Lokasi::find($id);

        if ($lokasi->is_jukir == 0) {
            $lokasi->update([
                'is_jukir' => 1,
            ]);
        }
    }

    public function CreateSummaryJukir($id)
    {
        SummaryJukir::create([
            'jukir_id' => $id,
            'tunai' => 0,
            'non_tunai' => 0,
            'jml_transaksi' => 0,
            'total' => 0,
            'tahun' => $this->year,
        ]);

        SummaryJukirMonth::create([
            'jukir_id' => $id,
            'bulan' => $this->bulan,
            'tahun' => $this->year,
            'potensi' => $this->potensi_bulanan,
            'jml_trx' => 0,
            'tunai' => 0,
            'non_tunai' => 0,
            'total' => 0,
        ]);
    }

    public function updateJukirsByArea($id)
    {
        $jukir = Jukir::find($id);

        if ($jukir && $jukir->lokasi && $jukir->lokasi->area) {
            $area = $jukir->lokasi->area->Kecamatan;
            SummaryArea::where('area', $area)
                ->where('tahun', $this->year)
                ->increment('jukirs');
        }

        UpdateSummaryArea::dispatch($this->year, $this->bulan);
        UpdateSummaryJukirTitikTahun::dispatch($this->year);
        UpdateSummaryKategori::dispatch($this->bulan, $this->year);
    }
}
