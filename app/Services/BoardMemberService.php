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
            $members = BoardMember::active()
                ->orderBy('sort_order')
                ->get();

            if ($members->isEmpty()) {
                return collect([
                    (object)['name' => 'Drs. H. Idat Mustari Sutarya, S.H., M.H', 'position' => 'Komisaris Utama', 'type' => 'komisaris', 'image_url' => asset('media/komisaris utama.png')],
                    (object)['name' => 'Firman Budiawan, S.H., M.H.', 'position' => 'Komisaris Independen', 'type' => 'komisaris', 'image_url' => asset('media/komisaris independen.png')],
                    (object)['name' => 'H. Uya Mulyana, S.H.I.', 'position' => 'Komisaris Independen', 'type' => 'komisaris', 'image_url' => asset('media/komisaris independen2.png')],
                    (object)['name' => 'Ir. H. Aep Hendar Cahyad, M.H', 'position' => 'Direktur Utama', 'type' => 'direksi', 'image_url' => asset('media/Ir. H. Aep Hendar Cahyad, M.H.png')],
                    (object)['name' => 'Evi Yulianti, S.T.', 'position' => 'Direktur Kepatuhan', 'type' => 'direksi', 'image_url' => asset('media/Evi Yulianti, S.T..png')],
                    (object)['name' => 'Roni Maryono, S.E.', 'position' => 'Direktur Operasional', 'type' => 'direksi', 'image_url' => asset('media/Roni Maryono, S.E..png')],
                ]);
            }

            return $members;
        });
    }
}
