<?php

namespace App\Http\Requests\Api\V1\Priority;

use Illuminate\Foundation\Http\FormRequest;

class ShowPriorityRequest extends FormRequest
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
