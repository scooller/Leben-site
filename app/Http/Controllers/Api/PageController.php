<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\PageResource;
use App\Models\Page;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class PageController extends Controller
{
    public function show(string $slug): JsonResponse
    {
        $cacheKey = "page_{$slug}";
        $bypassCache = app()->environment('local', 'dev', 'development')
            || request()->boolean('fresh')
            || request()->header('Cache-Control') === 'no-cache';

        $fetchQuery = fn (): ?Page => Page::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->with(['heroMedia', 'heroMobileMedia', 'heroVideoMedia', 'seoOgImageMedia', 'sections' => function ($q): void {
                $q->where('is_active', true)->orderBy('sort_order');
            }])
            ->first();

        if ($bypassCache) {
            Cache::forget($cacheKey);
            $page = $fetchQuery();
        } else {
            $page = Cache::remember($cacheKey, now()->addMinutes(10), $fetchQuery);
        }

        if (! $page) {
            return response()->json([
                'error' => 'Página no encontrada',
                'code' => 'PAGE_NOT_FOUND',
            ], 404);
        }

        return (new PageResource($page))
            ->response()
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
