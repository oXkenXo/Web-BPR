<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusTempatTinggal: string
{
    case MILIK_SENDIRI = 'milik_sendiri';
    case SEWA = 'sewa';
    case KELUARGA = 'keluarga';
    case DINAS = 'dinas';

    public function label(): string
    {
        return match($this) {
            self::MILIK_SENDIRI => 'Rumah Milik Sendiri',
            self::SEWA => 'Sewa / Kontrak',
            self::KELUARGA => 'Rumah Keluarga',
            self::DINAS => 'Rumah Dinas',
        };
    }
}
