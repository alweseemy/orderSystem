<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Core\Traits\InteractWithResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class CheckUserMiddleware
{
    use InteractWithResponse;

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->status !== 1) {
            Auth::user()->tokens()->delete();

            return $this->sendFailedResponse(message: __('Your account is not active. Please contact the administrator.'));
        }

        return $next($request);
    }
}
