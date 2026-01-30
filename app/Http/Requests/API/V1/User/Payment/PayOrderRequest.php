<?php
/**
 * Created by PhpStorm.
 * User: SAMA
 * Date: 1/30/2026
 * Time: 3:30 PM
 */
namespace App\Http\Requests\API\V1\User\Payment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PayOrderRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'gateway' => ['required', 'string', Rule::in(['stripe', 'paypal'])],
            'idempotency_key' => ['nullable', 'string', 'max:80'],
            'currency' => ['nullable', 'string', 'size:3'],
        ];
    }
}
