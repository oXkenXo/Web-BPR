<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\CompanyProfileService;

class TentangKamiController extends Controller
{
    public function __construct(private readonly CompanyProfileService $companyProfileService) {}

    public function index()
    {
        $companyProfile = $this->companyProfileService->getActive();

        return view('web.tentang-kami.index', compact('companyProfile'));
    }
}
