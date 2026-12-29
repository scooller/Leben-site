<?php

namespace App\Models;

use App\Support\LogsModelActivity;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use LaraZeus\Qr\Facades\Qr;

class SiteSetting extends Model
{
    use LogsModelActivity;

    /**
     * Eventos de marcaje por defecto (paridad con plugin utm-tag-leben v1.7.1).
     *
     * @var array<int, array{event_name: string, trigger: string, selector: string, enabled: bool}>
     */
    public const DEFAULT_UTM_EVENTS = [
        ['event_name' => 'page_view', 'trigger' => 'pageview', 'selector' => '', 'enabled' => true],
        ['event_name' => 'plant_click', 'trigger' => 'click', 'selector' => '[data-utm-event="plant_click"], .bs-plantas-slider-container:not(.bs-gallery-slider) a[data-fancybox], .bs-plantas-showcase a[data-fancybox]', 'enabled' => true],
        ['event_name' => 'reserve_click', 'trigger' => 'click', 'selector' => '[data-utm-event="reserve_click"]', 'enabled' => true],
        ['event_name' => 'reservation_attempt', 'trigger' => 'js', 'selector' => '', 'enabled' => true],
        ['event_name' => 'reservation_success', 'trigger' => 'js', 'selector' => '', 'enabled' => true],
        ['event_name' => 'reservation_error', 'trigger' => 'js', 'selector' => '', 'enabled' => true],
        ['event_name' => 'checkout_start', 'trigger' => 'js', 'selector' => '', 'enabled' => true],
        ['event_name' => 'checkout_success', 'trigger' => 'js', 'selector' => '', 'enabled' => true],
        ['event_name' => 'checkout_error', 'trigger' => 'js', 'selector' => '', 'enabled' => true],
        ['event_name' => 'form_submit', 'trigger' => 'submit', 'selector' => '', 'enabled' => true],
        ['event_name' => 'form_error', 'trigger' => 'js', 'selector' => '', 'enabled' => true],
        ['event_name' => 'wa_link', 'trigger' => 'click', 'selector' => 'a[href*="wa.me"], .link_whatsapp', 'enabled' => true],
        ['event_name' => 'click_email', 'trigger' => 'click', 'selector' => 'a[href^="mailto:"], .link_email', 'enabled' => true],
        ['event_name' => 'click_phone', 'trigger' => 'click', 'selector' => 'a[href^="tel:"], .link_telefono', 'enabled' => true],
        ['event_name' => 'brochure_download', 'trigger' => 'click', 'selector' => 'a[href$=".pdf"], .btn-brochure', 'enabled' => true],
        ['event_name' => 'tour_virtual_click', 'trigger' => 'click', 'selector' => '[data-utm-event="tour_virtual_click"], .btn-tour-virtual', 'enabled' => true],
        ['event_name' => 'cotizar_click', 'trigger' => 'click', 'selector' => '[data-utm-event="cotizar_click"], .btn-cotiza, .btn-cotizar', 'enabled' => true],
        ['event_name' => 'schedule_visit', 'trigger' => 'click', 'selector' => '[data-utm-event="schedule_visit"], .btn-agendar-visita', 'enabled' => true],
        ['event_name' => 'map_click', 'trigger' => 'click', 'selector' => '[data-utm-event="map_click"], .link_mapa', 'enabled' => true],
        ['event_name' => 'plant_filter', 'trigger' => 'click', 'selector' => '[data-utm-event="plant_filter"], .bs-plantas-showcase [data-action="filter"]', 'enabled' => true],
        ['event_name' => 'masterplan_hotspot_click', 'trigger' => 'click', 'selector' => '[data-utm-event="masterplan_hotspot_click"], .bs-hotspot-btn', 'enabled' => true],
        ['event_name' => 'masterplan_cta_click', 'trigger' => 'click', 'selector' => '[data-utm-event="masterplan_cta_click"], .bs-hotspot-popover a', 'enabled' => true],
        ['event_name' => 'entorno_category_click', 'trigger' => 'click', 'selector' => '[data-utm-event="entorno_category_click"], .bs-entorno-nav .nav-link', 'enabled' => true],
        ['event_name' => 'video_play', 'trigger' => 'click', 'selector' => '[data-utm-event="video_play"], .bs-video, .video-mask, .bs-video-overlay', 'enabled' => true],
    ];

    protected $fillable = [
        'site_name',
        'site_description',
        'site_url',
        'footer_menu',
        'footer_legal_text',
        'evento_sale',
        'mostrar_plantas',
        'plants_per_page',
        'logo_sale_id',
        'logo',
        'logo_dark',
        'favicon',
        'icon',
        'logo_id',
        'logo_dark_id',
        'favicon_id',
        'icon_id',
        'webawesome_theme',
        'webawesome_palette',
        'show_theme_toggle',
        'default_color_mode',
        'brand_color',
        'semantic_brand_color',
        'semantic_neutral_color',
        'semantic_success_color',
        'semantic_warning_color',
        'semantic_danger_color',
        'icon_family',
        'font_family_body',
        'font_family_heading',
        'google_fonts_stylesheet',
        'meta_keywords',
        'meta_author',
        'tag_manager_id',
        'og_image',
        'contact_email',
        'contact_phone',
        'contact_address',
        'contact_page_title',
        'contact_page_subtitle',
        'contact_page_content',
        'contact_form_fields',
        'contact_notification_email',
        'facebook_url',
        'instagram_url',
        'twitter_url',
        'linkedin_url',
        'youtube_url',
        'custom_css',
        'custom_js',
        'header_scripts',
        'footer_scripts',
        'maintenance_mode',
        'maintenance_use_html',
        'maintenance_message',
        'extra_settings',
        'gateway_transbank_enabled',
        'gateway_mercadopago_enabled',
        'gateway_manual_enabled',
        'gateway_proof_contact_email',
        'gateway_reservation_timeout_minutes',
        'gateway_transbank_config',
        'gateway_mercadopago_config',
        'gateway_manual_config',
        'banner_image',
        'banner_image_id',
        'banner_link',
        'dashboard_widget_order',
        'salesforce_sync_interval_minutes',
        'salesforce_sync_plant_types',
    ];

