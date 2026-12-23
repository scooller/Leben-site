<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BasesLegalesPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'bases-legales',
            'title' => 'Bases Legales de Promoción',
            'subtitle' => 'Protocolización notarial y condiciones de campaña',
            'badge' => 'Legal',
            'hero_image_url' => null,
            'hero_video_url' => null,
            'seo_title' => 'Bases Legales | Inmobiliaria Leben',
            'seo_description' => 'Términos, condiciones y bases protocolizadas de promociones vigentes.',
            'seo_og_image_url' => null,
            'is_published' => true,
            'sections' => [
                [
                    'section_key' => 'legal_notice',
                    'title' => 'Protocolización Notarial',
                    'subtitle' => 'Bases vigentes',
                    'eyebrow' => 'Legal',
                    'type' => 'custom',
                    'sort_order' => 1,
                    'is_active' => true,
                    'data' => [
                        'notaria' => 'Notaría San Martín Schröder',
                        'documento_url' => '/storage/legal/20251203-Bases-Promocion.pdf',
                        'disclaimer' => 'La promoción se encuentra adscrita en las Bases de promoción protocolizadas en Notaría San Martín N° 17917-2025.',
                    ],
                ],
            ],
        ]);
    }
}
