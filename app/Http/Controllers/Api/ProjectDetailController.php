<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ProjectDetailResource;
use App\Models\Proyecto;
use App\Support\ApiCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ProjectDetailController extends Controller
{
    public function show(string $slugOrId): JsonResponse
    {
        $cacheKey = "project_content_{$slugOrId}";
        $bypassCache = request()->boolean('fresh');

        $fetchPayload = function () use ($slugOrId): ?array {
            $normalizedSlug = str_starts_with($slugOrId, 'edificio-')
                ? $slugOrId
                : 'edificio-'.$slugOrId;
            $rawSlug = str_replace('edificio-', '', $slugOrId);

            $proyecto = Proyecto::query()
                ->where(function ($q) use ($slugOrId, $normalizedSlug, $rawSlug): void {
                    $q->where('slug', $slugOrId)
                        ->orWhere('slug', $normalizedSlug)
                        ->orWhere('slug', $rawSlug)
                        ->orWhere('id', is_numeric($slugOrId) ? (int) $slugOrId : -1);
                })
                ->where('is_active', true)
                ->with([
                    'projectImage',
                    'asesores' => function ($q): void {
                        $q->where('asesores.is_active', true)
                            ->with('avatarImageMedia');
                    },
                    'detail.heroVideoMedia',
                    'detail.heroVideoPosterMedia',
                    'detail.heroLogoMedia',
                    'detail.projectBgImageMedia',
                    'detail.equipmentBgImageMedia',
                    'detail.espaciosBgImageMedia',
                    'detail.interiorismoBgImageMedia',
                    'detail.panoramasBgImageMedia',
                    'detail.virtualTour360Media',
                    'detail.virtualTourVideoMedia',
                    'detail.brochureMedia',
                    'detail.entornoMapMedia',
                    'detail.mapLogoMedia',
                    'detail.mapPinLogoMedia',
                    'detail.mapPinImageMedia',
                    'detail.amenities.imageMedia',
                    'detail.pois.imageMedia',
                    'detail.galleries.imageMedia',
                ])
                ->first();

            if (! $proyecto) {
                return null;
            }

            return (new ProjectDetailResource($proyecto))->resolve(request());
        };

        if ($bypassCache) {
            Cache::forget($cacheKey);
            $payload = $fetchPayload();
        } else {
            $payload = ApiCache::remember($cacheKey, now()->addMinutes(15), $fetchPayload);
        }

        if ($payload === null) {
            return response()->json([
                'error' => 'Proyecto no encontrado',
                'code' => 'PROJECT_NOT_FOUND',
            ], 404);
        }

        $cacheHeader = $bypassCache
            ? 'no-cache, no-store, must-revalidate'
            : 'no-cache, must-revalidate, max-age=0';

        return response()->json(['data' => $payload])
            ->header('Cache-Control', $cacheHeader);
    }
}
