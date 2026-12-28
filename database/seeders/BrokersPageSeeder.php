<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BrokersPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'brokers',
            'title' => '<small>Si eres Broker inmobiliario</small>¡Transfórmate en un nuevo partner Leben!',
            'subtitle' => 'Descubre las ventajas de vender departamentos con una marca que te respalda',
            'badge' => 'Círculo Leben',
            'hero_image_url' => '/images/brokers/hero-brokers.jpg',
            'hero_video_url' => null,
            'seo_title' => 'Red de Brokers Inmobiliarios | Inmobiliaria Leben',
            'seo_description' => 'Únete al Círculo de Brokers de Leben y comercializa proyectos de alta gama en el sur de Chile y Santiago con soporte integral y atractivas comisiones.',
            'seo_og_image_url' => '/storage/brand/og-image.jpg',
            'is_published' => true,
            'prune_obsolete_sections' => true,
            'sections' => [
                [
                    'section_key' => 'hero',
                    'title' => '<small>Si eres Broker inmobiliario</small>¡Transfórmate en un nuevo partner Leben!',
                    'subtitle' => 'Descubre las ventajas de vender departamentos con una marca que te respalda',
                    'eyebrow' => null,
                    'type' => 'custom',
                    'sort_order' => 1,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'cta_text' => 'Postula ahora',
                        'cta_href' => '#registro',
                        'secondary_cta_text' => null,
                        'secondary_cta_href' => null,
                    ],
                ],
                [
                    'section_key' => 'benefits',
                    'title' => 'Beneficios del círculo de <span class="text-danger">Brokers Leben</span>',
                    'subtitle' => null,
                    'eyebrow' => 'Círculo Leben',
                    'type' => 'features_list',
                    'sort_order' => 2,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'image_url' => '/images/brokers/brokers-manager.jpg',
                        'items' => [
                            [
                                'title' => 'Comisiones altamente competitivas en el mercado de corretaje.',
                                'description' => null,
                                'footnote' => 'percent',
                            ],
                            [
                                'title' => 'Proyectos únicos con ubicaciones premium en el sur de Chile y Santiago.',
                                'description' => null,
                                'footnote' => 'building',
                            ],
                            [
                                'title' => 'Invitación a preventas y lanzamientos exclusivos.',
                                'description' => null,
                                'footnote' => 'bell',
                            ],
                            [
                                'title' => 'Apoyo en la gestión durante cada etapa del proceso de venta.',
                                'description' => null,
                                'footnote' => 'user-check',
                            ],
                            [
                                'title' => 'Respaldo de una inmobiliaria certificada por Best Place to Live.',
                                'description' => null,
                                'footnote' => 'award',
                            ],
                            [
                                'title' => 'Premios al Mejor Broker: viajes e incentivos exclusivos por metas.',
                                'description' => null,
                                'footnote' => 'gift',
                            ],
                        ],
                    ],
                ],
                [
                    'section_key' => 'tiers',
                    'title' => 'Categorías de Brokers Partner',
                    'subtitle' => 'Categorías diseñadas para potenciar tu gestión',
                    'eyebrow' => 'Beneficios Exclusivos',
                    'type' => 'cards_grid',
                    'sort_order' => 3,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'tiers' => [
                            [
                                'name' => 'Silver Partner',
                                'volume' => 'Hasta 10.000 UF',
                                'commission' => '2.0% + IVA',
                                'payment_term' => '30 días posterior a emisión de factura',
                                'perks' => ['Brochures digitales', 'Asesor dedicado'],
                            ],
                            [
                                'name' => 'Gold Partner',
                                'volume' => '10.000 a 15.000 UF',
                                'commission' => '2.5% + IVA',
                                'payment_term' => '20 días posterior a emisión de factura',
                                'perks' => ['Renders 4K y material exclusivo', 'Eventos de lanzamiento privados', 'Asesor preferencial'],
                            ],
                            [
                                'name' => 'Black Partner',
                                'volume' => 'Sobre 15.000 UF',
                                'commission' => '3.0% + IVA',
                                'payment_term' => '15 días posterior a emisión de factura',
                                'perks' => ['Comisión máxima', 'Soporte legal directo', 'Pre-venta exclusiva', 'Incentivos por metas'],
                            ],
                        ],
                    ],
                ],
                [
                    'section_key' => 'kam',
                    'title' => '¿Cómo mantenerme o subir de categoría? Asesórate con tu KAM',
                    'subtitle' => 'Key Account Manager',
                    'eyebrow' => 'KAM',
                    'type' => 'custom',
                    'sort_order' => 4,
                    'is_active' => true,
                    'content' => '<p>Un KAM (Key Account Manager) de brokers gestiona y hace crecer la relación comercial con corredores o agencias externas que actúan como canal de venta.</p>',
                    'data' => [
                        'items' => [
                            [
                                'eyebrow' => 'KAM a cargo',
                                'title' => 'José Gonzales',
                                'description' => '<p>jgonzalez@ileben.cl</p>',
                                'footnote' => 'Jefe KAM Venta Externa',
                                'url' => 'https://wa.me/56939113307',
                            ],
                        ],
                    ],
                ],
                [
                    'section_key' => 'registration',
                    'title' => 'Transfórmate en nuevo Broker Leben',
                    'subtitle' => 'Completa el formulario y te contactaremos para ser parte de este exclusivo círculo con el que valoramos e incentivamos tu talento.',
                    'eyebrow' => 'Únete al Círculo',
                    'type' => 'custom',
                    'sort_order' => 5,
                    'is_active' => true,
                    'content' => '<p>Al enviar estás aceptando que un KAM de Leben te contacte para dar seguimiento a tu solicitud.</p>',
                    'data' => [
                        'cta_text' => 'Enviar Postulación',
                        'image_url' => '/images/brokers/brokers-registration-bg.jpg',
                    ],
                ],
                [
                    'section_key' => 'events',
                    'title' => 'Eventos Broker',
                    'subtitle' => null,
                    'eyebrow' => 'Comunidad iLeben',
                    'type' => 'custom',
                    'sort_order' => 6,
                    'is_active' => true,
                    'content' => null,
                    'data' => [],
                ],
                [
                    'section_key' => 'alliances',
                    'title' => 'Alianzas Activas',
                    'subtitle' => null,
                    'eyebrow' => null,
                    'type' => 'custom',
                    'sort_order' => 7,
                    'is_active' => true,
                    'content' => null,
                    'data' => [],
                ],
            ],
        ]);
    }
}
