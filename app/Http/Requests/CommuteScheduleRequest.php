<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommuteScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
<<<<<<< HEAD
            'user_id'        => ['nullable', 'integer', 'exists:users,id'],
            'day_of_week'    => ['required', 'in:Saturday,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Daily'],
            'departure_time' => ['required', 'date_format:H:i'],
            'return_time'    => ['nullable', 'date_format:H:i'],
            'pickup_point'   => ['required', 'string', 'max:255'],
            'destination'    => ['required', 'string', 'max:255'],
            'notes'          => ['nullable', 'string', 'max:255'],
=======
            'day_of_week' => ['required', 'string', 'max:40'],
            'departure_time' => ['required', 'date_format:H:i'],
            'return_time' => ['nullable', 'date_format:H:i'],
            'pickup_point' => ['required', 'string', 'max:120'],
            'destination' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:255'],
>>>>>>> origin/main
        ];
    }
}
