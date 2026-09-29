<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

/**
 * Encrypts sensitive personal data at rest while remaining backward-compatible
 * with existing unencrypted plaintext rows in the database.
 *
 * @implements CastsAttributes<string|null, string|null>
 */
class SafeEncryptedString implements CastsAttributes
{
    /**
     * Decrypt the attribute value from storage, falling back to plaintext if not yet encrypted.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        try {
            return Crypt::decryptString((string) $value);
        } catch (DecryptException) {
            return (string) $value;
        }
    }

    /**
     * Encrypt the attribute value for storage without double-encrypting.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $stringValue = (string) $value;

        try {
            Crypt::decryptString($stringValue);

            return $stringValue;
        } catch (DecryptException) {
            return Crypt::encryptString($stringValue);
        }
    }
}
