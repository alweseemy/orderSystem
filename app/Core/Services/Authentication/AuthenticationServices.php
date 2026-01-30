<?php

declare(strict_types=1);

namespace App\Core\Services\Authentication;

use App\Core\DTOs\Auth\LoginDto;
use Exception;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;

final class AuthenticationServices
{
    public function authenticate(LoginDto $dto): array
    {
        $key = $this->throttleKey($dto->email);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw new Exception(
                __('Too many login attempts. Try again in :seconds seconds.', [
                    'seconds' => $seconds,
                ])
            );
        }

        $credentials = [
            'email' => $dto->email,
            'password' => $dto->password,
        ];

        $token = JWTAuth::attempt($credentials);

        if (!$token) {
            RateLimiter::hit($key, 60);

            throw new Exception(__('Invalid email or password'));
        }
        RateLimiter::clear($key);

        $user = auth('api')->user();

        return [
            'access_token' => $token,
            'user' => $user,
        ];
    }

    private function throttleKey(string $email): string
    {
        return Str::lower($email).'|'.request()->ip();
    }
}
