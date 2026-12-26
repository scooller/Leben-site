<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\PageResource;
use App\Models\Page;
use App\Support\ApiCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class PageController extends Controller
{
    public function show(string $slug): JsonResponse
    {
        $cacheKey = "page_{$slug}";
        $bypassCache = request()->boolean('fresh');

        $fetchPayload = static function () use ($slug): ?array {
            $page = Page::query()
                ->where('slug', $slug)
                ->where('is_published', true)
                ->with(['heroMedia', 'heroMobileMedia', 'heroVideoMedia', 'seoOgImageMedia', 'sections' => function ($q): void {
                    $q->where('is_active', true)->orderBy('sort_order');
                }])
                ->first();

            if (! $page) {
                return null;
            }

            return (new PageResource($page))->resolve(request());
        };

        if ($bypassCache) {
            Cache::forget($cacheKey);
            $payload = $fetchPayload();
        } else {
            $payload = ApiCache::remember($cacheKey, now()->addMinutes(15), $fetchPayload);
        }

        if ($payload === null) {
            return response()->json([
                'error' => 'Página no encontrada',
                'code' => 'PAGE_NOT_FOUND',
            ], 404);
        }

        return response()->json(['data' => $payload])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
