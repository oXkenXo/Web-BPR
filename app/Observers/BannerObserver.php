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
        Cache::forget('banners.' . $banner->position->value);
    }

    public function deleted(Banner $banner): void
    {
        $this->removeImage($banner);
        Cache::forget('banners.' . $banner->position->value);
    }
}
