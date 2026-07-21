<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\CompanyProfileObserver;
use App\Traits\HasImage;
use App\Traits\HasSeo;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(CompanyProfileObserver::class)]
class CompanyProfile extends Model
{
    use HasImage, HasSeo, HasStatus;

    protected $fillable = [
        'title',
        'content',
        'vision',
        'mission',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
