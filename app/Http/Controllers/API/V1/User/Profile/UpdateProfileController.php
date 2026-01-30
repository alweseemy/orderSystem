<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Profile;

use App\Core\DTOs\User\UserDto;
use App\Core\Services\User\UserServices;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\User\Profile\UpdateProfileRequest;
use App\Http\Resources\User\UserResource;
use Exception;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

final class UpdateProfileController extends Controller
{
    public function __construct(private readonly UserServices $userServices) {}

    public function __invoke(UpdateProfileRequest $request): JsonResponse
    {
        try {

            $dto = UserDto::fromRequest($request->validated());

            $user = $this->userServices->update($dto, Auth::id());

        } catch (Exception $exception) {

            Log::error($exception->getMessage());

            return $this->sendFailedResponse($exception->getMessage());

        }

        return $this->sendSuccessResponse(data: UserResource::make($user), message: __('Profile updated successfully.'));
    }
}
