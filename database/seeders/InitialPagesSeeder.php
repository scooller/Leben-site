<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Database\Seeder;

class InitialPagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'home',
                'title' => 'Inicio',
                'subtitle' => 'Creando espacios donde lo cotidiano se vuelve extraordinario',
                'badge' => 'Leben',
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
                                    'text' => 'Certificados <b>6 años consecutivos</b> como una de las mejores inmobiliarias para vivir.',
                                ],
                                [
                                    'badge_image' => '/storage/brand/sello4.png',
                                    'text' => '<b>Top-4 Chile y Top-9 Latinoamérica</b> 2025 en satisfacción y acompañamiento al cliente.',
                                ],
                                [
                                    'badge_image' => '/storage/brand/sello-best-place.svg',
                                    'text' => 'Más de <b>3.000 clientes felices</b> respaldan nuestro estándar de entrega.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'section_key' => 'project_of_month',
                        'title' => 'María Gracia en',
                        'subtitle' => 'Visita exclusiva a Edificio INN Puerto Varas',
                        'eyebrow' => 'Proyecto Destacado',
                        'type' => 'custom',
                        'sort_order' => 2,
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
                        'section_key' => 'videos_obras',
                        'title' => '06 Obras seleccionadas',
                        'subtitle' => 'Proyectos terminados y en desarrollo con altos estándares de diseño y sustentabilidad.',
                        'eyebrow' => 'Obras & Arquitectura',
                        'type' => 'custom',
                        'sort_order' => 3,
                        'is_active' => true,
                        'data' => [
                            'counter' => '06',
                            'highlight_image' => '/storage/inn/inn-overview-1.jpg',
                        ],
                    ],
                    [
                        'section_key' => 'banner_cta',
                        'title' => 'Encuentra tu próximo hogar o inversión',
                        'subtitle' => 'Asesoría experta y financiamiento a tu medida',
                        'eyebrow' => 'Tu Nuevo Espacio',
                        'type' => 'banner_cta',
                        'sort_order' => 4,
                        'is_active' => true,
                        'data' => [
                            'button_label' => 'Cotizar ahora',
                            'button_url' => '/cotizador',
                            'image_url' => '/storage/home/Mesa de trabajo.jpg',
                        ],
                    ],
                ],
            ],
            [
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
            ],
            [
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
            ],
            [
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
            ],
            [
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
            ],
            [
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
            ],
            [
                'slug' => 'brokers',
                'title' => 'Círculo de Brokers Leben',
                'subtitle' => 'Multiplica tus ventas y accede a comisiones preferenciales',
                'badge' => 'Círculo Leben',
                'hero_image_url' => '/storage/brokers/hero-brokers.jpg',
                'hero_video_url' => null,
                'seo_title' => 'Brokers | Círculo de Partners Leben',
                'seo_description' => 'Alianza para corredores y brokers inmobiliarios con comisiones de hasta 3.0% y liquidaciones rápidas.',
                'seo_og_image_url' => '/storage/brand/og-image.jpg',
                'is_published' => true,
                'sections' => [
                    [
                        'section_key' => 'tiers',
                        'title' => 'Niveles y Beneficios de Corretaje',
                        'subtitle' => 'Categorías diseñadas para potenciar tu gestión',
                        'eyebrow' => 'Programa de Partners',
                        'type' => 'cards_grid',
                        'sort_order' => 1,
                        'is_active' => true,
                        'data' => [
                            'tiers' => [
                                [
                                    'name' => 'Silver Partner',
                                    'volume' => 'Hasta 5.000 UF',
                                    'commission' => '2.0% + IVA',
                                    'payment_term' => '15 días contra promesa',
                                    'perks' => ['Brochures digitales', 'Asesor dedicado'],
                                ],
                                [
                                    'name' => 'Gold Partner',
                                    'volume' => '5.000 a 15.000 UF',
                                    'commission' => '2.5% + IVA',
                                    'payment_term' => '10 días contra promesa',
                                    'perks' => ['Renders 4K y material exclusivo', 'Eventos de lanzamiento privados', 'Asesor preferencial'],
                                ],
                                [
                                    'name' => 'Black Partner',
                                    'volume' => 'Más de 15.000 UF',
                                    'commission' => '3.0% + IVA',
                                    'payment_term' => '5 días contra promesa',
                                    'perks' => ['Comisión máxima', 'Soporte legal directo', 'Pre-venta exclusiva', 'Incentivos por metas'],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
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
            ],
            [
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
            ],
        ];

        foreach ($pages as $pData) {
            $sections = $pData['sections'] ?? [];
            $pruneObsolete = (bool) ($pData['prune_obsolete_sections'] ?? false);
            unset($pData['sections'], $pData['prune_obsolete_sections']);

            $page = Page::updateOrCreate(['slug' => $pData['slug']], $pData);

            if ($pruneObsolete) {
                $activeKeys = array_column($sections, 'section_key');
                PageSection::query()
                    ->where('page_id', $page->id)
                    ->whereNotIn('section_key', $activeKeys)
                    ->delete();
            }

            // Sync sections
            foreach ($sections as $sData) {
                if (empty($sData['content']) && ! empty($sData['data'])) {
                    $d = $sData['data'];
                    if (! empty($d['content'])) {
                        $sData['content'] = (string) $d['content'];
                    } elseif (! empty($d['description'])) {
                        $sData['content'] = '<p>'.nl2br(e($d['description'])).'</p>';
                    } elseif (! empty($d['text'])) {
                        $sData['content'] = '<p>'.nl2br(e($d['text'])).'</p>';
                    } elseif (! empty($d['disclaimer'])) {
                        $sData['content'] = '<p>'.nl2br(e($d['disclaimer'])).'</p>';
                    } elseif (! empty($d['paragraphs']) && is_array($d['paragraphs'])) {
                        $sData['content'] = implode("\n", array_map(fn ($p) => '<p>'.$p.'</p>', $d['paragraphs']));
                    }
                }

                PageSection::updateOrCreate(
                    [
                        'page_id' => $page->id,
                        'section_key' => $sData['section_key'],
                    ],
                    $sData
                );
            }
        }
    }
}
