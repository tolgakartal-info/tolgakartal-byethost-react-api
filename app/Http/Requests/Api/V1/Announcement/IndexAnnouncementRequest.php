<?php

namespace App\Http\Requests\Api\V1\Announcement;

use Illuminate\Foundation\Http\FormRequest;

class IndexAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'grade' => ['nullable', 'string', 'max:191'],
        ];
    }
}
