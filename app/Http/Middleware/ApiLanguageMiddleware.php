<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

final class ApiLanguageMiddleware
{
    private const SUPPORTED_LANGUAGES = ['ar', 'en'];

    private const DEFAULT_LANGUAGE = 'ar';

    public function handle(Request $request, Closure $next)
    {
        $language = self::DEFAULT_LANGUAGE;

        $acceptLanguage = $request->header('Accept-Language');

        if (! empty($acceptLanguage) && in_array($acceptLanguage, self::SUPPORTED_LANGUAGES)) {
            $language = $acceptLanguage;
        }

        App::setLocale($language);

        return $next($request);
    }
}
