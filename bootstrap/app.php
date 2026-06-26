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
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);

        // Redirect ke halaman login user (bukan /login admin)
        $middleware->redirectGuestsTo(fn () => route('user.login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Saat session expired (419 Page Expired), arahkan ke halaman yang sesuai
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, $request) {
            // Jika dari halaman login, refresh halaman login
            if ($request->is('masuk') || $request->is('login')) {
                return redirect()->back()
                    ->with('error', 'Halaman sudah kedaluwarsa. Silakan coba login lagi.');
            }

            // Selain itu, arahkan ke halaman utama
            return redirect()->route('home')
                ->with('error', 'Sesi Anda telah berakhir. Silakan coba lagi.');
        });
    })->create();
