<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DecryptJson
{
    const METHOD = 'AES-256-CBC';

    public function handle(Request $request, Closure $next)
    {
        $chipper = trim((string) $request->getContent());

        if (empty($chipper) || ! ctype_xdigit($chipper) || strlen($chipper) % 2 !== 0) {
            return response()->json(['status' => 'error', 'message' => 'Invalid encrypted data format'], 400);
        }

        $secret = config('services.qris.secret', env('QRIS_NOTIF_SECRET', 'QrisNotifDishub%^&!'));
        $today = Carbon::now()->format('Ymd');
        $key = md5($secret.$today);

        try {
            $binary = hex2bin($chipper);
            if ($binary === false) {
                throw new \Exception('Failed to convert hex to binary');
            }

            $nonceSize = openssl_cipher_iv_length(self::METHOD);
            if (strlen($binary) < $nonceSize) {
                throw new \Exception('Payload length is shorter than IV length');
            }

            $nonced = mb_substr($binary, 0, $nonceSize, '8bit');
            $ciphertext = mb_substr($binary, $nonceSize, null, '8bit');

            $plaintext = openssl_decrypt(
                $ciphertext,
                self::METHOD,
                $key,
                OPENSSL_RAW_DATA,
                $nonced
            );

            if ($plaintext === false) {
                throw new \Exception('OpenSSL decryption failed');
            }

            // Decode the plaintext JSON to an array
            $decryptedData = json_decode($plaintext, true);

            if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decryptedData)) {
                throw new \Exception('Failed to decode JSON');
            }

            $request->merge($decryptedData);
        } catch (\Exception $e) {
            Log::error('Error decrypting JSON data: '.$e->getMessage());

            return response()->json(['status' => 'error', 'message' => 'Invalid encrypted data'], 400);
        }

        return $next($request);
    }
}
