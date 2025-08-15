<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiRequestMiddleware
{

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only apply to API routes
        if ($request->is('api/*')) {
            // Ensure JSON content type
            if (!$response->headers->has('Content-Type')) {
                $response->headers->set('Content-Type', 'application/json');
            }

            // Add API headers
            $response->headers->set('X-API-Version', 'v1');
            $response->headers->set('X-Request-ID', uniqid());

            // Handle empty responses
            if (empty($response->getContent()) && $response->getStatusCode() === 200) {
                $response->setContent(json_encode([
                    'status' => 'success',
                    'message' => 'Request processed successfully',
                    'data' => null
                ]));
            }
        }

        return $response;
    }
}
