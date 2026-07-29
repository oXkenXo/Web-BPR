<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Banner;
use App\Observers\Concerns\ClearsOldImage;
use Illuminate\Support\Facades\Cache;

class BannerObserver
{
    use ClearsOldImage;

    public function updating(Banner $banner): void
    {
        $this->replaceImage($banner);
    }

    public function saved(Banner $banner): void
    {
        $position = $banner->position instanceof \App\Enums\BannerPosition ? $banner->position->value : $banner->position;
        Cache::forget('banners.' . $position);
    }

    public function deleted(Banner $banner): void
    {
        $this->removeImage($banner);
        $position = $banner->position instanceof \App\Enums\BannerPosition ? $banner->position->value : $banner->position;
        Cache::forget('banners.' . $position);
    }
}
