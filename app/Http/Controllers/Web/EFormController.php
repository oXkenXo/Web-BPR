<?php

namespace App\Http\Controllers\Web;

use App\Enums\ProductType;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\EFormService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class EFormController extends Controller
{
    public function __construct(private readonly EFormService $eFormService) {}

    public function create()
    {
        $products = Product::active()->get();
        return view('web.eform.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', new Enum(ProductType::class)],
            'product_id' => ['required', 'exists:products,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'size:16'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['required', 'string'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'income' => ['nullable', 'string', 'max:255'],
        ]);

        $this->eFormService->submitForm($validated);

        return back()->with('success', 'Formulir berhasil dikirim. Petugas kami akan segera menghubungi Anda.');
    }
}
