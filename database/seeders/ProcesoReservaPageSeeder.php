<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProcesoReservaPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'proceso-reserva-en-linea',
            'title' => 'Proceso de Reserva en Línea y Retracto',
            'subtitle' => 'Reserva tu departamento en 8 simples pasos',
            'badge' => 'Guía de Compra',
            'hero_image_url' => null,
            'hero_video_url' => null,
            'seo_title' => 'Proceso de Reserva en Línea | Inmobiliaria Leben',
            'seo_description' => 'Guía paso a paso para reservar tu unidad online y política de retracto legal.',
            'seo_og_image_url' => null,
            'is_published' => true,
            'sections' => [
                [
                    'section_key' => 'steps',
                    'title' => 'Paso a paso de tu reserva',
                    'subtitle' => 'Compra segura 100% digital',
                    'eyebrow' => 'Metodología',
                    'type' => 'features_list',
                    'sort_order' => 1,
                    'is_active' => true,
                    'data' => [
                        'retract_policy' => 'Tienes derecho a retracto durante 10 días hábiles posteriores al pago de la reserva.',
                        'steps' => [
                            ['step' => 1, 'title' => 'Selecciona tu unidad', 'description' => 'Elige la tipología, piso y orientación que mejor se adapte a ti.'],
                            ['step' => 2, 'title' => 'Revisa la cotización', 'description' => 'Verifica precio lista, descuentos vigentes y formas de pago.'],
                            ['step' => 3, 'title' => 'Ingresa tus datos personales', 'description' => 'Nombre, RUT, correo electrónico y teléfono de contacto.'],
                            ['step' => 4, 'title' => 'Acepta términos y condiciones', 'description' => 'Revisa las bases de la promoción y políticas de privacidad.'],
                            ['step' => 5, 'title' => 'Paga la reserva en línea', 'description' => 'A través de Webpay Plus o Mercado Pago de forma 100% segura.'],
                            ['step' => 6, 'title' => 'Confirmación inmediata', 'description' => 'Recibirás un comprobante digital y tu unidad quedará bloqueada.'],
                            ['step' => 7, 'title' => 'Contacto de tu asesor', 'description' => 'Un ejecutivo comercial se comunicará contigo para guiar la promesa.'],
                            ['step' => 8, 'title' => 'Firma de promesa de compraventa', 'description' => 'Protocolización dentro de los plazos estipulados.'],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
