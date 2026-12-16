<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BuddyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id'     => ['nullable', 'integer', 'exists:users,id'],
            'name'        => ['required', 'string', 'max:255'],
            'phone'       => ['required', 'string', 'max:20'],
            'pickup_area' => ['required', 'string', 'max:255'],
            'is_trusted'  => ['nullable', 'boolean'],
        ];
    }
}
