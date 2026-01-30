<?php

declare(strict_types=1);

namespace App\Http\Requests\API\V1\Auth;

use Illuminate\Foundation\Http\FormRequest;

final class LoginRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'email.required' => __('Email is required.'),
            'email.email'    => __('Please enter a valid email address.'),

            'password.required' => __('Password is required.'),
            'password.string'   => __('Password must be a string.'),
        ];
    }
}
