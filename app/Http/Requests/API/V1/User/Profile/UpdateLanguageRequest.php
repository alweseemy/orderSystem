<?php

declare(strict_types=1);

namespace App\Http\Requests\API\V1\User\Profile;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateLanguageRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'default_lang' => 'required|in:ar,en',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
