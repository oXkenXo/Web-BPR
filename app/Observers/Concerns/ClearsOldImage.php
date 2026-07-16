<?php

declare(strict_types=1);

namespace App\Observers\Concerns;

use App\Services\FileUploadService;
use Illuminate\Database\Eloquent\Model;

/**
 * Shared by observers of models with a single image_path column. Deletes the
 * previous file from disk whenever it is replaced or the record is removed,
 * so storage/app/public never accumulates orphaned uploads.
 */
trait ClearsOldImage
{
    public function __construct(protected readonly FileUploadService $files) {}

    protected function replaceImage(Model $model, string $column = 'image_path'): void
    {
        if ($model->isDirty($column) && $model->getOriginal($column)) {
            $this->files->delete($model->getOriginal($column));
        }
    }

    protected function removeImage(Model $model, string $column = 'image_path'): void
    {
        $this->files->delete($model->{$column});
    }
}
