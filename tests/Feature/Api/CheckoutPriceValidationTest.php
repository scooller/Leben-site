<?php

namespace Tests\Feature\Api;

use App\Models\Plant;
use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutPriceValidationTest extends TestCase
{
    use RefreshDatabase;

    private function createTokenHeaders(): array
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        return [
            'Authorization' => 'Bearer '.$token,
            'Origin' => 'https://sale.ileben.cl',
        ];
    }

    public function test_checkout_rejects_plant_without_positive_amount(): void
    {
        $proyecto = Proyecto::factory()->create([
            'is_active' => true,
            'transbank_commerce_code' => '597055555532',
            'valor_reserva_exigido_defecto_peso' => null,
        ]);

        $plant = Plant::factory()->create([
            'salesforce_proyecto_id' => $proyecto->salesforce_id,
            'is_active' => true,
            'precio_base' => 0,
            'precio_lista' => 0,
        ]);

        $response = $this->withHeaders($this->createTokenHeaders())
            ->postJson('/api/v1/checkout', [
                'plant_id' => $plant->id,
                'quantity' => 1,
                'gateway' => 'transbank',
                'name' => 'Cliente Test',
                'email' => 'cliente@example.com',
                'phone' => '+56912345678',
                'rut' => '12345678-5',
            ]);

        $response->assertStatus(422)
            ->assertJsonPath('message', 'La unidad no tiene un monto válido configurado para iniciar el checkout.');
    }

    public function test_plant_api_returns_null_precio_final_when_prices_are_zero(): void
    {
        $proyecto = Proyecto::factory()->create([
            'is_active' => true,
        ]);

        $plant = Plant::factory()->create([
            'salesforce_proyecto_id' => $proyecto->salesforce_id,
            'is_active' => true,
            'precio_base' => 0,
            'precio_lista' => 0,
        ]);

        $response = $this->withHeaders($this->createTokenHeaders())
            ->getJson("/api/v1/plantas/{$plant->id}");

        $response->assertOk()
            ->assertJsonPath('precio_final', null);
    }
}
