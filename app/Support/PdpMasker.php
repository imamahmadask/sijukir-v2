<?php

namespace App\Support;

class PdpMasker
{
    /**
     * Mask Nomor Induk Kependudukan (NIK) keeping only the first 3 digits.
     */
    public static function maskNik(?string $nik): string
    {
        $value = trim((string) $nik);

        if ($value === '' || $value === '-') {
            return '-';
        }

        if (strlen($value) <= 3) {
            return str_repeat('*', strlen($value));
        }

        return substr($value, 0, 3).str_repeat('*', max(strlen($value) - 3, 13));
    }

    /**
     * Mask Nomor Telepon / WhatsApp keeping the prefix and last 2 digits.
     */
    public static function maskPhone(?string $phone): string
    {
        $value = trim((string) $phone);

        if ($value === '' || $value === '-') {
            return '-';
        }

        $length = strlen($value);

        if ($length <= 6) {
            return substr($value, 0, 2).str_repeat('*', max($length - 2, 4));
        }

        return substr($value, 0, 4).str_repeat('*', max($length - 6, 4)).substr($value, -2);
    }

    /**
     * Mask Nama Lengkap per kata agar tetap dapat dikenali secara terbatas tanpa mengekspos identitas penuh.
     */
    public static function maskName(?string $name): string
    {
        $value = trim((string) $name);

        if ($value === '' || $value === '-') {
            return '-';
        }

        $words = preg_split('/\s+/', $value) ?: [];

        $maskedWords = array_map(function (string $word): string {
            $len = mb_strlen($word);
            if ($len <= 1) {
                return $word.'*';
            }
            if ($len === 2) {
                return mb_substr($word, 0, 1).'*';
            }

            return mb_substr($word, 0, 2).str_repeat('*', max($len - 2, 2));
        }, $words);

        return implode(' ', $maskedWords);
    }

    /**
     * Generate a deterministic HMAC-SHA256 blind index for encrypted identifiers (e.g., NIK).
     */
    public static function hashIdentifier(?string $value): ?string
    {
        $clean = trim((string) $value);

        if ($clean === '' || $clean === '-') {
            return null;
        }

        return hash_hmac('sha256', $clean, (string) config('app.key'));
    }
}
