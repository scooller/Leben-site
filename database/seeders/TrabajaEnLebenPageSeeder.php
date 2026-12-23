<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TrabajaEnLebenPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'trabaja-en-leben',
            'title' => 'Trabaja en Leben',
            'subtitle' => 'Súmate a un equipo apasionado por la excelencia inmobiliaria',
            'badge' => 'Carreras',
            'hero_image_url' => null,
            'hero_video_url' => null,
            'seo_title' => 'Trabaja en Leben | Oportunidades Laborales',
            'seo_description' => 'Postula a nuestras vacantes abiertas en Inmobiliaria Leben.',
            'seo_og_image_url' => null,
            'is_published' => true,
            'sections' => [
                [
                    'section_key' => 'convocatoria',
                    'title' => '¿Por qué trabajar con nosotros?',
                    'subtitle' => 'Desarrollo profesional y cultura de diseño',
                    'eyebrow' => 'Talento',
                    'type' => 'custom',
                    'sort_order' => 1,
                    'is_active' => true,
                    'data' => [
                        'email' => 'seleccion@ileben.cl',
                        'description' => 'Buscamos talentos comprometidos con el diseño, la innovación y el servicio al cliente. Envía tu currículum indicando en el asunto tu área de interés.',
                    ],
                ],
            ],
        ]);
    }
}
