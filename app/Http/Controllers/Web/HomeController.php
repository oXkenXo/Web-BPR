<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BannerService;
use App\Services\NewsService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        private readonly BannerService $bannerService,
        private readonly NewsService $newsService
    ) {}

    public function index()
    {
        $banners = $this->bannerService->getHeroBanners();
        $latestNews = $this->newsService->getLatest(3);
        
        return view('welcome', compact('banners', 'latestNews'));
    }
}
