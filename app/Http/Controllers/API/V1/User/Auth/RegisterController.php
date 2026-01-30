<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Auth;

use App\Core\DTOs\User\UserDto;
use App\Core\Services\User\UserServices;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Auth\RegisterRequest;
use App\Http\Resources\Auth\AuthTokenResource;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

final class RegisterController extends Controller
{
    public function __construct(private readonly UserServices $userServices) {}

    public function __invoke(RegisterRequest $request): JsonResponse
    {
        try {

            $dto = UserDto::fromRequest($request->validated());

            $user = $this->userServices->store($dto);
            $token = JWTAuth::fromUser($user);
            $resource = new AuthTokenResource([
                'access_token' => $token,
                'user' => $user,
            ]);
        } catch (Exception $exception) {

            return $this->sendFailedResponse(message: $exception->getMessage());

        }

        return $this->sendSuccessResponse(
            message: __('Registered successfully.'),
        data: new AuthTokenResource($resource),
    );
    }

}
