<?php

// Ensure adequate memory limit for Filament admin panel, Livewire, and CLI commands
$reqUri = $_SERVER['REQUEST_URI'] ?? '';
if (
    (PHP_SAPI === 'cli' || str_starts_with($reqUri, '/admin') || str_starts_with($reqUri, '/livewire'))
    && (int) ini_get('memory_limit') < 512
    && ini_get('memory_limit') !== '-1'
) {
    @ini_set('memory_limit', '512M');
}

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(\App\Http\Middleware\NegotiateMarkdownForAgents::class);

        $middleware->web(append: [
            \App\Http\Middleware\AddAgentDiscoveryHeaders::class,
        ]);

        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        $middleware->api(append: [
            \App\Http\Middleware\AppendApiCacheVersionHeader::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request): ?string {
            if ($request->is('api/*')) {
                return null;
            }

            return '/admin/login';
        });

        $middleware->alias([
            'token.origin' => \App\Http\Middleware\EnsureTokenOriginIsAuthorized::class,
            'bypass.maintenance.preview' => \App\Http\Middleware\BypassMaintenanceForPreviewLinks::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'api/*',
            'payments/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (AuthenticationException $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            return null;
        });
    })->create();
