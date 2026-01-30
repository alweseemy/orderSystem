<?php

namespace App\Http\Controllers\API\V1\User\Auth;

use App\Core\Services\Authentication\FirebaseAuthenticationServices;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Auth\SocialRequest;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Log;

class SocialController extends Controller
{
    public function __construct(private readonly FirebaseAuthenticationServices $firebaseAuthenticationServices) {}

    public function __invoke(SocialRequest $request)
    {
        try {

            $user = $this->firebaseAuthenticationServices->setAuth(User::class)->setRequest($request)->authenticate();

        } catch (Exception $exception) {

            Log::error($exception->getMessage());

            return $this->sendFailedResponse($exception->getMessage());

        }

        return $this->sendSuccessResponse(
            data: [
                'user' => UserResource::make($user),
                'access_token' => $user->createToken('Social Token')->plainTextToken,
            ],
            message: __('Success Login')
        );
    }
}
