<?php

namespace App\Models;

use App\Services\ProjectImageService;
use App\Support\LogsModelActivity;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class Proyecto extends Model
{
    use HasFactory;
    use LogsModelActivity;

    /**
     * @var array<string, string>
     */
    public const ZONA_OPTIONS = [
        'santiago' => 'Santiago',
        'sur' => 'Sur de Chile',
    ];

    /**
     * @var array<string, string>
     */
    public const ETAPA_OPTIONS = [
        'permiso_edificacion' => 'Permiso de edificación',
        'demolicion' => 'Demolición',
        'inicio_obra' => 'Inicio de obra',
        'excavacion_masiva' => 'Excavación masiva',
        'obra_gruesa' => 'Obra gruesa',
        'terminaciones' => 'Terminaciones',
        'recepcion_municipal_y_copropiedad' => 'Recepción Municipal y Copropiedad',
        'escrituracion' => 'Escrituración',
        'entrega' => 'Entrega',
        'postventa' => 'Postventa',
    ];

    /**
     * @var array<string, string>
     */
    public const ETAPA_ALIASES = [
        'permiso_de_edificacion' => 'permiso_edificacion',
        'inicio_de_obra' => 'inicio_obra',
        'construccion' => 'obra_gruesa',
        'entrega_inmediata' => 'entrega',
        'preventa' => 'permiso_edificacion',
        'venta' => 'inicio_obra',
    ];

    protected $table = 'proyectos';

    protected $fillable = [
        'salesforce_id',
        'name',
        'slug',
        'tipo',
        'descripcion',
        'direccion',
        'comuna',
        'provincia',
        'region',
        'zona',
        'email',
        'telefono',
        'pagina_web',
        'usar_pagina_web',
        'cotiza_url',
        'razon_social',
        'rut',
        'fecha_inicio_ventas',
        'fecha_entrega',
        'etapa',
        'horario_atencion',
        'is_active',
        'is_featured',
        'sort_order',
        'project_image_id',
        'project_image_curation',
        'gallery_image_ids',
        'salesforce_logo_url',
        'salesforce_portada_url',
        'valor_reserva_exigido_defecto_peso',
        'valor_reserva_exigido_min_peso',
        'descuento_defecto_cotizacion_web',
        'descuento_maximo_unidad',
        'descuento_iva',
        'entrega_inmediata',
        // Transbank Mall
        'transbank_commerce_code',
        // Pago manual por proyecto
        'manual_payment_instructions',
        'manual_payment_bank_accounts',
        'manual_payment_link',
        'recursos',
    ];

    protected $casts = [
        'fecha_inicio_ventas' => 'date',
        'tipo' => 'array',
        'valor_reserva_exigido_defecto_peso' => 'decimal:2',
        'valor_reserva_exigido_min_peso' => 'decimal:2',
        'descuento_defecto_cotizacion_web' => 'decimal:2',
        'descuento_maximo_unidad' => 'decimal:2',
        'descuento_iva' => 'decimal:2',
        'entrega_inmediata' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'usar_pagina_web' => 'boolean',
        'sort_order' => 'integer',
        'gallery_image_ids' => 'array',
        'manual_payment_bank_accounts' => 'array',
        'recursos' => 'array',
    ];

    /**
     * Boot del modelo
     */
    protected static function booted(): void
    {
        // Generar slug automáticamente si no existe
        static::creating(function (self $model) {
            if (! $model->slug) {
                $model->slug = Str::slug($model->name);
            }
        });

        static::updating(function (self $model) {
            if ($model->isDirty('name') && ! $model->isDirty('slug')) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public static function etapaOptions(): array
    {
        $aliases = SiteSetting::projectStageAliases();

        if ($aliases === []) {
            return self::ETAPA_OPTIONS;
        }

        $options = [];
        foreach (self::ETAPA_OPTIONS as $key => $defaultLabel) {
            $options[$key] = $aliases[$key] ?? $defaultLabel;
        }

        return $options;
    }

    public static function normalizeEtapa(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $raw = trim((string) $value);

        if ($raw === '') {
            return null;
        }

        if (array_key_exists($raw, self::ETAPA_OPTIONS)) {
            return $raw;
        }

        $normalizedKey = self::normalizeEtapaKey($raw);

        if ($normalizedKey === '') {
            return null;
        }

        if (array_key_exists($normalizedKey, self::ETAPA_OPTIONS)) {
            return $normalizedKey;
        }

        $dynamicAliases = SiteSetting::projectStageKeyAliasesMap();
        $aliasMatch = $dynamicAliases[$normalizedKey] ?? self::ETAPA_ALIASES[$normalizedKey] ?? null;
        if ($aliasMatch !== null) {
            return $aliasMatch;
        }

        // Fallback robusto para textos con codificación irregular (ej: "edificaciÃ³n").
        return self::matchEtapaByKeywords($normalizedKey);
    }

    public static function etapaLabel(mixed $value, ?string $projectSlug = null): ?string
    {
        if ($projectSlug !== null && trim($projectSlug) !== '') {
            $overrides = SiteSetting::projectStageOverrides();
            $slugKey = strtolower(trim($projectSlug));
            if (isset($overrides[$slugKey])) {
                return $overrides[$slugKey];
            }
        }

        $normalized = self::normalizeEtapa($value);

        if ($normalized === null) {
            return null;
        }

        $aliases = SiteSetting::projectStageAliases();

        return $aliases[$normalized] ?? self::ETAPA_OPTIONS[$normalized] ?? null;
    }

    /**
     * @return array<string, mixed>
     */
    public function syncPayload(): array
    {
        return Arr::only($this->attributesToArray(), self::syncableFields());
    }

    /**
     * @return list<string>
     */
    public static function syncableFields(): array
    {
        return [
            'salesforce_id',
            'name',
            'slug',
            'tipo',
            'descripcion',
            'direccion',
            'comuna',
            'provincia',
            'region',
            'email',
            'telefono',
            'pagina_web',
            'usar_pagina_web',
            'cotiza_url',
            'razon_social',
            'rut',
            'fecha_inicio_ventas',
            'fecha_entrega',
            'etapa',
            'horario_atencion',
            'is_active',
            'is_featured',
            'salesforce_logo_url',
            'salesforce_portada_url',
            'valor_reserva_exigido_defecto_peso',
            'valor_reserva_exigido_min_peso',
            'descuento_defecto_cotizacion_web',
            'descuento_maximo_unidad',
            'descuento_iva',
            'entrega_inmediata',
            'transbank_commerce_code',
            'manual_payment_instructions',
            'manual_payment_bank_accounts',
            'manual_payment_link',
        ];
    }

    private static function normalizeEtapaKey(string $value): string
    {
        $ascii = Str::of($value)
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '_')
            ->trim('_');

        return (string) $ascii;
    }

    private static function matchEtapaByKeywords(string $normalizedKey): ?string
    {
        if (str_contains($normalizedKey, 'permiso') && str_contains($normalizedKey, 'edific')) {
            return 'permiso_edificacion';
        }

        if (str_contains($normalizedKey, 'demol')) {
            return 'demolicion';
        }

        if (str_contains($normalizedKey, 'inicio') && str_contains($normalizedKey, 'obra')) {
            return 'inicio_obra';
        }

        if (str_contains($normalizedKey, 'excav')) {
            return 'excavacion_masiva';
        }

        if (str_contains($normalizedKey, 'obra') && (str_contains($normalizedKey, 'grues') || str_contains($normalizedKey, 'constru'))) {
            return 'obra_gruesa';
        }

        if (str_contains($normalizedKey, 'termina')) {
            return 'terminaciones';
        }

        if (str_contains($normalizedKey, 'recepcion') && str_contains($normalizedKey, 'municip')) {
            return 'recepcion_municipal_y_copropiedad';
        }

        if (str_contains($normalizedKey, 'escritur')) {
            return 'escrituracion';
        }

        if (str_contains($normalizedKey, 'entrega')) {
            return 'entrega';
        }

        if (str_contains($normalizedKey, 'postventa')) {
            return 'postventa';
        }

        return null;
    }

    protected function etapa(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value): ?string => self::normalizeEtapa($value) ?? $value,
            set: fn (mixed $value): ?string => self::normalizeEtapa($value) ?? ($this->normalizeRawString($value)),
        );
    }

    private function normalizeRawString(mixed $value): ?string
    {
        $raw = trim((string) $value);

        return $raw === '' ? null : $raw;
    }

    /**
     * Relación con imagen del proyecto (Media de Curator)
     */
    public function projectImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'project_image_id');
    }

    /**
     * Atributo computado: obtiene la URL de imagen del proyecto
     * Sigue la prioridad: imagen del proyecto > portada Salesforce > logo principal > ícono por defecto
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => ProjectImageService::getProjectImageUrl($this));
    }

    /**
     * Obtener el código de comercio Transbank para este proyecto
     * Prioriza el valor persistido en DB y, si no existe,
     * usa el fallback configurado por slug.
     */
    public function getTransbankCommerceCodeAttribute(): ?string
    {
        $storedValue = $this->getRawOriginal('transbank_commerce_code');

        if (filled($storedValue)) {
            return $storedValue;
        }

        $codes = config('payments.gateways.transbank.commerce_codes', []);

        return $codes[$this->slug] ?? null;
    }

    /**
     * Relación con Pagos
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'project_id');
    }

    /**
     * Relación con asesores del proyecto.
     */
    public function asesores(): BelongsToMany
    {
        return $this->belongsToMany(Asesor::class, 'asesor_proyecto')
            ->withTimestamps();
    }

    public function plantas(): HasMany
    {
        return $this->hasMany(Plant::class, 'salesforce_proyecto_id', 'salesforce_id');
    }

    public function detail(): HasOne
    {
        return $this->hasOne(ProjectDetail::class, 'project_id');
    }

    public function getCustomCssAttribute(): ?string
    {
        return $this->detail?->custom_css;
    }

    public function getCustomJsAttribute(): ?string
    {
        return $this->detail?->custom_js;
    }

    public function amenities(): HasManyThrough
    {
        return $this->hasManyThrough(ProjectAmenity::class, ProjectDetail::class, 'project_id', 'project_detail_id');
    }

    public function pois(): HasManyThrough
    {
        return $this->hasManyThrough(ProjectPoi::class, ProjectDetail::class, 'project_id', 'project_detail_id');
    }

    public function galleries(): HasManyThrough
    {
        return $this->hasManyThrough(ProjectGallery::class, ProjectDetail::class, 'project_id', 'project_detail_id');
    }

    /**
     * Resuelve la galería completa de imágenes del proyecto para el cotizador y el frontend.
     * Prioriza las imágenes del selector múltiple (`gallery_image_ids`), con fallback a la relación `galleries`.
     *
     * @return list<array<string, mixed>>
     */
    public function getResolvedGalleryAttribute(): array
    {
        $gallery = [];

        $imageIds = $this->gallery_image_ids;
        if (is_string($imageIds)) {
            $imageIds = json_decode($imageIds, true);
        }

        if (! empty($imageIds) && is_array($imageIds)) {
            $mediaItems = \Awcodes\Curator\Models\Media::whereIn('id', $imageIds)
                ->get()
                ->keyBy('id');

            $order = 0;
            foreach ($imageIds as $id) {
                if ($media = $mediaItems->get($id)) {
                    $order++;
                    $gallery[] = [
                        'id' => $media->id,
                        'image_id' => $media->id,
                        'url' => $media->url,
                        'image_url' => $media->url,
                        'thumbnail_url' => filled($media->thumbnail_url) ? (str_starts_with($media->thumbnail_url, 'http') ? $media->thumbnail_url : url($media->thumbnail_url)) : $media->url,
                        'title' => $media->title ?: $media->name,
                        'alt' => $media->alt ?: $media->name,
                        'alt_text' => $media->alt ?: $media->name,
                        'width' => $media->width,
                        'height' => $media->height,
                        'size' => $media->size,
                        'category' => 'general',
                        'sort_order' => $order,
                    ];
                }
            }
        }

        if (empty($gallery) && $this->detail) {
            foreach ($this->detail->galleries as $g) {
                $url = $g->resolved_image_url;
                if ($url) {
                    $gallery[] = [
                        'id' => $g->id,
                        'image_id' => $g->image_id,
                        'url' => $url,
                        'image_url' => $url,
                        'thumbnail_url' => filled($g->thumbnail_url) ? (str_starts_with($g->thumbnail_url, 'http') ? $g->thumbnail_url : url($g->thumbnail_url)) : $url,
                        'title' => $g->title,
                        'alt' => $g->alt_text ?? $g->title,
                        'alt_text' => $g->alt_text ?? $g->title,
                        'category' => $g->category ?? 'general',
                        'sort_order' => (int) $g->sort_order,
                    ];
                }
            }
        }

        return $gallery;
    }

    /**
     * Alcance: ordenar por sort_order y luego id
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    /**
     * Alcance: obtener proyectos activos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Alcance: obtener proyectos por etapa
     */
    public function scopeByEtapa($query, string $etapa)
    {
        return $query->where('etapa', $etapa);
    }

    /**
     * Alcance: obtener proyectos por región
     */
    public function scopeByRegion($query, string $region)
    {
        return $query->where('region', $region);
    }

    /**
     * Alcance: obtener proyectos por comuna
     */
    public function scopeByComuna($query, string $comuna)
    {
        return $query->where('comuna', $comuna);
    }

    /**
     * Alcance: obtener proyectos por tipo
     */
    public function scopeByTipo($query, string $tipo)
    {
        return $query->where(function ($subQuery) use ($tipo) {
            $subQuery->whereJsonContains('tipo', $tipo)
                ->orWhere('tipo', $tipo);
        });
    }

    /**
     * Lista de comunas únicas de proyectos (origen Salesforce).
     *
     * @return array<int, string>
     */
    public static function salesforceComunas(): array
    {
        return static::query()
            ->whereNotNull('comuna')
            ->pluck('comuna')
            ->map(static fn (mixed $value): string => trim((string) $value))
            ->filter(static fn (string $value): bool => $value !== '')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Normaliza la firma de una comuna para comparación tolerante.
     */
    public static function normalizeComunaSignature(string $value): string
    {
        return Str::of($value)
            ->ascii()
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', ' ')
            ->trim()
            ->toString();
    }

    /**
     * Resuelve una comuna contra la lista oficial de comunas de proyectos (Salesforce).
     * Si no coincide pero hay un proyecto asociado, recurre a la comuna del proyecto.
     */
    public static function resolveSalesforceComuna(?string $input, ?self $project = null): ?string
    {
        $comunas = static::salesforceComunas();

        if (filled($input)) {
            $cleanInput = static::normalizeComunaSignature((string) $input);

            foreach ($comunas as $comuna) {
                if (static::normalizeComunaSignature($comuna) === $cleanInput) {
                    return $comuna;
                }
            }
        }

        if ($project !== null && filled($project->comuna)) {
            $cleanProjectComuna = static::normalizeComunaSignature((string) $project->comuna);
            foreach ($comunas as $comuna) {
                if (static::normalizeComunaSignature($comuna) === $cleanProjectComuna) {
                    return $comuna;
                }
            }

            return trim((string) $project->comuna);
        }

        // Si no hay comunas registradas en la base de datos (e.g. tests sin seed), preservar el valor limpio
        if (empty($comunas) && filled($input)) {
            return trim((string) $input);
        }

        return null;
    }
}
