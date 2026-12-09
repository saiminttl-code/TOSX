<?php

namespace App\Rules;

use App\Support\ContainerNumber;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ContainerNumberRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $n = ContainerNumber::normalize($value);

        if (! preg_match('/^[A-Z]{3}[UJZ][0-9]{7}$/', $n)) {
            $fail('Format nomor kontainer harus 4 huruf + 7 angka, contoh CSQU3054383.');

            return;
        }

        if (! ContainerNumber::isValid($n)) {
            $digit = ContainerNumber::checkDigit(substr($n, 0, 10));
            $fail("Check digit nomor kontainer salah (seharusnya {$digit}). Periksa kembali nomornya.");
        }
    }
}
