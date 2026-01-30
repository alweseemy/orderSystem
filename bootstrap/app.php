<?php

declare(strict_types=1);

use Illuminate\Http\Response;
use App\Http\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use App\Core\Traits\InteractWithResponse;
use App\Exceptions\CustomExceptionHandler;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Auth\AuthenticationException;
use App\Http\Middleware\ApiLanguageMiddleware;
use Illuminate\Validation\ValidationException;
use App\Http\Middleware\CorrelationIdMiddleware;
use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\ApiSecurityHeadersMiddleware;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/apis/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            ApiLanguageMiddleware::class,
            ApiSecurityHeadersMiddleware::class,
            CorrelationIdMiddleware::class,
        ]);
        $middleware->alias([
            'auth' => Authenticate::class,
            'guest' => RedirectIfAuthenticated::class,
        ]);
    })
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->command('telescope:prune --hours=48')->daily();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $handler = new CustomExceptionHandler();

        $exceptions->renderable(function (NotFoundHttpException $e, $request) use ($handler) {
            if ($request->is('api/*')) {
                $message = in_array($e->getMessage(), ['', '0'], true) ? __('Resource not found') : $e->getMessage();

                return $handler->sendFailedResponse($message, 404);
            }
        });

        $exceptions->renderable(function (ModelNotFoundException $e, $request) use ($handler) {
            if ($request->is('api/*')) {
                $model = class_basename($e->getModel());
                $message = __('The requested :model was not found', ['model' => mb_strtolower($model)]);

                return $handler->sendFailedResponse($message, 404);
            }
        });

        $exceptions->renderable(function (MethodNotAllowedHttpException $e, $request) use ($handler) {
            if ($request->is('api/*')) {
                $allowHeader = $e->getHeaders()['Allow'] ?? '';
                $allowedMethods = is_array($allowHeader) ? implode(', ', $allowHeader) : (is_string($allowHeader) ? $allowHeader : 'GET, POST, PUT, DELETE');
                $message = __('Method not allowed. Allowed methods: :methods', ['methods' => $allowedMethods]);

                return $handler->sendFailedResponse($message, 405);
            }
        });

        $exceptions->renderable(function (HttpException $e, $request) use ($handler) {
            if ($request->is('api/*')) {
                $statusCode = $e->getStatusCode();
                $message = match ($statusCode) {
                    403 => __('Access denied'),
                    500 => __('Internal server error'),
                    503 => __('Service unavailable'),
                    default => in_array($e->getMessage(), ['', '0'], true) ? __('An error occurred') : $e->getMessage()
                };

                return $handler->sendFailedResponse($message, $statusCode);
            }
        });

        $exceptions->renderable(function (AuthorizationException $e, $request) use ($handler) {
            if ($request->is('api/*')) {
                $message = in_array($e->getMessage(), ['', '0'], true) ? __('This action is unauthorized') : $e->getMessage();

                return $handler->sendFailedResponse($message, 403);
            }
        });

        $exceptions->renderable(function (ThrottleRequestsException $e, $request) use ($handler) {
            if ($request->is('api/*')) {
                $retryAfter = $e->getHeaders()['Retry-After'] ?? null;
                $message = __('Too many requests. Please try again later.');
                if ($retryAfter) {
                    $message .= ' '.__('Retry after :seconds seconds.', ['seconds' => $retryAfter]);
                }

                $response = $handler->sendFailedResponse($message, Response::HTTP_TOO_MANY_REQUESTS);
                if ($retryAfter) {
                    $response->header('Retry-After', $retryAfter);
                }

                return $response;
            }
        });

        $exceptions->renderable(function (ValidationException $e, $request) use ($handler) {
            if ($request->is('api/*')) {
                $errors = $e->errors();
                $firstError = array_values($errors)[0][0] ?? __('Validation failed');

                return $handler->sendFailedResponse(
                    $firstError,
                    $e->status,
                    null,
                    [
                        'errors' => $errors,
                        'failed_rules' => array_keys($errors),
                    ]
                );
            }
        });

        $exceptions->renderable(function (AuthenticationException $e, $request) use ($handler) {
            if ($request->is('api/*')) {
                $message = in_array($e->getMessage(), ['', '0'], true) ? __('Authentication required') : $e->getMessage();

                return $handler->sendFailedResponse($message, Response::HTTP_UNAUTHORIZED);
            }
        });

        $exceptions->renderable(function (Throwable $e, $request) use ($handler) {
            if ($request->is('api/*') && ! app()->hasDebugModeEnabled()) {
                Log::error('Unhandled API exception', [
                    'exception' => $e::class,
                    'message' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString(),
                    'request_url' => $request->fullUrl(),
                    'request_method' => $request->method(),
                    'request_ip' => $request->ip(),
                    'correlation_id' => $handler->getCorrelationId(),
                ]);

                return $handler->sendFailedResponse(__('An unexpected error occurred. Please try again later.'), 500);
            }
        });

        //Integration::handles($exceptions);
    })
    ->create();
