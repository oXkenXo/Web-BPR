<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use App\Services\PromotionService;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function __construct(private readonly PromotionService $promotionService) {}

    public function index()
    {
        $promotions = $this->promotionService->getActivePromotions();
        return view('web.promotions.index', compact('promotions'));
    }

    public function show(string $slug)
    {
        $promotion = Promotion::active()->where('slug', $slug)->firstOrFail();
        return view('web.promotions.show', compact('promotion'));
    }
}
