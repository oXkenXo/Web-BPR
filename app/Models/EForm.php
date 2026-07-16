<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EFormStatus;
use App\Enums\ProductType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EForm extends Model
{
    protected $table = 'e_forms';

    protected $fillable = [
        'type',
        'product_id',
        'full_name',
        'nik',
        'phone',
        'email',
        'address',
        'occupation',
        'income',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
            'status' => EFormStatus::class,
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
