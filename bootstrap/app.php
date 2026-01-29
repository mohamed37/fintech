<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Exception\RouteNotFoundException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, $request) {
            Log::info('API Request', [
                'errorMessage' => $e->getMessage(),
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
            ]);
        });
        $exceptions->render(function (RouteNotFoundException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'key' => 'fail',
                    'msg' => $e->getMessage(),
                ], 422);
            }
        });
        $exceptions->render(function (RouteNotFoundException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'key' => 'fail',
                    'msg' => $e->getMessage(),
                ], 422);
            }
        });
        $exceptions->render(function (ErrorException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'key' => 'fail',
                    'msg' => 'undefined array',
                ],500);
            }
        });
        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'key' => 'fail',
                    'msg' => $e->validator->errors()->first(),
                ], 422);
            }
        });
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'key' => 'unauthenticated',
                    'msg' => 'Token is missing or invalid. Please login.',
                ], 500);
            }
        });
        $exceptions->render(function (\Symfony\Component\Routing\Exception\RouteNotFoundException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'key' => 'fail',
                    'msg' => 'The requested endpoint was not found or requires authentication headers.',
                ],500);
            }
        });
    })->create();
