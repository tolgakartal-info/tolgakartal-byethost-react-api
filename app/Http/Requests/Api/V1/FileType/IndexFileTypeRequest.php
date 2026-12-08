<?php

namespace App\Http\Requests\Api\V1\FileType;

use Illuminate\Foundation\Http\FormRequest;

class IndexFileTypeRequest extends FormRequest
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
