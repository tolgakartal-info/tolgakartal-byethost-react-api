<?php

namespace App\Http\Requests\Api\V1\Priority;

use Illuminate\Foundation\Http\FormRequest;

class DestroyPriorityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Silme islemi icin ek kurala ihtiyac yok
        ];
    }
}
