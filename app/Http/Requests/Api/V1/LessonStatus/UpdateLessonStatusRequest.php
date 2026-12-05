<?php

namespace App\Http\Requests\Api\V1\LessonStatus;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'content' => ['sometimes', 'nullable', 'string'],
        ];
    }
}
