<?php

namespace App\Http\Requests\Api\V1\Term;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTermRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'year_range' => ['sometimes','nullable', 'string', 'max:255'],
            'name' => ['sometimes','required', 'string', 'max:255'],
        ];
    }
}
