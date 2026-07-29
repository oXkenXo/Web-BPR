<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\BannerPosition;
use App\Models\Banner;
use Illuminate\Support\Facades\Cache;

class BannerService
{
    public function getHeroBanners()
    {
        return Cache::remember('banners.hero', 3600, function () {
            return Banner::where('is_active', true)
                ->where('position', BannerPosition::HERO)
                ->orderBy('sort_order')
                ->get();
        });
    }

    public function getHeaderBanner(BannerPosition $position)
    {
        return Cache::remember('banners.' . $position->value, 3600, function () use ($position) {
            return Banner::where('is_active', true)
                ->where('position', $position)
                ->orderBy('sort_order')
                ->first();
        });
    }
}
