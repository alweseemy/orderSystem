<?php

declare(strict_types=1);

namespace App\Http\Requests\API\V1\User\Profile;

use Illuminate\Foundation\Http\FormRequest;

final class UpdatePasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'current_password' => 'required|current_password',
            'password' => 'required|confirmed|min:8',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
