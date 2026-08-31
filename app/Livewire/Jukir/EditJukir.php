<?php

namespace App\Livewire\Jukir;

use App\Models\HistoriMerchant;
use App\Models\Jukir;
use App\Models\Lokasi;
use App\Models\Merchant;
use App\Models\SummaryArea;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditJukir extends Component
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

    public $kab_kota_alamat;

    public $telepon;

    public $agama;

    public $jenis_jukir;

    public $foto;

    public $lokasi_id;

    public $status;

    public $merchant_id;

    public $jenis_kelamin;

    public $no_perjanjian;

    public $tgl_perjanjian;

    public $tgl_akhir_perjanjian;

    public $tgl_terbit_qr;

    public $ket_jukir;

    public $document;

    public $waktu_kerja;

    public $jukir;

    public $jukirId;

    public $lokasi_id_lama;

    public $area_id;

    public $foto_asli;

    public $tgl_nonactive;

    public $year;

    public $bulan;

    public $lokasis = [];

    public $merchants = [];

    public $migrasi_qr;

    public $merchants_baru;

    public $merchant_baru;

    public $tgl_migrasi_qr;

    public $merchant_lama = null;

    public $is_migration;

    public $old_merchant_id;

    public $to_active;

    public $old_ket_jukir;

    public function render()
    {
        return view('livewire.jukir.edit-jukir');
    }

    protected $listeners = [
        'getJukir' => 'showJukir',
    ];

    public function updated($field)
    {
        $this->validateOnly($field);
    }

    protected function rules()
    {
        return [
            'lokasi_id' => 'required',
            'kode_jukir' => 'required|min:7',
            'nik_jukir' => 'required|min:16|numeric',
            'nama_jukir' => 'required',
            'tempat_lahir' => 'required',
            'tgl_lahir' => 'required|date',
            'alamat' => 'required',
            'kel_alamat' => 'required',
            'kec_alamat' => 'required',
            'kab_kota_alamat' => 'required',
            'telepon' => 'required|numeric',
            'agama' => 'required',
            'jenis_jukir' => 'required',
            'jenis_kelamin' => 'required',
            'no_perjanjian' => 'required',
            'ket_jukir' => 'required',
            'tgl_perjanjian' => 'required|date',
            'status' => 'required',
            'waktu_kerja' => 'required',
            'tgl_nonactive' => 'required_if:ket_jukir,Non Active',
        ];

    }

    // pesan error khusus
    protected $messages = [
        'lokasi_id.required' => 'Lokasi Parkir wajib dipilih',
        'merchant_id.unique' => 'Merchant sudah dipakai oleh jukir lain',
    ];

    public function showJukir($jukir)
    {
        if ($jukir['merchant_id'] <= 1000) {
            $this->merchant_id = 0;
        } else {
            $this->merchant_id = $jukir['merchant_id'];
        }

        $this->lokasi_id = $jukir['lokasi_id'];
        $this->kode_jukir = $jukir['kode_jukir'];
        $this->nik_jukir = $jukir['nik_jukir'];
        $this->nama_jukir = $jukir['nama_jukir'];
        $this->tempat_lahir = $jukir['tempat_lahir'];
        $this->tgl_lahir = $jukir['tgl_lahir'];
        $this->alamat = $jukir['alamat'];
        $this->kel_alamat = $jukir['kel_alamat'];
        $this->kec_alamat = $jukir['kec_alamat'];
        $this->kab_kota_alamat = $jukir['kab_kota_alamat'];
        $this->telepon = $jukir['telepon'];
        $this->agama = $jukir['agama'];
        $this->jenis_jukir = $jukir['jenis_jukir'];
        $this->status = $jukir['status'];
        $this->jenis_kelamin = $jukir['jenis_kelamin'];
        $this->no_perjanjian = $jukir['no_perjanjian'];
        $this->tgl_perjanjian = $jukir['tgl_perjanjian'];
        $this->foto_asli = $jukir['foto'];
        $this->document = $jukir['document'];
        $this->jukirId = $jukir['id'];
        $this->lokasi_id_lama = $jukir['lokasi_id'];
        $this->tgl_terbit_qr = $jukir['tgl_terbit_qr'];
        $this->waktu_kerja = $jukir['waktu_kerja'];
        $this->ket_jukir = $jukir['ket_jukir'];
        $this->old_ket_jukir = $jukir['ket_jukir'];
        $this->tgl_nonactive = $jukir['tgl_nonactive'];

        $this->is_migration = $jukir['is_migration'];
        $this->migrasi_qr = $jukir['is_migration'];
        if ($this->migrasi_qr == true) {
            $histori = HistoriMerchant::where('jukir_id', $this->jukirId)->first();

            $this->merchant_baru = $histori->new_merchant_id;
            $this->merchant_lama = $histori->old_merchant_id;
            $this->tgl_migrasi_qr = $histori->tanggal_perubahan;
            // dd($this->merchant_lama);
        }
        // $this->areas = Area::select('*')->where('Kecamatan', $this->selectedKecamatan)->get();
    }

    public function updatedFoto()
    {
        $this->validate([
            'foto' => 'image|mimes:jpg,jpeg,png|max:2000', // 2MB Max
        ]);
    }

    public function updatedDocument()
    {
        $this->validate([
            'document' => 'mimes:pdf|max:5000', // 2MB Max
        ]);
    }

    public function editJukir()
    {
        $this->validate();

        $this->year = Carbon::parse($this->tgl_perjanjian)->format('Y');
        $this->bulan = Carbon::parse($this->tgl_perjanjian)->format('m');

        // setting tanggal akhir 6 bulan dari tgl perjanjian
        $this->tgl_akhir_perjanjian = Carbon::create($this->tgl_perjanjian)->addMonths(6);

        // update is_jukir di lokasi lama
        $this->changeIsJukirLokasiLama($this->lokasi_id_lama);

        if ($this->jukirId) {
            $jukir = Jukir::find($this->jukirId);

            // setting nama file foto jukir
            if ($this->foto == $jukir->foto || $this->foto == null) {
                $file_foto = $jukir->foto;
            } else {
                $nama_foto = $this->nama_jukir.'_'.$this->kode_jukir.'.'.$this->foto->extension();
                $file_foto = $this->foto->storeAs('foto_jukir', $nama_foto, 'public');
            }

            // setting nama file document jukir
            if ($this->document == $jukir->document) {
                $file_document = $jukir->document;
            } else {
                $nama_document = $this->nama_jukir.'_'.$this->kode_jukir.'.'.$this->document->extension();
                $file_document = $this->document->storeAs('document_jukir', $nama_document, 'public');
            }

            if ($this->status == 'Non-Tunai' && $this->merchant_id < 1000) {
                $this->status = $jukir->status;
                $this->merchant_id = $jukir->merchant_id;
                $this->tgl_terbit_qr = $jukir->tgl_terbit_qr;
            } elseif ($this->status == 'Non-Tunai' && $this->tgl_terbit_qr == null) {
                $this->status = $jukir->status;
                $this->merchant_id = $jukir->merchant_id;
                $this->tgl_terbit_qr = $jukir->tgl_terbit_qr;
            }

            if ($this->lokasi_id != $this->lokasi_id_lama) {
                $this->area_id = Lokasi::find($this->lokasi_id)->value('area_id');
                // update summary Area
                $this->updateCountJukirsByArea();
            } else {
                $this->area_id = $jukir->area_id;
            }

            // update summary Jukir
            if ($jukir->tgl_perjanjian != $this->tgl_perjanjian) {
                $this->updateTahunJukir($this->jukirId);
            }

            // //update potensi month
            // if($jukir->potensi_harian != $this->potensi_harian || $jukir->uji_petik != $this->uji_petik){
            //     $this->updatePotensiJukirMonth($this->jukirId);
            // }

            if ($this->migrasi_qr == true) {
                $this->old_merchant_id = $this->merchant_lama;
                $this->merchant_id = $this->merchant_baru;
                $this->is_migration = $this->migrasi_qr;
                $this->updateHistoriMerchant();
            } else {
                $this->old_merchant_id = null;
                HistoriMerchant::where('jukir_id', $this->jukirId)->delete();
            }

            $this->tgl_nonactive = ($this->ket_jukir == 'Active') ? null : $this->tgl_nonactive;

            $jukir->update([
                'lokasi_id' => $this->lokasi_id,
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
                'jenis_jukir' => $this->jenis_jukir,
                'jenis_kelamin' => $this->jenis_kelamin,
                'no_perjanjian' => $this->no_perjanjian,
                'tgl_perjanjian' => $this->tgl_perjanjian,
                'tgl_akhir_perjanjian' => $this->tgl_akhir_perjanjian,
                'merchant_id' => $this->merchant_id,
                'status' => $this->status,
                'foto' => $file_foto,
                'document' => $file_document,
                'tgl_terbit_qr' => $this->tgl_terbit_qr,
                'waktu_kerja' => $this->waktu_kerja,
                'ket_jukir' => $this->ket_jukir,
                'area_id' => $this->area_id,
                'tgl_nonactive' => $this->tgl_nonactive,
                'old_merchant_id' => $this->old_merchant_id,
                'is_migration' => $this->migrasi_qr,
            ]);

            // update is_Jukir di lokasi baru menjadi 1 di tabel lokasi
            $this->changeIsJukirLokasiBaru($this->lokasi_id);

            // update status lokasi di
            $this->updateStatusLokasi($this->lokasi_id);

            // Update Jumlah Jukir di Summary Area
            if ($this->ket_jukir != $this->old_ket_jukir) {
                $this->updateJukirsByArea($jukir->id);
            }

            $this->dispatch('jukirEdited');

            $this->clearForm();

            $this->dispatch('jukir-edited');
        }
    }

    public function mount()
    {
        $this->lokasis = Lokasi::orderBy('titik_parkir', 'asc')->get();
        $this->merchants = Merchant::orderBy('merchant_name')->get();
    }

    public function updateHistoriMerchant()
    {
        HistoriMerchant::updateOrCreate(
            [
                'jukir_id' => $this->jukirId,
            ],
            [
                'old_merchant_id' => $this->merchant_lama,
                'new_merchant_id' => $this->merchant_id,
                'tanggal_perubahan' => Carbon::parse($this->tgl_migrasi_qr)->format('Y-m-d H:i:s'),
            ]
        );
    }

    public function updatedMigrasiQr($value)
    {
        if ($value) {
            if ($this->is_migration) {
                $histori = HistoriMerchant::where('jukir_id', $this->jukirId)->first();
                $this->merchant_baru = $histori->new_merchant_id;
                $this->merchant_lama = $histori->old_merchant_id;
                $this->tgl_migrasi_qr = $histori->tanggal_perubahan;
            } else {
                $this->merchant_lama = $this->merchant_id;
                $this->merchant_baru = '';
                $this->tgl_migrasi_qr = '';
            }
        } else {
            $this->merchant_lama = '';
            $this->merchant_baru = '';
            $this->tgl_migrasi_qr = '';

        }
    }

    public function updateJukirsByArea($id)
    {
        $jukir = Jukir::find($id);

        $area_id = $jukir->lokasi->area->id;

        $summaryArea = SummaryArea::where('area_id', $area_id)
            ->where('tahun', date('Y'));

        if ($this->to_active) {
            $summaryArea->increment('jukirs');
        } else {
            $summaryArea->decrement('jukirs');
        }
    }

    public function updatedKetJukir($value)
    {
        if ($value == 'Active') {
            $this->to_active = true;
        } elseif ($value == 'Non Active') {
            $this->to_active = false;
        }
    }

    // clear form
    public function clearForm()
    {
        $this->jukirId = '';
        $this->kode_jukir = '';
        $this->nik_jukir = '';
        $this->nama_jukir = '';
        $this->tempat_lahir = '';
        $this->tgl_lahir = '';
        $this->alamat = '';
        $this->kel_alamat = '';
        $this->kec_alamat = '';
        $this->kab_kota_alamat = '';
        $this->telepon = '';
        $this->agama = '';
        $this->jenis_jukir = '';
        $this->lokasi_id = '';
        $this->merchant_id = '';
        $this->jenis_kelamin = '';
        $this->no_perjanjian = '';
        $this->tgl_perjanjian = '';
        $this->foto = '';
        $this->waktu_kerja = '';
        $this->ket_jukir = '';
        $this->areas = null;
        $this->tgl_nonactive = '';
        $this->old_ket_jukir = '';
        $this->to_active = '';
        $this->merchant_baru = '';
        $this->merchant_lama = '';
        $this->tgl_migrasi_qr = '';
        $this->is_migration = '';
    }

    public function changeIsJukirLokasiLama($id)
    {
        $lokasi_lama = Lokasi::find($id);

        if ($lokasi_lama->jukir()->count() == 1 && $lokasi_lama->is_jukir == 1) {
            $lokasi_lama->update([
                'is_jukir' => 0,
            ]);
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

    public function updateStatusLokasi($id)
    {
        $lokasi = Lokasi::find($id);
        if ($lokasi) {
            if ($this->status == 'Non-Tunai' && $lokasi->status == 'Tunai') {
                $lokasi->update([
                    'status' => $this->status,
                ]);
            }
        }
    }

    public function updateCountJukirsByArea()
    {
        $lokasi = Lokasi::selectRaw('COUNT(jukirs.id) as jukir, lokasis.area_id')
            ->join('jukirs', 'lokasis.id', 'jukirs.lokasi_id')
            ->where(DB::raw('date_format(jukirs.tgl_perjanjian, "%Y")'), '<=', $this->year)
            ->groupBy('lokasis.area_id')
            ->get();

        foreach ($lokasi as $data) {
            SummaryArea::where('area_id', $data->area_id)->where('Tahun', $this->year)
                ->update([
                    'jukirs' => $data->jukir,
                ]);
        }
    }

    public function updateTahunJukir($id)
    {
        SummaryJukir::where('jukir_id', $id)->update([
            'tahun' => $this->year,
        ]);
    }

    public function updatePotensiJukirMonth($id)
    {
        $now_month = Carbon::now()->format('m');
        $now_year = Carbon::now()->format('Y');

        $potensi = $this->potensi_bulanan;

        if ($this->potensi_bulanan_upl > 0 && $this->tgl_pkh_upl != null) {
            $potensi = $this->potensi_bulanan_upl;
        }

        SummaryJukirMonth::where('jukir_id', $id)->where('bulan', $now_month)
            ->where('tahun', $now_year)->update([
                'potensi' => $potensi,
            ]);
    }
}
