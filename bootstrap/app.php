<?php

use Illuminate\Http\Request;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->renderable(function (NotFoundHttpException $e, Request $request) {
            $request->headers->set('Accept', 'application/json');

            return response()->json([
                'success' => false,
                'message' => 'Resource not found',
                'error' => 'Data Not Found'
            ], 404);
        });

        // Handle all other exceptions
        $exceptions->renderable(function (Throwable $e, Request $request) {
            // Force JSON for all exceptions
            $request->headers->set('Accept', 'application/json');

            // Get the status code (default to 500 if not available)
            $statusCode = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => class_basename($e),
                'status_code' => $statusCode
            ], $statusCode);
        });
    })->create();