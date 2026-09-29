<?php

namespace App\Http\Controllers;

use App\Events\QrisNotificationReceived;
use App\Models\ReceiveNotifApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    public function receive(Request $request)
    {
        Log::info('Notification received: ', $request->only([
            'transaksiID',
            'merchantID',
            'paidTime',
            'amount',
            'statusPay',
            'notifTime',
        ]));

        try {
            // // Validasi data
            $data = $request->validate([
                'transaksiID' => 'required',
                'merchantID' => 'required',
                'paidTime' => 'required',
                'amount' => 'required',
                'statusPay' => 'required',
                'PesanNotif' => 'required',
                'notifTime' => 'required|string',
            ]);

            // Jika statusPay sama dengan 0, lanjutkan proses menyimpan data
            if ($request->statusPay == 0) {
                $decodedPesanNotif = json_decode($request->PesanNotif, true); // Dekode JSON menjadi array asosiatif

                // Periksa apakah JSON decoding berhasil
                if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decodedPesanNotif)) {
                    throw new \Exception('Failed to decode JSON from PesanNotif: '.json_last_error_msg());
                }

                // Proses data
                $data = [
                    'syslog' => $request->transaksiID,
                    'tgl_transaksi' => $request->paidTime,
                    'merchant_id' => $request->merchantID,
                    'merchant_name' => isset($decodedPesanNotif['Mname_']) ? trim($decodedPesanNotif['Mname_']) : null,
                    'jumlah' => $request->amount,
                    'issuer_name' => isset($decodedPesanNotif['IssuerName']) ? trim($decodedPesanNotif['IssuerName']) : null,
                    'status' => $request->statusPay,
                    'pesan_notif' => $request->PesanNotif,
                    'tgl_notif' => $request->notifTime,
                    'sender_name' => isset($decodedPesanNotif['Nama_']) ? trim(str_replace(',', '', $decodedPesanNotif['Nama_'])) : null,
                ];

                ReceiveNotifApi::create($data);

                // Broadcast ke Pusher agar browser dan menu notifikasi refresh secara real-time
                event(new QrisNotificationReceived([
                    'syslog' => $data['syslog'],
                    'merchant_name' => $data['merchant_name'],
                    'jumlah' => $data['jumlah'],
                    'tgl_transaksi' => $data['tgl_transaksi'],
                    'issuer_name' => $data['issuer_name'],
                    'sender_name' => $data['sender_name'],
                ]));

                return response()->json(['status' => 'success', 'message' => 'Notification received successfully'], 200);
            } elseif ($request->statusPay != 0) { // Jika statusPay sama dengan 0, lanjutkan proses menyimpan data
                Log::info('Notification skipped due to statusPay not being 0.');

                return response()->json(['status' => 'success', 'message' => 'Notification received but not processed due to statusPay condition'], 200);
            }
        } catch (\Exception $e) {
            Log::error('Error receiving notification: '.$e->getMessage(), [
                'exception' => $e,
            ]);

            return response()->json(['status' => 'error', 'message' => 'Internal server error processing notification'], 500);
        }
    }
}
