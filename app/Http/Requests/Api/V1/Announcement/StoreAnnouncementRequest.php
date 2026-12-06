<?php

namespace App\Http\Requests\Api\V1\Announcement;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'grade_id'=> ['required', 'integer', Rule::exists('grades', 'id')],
            'priority_id' => ['required', 'integer', Rule::exists('priorities', 'id')],
            'create_at' => ['required', 'date'],
            'update_at' => ['required', 'date'],
        ];
    }
}