<?php

namespace App\Livewire\Klarifikasi;

use App\Helpers\TerbilangHelper;
use App\Models\Jukir;
use App\Models\SuratPeringatan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class CreatePeringatan extends Component
{
    public $tipe = 'SP 1';

    public $selectedJukir = '';

    public $searchJukir = '';

    public $filterEligibleOnly = true;

    public $tanggal_sp;

    public $no_sp;

    public $periode;

    public $kurang_setor = 0;

    // Khusus SP 2
    public $no_sp1 = '';

    public $tanggal_sp1 = '';

    public $has_found_sp1 = false;

    // Khusus Surat Pemberhentian
    public $no_sp2 = '';

    public $tanggal_sp2 = '';

    public $has_found_sp2 = false;

    // Konfirmasi override jika riwayat SP sebelumnya milik jukir lama (pergantian jukir)
    public $konfirmasiJukirBaru = false;

    protected function rules(): array
    {
        return [
            'tipe' => 'required|in:SP 1,SP 2,Surat Kurang Setor,Surat Panggilan,Surat Pemberhentian',
            'selectedJukir' => 'required|exists:jukirs,id',
            'tanggal_sp' => 'required|date',
            'no_sp' => 'required|string|max:100',
            'periode' => 'required|string|max:100',
            'kurang_setor' => 'required|numeric|min:0',
            'no_sp1' => $this->tipe === 'SP 2' ? 'required|string|max:100' : 'nullable',
            'tanggal_sp1' => $this->tipe === 'SP 2' ? 'required|date' : 'nullable',
            'no_sp2' => $this->tipe === 'Surat Pemberhentian' ? 'required|string|max:100' : 'nullable',
            'tanggal_sp2' => $this->tipe === 'Surat Pemberhentian' ? 'required|date' : 'nullable',
        ];
    }

    protected $messages = [
        'tipe.required' => 'Pilih tipe surat peringatan.',
        'selectedJukir.required' => 'Pilih juru parkir terlebih dahulu.',
        'selectedJukir.exists' => 'Data juru parkir tidak valid.',
        'tanggal_sp.required' => 'Tanggal surat harus diisi.',
        'tanggal_sp.date' => 'Format tanggal surat tidak valid.',
        'no_sp.required' => 'Nomor surat harus diisi.',
        'periode.required' => 'Periode kurang setor harus diisi.',
        'kurang_setor.required' => 'Nominal kurang setor harus diisi.',
        'kurang_setor.numeric' => 'Nominal kurang setor harus berupa angka.',
        'kurang_setor.min' => 'Nominal kurang setor tidak boleh minus.',
        'no_sp1.required' => 'Nomor SP 1 harus diisi untuk penerbitan SP 2.',
        'tanggal_sp1.required' => 'Tanggal SP 1 harus diisi untuk penerbitan SP 2.',
        'no_sp2.required' => 'Nomor SP 2 harus diisi untuk penerbitan Surat Pemberhentian.',
        'tanggal_sp2.required' => 'Tanggal SP 2 harus diisi untuk penerbitan Surat Pemberhentian.',
    ];

    public function updated($field): void
    {
        $this->validateOnly($field);
    }

    public function mount($initialTipe = 'SP 1', $initialJukirId = ''): void
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Admin dan User.');
        }

        $this->tanggal_sp = date('Y-m-d');
        $this->updateDefaultPeriode();
        $this->presetPeringatan($initialTipe ?: 'SP 1', $initialJukirId ?: '');
    }

    #[On('presetPeringatan')]
    public function presetPeringatan($tipe = 'SP 1', $jukirId = ''): void
    {
        $this->tipe = $tipe ?: 'SP 1';
        $this->searchJukir = '';
        $this->konfirmasiJukirBaru = false;
        $this->selectedJukir = $jukirId ? (string) $jukirId : '';
        $this->no_sp = $this->generateNoSurat();
        $this->updatedSelectedJukir($this->selectedJukir);
    }

    /**
     * Pilih jukir untuk direview riwayat peringatannya (kasus pergantian jukir pada profil lama)
     */
    #[On('selectForReview')]
    public function selectForReview($jukirId, $targetTipe = null): void
    {
        if (! empty($targetTipe)) {
            $this->tipe = $targetTipe;
            $this->no_sp = $this->generateNoSurat();
        }
        $this->filterEligibleOnly = false;
        $this->konfirmasiJukirBaru = false;
        $this->selectedJukir = (string) $jukirId;
        $this->updatedSelectedJukir($this->selectedJukir);
    }

    /**
     * Cek kelayakan juru parkir berdasarkan aturan tahapan surat & batas waktu minimal 14 hari:
     * 1. SP 1: hanya untuk jukir yang belum pernah mendapatkan SP 1, SP 2, Surat Panggilan, & Surat Pemberhentian
     * 2. SP 2: hanya untuk jukir yang sudah mendapatkan SP 1, belum pernah SP 2, minimal jeda 14 hari setelah SP 1
     * 3. Surat Panggilan: hanya untuk jukir yang sudah mendapatkan SP 2, belum pernah Panggilan, minimal jeda 14 hari setelah SP 2
     * 4. Surat Pemberhentian: hanya untuk jukir yang sudah mendapatkan Surat Panggilan, belum pernah Pemberhentian, minimal jeda 14 hari setelah Surat Panggilan, dan memerlukan rujukan SP 2
     */
    public function checkEligibility($jukirId, $tipe): array
    {
        if (empty($jukirId)) {
            return [
                'eligible' => true,
                'needsReview' => false,
                'message' => '',
                'riwayat' => [],
                'statusPemberhentian' => null,
            ];
        }

        $sp1 = SuratPeringatan::where('jukir_id', $jukirId)->where('tipe', 'SP 1')->orderBy('tanggal_sp', 'desc')->orderBy('id', 'desc')->first();
        $sp2 = SuratPeringatan::where('jukir_id', $jukirId)->where('tipe', 'SP 2')->orderBy('tanggal_sp', 'desc')->orderBy('id', 'desc')->first();
        $panggilan = SuratPeringatan::where('jukir_id', $jukirId)->where('tipe', 'Surat Panggilan')->orderBy('tanggal_sp', 'desc')->orderBy('id', 'desc')->first();
        $pemberhentian = SuratPeringatan::where('jukir_id', $jukirId)->where('tipe', 'Surat Pemberhentian')->orderBy('tanggal_sp', 'desc')->orderBy('id', 'desc')->first();

        $tglSuratBaru = ! empty($this->tanggal_sp) ? Carbon::parse($this->tanggal_sp)->startOfDay() : Carbon::now()->startOfDay();

        $allSps = SuratPeringatan::where('jukir_id', $jukirId)
            ->orderBy('tanggal_sp', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $riwayat = [];
        foreach ($allSps as $itemSp) {
            $tgl = $itemSp->tanggal_sp ? Carbon::parse($itemSp->tanggal_sp)->format('d/m/Y') : '-';
            $riwayat[] = "{$itemSp->tipe} (No: {$itemSp->no_sp}, Tgl: {$tgl})";
        }

        // Cek status batas waktu pemberhentian (14 hari setelah Surat Panggilan)
        $statusPemberhentian = null;
        if ($pemberhentian && (! $sp1 || $pemberhentian->id > $sp1->id)) {
            $tglPb = $pemberhentian->tanggal_sp ? Carbon::parse($pemberhentian->tanggal_sp)->format('d/m/Y') : '-';
            $statusPemberhentian = [
                'status' => 'sudah_pemberhentian',
                'message' => "⛔ Juru parkir ini TELAH DIBERHENTIKAN dengan Surat Pemberhentian No: {$pemberhentian->no_sp} pada tanggal {$tglPb}.",
                'hari' => 0,
            ];
        } elseif ($panggilan && $panggilan->tanggal_sp && (! $sp1 || $panggilan->id > $sp1->id)) {
            $panggilanDate = Carbon::parse($panggilan->tanggal_sp)->startOfDay();
            $diffPanggilan = $panggilanDate->diffInDays(Carbon::now()->startOfDay(), false);
            if ($diffPanggilan >= 14) {
                $statusPemberhentian = [
                    'status' => 'siap_pemberhentian',
                    'message' => "🛑 Juru parkir telah melewati batas waktu 14 hari sejak Surat Panggilan ({$panggilanDate->format('d/m/Y')}, {$diffPanggilan} hari lalu). Memenuhi syarat untuk diterbitkan Surat Pemberhentian.",
                    'hari' => $diffPanggilan,
                ];
            } else {
                $sisa = 14 - $diffPanggilan;
                $statusPemberhentian = [
                    'status' => 'masa_tenggang',
                    'message' => "⏳ Masa tenggang Surat Panggilan masih berjalan ({$diffPanggilan}/14 hari, sisa {$sisa} hari sebelum batas waktu tindakan pemberhentian).",
                    'hari' => $diffPanggilan,
                ];
            }
        }

        // 1. Validasi SP 1
        if ($tipe === 'SP 1') {
            if ($sp1) {
                return [
                    'eligible' => false,
                    'needsReview' => true,
                    'message' => "Profil juru parkir ini sudah memiliki riwayat SP 1 sebelumnya (No: {$sp1->no_sp}). Silakan review riwayat di bawah untuk memastikan apakah SP lama tersebut milik jukir lama (sebelum pergantian jukir).",
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            if ($sp2 || $panggilan || $pemberhentian) {
                return [
                    'eligible' => false,
                    'needsReview' => true,
                    'message' => 'Profil juru parkir ini tercatat pernah menerima sanksi lanjutan (SP 2 / Panggilan / Pemberhentian). Silakan review riwayat di bawah apakah sanksi tersebut milik jukir lama.',
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            return [
                'eligible' => true,
                'needsReview' => false,
                'message' => 'Memenuhi syarat untuk penerbitan SP 1 (Belum pernah menerima SP 1, SP 2, Surat Panggilan, maupun Surat Pemberhentian).',
                'riwayat' => $riwayat,
                'statusPemberhentian' => $statusPemberhentian,
            ];
        }

        // 2. Validasi SP 2
        if ($tipe === 'SP 2') {
            if (! $sp1) {
                return [
                    'eligible' => false,
                    'needsReview' => false,
                    'message' => 'SP 2 hanya dapat diberikan kepada jukir yang sudah mendapatkan SP 1. Jukir ini belum pernah memiliki riwayat SP 1.',
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            // Validasi batas waktu minimal 14 hari antara SP 1 terbaru -> SP 2
            $sp1Date = Carbon::parse($sp1->tanggal_sp)->startOfDay();
            $diffDays = $sp1Date->diffInDays($tglSuratBaru, false);
            if ($diffDays < 14) {
                $targetDate = (clone $sp1Date)->addDays(14);
                $sisaHari = 14 - $diffDays;

                return [
                    'eligible' => false,
                    'needsReview' => false,
                    'message' => "Batas waktu minimal penerbitan SP 2 adalah 14 hari setelah SP 1. SP 1 diterbitkan pada tanggal {$sp1Date->format('d/m/Y')}. Baru dapat diterbitkan pada/setelah tanggal {$targetDate->format('d/m/Y')} (kurang {$sisaHari} hari lagi).",
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            if ($sp2) {
                return [
                    'eligible' => false,
                    'needsReview' => true,
                    'message' => "Profil juru parkir ini sudah memiliki riwayat SP 2 sebelumnya (No: {$sp2->no_sp}). Silakan review riwayat di bawah untuk memastikan apakah SP 2 tersebut milik jukir lama (sebelum pergantian jukir).",
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            if ($panggilan || $pemberhentian) {
                return [
                    'eligible' => false,
                    'needsReview' => true,
                    'message' => 'Profil juru parkir ini tercatat pernah menerima Surat Panggilan / Pemberhentian. Silakan review riwayat di bawah apakah sanksi tersebut milik jukir lama (sebelum pergantian jukir).',
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            return [
                'eligible' => true,
                'needsReview' => false,
                'message' => "Memenuhi syarat untuk penerbitan SP 2 (Sudah melewati 14 hari sejak SP 1 No: {$sp1->no_sp}, Tgl: {$sp1Date->format('d/m/Y')}).",
                'riwayat' => $riwayat,
                'statusPemberhentian' => $statusPemberhentian,
            ];
        }

        // 3. Validasi Surat Panggilan
        if ($tipe === 'Surat Panggilan') {
            if (! $sp2) {
                return [
                    'eligible' => false,
                    'needsReview' => false,
                    'message' => 'Surat Panggilan hanya dapat diberikan kepada jukir yang sudah mendapatkan SP 2. Jukir ini belum pernah memiliki riwayat SP 2.',
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            // Validasi batas waktu minimal 14 hari antara SP 2 terbaru -> Surat Panggilan
            $sp2Date = Carbon::parse($sp2->tanggal_sp)->startOfDay();
            $diffDays = $sp2Date->diffInDays($tglSuratBaru, false);
            if ($diffDays < 14) {
                $targetDate = (clone $sp2Date)->addDays(14);
                $sisaHari = 14 - $diffDays;

                return [
                    'eligible' => false,
                    'needsReview' => false,
                    'message' => "Batas waktu minimal penerbitan Surat Panggilan adalah 14 hari setelah SP 2. SP 2 diterbitkan pada tanggal {$sp2Date->format('d/m/Y')}. Baru dapat diterbitkan pada/setelah tanggal {$targetDate->format('d/m/Y')} (kurang {$sisaHari} hari lagi).",
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            if ($panggilan) {
                return [
                    'eligible' => false,
                    'needsReview' => true,
                    'message' => "Profil juru parkir ini sudah memiliki riwayat Surat Panggilan sebelumnya (No: {$panggilan->no_sp}). Silakan review riwayat di bawah untuk memastikan apakah surat tersebut milik jukir lama (sebelum pergantian jukir).",
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            if ($pemberhentian) {
                return [
                    'eligible' => false,
                    'needsReview' => true,
                    'message' => 'Profil juru parkir ini tercatat pernah menerima Surat Pemberhentian. Silakan review riwayat di bawah apakah surat tersebut milik jukir lama (sebelum pergantian jukir).',
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            return [
                'eligible' => true,
                'needsReview' => false,
                'message' => "Memenuhi syarat untuk penerbitan Surat Panggilan (Sudah melewati 14 hari sejak SP 2 No: {$sp2->no_sp}, Tgl: {$sp2Date->format('d/m/Y')}).",
                'riwayat' => $riwayat,
                'statusPemberhentian' => $statusPemberhentian,
            ];
        }

        // 4. Validasi Surat Pemberhentian
        if ($tipe === 'Surat Pemberhentian') {
            if (! $panggilan) {
                return [
                    'eligible' => false,
                    'needsReview' => false,
                    'message' => 'Surat Pemberhentian hanya dapat diberikan kepada jukir yang sudah mendapatkan Surat Panggilan. Jukir ini belum pernah memiliki riwayat Surat Panggilan.',
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            if (! $sp2) {
                return [
                    'eligible' => false,
                    'needsReview' => false,
                    'message' => 'Surat Pemberhentian memerlukan data rujukan SP 2. Jukir ini belum memiliki riwayat SP 2 di sistem.',
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            // Validasi batas waktu minimal 14 hari antara Surat Panggilan terbaru -> Surat Pemberhentian
            $panggilanDate = Carbon::parse($panggilan->tanggal_sp)->startOfDay();
            $diffDays = $panggilanDate->diffInDays($tglSuratBaru, false);
            if ($diffDays < 14) {
                $targetDate = (clone $panggilanDate)->addDays(14);
                $sisaHari = 14 - $diffDays;

                return [
                    'eligible' => false,
                    'needsReview' => false,
                    'message' => "Batas waktu minimal penerbitan Surat Pemberhentian adalah 14 hari setelah Surat Panggilan. Surat Panggilan diterbitkan pada tanggal {$panggilanDate->format('d/m/Y')}. Baru dapat diterbitkan pada/setelah tanggal {$targetDate->format('d/m/Y')} (kurang {$sisaHari} hari lagi).",
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            if ($pemberhentian) {
                return [
                    'eligible' => false,
                    'needsReview' => true,
                    'message' => "Profil juru parkir ini sudah memiliki riwayat Surat Pemberhentian sebelumnya (No: {$pemberhentian->no_sp}). Silakan review riwayat di bawah untuk memastikan apakah surat tersebut milik jukir lama.",
                    'riwayat' => $riwayat,
                    'statusPemberhentian' => $statusPemberhentian,
                ];
            }

            return [
                'eligible' => true,
                'needsReview' => false,
                'message' => "Memenuhi syarat untuk penerbitan Surat Pemberhentian (Sudah melewati 14 hari sejak Surat Panggilan No: {$panggilan->no_sp}, Tgl: {$panggilanDate->format('d/m/Y')} dan memiliki rujukan SP 2 No: {$sp2->no_sp}).",
                'riwayat' => $riwayat,
                'statusPemberhentian' => $statusPemberhentian,
            ];
        }

        // Surat Kurang Setor
        return [
            'eligible' => true,
            'needsReview' => false,
            'message' => ! empty($riwayat) ? 'Riwayat surat jukir: '.implode(', ', $riwayat) : 'Belum ada riwayat surat peringatan.',
            'riwayat' => $riwayat,
            'statusPemberhentian' => $statusPemberhentian,
        ];
    }

    public function render()
    {
        $query = Jukir::with(['lokasi', 'merchant'])
            ->where('status', 'Non-Tunai')
            ->where(function ($q) {
                $q->whereNull('ket_jukir')
                    ->orWhere('ket_jukir', '!=', 'Non-Active');
            });

        // Filter kelayakan berdasarkan tipe surat dan batas waktu 14 hari (mencegah surat double)
        if ($this->filterEligibleOnly) {
            $tglSurat = ! empty($this->tanggal_sp) ? Carbon::parse($this->tanggal_sp)->startOfDay() : Carbon::now()->startOfDay();
            $target14DaysAgo = (clone $tglSurat)->subDays(14)->toDateString();
            $selectedId = $this->selectedJukir;

            $query->where(function ($eligQuery) use ($target14DaysAgo, $selectedId) {
                if ($this->tipe === 'SP 1') {
                    $eligQuery->whereDoesntHave('suratPeringatan', function ($q) {
                        $q->whereIn('tipe', ['SP 1', 'SP 2', 'Surat Panggilan', 'Surat Pemberhentian']);
                    });
                } elseif ($this->tipe === 'SP 2') {
                    $eligQuery->whereHas('suratPeringatan', function ($q) use ($target14DaysAgo) {
                        $q->where('tipe', 'SP 1')->where('tanggal_sp', '<=', $target14DaysAgo);
                    })->whereDoesntHave('suratPeringatan', function ($q) {
                        $q->whereIn('tipe', ['SP 2', 'Surat Panggilan', 'Surat Pemberhentian']);
                    });
                } elseif ($this->tipe === 'Surat Panggilan') {
                    $eligQuery->whereHas('suratPeringatan', function ($q) use ($target14DaysAgo) {
                        $q->where('tipe', 'SP 2')->where('tanggal_sp', '<=', $target14DaysAgo);
                    })->whereDoesntHave('suratPeringatan', function ($q) {
                        $q->whereIn('tipe', ['Surat Panggilan', 'Surat Pemberhentian']);
                    });
                } elseif ($this->tipe === 'Surat Pemberhentian') {
                    $eligQuery->whereHas('suratPeringatan', function ($q) use ($target14DaysAgo) {
                        $q->where('tipe', 'Surat Panggilan')->where('tanggal_sp', '<=', $target14DaysAgo);
                    })->whereHas('suratPeringatan', function ($q) {
                        $q->where('tipe', 'SP 2');
                    })->whereDoesntHave('suratPeringatan', function ($q) {
                        $q->where('tipe', 'Surat Pemberhentian');
                    });
                }

                if (! empty($selectedId)) {
                    $eligQuery->orWhere('id', $selectedId);
                }
            });
        }

        if (! empty(trim($this->searchJukir))) {
            $search = trim($this->searchJukir);
            $query->where(function ($q) use ($search) {
                $q->where('nama_jukir', 'like', "%{$search}%")
                    ->orWhere('kode_jukir', 'like', "%{$search}%")
                    ->orWhereHas('lokasi', function ($lq) use ($search) {
                        $lq->where('titik_parkir', 'like', "%{$search}%");
                    })
                    ->orWhereHas('merchant', function ($mq) use ($search) {
                        $mq->where('merchant_name', 'like', "%{$search}%");
                    });
            });
        }

        $jukirs = $query->orderBy('nama_jukir', 'asc')->limit(1000)->get();

        // Jika hasil pencarian kosong karena filter tahapan aktif, beri saran tahapan yang cocok
        $searchSuggestions = [];
        if ($this->filterEligibleOnly && ! empty(trim($this->searchJukir)) && $jukirs->isEmpty()) {
            $search = trim($this->searchJukir);
            $matchedJukirs = Jukir::with('lokasi')
                ->where('status', 'Non-Tunai')
                ->where(function ($q) {
                    $q->whereNull('ket_jukir')
                        ->orWhere('ket_jukir', '!=', 'Non-Active');
                })
                ->where(function ($q) use ($search) {
                    $q->where('nama_jukir', 'like', "%{$search}%")
                        ->orWhere('kode_jukir', 'like', "%{$search}%");
                })
                ->limit(5)
                ->get();

            foreach ($matchedJukirs as $mj) {
                $recommendedTipe = null;
                foreach (['SP 1', 'SP 2', 'Surat Panggilan', 'Surat Pemberhentian'] as $candidateTipe) {
                    $check = $this->checkEligibility($mj->id, $candidateTipe);
                    if ($check['eligible']) {
                        $recommendedTipe = $candidateTipe;
                        break;
                    }
                }
                $currentCheck = $this->checkEligibility($mj->id, $this->tipe);
                $searchSuggestions[] = [
                    'id' => $mj->id,
                    'kode_jukir' => $mj->kode_jukir,
                    'nama_jukir' => $mj->nama_jukir,
                    'titik_parkir' => $mj->lokasi?->titik_parkir ?? '-',
                    'recommended_tipe' => $recommendedTipe,
                    'needs_review' => $currentCheck['needsReview'] ?? false,
                    'reason' => $currentCheck['message'],
                    'riwayat' => $currentCheck['riwayat'] ?? [],
                ];
            }
        }

        $selectedJukirDetail = null;
        $riwayatDetailList = collect();
        $historiJukirList = collect();

        if (! empty($this->selectedJukir)) {
            $selectedJukirDetail = Jukir::with(['lokasi.korlap', 'merchant'])->find($this->selectedJukir);
            $riwayatDetailList = SuratPeringatan::with('surat_klarifikasi')
                ->where('jukir_id', $this->selectedJukir)
                ->orderBy('tanggal_sp', 'desc')
                ->orderBy('id', 'desc')
                ->get();
            if ($selectedJukirDetail) {
                $historiJukirList = $selectedJukirDetail->histori_Jukir()->limit(10)->get();
            }
        }

        $eligibility = $this->checkEligibility($this->selectedJukir, $this->tipe);
        $needsReview = $eligibility['needsReview'] ?? false;
        $isCurrentJukirEligible = $eligibility['eligible'] || ($needsReview && $this->konfirmasiJukirBaru);
        $terbilangPreview = TerbilangHelper::terbilang((int) $this->kurang_setor);

        return view('livewire.klarifikasi.create-peringatan', [
            'jukirs' => $jukirs,
            'searchSuggestions' => $searchSuggestions,
            'selectedJukirDetail' => $selectedJukirDetail,
            'riwayatDetailList' => $riwayatDetailList,
            'historiJukirList' => $historiJukirList,
            'terbilangPreview' => $terbilangPreview,
            'isCurrentJukirEligible' => $isCurrentJukirEligible,
            'isStrictlyEligible' => $eligibility['eligible'],
            'needsReview' => $needsReview,
            'eligibilityMessage' => $eligibility['message'],
            'riwayatSuratJukir' => $eligibility['riwayat'] ?? [],
            'statusPemberhentian' => $eligibility['statusPemberhentian'] ?? null,
        ]);
    }

    public function updatedTipe($value): void
    {
        $this->no_sp = $this->generateNoSurat();
        $this->konfirmasiJukirBaru = false;

        if ($value === 'SP 2') {
            $this->checkPreviousSp1();
            $this->no_sp2 = '';
            $this->tanggal_sp2 = '';
            $this->has_found_sp2 = false;
        } elseif ($value === 'Surat Pemberhentian') {
            $this->checkPreviousSp2();
            $this->no_sp1 = '';
            $this->tanggal_sp1 = '';
            $this->has_found_sp1 = false;
        } else {
            $this->no_sp1 = '';
            $this->tanggal_sp1 = '';
            $this->has_found_sp1 = false;
            $this->no_sp2 = '';
            $this->tanggal_sp2 = '';
            $this->has_found_sp2 = false;
        }
    }

    public function updatedTanggalSp($value): void
    {
        $this->updateDefaultPeriode();
        $this->no_sp = $this->generateNoSurat();
    }

    /**
     * Hitung total kurang setor jukir sesuai standar Profil Jukir (JukirDetail::kurangSetorWithKompensasi)
     */
    public function hitungKurangSetor(Jukir $jukir): int
    {
        $totalKurangSetor = 0;
        $perTahun = $jukir->summaryJukirMonth->groupBy('tahun');

        foreach ($perTahun as $tahun => $months) {
            $deficit = $months->sum('kurang_setor');
            if ((int) $tahun < 2025) {
                $kurangSetor = $deficit + $jukir->jmlKompensasi($tahun);
            } else {
                $kurangSetor = $deficit;
            }
            $totalKurangSetor += $kurangSetor;
        }

        return max(0, (int) ($totalKurangSetor * -1));
    }

    public function updatedSelectedJukir($value): void
    {
        $this->konfirmasiJukirBaru = false;

        if (empty($value)) {
            $this->kurang_setor = 0;
            $this->no_sp1 = '';
            $this->tanggal_sp1 = '';
            $this->has_found_sp1 = false;
            $this->no_sp2 = '';
            $this->tanggal_sp2 = '';
            $this->has_found_sp2 = false;

            return;
        }

        $jukir = Jukir::with(['summaryJukirMonth', 'histori_Jukir'])->find($value);
        if ($jukir) {
            $this->kurang_setor = $this->hitungKurangSetor($jukir);

            if ($this->tipe === 'SP 2') {
                $this->checkPreviousSp1();
            } elseif ($this->tipe === 'Surat Pemberhentian') {
                $this->checkPreviousSp2();
            }
        }
    }

    public function checkPreviousSp1(): void
    {
        if (empty($this->selectedJukir)) {
            $this->has_found_sp1 = false;

            return;
        }

        $prevSp1 = SuratPeringatan::where('jukir_id', $this->selectedJukir)
            ->where('tipe', 'SP 1')
            ->orderBy('tanggal_sp', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        if ($prevSp1) {
            $this->no_sp1 = $prevSp1->no_sp;
            $this->tanggal_sp1 = $prevSp1->tanggal_sp ? $prevSp1->tanggal_sp->format('Y-m-d') : '';
            $this->has_found_sp1 = true;
        } else {
            $this->has_found_sp1 = false;
        }
    }

    public function checkPreviousSp2(): void
    {
        if (empty($this->selectedJukir)) {
            $this->has_found_sp2 = false;

            return;
        }

        $prevSp2 = SuratPeringatan::where('jukir_id', $this->selectedJukir)
            ->where('tipe', 'SP 2')
            ->orderBy('tanggal_sp', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        if ($prevSp2) {
            $this->no_sp2 = $prevSp2->no_sp;
            $this->tanggal_sp2 = $prevSp2->tanggal_sp ? $prevSp2->tanggal_sp->format('Y-m-d') : '';
            $this->has_found_sp2 = true;
        } else {
            $this->has_found_sp2 = false;
        }
    }

    private function updateDefaultPeriode(): void
    {
        try {
            $bulanTahun = Carbon::parse($this->tanggal_sp)->locale('id')->isoFormat('MMMM Y');
            $this->periode = "Jan 2022 - {$bulanTahun}";
        } catch (\Exception $e) {
            $this->periode = 'Jan 2022 - '.date('M Y');
        }
    }

    public function generateNoSurat(): string
    {
        return SuratPeringatan::generateNextNoSurat($this->tipe, $this->tanggal_sp);
    }

    public function addPeringatan(): void
    {
        if (! Auth::check() || ! in_array(Auth::user()->role, ['admin', 'user'])) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Admin dan User.');
        }

        // 1. Validasi batasan logika kelayakan tahapan surat (atau konfirmasi review pergantian jukir)
        $eligibility = $this->checkEligibility($this->selectedJukir, $this->tipe);
        $canProceed = $eligibility['eligible'] || (! empty($eligibility['needsReview']) && $this->konfirmasiJukirBaru);
        if (! $canProceed) {
            $this->addError('selectedJukir', $eligibility['message']);

            return;
        }

        // 2. Validasi kelengkapan form input
        $this->validate();

        $tipeCode = SuratPeringatan::getTipeCode($this->tipe);

        $parts = explode('/', $this->no_sp);
        $seq = ! empty($parts[0]) ? trim($parts[0]) : date('His');
        $year = Carbon::parse($this->tanggal_sp)->year;
        $kode = "{$this->selectedJukir}.{$tipeCode}.{$seq}.{$year}";

        $sp = SuratPeringatan::create([
            'kode' => $kode,
            'jukir_id' => $this->selectedJukir,
            'tipe' => $this->tipe,
            'no_sp' => $this->no_sp,
            'tanggal_sp' => $this->tanggal_sp,
            'periode' => $this->periode,
            'kurang_setor' => $this->kurang_setor,
            'no_sp1' => $this->tipe === 'SP 2' ? $this->no_sp1 : null,
            'tanggal_sp1' => $this->tipe === 'SP 2' ? $this->tanggal_sp1 : null,
            'no_sp2' => $this->tipe === 'Surat Pemberhentian' ? $this->no_sp2 : null,
            'tanggal_sp2' => $this->tipe === 'Surat Pemberhentian' ? $this->tanggal_sp2 : null,
            'is_confirmed' => 0,
        ]);

        $jukirName = $sp->jukir?->nama_jukir ?? 'Jukir';

        $this->clearForm();

        $this->dispatch('peringatanAdded');
        $this->dispatch('peringatan-added');

        session()->flash('message', "Surat {$sp->tipe} ({$sp->no_sp}) untuk {$jukirName} berhasil dibuat! Silakan unduh dokumen Word (.docx) melalui ikon download biru.");
    }

    public function clearForm(): void
    {
        $this->tipe = 'SP 1';
        $this->selectedJukir = '';
        $this->searchJukir = '';
        $this->konfirmasiJukirBaru = false;
        $this->tanggal_sp = date('Y-m-d');
        $this->updateDefaultPeriode();
        $this->no_sp = $this->generateNoSurat();
        $this->kurang_setor = 0;
        $this->no_sp1 = '';
        $this->tanggal_sp1 = '';
        $this->has_found_sp1 = false;
        $this->no_sp2 = '';
        $this->tanggal_sp2 = '';
        $this->has_found_sp2 = false;
    }
}
