<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\DecryptJson;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->append(SecurityHeaders::class);

        $middleware->alias([
            'role' => CheckRole::class,
            'cekRole' => CheckRole::class,
            'decrypt.json' => DecryptJson::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'api/*',
            'receive-notification',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'CSRF token mismatch. Sesi telah berakhir.'], 419);
            }

            return redirect()->route('login')->with('status', 'Sesi Anda telah berakhir. Silakan login kembali.');
        });
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['message' => 'CSRF token mismatch. Sesi telah berakhir.'], 419);
                }

                return redirect()->route('login')->with('status', 'Sesi Anda telah berakhir. Silakan login kembali.');
            }

            return null;
        });
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            Log::error('404 DETECTED: '.$request->fullUrl().' - '.$e->getMessage(), [
                'file' => $e->getFile().':'.$e->getLine(),
                'trace' => $e->getTraceAsString(),
                'payload' => $request->except([
                    'password',
                    'password_confirmation',
                    'current_password',
                    'token',
                    '_token',
                    'nik',
                    'nik_jukir',
                    'telepon',
                    'npwp',
                    'npwp_perusahaan',
                    'npwpd',
                    'PesanNotif',
                ]),
            ]);

            return null;
        });
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
