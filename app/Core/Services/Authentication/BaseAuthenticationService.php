<?php

declare(strict_types=1);

namespace App\Core\Services\Authentication;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Exceptions\ThrottleRequestsException;

abstract class BaseAuthenticationService
{
    public Request $request;

    public ?object $auth = null;

    final public function setRequest(Request $request): static
    {
        $this->request = $request;

        return $this;
    }

    final public function setAuth($auth): static
    {
        $this->auth = new $auth();

        return $this;
    }

    final public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this->request));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        $message = trans('auth.throttle', [
            'seconds' => $seconds,
            'minutes' => ceil($seconds / 60),
        ]);

        throw new ThrottleRequestsException($message);
    }

    final public function throttleKey(): string
    {
        return Str::lower($this->request->string('phone')->toString().'|'.$this->request->ip());
    }
}