    protected $casts = [
        'maintenance_mode' => 'boolean',
        'maintenance_use_html' => 'boolean',
        'evento_sale' => 'boolean',
        'mostrar_plantas' => 'boolean',
        'show_theme_toggle' => 'boolean',
        'plants_per_page' => 'integer',
        'gateway_transbank_enabled' => 'boolean',
        'gateway_mercadopago_enabled' => 'boolean',
        'gateway_manual_enabled' => 'boolean',
        'gateway_reservation_timeout_minutes' => 'integer',
        'extra_settings' => 'array',
        'gateway_transbank_config' => 'array',
        'gateway_mercadopago_config' => 'array',
        'gateway_manual_config' => 'array',
        'dashboard_widget_order' => 'array',
        'salesforce_sync_interval_minutes' => 'integer',
        'salesforce_sync_plant_types' => 'array',
        'footer_menu' => 'array',
        'contact_form_fields' => 'array',
    ];

    /**
     * Relaciones con Curator Media
     */
    public function logoMedia()
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    public function logoDarkMedia()
    {
        return $this->belongsTo(Media::class, 'logo_dark_id');
    }

    public function iconMedia()
    {
        return $this->belongsTo(Media::class, 'icon_id');
    }

    public function faviconMedia()
    {
        return $this->belongsTo(Media::class, 'favicon_id');
    }

    public function bannerImageMedia()
    {
        return $this->belongsTo(Media::class, 'banner_image_id');
    }

    public function logoSaleMedia()
    {
        return $this->belongsTo(Media::class, 'logo_sale_id');
    }

