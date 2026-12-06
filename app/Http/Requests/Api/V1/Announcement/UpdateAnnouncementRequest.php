<?php

namespace App\Http\Requests\Api\V1\Announcement;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnouncementRequest extends FormRequest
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
            'title' => ['sometimes','required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'priority_id' => ['sometimes','required', 'integer', Rule::exists('priorities', 'id')],
            'create_at' => ['required', 'date'],
            'update_at' => ['required', 'date'],
        ];
    }
}
