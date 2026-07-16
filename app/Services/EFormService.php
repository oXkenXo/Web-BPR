<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\EForm;

class EFormService
{
    public function submitForm(array $data): EForm
    {
        return EForm::create($data);
    }
}
