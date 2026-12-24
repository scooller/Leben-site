<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'home',
            'title' => 'Creando espacios donde lo cotidiano se vuelve extraordinario',
            'subtitle' => null,
            'badge' => null,
            'hero_image_url' => '/storage/home/hero-bg.jpg',
            'hero_video_url' => '/storage/video/Banner-Hero-Desktop.mp4',
            'seo_title' => 'Inmobiliaria Leben | Espacios que Transforman',
            'seo_description' => 'Proyectos inmobiliarios de alto estándar en Santiago y el Sur de Chile.',
            'seo_og_image_url' => '/storage/brand/og-image.jpg',
            'is_published' => true,
            'sections' => [
                [
                    'section_key' => 'diferenciadores',
                    'title' => 'Descubre cómo hacemos la diferencia en la experiencia inmobiliaria',
                    'subtitle' => 'Compromiso y excelencia certificada',
                    'eyebrow' => 'Por qué Leben',
                    'type' => 'features_list',
                    'sort_order' => 1,
                    'is_active' => true,
                    'data' => [
                        'items' => [
                            [
                                'badge_image' => '/storage/brand/sello-5.svg',
                                'title' => 'Certificados <b>6 años consecutivos</b> como una de las mejores inmobiliarias para vivir.',
                            ],
                            [
                                'badge_image' => '/storage/brand/sello4.png',
                                'title' => '<b>Top-4 Chile y Top-9 Latinoamérica</b> 2025 en satisfacción y acompañamiento al cliente.',
                            ],
                            [
                                'badge_image' => '/storage/brand/sello-best-place.svg',
                                'title' => 'Más de <b>3.000 clientes felices</b> respaldan nuestro estándar de entrega.',
                            ],
                        ],
                    ],
                ],
                [
                    'section_key' => 'testimonials',
                    'title' => 'Testimonios',
                    'type' => 'custom',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'section_key' => 'project_of_month',
                    'title' => 'María Gracia en',
                    'subtitle' => 'Visita exclusiva a Edificio INN Puerto Varas',
                    'eyebrow' => 'Proyecto Destacado',
                    'type' => 'custom',
                    'sort_order' => 4,
                    'is_active' => true,
                    'data' => [
                        'title_highlight' => 'Leben',
                        'description' => 'La creadora de contenido y conductora María Gracia Subercaseaux visitó junto a su marido Waldemar Méndez nuestro proyecto INN en Puerto Varas y quedó maravillada con sus espacios interiores, terminaciones, diseño y la calidez de los ambientes. Una visita muy especial que nos permite mostrar cómo este edificio no solo propone departamentos frente al lago, sino una nueva forma de disfrutar el sur con sofisticación.',
                        'text' => 'La creadora de contenido y conductora María Gracia Subercaseaux visitó junto a su marido Waldemar Méndez nuestro proyecto INN en Puerto Varas y quedó maravillada con sus espacios interiores, terminaciones, diseño y la calidez de los ambientes. Una visita muy especial que nos permite mostrar cómo este edificio no solo propone departamentos frente al lago, sino una nueva forma de disfrutar el sur con sofisticación.',
                        'photo_url' => '/storage/inn/RAPC_EXT_Elevacioen-Tarde_Media16.jpg',
                        'video_url' => '/storage/video/maria-gracia.mp4',
                        'button_text' => 'Ver proyecto INN',
                        'button_link' => '/proyectos/inn',
                        'cta' => [
                            'label' => 'Ver proyecto INN',
                            'url' => '/proyectos/inn',
                        ],
                    ],
                ],
                [
                    'section_key' => 'project_content',
                    'title' => 'Proyectos destacados del mes',
                    'type' => 'custom',
                    'sort_order' => 5,
                    'is_active' => true,
                    'data' => [
                        'cta_text' => 'Ver todos los proyectos',
                        'cta_href' => '/cotizador#proyectos',
                    ],
                ],
                [
                    'section_key' => 'banner_cta',
                    'title' => 'Encuentra tu próximo hogar o inversión',
                    'subtitle' => 'Asesoría experta y financiamiento a tu medida',
                    'eyebrow' => 'Tu Nuevo Espacio',
                    'type' => 'banner_cta',
                    'sort_order' => 3,
                    'is_active' => true,
                    'data' => [
                        'button_label' => 'Cotizar ahora',
                        'button_url' => '/cotizador',
                        'image_url' => '/storage/home/Mesa de trabajo.jpg',
                    ],
                ],
            ],
        ]);
    }
}
