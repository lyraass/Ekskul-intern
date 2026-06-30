<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
{
    return [
        'name' => ['required', 'string', 'max:255'],

        'email' => [
            'required',
            'string',
            'email',
            'max:255',
            'regex:/@gmail\.com$/',
            'unique:users,email,' . $this->user()->id,
        ],

        'first_name' => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
        'last_name' => ['nullable', 'regex:/^[A-Za-z\s]+$/'],
        'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
        'gender' => ['nullable', 'in:L,P'],
    ];
}
}
