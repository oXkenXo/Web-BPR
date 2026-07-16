<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
