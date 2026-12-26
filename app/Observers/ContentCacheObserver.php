<?php

namespace App\Observers;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\ProjectAmenity;
use App\Models\ProjectDetail;
use App\Models\ProjectGallery;
use App\Models\ProjectPoi;
use App\Models\Proyecto;
use App\Models\SiteSetting;
use App\Support\ApiCache;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ContentCacheObserver
{
    public function saved(Model $model): void
    {
        $this->clearCacheForModel($model);
    }

    public function deleted(Model $model): void
    {
        $this->clearCacheForModel($model);
    }

    private function clearCacheForModel(Model $model): void
    {
        if ($model instanceof Page) {
            Cache::forget("page_{$model->slug}");
            if ($model->wasChanged('slug')) {
                Cache::forget("page_{$model->getOriginal('slug')}");
            }
        } elseif ($model instanceof PageSection) {
            if ($model->page) {
                Cache::forget("page_{$model->page->slug}");
            }
        } elseif ($model instanceof Proyecto) {
            $this->clearProjectContentCache($model);
        } elseif ($model instanceof ProjectDetail) {
            if ($model->project) {
                $this->clearProjectContentCache($model->project);
            }
        } elseif ($model instanceof ProjectAmenity || $model instanceof ProjectPoi || $model instanceof ProjectGallery) {
            if ($model->detail?->project) {
                $this->clearProjectContentCache($model->detail->project);
            }
        } elseif ($model instanceof Menu) {
            Cache::forget("menu_location_{$model->location}");
            Cache::forget('menus_all_by_location');
        } elseif ($model instanceof MenuItem) {
            if ($model->menu) {
                Cache::forget("menu_location_{$model->menu->location}");
            }
            Cache::forget('menus_all_by_location');
        } elseif ($model instanceof SiteSetting) {
            Cache::forget('site_settings_current');
            Cache::forget('site_config_public');
        }

        ApiCache::bump();
    }

    private function clearProjectContentCache(Proyecto $proyecto): void
    {
        $slug = $proyecto->slug;
        $rawSlug = str_replace('edificio-', '', $slug);
        $normalizedSlug = str_starts_with($slug, 'edificio-') ? $slug : 'edificio-'.$slug;

        Cache::forget("project_content_{$proyecto->id}");
        Cache::forget("project_content_{$slug}");
        Cache::forget("project_content_{$rawSlug}");
        Cache::forget("project_content_{$normalizedSlug}");
    }
}
