<?php

namespace App\Http\Resources\Api;

use App\Models\PageSection;
use App\Models\SiteSetting;
use App\Support\ApiCache;
use App\Support\CuratorCurationSelect;
use Awcodes\Curator\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $mediaIds = $this->sections->flatMap(function (PageSection $section): array {
            $data = is_array($section->data) ? $section->data : [];
            $ids = [];

            if (! empty($data['image_id'])) {
                $ids[] = (int) $data['image_id'];
            }

            if (! empty($data['mobile_image_id'])) {
                $ids[] = (int) $data['mobile_image_id'];
            }

            if (! empty($data['video_media_id'])) {
                $ids[] = (int) $data['video_media_id'];
            }

            if (is_array($data['items'] ?? null)) {
                foreach ($data['items'] as $item) {
                    if (is_array($item)) {
                        if (! empty($item['image_id'])) {
                            $ids[] = (int) $item['image_id'];
                        }
                        if (! empty($item['mobile_image_id'])) {
                            $ids[] = (int) $item['mobile_image_id'];
                        }
                    }
                }
            }

            return $ids;
        })->unique()->values()->all();

        $mediaMap = $mediaIds !== []
            ? Media::query()->whereIn('id', $mediaIds)->get()->keyBy('id')
            : collect();

        return [
            'slug' => $this->slug,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'badge' => $this->badge,
            'hero' => [
                'title' => $this->title,
                'subtitle' => $this->subtitle,
                'image_url' => $this->resolved_hero_image_url,
                'mobile_image_url' => $this->resolved_hero_mobile_image_url,
                'video_url' => $this->resolved_hero_video_url,
                'section_class' => $this->hero_section_class,
                'image_class' => $this->hero_image_class,
            ],
            'seo' => [
                'title' => $this->seo_title ?? $this->title,
                'description' => $this->seo_description,
                'og_image' => $this->resolved_seo_og_image_url,
            ],
            'custom_css' => $this->custom_css,
            'custom_css_mobile' => $this->custom_css_mobile,
            'custom_js' => $this->custom_js,
            'sections' => $this->sections->map(function (PageSection $section) use ($mediaMap): array {
                $data = is_array($section->data) ? $section->data : [];
                $title = $section->title;
                $isActive = (bool) $section->is_active;

                if (! empty($data['image_id']) && ($media = $mediaMap->get((int) $data['image_id']))) {
                    $data['image_url'] = CuratorCurationSelect::resolveUrl($media, $data['image_curation'] ?? null);
                }

                if (! empty($data['mobile_image_id']) && ($media = $mediaMap->get((int) $data['mobile_image_id']))) {
                    $data['mobile_image_url'] = CuratorCurationSelect::resolveUrl($media, $data['mobile_image_curation'] ?? null);
                }

                if (! empty($data['video_media_id']) && ($media = $mediaMap->get((int) $data['video_media_id']))) {
                    $data['video_url'] = $media->url;
                }

                if (is_array($data['items'] ?? null)) {
                    $data['items'] = array_map(function ($item) use ($mediaMap) {
                        if (is_array($item)) {
                            if (! empty($item['image_id']) && ($media = $mediaMap->get((int) $item['image_id']))) {
                                $item['image_url'] = CuratorCurationSelect::resolveUrl($media, $item['image_curation'] ?? null);
                            }
                            if (! empty($item['mobile_image_id']) && ($media = $mediaMap->get((int) $item['mobile_image_id']))) {
                                $item['mobile_image_url'] = CuratorCurationSelect::resolveUrl($media, $item['mobile_image_curation'] ?? null);
                            }
                        }

                        return $item;
                    }, $data['items']);
                }

                if ($section->section_key === 'project_of_month') {
                    $siteConfig = ApiCache::remember(
                        'site_config_public',
                        now()->addMinutes(15),
                        static fn (): array => SiteSetting::forFrontend()
                    );
                    if (! empty($siteConfig['project_of_month'])) {
                        $pom = $siteConfig['project_of_month'];
                        $title = ! empty($pom['title']) ? $pom['title'] : $title;
                        if (isset($pom['enabled'])) {
                            $isActive = (bool) $pom['enabled'];
                        }
                        $data = array_merge($data, [
                            'title_highlight' => $pom['title_highlight'] ?? ($data['title_highlight'] ?? 'Leben'),
                            'description' => $pom['description'] ?? ($data['description'] ?? ''),
                            'text' => $pom['text'] ?? ($data['text'] ?? ''),
                            'photo_url' => $pom['photo_url'] ?? ($data['photo_url'] ?? ''),
                            'video_url' => $pom['video_url'] ?? ($data['video_url'] ?? ''),
                            'button_text' => $pom['button_text'] ?? ($data['button_text'] ?? ''),
                            'button_link' => $pom['button_link'] ?? ($data['button_link'] ?? ''),
                            'button_icon' => $pom['button_icon'] ?? ($data['button_icon'] ?? null),
                            'section_class' => $pom['section_class'] ?? ($data['section_class'] ?? null),
                            'image_class' => $pom['image_class'] ?? ($data['image_class'] ?? null),
                            'project' => $pom['project'] ?? null,
                            'project_id' => $pom['project_id'] ?? null,
                        ]);
                    }
                }

                $rawContent = $section->content ?: ($data['content'] ?? $data['description'] ?? $data['text'] ?? null);
                $content = is_string($rawContent) && trim(str_replace('&nbsp;', ' ', strip_tags($rawContent))) !== ''
                    ? $rawContent
                    : null;

                return [
                    'key' => $section->section_key,
                    'title' => $title,
                    'subtitle' => $section->subtitle,
                    'eyebrow' => $section->eyebrow,
                    'type' => $section->type,
                    'content' => $content,
                    'sort_order' => $section->sort_order,
                    'is_active' => $isActive,
                    'data' => $data,
                ];
            })->values()->all(),
        ];
    }
}
