<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\News;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class NewsService
{
    /**
     * Upper bound of the cached pool. getLatest() slices this in memory so
     * every caller shares one cache entry ("news.latest") instead of a
     * separate key per $limit — that's what lets NewsObserver invalidate the
     * cache with a single Cache::forget() call on save/delete.
     */
    private const LATEST_POOL_SIZE = 12;

    public function getLatest(int $limit = 3)
    {
        return $this->latestPool()->take($limit);
    }

    public function getPaginated(int $perPage = 9): LengthAwarePaginator
    {
        return News::active()
            ->with('author')
            ->latest('published_at')
            ->paginate($perPage);
    }

    private function latestPool()
    {
        return Cache::remember('news.latest', 3600, function () {
            return News::active()
                ->with('author')
                ->latest('published_at')
                ->take(self::LATEST_POOL_SIZE)
                ->get();
        });
    }

    public function getFeaturedForHome(int $limit = 3)
    {
        return Cache::remember('news.featured_home', 3600, function () use ($limit) {
            return News::active()
                ->whereRaw('show_on_home IS TRUE')
                ->with('author')
                ->latest('published_at')
                ->take($limit)
                ->get();
        });
    }

    public function getHeroInfo()
    {
        return Cache::remember('news.hero_info', 3600, function () {
            // We look for 'show_on_home' = true and ideally from 'Informasi Publik' category.
            // For flexibility, if 'Informasi Publik' doesn't exist, we fallback to just show_on_home = true.
            $query = News::active()->whereRaw('show_on_home IS TRUE');
            
            $infoPublik = $query->clone()->whereHas('category', function ($q) {
                $q->where('name', 'Informasi Publik');
            })->latest('published_at')->first();

            return $infoPublik ?: $query->latest('published_at')->first();
        });
    }
}
