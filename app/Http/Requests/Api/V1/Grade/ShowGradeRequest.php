<?php

namespace App\Http\Requests\Api\V1\Grade;

use Illuminate\Foundation\Http\FormRequest;

class ShowGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Gerekirse parametre kurallarini buraya ekleyebilirsiniz
        ];
    }
}
