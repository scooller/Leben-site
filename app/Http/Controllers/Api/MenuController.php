<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\MenuResource;
use App\Models\Menu;
use App\Support\ApiCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class MenuController extends Controller
{
    public function index(): JsonResponse
    {
        $fetchPayload = static function (): array {
            return Menu::query()
                ->with(['items' => function ($q): void {
                    $q->where('is_active', true)
                        ->whereNull('parent_id')
                        ->orderBy('sort_order')
                        ->with(['children' => function ($cq): void {
                            $cq->where('is_active', true)->orderBy('sort_order');
                        }]);
                }])
                ->get()
                ->mapWithKeys(fn (Menu $menu): array => [
                    $menu->location => (new MenuResource($menu))->resolve(request()),
                ])
                ->all();
        };

        if (request()->boolean('fresh')) {
            Cache::forget('menus_all_by_location');
            $payload = $fetchPayload();
        } else {
            $payload = ApiCache::remember('menus_all_by_location', now()->addMinutes(15), $fetchPayload);
        }

        return response()->json(['data' => $payload])
            ->header('Cache-Control', 'no-cache, must-revalidate, max-age=0');
    }

    public function showByLocation(string $location): JsonResponse
    {
        $cacheKey = "menu_location_{$location}";

        $fetchPayload = static function () use ($location): ?array {
            $menu = Menu::query()
                ->where('location', $location)
                ->with(['items' => function ($q): void {
                    $q->where('is_active', true)
                        ->whereNull('parent_id')
                        ->orderBy('sort_order')
                        ->with(['children' => function ($cq): void {
                            $cq->where('is_active', true)->orderBy('sort_order');
                        }]);
                }])
                ->first();

            return $menu ? (new MenuResource($menu))->resolve(request()) : null;
        };

        if (request()->boolean('fresh')) {
            Cache::forget($cacheKey);
            $payload = $fetchPayload();
        } else {
            $payload = ApiCache::remember($cacheKey, now()->addMinutes(15), $fetchPayload);
        }

        if ($payload === null) {
            return response()->json([
                'error' => 'Menú no encontrado',
                'code' => 'MENU_NOT_FOUND',
            ], 404);
        }

        return response()->json(['data' => $payload])
            ->header('Cache-Control', 'no-cache, must-revalidate, max-age=0');
    }
}
