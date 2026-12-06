<?php

use App\Models\Analytic;
use App\Models\Exception as ExceptionRecord;
use App\Services\AnalyticsService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->reportable(function (Throwable $e): void {
            if ($e instanceof ValidationException) {
                return;
            }

            $recorded = ExceptionRecord::record($e);

            if ($recorded) {
                app(AnalyticsService::class)->track(
                    key: Analytic::KEY_ERROR_OCCURRED,
                    metadata: [
                        'exception_id' => $recorded->id,
                        'exception_class' => $recorded->exception_class,
                        'message' => $recorded->message,
                    ],
                );
            }
        });
    })->create();
