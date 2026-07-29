<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Promotion;
use Illuminate\Support\Facades\Cache;

class PromotionService
{
    public function getActivePromotions()
    {
        return Cache::remember('promotions.active', 3600, function () {
            return Promotion::active()
                ->where(function ($query) {
                    $query->whereNull('start_date')
                          ->orWhere('start_date', '<=', now());
                })
                ->where(function ($query) {
                    $query->whereNull('end_date')
                          ->orWhere('end_date', '>=', now());
                })
                ->latest()
                ->get();
        });
    }

    public function getHeroInfo()
    {
        return Cache::remember('promotions.hero_info', 3600, function () {
            return Promotion::active()
                ->whereRaw('show_on_home IS TRUE')
                ->latest()
                ->first();
        });
    }
}
