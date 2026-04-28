<?php

use App\Enums\ErrorCode;
use App\Http\Middleware\AccessLog;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Response;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        api: __DIR__ . '/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->append(AccessLog::class);
        $middleware->api(append: [
            SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AuthenticationException $e) {
            Log::error($e->getMessage() . PHP_EOL . $e->getTraceAsString());
            return response()->json([
                'code' => ErrorCode::getErrorCode($e),
                'message' => $e->getMessage(),
            ], Response::HTTP_UNAUTHORIZED);
        });
        $exceptions->render(function (AuthorizationException $e) {
            Log::error($e->getMessage() . PHP_EOL . $e->getTraceAsString());
            return response()->json([
                'code' => ErrorCode::getErrorCode($e),
                'message' => $e->getMessage(),
            ], Response::HTTP_FORBIDDEN);
        });
        $exceptions->render(function (ValidationException $e) {
            Log::error($e->getMessage() . PHP_EOL . $e->getTraceAsString());
            return response()->json([
                'code' => ErrorCode::getErrorCode($e),
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        });
        $exceptions->render(function (ModelNotFoundException | NotFoundHttpException $e) {
            Log::error($e->getMessage() . PHP_EOL . $e->getTraceAsString());
            return response()->json([
                'code' => ErrorCode::getErrorCode($e),
                'message' => $e->getMessage(),
            ], Response::HTTP_NOT_FOUND);
        });
        $exceptions->render(function (Throwable $e) {
            Log::error($e->getMessage() . PHP_EOL . $e->getTraceAsString());
            return response()->json([
                'code' => ErrorCode::getErrorCode($e),
                'message' => $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        });
    })->create();
