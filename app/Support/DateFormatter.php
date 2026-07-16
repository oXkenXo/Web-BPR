<?php

declare(strict_types=1);

namespace App\Support;

use Carbon\Carbon;

class DateFormatter
{
    public static function formatIndonesian(string|Carbon $date): string
    {
        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);
        return $carbon->locale('id')->translatedFormat('d F Y');
    }
}
