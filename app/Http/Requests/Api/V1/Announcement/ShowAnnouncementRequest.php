<?php

namespace App\Http\Requests\Api\V1\Announcement;

use Illuminate\Foundation\Http\FormRequest;

class ShowAnnouncementRequest extends FormRequest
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
