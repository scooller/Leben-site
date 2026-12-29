<?php

namespace App\Http\Resources\Api;

use App\Models\ProjectAmenity;
use App\Models\ProjectDetail;
use App\Models\ProjectGallery;
use App\Models\ProjectPoi;
use App\Models\Proyecto;
use Awcodes\Curator\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Proyecto $proyecto */
        $proyecto = $this->resource;
        /** @var ProjectDetail|null $detail */
        $detail = $proyecto->detail;

        $themeColors = $detail?->theme_colors ?? [
            'accent' => '#d9bc70',
            'accent_dark' => '#c4a355',
            'accent_light' => '#e2ca8d',
            'accent_bg' => 'rgba(217, 188, 112, 0.12)',
            'gradient' => 'linear-gradient(135deg, #d9bc70 0%, #b89345 100%)',
            'btn_shadow' => '0 8px 24px rgba(217, 188, 112, 0.35)',
        ];

        // Batch-load all Curator media IDs referenced inside detail JSON arrays to eliminate N+1 queries.
        $pendingMediaIds = [];
        $collectMediaId = static function (mixed $rawId) use (&$pendingMediaIds): void {
            if (is_array($rawId)) {
                $first = reset($rawId);
                $rawId = is_array($first) ? ($first['id'] ?? null) : ($rawId['id'] ?? $first);
            }
            if (is_numeric($rawId)) {
                $pendingMediaIds[(int) $rawId] = (int) $rawId;
            }
        };

        foreach ((array) ($detail?->equipment_slides ?? []) as $slide) {
            $slide = (array) $slide;
            if (empty($slide['img']) && ! empty($slide['media_id'])) {
                $collectMediaId($slide['media_id']);
            }
        }
        foreach ((array) ($detail?->equipment_brands ?? []) as $brand) {
            $brand = (array) $brand;
            if (empty($brand['src']) && ! empty($brand['media_id'])) {
                $collectMediaId($brand['media_id']);
            }
        }
        foreach ((array) ($detail?->equipment_spaces_modal ?? []) as $space) {
            foreach ((array) (((array) $space)['images'] ?? []) as $image) {
                $image = (array) $image;
                if (empty($image['img']) && ! empty($image['media_id'])) {
                    $collectMediaId($image['media_id']);
                }
                if (empty($image['thumb']) && ! empty($image['thumb_media_id'])) {
                    $collectMediaId($image['thumb_media_id']);
                }
            }
        }
        foreach ((array) ($detail?->project_slides ?? []) as $slide) {
            $slide = (array) $slide;
            if (empty($slide['img']) && ! empty($slide['media_id'])) {
                $collectMediaId($slide['media_id']);
            }
        }
        foreach ((array) ($detail?->designers ?? []) as $designer) {
            $designer = (array) $designer;
            if (empty($designer['image']) && ! empty($designer['media_id'])) {
                $collectMediaId($designer['media_id']);
            }
        }
        foreach ((array) ($detail?->panoramas_categories ?? ($detail?->panoramas ?? [])) as $cat) {
            foreach ((array) (((array) $cat)['slides'] ?? []) as $slide) {
                $slide = (array) $slide;
                if (empty($slide['image']) && ! empty($slide['media_id'])) {
                    $collectMediaId($slide['media_id']);
                }
            }
        }
        foreach ((array) ($detail?->espacios_items ?? []) as $item) {
            $item = (array) $item;
            if (empty($item['img']) && ! empty($item['media_id'])) {
                $collectMediaId($item['media_id']);
            }
        }
        foreach ((array) ($detail?->map_pois ?? []) as $poi) {
            $poi = (array) $poi;
            if (empty($poi['img']) && ! empty($poi['media_id'])) {
                $collectMediaId($poi['media_id']);
            }
        }
        foreach ((array) ($detail?->virtual_tours_config ?? []) as $tour) {
            $tour = (array) $tour;
            if (empty($tour['src'])) {
                $collectMediaId($tour['media_id'] ?? $tour['src_media_id'] ?? null);
            }
            foreach ((array) ($tour['interiores'] ?? $tour['images'] ?? []) as $interior) {
                $interior = (array) $interior;
                if (empty($interior['src'])) {
                    $collectMediaId($interior['media_id'] ?? $interior['src_media_id'] ?? null);
                }
            }
        }
        foreach ((array) ($detail?->video_interstitials ?? []) as $item) {
            $item = (array) $item;
            if (empty($item['video_url']) && ! empty($item['video_media_id'])) {
                $collectMediaId($item['video_media_id']);
            }
        }
        if (! empty($detail?->espacios_video)) {
            $espV = (array) $detail->espacios_video;
            if (empty($espV['video_url']) && ! empty($espV['video_media_id'])) {
                $collectMediaId($espV['video_media_id']);
            }
        }

        $mediaUrlMap = $pendingMediaIds !== []
            ? Media::query()->whereIn('id', array_values($pendingMediaIds))->get()->mapWithKeys(fn (Media $m): array => [$m->id => $m->url])->all()
            : [];

        $resolveMediaFromMap = static function (mixed $mediaId) use ($mediaUrlMap): ?string {
            if (blank($mediaId)) {
                return null;
            }
            if (is_array($mediaId)) {
                $first = reset($mediaId);
                if (is_array($first)) {
                    if (! empty($first['url'])) {
                        return $first['url'];
                    }
                    $mediaId = $first['id'] ?? null;
                } else {
                    if (! empty($mediaId['url'])) {
                        return $mediaId['url'];
                    }
                    $mediaId = $mediaId['id'] ?? $first;
                }
            }

            return is_numeric($mediaId) ? ($mediaUrlMap[(int) $mediaId] ?? null) : null;
        };

        $overviewImages = $detail?->overview_images ?? [];
        $equipmentSlides = collect($detail?->equipment_slides ?? [])->map(function ($slide) use ($resolveMediaFromMap): array {
            $slide = (array) $slide;
            if (empty($slide['img']) && ! empty($slide['media_id'])) {
                $slide['img'] = $resolveMediaFromMap($slide['media_id']);
            }

            return $slide;
        })->values()->all();

        $equipmentBrands = collect($detail?->equipment_brands ?? [])->map(function ($brand) use ($resolveMediaFromMap): array {
            $brand = (array) $brand;
            if (empty($brand['src']) && ! empty($brand['media_id'])) {
                $brand['src'] = $resolveMediaFromMap($brand['media_id']);
            }

            return $brand;
        })->values()->all();

        $equipmentSpacesModal = collect($detail?->equipment_spaces_modal ?? [])->map(function ($space) use ($resolveMediaFromMap): array {
            $space = (array) $space;
            if (! empty($space['images']) && is_array($space['images'])) {
                $space['images'] = collect($space['images'])->map(function ($image) use ($resolveMediaFromMap): array {
                    $image = (array) $image;
                    if (empty($image['img']) && ! empty($image['media_id'])) {
                        $image['img'] = $resolveMediaFromMap($image['media_id']);
                    }
                    if (empty($image['thumb']) && ! empty($image['thumb_media_id'])) {
                        $image['thumb'] = $resolveMediaFromMap($image['thumb_media_id']);
                    }

                    return $image;
                })->values()->all();
            }

            return $space;
        })->values()->all();

        $projectSlides = collect($detail?->project_slides ?? [])->map(function ($slide) use ($resolveMediaFromMap): array {
            $slide = (array) $slide;
            if (empty($slide['img']) && ! empty($slide['media_id'])) {
                $slide['img'] = $resolveMediaFromMap($slide['media_id']);
            }

            return $slide;
        })->values()->all();

        $designers = collect($detail?->designers ?? [])->map(function ($designer) use ($resolveMediaFromMap): array {
            $designer = (array) $designer;
            if (empty($designer['image']) && ! empty($designer['media_id'])) {
                $designer['image'] = $resolveMediaFromMap($designer['media_id']);
            }

            return $designer;
        })->values()->all();

        $panoramasCategories = collect($detail?->panoramas_categories ?? ($detail?->panoramas ?? []))->map(function ($cat) use ($resolveMediaFromMap): array {
            $cat = (array) $cat;
            if (! empty($cat['slides']) && is_array($cat['slides'])) {
                $cat['slides'] = collect($cat['slides'])->map(function ($slide) use ($resolveMediaFromMap): array {
                    $slide = (array) $slide;
                    if (empty($slide['image']) && ! empty($slide['media_id'])) {
                        $slide['image'] = $resolveMediaFromMap($slide['media_id']);
                    }

                    return $slide;
                })->values()->all();
            }

            return $cat;
        })->values()->all();

        $amenities = $detail?->amenities ?? collect();
        $pois = $detail?->pois ?? collect();
        $galleries = $detail?->galleries ?? collect();

        $bottomGalleries = $galleries->where('category', 'bottom')->values();
        if ($bottomGalleries->isEmpty()) {
            $bottomGalleries = $galleries->values();
        }

        // Asesores vinculados al proyecto
        $asesores = $proyecto->asesores ?? collect();

        // Items de amenidades / espacios
        $espaciosItems = $detail?->espacios_items;
        if (! empty($espaciosItems) && is_array($espaciosItems)) {
            $espaciosItems = collect($espaciosItems)->map(function ($item) use ($resolveMediaFromMap): array {
                $item = (array) $item;
                if (empty($item['img']) && ! empty($item['media_id'])) {
                    $item['img'] = $resolveMediaFromMap($item['media_id']);
                }

                return $item;
            })->values()->all();
        } elseif (empty($espaciosItems) && $amenities->isNotEmpty()) {
            $espaciosItems = $amenities->map(fn (ProjectAmenity $a): array => [
                'id' => $a->icon_key ?: 'hall',
                'navId' => $a->icon_key ?: 'hall',
                'label' => $a->name,
                'name' => $a->name,
                'icon_key' => $a->icon_key,
                'img' => $a->resolved_image_url,
                'link' => $a->link_url ?: $a->resolved_image_url,
                'alt' => $a->name,
            ])->values()->all();
        }

        // Puntos de interés (POIs) de mapa
        $mapPois = $detail?->map_pois;
        if (! empty($mapPois) && is_array($mapPois)) {
            $mapPois = collect($mapPois)->map(function ($poi) use ($resolveMediaFromMap): array {
                $poi = (array) $poi;
                if (empty($poi['img']) && ! empty($poi['media_id'])) {
                    $poi['img'] = $resolveMediaFromMap($poi['media_id']);
                }

                return $poi;
            })->values()->all();
        } elseif (empty($mapPois) && $pois->isNotEmpty()) {
            $mapPois = $pois->map(fn (ProjectPoi $p): array => [
                'id' => $p->id,
                'name' => $p->name,
                'label' => strtoupper($p->name),
                'category' => $p->category,
                'distance' => $p->distance,
                'time' => $p->walking_time,
                'x' => (float) $p->coordinate_x,
                'y' => (float) $p->coordinate_y,
                'direction' => $p->pin_direction,
                'img' => $p->resolved_image_url,
            ])->values()->all();
        }

        $mapPoisList = $mapPois ?? [];
        $hasProjectPoi = collect($mapPoisList)->contains(fn ($p): bool => ! empty(((array) $p)['is_project']));
        if (! $hasProjectPoi && ($detail?->resolved_map_pin_image_url || $detail?->resolved_map_pin_logo_url || ! empty($detail?->map_pin_x))) {
            $projectPoiImage = $detail?->resolved_map_pin_image_url
                ?: ($proyecto->imageUrl ?: ($detail?->resolved_project_bg_image_url ?: ''));
            $projectName = $detail?->map_pin_name ?: ($proyecto->name ?? 'Proyecto');
            $projectAddress = $detail?->map_address ?: ($proyecto->direccion ?: '');

            $projectPoi = [
                'id' => 'project-main-pin',
                'is_project' => true,
                'name' => $projectName,
                'label' => strtoupper($projectName),
                'category' => 'Proyecto',
                'distance' => 'Punto central',
                'time' => $projectAddress ?: 'Ubicación',
                'address' => $projectAddress,
                'x' => (float) ($detail?->map_pin_x ?? 33.3),
                'y' => (float) ($detail?->map_pin_y ?? 72.4),
                'direction' => 'right',
                'img' => $projectPoiImage,
                'logo_url' => $detail?->resolved_map_pin_logo_url,
            ];

            $mapPois = array_merge([$projectPoi], $mapPoisList);
        }

        $rawTours = $detail?->virtual_tours_config ?? [];
        $normalizedTours = collect($rawTours)->map(function (array $tour) use ($resolveMediaFromMap): array {
            $interiores = collect($tour['interiores'] ?? $tour['images'] ?? [])->map(function ($interior) use ($resolveMediaFromMap): array {
                $interior = (array) $interior;
                $src = $interior['src'] ?? null;
                $mediaId = $interior['media_id'] ?? $interior['src_media_id'] ?? null;
                if (empty($src) && ! empty($mediaId)) {
                    $src = $resolveMediaFromMap($mediaId);
                }

                return [
                    'title' => $interior['title'] ?? '',
                    'src' => $src,
                    'media_id' => $mediaId,
                ];
            })->values()->all();

            $src = $tour['src'] ?? null;
            $tourMediaId = $tour['media_id'] ?? $tour['src_media_id'] ?? null;
            if (empty($src) && ! empty($tourMediaId)) {
                $src = $resolveMediaFromMap($tourMediaId);
            }

            return [
                'label' => $tour['label'] ?? '',
                'title' => $tour['title'] ?? '',
                'src' => $src,
                'media_id' => $tourMediaId,
                'allow' => $tour['allow'] ?? 'fullscreen; autoplay',
                'interiores' => $interiores,
                'images' => $interiores,
            ];
        })->values()->all();

        $videoInterstitials = collect($detail?->video_interstitials ?? [])->map(function ($item) use ($resolveMediaFromMap): array {
            $item = (array) $item;
            if (empty($item['video_url']) && ! empty($item['video_media_id'])) {
                $item['video_url'] = $resolveMediaFromMap($item['video_media_id']);
            }

            return $item;
        })->all();

        if (! empty($detail?->espacios_video)) {
            $espaciosVideo = (array) $detail->espacios_video;
            if (empty($espaciosVideo['video_url']) && ! empty($espaciosVideo['video_media_id'])) {
                $espaciosVideo['video_url'] = $resolveMediaFromMap($espaciosVideo['video_media_id']);
            }
            $videoInterstitials[2] = array_merge($videoInterstitials[2] ?? [], $espaciosVideo);
        }

        return [
            'project_id' => $proyecto->id,
            'slug' => $proyecto->slug,
            'name' => $proyecto->name,
            'cotiza_url' => $proyecto->cotiza_url,
            'custom_css' => $detail?->custom_css,
            'custom_js' => $detail?->custom_js,
            'theme' => $themeColors,
            'hero' => [
                'eyebrow' => $detail?->hero_eyebrow,
                'title' => $detail?->hero_title ?? $proyecto->name,
                'subtitle' => $detail?->hero_subtitle ?? $proyecto->descripcion,
                'location' => $proyecto->comuna ?? $proyecto->region,
                'video_url' => $detail?->resolved_hero_video_url ?? $detail?->hero_video_url,
                'video_poster_url' => $detail?->resolved_hero_video_poster_url ?? $detail?->hero_video_poster_url,
                'poster_url' => $detail?->resolved_hero_video_poster_url ?? $detail?->hero_video_poster_url,
                'poster' => $detail?->resolved_hero_video_poster_url ?? $detail?->hero_video_poster_url,
                'logo_url' => $detail?->resolved_hero_logo_url ?? $proyecto->salesforce_logo_url,
                'section_class' => data_get($detail?->custom_classes, 'hero_section'),
                'image_class' => data_get($detail?->custom_classes, 'hero_image'),
            ],
            'technical_info' => $detail?->technical_info ?? [
                ['id' => 'direccion', 'label' => 'Dirección', 'value' => $proyecto->direccion ?? ''],
                ['id' => 'comuna', 'label' => 'Comuna', 'value' => $proyecto->comuna ?? ''],
                ['id' => 'estado', 'label' => 'Estado del proyecto', 'value' => $proyecto->entrega_inmediata ? 'Entrega inmediata' : (Proyecto::etapaLabel($proyecto->etapa, $proyecto->slug) ?? $proyecto->etapa ?? '')],
            ],
            'project_section' => [
                'eyebrow' => $detail?->project_eyebrow ?? 'Proyecto',
                'title' => $detail?->project_title ?? $proyecto->name,
                'description' => $detail?->project_description ?? $proyecto->descripcion,
                'highlight_offer' => $detail?->project_highlight_offer,
                'bg_image_url' => $detail?->resolved_project_bg_image_url ?? $detail?->project_bg_image_url,
                'slides' => $projectSlides,
                'carousel_spacing' => $detail?->carouselSpacing('project'),
                'section_class' => data_get($detail?->custom_classes, 'project_section'),
                'image_class' => data_get($detail?->custom_classes, 'project_image'),
            ],
            'project_slides' => $projectSlides,
            'video_interstitials' => $videoInterstitials,
            'equipment' => [
                'eyebrow' => $detail?->equipment_eyebrow ?? 'Equipamiento',
                'title' => $detail?->equipment_title ?? 'Equipamiento',
                'description' => $detail?->equipment_description ?? '',
                'bg_image_url' => $detail?->resolved_equipment_bg_image_url,
                'brands' => $equipmentBrands,
                'slides' => $equipmentSlides,
                'spaces_modal' => $equipmentSpacesModal,
                'carousel_spacing' => $detail?->carouselSpacing('equipment'),
                'section_class' => data_get($detail?->custom_classes, 'equipment_section'),
                'image_class' => data_get($detail?->custom_classes, 'equipment_image'),
            ],
            'overview' => [
                'eyebrow' => '1. Proyecto | Único en su clase',
                'title' => $detail?->overview_title ?? $proyecto->name,
                'description' => $detail?->overview_description ?? $proyecto->descripcion,
                'collage' => [
                    'left' => $overviewImages['left'] ?? $proyecto->imageUrl,
                    'right_top' => $overviewImages['right_top'] ?? null,
                    'right_bottom' => $overviewImages['right_bottom'] ?? null,
                ],
                'stats' => $detail?->overview_stats ?? [],
            ],
            'terminaciones' => [
                'eyebrow' => '2. Terminaciones | Diseñadas para durar',
                'title' => $detail?->terminaciones_title ?? 'Terminaciones',
                'description' => $detail?->terminaciones_description ?? '',
                'items' => $detail?->terminaciones_items ?? [],
            ],
            'virtual_tours' => [
                'eyebrow' => $detail?->virtual_tours_eyebrow ?? 'Recorridos Virtuales',
                'title' => $detail?->virtual_tours_title ?? ('Descubre '.($proyecto->name ?? 'el Proyecto')),
                'matterport_url' => $detail?->virtual_tour_matterport_url,
                'panoramic_360_url' => $detail?->resolved_virtual_tour_360_url ?? $detail?->virtual_tour_360_url,
                'video_url' => $detail?->resolved_virtual_tour_video_url ?? $detail?->virtual_tour_video_url,
                'brochure_url' => $detail?->resolved_brochure_pdf_url ?? $detail?->brochure_pdf_url,
                'tours' => $normalizedTours,
            ],
            'espacios' => [
                'eyebrow' => $detail?->espacios_eyebrow ?? 'Espacios',
                'title' => $detail?->espacios_title ?? 'Espacios Comunes',
                'description' => $detail?->espacios_description ?? '',
                'bg_image_url' => $detail?->resolved_espacios_bg_image_url,
                'items' => $espaciosItems ?? [],
                'video' => $detail?->espacios_video ?? ($videoInterstitials[2] ?? null),
                'carousel_spacing' => $detail?->carouselSpacing('espacios'),
                'section_class' => data_get($detail?->custom_classes, 'espacios_section'),
                'image_class' => data_get($detail?->custom_classes, 'espacios_image'),
            ],
            'brochure_pdf_url' => $detail?->resolved_brochure_pdf_url ?? $detail?->brochure_pdf_url,
            'map' => [
                'eyebrow' => $detail?->map_eyebrow ?? 'Ubicación',
                'title' => $detail?->map_title ?? 'Entorno Inigualable',
                'description' => $detail?->map_description ?? $detail?->entorno_description,
                'bg_color' => $detail?->map_bg_color,
                'logo_url' => $detail?->resolved_map_logo_url,
                'btn_text' => $detail?->map_btn_text ?? 'Experiencias',
                'btn_icon' => $detail?->map_btn_icon,
                'address' => $detail?->map_address ?? $proyecto->direccion,
                'image_url' => $detail?->resolved_entorno_map_image_url,
                'pin' => [
                    'x' => $detail?->map_pin_x ?? 33.3,
                    'y' => $detail?->map_pin_y ?? 72.4,
                    'logo_url' => $detail?->resolved_map_pin_logo_url,
                    'image_url' => $detail?->resolved_map_pin_image_url,
                    'name' => $detail?->map_pin_name ?: $proyecto->name,
                ],
                'pois' => $mapPois ?? [],
                'section_class' => data_get($detail?->custom_classes, 'map_section'),
                'image_class' => data_get($detail?->custom_classes, 'map_image'),
            ],
            'entorno' => [
                'description' => $detail?->entorno_description,
                'map_image_url' => $detail?->resolved_entorno_map_image_url,
                'bg_color' => $detail?->map_bg_color,
            ],
            'interiorismo' => [
                'eyebrow' => $detail?->interiorismo_eyebrow ?? 'Interiorismo',
                'title' => $detail?->interiorismo_title ?? 'Interiorismo',
                'description' => $detail?->interiorismo_description ?? '',
                'bg_image_url' => $detail?->resolved_interiorismo_bg_image_url,
                'name_position' => $detail?->interiorismo_name_position ?? 'overlay',
                'designers' => $designers,
                'section_class' => data_get($detail?->custom_classes, 'interiorismo_section'),
                'image_class' => data_get($detail?->custom_classes, 'interiorismo_image'),
            ],
            'designers' => $designers,
            'panoramas' => [
                'eyebrow' => $detail?->panoramas_eyebrow ?? 'Experiencias',
                'title' => $detail?->panoramas_title ?? 'EL SUR, A TU MANERA',
                'description' => $detail?->panoramas_description,
                'bg_image_url' => $detail?->resolved_panoramas_bg_image_url,
                'categories' => $panoramasCategories,
                'section_class' => data_get($detail?->custom_classes, 'panoramas_section'),
                'image_class' => data_get($detail?->custom_classes, 'panoramas_image'),
            ],
            'contact' => [
                'eyebrow' => $detail?->contact_eyebrow ?? 'Contacto',
                'title' => $detail?->contact_title ?? 'Conversemos',
                'subtitle' => $detail?->contact_subtitle,
                'waze_url' => $detail?->contact_waze_url,
                'schedule' => $detail?->schedule ?? ($proyecto->horario_atencion ? [$proyecto->horario_atencion] : []),
                'agents' => $asesores->map(fn ($a): array => [
                    'id' => $a->id,
                    'name' => $a->full_name,
                    'phone' => $a->whatsapp_owner ?? $a->phone ?? '',
                    'email' => $a->email ?? '',
                    'avatar' => $a->resolved_avatar_url ?? $a->avatar_url ?? $a->avatar_manual_url ?? '',
                    'avatar_url' => $a->resolved_avatar_url ?? $a->avatar_url ?? $a->avatar_manual_url ?? '',
                    'resolved_avatar_url' => $a->resolved_avatar_url ?? $a->avatar_url ?? $a->avatar_manual_url ?? '',
                ])->values()->all(),
            ],
            'amenities' => $amenities->map(fn (ProjectAmenity $a): array => [
                'id' => $a->id,
                'name' => $a->name,
                'icon_key' => $a->icon_key,
                'image_url' => $a->resolved_image_url,
                'link_url' => $a->link_url,
            ])->values()->all(),
            'pois' => $pois->map(fn (ProjectPoi $p): array => [
                'id' => $p->id,
                'name' => $p->name,
                'category' => $p->category,
                'distance' => $p->distance,
                'walking_time' => $p->walking_time,
                'coordinate_x' => $p->coordinate_x,
                'coordinate_y' => $p->coordinate_y,
                'pin_direction' => $p->pin_direction,
                'image_url' => $p->resolved_image_url,
            ])->values()->all(),
            'bottom_gallery' => $bottomGalleries->map(fn (ProjectGallery $g): array => [
                'id' => $g->id,
                'url' => $g->resolved_image_url,
                'thumbnail_url' => $g->resolved_thumbnail_url,
                'title' => $g->title,
                'alt' => $g->alt_text ?? $g->title,
            ])->values()->all(),
            'gallery' => ! empty($proyecto->resolved_gallery) ? $proyecto->resolved_gallery : $galleries->map(fn (ProjectGallery $g): array => [
                'id' => $g->id,
                'category' => $g->category ?: 'general',
                'url' => $g->resolved_image_url,
                'thumbnail_url' => $g->resolved_thumbnail_url,
                'title' => $g->title,
                'alt' => $g->alt_text ?? $g->title,
                'sort_order' => (int) $g->sort_order,
            ])->values()->all(),
            'galleries' => ! empty($proyecto->resolved_gallery) ? $proyecto->resolved_gallery : $galleries->map(fn (ProjectGallery $g): array => [
                'id' => $g->id,
                'category' => $g->category ?: 'general',
                'url' => $g->resolved_image_url,
                'thumbnail_url' => $g->resolved_thumbnail_url,
                'title' => $g->title,
                'alt' => $g->alt_text ?? $g->title,
                'sort_order' => (int) $g->sort_order,
            ])->values()->all(),
            'schedule' => $detail?->schedule ?? ($proyecto->horario_atencion ? [$proyecto->horario_atencion] : []),
            'announcement' => $detail?->announcement ?? null,
        ];
    }
}
