<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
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
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ukuran total file yang diunggah terlalu besar.'], 413);
            }

            return back()->with('error', 'Ukuran total file yang diunggah terlalu besar. Perkecil ukuran gambar lalu coba lagi.');
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sesi halaman telah kedaluwarsa. Silakan muat ulang halaman.'], 419);
            }

            return back()
                ->withInput($request->except(['password', 'password_confirmation', 'proof', 'photo', 'image']))
                ->with('error', 'Sesi halaman telah kedaluwarsa (mungkin karena terlalu lama terbuka atau baru saja masuk/keluar akun). Silakan kirim ulang formulir.');
        });
    })->create();
