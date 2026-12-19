<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo('/?masuk=1');
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'kelas.aktif' => \App\Http\Middleware\EnsureClassIsActive::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            $status = match (true) {
                $e instanceof \Illuminate\Auth\AuthenticationException => 401,
                $e instanceof \Symfony\Component\HttpKernel\Exception\HttpException && $e->getStatusCode() === 419 => 419,
                default => null,
            };

            return $status && $request->wantsJson() ? response()->json([
                'status' => 'error',
                'title' => 'Sesi Habis',
                'message' => 'Sesimu sudah habis. Salin dulu jawabanmu, muat ulang halaman, lalu kirim lagi.',
            ], $status) : null;
        });
    })->create();
