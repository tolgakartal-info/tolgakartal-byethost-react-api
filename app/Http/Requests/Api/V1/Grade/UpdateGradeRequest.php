<?php

namespace App\Http\Requests\Api\V1\Grade;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes','required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string'],
            'slug'=> ['sometimes','required', 'string', 'max:255'],
        ];
    }
}
