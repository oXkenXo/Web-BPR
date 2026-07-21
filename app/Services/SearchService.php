<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\News;
use App\Models\Product;
use App\Models\Promotion;

class SearchService
{
    public function search(string $query): array
    {
        $products = Product::active()
            ->where(fn ($q) => $q->where('name', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%"))
            ->get();

        $news = News::active()
            ->where(fn ($q) => $q->where('title', 'like', "%{$query}%")
                ->orWhere('content', 'like', "%{$query}%"))
            ->get();

        $promotions = Promotion::active()
            ->where(fn ($q) => $q->where('title', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%"))
            ->get();

        return compact('products', 'news', 'promotions');
    }
}
