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
        $chipper = $request->getContent();
        $today = Carbon::now()->format('Ymd');
        $key = md5('QrisNotifDishub%^&!'.$today);

        try {
            $nonceSize = openssl_cipher_iv_length(self::METHOD);
            $nonced = mb_substr(hex2bin($chipper), 0, $nonceSize, '8bit');
            $ciphertext = mb_substr(hex2bin($chipper), $nonceSize, null, '8bit');

            $plaintext = openssl_decrypt(
                $ciphertext,
                self::METHOD,
                $key,
                OPENSSL_RAW_DATA,
                $nonced
            );

            // Decode the plaintext JSON to an array
            $decryptedData = json_decode($plaintext, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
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
