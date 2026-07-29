<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\BoardMemberType;
use App\Models\BoardMember;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class BoardMemberService
{
    public function getAll(): Collection
    {
        return Cache::remember('board-members.all', 3600, function () {
            return BoardMember::active()
                ->orderBy('sort_order')
                ->get();
        });
    }
}
