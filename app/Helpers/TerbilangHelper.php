<?php

namespace App\Helpers;

class TerbilangHelper
{
    private static array $huruf = [
        '', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima',
        'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas',
    ];

    public static function terbilang($angka): string
    {
        return trim(preg_replace('/\s+/', ' ', self::rawTerbilang($angka)));
    }

    private static function rawTerbilang($angka): string
    {
        $angka = abs((float) $angka);

        if ($angka < 12) {
            return self::$huruf[(int) $angka];
        } elseif ($angka < 20) {
            return self::rawTerbilang($angka - 10).' Belas';
        } elseif ($angka < 100) {
            return self::rawTerbilang((int) ($angka / 10)).' Puluh '.self::rawTerbilang((int) ($angka % 10));
        } elseif ($angka < 200) {
            return 'Seratus '.self::rawTerbilang($angka - 100);
        } elseif ($angka < 1000) {
            return self::rawTerbilang((int) ($angka / 100)).' Ratus '.self::rawTerbilang((int) ($angka % 100));
        } elseif ($angka < 2000) {
            return 'Seribu '.self::rawTerbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            return self::rawTerbilang((int) ($angka / 1000)).' Ribu '.self::rawTerbilang((int) ($angka % 1000));
        } elseif ($angka < 1000000000) {
            return self::rawTerbilang((int) ($angka / 1000000)).' Juta '.self::rawTerbilang((int) ($angka % 1000000));
        } elseif ($angka < 1000000000000) {
            return self::rawTerbilang((int) ($angka / 1000000000)).' Miliar '.self::rawTerbilang(fmod($angka, 1000000000));
        } elseif ($angka < 1000000000000000) {
            return self::rawTerbilang((int) ($angka / 1000000000000)).' Triliun '.self::rawTerbilang(fmod($angka, 1000000000000));
        }

        return '';
    }

    public static function terbilangRupiah($angka): string
    {
        if (empty($angka) || (float) $angka === 0.0) {
            return 'Nol Rupiah';
        }

        $hasil = trim(preg_replace('/\s+/', ' ', self::terbilang($angka)));

        return $hasil.' Rupiah';
    }
}
