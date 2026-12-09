<?php

namespace App\Support;

/**
 * Nomor kontainer ISO 6346: 3 huruf pemilik + 1 huruf kategori (U/J/Z)
 * + 6 angka seri + 1 check digit. Contoh: CSQU3054383.
 */
class ContainerNumber
{
    public static function normalize(?string $value): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $value));
    }

    public static function checkDigit(string $first10): ?int
    {
        $first10 = strtoupper($first10);
        if (! preg_match('/^[A-Z]{3}[UJZ][0-9]{6}$/', $first10)) {
            return null;
        }

        $sum = 0;
        for ($i = 0; $i < 10; $i++) {
            $ch = $first10[$i];
            $sum += self::charValue($ch) * (2 ** $i);
        }

        return ($sum % 11) % 10;
    }

    public static function isValid(?string $value): bool
    {
        $n = self::normalize($value);
        if (! preg_match('/^[A-Z]{3}[UJZ][0-9]{7}$/', $n)) {
            return false;
        }

        return self::checkDigit(substr($n, 0, 10)) === (int) $n[10];
    }

    private static function charValue(string $ch): int
    {
        if (ctype_digit($ch)) {
            return (int) $ch;
        }

        // A=10, lalu naik satu, tapi kelipatan 11 (11, 22, 33) dilewati.
        $v = 10;
        for ($c = 'A'; $c !== $ch; $c++) {
            $v++;
            if ($v % 11 === 0) {
                $v++;
            }
        }

        return $v;
    }
}
