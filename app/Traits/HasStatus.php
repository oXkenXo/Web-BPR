<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasStatus
{
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereRaw('is_active IS TRUE');
    }

    public function scopeInactive(Builder $query): Builder
    {
        return $query->whereRaw('is_active IS NOT TRUE');
    }
}
