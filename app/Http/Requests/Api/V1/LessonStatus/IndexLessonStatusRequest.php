<?php

namespace App\Http\Requests\Api\V1\LessonStatus;

use Illuminate\Foundation\Http\FormRequest;

class IndexLessonStatusRequest extends FormRequest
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
