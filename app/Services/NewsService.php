<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\News;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class NewsService
{
    public function getLatest(int $limit = 3)
    {
        return Cache::remember("news.latest.{$limit}", 3600, function () use ($limit) {
            return News::active()
                ->with('author')
                ->latest('published_at')
                ->take($limit)
                ->get();
        });
    }

    public function getPaginated(int $perPage = 9): LengthAwarePaginator
    {
        return News::active()
            ->with('author')
            ->latest('published_at')
            ->paginate($perPage);
    }
}
