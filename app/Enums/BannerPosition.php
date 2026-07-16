<?php

declare(strict_types=1);

namespace App\Enums;

enum BannerPosition: string
{
    case HERO = 'hero';
    case SIDEBAR = 'sidebar';
    case FOOTER = 'footer';

    public function label(): string
    {
        return match($this) {
            self::HERO => 'Hero Banner (Utama)',
            self::SIDEBAR => 'Sidebar Banner',
            self::FOOTER => 'Footer Banner',
        };
    }
}
