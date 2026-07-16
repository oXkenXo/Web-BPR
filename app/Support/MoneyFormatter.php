<?php

declare(strict_types=1);

namespace App\Support;

class MoneyFormatter
{
    public static function formatRupiah(int|float $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
