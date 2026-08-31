<?php

namespace App\Console\Commands;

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
    protected $signature = 'data:move-notif';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move data from Notif table to main Non Tunai table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tanggal = Carbon::yesterday()->format('Y-m-d');

        $datas = ReceiveNotifApi::whereDate('tgl_transaksi', $tanggal)
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($datas as $data) {

            // Cek apakah data dengan syslog yang sama sudah ada
            $existingData = TransNonTunai::where('syslog', $data->syslog)->first();

            if ($existingData) {
                // Jika data sudah ada, lewati proses create
                continue;
            }

            $merchant = Merchant::find($data->merchant_id);

            if ($merchant) {
                $parsedDate = Carbon::parse($data->tgl_transaksi);

                TransNonTunai::updateOrCreate(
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
                        'status' => $data->status == 0 ? 'SUCCEED' : 'FAILED',
                        'area_id' => $merchant->area->id ?? null,
                        'kecamatan' => $merchant->area->Kecamatan ?? null,
                        'filename' => 'API',
                        'info' => 'BNTBS',
                        'settlement' => $parsedDate->format('Y-m'),
                        'sender_name' => $data->sender_name,
                    ]
                );
            }
        }

        info('Data successfully moved from notif Api table to main Non Tunai table.');
    }
}
