<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\LayananService;

class LayananController extends Controller
{
    public function __construct(private readonly LayananService $layananService) {}

    public function index()
    {
        $services = $this->layananService->getActive();

        return view('web.layanan.index', compact('services'));
    }

    public function show($slug)
    {
        $service = \App\Models\Service::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('web.layanan.show', compact('service'));
    }
}
