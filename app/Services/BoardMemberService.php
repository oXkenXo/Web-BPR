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
            $members = BoardMember::active()
                ->where('type', BoardMemberType::KOMISARIS)
                ->orderBy('sort_order')
                ->get();

            if ($members->isEmpty()) {
                return collect([
                    (object)['name' => 'Drs. H. Idat Mustari Sutarya, S.H., M.H', 'position' => 'Komisaris Utama', 'image_url' => asset('media/komisaris utama.png')],
                    (object)['name' => 'Firman Budiawan, S.H., M.H.', 'position' => 'Komisaris Independen', 'image_url' => asset('media/komisaris independen.png')],
                    (object)['name' => 'H. Uya Mulyana, S.H.I.', 'position' => 'Komisaris Independen', 'image_url' => asset('media/komisaris independen2.png')],
                ]);
            }

            return $members;
        });
    }

    public function getDireksi(): Collection
    {
        return Cache::remember('board-members.direksi', 3600, function () {
            $members = BoardMember::active()
                ->where('type', BoardMemberType::DIREKSI)
                ->orderBy('sort_order')
                ->get();

            if ($members->isEmpty()) {
                return collect([
                    (object)['name' => 'Ir. H. Aep Hendar Cahyad, M.H', 'position' => 'Direktur Utama', 'image_url' => asset('media/Ir. H. Aep Hendar Cahyad, M.H.png')],
                    (object)['name' => 'Evi Yulianti, S.T.', 'position' => 'Direktur Kepatuhan', 'image_url' => asset('media/Evi Yulianti, S.T..png')],
                    (object)['name' => 'Roni Maryono, S.E.', 'position' => 'Direktur Operasional', 'image_url' => asset('media/Roni Maryono, S.E..png')],
                ]);
            }

            return $members;
        });
    }
}
