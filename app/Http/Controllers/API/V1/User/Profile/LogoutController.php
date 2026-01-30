<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class LogoutController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return $this->handleRequest(function () {
            Auth::user()->update([
                'device_token' => null,
            ]);

            Auth::user()->tokens()->delete();

            return $this->sendSuccessResponse(message: __('Logout successfully'));
        });
    }
}
