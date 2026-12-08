<?php

namespace App\Http\Requests\Api\V1\FileCategory;

use Illuminate\Foundation\Http\FormRequest;

class IndexFileCategoryRequest extends FormRequest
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
