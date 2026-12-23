<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class NosotrosPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'nosotros',
            'title' => '17 años creando espacios donde lo cotidiano se vuelve extraordinario',
            'subtitle' => 'Leben Grupo Inmobiliario',
            'badge' => 'Sobre Nosotros',
            'hero_image_url' => '/images/home/hero-institucional.jpg',
            'hero_video_url' => null,
            'seo_title' => 'Nosotros | Inmobiliaria Leben',
            'seo_description' => '17 años creando espacios residenciales en el sur de Chile y Santiago. Conoce nuestra trayectoria, respaldo y 29 proyectos inmobiliarios.',
            'seo_og_image_url' => '/storage/brand/og-image.jpg',
            'is_published' => true,
            'prune_obsolete_sections' => true,
            'sections' => [
                [
                    'section_key' => 'historia',
                    'title' => 'Una empresa con respaldo',
                    'subtitle' => null,
                    'eyebrow' => null,
                    'type' => 'custom',
                    'sort_order' => 1,
                    'is_active' => true,
                    'content' => '<p>Leben es un grupo inmobiliario que desarrolla proyectos residenciales con un modelo integrado de diseño y construcción.</p><p>Nos caracteriza poner al cliente siempre en el centro de todas nuestras decisiones, desarrollando proyectos con alto estándar de calidad y una atención personalizada.</p><p>Nuestra propuesta de valor se basa en acompañar a cada cliente desde la cotización hasta la postventa, con transparencia y respaldo institucional.</p>',
                    'data' => [
                        'image_url' => null,
                    ],
                ],
                [
                    'section_key' => 'stats',
                    'title' => 'Nuestra trayectoria en cifras',
                    'subtitle' => null,
                    'eyebrow' => null,
                    'type' => 'cards_grid',
                    'sort_order' => 2,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'items' => [
                            ['eyebrow' => '29', 'title' => 'Proyectos inmobiliarios', 'footnote' => 'building'],
                            ['eyebrow' => '2622', 'title' => 'Deptos entregados', 'footnote' => 'grid'],
                            ['eyebrow' => '+318', 'title' => 'Colaboradores activos', 'footnote' => 'users'],
                        ],
                    ],
                ],
                [
                    'section_key' => 'proyectos_entregados',
                    'title' => 'Nuestros proyectos',
                    'subtitle' => null,
                    'eyebrow' => null,
                    'type' => 'cards_grid',
                    'sort_order' => 3,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'items' => [
                            // 2025
                            ['eyebrow' => '2025', 'title' => 'Edificio Nórdico', 'footnote' => 'Puerto Varas'],
                            ['eyebrow' => '2025', 'title' => 'Edificio Baum', 'footnote' => 'La Florida'],
                            // 2022
                            ['eyebrow' => '2022', 'title' => 'Edificio Bold', 'footnote' => 'Valdivia'],
                            ['eyebrow' => '2022', 'title' => 'Edificio Living Town', 'footnote' => 'Santiago Centro'],
                            ['eyebrow' => '2022', 'title' => 'Edificio Capitanes', 'footnote' => 'Providencia'],
                            // 2021
                            ['eyebrow' => '2021', 'title' => 'Edificio Inn', 'footnote' => 'Puerto Varas', 'url' => '/proyectos/inn'],
                            ['eyebrow' => '2021', 'title' => 'Edificio Indigo', 'footnote' => 'Puerto Varas', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/INDIGO-PERS.jpg'],
                            // 2020
                            ['eyebrow' => '2020', 'title' => 'Edificio Suecia', 'footnote' => 'Providencia', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/SUECIA-PERS.jpg'],
                            ['eyebrow' => '2020', 'title' => 'Edificio Own', 'footnote' => 'Ñuñoa', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/OWN-PERS.jpg'],
                            ['eyebrow' => '2020', 'title' => 'Edificio Indi', 'footnote' => 'Independencia', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/INDI-PERS.jpg'],
                            ['eyebrow' => '2020', 'title' => 'Edificio Okinawa', 'footnote' => 'La Florida', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/OKINAWA-PERS.jpg'],
                            ['eyebrow' => '2020', 'title' => 'Edificio Mood', 'footnote' => 'La Florida', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/MOOD-PERS.jpg'],
                            // 2019
                            ['eyebrow' => '2019', 'title' => 'Edificio Santo', 'footnote' => 'Santiago Centro', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/SANTO-PERS.jpg'],
                            ['eyebrow' => '2019', 'title' => 'Edificio Argomedo', 'footnote' => 'Santiago Centro', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/ARGOMEDO-PERS.jpg'],
                            ['eyebrow' => '2019', 'title' => 'Edificio San Diego', 'footnote' => 'Multifamily'],
                            ['eyebrow' => '2019', 'title' => 'Edificio Matte', 'footnote' => 'Providencia', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/MATTE-PERS.jpg'],
                            // 2018
                            ['eyebrow' => '2018', 'title' => 'Edificio Nómada', 'footnote' => 'Puerto Varas', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/NOMADA-PERS.jpg'],
                            ['eyebrow' => '2018', 'title' => 'Edificio Tocornal', 'footnote' => 'Multifamily'],
                            // 2014/2017
                            ['eyebrow' => '2014/2017', 'title' => 'Edificio Open Concept', 'footnote' => 'La Dehesa', 'image_url' => 'https://ileben.cl/wp-content/uploads/2025/10/OPEN_CONCEPT-PERS.jpg'],
                            ['eyebrow' => '2014/2017', 'title' => 'Edificio Del Este', 'footnote' => 'Vitacura', 'image_url' => 'https://ileben.cl/wp-content/uploads/2021/03/2018-01-12-2255ILP5781.jpg'],
                            ['eyebrow' => '2014/2017', 'title' => 'Edificio Choice', 'footnote' => 'Las Condes', 'image_url' => 'https://ileben.cl/wp-content/uploads/2021/03/2018-12-27-4808JZF6175.jpg'],
                            ['eyebrow' => '2014/2017', 'title' => 'Edificio Bloom', 'footnote' => 'Providencia', 'image_url' => 'https://ileben.cl/wp-content/uploads/2021/03/2017-10-05-332RDZ2647.jpg'],
                            ['eyebrow' => '2014/2017', 'title' => 'Edificio Reflex', 'footnote' => 'Providencia', 'image_url' => 'https://ileben.cl/wp-content/uploads/2021/03/2019-05-03-6934FQK2888.jpg'],
                            ['eyebrow' => '2014/2017', 'title' => 'Edificio Jazz Life', 'footnote' => 'La Dehesa'],
                            ['eyebrow' => '2014/2017', 'title' => 'Edificio Zone', 'footnote' => 'Estación Central'],
                            ['eyebrow' => '2014/2017', 'title' => 'Edificio Parque La Huasa', 'footnote' => 'La Dehesa'],
                            // 2013
                            ['eyebrow' => '2013', 'title' => 'Terrados de Santa Teresa', 'footnote' => 'Creación Constructora AP', 'image_url' => 'https://ileben.cl/wp-content/uploads/2021/03/2017-09-28-7945POL3316.jpg'],
                            // 2010/2011
                            ['eyebrow' => '2010/2011', 'title' => 'Edificio Neo Atrium', 'footnote' => null, 'image_url' => 'https://ileben.cl/wp-content/uploads/2021/03/2017-09-28-6556VPX5814.jpg'],
                            ['eyebrow' => '2010/2011', 'title' => 'Edificio Diseño Tres', 'footnote' => null, 'image_url' => 'https://ileben.cl/wp-content/uploads/2021/03/2017-09-28-6310HL3812.jpg'],
                            // 2009
                            ['eyebrow' => '2009', 'title' => 'Inicio Leben Grupo Inmobiliario', 'footnote' => null],
                        ],
                    ],
                ],
                [
                    'section_key' => 'quienes_somos',
                    'title' => '¿Quiénes somos?',
                    'subtitle' => null,
                    'eyebrow' => null,
                    'type' => 'custom',
                    'sort_order' => 4,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'image_url' => null,
                        'video_url' => null,
                    ],
                ],
                [
                    'section_key' => 'contacto',
                    'title' => 'Ubicación y contacto',
                    'subtitle' => null,
                    'eyebrow' => null,
                    'type' => 'custom',
                    'sort_order' => 5,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'map_embed_url' => null,
                    ],
                ],
            ],
        ]);
    }
}
