<?php

namespace App\Http\Requests\Api\V1\Lesson;

use Illuminate\Foundation\Http\FormRequest;

class IndexLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
        //'term_id' => ['required', 'integer', 'exists:terms,id'],
        'grade_id' => ['required', 'integer', 'exists:grades,id'],
        //'lesson_status_id' => ['required', 'integer', 'exists:lesson_status,id'],
        ];
    }
}
