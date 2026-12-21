<?php

namespace Tests\Feature\Api\V1;

use App\Models\Asesor;
use App\Models\Proyecto;
use Database\Seeders\InitialPagesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvestPageAndAsesoresApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_invest_page_returns_updated_figma_sections_without_faq_or_benefits(): void
    {
        $this->seed(InitialPagesSeeder::class);

        $response = $this->getJson('/api/v1/pages/invest');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'invest')
            ->assertJsonPath('data.title', 'Compra sin iva');

        $keys = collect($response->json('data.sections'))->pluck('key')->all();

        $this->assertSame([
            'hero',
            'stats',
            'value_prop',
            'lead_form',
            'advisory',
            'smart_banner',
            'process',
        ], $keys);

        $this->assertNotContains('faq', $keys);
        $this->assertNotContains('benefits', $keys);

        $hero = collect($response->json('data.sections'))->firstWhere('key', 'hero');
        $this->assertSame('depto de inversión sin pie*', $hero['subtitle'] ?? null);
        $this->assertStringContainsString('Compra sin pie', $hero['content'] ?? '');
        $this->assertSame('Quiero invertir', $hero['data']['cta_text'] ?? null);

        $process = collect($response->json('data.sections'))->firstWhere('key', 'process');
        $this->assertCount(3, $process['data']['items'] ?? []);
    }

    public function test_page_endpoint_exposes_custom_css_and_custom_js(): void
    {
        $this->seed(InitialPagesSeeder::class);

        \App\Models\Page::query()
            ->where('slug', 'invest')
            ->update([
                'custom_css' => '.lb-invest-hero { background: #111; }',
                'custom_js' => 'window.__investLoaded = true;',
            ]);

        \Illuminate\Support\Facades\Cache::forget('page_invest');

        $this->getJson('/api/v1/pages/invest')
            ->assertOk()
            ->assertJsonPath('data.custom_css', '.lb-invest-hero { background: #111; }')
            ->assertJsonPath('data.custom_js', 'window.__investLoaded = true;');
    }

    public function test_asesores_endpoint_filters_active_advisors_linked_to_invest_projects(): void
    {
        $investProject = Proyecto::factory()->create([
            'name' => 'Edificio Invest Uno',
            'tipo' => ['invest'],
            'is_active' => true,
        ]);

        $bestProject = Proyecto::factory()->create([
            'name' => 'Edificio Best Uno',
            'tipo' => ['best'],
            'is_active' => true,
        ]);

        $inactiveInvestProject = Proyecto::factory()->create([
            'name' => 'Edificio Invest Inactivo',
            'tipo' => ['invest'],
            'is_active' => false,
        ]);

        $investAdvisor = Asesor::factory()->create([
            'first_name' => 'Camila',
            'last_name' => 'Rojas',
            'whatsapp_owner' => '56911112222',
            'is_active' => true,
        ]);
        $investAdvisor->proyectos()->attach($investProject->id);

        $bestAdvisor = Asesor::factory()->create([
            'first_name' => 'Diego',
            'last_name' => 'Soto',
            'is_active' => true,
        ]);
        $bestAdvisor->proyectos()->attach($bestProject->id);

        $inactiveAdvisor = Asesor::factory()->create([
            'first_name' => 'Ana',
            'last_name' => 'Paz',
            'is_active' => false,
        ]);
        $inactiveAdvisor->proyectos()->attach($investProject->id);

        $inactiveProjectAdvisor = Asesor::factory()->create([
            'first_name' => 'Luis',
            'last_name' => 'Mora',
            'is_active' => true,
        ]);
        $inactiveProjectAdvisor->proyectos()->attach($inactiveInvestProject->id);

        $response = $this->getJson('/api/v1/asesores?tipo=invest');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $investAdvisor->id)
            ->assertJsonPath('data.0.full_name', 'Camila Rojas')
            ->assertJsonPath('data.0.proyectos.0.name', 'Edificio Invest Uno');

        $this->assertNotEmpty($response->json('data.0.whatsapp_url'));
    }
}
