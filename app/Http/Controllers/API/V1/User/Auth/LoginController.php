<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Auth;

use App\Core\DTOs\Auth\LoginDto;
use App\Core\Services\Authentication\AuthenticationServices;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Auth\LoginRequest;
use App\Http\Resources\Auth\AuthTokenResource;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class LoginController extends Controller
{
    public function __construct(private readonly AuthenticationServices $authenticationServices) {}

    public function __invoke(LoginRequest $request): JsonResponse
    {
        try {
            $dto = LoginDto::fromArray($request->validated());
            $resource=  $this->authenticationServices->authenticate($dto);
            return $this->sendSuccessResponse(
                message: __('Logged in successfully.'),
            data: new AuthTokenResource($resource),
        );

        } catch (Exception $exception) {

            return $this->sendFailedResponse(message: $exception->getMessage());
        }

    }

}
