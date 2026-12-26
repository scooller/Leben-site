<?php

namespace Tests\Feature\Api;

use App\Models\Asesor;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Plant;
use App\Models\ProjectAmenity;
use App\Models\ProjectDetail;
use App\Models\Proyecto;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\ApiCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ApiCacheInvalidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_cache_version_endpoint_and_response_header_are_exposed(): void
    {
        SiteSetting::current();

        $response = $this->getJson('/api/v1/cache-version');

        $response->assertOk()
            ->assertJsonStructure(['cache_version']);

        $version = (string) $response->json('cache_version');
        $this->assertNotEmpty($version);
        $this->assertSame($version, $response->headers->get('X-Api-Cache-Version'));
        $this->assertStringContainsString('X-Api-Cache-Version', (string) $response->headers->get('Access-Control-Expose-Headers'));

        $configResponse = $this->getJson('/api/v1/site-config');
        $configResponse->assertOk()
            ->assertJsonPath('cache_version', $version);
        $this->assertSame($version, $configResponse->headers->get('X-Api-Cache-Version'));
    }

    public function test_api_cache_version_bumps_on_content_model_updates(): void
    {
        $page = Page::create([
            'slug' => 'test-cache-page',
            'title' => 'Title v1',
            'is_published' => true,
        ]);

        $v1 = ApiCache::version();
        $page->update(['title' => 'Title v2']);
        $v2 = ApiCache::version();
        $this->assertNotSame($v1, $v2);

        $menu = Menu::create(['location' => 'test_loc', 'name' => 'Menu v1']);
        $v3 = ApiCache::version();
        $this->assertNotSame($v2, $v3);

        $setting = SiteSetting::current();
        $setting->update(['site_name' => 'iLeben Updated']);
        $v4 = ApiCache::version();
        $this->assertNotSame($v3, $v4);

        $proyecto = Proyecto::factory()->create(['is_active' => true]);
        $v5 = ApiCache::version();
        $this->assertNotSame($v4, $v5);

        $detail = ProjectDetail::create(['project_id' => $proyecto->id, 'hero_title' => 'Hero 1']);
        $v6 = ApiCache::version();
        $this->assertNotSame($v5, $v6);

        ProjectAmenity::create([
            'project_detail_id' => $detail->id,
            'name' => 'Piscina',
            'sort_order' => 1,
        ]);
        $v7 = ApiCache::version();
        $this->assertNotSame($v6, $v7);

        Plant::factory()->create([
            'salesforce_proyecto_id' => $proyecto->salesforce_id,
            'is_active' => true,
        ]);
        $v8 = ApiCache::version();
        $this->assertNotSame($v7, $v8);

        Asesor::factory()->create(['is_active' => true]);
        $v9 = ApiCache::version();
        $this->assertNotSame($v8, $v9);

        $this->getJson('/api/v1/pages/test-cache-page')
            ->assertOk()
            ->assertJsonPath('data.title', 'Title v2');

        $this->getJson('/api/v1/site-config')
            ->assertOk()
            ->assertJsonPath('site_name', 'iLeben Updated')
            ->assertJsonPath('cache_version', $v9);

        $menu->delete();
        $this->assertNotSame($v9, ApiCache::version());
    }

    public function test_admin_clear_cache_route_bumps_version_and_clears_cached_payloads(): void
    {
        $admin = User::factory()->create(['user_type' => 'admin']);
        ApiCache::remember('sample_key', now()->addMinutes(15), fn () => ['old' => true]);
        $before = ApiCache::version();

        $response = $this->actingAs($admin)
            ->from('/admin')
            ->post(route('filament.admin.clear-api-cache'));

        $response->assertRedirect('/admin');
        $after = ApiCache::version();
        $this->assertNotSame($before, $after);

        $fresh = ApiCache::remember('sample_key', now()->addMinutes(15), fn () => ['old' => false]);
        $this->assertSame(['old' => false], $fresh);
    }

    public function test_artisan_api_clear_cache_command_bumps_version(): void
    {
        $before = ApiCache::version();

        $exitCode = Artisan::call('api:clear-cache');

        $this->assertSame(0, $exitCode);
        $this->assertNotSame($before, ApiCache::version());
    }
}
