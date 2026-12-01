<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'api.token' => \App\Http\Middleware\ApiTokenAuth::class,
        ]);
        $middleware->validateCsrfTokens(except: ['webhooks/paymongo']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Http\Exceptions\ThrottleRequestsException $e, \Illuminate\Http\Request $request) {
            $retryAfter = max(5, (int) ($e->getHeaders()['Retry-After'] ?? 45));
            $message = "Slow down! Too many requests. Please wait {$retryAfter} seconds before trying again.";

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                    'retry_after' => $retryAfter,
                ], 429, $e->getHeaders());
            }

            $referer = $request->headers->get('referer');
            if ($referer && str_starts_with($referer, $request->getSchemeAndHttpHost())) {
                return redirect()->back()
                    ->withInput($request->except(['password', 'password_confirmation', 'current_password']))
                    ->with('rate_limit', $message);
            }

            return response()->view('errors.429', ['exception' => $e], 429, $e->getHeaders());
        });
    })->create();
