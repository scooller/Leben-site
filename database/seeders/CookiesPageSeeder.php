<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CookiesPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'cookies',
            'title' => 'Declaración de Cookies',
            'subtitle' => 'Cumplimiento Ley N° 21.719 de Protección de Datos Personales',
            'badge' => 'Privacidad',
            'hero_image_url' => null,
            'hero_video_url' => null,
            'seo_title' => 'Política de Cookies | Inmobiliaria Leben',
            'seo_description' => 'Información sobre cookies técnicas, analíticas y de preferencias conforme a Ley 21.719.',
            'seo_og_image_url' => null,
            'is_published' => true,
            'sections' => [
                [
                    'section_key' => 'legal_text',
                    'title' => 'Finalidades de Uso de Cookies',
                    'subtitle' => 'Derechos ARCOP-B',
                    'eyebrow' => 'Protección de Datos',
                    'type' => 'custom',
                    'sort_order' => 1,
                    'is_active' => true,
                    'data' => [
                        'law' => 'Ley 21.719',
                        'rights' => 'Derechos ARCOP-B (Acceso, Rectificación, Cancelación, Oposición, Portabilidad y Bloqueo)',
                        'categories' => [
                            ['name' => 'Técnicas y Necesarias', 'description' => 'Esenciales para el funcionamiento del cotizador y la pasarela de pagos.'],
                            ['name' => 'Analíticas', 'description' => 'Permiten medir navegación anónima para optimizar la experiencia de usuario.'],
                            ['name' => 'Marketing y Preferencias', 'description' => 'Personalizan contenido publicitario y conservan selecciones de filtros.'],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
