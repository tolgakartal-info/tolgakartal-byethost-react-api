<?php

namespace App\Http\Requests\Api\V1\LessonStatus;

use Illuminate\Foundation\Http\FormRequest;

class ShowLessonStatusRequest extends FormRequest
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
