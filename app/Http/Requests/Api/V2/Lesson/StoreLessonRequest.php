<?php

namespace App\Http\Requests\Api\V2\Lesson;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [ 
            'grade_id' => ['required', 'integer'], 
            'title' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'], 
            'lesson_status_id' => ['required', 'integer'], 
        ];
    }
}