    /**
     * Obtener la configuración (singleton)
     */
    public static function current(): self
    {
        $settings = static::firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'iLeben',
                'webawesome_theme' => 'mellow',
                'webawesome_palette' => 'natural',
                'brand_color' => '#eb0029',
                'footer_menu' => [
                    [
                        'label' => 'Proceso Reserva en Línea y Retracto',
                        'url' => '#',
                        'new_tab' => false,
                    ],
                    [
                        'label' => 'Representante Legal',
                        'url' => '#',
                        'new_tab' => false,
                    ],
                    [
                        'label' => 'Bases Legales',
                        'url' => '#',
                        'new_tab' => false,
                    ],
                ],
                'evento_sale' => false,
                'mostrar_plantas' => true,
                'plants_per_page' => 12,
                'contact_page_title' => 'Contacto',
                'contact_page_subtitle' => 'Estamos para ayudarte',
                'contact_page_content' => '<p>Si tienes dudas sobre nuestras plantas o el proceso de compra, escríbenos y te responderemos a la brevedad.</p>',
                'gateway_reservation_timeout_minutes' => 15,
                'salesforce_sync_interval_minutes' => 1440,
                'salesforce_sync_plant_types' => ['ESTACIONAMIENTO', 'DEPARTAMENTO', 'BODEGA', 'LOCAL'],
                'contact_form_fields' => [
                    [
                        'key' => 'name',
                        'label' => 'Nombre',
                        'type' => 'text',
                        'salesforce_field' => 'FirstName',
                        'placeholder' => 'Ingresa tu nombre completo',
                        'required' => true,
                    ],
                    [
                        'key' => 'rut',
                        'label' => 'RUT',
                        'type' => 'rut',
                        'salesforce_field' => 'RUT__c',
                        'placeholder' => '12.345.678-5',
                        'required' => false,
                    ],
                    [
                        'key' => 'email',
                        'label' => 'Email',
                        'type' => 'email',
                        'salesforce_field' => 'Email',
                        'placeholder' => 'correo@dominio.cl',
                        'required' => true,
                    ],
                    [
                        'key' => 'phone',
                        'label' => 'Teléfono',
                        'type' => 'tel',
                        'salesforce_field' => 'Phone',
                        'placeholder' => '+56 9 1234 5678',
                        'required' => false,
                    ],
                    [
                        'key' => 'message',
                        'label' => 'Mensaje',
                        'type' => 'textarea',
                        'salesforce_field' => 'Comentario_Cliente__c',
                        'placeholder' => 'Escribe tu consulta...',
                        'required' => true,
                    ],
                ],
            ]
        );

        $defaultSalesforcePlantTypes = ['ESTACIONAMIENTO', 'DEPARTAMENTO', 'BODEGA', 'LOCAL'];
        $requiresUpdate = false;

        if ($settings->salesforce_sync_interval_minutes === null) {
            $settings->salesforce_sync_interval_minutes = 1440;
            $requiresUpdate = true;
        }

        if ($settings->salesforce_sync_plant_types === null) {
            $settings->salesforce_sync_plant_types = $defaultSalesforcePlantTypes;
            $requiresUpdate = true;
        }

        if ($settings->gateway_reservation_timeout_minutes === null) {
            $settings->gateway_reservation_timeout_minutes = 15;
            $requiresUpdate = true;
        }

        if ($settings->plants_per_page === null) {
            $settings->plants_per_page = 12;
            $requiresUpdate = true;
        }

        if ($requiresUpdate) {
            $settings->save();
        }

        return $settings;
    }

    /**
     * Obtener un valor específico de configuración
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return static::current()->{$key} ?? $default;
    }

    public function qrOptions(): array
    {
        $extraSettings = is_array($this->extra_settings) ? $this->extra_settings : [];
        $qrSettings = data_get($extraSettings, 'qr', []);

        return Qr::getDefaultOptions(is_array($qrSettings) ? $qrSettings : []);
    }

    /**
     * Establecer un valor de configuración
     */
    public static function set(string $key, mixed $value): void
    {
        $settings = static::current();
        $settings->update([$key => $value]);
    }

    /**
     * Obtener todas las configuraciones como array
     */
    public static function allSettings(): array
    {
        return static::current()->toArray();
    }

    /**
     * Obtener la configuración segura para sincronización desde producción.
     *
     * @return array<string, mixed>
     */
    public function syncPayload(): array
    {
        $payload = Arr::only($this->attributesToArray(), self::syncableFields());
        $payload['extra_settings'] = $this->syncableExtraSettings();

        return $payload;
    }

    /**
     * @return list<string>
     */
    public static function syncableFields(): array
    {
        return [
            // Información Básica
            'site_name',
            'site_description',
            'site_url',
            'evento_sale',
            'mostrar_plantas',
            'plants_per_page',
            'footer_menu',
            'footer_legal_text',
            // Branding & Colores & Tipografía
            'webawesome_theme',
            'webawesome_palette',
            'show_theme_toggle',
            'default_color_mode',
            'icon_family',
            'brand_color',
            'semantic_brand_color',
            'semantic_neutral_color',
            'semantic_success_color',
            'semantic_warning_color',
            'semantic_danger_color',
            'font_family_body',
            'font_family_heading',
            'google_fonts_stylesheet',
            // SEO
            'meta_keywords',
            'meta_author',
            'tag_manager_id',
            // Contacto
            'contact_email',
            'contact_phone',
            'contact_address',
            'contact_page_title',
            'contact_page_subtitle',
            'contact_page_content',
            'contact_form_fields',
            'contact_notification_email',
            // Redes Sociales
            'facebook_url',
            'instagram_url',
            'twitter_url',
            'linkedin_url',
            'youtube_url',
            // Personalización
            'custom_css',
            'custom_js',
            'header_scripts',
            'footer_scripts',
            // Pasarelas de Pago
            'gateway_transbank_enabled',
            'gateway_mercadopago_enabled',
            'gateway_manual_enabled',
            'gateway_proof_contact_email',
            'gateway_reservation_timeout_minutes',
            'gateway_transbank_config',
            'gateway_mercadopago_config',
            'gateway_manual_config',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function syncableExtraSettings(): array
    {
        $extraSettings = is_array($this->extra_settings) ? $this->extra_settings : [];

        return $this->filterSyncableExtraSettings($extraSettings);
    }

    /**
     * Normaliza la configuración de UTM Tag & Marcajes expuesta en /api/v1/site-config.
     *
     * @param  array<string, mixed>  $extraSettings
     * @return array<string, mixed>
     */
    public static function buildUtmTagConfig(array $extraSettings): array
    {
        $extraParams = [];
        if (is_array($extraSettings['utm_extra_params'] ?? null)) {
            foreach ($extraSettings['utm_extra_params'] as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $key = trim((string) ($item['key'] ?? ''));
                if ($key === '') {
                    continue;
                }
                $extraParams[] = [
                    'key' => $key,
                    'default' => trim((string) ($item['default'] ?? '')),
                    'replace' => (bool) ($item['replace'] ?? true),
                ];
            }
        }

        $rules = [];
        if (is_array($extraSettings['utm_rules'] ?? null)) {
            foreach ($extraSettings['utm_rules'] as $rule) {
                if (! is_array($rule)) {
                    continue;
                }
                $contains = trim((string) ($rule['contains'] ?? ''));
                if ($contains === '') {
                    continue;
                }
                $rules[] = [
                    'contains' => $contains,
                    'replace' => (string) ($rule['replace'] ?? ''),
                ];
            }
        }

        $allowedTriggers = ['pageview', 'click', 'submit', 'js'];
        $rawEvents = $extraSettings['utm_custom_events'] ?? null;
        if (! is_array($rawEvents) || $rawEvents === []) {
            $customEvents = self::DEFAULT_UTM_EVENTS;
        } else {
            $customEvents = [];
            foreach ($rawEvents as $ev) {
                if (! is_array($ev)) {
                    continue;
                }
                $name = trim((string) ($ev['event_name'] ?? ''));
                if ($name === '') {
                    continue;
                }
                $trigger = (string) ($ev['trigger'] ?? 'click');
                $customEvents[] = [
                    'event_name' => $name,
                    'trigger' => in_array($trigger, $allowedTriggers, true) ? $trigger : 'click',
                    'selector' => trim((string) ($ev['selector'] ?? '')),
                    'enabled' => array_key_exists('enabled', $ev) ? (bool) $ev['enabled'] : true,
                ];
            }
        }

        $storageType = ($extraSettings['utm_storage_type'] ?? 'cookie') === 'session' ? 'session' : 'cookie';
        $cookieExpiry = max(1, min(3650, (int) ($extraSettings['utm_cookie_expiry'] ?? 1)));

        return [
            'clean_url' => array_key_exists('utm_clean_url', $extraSettings)
                ? (bool) $extraSettings['utm_clean_url']
                : true,
            'cookie_domain' => trim((string) ($extraSettings['utm_cookie_domain'] ?? '')),
            'storage_type' => $storageType,
            'cookie_expiry' => $cookieExpiry,
            'extra_params' => $extraParams,
            'case_sensitive' => (bool) ($extraSettings['utm_case_sensitive'] ?? false),
            'rules' => $rules,
            'enable_links' => (bool) ($extraSettings['utm_enable_links'] ?? false),
            'links_selector' => trim((string) ($extraSettings['utm_links_selector'] ?? '')),
            'enable_forms' => (bool) ($extraSettings['utm_enable_forms'] ?? false),
            'forms_selector' => trim((string) ($extraSettings['utm_forms_selector'] ?? '')),
            'custom_events' => $customEvents,
        ];
    }

    /**
     * @param  array<string, mixed>  $extraSettings
     * @return array<string, mixed>
     */
    public static function filterSyncableExtraSettings(array $extraSettings): array
    {
        $allowedDirectKeys = [
            'catalogo_no_disponible_titulo',
            'catalogo_no_disponible_mensaje',
            'default_meta_title',
            'default_og_title',
            'default_og_description',
            'twitter_site',
            'robots_default',
            'site_locale',
            'utm_source_default',
            'utm_medium_default',
            'utm_campaign_default',
            'utm_term_default',
            'utm_content_default',
            'utm_site_default',
            'utm_clean_url',
            'utm_cookie_domain',
            'utm_storage_type',
            'utm_cookie_expiry',
            'utm_extra_params',
            'utm_case_sensitive',
            'utm_rules',
            'utm_enable_links',
            'utm_links_selector',
            'utm_enable_forms',
            'utm_forms_selector',
            'utm_custom_events',
            'sale_utm_campaign',
            'sale_utm_campaign_channels',
            'sale_event_name',
            'sale_event_description',
            'sale_event_start_date',
            'sale_event_end_date',
            'conversion_scripts_enabled',
            'conversion_scripts_debug',
            'post_contact_script',
            'post_payment_script',
            'price_source',
            'price_percentage_source',
            'home_hero_type',
            'home_hero_video_desktop_url',
            'home_hero_video_mobile_url',
            'home_hero_link',
            'home_hero_link_new_tab',
            'contact_hero_alt',
            'contact_hero_link',
            'contact_hero_link_new_tab',
            'company_razon_social',
            'company_rut',
            'company_representante_legal',
            'company_rut_representante',
            'company_city',
            'company_schedule',
            'footer_copyright',
            'announcement_enabled',
            'announcement_id',
            'announcement_title',
            'announcement_message',
            'announcement_button_text',
        ];

        $filtered = [];

        foreach ($extraSettings as $key => $value) {
            $keyStr = (string) $key;
            $normalizedKey = strtolower($keyStr);

            if ($normalizedKey === 'salesforce_oauth' || str_starts_with($normalizedKey, 'salesforce_sync') || str_ends_with($normalizedKey, '_id')) {
                continue;
            }

            if ($normalizedKey === 'qr' && is_array($value)) {
                $filtered['qr'] = $value;

                continue;
            }

            if (in_array($keyStr, $allowedDirectKeys, true)) {
                $filtered[$keyStr] = $value;
            }
        }

        return $filtered;
    }

    /**
     * Obtener configuraciones públicas para el frontend
     */
    /**
     * Default project type options when none are customized in extra_settings.project_types.
     *
     * @var list<array{slug: string, label: string}>
     */
    public const DEFAULT_PROJECT_TYPES = [
        ['slug' => 'best', 'label' => 'Best'],
        ['slug' => 'broker', 'label' => 'Broker'],
        ['slug' => 'home', 'label' => 'Home'],
        ['slug' => 'icon', 'label' => 'Icon'],
        ['slug' => 'invest', 'label' => 'Invest'],
    ];

    /**
     * @return array<string, string>
     */
    public static function projectTypeOptions(): array
    {
        $extra = is_array(self::current()->extra_settings) ? self::current()->extra_settings : [];
        $items = $extra['project_types'] ?? null;

        if (! is_array($items) || $items === []) {
            $items = self::DEFAULT_PROJECT_TYPES;
        }

        $options = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $slug = trim((string) ($item['slug'] ?? ''));
            $label = trim((string) ($item['label'] ?? ''));
            if ($slug !== '' && $label !== '') {
                $options[$slug] = $label;
            }
        }

        return $options !== []
            ? $options
            : array_column(self::DEFAULT_PROJECT_TYPES, 'label', 'slug');
    }

    /**
     * Default visible stage labels (from Sale production config).
     *
     * @var array<string, string>
     */
    public const DEFAULT_PROJECT_STAGE_ALIASES = [
        'postventa' => 'Entrega inmediata',
        'entrega' => 'Entrega inmediata',
        'terminaciones' => 'Entrega inmediata',
        'permiso_edificacion' => 'Entrega inmediata',
        'inicio_obra' => 'Pronta entrega',
    ];

    /**
     * Default comma-separated input stage aliases (Salesforce / imports -> canonical stage).
     *
     * @var array<string, string>
     */
    public const DEFAULT_PROJECT_STAGE_KEY_ALIASES = [
        'permiso_edificacion' => 'permiso_de_edificacion, preventa',
        'inicio_obra' => 'inicio_de_obra, venta',
        'obra_gruesa' => 'construccion',
        'entrega' => 'entrega_inmediata',
    ];

    /**
     * Default per-project stage label overrides (from Sale production config).
     *
     * @var list<array{project_slug: string, label: string}>
     */
    public const DEFAULT_PROJECT_STAGE_OVERRIDES = [
        ['project_slug' => 'edificio-santo', 'label' => 'Entrega inmediata'],
        ['project_slug' => 'edificio-argomedo', 'label' => 'Entrega inmediata'],
        ['project_slug' => 'edificio-indi', 'label' => 'Entrega inmediata'],
        ['project_slug' => 'edificio-mood', 'label' => 'Entrega inmediata'],
        ['project_slug' => 'edificio-own', 'label' => 'Entrega inmediata'],
        ['project_slug' => 'edificio-suecia', 'label' => 'Entrega inmediata'],
        ['project_slug' => 'edificio-parque-germania', 'label' => 'Entrega inmediata'],
        ['project_slug' => 'edificio-indigo', 'label' => 'Entrega inmediata'],
        ['project_slug' => 'edificio-bold', 'label' => 'Pronta entrega'],
        ['project_slug' => 'edificio-capitanes', 'label' => 'Entrega inmediata'],
        ['project_slug' => 'edificio-inn', 'label' => 'Venta en verde'],
        ['project_slug' => 'edificio-living-town', 'label' => 'Venta en verde'],
        ['project_slug' => 'edificio-baum', 'label' => 'Venta en verde'],
    ];

    /**
     * @return array<string, string>
     */
    public static function projectStageAliases(): array
    {
        $extra = is_array(self::current()->extra_settings) ? self::current()->extra_settings : [];
        $hasKey = array_key_exists('project_stage_aliases', $extra);
        $raw = $hasKey ? $extra['project_stage_aliases'] : self::DEFAULT_PROJECT_STAGE_ALIASES;

        if (! is_array($raw)) {
            return [];
        }

        $aliases = [];
        foreach ($raw as $key => $value) {
            $k = trim((string) $key);
            $v = trim((string) $value);
            if ($k !== '' && $v !== '') {
                $aliases[$k] = $v;
            }
        }

        return $aliases;
    }

    /**
     * Returns input_alias_key => canonical_stage_key parsed from comma-separated Textareas.
     *
     * @return array<string, string>
     */
    public static function projectStageKeyAliasesMap(): array
    {
        $extra = is_array(self::current()->extra_settings) ? self::current()->extra_settings : [];
        $hasKey = array_key_exists('project_stage_key_aliases', $extra);
        $raw = $hasKey ? $extra['project_stage_key_aliases'] : self::DEFAULT_PROJECT_STAGE_KEY_ALIASES;

        if (! is_array($raw)) {
            return [];
        }

        $map = [];
        foreach ($raw as $canonicalKey => $csvValue) {
            $target = trim((string) $canonicalKey);
            if ($target === '' || ! is_string($csvValue)) {
                continue;
            }

            foreach (explode(',', $csvValue) as $piece) {
                $normalized = strtolower(trim($piece));
                $normalized = preg_replace('/[^a-z0-9]+/', '_', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $normalized) ?: $normalized);
                $normalized = trim((string) $normalized, '_');
                if ($normalized !== '') {
                    $map[$normalized] = $target;
                }
            }
        }

        return $map;
    }

    /**
     * Returns project_slug => stage_label overrides.
     *
     * @return array<string, string>
     */
    public static function projectStageOverrides(): array
    {
        $extra = is_array(self::current()->extra_settings) ? self::current()->extra_settings : [];
        $hasKey = array_key_exists('project_stage_overrides', $extra);
        $raw = $hasKey ? $extra['project_stage_overrides'] : self::DEFAULT_PROJECT_STAGE_OVERRIDES;

        if (! is_array($raw)) {
            return [];
        }

        $overrides = [];
        foreach ($raw as $item) {
            if (! is_array($item)) {
                continue;
            }
            $slug = strtolower(trim((string) ($item['project_slug'] ?? '')));
            $label = trim((string) ($item['label'] ?? ''));
            if ($slug !== '' && $label !== '') {
                $overrides[$slug] = $label;
            }
        }

        return $overrides;
    }

    public static function forFrontend(?Request $request = null): array
    {
        $settings = static::current();
        $settings->load(['logoMedia', 'logoDarkMedia', 'faviconMedia', 'iconMedia', 'logoSaleMedia']);

        $isPreviewAuthorized = $request instanceof Request && FrontendPreviewLink::isAuthorizedForRequest($request);

        $hasValidToken = false;
        if ($request instanceof Request && filled($request->bearerToken())) {
            $accessToken = \App\Models\PersonalAccessToken::findToken($request->bearerToken());
            $hasValidToken = $accessToken instanceof \App\Models\PersonalAccessToken
                && ($accessToken->expires_at === null || $accessToken->expires_at->isFuture());
        }

        $mostrarPlantas = (bool) ($settings->mostrar_plantas ?? true);

        if (! $mostrarPlantas && $isPreviewAuthorized) {
            $mostrarPlantas = true;
        }

        $extraSettings = is_array($settings->extra_settings) ? $settings->extra_settings : [];
        $resolveMedia = static function ($rawMediaId): ?Media {
            if (! $rawMediaId) {
                return null;
            }

            if (is_array($rawMediaId)) {
                $rawMediaId = $rawMediaId['id'] ?? reset($rawMediaId) ?: null;
            }

            if (is_object($rawMediaId)) {
                if ($rawMediaId instanceof Media) {
                    return $rawMediaId;
                }
                if ($rawMediaId instanceof \Illuminate\Support\Collection) {
                    $first = $rawMediaId->first();

                    return $first instanceof Media ? $first : ($first ? Media::query()->find($first) : null);
                }
                $rawMediaId = $rawMediaId->id ?? null;
            }

            if (! $rawMediaId) {
                return null;
            }

            $media = Media::query()->find($rawMediaId);

            if ($media instanceof Media) {
                return $media;
            }

            if ($media instanceof \Illuminate\Support\Collection) {
                return $media->first();
            }

            return null;
        };

        $resolveMediaUrl = static function ($rawMediaId) use ($resolveMedia): ?string {
            if (is_array($rawMediaId) && isset($rawMediaId['url'])) {
                $url = (string) $rawMediaId['url'];
            } elseif (is_object($rawMediaId) && isset($rawMediaId->url)) {
                $url = (string) $rawMediaId->url;
            } else {
                $url = $resolveMedia($rawMediaId)?->url;
            }

            if (! $url) {
                return null;
            }

            return (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))
                ? $url
                : url($url);
        };

        $homeHeroDesktopImage = $resolveMedia($extraSettings['home_hero_image_desktop_id'] ?? $extraSettings['home_hero_image_id'] ?? null)?->url;
        $homeHeroMobileImage = $resolveMedia($extraSettings['home_hero_image_mobile_id'] ?? $extraSettings['home_hero_image_id'] ?? null)?->url;
        $homeHeroVideoPoster = $resolveMedia($extraSettings['home_hero_video_poster_id'] ?? null)?->url;
        $contactHeroDesktopImage = $resolveMedia($extraSettings['contact_hero_image_desktop_id'] ?? $extraSettings['contact_hero_image_id'] ?? null)?->url;
        $contactHeroMobileImage = $resolveMedia($extraSettings['contact_hero_image_mobile_id'] ?? $extraSettings['contact_hero_image_id'] ?? null)?->url;

        $featuredProject = [
            'month_label' => $extraSettings['featured_project_month_label'] ?? 'Proyecto destacado del mes',
        ];

        $newsOfMonthPhoto = $resolveMediaUrl($extraSettings['news_of_month_photo_id'] ?? $extraSettings['project_of_month_photo_id'] ?? null);
        $newsOfMonthVideo = $resolveMediaUrl($extraSettings['news_of_month_video_id'] ?? $extraSettings['project_of_month_video_id'] ?? null);
        $rawVideoUrl = $extraSettings['news_of_month_video_url'] ?? $extraSettings['project_of_month_video_url'] ?? null;
        if (is_string($rawVideoUrl) && (str_starts_with($rawVideoUrl, '/storage/') || str_starts_with($rawVideoUrl, 'storage/'))) {
            $rawVideoUrl = null;
        }

        $newsOfMonth = [
            'enabled' => (bool) ($extraSettings['news_of_month_enabled'] ?? $extraSettings['project_of_month_enabled'] ?? true),
            'title' => $extraSettings['news_of_month_title'] ?? $extraSettings['project_of_month_title'] ?? 'María Gracia en',
            'title_highlight' => $extraSettings['news_of_month_title_highlight'] ?? $extraSettings['project_of_month_title_highlight'] ?? 'Leben',
            'description' => $extraSettings['news_of_month_description'] ?? $extraSettings['project_of_month_description'] ?? 'La creadora de contenido y conductora María Gracia Subercaseaux visitó junto a su marido Waldemar Méndez nuestro proyecto INN en Puerto Varas y quedó maravillada con sus espacios interiores, terminaciones, diseño y la calidez de los ambientes. Una visita muy especial que nos permite mostrar cómo este edificio no solo propone departamentos frente al lago, sino una nueva forma de disfrutar el sur con sofisticación.',
            'text' => $extraSettings['news_of_month_description'] ?? $extraSettings['project_of_month_description'] ?? 'La creadora de contenido y conductora María Gracia Subercaseaux visitó junto a su marido Waldemar Méndez nuestro proyecto INN en Puerto Varas y quedó maravillada con sus espacios interiores, terminaciones, diseño y la calidez de los ambientes. Una visita muy especial que nos permite mostrar cómo este edificio no solo propone departamentos frente al lago, sino una nueva forma de disfrutar el sur con sofisticación.',
            'photo_url' => $newsOfMonthPhoto,
            'video_url' => $newsOfMonthVideo ?: $rawVideoUrl,
            'button_text' => $extraSettings['news_of_month_button_text'] ?? $extraSettings['project_of_month_button_text'] ?? 'Ver proyecto INN',
            'button_link' => $extraSettings['news_of_month_button_link'] ?? $extraSettings['project_of_month_button_link'] ?? '/proyectos/inn',
            'button_icon' => $extraSettings['news_of_month_button_icon'] ?? null,
            'section_class' => $extraSettings['news_of_month_section_class'] ?? null,
            'image_class' => $extraSettings['news_of_month_image_class'] ?? null,
        ];
        $ogImageFromCurator = $resolveMediaUrl($extraSettings['og_image_id'] ?? null);
        $saleOgImageFromCurator = $resolveMediaUrl($extraSettings['sale_og_image_id'] ?? null);
        $priceSource = $extraSettings['price_source'] ?? 'final';
        $pricePercentageSource = $extraSettings['price_percentage_source'] ?? 'web_discount';

        $saleUtmCampaign = null;
        if ($settings->evento_sale) {
            if (is_string($extraSettings['sale_utm_campaign'] ?? null) && trim((string) $extraSettings['sale_utm_campaign']) !== '') {
                $saleUtmCampaign = trim((string) $extraSettings['sale_utm_campaign']);
            } elseif (is_string($extraSettings['sale_event_name'] ?? null) && trim((string) $extraSettings['sale_event_name']) !== '') {
                $saleUtmCampaign = trim((string) $extraSettings['sale_event_name']);
            } elseif (is_string($extraSettings['utm_campaign_default'] ?? null) && trim((string) $extraSettings['utm_campaign_default']) !== '') {
                $saleUtmCampaign = trim((string) $extraSettings['utm_campaign_default']);
            }
        }

        return [
            'cache_version' => \App\Support\ApiCache::version(),
            'site_name' => $settings->site_name,
            'site_description' => $settings->site_description,
            'site_url' => $settings->site_url,
            'footer_menu' => is_array($settings->footer_menu) ? $settings->footer_menu : [],
            'footer_legal_text' => $settings->footer_legal_text,
            'evento_sale' => (bool) $settings->evento_sale,
            'price_source' => in_array($priceSource, ['final', 'base'], true)
                ? $priceSource
                : 'final',
            'price_percentage_source' => in_array($pricePercentageSource, ['max_unit', 'web_discount'], true)
                ? $pricePercentageSource
                : 'web_discount',
            'mostrar_plantas' => $mostrarPlantas,
            'catalogo_no_disponible_titulo' => $extraSettings['catalogo_no_disponible_titulo'] ?? 'Próximamente',
            'catalogo_no_disponible_mensaje' => $extraSettings['catalogo_no_disponible_mensaje'] ?? 'El catálogo de plantas no está disponible por el momento.',
            'logo_sale' => $settings->logoSaleMedia?->url ?? null,
            'logo' => $settings->logoMedia?->url ?? null,
            'logo_dark' => $settings->logoDarkMedia?->url ?? null,
            'favicon' => $settings->faviconMedia?->url ?? null,
            'icon' => $settings->iconMedia?->url ?? null,
            'webawesome_theme' => $settings->webawesome_theme ?? 'mellow',
            'webawesome_palette' => $settings->webawesome_palette ?? 'natural',
            'show_theme_toggle' => (bool) ($settings->show_theme_toggle ?? true),
            'default_color_mode' => $settings->default_color_mode ?? 'system',
            'brand_color' => $settings->brand_color ?? '#eb0029',
            'semantic_brand_color' => $settings->semantic_brand_color ?? 'blue',
            'semantic_neutral_color' => $settings->semantic_neutral_color ?? 'gray',
            'semantic_success_color' => $settings->semantic_success_color ?? 'green',
            'semantic_warning_color' => $settings->semantic_warning_color ?? 'yellow',
            'semantic_danger_color' => $settings->semantic_danger_color ?? 'red',
            'icon_family' => $settings->icon_family ?? 'classic',
            'font_family_body' => $settings->font_family_body,
            'font_family_heading' => $settings->font_family_heading,
            'google_fonts_stylesheet' => $settings->google_fonts_stylesheet,
            'seo' => [
                'meta_keywords' => $settings->meta_keywords,
                'meta_author' => $settings->meta_author,
                'tag_manager_id' => $settings->tag_manager_id,
                'stape_server_url' => is_string($extraSettings['stape_server_url'] ?? null) && trim($extraSettings['stape_server_url']) !== ''
                    ? rtrim(trim($extraSettings['stape_server_url']), '/')
                    : null,
                'stape_container_id' => is_string($extraSettings['stape_container_id'] ?? null) && trim($extraSettings['stape_container_id']) !== ''
                    ? trim($extraSettings['stape_container_id'])
                    : null,
                'stape_cookie_keeper' => (bool) ($extraSettings['stape_cookie_keeper'] ?? false),
                'default_meta_title' => is_string($extraSettings['default_meta_title'] ?? null)
                    ? trim((string) $extraSettings['default_meta_title'])
                    : null,
                'default_og_title' => is_string($extraSettings['default_og_title'] ?? null)
                    ? trim((string) $extraSettings['default_og_title'])
                    : null,
                'default_og_description' => is_string($extraSettings['default_og_description'] ?? null)
                    ? trim((string) $extraSettings['default_og_description'])
                    : null,
                'twitter_site' => is_string($extraSettings['twitter_site'] ?? null)
                    ? trim((string) $extraSettings['twitter_site'])
                    : null,
                'robots_default' => is_string($extraSettings['robots_default'] ?? null)
                    ? trim((string) $extraSettings['robots_default'])
                    : 'index,follow',
                'site_locale' => is_string($extraSettings['site_locale'] ?? null)
                    ? trim((string) $extraSettings['site_locale'])
                    : 'es-CL',
                'utm_source_default' => is_string($extraSettings['utm_source_default'] ?? null)
                    ? trim((string) $extraSettings['utm_source_default'])
                    : 'direct',
                'utm_medium_default' => is_string($extraSettings['utm_medium_default'] ?? null)
                    ? trim((string) $extraSettings['utm_medium_default'])
                    : 'organic',
                'utm_campaign_default' => is_string($extraSettings['utm_campaign_default'] ?? null)
                    ? trim((string) $extraSettings['utm_campaign_default'])
                    : 'campaign',
                'sale_utm_campaign' => is_string($extraSettings['sale_utm_campaign'] ?? null)
                    ? trim((string) $extraSettings['sale_utm_campaign'])
                    : null,
                'sale_campaign_override' => $saleUtmCampaign,
                'sale_utm_campaign_channels' => array_key_exists('sale_utm_campaign_channels', $extraSettings)
                    ? array_values((array) $extraSettings['sale_utm_campaign_channels'])
                    : array_values(array_filter([(string) ContactChannel::getDefault()?->id])),
                'sale_utm_campaign_channel_slugs' => array_values(ContactChannel::query()
                    ->whereIn('id', array_key_exists('sale_utm_campaign_channels', $extraSettings)
                        ? (array) $extraSettings['sale_utm_campaign_channels']
                        : array_values(array_filter([(string) ContactChannel::getDefault()?->id])))
                    ->pluck('slug')
                    ->all()),
                'utm_term_default' => is_string($extraSettings['utm_term_default'] ?? null)
                    ? trim((string) $extraSettings['utm_term_default'])
                    : 'none',
                'utm_content_default' => is_string($extraSettings['utm_content_default'] ?? null)
                    ? trim((string) $extraSettings['utm_content_default'])
                    : 'none',
                'utm_site_default' => is_string($extraSettings['utm_site_default'] ?? null)
                    ? trim((string) $extraSettings['utm_site_default'])
                    : '',
                'utm_tag' => self::buildUtmTagConfig($extraSettings),
                // og_image: during an active sale event, prefer the dedicated sale OG image
                'og_image' => ($settings->evento_sale && $saleOgImageFromCurator)
                    ? $saleOgImageFromCurator
                    : ($ogImageFromCurator ?? ($settings->og_image ? (str_starts_with($settings->og_image, 'http') ? $settings->og_image : url($settings->og_image)) : null)),
                // sale_event: null when evento_sale is off; object with all fields when on
                'sale_event' => $settings->evento_sale ? [
                    'name' => is_string($extraSettings['sale_event_name'] ?? null)
                        ? trim((string) $extraSettings['sale_event_name'])
                        : null,
                    'utm_campaign' => $saleUtmCampaign,
                    'description' => is_string($extraSettings['sale_event_description'] ?? null)
                        ? trim((string) $extraSettings['sale_event_description'])
                        : null,
                    'start_date' => is_string($extraSettings['sale_event_start_date'] ?? null)
                        ? trim((string) $extraSettings['sale_event_start_date'])
                        : null,
                    'end_date' => is_string($extraSettings['sale_event_end_date'] ?? null)
                        ? trim((string) $extraSettings['sale_event_end_date'])
                        : null,
                    'og_image' => $saleOgImageFromCurator ?: ($ogImageFromCurator ?? ($settings->og_image ? (str_starts_with($settings->og_image, 'http') ? $settings->og_image : url($settings->og_image)) : null)),
                ] : null,
            ],
            'contact' => [
                'email' => $settings->contact_email,
                'phone' => $settings->contact_phone,
                'address' => $settings->contact_address,
            ],
            'contact_page' => [
                'title' => $settings->contact_page_title,
                'subtitle' => $settings->contact_page_subtitle,
                'content' => $settings->contact_page_content,
                'form_fields' => is_array($settings->contact_form_fields) ? $settings->contact_form_fields : [],
            ],
            'social' => [
                'facebook' => $settings->facebook_url,
                'instagram' => $settings->instagram_url,
                'twitter' => $settings->twitter_url,
                'linkedin' => $settings->linkedin_url,
                'youtube' => $settings->youtube_url,
            ],
            'social_links' => [
                'facebook' => $settings->facebook_url ?? 'https://www.facebook.com/inmobiliarialeben',
                'instagram' => $settings->instagram_url ?? 'https://www.instagram.com/inmobiliarialeben',
                'linkedin' => $settings->linkedin_url ?? 'https://www.linkedin.com/company/ileben/posts/?feedView=all',
            ],
            'company' => [
                'razon_social' => $extraSettings['company_razon_social'] ?? 'Inmobiliaria Cenit Limitada',
                'rut' => $extraSettings['company_rut'] ?? '76.065.957-6',
                'representante_legal' => $extraSettings['company_representante_legal'] ?? 'Juan Ignacio Pinto',
                'rut_representante' => $extraSettings['company_rut_representante'] ?? '15.378.760-3',
                'address' => [
                    'street' => $settings->contact_address ?? 'Dr. Manuel Barros Borgoño 386',
                    'city' => $extraSettings['company_city'] ?? 'Providencia, Santiago, Chile',
                ],
                'schedule' => is_array($extraSettings['company_schedule'] ?? null)
                    ? $extraSettings['company_schedule']
                    : [
                        'Lun a Vie: 09:00 a 14:00 hrs',
                        'y 15:00 a 18:00 hrs',
                    ],
                'phone' => $settings->contact_phone ?? '+569 9129 7804',
                'email' => $settings->contact_email ?? 'info@ileben.cl',
            ],
            'legal' => [
                'disclaimer' => $settings->footer_legal_text ?? 'La promoción se encuentra adscrita en las Bases de promoción protocolizadas...',
                'copyright' => $extraSettings['footer_copyright'] ?? '© 2027 Leben. Todos los derechos reservados.',
            ],
            'announcement' => [
                'enabled' => (bool) ($extraSettings['announcement_enabled'] ?? false),
                'id' => $extraSettings['announcement_id'] ?? 'aviso-atencion-especial-2026',
                'title' => $extraSettings['announcement_title'] ?? 'Horario Especial de Atención',
                'message' => $extraSettings['announcement_message'] ?? 'Informamos a nuestros clientes e inversionistas que...',
                'button_text' => $extraSettings['announcement_button_text'] ?? 'Entendido',
            ],
            'custom_css' => $settings->custom_css,
            'header_scripts' => $settings->header_scripts,
            'footer_scripts' => $settings->footer_scripts,
            'conversion_scripts' => [
                'enabled' => (bool) ($extraSettings['conversion_scripts_enabled'] ?? false),
                'debug' => (bool) ($extraSettings['conversion_scripts_debug'] ?? false),
                'post_contact_script' => is_string($extraSettings['post_contact_script'] ?? null)
                    ? trim((string) $extraSettings['post_contact_script'])
                    : null,
                'post_payment_script' => is_string($extraSettings['post_payment_script'] ?? null)
                    ? trim((string) $extraSettings['post_payment_script'])
                    : null,
            ],
            'plants_per_page' => (int) ($settings->plants_per_page ?? 12),
            'plants_default_order' => $extraSettings['plants_default_order'] ?? 'discounts',
            'maintenance_mode' => $settings->maintenance_mode && ! $isPreviewAuthorized,
            'maintenance_message' => $settings->maintenance_message,
            'featured_project' => $featuredProject,
            'news_of_month' => $newsOfMonth,
            'project_of_month' => $newsOfMonth,
            'project_types' => self::projectTypeOptions(),
            'project_stage_aliases' => self::projectStageAliases(),
            'project_stage_key_aliases' => self::projectStageKeyAliasesMap(),
            'project_stage_overrides' => self::projectStageOverrides(),
            'hero' => [
                'home' => [
                    'type' => $extraSettings['home_hero_type'] ?? 'video',
                    'image' => $homeHeroDesktopImage,
                    'image_desktop' => $homeHeroDesktopImage,
                    'image_mobile' => $homeHeroMobileImage,
                    'video_desktop_url' => $extraSettings['home_hero_video_desktop_url'] ?? null,
                    'video_mobile_url' => $extraSettings['home_hero_video_mobile_url'] ?? null,
                    'video_poster_url' => $homeHeroVideoPoster,
                    'poster_url' => $homeHeroVideoPoster,
                    'poster' => $homeHeroVideoPoster,
                    'link' => is_string($extraSettings['home_hero_link'] ?? null) && trim((string) $extraSettings['home_hero_link']) !== ''
                        ? trim((string) $extraSettings['home_hero_link'])
                        : null,
                    'link_new_tab' => (bool) ($extraSettings['home_hero_link_new_tab'] ?? false),
                    'section_class' => $extraSettings['home_hero_section_class'] ?? null,
                    'image_class' => $extraSettings['home_hero_image_class'] ?? null,
                ],
                'contact' => [
                    'image' => $contactHeroDesktopImage,
                    'image_desktop' => $contactHeroDesktopImage,
                    'image_mobile' => $contactHeroMobileImage,
                    'alt' => $extraSettings['contact_hero_alt'] ?? 'Contacto',
                    'link' => is_string($extraSettings['contact_hero_link'] ?? null) && trim((string) $extraSettings['contact_hero_link']) !== ''
                        ? trim((string) $extraSettings['contact_hero_link'])
                        : null,
                    'link_new_tab' => (bool) ($extraSettings['contact_hero_link_new_tab'] ?? false),
                    'section_class' => $extraSettings['contact_hero_section_class'] ?? null,
                    'image_class' => $extraSettings['contact_hero_image_class'] ?? null,
                ],
            ],
            ...($hasValidToken ? [
                'payment_gateways' => [
                    'transbank' => [
                        'enabled' => $settings->gateway_transbank_enabled,
                        'config' => $settings->gateway_transbank_config ?? [],
                    ],
                    'mercadopago' => [
                        'enabled' => $settings->gateway_mercadopago_enabled,
                        'config' => $settings->gateway_mercadopago_config ?? [],
                    ],
                    'manual' => [
                        'enabled' => $settings->gateway_manual_enabled,
                        'config' => $settings->gateway_manual_config ?? [],
                    ],
                    'price_source' => in_array($priceSource, ['final', 'base'], true)
                        ? $priceSource
                        : 'final',
                    'price_percentage_source' => in_array($pricePercentageSource, ['max_unit', 'web_discount'], true)
                        ? $pricePercentageSource
                        : 'web_discount',
                    'reservation_timeout_minutes' => $settings->gateway_reservation_timeout_minutes ?? 15,
                ],
            ] : []),
        ];
    }

    public function isChannelEligibleForSaleUtmCampaign(?ContactChannel $channel): bool
    {
        if ($channel === null || ! (bool) $this->evento_sale) {
            return false;
        }

        $extraSettings = is_array($this->extra_settings) ? $this->extra_settings : [];

        $hasExplicitSetting = array_key_exists('sale_utm_campaign_channels', $extraSettings);
        $configuredChannels = $hasExplicitSetting
            ? (array) $extraSettings['sale_utm_campaign_channels']
            : array_values(array_filter([(string) ContactChannel::getDefault()?->id]));

        if (empty($configuredChannels)) {
            return false;
        }

        $allowedIdentifiers = array_map('strval', $configuredChannels);

        return in_array((string) $channel->id, $allowedIdentifiers, true)
            || in_array((string) $channel->slug, $allowedIdentifiers, true);
    }

    public function shouldSyncInactiveProjectsToSalesforce(): bool
    {
        $extraSettings = is_array($this->extra_settings) ? $this->extra_settings : [];

        return (bool) ($extraSettings['salesforce_sync_inactive_projects'] ?? true);
    }
}
