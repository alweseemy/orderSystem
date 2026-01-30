<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Profile;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class MeController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return $this->handleRequest(function () {
            return $this->sendSuccessResponse(UserResource::make(Auth::user()));
        });
    }

}
