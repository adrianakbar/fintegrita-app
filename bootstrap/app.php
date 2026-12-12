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
        // Hanya proxy di host yang sama (nginx dalam container / tunnel di localhost)
        // yang dipercaya meneruskan header forwarded. X-Forwarded-For dari sumber
        // lain diabaikan — mencegah spoofing untuk bypass rate-limit login.
        // Bila app dibalik reverse proxy terpisah, tambahkan IP/range proxy asli di sini.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
