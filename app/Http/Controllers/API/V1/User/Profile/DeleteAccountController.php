<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class DeleteAccountController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return $this->handleRequest(function () {

            Auth::user()->tokens()->delete();

            Auth::user()->forceDelete();

            return $this->sendSuccessResponse(message: __('Account deleted successfully'));
        });

    }
}
