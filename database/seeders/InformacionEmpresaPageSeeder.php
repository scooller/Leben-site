<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class InformacionEmpresaPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'informacion-de-la-empresa',
            'title' => 'Información de la Empresa',
            'subtitle' => 'Transparencia y respaldo corporativo',
            'badge' => 'Corporativo',
            'hero_image_url' => null,
            'hero_video_url' => null,
            'seo_title' => 'Información de la Empresa | Inmobiliaria Leben',
            'seo_description' => 'Datos legales, razón social y representación legal de Inmobiliaria Leben.',
            'seo_og_image_url' => null,
            'is_published' => true,
            'sections' => [
                [
                    'section_key' => 'company_details',
                    'title' => 'Datos Corporativos',
                    'subtitle' => 'Inmobiliaria Cenit Limitada',
                    'eyebrow' => 'Identificación Legal',
                    'type' => 'custom',
                    'sort_order' => 1,
                    'is_active' => true,
                    'data' => [
                        'razon_social' => 'Inmobiliaria Cenit Limitada',
                        'rut' => '76.065.957-6',
                        'representante_legal' => 'Juan Ignacio Pinto',
                        'rut_representante' => '15.378.760-3',
                        'direccion' => 'Dr. Manuel Barros Borgoño 386, Providencia, Santiago',
                        'contacto_email' => 'info@ileben.cl',
                    ],
                ],
            ],
        ]);
    }
}
