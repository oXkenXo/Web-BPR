<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(
        private readonly NewsService $newsService,
        private readonly \App\Services\PromotionService $promotionService
    ) {}

    public function index()
    {
        $news = $this->newsService->getPaginated(9);
        return view('web.news.index', compact('news'));
    }

    public function informasi()
    {
        $ekonomiCategory = \App\Models\Category::where('slug', 'berita-ekonomi')->first();
        $publikCategory = \App\Models\Category::where('slug', 'berita-publik')->first();

        $ekonomiNews = $ekonomiCategory ? News::active()->where('category_id', $ekonomiCategory->id)->latest('published_at')->take(3)->get() : collect();
        $publikNews = $publikCategory ? News::active()->where('category_id', $publikCategory->id)->latest('published_at')->take(3)->get() : collect();
        $promotions = $this->promotionService->getActivePromotions()->take(3);

        return view('web.informasi.index', compact('ekonomiNews', 'publikNews', 'promotions'));
    }

    public function show(string $slug)
    {
        $news = News::active()->where('slug', $slug)->firstOrFail();
        return view('web.news.show', compact('news'));
    }

    public function category(string $slug)
    {
        $category = \App\Models\Category::where('slug', $slug)->first();

        if (!$category) {
            $category = new \App\Models\Category([
                'name' => ucwords(str_replace('-', ' ', $slug)),
                'slug' => $slug
            ]);
            $news = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9);
        } else {
            $news = News::active()->where('category_id', $category->id)->latest('published_at')->paginate(9);
        }

        return view('web.news.category', compact('news', 'category'));
    }
}
