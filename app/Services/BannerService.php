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
}
