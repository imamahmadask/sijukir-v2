<?php

namespace App\Livewire\NonTunai;

use App\Imports\importTransNonTunai;
use App\Jobs\UpdatePotensiJukirPerMonth;
use App\Jobs\UpdateSummaryArea;
use App\Jobs\UpdateSummaryDay;
use App\Jobs\UpdateSummaryKorlap;
use App\Jobs\UpdateSummaryMonth;
use App\Jobs\UpdateTarget;
use App\Models\Area;
use App\Models\HistoriJukir;
use App\Models\Jukir;
use App\Models\KurangSetor;
use App\Models\ParkirBerlangganan;
use App\Models\SummaryArea;
use App\Models\SummaryAreaMonth;
use App\Models\SummaryDay;
use App\Models\SummaryJukir;
use App\Models\SummaryJukirMonth;
use App\Models\SummaryMonth;
use App\Models\Target;
use App\Models\TransaksiTunai;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class CreateNonTunai extends Component
{
    use WithFileUploads;

    public $file_non_tunai;

    public $filename;

    public $tahun;

    public $bulan;

    public $show_non_tunai;

    public $total_nontunai;

    public $vendor;

    public $jukir_id;

    public function render()
    {
        $latestFile = TransNonTunai::selectRaw('id, filename, created_at as date')
            ->orderBy('date', 'desc')
            ->first();

        return view('livewire.non-tunai.create-non-tunai', [
            'latestFile' => $latestFile,
        ]);
    }

    protected $rules = [
        'file_non_tunai' => 'required|file|extensions:xls,xlsx,csv,txt|max:20000',
    ];

    // pesan error khusus
    protected $messages = [
        'file_non_tunai.required' => 'File Wajib diisi',
        'file_non_tunai.extensions' => 'File harus dalam format xls, xlsx, csv, atau txt',
    ];

    public function addTransNonTunai()
    {
        Log::info('CreateNonTunai::addTransNonTunai called', [
            'file_non_tunai' => $this->file_non_tunai,
        ]);

        try {
            $this->validate();

            $filename = $this->file_non_tunai->getClientOriginalName();

            Excel::import(new importTransNonTunai($filename), $this->file_non_tunai);

            $vendor = TransNonTunai::select('info')->where('filename', $filename)->value('info');

            $this->tahun = TransNonTunai::select('tahun')->where('filename', $filename)->value('tahun');
            $this->bulan = TransNonTunai::select('bulan')->where('filename', $filename)->value('bulan');

            $this->reset('file_non_tunai');
            $this->resetValidation();

            // queue update summary
            if ($this->tahun && $this->bulan) {
                UpdateSummaryArea::dispatch($this->tahun, $this->bulan);
                UpdateSummaryMonth::dispatch($this->tahun, $this->bulan);
                UpdateSummaryDay::dispatch($this->tahun, $this->bulan);
                UpdateTarget::dispatch($this->tahun);
                if ($vendor) {
                    UpdatePotensiJukirPerMonth::dispatch($vendor, $this->bulan, $this->tahun);
                }
                UpdateSummaryKorlap::dispatch($this->bulan, $this->tahun);
            }

            // Trigger real-time update on parent page without full reload
            $this->dispatch('transaksi-non-tunai-updated');

            // Close modal and show toast notification
            $this->dispatch('close-modal');
            $this->dispatch('toast', [
                'type' => 'success',
                'title' => 'Injeksi Berhasil!',
                'message' => 'Data Transaksi Non-Tunai Berhasil Diinject & Disinkronkan.',
            ]);
        } catch (ValidationException $e) {
            $this->dispatch('import-error');
            throw $e;
        } catch (\Throwable $e) {
            Log::error('CreateNonTunai import error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            $this->dispatch('import-error');
            $this->dispatch('toast', [
                'type' => 'error',
                'title' => 'Gagal Menginjeksi Data!',
                'message' => 'Terjadi kesalahan saat memproses berkas: '.$e->getMessage(),
            ]);
        }
    }

    public function resetFile(): void
    {
        $this->reset('file_non_tunai');
        $this->resetValidation();
    }

    public function mount() {}

    public function updateSummaryArea()
    {
        $areas = Area::all();

        $awal = Carbon::parse('2021-01')->startOfMonth();
        $akhir = Carbon::parse($this->tahun.'-'.$this->bulan)->endOfMonth();

        foreach ($areas as $data) {
            $potensi = Jukir::where('area_id', $data->id)
                ->whereBetween('tgl_perjanjian', [$awal, $akhir])
                ->where('ket_jukir', '!=', 'Non Active')
                ->sum(DB::raw('IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)'));

            $nontunai = TransNonTunai::where('area_id', $data->id)->where('bulan', $this->bulan)
                ->where('tahun', $this->tahun)
                ->where('status', 'SUCCEED')
                ->sum('total_nilai');

            $jml_trx = TransNonTunai::where('area_id', $data->id)->where('bulan', $this->bulan)
                ->where('tahun', $this->tahun)
                ->where('status', 'SUCCEED')
                ->count('total_nilai');

            // $tunai = SummaryAreaMonth::where('area_id', $data->id)->where('bulan', $this->bulan)->where('tahun', $this->tahun)->value('tunai');
            $tunai = TransaksiTunai::whereYear('tgl_transaksi', $this->tahun)
                ->whereMonth('tgl_transaksi', $this->bulan)
                ->where('area_id', $data->id)
                ->sum('jumlah_transaksi');

            SummaryAreaMonth::updateOrCreate(
                ['area_id' => $data->id, 'bulan' => $this->bulan, 'tahun' => $this->tahun],
                [
                    'potensi' => $potensi,
                    'tunai' => $tunai,
                    'jml_trx' => $jml_trx,
                    'non_tunai' => $nontunai,
                    'total' => ($tunai + $nontunai),
                    'kurang_setor' => $nontunai - $potensi,
                ]
            );

            SummaryArea::updateOrCreate(['area_id' => $data->id, 'tahun' => $this->tahun], [
                'area' => $data->Kecamatan,
                'potensi' => Jukir::where('area_id', $data->id)
                    ->whereYear('tgl_perjanjian', '<=', $this->tahun)
                    ->where('ket_jukir', '!=', 'Non Active')
                    ->sum(DB::raw('IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan)')),
                'jml_trx' => SummaryAreaMonth::where('area_id', $data->id)->where('tahun', $this->tahun)->sum('jml_trx'),
                'non_tunai' => SummaryAreaMonth::where('area_id', $data->id)->where('tahun', $this->tahun)->sum('non_tunai'),
                'total' => SummaryAreaMonth::where('area_id', $data->id)->where('tahun', $this->tahun)->sum('non_tunai') +
                            SummaryAreaMonth::where('area_id', $data->id)->where('tahun', $this->tahun)->sum('tunai'),
                'jukirs' => Jukir::join('lokasis', 'lokasis.id', 'jukirs.lokasi_id')
                    ->where('lokasis.area_id', $data->id)
                    ->whereYear('jukirs.tgl_perjanjian', '<=', $this->tahun)
                    ->where('jukirs.ket_jukir', '!=', 'Non Active')
                    ->count('jukirs.id'),
            ]);
        }
    }

    public function updateSummaryMonth()
    {
        $nontunai = DB::table('trans_non_tunai')->selectRaw('bulan, tahun,
                    sum(total_nilai) as nontunai, count(total_nilai) as jml_trx, max(tgl_transaksi) as createdAt')
            ->where('bulan', $this->bulan)
            ->where('tahun', $this->tahun)
            ->where('status', 'SUCCEED')
            ->groupBy('bulan', 'tahun')
            ->orderBy('createdAt', 'ASC')->first();

        $tunai = TransaksiTunai::whereYear('tgl_transaksi', $this->tahun)
            ->whereMonth('tgl_transaksi', $this->bulan)
            ->sum('jumlah_transaksi');

        $berlangganan = ParkirBerlangganan::whereMonth('tgl_dikeluarkan', $this->bulan)
            ->whereYear('tgl_dikeluarkan', $this->tahun)
            ->sum('jumlah');

        SummaryMonth::updateOrCreate(
            ['bulan' => $this->bulan, 'tahun' => $this->tahun],
            [
                'tunai' => $tunai,
                'jml_trx' => $nontunai->jml_trx,
                'non_tunai' => $nontunai->nontunai,
                'berlangganan' => $berlangganan,
                'total' => $tunai + $berlangganan + $nontunai->nontunai,
                'max_createdAt' => $nontunai->createdAt,
            ]
        );
    }

    public function updateTarget()
    {
        $pencapaian = SummaryMonth::where('tahun', $this->tahun)->sum('total');

        $target = Target::where('tahun', $this->tahun)->first();
        if ($target) {
            $sebelum = $target->penangguhan_year_before ?? 0;
            $setelah = $target->penangguhan_year_after ?? 0;
            $targetVal = $target->target ?: 1;

            $pencapaianAdjusted = ($pencapaian + $sebelum) - $setelah;
            $selisih = $pencapaianAdjusted - $target->target;
            $persentase = ($pencapaianAdjusted / $targetVal) * 100;

            $target->update([
                'pencapaian' => $pencapaian,
                'selisih' => $selisih,
                'persentase' => round($persentase, 2),
            ]);
        }
    }

    public function updateSummaryJukirMonth($vendor)
    {
        $this->vendor = $vendor;

        $jukirs = Jukir::selectRaw('id, merchant_id, IF(potensi_bulanan_upl > 0, potensi_bulanan_upl, potensi_bulanan) as potensi')
            ->withWhereHas('merchant', function ($query) {
                $query->where('vendor', $this->vendor);
            })
            ->where('status', 'non-tunai')
            ->where('ket_jukir', '!=', 'Non Active')
            ->get();

        foreach ($jukirs as $jukir) {
            $this->jukir_id = $jukir->id;

            $summary_bulan = SummaryJukirMonth::whereHas('jukir', function ($q) {
                $q->where('id', $this->jukir_id);
            })->where('bulan', $this->bulan)->where('tahun', $this->tahun)->first();

            $non_tunai = TransNonTunai::selectRaw('SUM(total_nilai) as total, COUNT(total_nilai) as jumlah')
                ->where('merchant_id', $jukir->merchant_id)
                ->where('bulan', $this->bulan)
                ->where('tahun', $this->tahun)
                ->where('status', 'SUCCEED')
                ->first();

            $total_non_tunai = $non_tunai->total ?? 0;
            $jumlah_non_tunai = $non_tunai->jumlah ?? 0;

            $tunai = TransaksiTunai::where('jukir_id', $this->jukir_id)
                ->whereYear('tgl_transaksi', $this->tahun)
                ->whereMonth('tgl_transaksi', $this->bulan)
                ->sum('jumlah_transaksi');

            $summaryData = [
                'jukir_id' => $this->jukir_id,
                'bulan' => $this->bulan,
                'tahun' => $this->tahun,
                'potensi' => $jukir->potensi,
                'jml_trx' => $jumlah_non_tunai,
                'tunai' => $tunai,
                'non_tunai' => $total_non_tunai,
                'total' => $tunai + $total_non_tunai,
                'kurang_setor' => $total_non_tunai - $jukir->potensi,
            ];

            if ($summary_bulan) {
                $summary_bulan->update($summaryData);
            } else {
                SummaryJukirMonth::create($summaryData);
            }
        }
    }

    public function updateSummaryDay()
    {
        $transactions = DB::table('trans_non_tunai')
            ->selectRaw('DATE(tgl_transaksi) as Tanggal, count(total_nilai) as Jumlah_Transaksi, sum(total_nilai) as Total_Nilai, COUNT(DISTINCT(merchant_name)) as Jumlah_Jukir')
            ->where('tahun', $this->tahun)
            ->where('bulan', $this->bulan)
            ->where('status', 'SUCCEED')
            ->groupBy('Tanggal')
            ->get();

        foreach ($transactions as $transaction) {
            $summary = SummaryDay::firstOrCreate([
                'tanggal' => $transaction->Tanggal,
            ]);

            $summary->jml_transaksi = $transaction->Jumlah_Transaksi;
            $summary->jml_jukir = $transaction->Jumlah_Jukir;
            $summary->total = $transaction->Total_Nilai;
            $summary->average_trx = $summary->total / $summary->jml_transaksi;

            $summary->save();
        }
    }

    public function updateSummaryJukirPerYear($tahun, $jukirId)
    {
        // Update summary jukir per year
        $summaryAll = SummaryJukirMonth::selectRaw('SUM(tunai) as tunai, SUM(non_tunai) as non_tunai, SUM(jml_trx) as jml_trx, SUM(potensi) as potensi, SUM(kurang_setor) as kurang_setor')
            ->where('jukir_id', $jukirId)->where('tahun', $tahun)
            ->first();

        $potensi = $summaryAll->potensi ?? 0;
        $non_tunai = $summaryAll->non_tunai ?? 0;
        $bayarKurangSetor = $this->getBayarKurangSetor($jukirId, $tahun) ?? 0;
        $setoranHarian = $non_tunai - $bayarKurangSetor;
        $kompensasi = $this->getKompensasi($jukirId, $tahun) ?? 0;
        $kurang_setor = $non_tunai - $potensi + $kompensasi;
        $persentaseSetoran = ($potensi > 0) ? ($non_tunai / $potensi) * 100 : 0;

        SummaryJukir::updateOrCreate(
            [
                'jukir_id' => $jukirId,
                'tahun' => $tahun,
            ],
            [
                'potensi' => $potensi,
                'tunai' => $summaryAll->tunai ?? 0,
                'non_tunai' => $non_tunai,
                'setoran_harian' => $setoranHarian,
                'bayar_kurang_setor' => $bayarKurangSetor,
                'kompensasi' => $kompensasi,
                'jml_transaksi' => $summaryAll->jml_trx ?? 0,
                'total' => $non_tunai,
                'kurang_setor' => $kurang_setor,
                'persentase' => $persentaseSetoran,
            ]
        );
    }

    private function getBayarKurangSetor($jukirId, $tahun)
    {
        return KurangSetor::where('jukir_id', $jukirId)
            ->where('tahun', $tahun)
            ->sum('jumlah');
    }

    private function getKompensasi($jukirId, $tahun)
    {
        return HistoriJukir::where('jukir_id', $jukirId)
            ->where('tahun_libur', $tahun)
            ->sum('kompensasi');
    }
}
