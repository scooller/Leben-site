<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BrokersPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'brokers',
            'title' => 'Círculo de Brokers Leben',
            'subtitle' => 'Multiplica tus ventas y accede a comisiones preferenciales',
            'badge' => 'Círculo Leben',
            'hero_image_url' => '/storage/brokers/hero-brokers.jpg',
            'hero_video_url' => null,
            'seo_title' => 'Brokers | Círculo de Partners Leben',
            'seo_description' => 'Alianza para corredores y brokers inmobiliarios con comisiones de hasta 3.0% y liquidaciones rápidas.',
            'seo_og_image_url' => '/storage/brand/og-image.jpg',
            'is_published' => true,
            'sections' => [
                [
                    'section_key' => 'tiers',
                    'title' => 'Niveles y Beneficios de Corretaje',
                    'subtitle' => 'Categorías diseñadas para potenciar tu gestión',
                    'eyebrow' => 'Programa de Partners',
                    'type' => 'cards_grid',
                    'sort_order' => 1,
                    'is_active' => true,
                    'data' => [
                        'tiers' => [
                            [
                                'name' => 'Silver Partner',
                                'volume' => 'Hasta 5.000 UF',
                                'commission' => '2.0% + IVA',
                                'payment_term' => '15 días contra promesa',
                                'perks' => ['Brochures digitales', 'Asesor dedicado'],
                            ],
                            [
                                'name' => 'Gold Partner',
                                'volume' => '5.000 a 15.000 UF',
                                'commission' => '2.5% + IVA',
                                'payment_term' => '10 días contra promesa',
                                'perks' => ['Renders 4K y material exclusivo', 'Eventos de lanzamiento privados', 'Asesor preferencial'],
                            ],
                            [
                                'name' => 'Black Partner',
                                'volume' => 'Más de 15.000 UF',
                                'commission' => '3.0% + IVA',
                                'payment_term' => '5 días contra promesa',
                                'perks' => ['Comisión máxima', 'Soporte legal directo', 'Pre-venta exclusiva', 'Incentivos por metas'],
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
