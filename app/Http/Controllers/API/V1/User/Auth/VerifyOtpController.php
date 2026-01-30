<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Auth;

use App\Core\Services\Authentication\VerificationServices;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Auth\VerifyPasswordRequest;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;

final class VerifyOtpController extends Controller
{
    public function __construct(private readonly VerificationServices $verificationServices) {}

    public function __invoke(VerifyPasswordRequest $request): JsonResponse
    {
        try {

            $user = $this
                ->verificationServices
                ->setAuth(auth: User::class)
                ->setRequest(request: $request)
                ->verify();

        } catch (Exception $exception) {

            return $this->sendFailedResponse(message: $exception->getMessage());
        }

        return $this->sendSuccessResponse(
            data: [
                'user' => UserResource::make($user),
                'access_token' => $user->createToken('Verify Otp Token')->plainTextToken,
            ],
            message: __('Success Verification'),
        );
    }
}
