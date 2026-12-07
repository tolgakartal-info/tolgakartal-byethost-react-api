<?php

namespace App\Http\Requests\Api\V1\Term;

use Illuminate\Foundation\Http\FormRequest;

class StoreTermRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'year_range' => ['nullable', 'string'],
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
