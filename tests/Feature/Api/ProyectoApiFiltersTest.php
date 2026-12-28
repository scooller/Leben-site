<?php

namespace Tests\Feature\Api;

use App\Models\Plant;
use App\Models\Proyecto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\Concerns\WithApiToken;
use Tests\TestCase;

class ProyectoApiFiltersTest extends TestCase
{
    use RefreshDatabase;
    use WithApiToken;

    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpApiToken();
    }

    public function test_it_filters_proyectos_by_region(): void
    {
        Proyecto::factory()->create(['region' => 'Metropolitana']);
        Proyecto::factory()->create(['region' => 'Valparaíso']);

        $response = $this->getJson('/api/v1/proyectos?region=Metropolitana&campos=id,region');

        $response->assertOk();
        $regions = collect($response->json('data'))->pluck('region')->unique()->values()->all();

        $this->assertSame(['Metropolitana'], $regions);
    }

    public function test_it_filters_proyectos_by_is_featured(): void
    {
        $featured = Proyecto::factory()->create(['name' => 'Destacado Uno', 'is_active' => true, 'is_featured' => true]);
        Proyecto::factory()->create(['name' => 'No Destacado', 'is_active' => true, 'is_featured' => false]);
        Proyecto::factory()->create(['name' => 'Destacado Inactivo', 'is_active' => false, 'is_featured' => true]);

        $response = $this->getJson('/api/v1/proyectos?is_featured=1');

        $response->assertOk();
        $data = $response->json('data');

        $this->assertCount(1, $data);
        $this->assertSame($featured->id, $data[0]['id']);
        $this->assertTrue($data[0]['is_featured']);
    }

    public function test_it_exposes_usar_pagina_web_boolean(): void
    {
        $project = Proyecto::factory()->create([
            'name' => 'Proyecto Externo',
            'is_active' => true,
            'pagina_web' => 'https://externo.ileben.cl',
            'usar_pagina_web' => true,
        ]);

        $response = $this->getJson('/api/v1/proyectos');

        $response->assertOk();
        $item = collect($response->json('data'))->firstWhere('id', $project->id);

        $this->assertNotNull($item);
        $this->assertSame('https://externo.ileben.cl', $item['pagina_web']);
        $this->assertTrue($item['usar_pagina_web']);
    }

    public function test_it_uses_default_field_projection_when_campos_is_missing(): void
    {
        Proyecto::factory()->create([
            'name' => 'Proyecto Default Fields',
            'direccion' => 'Av. Principal 123',
            'comuna' => 'Santiago',
            'pagina_web' => 'https://proyecto-default.test',
            'region' => 'Metropolitana',
        ]);

        $response = $this->getJson('/api/v1/proyectos');

        $response->assertOk();

        $item = $response->json('data.0');

        $this->assertSame(['id', 'name', 'slug', 'tipo', 'direccion', 'comuna', 'region', 'zona', 'pagina_web', 'usar_pagina_web', 'cotiza_url', 'etapa', 'entrega_inmediata', 'is_featured', 'telefono', 'horario_atencion', 'salesforce_logo_url', 'salesforce_portada_url', 'descuento_defecto_cotizacion_web', 'descuento_maximo_unidad', 'sort_order', 'project_image_id', 'precio_desde', 'tipologias'], array_keys($item));
        $this->assertArrayNotHasKey('provincia', $item);
    }

    public function test_it_applies_field_projection_with_campos(): void
    {
        Proyecto::factory()->create([
            'name' => 'Proyecto API Campos',
            'comuna' => 'Santiago',
            'region' => 'Metropolitana',
            'direccion' => 'Direccion secreta',
        ]);

        $response = $this->getJson('/api/v1/proyectos?campos=id,name,comuna');

        $response->assertOk();

        $item = $response->json('data.0');

        $this->assertSame(['id', 'name', 'comuna'], array_keys($item));
        $this->assertArrayNotHasKey('region', $item);
    }

    public function test_it_applies_field_projection_with_spanish_alias_nombre(): void
    {
        Proyecto::factory()->create([
            'name' => 'Proyecto Alias Nombre',
            'comuna' => 'Santiago',
        ]);

        $response = $this->getJson('/api/v1/proyectos?campos=id,nombre,comuna');

        $response->assertOk();

        $item = $response->json('data.0');

        $this->assertSame(['id', 'name', 'comuna'], array_keys($item));
        $this->assertSame('Proyecto Alias Nombre', $item['name']);
    }

    public function test_show_does_not_include_plantas_by_default(): void
    {
        $proyecto = Proyecto::factory()->create();

        Plant::query()->create([
            'salesforce_product_id' => (string) Str::uuid(),
            'salesforce_proyecto_id' => $proyecto->salesforce_id,
            'name' => '101',
            'product_code' => 'PLANT-1001',
            'programa' => '2 dormitorios',
            'programa2' => '2 baños',
            'precio_base' => 5000,
            'precio_lista' => 5500,
            'is_active' => true,
            'last_synced_at' => now(),
        ]);

        $response = $this->getJson('/api/v1/proyectos/'.$proyecto->id);

        $response
            ->assertOk()
            ->assertJsonMissingPath('plantas');
    }

    public function test_show_includes_plantas_when_requested(): void
    {
        $proyecto = Proyecto::factory()->create();

        Plant::query()->create([
            'salesforce_product_id' => (string) Str::uuid(),
            'salesforce_proyecto_id' => $proyecto->salesforce_id,
            'name' => '102',
            'product_code' => 'PLANT-1002',
            'programa' => '2 dormitorios',
            'programa2' => '2 baños',
            'precio_base' => 5200,
            'precio_lista' => 5700,
            'is_active' => true,
            'last_synced_at' => now(),
        ]);

        $response = $this->getJson('/api/v1/proyectos/'.$proyecto->id.'?include_plantas=1');

        $response
            ->assertOk()
            ->assertJsonPath('plantas.0.name', '102');
    }

    public function test_it_returns_independent_discount_values_with_zero_fallback(): void
    {
        Proyecto::factory()->create([
            'name' => 'Proyecto Descuentos Independientes',
            'descuento_defecto_cotizacion_web' => 15,
            'descuento_maximo_unidad' => 22,
        ]);

        $response = $this->getJson('/api/v1/proyectos?campos=id,name,descuento_defecto_cotizacion_web,descuento_maximo_unidad');

        $response->assertOk();
        $response->assertJsonPath('data.0.descuento_defecto_cotizacion_web', '15.00');
        $response->assertJsonPath('data.0.descuento_maximo_unidad', '22.00');
    }

    public function test_it_returns_zero_when_discounts_are_null(): void
    {
        Proyecto::factory()->create([
            'name' => 'Proyecto Sin Descuentos',
            'descuento_defecto_cotizacion_web' => null,
            'descuento_maximo_unidad' => null,
        ]);

        $response = $this->getJson('/api/v1/proyectos?campos=id,name,descuento_defecto_cotizacion_web,descuento_maximo_unidad');

        $response->assertOk();
        $response->assertJsonPath('data.0.descuento_defecto_cotizacion_web', 0);
        $response->assertJsonPath('data.0.descuento_maximo_unidad', 0);
    }
}
