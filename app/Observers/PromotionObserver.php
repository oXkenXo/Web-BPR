<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Promotion;
use App\Observers\Concerns\ClearsOldImage;
use Illuminate\Support\Facades\Cache;

class PromotionObserver
{
    use ClearsOldImage;

    public function updating(Promotion $promotion): void
    {
        $this->replaceImage($promotion);
    }

    public function saved(Promotion $promotion): void
    {
        Cache::forget('promotions.active');
        Cache::forget('promotions.hero_info');
    }

    public function deleted(Promotion $promotion): void
    {
        $this->removeImage($promotion);
        Cache::forget('promotions.active');
        Cache::forget('promotions.hero_info');
    }
}
