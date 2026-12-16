<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CarpoolSquadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
<<<<<<< HEAD
            'creator_id'  => ['nullable', 'integer', 'exists:users,id'],
            'name'        => ['required', 'string', 'max:120'],
            'pickup_area' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
=======
            'name' => ['required', 'string', 'max:120'],
            'neighborhood' => ['required', 'string', 'max:150'],
            'pickup_area' => ['required', 'string', 'max:120'],
            'destination' => ['required', 'string', 'max:120'],
>>>>>>> origin/main
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }
}
