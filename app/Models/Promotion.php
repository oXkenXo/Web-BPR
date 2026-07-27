<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PromotionStatus;
use App\Observers\PromotionObserver;
use App\Traits\HasImage;
use App\Traits\HasSeo;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[ObservedBy(PromotionObserver::class)]
class Promotion extends Model
{
    use HasImage, HasSeo, HasSlug, HasStatus;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image_path',
        'start_date',
        'end_date',
        'is_active',
        'show_on_home',
        'features',
        'button_1_label',
        'button_1_url',
        'button_2_label',
        'button_2_url',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'features' => 'array',
        ];
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }
}
