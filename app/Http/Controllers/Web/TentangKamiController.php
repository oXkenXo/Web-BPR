<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BoardMemberService;
use App\Services\CompanyProfileService;

class TentangKamiController extends Controller
{
    public function __construct(
        private readonly CompanyProfileService $companyProfileService,
        private readonly BoardMemberService $boardMemberService,
    ) {}

    public function index()
    {
        $companyProfile = $this->companyProfileService->getActive();
        $komisaris = $this->boardMemberService->getKomisaris();
        $direksi = $this->boardMemberService->getDireksi();

        return view('web.tentang-kami.index', compact('companyProfile', 'komisaris', 'direksi'));
    }
}
