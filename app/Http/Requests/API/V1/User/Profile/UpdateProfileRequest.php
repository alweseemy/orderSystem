<?php

declare(strict_types=1);

namespace App\Http\Requests\API\V1\User\Profile;

use Auth;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateProfileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email:rfc,dns|unique:users,email,'.Auth::id(),
            'province_id' => ! Auth::user()->is_complete_profile ? 'required|exists:provinces,id' : 'nullable',
            'region_id' => ! Auth::user()->is_complete_profile ? 'required|exists:regions,id' : 'nullable',
            'gender' => 'required|string|in:male,female',
            'birth_date' => 'required|date|before:today',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'name.required' => __('The name field is required'),
            'name.string' => __('The name field must be a string'),
            'name.max' => __('The name field must be less than 255 characters'),
            'province_id.required' => __('The province field is required'),
            'province_id.exists' => __('The province field must be an existing province'),
            'region_id.required' => __('The region field is required'),
            'region_id.exists' => __('The region field must be an existing region'),
            'gender.required' => __('The gender field is required'),
            'gender.string' => __('The gender field must be a string'),
            'gender.in' => __('The gender field must be either male or female'),
            'birth_date.required' => __('The birth date field is required'),
            'birth_date.date' => __('The birth date field must be a date'),
            'birth_date.before' => __('The birth date field must be before today'),
            'profile_image.nullable' => __('The profile image field is nullable'),
            'profile_image.image' => __('The profile image field must be an image'),
            'profile_image.mimes' => __('The profile image field must be a file of type: jpeg, png, jpg, gif, svg'),
            'profile_image.max' => __('The profile image field must be less than 2048 kilobytes'),
            'email.nullable' => __('The email field is nullable'),
            'email.email' => __('The email field must be a valid email address'),
            'email.unique' => __('The email field must be unique'),
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'email' => mb_strtolower($this->input('email')),
        ]);
    }
}
