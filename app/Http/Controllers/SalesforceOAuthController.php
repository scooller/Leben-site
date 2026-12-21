<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Omniphx\Forrest\Providers\Laravel\Facades\Forrest;
use Throwable;

class SalesforceOAuthController extends Controller
{
    /**
     * Inicia el flujo OAuth de Salesforce (WebServer).
     * Forrest::authenticate() construye la URL y redirige directamente a Salesforce.
     */
    public function connect(): RedirectResponse
    {
        $redirectTo = $this->resolveSafeRedirectUrl(request('redirect_to'));

        if ($redirectTo !== null) {
            session()->put('salesforce_oauth_redirect_to', $redirectTo);
        }

        Log::info('Salesforce OAuth: Iniciando flujo de conexión');

        // En WebServer flow, authenticate() retorna un RedirectResponse hacia Salesforce
        return Forrest::authenticate();
    }

    /**
     * Callback de Salesforce (después del login).
     * Forrest::callback() intercambia el código por token y lo almacena.
     */
    public function callback(): RedirectResponse
    {
        $error = request('error');
        $errorDescription = request('error_description');

        $redirectTarget = $this->resolveSafeRedirectUrl(session()->pull('salesforce_oauth_redirect_to')) ?? '/admin/site-settings';

        if ($error) {
            Log::warning('Salesforce OAuth: Error en callback', [
                'error' => $error,
                'error_description' => $errorDescription,
            ]);

            return redirect($redirectTarget)
                ->withErrors(['salesforce' => "Salesforce: {$errorDescription}"]);
        }

        try {
            // Forrest intercambia el código por token y lo guarda en cache
            Forrest::callback();

            $siteSettings = SiteSetting::current();
            $extraSettings = is_array($siteSettings->extra_settings) ? $siteSettings->extra_settings : [];

            data_set($extraSettings, 'salesforce_oauth.connected', true);
            data_set($extraSettings, 'salesforce_oauth.last_connected_at', now()->toIso8601String());
            data_set($extraSettings, 'salesforce_oauth.auth_method', (string) config('forrest.authentication', ''));

            if (auth()->check()) {
                data_set($extraSettings, 'salesforce_oauth.connected_by_user_id', auth()->id());
            }

            // Persistir los tokens y recursos de Forrest en la DB para recuperación automática
            // ante limpiezas de caché (deploys, restart de Redis, etc.)
            $tokenCacheKey = config('forrest.storage.path', 'forrest_').'token';
            $refreshTokenCacheKey = config('forrest.storage.path', 'forrest_').'refresh_token';
            $versionCacheKey = config('forrest.storage.path', 'forrest_').'version';
            $resourcesCacheKey = config('forrest.storage.path', 'forrest_').'resources';

            $tokenBackup = \Illuminate\Support\Facades\Cache::get($tokenCacheKey);
            $refreshTokenBackup = \Illuminate\Support\Facades\Cache::get($refreshTokenCacheKey);
            $versionBackup = \Illuminate\Support\Facades\Cache::get($versionCacheKey);
            $resourcesBackup = \Illuminate\Support\Facades\Cache::get($resourcesCacheKey);

            if ($tokenBackup !== null) {
                data_set($extraSettings, 'salesforce_oauth.token_cache_backup', $tokenBackup);
            }

            if ($refreshTokenBackup !== null) {
                data_set($extraSettings, 'salesforce_oauth.refresh_token_cache_backup', $refreshTokenBackup);
            }

            if ($versionBackup !== null) {
                data_set($extraSettings, 'salesforce_oauth.version_cache_backup', $versionBackup);
            }

            if ($resourcesBackup !== null) {
                data_set($extraSettings, 'salesforce_oauth.resources_cache_backup', $resourcesBackup);
            }

            $siteSettings->update([
                'extra_settings' => $extraSettings,
            ]);

            Log::info('Salesforce OAuth: Autenticación completada exitosamente');

            // Guardar en cache por 5 minutos para que la notificación se muestre una sola vez
            \Illuminate\Support\Facades\Cache::put('salesforce_oauth_just_connected', true, now()->addMinutes(5));

            return redirect($redirectTarget);
        } catch (Throwable $e) {
            Log::error('Salesforce OAuth: Error en callback', [
                'error' => $e->getMessage(),
            ]);

            return redirect($redirectTarget)
                ->withErrors(['salesforce' => 'Error al procesar autorización: '.$e->getMessage()]);
        }
    }

    private function resolveSafeRedirectUrl(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $trimmed = trim($url);

        if ($trimmed === '' || ! str_starts_with($trimmed, '/') || str_starts_with($trimmed, '//')) {
            return null;
        }

        return $trimmed;
    }
}
