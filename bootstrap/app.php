<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // 👉 Enable api middleware group (stateless - JWT)
        $middleware->api();
        $middleware->alias([
            'check.session' => \App\Http\Middleware\CheckSession::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {

        // 401 - Unauthorized (JWT, auth)
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Unauthorized',
                ], 401);
            }
        });

        // 400 - Bad Request
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\BadRequestHttpException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Bad Request',
                ], 400);
            }
        });

        // 422 - Validation
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Validation Error',
                    'errors' => $e->errors()
                ], 422);
            }
        });

        // 500 - Server Error
        $exceptions->render(function (\Throwable $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Server Error',
                    'errors' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }
        });

    })->create();

