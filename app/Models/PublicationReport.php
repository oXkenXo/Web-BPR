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

    public function getFileSizeAttribute(): string
    {
        if ($this->pdf_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->pdf_path)) {
            $bytes = \Illuminate\Support\Facades\Storage::disk('public')->size($this->pdf_path);
            if ($bytes >= 1048576) {
                return number_format($bytes / 1048576, 2) . ' mb';
            } elseif ($bytes >= 1024) {
                return number_format($bytes / 1024, 2) . ' kb';
            } elseif ($bytes > 1) {
                return $bytes . ' bytes';
            } elseif ($bytes == 1) {
                return $bytes . ' byte';
            } else {
                return '0 bytes';
            }
        }
        return 'N/A';
    }
}
