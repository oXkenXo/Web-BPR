<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\MediaType;
use App\Models\EForm;
use Illuminate\Http\UploadedFile;

class EFormService
{
    public function __construct(private readonly FileUploadService $files) {}

    /**
     * @param  array<string, UploadedFile|null>  $attachments  keyed by MediaType value (ktp, selfie, supporting_document)
     */
    public function submitForm(array $data, array $attachments = []): EForm
    {
        $eForm = EForm::create($data);

        foreach ($attachments as $type => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $path = $this->files->upload($file, 'eform-attachments');

            $eForm->media()->create([
                'type' => MediaType::from($type),
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        return $eForm;
    }
}
