<?php

namespace App\Http\Middleware;

use App\Support\ApiCache;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AppendApiCacheVersionHeader
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Api-Cache-Version', ApiCache::version());

        $existing = (string) $response->headers->get('Access-Control-Expose-Headers', '');
        $headers = array_values(array_filter(array_map('trim', explode(',', $existing))));

        if (! in_array('X-Api-Cache-Version', $headers, true)) {
            $headers[] = 'X-Api-Cache-Version';
        }

        $response->headers->set('Access-Control-Expose-Headers', implode(', ', $headers));

        return $response;
    }
}
