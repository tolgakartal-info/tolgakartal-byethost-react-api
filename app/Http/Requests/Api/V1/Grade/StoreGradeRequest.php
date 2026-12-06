<?php

namespace App\Http\Requests\Api\V1\Grade;

use Illuminate\Foundation\Http\FormRequest;

class StoreGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string'],
            'slug'=> ['required', 'string', 'max:255'],
        ];
    }
}
