<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BrokersPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'brokers',
            'title' => 'Si eres Broker inmobiliario',
            'subtitle' => null,
            'badge' => null,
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
                    'title' => '<small>¿Eres broker o te gusta vender departamentos?</small>¡Transfórmate en nuestro nuevo partner!',
                    'subtitle' => null,
                    'eyebrow' => null,
                    'type' => 'custom',
                    'sort_order' => 1,
                    'is_active' => true,
                    'content' => '<p>Súmate al círculo de brokers de Leben y escala hacia ventajas cada vez más exclusivas en cada categoría.</p>',
                    'data' => [
                        'cta_text' => 'Postula ahora',
                        'cta_href' => '#registro',
                        'secondary_cta_text' => null,
                        'secondary_cta_href' => null,
                    ],
                ],
                [
                    'section_key' => 'benefits',
                    'title' => 'Beneficios iniciales del programa de <span class="text-danger">partners</span>',
                    'subtitle' => null,
                    'eyebrow' => 'Brokers de Leben',
                    'type' => 'features_list',
                    'sort_order' => 2,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'image_url' => '/images/brokers/brokers-manager.jpg',
                        'items' => [
                            [
                                'title' => 'Comisiones altamente competitivas en el mercado inmobiliario',
                                'description' => null,
                                'footnote' => 'percent',
                            ],
                            [
                                'title' => 'Cartera de proyectos atractivos en Santiago y Sur de Chile',
                                'description' => null,
                                'footnote' => 'building',
                            ],
                            [
                                'title' => 'Invitaciones a preventas y eventos exclusivos',
                                'description' => null,
                                'footnote' => 'bell',
                            ],
                            [
                                'title' => 'Apoyo en la gestión durante cada etapa de la venta',
                                'description' => null,
                                'footnote' => 'user-check',
                            ],
                            [
                                'title' => 'Respaldo de una inmobiliaria certificada por Best Place to Live',
                                'description' => null,
                                'footnote' => 'award',
                            ],
                            [
                                'title' => 'Premio al mejor broker 2026: pasajes + hotel para 2 personas por 8 días en Hawai',
                                'description' => null,
                                'footnote' => 'gift',
                            ],
                        ],
                    ],
                ],
                [
                    'section_key' => 'tiers',
                    'title' => 'Descubre todas nuestras categorías',
                    'subtitle' => 'Categorías diseñadas para potenciar tu gestión',
                    'eyebrow' => 'Beneficios Exclusivos',
                    'type' => 'cards_grid',
                    'sort_order' => 3,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'items' => [],
                    ],
                ],
                [
                    'section_key' => 'kam',
                    'title' => '¿Cómo mantenerte o subir de categoría?',
                    'subtitle' => 'Asesórate con tu KAM',
                    'eyebrow' => 'KAM',
                    'type' => 'custom',
                    'sort_order' => 4,
                    'is_active' => true,
                    'content' => '<p>El KAM (Key Account Manager) es tu contacto interno de Leben para ayudarte a gestionar todo lo que necesites para ayudarte a cerrar la venta de un departamento.</p>',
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
