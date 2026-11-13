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
        $middleware->trustProxies(at: [
            '127.0.0.1',
            '::1',
            '173.245.48.0/20',
            '103.21.244.0/22',
            '103.22.200.0/22',
            '103.31.4.0/22',
            '141.101.64.0/18',
            '108.162.192.0/18',
            '190.93.240.0/20',
            '188.114.96.0/20',
            '197.234.240.0/22',
            '198.41.128.0/17',
            '162.158.0.0/15',
            '104.16.0.0/13',
            '104.24.0.0/14',
            '172.64.0.0/13',
            '131.0.72.0/22',
            '2400:cb00::/32',
            '2606:4700::/32',
            '2803:f800::/32',
            '2405:b500::/32',
            '2405:8100::/32',
            '2a06:98c0::/29',
            '2c0f:f248::/32',
        ]);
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
