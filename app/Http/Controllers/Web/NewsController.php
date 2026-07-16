<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(private readonly NewsService $newsService) {}

    public function index()
    {
        $news = $this->newsService->getPaginated(9);
        return view('web.news.index', compact('news'));
    }

    public function show(string $slug)
    {
        $news = News::active()->where('slug', $slug)->firstOrFail();
        return view('web.news.show', compact('news'));
    }
}
