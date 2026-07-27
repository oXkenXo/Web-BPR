<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\News;
use App\Observers\Concerns\ClearsOldImage;
use Illuminate\Support\Facades\Cache;

class NewsObserver
{
    use ClearsOldImage;

    public function updating(News $news): void
    {
        $this->replaceImage($news);
    }

    public function saved(News $news): void
    {
        Cache::forget('news.latest');
        Cache::forget('news.featured_home');
        Cache::forget('news.hero_info');
    }

    public function deleted(News $news): void
    {
        $this->removeImage($news);
        Cache::forget('news.latest');
        Cache::forget('news.featured_home');
        Cache::forget('news.hero_info');
    }
}
