<?php

declare(strict_types=1);

namespace App\Http\Controllers\API\V1\User\Profile;

use App\Core\Services\User\UserServices;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\User\Profile\UpdateLanguageRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class UpdateLanguageController extends Controller
{
    public function __construct(private readonly UserServices $userServices) {}

    public function __invoke(UpdateLanguageRequest $request): JsonResponse
    {
        return $this->handleRequest(function () use ($request) {

            $this->userServices->updateLanguage(Auth::id(), $request);

            return $this->sendSuccessResponse(message: __('Language updated successfully.'));
        });
    }
}
