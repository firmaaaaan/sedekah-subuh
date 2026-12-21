<?php

namespace App\Support;

class Money
{
    /**
     * Normalisasi input nominal menjadi integer rupiah.
     * Contoh: "Rp 50.000" / "50.000" / "50000" -> 50000
     */
    public static function normalize(mixed $value): int
    {
        if (is_int($value)) {
            return max(0, $value);
        }

        if (is_float($value)) {
            return max(0, (int) round($value));
        }

        $digits = preg_replace('/\D/', '', (string) $value) ?? '';

        return $digits === '' ? 0 : max(0, (int) $digits);
    }

    public static function format(int $amount): string
    {
        return 'Rp '.number_format($amount, 0, ',', '.');
    }
}
