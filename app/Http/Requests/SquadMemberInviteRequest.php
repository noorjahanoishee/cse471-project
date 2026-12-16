<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SquadMemberInviteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'buddy_id'     => ['nullable', 'integer', 'exists:buddies,id'],
            'user_id'      => ['nullable', 'integer', 'exists:users,id'],
            'member_name'  => ['required_without_all:buddy_id,user_id', 'nullable', 'string', 'max:255'],
            'member_phone' => ['nullable', 'string', 'max:20'],
            'role'         => ['nullable', 'in:leader,member'],
        ];
    }
}
