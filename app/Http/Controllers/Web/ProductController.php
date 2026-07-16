<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function index(string $type)
    {
        abort_unless(in_array($type, ['loan', 'saving']), 404);
        
        $products = $type === 'loan' 
            ? $this->productService->getLoans() 
            : $this->productService->getSavings();

        return view('web.products.index', compact('products', 'type'));
    }

    public function show(string $type, string $slug)
    {
        $product = Product::active()->where('slug', $slug)->firstOrFail();
        return view('web.products.show', compact('product'));
    }
}
