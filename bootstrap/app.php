<?php

use App\Models\Exception as ExceptionRecord;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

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
        $exceptions->stopIgnoring(HttpException::class);
        $exceptions->report(function (Throwable $exception): ?bool {
            $request = app()->runningInConsole() && ! app()->runningUnitTests() ? null : request();
            $status = $exception instanceof HttpExceptionInterface ? $exception->getStatusCode() : 500;

            if ($status < 500) {
                return false;
            }

            try {
                ExceptionRecord::create([
                    'type' => $exception::class,
                    'route' => $request?->route()?->getName(),
                    'method' => $request?->method(),
                    'status' => $status,
                ]);
            } catch (Throwable) {
                // Laravel still logs the original exception if the database is unavailable.
            }

            return null;
        });

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
