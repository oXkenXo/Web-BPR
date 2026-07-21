<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\BoardMemberService;

class BoardMemberController extends Controller
{
    public function __construct(private readonly BoardMemberService $boardMemberService) {}

    public function index()
    {
        $komisaris = $this->boardMemberService->getKomisaris();
        $direksi = $this->boardMemberService->getDireksi();

        return view('web.tentang-kami.pengurus', compact('komisaris', 'direksi'));
    }
}
