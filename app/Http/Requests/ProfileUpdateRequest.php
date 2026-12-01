<?php

namespace App\Http\Requests;

use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        $user = $this->user();

        $rules = [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ];

        if ($user->hasRole('guest') && $user->guest) {
            $rules += [
                'phone' => ['nullable', 'string', 'max:30'],
                'address' => ['nullable', 'string', 'max:255'],
                'id_type' => ['nullable', Rule::in(Guest::ID_TYPES)],
                'id_number' => ['nullable', 'string', 'max:50'],
            ];
        }

        return $rules;
    }
}