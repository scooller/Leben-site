<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asesor;
use App\Support\ApiCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AsesorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tipo = strtolower(trim((string) $request->input('tipo', '')));
        $cacheKey = 'asesores_index:'.md5($tipo);

        $fetchPayload = static function () use ($tipo): array {
            $query = Asesor::query()
                ->where('is_active', true)
                ->with(['avatarImageMedia', 'proyectos' => function ($q) use ($tipo): void {
                    $q->where('is_active', true)
                        ->select('proyectos.id', 'proyectos.name', 'proyectos.slug', 'proyectos.comuna', 'proyectos.tipo');

                    if ($tipo !== '') {
                        $q->whereJsonContains('proyectos.tipo', $tipo);
                    }
                }])
                ->orderBy('first_name')
                ->orderBy('last_name');

            if ($tipo !== '') {
                $query->whereHas('proyectos', function ($q) use ($tipo): void {
                    $q->where('is_active', true)
                        ->whereJsonContains('tipo', $tipo);
                });
            }

            return $query->get()->map(function (Asesor $asesor): array {
                $hasWhatsapp = filled($asesor->whatsapp_owner);

                return [
                    'id' => $asesor->id,
                    'full_name' => $asesor->full_name,
                    'first_name' => $asesor->first_name,
                    'last_name' => $asesor->last_name,
                    'email' => $asesor->email,
                    'whatsapp_owner' => $asesor->whatsapp_owner,
                    'whatsapp_url' => $hasWhatsapp ? route('advisors.whatsapp.redirect', ['asesor' => $asesor->id]) : null,
                    'avatar_url' => $asesor->resolved_avatar_url,
                    'proyectos' => $asesor->proyectos->map(fn ($p): array => [
                        'id' => $p->id,
                        'name' => $p->name,
                        'slug' => $p->slug,
                        'comuna' => $p->comuna,
                    ])->values()->all(),
                ];
            })->values()->all();
        };

        $asesores = $request->boolean('fresh')
            ? $fetchPayload()
            : ApiCache::remember($cacheKey, now()->addMinutes(15), $fetchPayload);

        return response()->json([
            'data' => $asesores,
        ])->header('Cache-Control', 'no-cache, must-revalidate, max-age=0');
    }
}
