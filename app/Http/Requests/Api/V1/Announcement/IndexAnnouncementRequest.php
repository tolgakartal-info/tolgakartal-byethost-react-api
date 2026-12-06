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
            // Query filtrelerini buraya ekleyebilirsiniz
        ];
    }
}
