<?php

namespace App\Http\Requests\Api\V1\Download;

use Illuminate\Foundation\Http\FormRequest;

class IndexDownloadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Query filtrelerini buraya ekleyebilirsiniz
        ];
    }
}
