<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\BoardMemberType;
use App\Models\BoardMember;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class BoardMemberService
{
    public function getKomisaris(): Collection
    {
        return Cache::remember('board-members.komisaris', 3600, function () {
            return BoardMember::active()
                ->where('type', BoardMemberType::KOMISARIS)
                ->orderBy('sort_order')
                ->get();
        });
    }

    public function getDireksi(): Collection
    {
        return Cache::remember('board-members.direksi', 3600, function () {
            return BoardMember::active()
                ->where('type', BoardMemberType::DIREKSI)
                ->orderBy('sort_order')
                ->get();
        });
    }
}
