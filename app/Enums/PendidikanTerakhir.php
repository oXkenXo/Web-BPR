<?php

declare(strict_types=1);

namespace App\Enums;

enum PendidikanTerakhir: string
{
    case SD = 'sd';
    case SMP = 'smp';
    case SMA = 'sma';
    case D3 = 'd3';
    case S1 = 's1';
    case S2 = 's2';
    case S3 = 's3';

    public function label(): string
    {
        return match($this) {
            self::SD => 'SD',
            self::SMP => 'SMP',
            self::SMA => 'SMA',
            self::D3 => 'D3',
            self::S1 => 'S1 Sarjana',
            self::S2 => 'S2 Magister',
            self::S3 => 'S3 Doktor',
        };
    }
}
