<?php

namespace App\Console\Commands;

use App\Jobs\SyncNonTunaiPeriodSummary;
use App\Models\Merchant;
use App\Models\ReceiveNotifApi;
use App\Models\TransNonTunai;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MoveDataReceiveApiToNonTunai extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:move-notif {tanggal?} {--today : Proses transaksi tanggal hari ini} {--sync : Dispatch SyncNonTunaiPeriodSummary jika ada data baru}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move data from Notif table to main Non Tunai table';

    /**
     * Resolve target transaction date.
     * Priority: explicit {tanggal} > --today > default yesterday().
     */
    public static function resolveTargetDate(?string $tanggalArg, bool $useToday, ?Carbon $referenceNow = null): string
    {
        if (! empty($tanggalArg)) {
            return Carbon::parse($tanggalArg)->format('Y-m-d');
        }

        $now = $referenceNow ? $referenceNow->copy() : Carbon::now();

        return $useToday
            ? $now->format('Y-m-d')
            : $now->subDay()->format('Y-m-d');
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $tanggal = self::resolveTargetDate(
            $this->argument('tanggal'),
            (bool) $this->option('today')
        );

        $datas = ReceiveNotifApi::whereDate('tgl_transaksi', $tanggal)
            ->orderBy('created_at', 'desc')
            ->get();

        if ($datas->isEmpty()) {
            $message = "data:move-notif ({$tanggal}): tidak ada notifikasi ditemukan.";
            info($message);
            $this->info($message);

            return;
        }

        $syslogs = $datas->pluck('syslog')->filter()->unique()->values()->all();
        $existingSyslogs = [];
        if (! empty($syslogs)) {
            $existingSyslogs = array_flip(
                TransNonTunai::whereIn('syslog', $syslogs)
                    ->pluck('syslog')
                    ->all()
            );
        }

        $merchantIds = $datas->pluck('merchant_id')->filter()->unique()->values()->all();
        $merchants = ! empty($merchantIds)
            ? Merchant::with('area')->whereIn('id', $merchantIds)->get()->keyBy('id')
            : collect();

        $affectedPeriods = [];
        $movedCount = 0;

        foreach ($datas as $data) {
            if (empty($data->syslog) || isset($existingSyslogs[$data->syslog])) {
                continue;
            }

            $merchant = $merchants->get($data->merchant_id);

            if ($merchant) {
                $parsedDate = Carbon::parse($data->tgl_transaksi);
                $bulan = (int) $parsedDate->format('n');
                $tahun = (int) $parsedDate->format('Y');
                $status = $data->status == 0 ? 'SUCCEED' : 'FAILED';

                $record = TransNonTunai::updateOrCreate(
                    [
                        'syslog' => $data->syslog,
                    ],
                    [
                        'tgl_transaksi' => $data->tgl_transaksi,
                        'bulan' => $parsedDate->format('m'),
                        'tahun' => $parsedDate->format('Y'),
                        'merchant_id' => $data->merchant_id,
                        'merchant_name' => $data->merchant_name,
                        'issuer_name' => $data->issuer_name,
                        'total_nilai' => $data->jumlah,
                        'status' => $status,
                        'area_id' => $merchant->area->id ?? null,
                        'kecamatan' => $merchant->area->Kecamatan ?? null,
                        'filename' => 'API',
                        'info' => 'BNTBS',
                        'settlement' => $parsedDate->format('Y-m'),
                        'sender_name' => $data->sender_name,
                    ]
                );

                // Tandai sudah diproses agar duplikat syslog di batch yang sama dilewati
                $existingSyslogs[$data->syslog] = true;

                if ($record->wasRecentlyCreated) {
                    $movedCount++;

                    if ($status === 'SUCCEED') {
                        $affectedPeriods["{$tahun}-{$bulan}"] = [
                            'tahun' => $tahun,
                            'bulan' => $bulan,
                        ];
                    }
                }
            }
        }

        if ($this->option('sync')) {
            if (! empty($affectedPeriods)) {
                foreach ($affectedPeriods as $period) {
                    SyncNonTunaiPeriodSummary::dispatch($period['tahun'], $period['bulan'], 'BNTBS');
                }
                $msg = "data:move-notif ({$tanggal}): {$movedCount} data baru dipindahkan, SyncNonTunaiPeriodSummary didispatch untuk ".count($affectedPeriods).' periode.';
            } else {
                $msg = "data:move-notif ({$tanggal}): tidak ada data baru SUCCEED, summary sync dilewati.";
            }
        } else {
            $msg = "data:move-notif ({$tanggal}): {$movedCount} data baru dipindahkan.";
        }

        info($msg);
        $this->info($msg);
    }
}
