<?php

declare(strict_types=1);

namespace App\Core\Traits;

use App\Core\Helpers\Pagination\CustomPaginator;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

trait InteractWithResponse
{
    public function sendSuccessResponse(array|JsonResource|Collection $data = [], ?string $message = null, ?int $code = 200, ?string $direct = null): JsonResponse
    {
        $responseData = [
            'ok' => true,
            'code' => $code,
            'message' => $message,
            'timestamp' => now()->toISOString(),
            'correlation_id' => $this->getCorrelationId(),
            'direct' => $direct,
            'data' => $data,
        ];

        return response()->json($responseData, $code)
            ->header('X-Correlation-ID', $this->getCorrelationId());
    }

    public function sendFailedResponse(?string $message = null, $code = 400, ?string $direct = null, ?array $errors = null): JsonResponse
    {
        $responseData = [
            'ok' => false,
            'code' => $code,
            'message' => $message,
            'direct' => $direct,
            'timestamp' => now()->toISOString(),
            'correlation_id' => $this->getCorrelationId(),
            'data' => null,
            'errors' => $errors,
        ];

        return response()->json($responseData, $code)->header('X-Correlation-ID', $this->getCorrelationId());
    }

    public function sendPaginatedResponse($resource, int $code = Response::HTTP_OK, ?string $message = null, ?string $direct = null): JsonResponse
    {
        if (is_null($message)) {
            $message = Response::$statusTexts[$code];
        }

        $paginator = new CustomPaginator(
            items: $resource->items(),
            total: $resource->total(),
            perPage: $resource->perPage(),
            currentPage: $resource->currentPage(),
            options: [
                'code' => $code,
                'message' => $message,
                'direct' => $direct,
                'timestamp' => now()->toISOString(),
                'correlation_id' => $this->getCorrelationId(),
            ]
        );

        return response()->json($paginator, $code)
            ->header('X-Correlation-ID', $this->getCorrelationId());
    }

    public function sendCachedResponse(string $key, callable $callback, int $ttl = 3600, ?string $message = null): JsonResponse
    {
        $data = Cache::remember($key, $ttl, $callback);

        return $this->sendSuccessResponse($data, $message);
    }

    public function paginationRules(): array
    {
        return [
            'page' => 'nullable|integer|min:1',
            'perPage' => 'nullable|integer|min:1|max:50',
        ];
    }

    public function getCorrelationId(): string
    {
        return request()->attributes->get('correlation_id') ?? request()->header('X-Correlation-ID') ?? Str::uuid()->toString();
    }

    public function sendValidationErrorResponse(array $errors, ?string $message = null): JsonResponse
    {
        return $this->sendFailedResponse(
            message: $message ?? __('The given data was invalid.'),
            code: Response::HTTP_UNPROCESSABLE_ENTITY,
            errors: $errors
        );
    }

    public function sendNotFoundResponse(?string $message = null): JsonResponse
    {
        return $this->sendFailedResponse(
            message: $message ?? __('Resource not found.'),
            code: Response::HTTP_NOT_FOUND
        );
    }

    public function sendInternalServerErrorResponse(?string $message = null): JsonResponse
    {
        return $this->sendFailedResponse(
            message: $message ?? __('Internal server error.'),
            code: Response::HTTP_INTERNAL_SERVER_ERROR
        );
    }

    public function sendUnauthorizedResponse(?string $message = null): JsonResponse
    {
        return $this->sendFailedResponse(
            message: $message ?? __('Unauthorized.'),
            code: Response::HTTP_UNAUTHORIZED
        );
    }

    public function sendForbiddenResponse(?string $message = null): JsonResponse
    {
        return $this->sendFailedResponse(
            message: $message ?? __('Forbidden.'),
            code: Response::HTTP_FORBIDDEN
        );
    }

    public function sendBadRequestResponse(?string $message = null): JsonResponse
    {
        return $this->sendFailedResponse(
            message: $message ?? __('Bad request.'),
            code: Response::HTTP_BAD_REQUEST
        );
    }

    protected function addCorrelationIdToResponse(array $data): array
    {
        return array_merge($data, [
            'correlation_id' => $this->getCorrelationId(),
        ]);
    }

    protected function handleRequest(callable $callback, ?string $context = null)
    {
        $context ??= $this->getSmartContext();
        $correlationId = $this->getCorrelationId();

        Log::shareContext(['correlation_id' => $correlationId]);

        Log::info(__('Request started'), [
            'context' => $context,
            'correlation_id' => $correlationId,
            'user_id' => Auth::id(),
            'request_url' => request()->fullUrl(),
            'request_method' => request()->method(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        try {
            $result = $callback();

            Log::info(__('Request completed successfully'), [
                'context' => $context,
                'correlation_id' => $correlationId,
                'response_code' => $result->getStatusCode(),
            ]);

            return $result;
        } catch (ValidationException $exception) {
            $this->logError($exception, $context, $correlationId);

            return $this->sendValidationErrorResponse($exception->errors(), $exception->getMessage());
        } catch (ModelNotFoundException $exception) {
            $this->logError($exception, $context, $correlationId);

            return $this->sendNotFoundResponse($exception->getMessage());
        } catch (Exception $exception) {
            $this->logError($exception, $context, $correlationId);

            return $this->sendFailedResponse($exception->getMessage());
        }
    }

    private function getAutoContext(): string
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 4);

        $callingMethod = null;
        $controllerClass = null;

        foreach ($trace as $frame) {
            if (isset($frame['class']) &&
                str_ends_with($frame['class'], 'Controller') &&
                $frame['function'] !== 'handleRequest' &&
                $frame['function'] !== 'getAutoContext' &&
                $frame['function'] !== 'logError') {

                $callingMethod = $frame['function'];
                $controllerClass = $frame['class'];
                break;
            }
        }

        if ($callingMethod && $controllerClass) {
            $controllerName = class_basename($controllerClass);
            $controllerName = str_replace('Controller', '', $controllerName);

            $methodName = $this->formatMethodName($callingMethod);

            return "{$controllerName}::{$methodName}";
        }

        return __('Unknown Operation');
    }

    private function formatMethodName(string $methodName): string
    {
        $formatted = Str::snake($methodName);
        $formatted = str_replace('_', ' ', $formatted);

        return Str::title($formatted);
    }

    private function logError(Exception $exception, string $context, ?string $correlationId = null): void
    {
        $correlationId ??= $this->getCorrelationId();

        $logData = [
            'correlation_id' => $correlationId,
            'context' => $context,
            'exception_type' => $exception::class,
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'user_id' => Auth::id(),
            'request_url' => request()->fullUrl(),
            'request_method' => request()->method(),
            'request_data' => request()->except(['password', 'token', 'secret']),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ];

        Log::error(__('Operation failed: :context', ['context' => $context]), $logData);
    }

    private function getSmartContext(): string
    {
        $routeName = request()->route()?->getName();

        if ($routeName) {
            $parts = explode('.', (string) $routeName);
            $formatted = array_map(fn (string $part) => Str::title(str_replace(['-', '_'], ' ', $part)), $parts);

            return implode(' → ', $formatted);
        }

        return $this->getAutoContext();
    }
}
