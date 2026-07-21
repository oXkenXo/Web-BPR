<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\PublicationReportObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(PublicationReportObserver::class)]
class PublicationReport extends Model
{
    protected $fillable = [
        'title',
        'year',
        'period',
        'pdf_path',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'published_at' => 'datetime',
        ];
    }
}
