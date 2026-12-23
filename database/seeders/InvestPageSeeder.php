<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class InvestPageSeeder extends Seeder
{
    public function run(): void
    {
        InitialPagesSeeder::seedPage([
            'slug' => 'invest',
            'title' => 'Compra sin iva',
            'subtitle' => 'depto de inversión sin pie*',
            'badge' => 'Leben Invest',
            'hero_image_url' => '/images/invest/hero-bg.jpg',
            'hero_video_url' => null,
            'seo_title' => 'Inversión Inmobiliaria y Departamentos con Rentabilidad | Inmobiliaria Leben',
            'seo_description' => 'Asesoría especializada para inversionistas. Rentabiliza tu patrimonio con departamentos de alta demanda y plusvalía en el sur de Chile y Santiago.',
            'seo_og_image_url' => '/storage/brand/og-image.jpg',
            'is_published' => true,
            'prune_obsolete_sections' => true,
            'sections' => [
                [
                    'section_key' => 'hero',
                    'title' => 'Compra sin iva',
                    'subtitle' => 'depto de inversión sin pie*',
                    'eyebrow' => null,
                    'type' => 'custom',
                    'sort_order' => 1,
                    'is_active' => true,
                    'content' => '<p>Compra sin pie es solo para créditos con 90% de aprobación.<br>En Leben Invest tu inversión es segura.</p>',
                    'data' => [
                        'cta_text' => 'Quiero invertir',
                        'cta_href' => '#formulario',
                    ],
                ],
                [
                    'section_key' => 'stats',
                    'title' => 'Beneficios Destacados',
                    'subtitle' => null,
                    'eyebrow' => null,
                    'type' => 'cards_grid',
                    'sort_order' => 2,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'items' => [
                            [
                                'eyebrow' => 'OPCIONES DE INVERSIÓN',
                                'title' => 'Te ayudamos con el Pie',
                                'description' => null,
                                'footnote' => null,
                            ],
                            [
                                'eyebrow' => 'UNIDADES DISPONIBLES',
                                'title' => 'Proyectos entrega inmediata y futura',
                                'description' => null,
                                'footnote' => null,
                            ],
                            [
                                'eyebrow' => 'SELLO LEBEN',
                                'title' => 'Asesoría personalizada',
                                'description' => null,
                                'footnote' => null,
                            ],
                            [
                                'eyebrow' => 'FINANCIAMIENTO',
                                'title' => '60 Cuotas',
                                'description' => null,
                                'footnote' => 'Sin interés directo con Leben',
                            ],
                        ],
                    ],
                ],
                [
                    'section_key' => 'value_prop',
                    'title' => 'Las <span class="text-danger fw-bold">mejores promociones</span> para hacer la inversión de tu vida',
                    'subtitle' => null,
                    'eyebrow' => 'OPORTUNIDAD ÚNICA',
                    'type' => 'features_list',
                    'sort_order' => 3,
                    'is_active' => true,
                    'content' => '<p>Leben Invest es el área de Inversiones de Leben, con condiciones y beneficios exclusivos para inversionistas como tú.</p><p><strong>¿Por qué invertir con Leben Invest?</strong></p>',
                    'data' => [
                        'items' => [
                            [
                                'title' => 'Te ayudamos con el 10% de tu Pie.',
                                'description' => null,
                                'footnote' => null,
                            ],
                            [
                                'title' => 'El resto págalo hasta 60 cuotas sin interés.',
                                'description' => null,
                                'footnote' => null,
                            ],
                            [
                                'title' => 'Arriendo garantizado* hasta 36 meses.',
                                'description' => null,
                                'footnote' => '*Exclusivo para proyectos en la región metropolitana.',
                            ],
                        ],
                    ],
                ],
                [
                    'section_key' => 'lead_form',
                    'title' => '¿Listo para invertir en un depto sin pie?',
                    'subtitle' => 'Completa tus datos para comenzar a explorar opciones',
                    'eyebrow' => null,
                    'type' => 'custom',
                    'sort_order' => 4,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'cta_text' => 'Enviar',
                    ],
                ],
                [
                    'section_key' => 'advisory',
                    'title' => 'Asesoría experta para decisiones inteligentes',
                    'subtitle' => null,
                    'eyebrow' => 'SOPORTE PROFESIONAL',
                    'type' => 'features_list',
                    'sort_order' => 5,
                    'is_active' => true,
                    'content' => '<p>Invertir en propiedades no tiene que ser estresante. Nuestro equipo multidisciplinario evalúa constantemente las tendencias de mercado en Chile para entregarte alternativas sólidas y de bajo riesgo.</p>',
                    'data' => [
                        'items' => [
                            [
                                'title' => 'Expertos en Análisis Financiero',
                                'description' => '<p>Nuestro equipo no solo evalúa proyectos, sino que también optimiza las decisiones de inversión en función de tus objetivos.</p>',
                            ],
                            [
                                'title' => 'Asesoramiento Integral',
                                'description' => '<p>Desde la selección del inmueble hasta la administración del arriendo, ofrecemos un servicio llave en mano que reduce tu carga operativa y maximiza tu retorno.</p>',
                            ],
                            [
                                'title' => 'Acceso a Proyectos Exclusivos',
                                'description' => '<p>Trabajamos con desarrolladores que ofrecen propiedades con alta demanda de arriendo y excelente proyección de valorización.</p>',
                            ],
                            [
                                'title' => 'Simplicidad y Eficiencia',
                                'description' => '<p>Nos encargamos de todos los detalles para que tu experiencia sea fluida, desde la compra hasta la generación de ingresos pasivos.</p>',
                            ],
                        ],
                    ],
                ],
                [
                    'section_key' => 'smart_banner',
                    'title' => 'Tu nuevo depto con<br /><span class="text-danger">SIN PIE y ARRIENDO<br />GARANTIZADO*</span>',
                    'subtitle' => null,
                    'eyebrow' => 'Tranquilidad Total',
                    'type' => 'banner_cta',
                    'sort_order' => 6,
                    'is_active' => true,
                    'content' => '<p><small>* COMPRA SIN PIE ES SOLO PARA CRÉDITOS CON 90% DE APROBACIÓN. EXCLUSIVO PARA PROYECTOS EN LA REGIÓN METROPOLITANA.</small></p><p>Invertir nunca fue tan fácil: deptos. con opción 0 pie y pago en 60 cuotas. Tú recibes el arriendo desde el primer día.</p>',
                    'data' => [
                        'cta_text' => 'QUIERO ASESORARME AHORA',
                    ],
                ],
                [
                    'section_key' => 'process',
                    'title' => 'Te ayudamos a invertir sin complicarte',
                    'subtitle' => 'Nuestro proceso de inversión está diseñado para que cada paso sea eficiente y muy claro.',
                    'eyebrow' => null,
                    'type' => 'cards_grid',
                    'sort_order' => 7,
                    'is_active' => true,
                    'content' => null,
                    'data' => [
                        'items' => [
                            [
                                'title' => 'Asesoría experta y personalizada',
                                'description' => '<p>Te acompañamos en cada etapa de tu inversión para que tomes decisiones informadas y estratégicas. Analizamos tu capacidad de ahorro y proyección financiera para definir cuánto capital necesitas y cuántas propiedades puedes adquirir según tus objetivos. Además, evaluamos indicadores clave de rentabilidad como el Cap Rate y te guiamos para optimizar aspectos tributarios fundamentales, incluyendo el IVA inmobiliario.</p>',
                            ],
                            [
                                'title' => 'Acceso a proyectos exclusivos',
                                'description' => '<p>Ponemos a tu disposición una selección de propiedades pensadas para maximizar tu patrimonio y rentabilidad a largo plazo. Accede a alternativas que cumplen con las características de vivienda DFL-2, permitiéndote aprovechar importantes beneficios tributarios mientras construyes o haces crecer tu cartera de inversión inmobiliaria con total respaldo.</p>',
                            ],
                            [
                                'title' => 'Gestión de crédito hipotecario',
                                'description' => '<p>Simplificamos el proceso de financiamiento para que inviertas con claridad y seguridad. Te orientamos desde el inicio, explicándote qué implica asumir un crédito hipotecario, cómo incide la tasa de interés y cuáles son los requisitos para calificar. Además, te ayudamos a estructurar tu financiamiento para aprovechar beneficios tributarios clave como el artículo 55 bis, optimizando así el costo real de tu inversión.</p>',
                            ],
                        ],
                    ],
                ],
            ],
        ]);
    }
}
