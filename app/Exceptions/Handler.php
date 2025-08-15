<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            Log::info('Calling render method for API request');
            return $this->handleApiException($request, $exception);
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            if ($request->is('logout')) {
                return redirect('/login');
            }
        }
    }

    /**
     * Handle API exceptions and return JSON responses
     */
    function handleApiException(Request $request, Throwable $exception): JsonResponse
    {
        // Validation errors (422)
        if ($exception instanceof ValidationException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'data' => null,
                'errors' => $exception->errors()
            ], 422);
        }

        // Authentication errors (401)
        if ($exception instanceof AuthenticationException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Authentication required',
                'data' => null,
                'error' => 'You must be authenticated to access this resource'
            ], 401);
        }

        // Authorization errors (403)
        if ($exception instanceof AuthorizationException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forbidden',
                'data' => null,
                'error' => 'You do not have permission to access this resource'
            ], 403);
        }

        // Model not found (404)
        if ($exception instanceof ModelNotFoundException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Resource not found',
                'data' => null,
                'error' => 'The requested resource could not be found'
            ], 404);
        }

        // Route not found (404)
        if ($exception instanceof NotFoundHttpException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Endpoint not found',
                'data' => null,
                'error' => 'The requested endpoint does not exist'
            ], 404);
        }

        // Method not allowed (405)
        if ($exception instanceof MethodNotAllowedHttpException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Method not allowed',
                'data' => null,
                'error' => 'The HTTP method used is not allowed for this endpoint'
            ], 405);
        }

        // Database/Query errors (500)
        if ($exception instanceof QueryException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Database error',
                'data' => null,
                'error' => config('app.debug')
                    ? $exception->getMessage()
                    : 'A database error occurred'
            ], 500);
        }

        // HTTP exceptions (4xx, 5xx)
        if ($exception instanceof HttpException) {
            return response()->json([
                'status' => 'error',
                'message' => $this->getHttpErrorMessage($exception->getStatusCode()),
                'data' => null,
                'error' => $exception->getMessage() ?: 'HTTP error occurred'
            ], $exception->getStatusCode());
        }

        // General exceptions (500)
        return response()->json([
            'status' => 'error',
            'message' => 'Internal server error',
            'data' => null,
            'error' => config('app.debug')
                ? $exception->getMessage()
                : 'An unexpected error occurred'
        ], 500);
    }

    /**
     * Get human-readable HTTP error messages
     */
    private function getHttpErrorMessage(int $statusCode): string
    {
        $messages = [
            400 => 'Bad Request',
            401 => 'Unauthorized',
            403 => 'Forbidden',
            404 => 'Not Found',
            405 => 'Method Not Allowed',
            408 => 'Request Timeout',
            422 => 'Unprocessable Entity',
            429 => 'Too Many Requests',
            500 => 'Internal Server Error',
            502 => 'Bad Gateway',
            503 => 'Service Unavailable',
            504 => 'Gateway Timeout'
        ];

        return $messages[$statusCode] ?? 'HTTP Error';
    }

    /**
     * Convert an authentication exception into a response.
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Authentication required',
                'data' => null,
                'error' => 'You must be authenticated to access this resource'
            ], 401);
        }

        return redirect()->guest(route('login.form'));
    }
}
