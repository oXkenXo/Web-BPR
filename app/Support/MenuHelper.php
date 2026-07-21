<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Request;

class MenuHelper
{
    public static function isActive(string $routeName): bool
    {
        return Request::routeIs($routeName);
    }

    public static function activeClass(
        string $routeName,
        string $activeClass = 'text-secondary-400',
        string $inactiveClass = 'text-primary-100 hover:text-white'
    ): string {
        return static::isActive($routeName) ? $activeClass : $inactiveClass;
    }
}
