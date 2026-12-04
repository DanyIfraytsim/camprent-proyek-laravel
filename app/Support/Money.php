<?php

namespace App\Support;

/**
 * MATERI 8 - PHP: kelas utilitas statis kecil.
 */
final class Money
{
    public static function format(int|float|null $amount): string
    {
        return 'Rp '.number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}
