<?php

declare(strict_types=1);

namespace App\Http\Requests\API\V1\User\Order;

use Illuminate\Foundation\Http\FormRequest;

final class OrderUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],

            'items.*.product_name' => ['required', 'string', 'max:255'],
            'items.*.quantity'     => ['required', 'integer', 'min:1'],
            'items.*.price'        => ['required', 'numeric', 'min:0.01'],
            'items.*.options'      => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => __('Items are required.'),
            'items.array'    => __('Items must be an array.'),
            'items.min'      => __('You must add at least one item.'),
            'items.*.product_name.required' => __('Product name is required.'),
            'items.*.product_name.string'   => __('Product name must be a string.'),
            'items.*.product_name.max'      => __('Product name is too long.'),
            'items.*.quantity.required' => __('Quantity is required.'),
            'items.*.quantity.integer'  => __('Quantity must be an integer.'),
            'items.*.quantity.min'      => __('Quantity must be at least 1.'),
            'items.*.price.required' => __('Price is required.'),
            'items.*.price.numeric'  => __('Price must be a number.'),
            'items.*.price.min'      => __('Price must be at least 0.01.'),
            'items.*.options.array'  => __('Options must be an array.'),
        ];
    }
}
