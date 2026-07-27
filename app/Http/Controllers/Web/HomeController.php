<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BannerService;
use App\Services\BoardMemberService;
use App\Services\CompanyProfileService;
use App\Services\LayananService;
use App\Services\NewsService;
use App\Services\ProductService;
use App\Services\PromotionService;

class HomeController extends Controller
{
    public function __construct(
        private readonly BannerService $bannerService,
        private readonly NewsService $newsService,
        private readonly ProductService $productService,
        private readonly PromotionService $promotionService,
        private readonly CompanyProfileService $companyProfileService,
        private readonly LayananService $layananService,
        private readonly BoardMemberService $boardMemberService,
    ) {}

    public function index()
    {
        $banners = $this->bannerService->getHeroBanners();
        $latestNews = $this->newsService->getFeaturedForHome(3);
        $featuredProducts = $this->productService->getLoans()
            ->merge($this->productService->getSavings())
            ->take(3);
        $promotions = $this->promotionService->getActivePromotions()->take(4);
        $companyProfile = $this->companyProfileService->getActive();
        $services = $this->layananService->getActive();
        $komisaris = $this->boardMemberService->getKomisaris();
        $direksi = $this->boardMemberService->getDireksi();

        $heroInfo = $this->promotionService->getHeroInfo();
        
        return view('web.home.index', compact(
            'banners',
            'heroInfo',
            'latestNews',
            'featuredProducts',
            'promotions',
            'companyProfile',
            'services',
            'komisaris',
            'direksi',
        ));
    }
}
