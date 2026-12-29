<?php

namespace App\Filament\Pages;

use App\Filament\Actions\ClearApiCacheAction;
use App\Filament\Actions\SyncFromProductionAction;
use App\Filament\Actions\SyncPlantsAction;
use App\Filament\Actions\SyncProjectsAction;
use App\Models\ContactChannel;
use App\Models\Proyecto;
use App\Models\SiteSetting;
use App\Services\Salesforce\SalesforceCaseMapper;
use App\Support\CssClassInput;
use App\Support\LucideIconOptions;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Awcodes\Curator\Components\Forms\RichEditor\AttachCuratorMediaPlugin;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Concerns\HasUnsavedDataChangesAlert;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use Throwable;
use UnitEnum;

class SiteSettings extends Page implements HasForms
{
    use HasUnsavedDataChangesAlert;
    use InteractsWithForms;

    /**
     * @return array<string, string>
     */
    public static function projectOptions(): array
    {
        return Proyecto::query()
            ->orderBy('is_active', 'desc')
            ->orderBy('name')
            ->orderBy('comuna')
            ->get(['name', 'comuna', 'is_active'])
            ->mapWithKeys(static function (Proyecto $proyecto): array {
                $name = trim((string) $proyecto->name);
                $comuna = trim((string) ($proyecto->comuna ?? ''));
                $isActive = (bool) $proyecto->is_active;

                if ($name === '') {
                    return [];
                }

                $label = $comuna !== '' ? "{$name} ({$comuna})" : $name;

                if (! $isActive) {
                    $label = "[Inactivo] {$label}";
                }

                return [$name => $label];
            })
            ->toArray();
    }

    /**
     * @return array<int, \Filament\Schemas\Components\Component>
     */
    public static function getContactFormFieldsSchema(): array
    {
        return [
            TextInput::make('label')
                ->label('Etiqueta')
                ->required()
                ->maxLength(100)
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                    if (filled($state) && ! filled($get('key'))) {
                        $suggestedKey = SalesforceCaseMapper::normalizeInternalKey($state);
                        $set('key', $suggestedKey);

                        if (! filled($get('salesforce_field')) && filled($suggestedKey)) {
                            $set('salesforce_field', SalesforceCaseMapper::defaultPayloadFieldForKey($suggestedKey));
                        }
                    }
                }),

            TextInput::make('key')
                ->label('Clave interna')
                ->required()
                ->maxLength(50)
                ->distinct()
                ->validationMessages([
                    'distinct' => 'Esta clave interna ya está en uso por otro campo. Usa una clave única.',
                ])
                ->live(onBlur: true)
                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                    if (! filled($get('salesforce_field'))) {
                        $set('salesforce_field', SalesforceCaseMapper::defaultPayloadFieldForKey($state));
                    }
                })
                ->helperText('Ej: name, rut, email, reason, message'),

            TextInput::make('icon')
                ->label('Ícono')
                ->maxLength(100)
                ->placeholder('Ej: envelope, phone, map-location')
                ->helperText('Nombre del ícono de Web Awesome que se mostrará en el campo.'),

            Select::make('type')
                ->label('Tipo')
                ->options([
                    'text' => 'Texto',
                    'email' => 'Email',
                    'tel' => 'Teléfono',
                    'number' => 'Número',
                    'textarea' => 'Área de texto',
                    'rut' => 'RUT',
                    'select' => 'Selector',
                ])
                ->required()
                ->default('text')
                ->live(),

            Select::make('salesforce_field')
                ->label('Campo en Payload Salesforce')
                ->placeholder('Sin mapeo directo / Automático')
                ->options(SalesforceCaseMapper::getSelectablePayloadFields())
                ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                ->searchable()
                ->nullable()
                ->live()
                ->default(fn (Get $get): ?string => SalesforceCaseMapper::defaultPayloadFieldForKey($get('key')))
                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                    if (filled($state) && ! filled($get('key'))) {
                        $suggestedKey = SalesforceCaseMapper::defaultKeyForPayloadField($state);
                        if (filled($suggestedKey)) {
                            $set('key', $suggestedKey);
                        }
                    }
                })
                ->afterStateHydrated(function (Select $component, $state, Get $get) {
                    if (! filled($state) && filled($get('key'))) {
                        $component->state(SalesforceCaseMapper::defaultPayloadFieldForKey($get('key')));
                    }
                })
                ->dehydrateStateUsing(fn ($state, Get $get) => filled($state) ? $state : SalesforceCaseMapper::defaultPayloadFieldForKey($get('key')))
                ->formatStateUsing(fn ($state, Get $get): ?string => $state ?: SalesforceCaseMapper::defaultPayloadFieldForKey($get('key')))
                ->helperText('Campo asociado del payload que se enviará a Salesforce Lead.'),

            Select::make('projects')
                ->label('Mostrar para proyecto')
                ->options(self::projectOptions())
                ->multiple()
                ->searchable()
                ->preload()
                ->visible(fn (Get $get): bool => $get('type') !== 'select')
                ->helperText('Opcional. Si seleccionas proyectos, este campo solo se mostrará cuando el proyecto seleccionado pertenezca a alguno de ellos.'),

            TextInput::make('placeholder')
                ->label('Placeholder')
                ->maxLength(255),

            Repeater::make('options')
                ->label('Opciones del selector')
                ->schema([
                    TextInput::make('label')
                        ->label('Etiqueta')
                        ->required()
                        ->maxLength(100),

                    TextInput::make('value')
                        ->label('Valor')
                        ->required()
                        ->maxLength(100),

                    Select::make('projects')
                        ->label('Mostrar para proyecto')
                        ->options(self::projectOptions())
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->columnSpanFull()
                        ->helperText('Opcional. Si seleccionas proyectos, esta opción solo se usará para esos proyectos.'),
                ])
                ->visible(fn (Get $get): bool => $get('type') === 'select')
                ->defaultItems(0)
                ->reorderable()
                ->collapsible()
                ->columns(2)
                ->columnSpanFull()
                ->helperText('Estas opciones estarán disponibles en el frontend cuando el tipo sea Selector.'),

            Toggle::make('required')
                ->label('Obligatorio')
                ->default(false),
        ];
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Configuración del Sitio';

    protected static ?string $title = 'Configuración del Sitio';

    protected static string|UnitEnum|null $navigationGroup = 'Configuración';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.site-settings';

    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    public static function canAccess(): bool
    {
        return Auth::user()?->isAdmin() ?? false;
    }

    public ?array $data = [];

    public function mount(): void
    {
        $settings = SiteSetting::current();
        $data = $settings->toArray();

        data_set($data, 'extra_settings.qr', $settings->qrOptions());

        if (data_get($data, 'extra_settings.sale_utm_campaign_channels') === null) {
            $defaultChannel = ContactChannel::getDefault();
            if ($defaultChannel) {
                data_set($data, 'extra_settings.sale_utm_campaign_channels', [(string) $defaultChannel->id]);
            }
        }

        if (data_get($data, 'extra_settings.utm_clean_url') === null) {
            data_set($data, 'extra_settings.utm_clean_url', true);
        }

        if (data_get($data, 'extra_settings.utm_storage_type') === null) {
            data_set($data, 'extra_settings.utm_storage_type', 'cookie');
        }

        if (data_get($data, 'extra_settings.utm_cookie_expiry') === null) {
            data_set($data, 'extra_settings.utm_cookie_expiry', 1);
        }

        if (data_get($data, 'extra_settings.utm_case_sensitive') === null) {
            data_set($data, 'extra_settings.utm_case_sensitive', false);
        }

        if (data_get($data, 'extra_settings.utm_enable_links') === null) {
            data_set($data, 'extra_settings.utm_enable_links', false);
        }

        if (data_get($data, 'extra_settings.utm_enable_forms') === null) {
            data_set($data, 'extra_settings.utm_enable_forms', false);
        }

        if (empty(data_get($data, 'extra_settings.utm_custom_events'))) {
            data_set($data, 'extra_settings.utm_custom_events', SiteSetting::DEFAULT_UTM_EVENTS);
        }

        if (data_get($data, 'extra_settings.plants_default_order') === null) {
            data_set($data, 'extra_settings.plants_default_order', 'discounts');
        }

        if (data_get($data, 'extra_settings.salesforce_sync_inactive_projects') === null) {
            data_set($data, 'extra_settings.salesforce_sync_inactive_projects', true);
        }

        if (data_get($data, 'extra_settings.featured_project_month_label') === null) {
            data_set($data, 'extra_settings.featured_project_month_label', 'Proyecto destacado del mes');
        }

        if (data_get($data, 'extra_settings.news_of_month_enabled') === null) {
            data_set($data, 'extra_settings.news_of_month_enabled', data_get($data, 'extra_settings.project_of_month_enabled', true));
        }

        if (data_get($data, 'extra_settings.news_of_month_title') === null) {
            data_set($data, 'extra_settings.news_of_month_title', data_get($data, 'extra_settings.project_of_month_title', 'María Gracia en'));
        }

        if (data_get($data, 'extra_settings.news_of_month_title_highlight') === null) {
            data_set($data, 'extra_settings.news_of_month_title_highlight', data_get($data, 'extra_settings.project_of_month_title_highlight', 'Leben'));
        }

        if (data_get($data, 'extra_settings.news_of_month_description') === null) {
            data_set($data, 'extra_settings.news_of_month_description', data_get($data, 'extra_settings.project_of_month_description', 'La creadora de contenido y conductora María Gracia Subercaseaux visitó junto a su marido Waldemar Méndez nuestro proyecto INN en Puerto Varas y quedó maravillada con sus espacios interiores, terminaciones, diseño y la calidez de los ambientes. Una visita muy especial que nos permite mostrar cómo este edificio no solo propone departamentos frente al lago, sino una nueva forma de disfrutar el sur con sofisticación.'));
        }

        if (data_get($data, 'extra_settings.news_of_month_button_text') === null) {
            data_set($data, 'extra_settings.news_of_month_button_text', data_get($data, 'extra_settings.project_of_month_button_text', 'Ver proyecto INN'));
        }

        if (data_get($data, 'extra_settings.news_of_month_button_link') === null) {
            data_set($data, 'extra_settings.news_of_month_button_link', data_get($data, 'extra_settings.project_of_month_button_link', '/proyectos/inn'));
        }

        $this->form->fill($data);
        $this->rememberData();

        if (\Illuminate\Support\Facades\Cache::pull('salesforce_oauth_just_connected')) {
            Notification::make()
                ->success()
                ->title('Salesforce conectado')
                ->body('La conexión con Salesforce se ha establecido correctamente.')
                ->persistent()
                ->send();
        }

        if ($errors = session('errors')) {
            if ($msg = $errors->first('salesforce')) {
                Notification::make()
                    ->danger()
                    ->title('Error al conectar con Salesforce')
                    ->body($msg)
                    ->persistent()
                    ->send();
            }
        }
    }

    public function form(Schema $schema): Schema
    {
        $qrDefaults = SiteSetting::current()->qrOptions();

        return $schema
            ->schema([
                Tabs::make('Settings')
                    ->tabs([
                        Tabs\Tab::make('General')
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Section::make('Información Básica')
                                    ->schema([
                                        TextInput::make('site_name')
                                            ->label('Nombre del Sitio')
                                            ->required()
                                            ->maxLength(255),

                                        Textarea::make('site_description')
                                            ->label('Descripción')
                                            ->rows(3)
                                            ->maxLength(500),

                                        TextInput::make('site_url')
                                            ->label('URL del Sitio General')
                                            ->url()
                                            ->placeholder('https://ileben.cl'),

                                        Toggle::make('evento_sale')
                                            ->label('Evento Sale')
                                            ->live()
                                            ->helperText('Solo cambia la etiqueta visual a "Precio Sale" en el frontend. El porcentaje del precio final se define con el selector de Pasarelas de Pago.'),

                                        Toggle::make('mostrar_plantas')
                                            ->label('Mostrar plantas')
                                            ->default(true)
                                            ->helperText('Cuando está desactivado, el frontend mostrará un mensaje de "Próximamente" en lugar del catálogo.'),

                                        TextInput::make('plants_per_page')
                                            ->label('Cantidad de plantas por página')
                                            ->numeric()
                                            ->minValue(1)
                                            ->maxValue(100)
                                            ->step(1)
                                            ->default(12)
                                            ->required()
                                            ->helperText('Define cuántas plantas se muestran por página por defecto en el catálogo (si no se envía perPage en la API).'),

                                        Select::make('extra_settings.plants_default_order')
                                            ->label('Orden predeterminado de plantas')
                                            ->options([
                                                'discounts' => 'Descuentos (IVA + Dcto, Solo IVA, otros)',
                                                'project' => 'Proyecto y nombre de planta',
                                                'plant_name' => 'Nombre de planta',
                                                'random' => 'Al azar / Aleatorio',
                                                'price_asc' => 'Menor precio',
                                                'price_desc' => 'Mayor precio',
                                            ])
                                            ->default('discounts')
                                            ->required()
                                            ->helperText('Define el orden inicial del catálogo de plantas en el frontend cuando no hay un orden seleccionado por el usuario.'),

                                        TextInput::make('extra_settings.catalogo_no_disponible_titulo')
                                            ->label('Título cuando no se muestran plantas')
                                            ->default('Próximamente')
                                            ->maxLength(120)
                                            ->helperText('Título que verá el usuario cuando "Mostrar plantas" esté desactivado.'),

                                        RichEditor::make('extra_settings.catalogo_no_disponible_mensaje')
                                            ->label('Mensaje cuando no se muestran plantas')
                                            ->default('<p>El catálogo de plantas no está disponible por el momento.</p>')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'underline',
                                                'strike',
                                                'blockquote',
                                                'h2',
                                                'h3',
                                                'bulletList',
                                                'orderedList',
                                                'link',
                                                'redo',
                                                'undo',
                                            ])
                                            ->helperText('Texto visible en el frontend cuando "Mostrar plantas" esté desactivado (acepta formato).'),

                                        CuratorPicker::make('logo_sale_id')
                                            ->label('Logo Sale')
                                            ->helperText('Logo usado en el grid y en el detalle de planta cuando Evento Sale está activo.')
                                            ->visible(fn (Get $get): bool => (bool) $get('evento_sale')),

                                        Repeater::make('footer_menu')
                                            ->label('Menú del Footer - Sale')
                                            ->schema([
                                                TextInput::make('label')
                                                    ->label('Texto')
                                                    ->required()
                                                    ->maxLength(100),

                                                TextInput::make('url')
                                                    ->label('URL')
                                                    ->required()
                                                    ->placeholder('https://... o /ruta-interna')
                                                    ->maxLength(2048),

                                                Toggle::make('new_tab')
                                                    ->label('Abrir en nueva pestaña')
                                                    ->default(false),
                                            ])
                                            ->defaultItems(0)
                                            ->reorderable()
                                            ->collapsible()
                                            ->columns(2)
                                            ->helperText('Este menú se muestra en el footer del frontend.'),

                                        RichEditor::make('footer_legal_text')
                                            ->label('Texto Legal del Footer')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'underline',
                                                'strike',
                                                'blockquote',
                                                'h2',
                                                'h3',
                                                'bulletList',
                                                'orderedList',
                                                'link',
                                                'redo',
                                                'undo',
                                            ])
                                            ->helperText('Texto legal visible al final del sitio (acepta formato).')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1),
                            ]),

                        Tabs\Tab::make('Banner')
                            ->icon('heroicon-m-photo')
                            ->schema([
                                Section::make('Hero del Home')
                                    ->description('Define el banner principal del home. Puede ser imagen o video, con versión desktop y mobile.')
                                    ->schema([
                                        Select::make('extra_settings.home_hero_type')
                                            ->label('Tipo de banner del Home')
                                            ->options([
                                                'video' => 'Video',
                                                'image' => 'Imagen',
                                            ])
                                            ->default('video')
                                            ->required()
                                            ->live(),

                                        CuratorPicker::make('extra_settings.home_hero_image_desktop_id')
                                            ->label('Imagen Desktop Hero Home')
                                            ->helperText('Se usará en pantallas grandes cuando el tipo sea Imagen.')
                                            ->visible(fn (Get $get): bool => ($get('extra_settings.home_hero_type') ?? 'video') === 'image'),

                                        CuratorPicker::make('extra_settings.home_hero_image_mobile_id')
                                            ->label('Imagen Mobile Hero Home')
                                            ->helperText('Se usará en pantallas pequeñas cuando el tipo sea Imagen.')
                                            ->visible(fn (Get $get): bool => ($get('extra_settings.home_hero_type') ?? 'video') === 'image'),

                                        TextInput::make('extra_settings.home_hero_video_desktop_url')
                                            ->label('URL Video Desktop')
                                            ->url()
                                            ->placeholder('https://.../banner-desktop.mp4')
                                            ->visible(fn (Get $get): bool => ($get('extra_settings.home_hero_type') ?? 'video') === 'video'),

                                        TextInput::make('extra_settings.home_hero_video_mobile_url')
                                            ->label('URL Video Mobile')
                                            ->url()
                                            ->placeholder('https://.../banner-mobile.mp4')
                                            ->visible(fn (Get $get): bool => ($get('extra_settings.home_hero_type') ?? 'video') === 'video'),

                                        CuratorPicker::make('extra_settings.home_hero_video_poster_id')
                                            ->label('Poster del video Hero Home')
                                            ->helperText('Imagen usada mientras carga el video o si no puede reproducirse.')
                                            ->visible(fn (Get $get): bool => ($get('extra_settings.home_hero_type') ?? 'video') === 'video'),

                                        TextInput::make('extra_settings.home_hero_link')
                                            ->label('Enlace opcional del banner')
                                            ->placeholder('https://... o /p/...')
                                            ->maxLength(2048)
                                            ->helperText('Si se define, el banner redirigirá a este enlace al hacer clic.'),

                                        Toggle::make('extra_settings.home_hero_link_new_tab')
                                            ->label('Abrir enlace en nueva pestaña')
                                            ->default(false)
                                            ->visible(fn (Get $get): bool => filled($get('extra_settings.home_hero_link'))),

                                        Grid::make(2)
                                            ->schema([
                                                CssClassInput::make('extra_settings.home_hero_section_class', 'Clase CSS del Hero Home (opcional)', 'Ej: min-vh-100'),
                                                CssClassInput::make('extra_settings.home_hero_image_class', 'Clase CSS Imagen/Video Hero Home (opcional)', 'Ej: object-pos-top'),
                                            ]),
                                    ])
                                    ->columns(1),

                                Section::make('Hero de Contacto')
                                    ->description('Configura las imágenes del hero en la página de contacto para desktop y mobile.')
                                    ->schema([
                                        CuratorPicker::make('extra_settings.contact_hero_image_desktop_id')
                                            ->label('Imagen Desktop Hero Contacto')
                                            ->helperText('Tamaño recomendado: 1920x600px o proporcional.'),

                                        CuratorPicker::make('extra_settings.contact_hero_image_mobile_id')
                                            ->label('Imagen Mobile Hero Contacto')
                                            ->helperText('Tamaño recomendado: 1080x1350px o proporcional.'),

                                        TextInput::make('extra_settings.contact_hero_alt')
                                            ->label('Texto disclaimer para hero de contacto')
                                            ->placeholder('Ejemplo: "Porcentaje corresponde a la unidad X"')
                                            ->maxLength(255),

                                        TextInput::make('extra_settings.contact_hero_link')
                                            ->label('Enlace opcional del banner')
                                            ->placeholder('https://... o /')
                                            ->maxLength(2048)
                                            ->helperText('Si se define, el banner redirigirá a este enlace al hacer clic.'),

                                        Toggle::make('extra_settings.contact_hero_link_new_tab')
                                            ->label('Abrir enlace en nueva pestaña')
                                            ->default(false)
                                            ->visible(fn (Get $get): bool => filled($get('extra_settings.contact_hero_link'))),

                                        Grid::make(2)
                                            ->schema([
                                                CssClassInput::make('extra_settings.contact_hero_section_class', 'Clase CSS del Hero Contacto (opcional)', 'Ej: py-5'),
                                                CssClassInput::make('extra_settings.contact_hero_image_class', 'Clase CSS Imagen Hero Contacto (opcional)', 'Ej: object-pos-top'),
                                            ]),
                                    ])
                                    ->columns(1),
                            ]),

                        Tabs\Tab::make('Proyecto y Noticia Destacada')
                            ->icon('heroicon-o-sparkles')
                            ->schema([
                                Section::make('1. Proyecto Destacado del Mes (Sección #proyecto-del-mes)')
                                    ->description('Los proyectos que aparecen en esta sección se eligen activando el toggle "Destacado" en el recurso Proyectos. Si no hay ninguno marcado, la sección se oculta automáticamente.')
                                    ->schema([
                                        TextInput::make('extra_settings.featured_project_month_label')
                                            ->label('Etiqueta Superior')
                                            ->default('Proyecto destacado del mes')
                                            ->maxLength(255),
                                    ])
                                    ->columns(1),

                                Section::make('2. Noticia / Colaboración del Mes (Sección Editorial .lb-project-month)')
                                    ->description('Configura la noticia, entrevista o colaboración especial del mes (ej: visita de María Gracia).')
                                    ->schema([
                                        Toggle::make('extra_settings.news_of_month_enabled')
                                            ->label('Mostrar Noticia / Colaboración en el Home')
                                            ->default(true)
                                            ->columnSpanFull(),

                                        TextInput::make('extra_settings.news_of_month_title')
                                            ->label('Título Noticia')
                                            ->default('María Gracia en')
                                            ->placeholder('Ej: María Gracia en')
                                            ->maxLength(255),

                                        TextInput::make('extra_settings.news_of_month_title_highlight')
                                            ->label('Texto Resaltado')
                                            ->default('Leben')
                                            ->placeholder('Ej: Leben')
                                            ->maxLength(255),

                                        Textarea::make('extra_settings.news_of_month_description')
                                            ->label('Texto de la Noticia / Reseña')
                                            ->rows(4)
                                            ->helperText('Texto descriptivo de la visita o noticia.')
                                            ->columnSpanFull(),

                                        CuratorPicker::make('extra_settings.news_of_month_photo_id')
                                            ->label('Foto Vertical (Curator)')
                                            ->helperText('Foto vertical. Si se omite, se usa el fallback local del front.'),

                                        CuratorPicker::make('extra_settings.news_of_month_video_id')
                                            ->label('Video Vertical (Curator)')
                                            ->helperText('Video vertical MP4 desde Curator. Tiene prioridad sobre la URL manual.'),

                                        TextInput::make('extra_settings.news_of_month_video_url')
                                            ->label('URL Video Vertical (Fallback)')
                                            ->placeholder('https://... (opcional si ya subiste video en Curator)')
                                            ->helperText('URL directa de video vertical si no se elige desde Curator.')
                                            ->columnSpanFull(),

                                        Grid::make(3)
                                            ->schema([
                                                TextInput::make('extra_settings.news_of_month_button_text')
                                                    ->label('Texto del Botón')
                                                    ->default('Ver proyecto INN')
                                                    ->maxLength(255),

                                                TextInput::make('extra_settings.news_of_month_button_link')
                                                    ->label('Enlace del Botón')
                                                    ->default('/proyectos/inn')
                                                    ->maxLength(2048),

                                                LucideIconOptions::select(
                                                    'extra_settings.news_of_month_button_icon',
                                                    'Ícono del Botón (opcional)'
                                                ),
                                            ])
                                            ->columnSpanFull(),

                                        CssClassInput::make('extra_settings.news_of_month_section_class', 'Clase CSS de la Sección (opcional)', 'Ej: bg-light py-5'),

                                        CssClassInput::make('extra_settings.news_of_month_image_class', 'Clase CSS de la Foto/Video (opcional)', 'Ej: object-pos-top rounded-4'),
                                    ])
                                    ->columns(2),
                            ]),

                        Tabs\Tab::make('Branding')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Section::make('Logos e Íconos')
                                    ->description('Sube las imágenes de tu marca')
                                    ->schema([
                                        CuratorPicker::make('logo_id')
                                            ->label('Logo Principal')
                                            ->helperText('Recomendado: PNG con fondo transparente'),

                                        CuratorPicker::make('logo_dark_id')
                                            ->label('Logo Modo Oscuro')
                                            ->helperText('Versión del logo para fondos oscuros'),

                                        CuratorPicker::make('icon_id')
                                            ->label('Ícono/Isotipo')
                                            ->helperText('Ícono cuadrado, mínimo 512x512px'),

                                        CuratorPicker::make('favicon_id')
                                            ->label('Favicon')
                                            ->helperText('ICO o PNG, 32x32px o 64x64px'),
                                    ])
                                    ->columns(2),
                            ]),

                        Tabs\Tab::make('Colores')
                            ->icon('heroicon-o-swatch')
                            ->schema([
                                Section::make('Configuración de Tema y Paleta')
                                    ->description('Los temas y paletas definen el estilo base del sitio')
                                    ->schema([
                                        Select::make('webawesome_theme')
                                            ->label('Tema Web Awesome')
                                            ->options([
                                                'Temas Gratuitos (Core)' => [
                                                    'default' => 'Default (Estándar Web Awesome)',
                                                    'awesome' => 'Awesome (Moderno y distintivo)',
                                                    'shoelace' => 'Shoelace (Clásico y neutral)',
                                                ],
                                                'Temas Pro' => [
                                                    'active' => 'Active (Dinámico y deportivo)',
                                                    'brutalist' => 'Brutalist (Alto contraste y bordes marcados)',
                                                    'glossy' => 'Glossy (Reflejos y estética glassmorphism)',
                                                    'matter' => 'Matter (Inspirado en Material Design)',
                                                    'mellow' => 'Mellow (Cálido y redondeado)',
                                                    'playful' => 'Playful (Lúdico y amigable)',
                                                    'premium' => 'Premium (Elegante y refinado)',
                                                    'tailspin' => 'Tailspin (Inspirado en Tailwind)',
                                                ],
                                            ])
                                            ->helperText('Define el estilo base, bordes, sombras y tipografía del sitio')
                                            ->searchable()
                                            ->required(),

                                        Select::make('webawesome_palette')
                                            ->label('Paleta de Colores')
                                            ->options([
                                                'Paletas Gratuitas (Core)' => [
                                                    'default' => 'Default (Equilibrada estándar)',
                                                    'bright' => 'Bright (Vibrante y saturada)',
                                                    'shoelace' => 'Shoelace (Clásica neutral)',
                                                ],
                                                'Paletas Pro' => [
                                                    'rudimentary' => 'Rudimentary (Tonos primarios y directos)',
                                                    'elegant' => 'Elegant (Tonos sobrios y refinados)',
                                                    'mild' => 'Mild (Tonos suaves y desaturados)',
                                                    'natural' => 'Natural (Tonos orgánicos y tierra)',
                                                    'anodized' => 'Anodized (Metálico e industrial)',
                                                    'vogue' => 'Vogue (Alta costura y contraste editorial)',
                                                ],
                                            ])
                                            ->helperText('Define los tonos y matices específicos de los colores de la interfaz')
                                            ->searchable()
                                            ->required(),

                                        // agregar color principal de la marca para aplicar a botones, enlaces y elementos destacados
                                        ColorPicker::make('brand_color')
                                            ->label('Color Principal de la Marca')
                                            ->default('#eb0029')
                                            ->required()
                                            ->helperText('Color principal de tu marca, aplicado a botones, enlaces y elementos destacados'),

                                        Select::make('default_color_mode')
                                            ->label('Modo de Color por Defecto')
                                            ->options([
                                                'system' => 'Sistema (detecta preferencia del dispositivo)',
                                                'dark' => 'Oscuro',
                                                'light' => 'Claro',
                                            ])
                                            ->default('system')
                                            ->required()
                                            ->helperText('Determina el modo visual inicial cuando el visitante no ha seleccionado una preferencia'),

                                        Toggle::make('show_theme_toggle')
                                            ->label('Mostrar Switch Modo Oscuro/Claro')
                                            ->default(true)
                                            ->helperText('Muestra u oculta el botón flotante de cambio de modo en todas las páginas del frontend'),
                                    ])
                                    ->columns(2),

                                Section::make('Colores Semánticos')
                                    ->description('Selecciona el color específico para cada grupo semántico. Esto aplicará clases CSS como wa-brand-blue, wa-success-green, etc.')
                                    ->schema([
                                        Select::make('semantic_brand_color')
                                            ->label('Color Brand (Marca)')
                                            ->options([
                                                'brand_color' => 'Color principal',
                                                'red' => 'Red',
                                                'orange' => 'Orange',
                                                'yellow' => 'Yellow',
                                                'green' => 'Green',
                                                'cyan' => 'Cyan',
                                                'blue' => 'Blue',
                                                'indigo' => 'Indigo',
                                                'purple' => 'Purple',
                                                'pink' => 'Pink',
                                                'gray' => 'Gray',
                                            ])
                                            ->default('blue')
                                            ->required()
                                            ->helperText('Si eliges "Color principal", se usa el valor de "Color Principal de la Marca"'),

                                        Select::make('semantic_neutral_color')
                                            ->label('Color Neutral')
                                            ->options([
                                                'red' => 'Red',
                                                'orange' => 'Orange',
                                                'yellow' => 'Yellow',
                                                'green' => 'Green',
                                                'cyan' => 'Cyan',
                                                'blue' => 'Blue',
                                                'indigo' => 'Indigo',
                                                'purple' => 'Purple',
                                                'pink' => 'Pink',
                                                'gray' => 'Gray',
                                            ])
                                            ->default('gray')
                                            ->required()
                                            ->helperText('Color para elementos neutrales'),

                                        Select::make('semantic_success_color')
                                            ->label('Color Success (Éxito)')
                                            ->options([
                                                'red' => 'Red',
                                                'orange' => 'Orange',
                                                'yellow' => 'Yellow',
                                                'green' => 'Green',
                                                'cyan' => 'Cyan',
                                                'blue' => 'Blue',
                                                'indigo' => 'Indigo',
                                                'purple' => 'Purple',
                                                'pink' => 'Pink',
                                                'gray' => 'Gray',
                                            ])
                                            ->default('green')
                                            ->required()
                                            ->helperText('Color para mensajes de éxito'),

                                        Select::make('semantic_warning_color')
                                            ->label('Color Warning (Advertencia)')
                                            ->options([
                                                'red' => 'Red',
                                                'orange' => 'Orange',
                                                'yellow' => 'Yellow',
                                                'green' => 'Green',
                                                'cyan' => 'Cyan',
                                                'blue' => 'Blue',
                                                'indigo' => 'Indigo',
                                                'purple' => 'Purple',
                                                'pink' => 'Pink',
                                                'gray' => 'Gray',
                                            ])
                                            ->default('yellow')
                                            ->required()
                                            ->helperText('Color para advertencias'),

                                        Select::make('semantic_danger_color')
                                            ->label('Color Danger (Peligro)')
                                            ->options([
                                                'red' => 'Red',
                                                'orange' => 'Orange',
                                                'yellow' => 'Yellow',
                                                'green' => 'Green',
                                                'cyan' => 'Cyan',
                                                'blue' => 'Blue',
                                                'indigo' => 'Indigo',
                                                'purple' => 'Purple',
                                                'pink' => 'Pink',
                                                'gray' => 'Gray',
                                            ])
                                            ->default('red')
                                            ->required()
                                            ->helperText('Color para errores y peligros'),
                                    ])
                                    ->columns(2),

                                Section::make('Familia de Iconos')
                                    ->description('Selecciona el estilo de los iconos de Font Awesome / Web Awesome')
                                    ->schema([
                                        Select::make('icon_family')
                                            ->label('Familia de Iconos')
                                            ->options([
                                                'classic' => 'Classic',
                                                'sharp' => 'Sharp',
                                                'duotone' => 'Duotone',
                                                'sharp-duotone' => 'Sharp Duotone',
                                            ])
                                            ->default('classic')
                                            ->required()
                                            ->helperText('Define el estilo visual de los iconos (se aplica mediante data-font-family en el HTML)'),
                                    ])
                                    ->columns(1),
                            ]),

                        Tabs\Tab::make('Tipografía')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make('Google Fonts')
                                    ->description('Pega la URL del stylesheet de Google Fonts para cargar las fuentes automáticamente')
                                    ->schema([
                                        Textarea::make('google_fonts_stylesheet')
                                            ->label('URL del Stylesheet de Google Fonts')
                                            ->placeholder('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap')
                                            ->rows(3)
                                            ->helperText('Copia la URL completa desde Google Fonts. Esto cargará las fuentes con todos sus pesos y variantes.')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1),

                                Section::make('Configuración de Fuentes')
                                    ->description('Especifica los nombres de las fuentes a usar en el sitio')
                                    ->schema([
                                        TextInput::make('font_family_body')
                                            ->label('Fuente del Cuerpo')
                                            ->placeholder('Ej: "Inter", sans-serif')
                                            ->helperText('Fuente para el texto general. Mapea a --wa-font-family-body'),

                                        TextInput::make('font_family_heading')
                                            ->label('Fuente de Encabezados')
                                            ->placeholder('Ej: "Poppins", sans-serif')
                                            ->helperText('Fuente para títulos y encabezados. Mapea a --wa-font-family-heading'),
                                    ])
                                    ->columns(1),
                            ]),

                        Tabs\Tab::make('SEO')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                Section::make('Vista Previa en Google (SERP Snippet Preview)')
                                    ->description('Simulación interactiva de cómo aparece el sitio en Google Search (Desktop y Mobile) con verificación de Hreflang.')
                                    ->icon('heroicon-o-eye')
                                    ->schema([
                                        Placeholder::make('serp_snippet_preview')
                                            ->hiddenLabel()
                                            ->content(fn (Get $get): \Illuminate\Contracts\View\View => view('filament.components.serp-snippet-preview', [
                                                'title' => $get('extra_settings.default_meta_title') ?: ($get('site_name') ? $get('site_name').' | Departamentos y Proyectos en Venta' : ''),
                                                'description' => $get('extra_settings.default_og_description') ?: ($get('site_description') ?: ''),
                                                'siteUrl' => $get('site_url') ?: 'https://sale.ileben.cl',
                                                'siteName' => $get('site_name') ?: 'iLeben',
                                                'locale' => $get('extra_settings.site_locale') ?: 'es-CL',
                                                'ogImage' => (function () use ($get): ?string {
                                                    $isSale = (bool) $get('evento_sale');
                                                    $rawMediaId = ($isSale && $get('extra_settings.sale_og_image_id'))
                                                        ? $get('extra_settings.sale_og_image_id')
                                                        : ($get('extra_settings.og_image_id') ?: null);

                                                    if (! $rawMediaId) {
                                                        return null;
                                                    }

                                                    if (is_array($rawMediaId)) {
                                                        if (isset($rawMediaId['url'])) {
                                                            return (string) $rawMediaId['url'];
                                                        }
                                                        $rawMediaId = $rawMediaId['id'] ?? reset($rawMediaId) ?: null;
                                                    }

                                                    if (is_object($rawMediaId)) {
                                                        if (isset($rawMediaId->url)) {
                                                            return (string) $rawMediaId->url;
                                                        }
                                                        if ($rawMediaId instanceof \Illuminate\Support\Collection) {
                                                            $rawMediaId = $rawMediaId->first();
                                                        }
                                                        if (is_object($rawMediaId)) {
                                                            if (isset($rawMediaId->url)) {
                                                                return (string) $rawMediaId->url;
                                                            }
                                                            $rawMediaId = $rawMediaId->id ?? null;
                                                        }
                                                    }

                                                    if (! $rawMediaId) {
                                                        return null;
                                                    }

                                                    $media = \Awcodes\Curator\Models\Media::query()->find($rawMediaId);

                                                    if ($media instanceof \Awcodes\Curator\Models\Media) {
                                                        return $media->url;
                                                    }

                                                    if ($media instanceof \Illuminate\Support\Collection) {
                                                        return $media->first()?->url;
                                                    }

                                                    return null;
                                                })(),
                                            ]))
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('SEO General y Metadatos')
                                    ->description('Título base, indexación y metadatos generales para buscadores.')
                                    ->icon('heroicon-o-magnifying-glass')
                                    ->collapsible()
                                    ->schema([
                                        TextInput::make('extra_settings.default_meta_title')
                                            ->label('Título SEO por defecto')
                                            ->maxLength(120)
                                            ->live(debounce: 500)
                                            ->helperText('Fallback para el <title> cuando una página no define título propio.'),

                                        Select::make('extra_settings.robots_default')
                                            ->label('Meta robots por defecto')
                                            ->options([
                                                'index,follow' => 'index,follow',
                                                'noindex,follow' => 'noindex,follow',
                                                'noindex,nofollow' => 'noindex,nofollow',
                                            ])
                                            ->default('index,follow')
                                            ->helperText('Directiva robots por defecto para páginas públicas.'),

                                        TextInput::make('meta_author')
                                            ->label('Autor'),

                                        Textarea::make('meta_keywords')
                                            ->label('Palabras Clave (Keywords)')
                                            ->rows(2)
                                            ->helperText('Separadas por comas'),
                                    ])
                                    ->columns(2),

                                Section::make('Google Tag Manager y Stape (Server-Side)')
                                    ->description('Contenedor GTM web y servidor sGTM con Custom Loader y Cookie Keeper.')
                                    ->icon('heroicon-o-chart-bar')
                                    ->collapsible()
                                    ->schema([
                                        TextInput::make('tag_manager_id')
                                            ->label('Google Tag Manager ID')
                                            ->placeholder('GTM-XXXXXXX')
                                            ->maxLength(50)
                                            ->helperText('ID del contenedor de Google Tag Manager para cargar el script y eventos del frontend.'),

                                        TextInput::make('extra_settings.stape_server_url')
                                            ->label('URL Contenedor Servidor GTM (Stape)')
                                            ->url()
                                            ->placeholder('https://stape.ileben.cl')
                                            ->maxLength(255)
                                            ->helperText('URL del servidor sGTM en Stape (sin barra final). Si se deja vacío, carga GTM directo desde googletagmanager.com.'),

                                        TextInput::make('extra_settings.stape_container_id')
                                            ->label('Identificador de Contenedor Stape (Custom Loader)')
                                            ->placeholder('qdnptgox')
                                            ->maxLength(50)
                                            ->helperText('Opcional. Activa el Custom Loader de Stape para evitar bloqueos de adblockers.'),

                                        Toggle::make('extra_settings.stape_cookie_keeper')
                                            ->label('Stape Cookie Keeper')
                                            ->default(false)
                                            ->helperText('Prolonga vida útil de cookies first-party en Safari (ITP >= 16.4) usando la extensión Cookie Keeper de Stape.'),
                                    ])
                                    ->columns(2),

                                Section::make('Open Graph y Redes Sociales')
                                    ->description('Vista previa al compartir enlaces en Facebook, WhatsApp, LinkedIn y X.')
                                    ->icon('heroicon-o-share')
                                    ->collapsible()
                                    ->schema([
                                        TextInput::make('extra_settings.default_og_title')
                                            ->label('Open Graph título por defecto')
                                            ->maxLength(120)
                                            ->helperText('Título base para compartir en redes sociales.'),

                                        Select::make('extra_settings.site_locale')
                                            ->label('Locale del sitio para Open Graph')
                                            ->options([
                                                'es-CL' => 'es-CL (Chile)',
                                                'es-419' => 'es-419 (LatAm)',
                                                'es-ES' => 'es-ES (España)',
                                            ])
                                            ->default('es-CL')
                                            ->helperText('Se usa como locale base en metadatos sociales.'),

                                        Textarea::make('extra_settings.default_og_description')
                                            ->label('Open Graph descripción por defecto')
                                            ->rows(2)
                                            ->maxLength(300)
                                            ->live(debounce: 500)
                                            ->helperText('Descripción base para compartir en redes sociales.'),

                                        TextInput::make('extra_settings.twitter_site')
                                            ->label('Twitter / X @usuario del sitio')
                                            ->maxLength(50)
                                            ->placeholder('@ileben')
                                            ->helperText('Cuenta oficial del sitio para Twitter Cards (opcional).'),

                                        CuratorPicker::make('extra_settings.og_image_id')
                                            ->label('Imagen Open Graph')
                                            ->columnSpanFull()
                                            ->helperText('Selecciona una imagen desde Curator para compartir en redes sociales (ideal: 1200x630px).'),
                                    ])
                                    ->columns(2),

                                Section::make('Parámetros UTM por Defecto')
                                    ->description('Valores base cuando una visita llega sin UTM y sobreescritura durante Evento Sale.')
                                    ->icon('heroicon-o-link')
                                    ->collapsible()
                                    ->schema([
                                        TextInput::make('extra_settings.utm_source_default')
                                            ->label('UTM Source por defecto')
                                            ->default('direct')
                                            ->maxLength(100)
                                            ->helperText('Valor por defecto para utm_source cuando no llega en la URL (ej: direct).'),

                                        TextInput::make('extra_settings.utm_medium_default')
                                            ->label('UTM Medium por defecto')
                                            ->default('organic')
                                            ->maxLength(100)
                                            ->helperText('Valor por defecto para utm_medium cuando no llega en la URL (ej: organic).'),

                                        TextInput::make('extra_settings.utm_campaign_default')
                                            ->label('UTM Campaign por defecto')
                                            ->default('campaign')
                                            ->maxLength(100)
                                            ->helperText('Valor por defecto para utm_campaign cuando no llega en la URL y evento sale no está activo (ej: campaign).'),

                                        TextInput::make('extra_settings.utm_term_default')
                                            ->label('UTM Term por defecto')
                                            ->default('none')
                                            ->maxLength(100)
                                            ->helperText('Valor por defecto para utm_term cuando no llega en la URL (ej: none).'),

                                        TextInput::make('extra_settings.utm_content_default')
                                            ->label('UTM Content por defecto')
                                            ->default('none')
                                            ->maxLength(100)
                                            ->helperText('Valor por defecto para utm_content cuando no llega en la URL (ej: none).'),

                                        TextInput::make('extra_settings.utm_site_default')
                                            ->label('UTM Site por defecto')
                                            ->maxLength(255)
                                            ->helperText('Valor por defecto para utm_site. Si está vacío, el frontend usa el hostname actual.'),

                                        TextInput::make('extra_settings.sale_utm_campaign')
                                            ->label('UTM Campaign Evento Sale')
                                            ->placeholder('ej: CyberMonday')
                                            ->maxLength(100)
                                            ->disabled(fn (Get $get): bool => ! (bool) $get('evento_sale'))
                                            ->helperText('Sobreescribe utm_campaign durante el Evento Sale. Solo editable cuando Evento Sale está activo.'),

                                        Select::make('extra_settings.sale_utm_campaign_channels')
                                            ->label('Canales a sobreescribir en Evento Sale')
                                            ->multiple()
                                            ->searchable()
                                            ->options(fn (): array => ContactChannel::query()
                                                ->where('is_active', true)
                                                ->orderBy('name')
                                                ->get()
                                                ->mapWithKeys(fn (ContactChannel $channel): array => [
                                                    (string) $channel->id => $channel->is_default ? "{$channel->name} (Por defecto)" : $channel->name,
                                                ])
                                                ->all())
                                            ->default(fn (): array => array_values(array_filter([(string) ContactChannel::getDefault()?->id])))
                                            ->disabled(fn (Get $get): bool => ! (bool) $get('evento_sale'))
                                            ->helperText('Selecciona qué canales de contacto tendrán su UTM Campaign sobreescrito por la campaña Sale cuando el Evento Sale esté activo. Por defecto, solo el canal por defecto. Si no se selecciona ninguno, no se sobreescribe ningún canal.'),
                                    ])
                                    ->columns(2),

                                Section::make('UTM Tag & Marcajes')
                                    ->description('Captura UTM (limpieza de URL, cookies/sesión, estandarización), inyección en links/formularios y marcajes de eventos (paridad con utm-tag-leben).')
                                    ->icon('heroicon-o-cursor-arrow-rays')
                                    ->collapsible()
                                    ->schema([
                                        Toggle::make('extra_settings.utm_clean_url')
                                            ->label('Limpiar URL')
                                            ->default(true)
                                            ->helperText('Elimina los parámetros capturados de la barra de direcciones usando history.replaceState sin recargar.'),

                                        TextInput::make('extra_settings.utm_cookie_domain')
                                            ->label('Dominio de Cookie')
                                            ->placeholder('.ileben.cl')
                                            ->maxLength(255)
                                            ->helperText('Ejemplo: .ileben.cl (incluye punto inicial para compartir entre subdominios).'),

                                        Select::make('extra_settings.utm_storage_type')
                                            ->label('Tipo de Almacenamiento')
                                            ->options([
                                                'cookie' => 'Cookie (persiste según duración)',
                                                'session' => 'Sesión (se pierde al cerrar el navegador)',
                                            ])
                                            ->default('cookie')
                                            ->live()
                                            ->helperText('Elige cómo almacenar los parámetros UTM capturados en el navegador.'),

                                        TextInput::make('extra_settings.utm_cookie_expiry')
                                            ->label('Duración de Cookie (días)')
                                            ->numeric()
                                            ->minValue(1)
                                            ->maxValue(3650)
                                            ->default(1)
                                            ->visible(fn (Get $get): bool => ($get('extra_settings.utm_storage_type') ?? 'cookie') === 'cookie')
                                            ->helperText('Días de vigencia de la cookie (1 a 3650). Por defecto: 1 día.'),

                                        Repeater::make('extra_settings.utm_extra_params')
                                            ->label('Parámetros adicionales a capturar')
                                            ->helperText('Además de los 6 UTM base (source, medium, campaign, term, content, site), define parámetros extra como gclid o fbclid.')
                                            ->schema([
                                                TextInput::make('key')
                                                    ->label('Parámetro URL (Key)')
                                                    ->placeholder('Ej. gclid')
                                                    ->required()
                                                    ->maxLength(100),
                                                TextInput::make('default')
                                                    ->label('Valor por defecto')
                                                    ->placeholder('Vacío si no aplica')
                                                    ->maxLength(255),
                                                Toggle::make('replace')
                                                    ->label('Reemplazar en forms')
                                                    ->default(true),
                                            ])
                                            ->columns(3)
                                            ->defaultItems(0)
                                            ->addActionLabel('Agregar Parámetro')
                                            ->columnSpanFull(),

                                        Toggle::make('extra_settings.utm_case_sensitive')
                                            ->label('Reglas Case-Sensitive')
                                            ->default(false)
                                            ->helperText('Si se activa, las reglas de estandarización diferencian entre mayúsculas y minúsculas.')
                                            ->columnSpanFull(),

                                        Repeater::make('extra_settings.utm_rules')
                                            ->label('Reglas de Estandarización')
                                            ->helperText('Texto normal: si el valor contiene el texto, se reemplaza completo. Regex: inicia con "regex:" (ej. regex:^[0-9]{8}[_\\s], dejar reemplazo vacío para eliminar).')
                                            ->schema([
                                                TextInput::make('contains')
                                                    ->label('Si el valor contiene (o regex:)')
                                                    ->placeholder('Ej. google o regex:^[0-9]{8}[_\\s]')
                                                    ->required()
                                                    ->maxLength(255),
                                                TextInput::make('replace')
                                                    ->label('Reemplazar valor por')
                                                    ->placeholder('Ej. Google (vacío para eliminar)')
                                                    ->maxLength(255),
                                            ])
                                            ->columns(2)
                                            ->defaultItems(0)
                                            ->addActionLabel('Agregar Regla')
                                            ->columnSpanFull(),

                                        Toggle::make('extra_settings.utm_enable_links')
                                            ->label('Agregar UTM a Links/Botones')
                                            ->default(false)
                                            ->live()
                                            ->helperText('Inyecta automáticamente los parámetros UTM en la URL de los links/botones que coincidan con el selector CSS.'),

                                        TextInput::make('extra_settings.utm_links_selector')
                                            ->label('Selector CSS Links/Botones')
                                            ->placeholder('Ej: .btn-primary, #mi-boton, a.link-cotizar')
                                            ->maxLength(500)
                                            ->visible(fn (Get $get): bool => (bool) $get('extra_settings.utm_enable_links'))
                                            ->helperText('Múltiples selectores CSS separados por coma.'),

                                        Toggle::make('extra_settings.utm_enable_forms')
                                            ->label('Agregar UTM a Formularios')
                                            ->default(false)
                                            ->live()
                                            ->helperText('Inyecta campos <input type="hidden"> con los parámetros UTM en formularios coincidentes.'),

                                        TextInput::make('extra_settings.utm_forms_selector')
                                            ->label('Selector CSS Formularios')
                                            ->placeholder('Ej: .contact-form, #form-newsletter')
                                            ->maxLength(500)
                                            ->visible(fn (Get $get): bool => (bool) $get('extra_settings.utm_enable_forms'))
                                            ->helperText('Selectores CSS de formularios separados por coma.'),

                                        Repeater::make('extra_settings.utm_custom_events')
                                            ->label('Marcajes y Eventos Personalizados')
                                            ->helperText('Envía cada evento activo con todos los UTM a GA4 (gtag), GTM (dataLayer), Meta Pixel (fbq), TikTok (ttq), Clarity y evento DOM utm-tag-leben:event. También vía window.utmTagLeben.track() o data-utm-event.')
                                            ->hintAction(
                                                Action::make('add_default_utm_events')
                                                    ->label('Agregar eventos por defecto')
                                                    ->icon('heroicon-o-sparkles')
                                                    ->action(function (Get $get, Set $set): void {
                                                        $current = is_array($get('extra_settings.utm_custom_events'))
                                                            ? array_values($get('extra_settings.utm_custom_events'))
                                                            : [];
                                                        $existing = [];
                                                        foreach ($current as $ev) {
                                                            $name = trim((string) ($ev['event_name'] ?? ''));
                                                            if ($name !== '') {
                                                                $existing[$name] = true;
                                                            }
                                                        }
                                                        foreach (SiteSetting::DEFAULT_UTM_EVENTS as $defaultEvent) {
                                                            if (! isset($existing[$defaultEvent['event_name']])) {
                                                                $current[] = $defaultEvent;
                                                            }
                                                        }
                                                        $set('extra_settings.utm_custom_events', $current);
                                                    })
                                            )
                                            ->schema([
                                                Toggle::make('enabled')
                                                    ->label('Activo')
                                                    ->default(true),
                                                TextInput::make('event_name')
                                                    ->label('Nombre del Evento')
                                                    ->placeholder('Ej. wa_link')
                                                    ->required()
                                                    ->maxLength(100),
                                                Select::make('trigger')
                                                    ->label('Disparador')
                                                    ->options([
                                                        'click' => 'Click (Selector CSS)',
                                                        'pageview' => 'Vista de página (URL)',
                                                        'submit' => 'Envío de formulario',
                                                        'js' => 'JS / Automático',
                                                    ])
                                                    ->default('click')
                                                    ->required(),
                                                TextInput::make('selector')
                                                    ->label('Selector CSS o Ruta URL')
                                                    ->placeholder('Ej. .btn-whats o /planta/')
                                                    ->maxLength(500),
                                            ])
                                            ->columns(4)
                                            ->defaultItems(0)
                                            ->addActionLabel('Agregar Evento')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),

                                Section::make('Evento Sale — SEO')
                                    ->description('Campos de SEO estructurado para Google durante eventos Cyber/Sale. Se activan automáticamente cuando "Evento Sale" está habilitado.')
                                    ->icon('heroicon-o-tag')
                                    ->collapsed()
                                    ->visible(fn (Get $get): bool => (bool) $get('evento_sale'))
                                    ->schema([
                                        TextInput::make('extra_settings.sale_event_name')
                                            ->label('Nombre del evento')
                                            ->maxLength(120)
                                            ->placeholder('CyberDay 2025, Sale de Verano...')
                                            ->helperText('Nombre visible en los schemas JSON-LD (SpecialAnnouncement y SaleEvent de Google).'),

                                        Textarea::make('extra_settings.sale_event_description')
                                            ->label('Descripción del evento')
                                            ->rows(2)
                                            ->maxLength(300)
                                            ->helperText('Descripción corta del evento para schema.org. Ej: "Departamentos con descuento exclusivo por CyberDay".'),

                                        DatePicker::make('extra_settings.sale_event_start_date')
                                            ->label('Fecha de inicio')
                                            ->helperText('Fecha de inicio del evento (ISO 8601). Usada en SpecialAnnouncement datePosted y SaleEvent startDate.'),

                                        DatePicker::make('extra_settings.sale_event_end_date')
                                            ->label('Fecha de término')
                                            ->helperText('Fecha de término del evento. Usada en SpecialAnnouncement expires y SaleEvent endDate.'),

                                        CuratorPicker::make('extra_settings.sale_og_image_id')
                                            ->label('Imagen OG del evento (opcional)')
                                            ->helperText('Si se selecciona, reemplaza la imagen Open Graph estándar durante el evento (ideal: 1200x630px). Deja vacío para usar la imagen OG general.'),
                                    ])
                                    ->columns(2),
                            ]),

                        Tabs\Tab::make('QR')
                            ->icon('heroicon-o-qr-code')
                            ->schema([
                                Section::make('Configuración General del QR')
                                    ->description('Estas opciones se aplican al QR mostrado en Short Links y Links Preview.')
                                    ->schema([
                                        TextInput::make('extra_settings.qr.size')
                                            ->label('Tamaño')
                                            ->numeric()
                                            ->required()
                                            ->default((string) ($qrDefaults['size'] ?? '300')),

                                        Select::make('extra_settings.qr.margin')
                                            ->label('Margen')
                                            ->required()
                                            ->options([
                                                '0' => '0',
                                                '1' => '1',
                                                '3' => '3',
                                                '7' => '7',
                                                '9' => '9',
                                            ])
                                            ->default((string) ($qrDefaults['margin'] ?? '1')),

                                        Select::make('extra_settings.qr.style')
                                            ->label('Estilo')
                                            ->required()
                                            ->options([
                                                'square' => 'Square',
                                                'dot' => 'Dot',
                                                'round' => 'Round',
                                            ])
                                            ->default((string) ($qrDefaults['style'] ?? 'square')),

                                        Select::make('extra_settings.qr.correction')
                                            ->label('Corrección')
                                            ->required()
                                            ->options([
                                                'L' => '7%',
                                                'M' => '15%',
                                                'Q' => '25%',
                                                'H' => '30%',
                                            ])
                                            ->default((string) ($qrDefaults['correction'] ?? 'H')),

                                        ColorPicker::make('extra_settings.qr.color')
                                            ->label('Color principal')
                                            ->default((string) ($qrDefaults['color'] ?? 'rgba(74, 74, 74, 1)')),

                                        ColorPicker::make('extra_settings.qr.back_color')
                                            ->label('Color de fondo')
                                            ->default((string) ($qrDefaults['back_color'] ?? 'rgba(252, 252, 252, 1)')),

                                        Toggle::make('extra_settings.qr.hasGradient')
                                            ->label('Usar degradado')
                                            ->default((bool) ($qrDefaults['hasGradient'] ?? false))
                                            ->live(),

                                        ColorPicker::make('extra_settings.qr.gradient_form')
                                            ->label('Degradado desde')
                                            ->default((string) ($qrDefaults['gradient_form'] ?? 'rgb(69, 179, 157)'))
                                            ->visible(fn (Get $get): bool => (bool) $get('extra_settings.qr.hasGradient')),

                                        ColorPicker::make('extra_settings.qr.gradient_to')
                                            ->label('Degradado hasta')
                                            ->default((string) ($qrDefaults['gradient_to'] ?? 'rgb(241, 148, 138)'))
                                            ->visible(fn (Get $get): bool => (bool) $get('extra_settings.qr.hasGradient')),

                                        Select::make('extra_settings.qr.gradient_type')
                                            ->label('Tipo de degradado')
                                            ->options([
                                                'vertical' => 'Vertical',
                                                'horizontal' => 'Horizontal',
                                                'diagonal' => 'Diagonal',
                                                'inverse_diagonal' => 'Diagonal inverso',
                                                'radial' => 'Radial',
                                            ])
                                            ->default((string) ($qrDefaults['gradient_type'] ?? 'vertical'))
                                            ->visible(fn (Get $get): bool => (bool) $get('extra_settings.qr.hasGradient')),

                                        Toggle::make('extra_settings.qr.hasEyeColor')
                                            ->label('Usar color en cuadrados')
                                            ->default((bool) ($qrDefaults['hasEyeColor'] ?? false))
                                            ->live(),

                                        ColorPicker::make('extra_settings.qr.eye_color_inner')
                                            ->label('Color interior del ojo')
                                            ->default((string) ($qrDefaults['eye_color_inner'] ?? 'rgb(241, 148, 138)'))
                                            ->visible(fn (Get $get): bool => (bool) $get('extra_settings.qr.hasEyeColor')),

                                        ColorPicker::make('extra_settings.qr.eye_color_outer')
                                            ->label('Color exterior del ojo')
                                            ->default((string) ($qrDefaults['eye_color_outer'] ?? 'rgb(69, 179, 157)'))
                                            ->visible(fn (Get $get): bool => (bool) $get('extra_settings.qr.hasEyeColor')),

                                        Select::make('extra_settings.qr.eye_style')
                                            ->label('Estilo de ojos')
                                            ->options([
                                                'square' => 'Square',
                                                'circle' => 'Circle',
                                            ])
                                            ->default((string) ($qrDefaults['eye_style'] ?? 'square'))
                                            ->visible(fn (Get $get): bool => (bool) $get('extra_settings.qr.hasEyeColor')),
                                    ])
                                    ->columns(2),

                            ]),

                        Tabs\Tab::make('Contacto')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Section::make('Información de Contacto')
                                    ->schema([
                                        TextInput::make('contact_email')
                                            ->label('Email de Contacto')
                                            ->email(),

                                        TextInput::make('contact_phone')
                                            ->label('Teléfono')
                                            ->tel(),

                                        Textarea::make('contact_address')
                                            ->label('Dirección')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),

                                Section::make('Página de Contacto')
                                    ->description('Contenido administrable para la vista de contacto en el frontend')
                                    ->schema([
                                        TextInput::make('contact_page_title')
                                            ->label('Título')
                                            ->maxLength(255)
                                            ->placeholder('Contacto'),

                                        Textarea::make('contact_page_subtitle')
                                            ->label('Subtítulo')
                                            ->rows(2)
                                            ->maxLength(500),

                                        RichEditor::make('contact_page_content')
                                            ->label('Contenido')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'underline',
                                                'strike',
                                                'blockquote',
                                                'h2',
                                                'h3',
                                                'bulletList',
                                                'orderedList',
                                                'link',
                                                'redo',
                                                'undo',
                                            ])
                                            ->columnSpanFull(),

                                        TextInput::make('contact_notification_email')
                                            ->label('Email receptor de contactos')
                                            ->email()
                                            ->placeholder('ventas@tuempresa.cl')
                                            ->helperText('Si lo dejas vacío, se utilizará el Email de Contacto de esta misma pestaña.'),

                                        Repeater::make('contact_form_fields')
                                            ->label('Campos del formulario de contacto')
                                            ->schema(self::getContactFormFieldsSchema())
                                            ->defaultItems(0)
                                            ->reorderable()
                                            ->collapsible()
                                            ->itemLabel(
                                                fn (array $state): ?string => filled($state['label'] ?? null)
                                                    ? ($state['label'].' ('.($state['key'] ?? '').(($sf = ($state['salesforce_field'] ?? SalesforceCaseMapper::defaultPayloadFieldForKey($state['key'] ?? null))) ? ' → '.$sf : '').')')
                                                    : null
                                            )
                                            ->columns(2)
                                            ->helperText('Puedes definir cuántos campos deseas mostrar y validar en el formulario, incluyendo RUT y selectores.'),
                                    ])
                                    ->columns(1),
                            ]),

                        Tabs\Tab::make('Redes Sociales')
                            ->icon('heroicon-o-share')
                            ->schema([
                                Section::make('Enlaces a Redes Sociales')
                                    ->schema([
                                        TextInput::make('facebook_url')
                                            ->label('Facebook')
                                            ->url()
                                            ->placeholder('https://facebook.com/tupagina'),

                                        TextInput::make('instagram_url')
                                            ->label('Instagram')
                                            ->url()
                                            ->placeholder('https://instagram.com/tuusuario'),

                                        TextInput::make('twitter_url')
                                            ->label('Twitter / X')
                                            ->url()
                                            ->placeholder('https://twitter.com/tuusuario'),

                                        TextInput::make('linkedin_url')
                                            ->label('LinkedIn')
                                            ->url()
                                            ->placeholder('https://linkedin.com/company/tuempresa'),

                                        TextInput::make('youtube_url')
                                            ->label('YouTube')
                                            ->url()
                                            ->placeholder('https://youtube.com/@tucanal'),
                                    ])
                                    ->columns(1),
                            ]),

                        Tabs\Tab::make('Personalización')
                            ->icon('heroicon-o-code-bracket')
                            ->schema([
                                Section::make('CSS Personalizado')
                                    ->schema([
                                        Textarea::make('custom_css')
                                            ->label('CSS Adicional')
                                            ->rows(10)
                                            ->helperText('CSS que se inyectará en el frontend'),
                                    ]),

                                Section::make('Scripts Adicionales')
                                    ->schema([
                                        Textarea::make('header_scripts')
                                            ->label('Scripts en Header')
                                            ->rows(5)
                                            ->helperText('Scripts que se insertarán en <head> (ej: Google Analytics)'),

                                        Textarea::make('footer_scripts')
                                            ->label('Scripts en Footer')
                                            ->rows(5)
                                            ->helperText('Scripts que se insertarán antes de </body>'),
                                    ])
                                    ->columns(2),

                                Section::make('Scripts de Conversión / Píxel (Formularios y Pagos)')
                                    ->description('Ejecuta píxeles o scripts personalizados (Meta Pixel, Google Tag, afiliación, webhooks) al completar con éxito los formularios de contacto o de pago. Soporta etiquetas <script>, <noscript><img ...>, tags <img> o URLs directas.')
                                    ->schema([
                                        Toggle::make('extra_settings.conversion_scripts_enabled')
                                            ->label('Activar Scripts de Conversión')
                                            ->default(false)
                                            ->live()
                                            ->helperText('Habilita la ejecución automática de scripts tras envíos exitosos.'),

                                        Toggle::make('extra_settings.conversion_scripts_debug')
                                            ->label('Modo Depuración (Consola)')
                                            ->default(false)
                                            ->helperText('Si está activo, muestra logs detallados en la consola del navegador ([Conversion Tracker]) y emite el evento pixel_tracker_dispatched.'),

                                        Textarea::make('extra_settings.post_contact_script')
                                            ->label('Script Post-Contacto')
                                            ->rows(6)
                                            ->placeholder('<script>'."\n".'  if (typeof fbq === "function") {'."\n".'    fbq("track", "Lead", { name: "{name}", email: "{email}" });'."\n".'  }'."\n".'</script>')
                                            ->helperText('Se dispara inmediatamente tras enviar con éxito el formulario de contacto. Tokens disponibles: {form_id}, {channel}, {name}, {email}, {phone}, {rut}, {project_id}.'),

                                        Textarea::make('extra_settings.post_payment_script')
                                            ->label('Script Post-Pago / Reserva')
                                            ->rows(6)
                                            ->placeholder('<script>'."\n".'  if (typeof fbq === "function") {'."\n".'    fbq("track", "Purchase", { value: {amount}, currency: "CLP" });'."\n".'  }'."\n".'</script>')
                                            ->helperText('Se dispara tras iniciar un checkout, enviar comprobante o confirmar el pago con éxito. Tokens disponibles: {payment_id}, {order_id}, {amount}, {gateway}, {unit_id}, {project_id}, {customer_email}, {customer_name}, {customer_phone}, {customer_rut}.'),
                                    ])
                                    ->columns(1),
                            ]),

                        Tabs\Tab::make('Pasarelas de Pago')
                            ->icon('heroicon-o-credit-card')
                            ->schema([
                                Section::make('Métodos de Pago Disponibles')
                                    ->description('Activa o desactiva los métodos de pago disponibles para los clientes')
                                    ->schema([
                                        Toggle::make('gateway_transbank_enabled')
                                            ->label('Transbank (Webpay)')
                                            ->helperText('Tarjetas de débito y crédito chilenas')
                                            ->default(true),

                                        Toggle::make('gateway_mercadopago_enabled')
                                            ->label('Mercado Pago')
                                            ->helperText('Tarjetas y otros métodos latinoamericanos')
                                            ->default(false),

                                        Toggle::make('gateway_manual_enabled')
                                            ->label('Pago Manual')
                                            ->helperText('Transferencia bancaria, efectivo u otro método offline')
                                            ->default(true),

                                        TextInput::make('gateway_proof_contact_email')
                                            ->label('Contacto comprobante')
                                            ->helperText('Email que recibirá copia cuando se suba comprobante de pagos no manuales.')
                                            ->email()
                                            ->maxLength(255)
                                            ->nullable(),

                                        TextInput::make('gateway_manual_config.auto_expire_minutes')
                                            ->label('Tiempo de reserva en Pago Manual (minutos)')
                                            ->helperText('Cuánto tiempo se mantiene la reserva cuando se inicia un pago manual. Si está vacío se usa la configuración por defecto del gateway manual.')
                                            ->numeric()
                                            ->minValue(1)
                                            ->maxValue(10080)
                                            ->step(1)
                                            ->nullable(),

                                        TextInput::make('gateway_reservation_timeout_minutes')
                                            ->label('Tiempo de espera de reserva (minutos)')
                                            ->helperText('Tiempo máximo que una planta queda reservada antes de liberarse automáticamente.')
                                            ->numeric()
                                            ->minValue(1)
                                            ->maxValue(120)
                                            ->step(1)
                                            ->default(15)
                                            ->required(),
                                    ])
                                    ->columns(2),

                                Section::make('Fuente de precio del frontend')
                                    ->description('Define qué precio se mostrará como valor principal en el catálogo. El precio lista siempre se mantiene como referencia fija.')
                                    ->schema([
                                        Select::make('extra_settings.price_source')
                                            ->label('Precio principal')
                                            ->options([
                                                'lista' => 'Precio lista',
                                                'final' => 'Precio final',
                                                'base' => 'Precio base',
                                            ])
                                            ->default('lista')
                                            ->required()
                                            ->helperText('El precio lista se mostrará siempre como referencia, independientemente del valor elegido aquí.'),

                                        Select::make('extra_settings.price_percentage_source')
                                            ->label('Fuente del porcentaje para precio final')
                                            ->options([
                                                'max_unit' => 'Porcentaje Máximo de Unidad',
                                                'web_discount' => 'Descuento Web del proyecto',
                                            ])
                                            ->default('web_discount')
                                            ->required()
                                            ->helperText('Define de dónde se tomará el porcentaje aplicado al precio lista para calcular el precio final.'),
                                    ])
                                    ->columns(1),
                            ]),

                        Tabs\Tab::make('Salesforce')
                            ->icon('heroicon-o-arrow-path')
                            ->schema([
                                Section::make('Leads')
                                    ->description('Configura qué datos se envían en el payload de Lead hacia Salesforce.')
                                    ->schema([
                                        Toggle::make('extra_settings.salesforce_include_description')
                                            ->label('Incluir todos los campos en Description')
                                            ->helperText('Si está activo, el campo Description del Lead incluirá el detalle completo de los campos enviados. Si está desactivado, no se enviará Description.')
                                            ->default(true),

                                        Toggle::make('extra_settings.salesforce_sync_inactive_projects')
                                            ->label('Sincronizar automáticamente proyectos inactivos en Salesforce')
                                            ->helperText('Si está desactivado, los contactos recibidos para proyectos inactivos se guardarán localmente pero no se enviarán automáticamente a Salesforce (podrán sincronizarse manualmente desde la tabla de contactos).')
                                            ->default(true)
                                            ->live(),

                                        Placeholder::make('inactive_projects_notice')
                                            ->label('Aviso de proyectos no activos')
                                            ->content(function (Get $get): HtmlString {
                                                $syncInactive = (bool) ($get('extra_settings.salesforce_sync_inactive_projects') ?? true);
                                                $inactiveProjects = Proyecto::query()
                                                    ->where('is_active', false)
                                                    ->orderBy('name')
                                                    ->get(['name', 'comuna']);

                                                if ($inactiveProjects->isEmpty()) {
                                                    return new HtmlString(
                                                        '<div style="padding:0.75rem 1rem;border-radius:0.5rem;background-color:rgba(107,114,128,0.08);border:1px solid rgba(107,114,128,0.2);font-size:0.875rem;">'
                                                            .'<span>ℹ️ No hay proyectos inactivos registrados actualmente en el sistema. Todos los proyectos están activos.</span>'
                                                            .'</div>'
                                                    );
                                                }

                                                $items = $inactiveProjects->map(function (Proyecto $proyecto): string {
                                                    $name = e((string) $proyecto->name);
                                                    $comuna = filled($proyecto->comuna) ? ' <span style="opacity:0.75;">('.e((string) $proyecto->comuna).')</span>' : '';

                                                    return '<li style="margin-left:1.25rem;list-style-type:disc;">'.$name.$comuna.'</li>';
                                                })->implode('');

                                                $count = $inactiveProjects->count();
                                                $plural = $count === 1 ? 'proyecto inactivo' : 'proyectos inactivos';

                                                if (! $syncInactive) {
                                                    $bannerColor = '#f59e0b';
                                                    $bgColor = 'rgba(245, 158, 11, 0.1)';
                                                    $borderColor = 'rgba(245, 158, 11, 0.3)';
                                                    $icon = '⚠️';
                                                    $description = 'Sincronización automática <strong>DESACTIVADA</strong>. Los contactos que ingresen para los siguientes proyectos <strong>NO se enviarán automáticamente a Salesforce</strong>:';
                                                } else {
                                                    $bannerColor = '#3b82f6';
                                                    $bgColor = 'rgba(59, 130, 246, 0.08)';
                                                    $borderColor = 'rgba(59, 130, 246, 0.25)';
                                                    $icon = 'ℹ️';
                                                    $description = 'Sincronización automática <strong>ACTIVA</strong>. Los contactos recibidos para los siguientes proyectos <strong>sí se sincronizarán automáticamente con Salesforce</strong>:';
                                                }

                                                $html = <<<HTML
                                                <div style="padding:0.85rem 1rem;border-radius:0.5rem;background-color:{$bgColor};border:1px solid {$borderColor};font-size:0.875rem;line-height:1.45;">
                                                    <div style="display:flex;align-items:center;gap:0.5rem;font-weight:600;margin-bottom:0.35rem;color:{$bannerColor};">
                                                        <span>{$icon}</span>
                                                        <span>Se detectaron {$count} {$plural}</span>
                                                    </div>
                                                    <p style="margin-bottom:0.5rem;">{$description}</p>
                                                    <ul style="margin:0;padding-left:0.5rem;">
                                                        {$items}
                                                    </ul>
                                                </div>
                                                HTML;

                                                return new HtmlString($html);
                                            }),
                                    ]),

                                Section::make('Sincronización Automática de Plantas')
                                    ->description('Configura cada cuánto se sincronizan automáticamente las plantas y qué tipos se incluirán.')
                                    ->schema([
                                        TextInput::make('salesforce_sync_interval_minutes')
                                            ->label('Frecuencia de sincronización automática (minutos)')
                                            ->helperText('Define cada cuántos minutos se debe ejecutar la sincronización automática de plantas desde Salesforce.')
                                            ->numeric()
                                            ->minValue(5)
                                            ->step(5)
                                            ->default(1440)
                                            ->required(),

                                        Select::make('salesforce_sync_plant_types')
                                            ->label('Tipos de planta a sincronizar')
                                            ->helperText('Selecciona los tipos de planta que se deben considerar en la sincronización automática.')
                                            ->options([
                                                'ESTACIONAMIENTO' => 'ESTACIONAMIENTO',
                                                'DEPARTAMENTO' => 'DEPARTAMENTO',
                                                'BODEGA' => 'BODEGA',
                                                'LOCAL' => 'LOCAL',
                                            ])
                                            ->multiple()
                                            ->searchable()
                                            ->default(['ESTACIONAMIENTO', 'DEPARTAMENTO', 'BODEGA', 'LOCAL'])
                                            ->required(),
                                    ]),

                                Section::make('Proyectos')
                                    ->description('Selecciona los campos de proyectos que no se deben actualizar al sincronizar desde Salesforce.')
                                    ->schema([
                                        Select::make('extra_settings.salesforce_sync_projects_excluded_fields')
                                            ->label('Campos excluidos de sincronizacion (Proyectos)')
                                            ->helperText('Estos campos se mantienen con su valor local al actualizar proyectos existentes.')
                                            ->options(SyncProjectsAction::getUpdatableFieldOptions())
                                            ->multiple()
                                            ->searchable()
                                            ->preload()
                                            ->default([]),
                                    ]),

                                Section::make('Plantas')
                                    ->description('Selecciona los campos de plantas que no se deben actualizar al sincronizar desde Salesforce.')
                                    ->schema([
                                        Select::make('extra_settings.salesforce_sync_plants_excluded_fields')
                                            ->label('Campos excluidos de sincronizacion (Plantas)')
                                            ->helperText('Estos campos se mantienen con su valor local al actualizar plantas existentes.')
                                            ->options(SyncPlantsAction::getUpdatableFieldOptions())
                                            ->multiple()
                                            ->searchable()
                                            ->preload()
                                            ->default([]),
                                    ]),

                                Section::make('Conexión OAuth')
                                    ->description('Conecta con Salesforce para autorizar la integración.')
                                    ->schema([
                                        Placeholder::make('salesforce_oauth_connection_info')
                                            ->label('Estado de conexión')
                                            ->content(function (): HtmlString {
                                                $details = $this->salesforceOauthConnectionDetails();

                                                $statusColor = $details['is_connected'] ? '#22c55e' : '#ef4444';
                                                $statusIcon = $details['is_connected'] ? '🟢' : '🔴';
                                                $statusLabel = $details['is_connected'] ? 'Conectado' : 'Desconectado';

                                                $expiryItem = $details['is_connected'] && $details['estimated_expiry'] !== null
                                                    ? '<li><strong>Expiración estimada:</strong> '.e($details['estimated_expiry']).'</li>'
                                                    : '';

                                                $html = <<<HTML
                                                <div style="display:flex;flex-direction:column;gap:0.75rem;">
                                                    <div style="display:flex;align-items:center;gap:0.5rem;">
                                                        <span style="font-size:1.25rem;">{$statusIcon}</span>
                                                        <span style="font-weight:700;color:{$statusColor};">{$statusLabel}</span>
                                                    </div>
                                                    <ul class="list-disc ps-5 space-y-1">
                                                        <li><strong>Última conexión:</strong> {$details['last_connection_at']}</li>
                                                        <li><strong>Método OAuth:</strong> {$details['auth_method']}</li>
                                                        {$expiryItem}
                                                    </ul>
                                                </div>
                                                HTML;

                                                return new HtmlString($html);
                                            }),
                                    ])
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),

                        Tabs\Tab::make('Mantenimiento')
                            ->icon('heroicon-o-wrench-screwdriver')
                            ->schema([
                                Section::make('Modo de Mantenimiento')
                                    ->description('Activa el modo de mantenimiento para realizar actualizaciones')
                                    ->schema([
                                        Toggle::make('maintenance_mode')
                                            ->label('Activar Modo de Mantenimiento')
                                            ->helperText('El sitio mostrará un mensaje de mantenimiento')
                                            ->live(),

                                        Toggle::make('maintenance_use_html')
                                            ->label('Editar como HTML')
                                            ->helperText('Activa para editar el mensaje directamente en HTML')
                                            ->default(false)
                                            ->live()
                                            ->visible(fn ($get) => $get('maintenance_mode')),

                                        RichEditor::make('maintenance_message')
                                            ->label('Mensaje de Mantenimiento')
                                            ->default('Estamos realizando mejoras. Volveremos pronto.')
                                            ->helperText('Usa el botón 📎 (Attach Curator Media) en la barra para insertar imágenes del File Manager. Puedes usar formato, negritas, listas y enlaces.')
                                            ->toolbarButtons([
                                                'attachCuratorMedia',
                                                'blockquote',
                                                'bold',
                                                'bulletList',
                                                'codeBlock',
                                                'h2',
                                                'h3',
                                                'italic',
                                                'link',
                                                'orderedList',
                                                'redo',
                                                'strike',
                                                'undo',
                                            ])
                                            ->plugins([
                                                AttachCuratorMediaPlugin::make(),
                                            ])
                                            ->visible(fn ($get) => $get('maintenance_mode') && ! $get('maintenance_use_html'))
                                            ->dehydrated(fn ($get) => ! $get('maintenance_use_html'))
                                            ->columnSpanFull(),

                                        Textarea::make('maintenance_message_html')
                                            ->label('Mensaje de Mantenimiento (HTML)')
                                            ->helperText('Código HTML directo. Puedes usar <img>, <a>, <strong>, <p>, listas, etc.')
                                            ->rows(10)
                                            ->afterStateHydrated(function (Textarea $component, $state, $get) {
                                                // Cargar el valor desde maintenance_message cuando se abre
                                                $message = $get('maintenance_message');
                                                if ($message) {
                                                    $component->state($message);
                                                }
                                            })
                                            ->dehydrateStateUsing(function ($state, $set) {
                                                // Guardar el HTML en maintenance_message
                                                $set('maintenance_message', $state);

                                                return null; // No guardar en maintenance_message_html
                                            })
                                            ->visible(fn ($get) => $get('maintenance_mode') && $get('maintenance_use_html'))
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar Configuración')
                ->icon('heroicon-o-cog-6-tooth')
                ->submit('save'),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            ClearApiCacheAction::make(),
            SyncFromProductionAction::make(),
            Action::make('connect_salesforce')
                ->label('Conectar con Salesforce')
                ->icon('heroicon-o-cloud-arrow-up')
                ->url(route('salesforce.oauth.connect'))
                ->openUrlInNewTab()
                ->tooltip('Abre el login de Salesforce para autorizar la integración'),
        ];
    }

    /**
     * @return array{is_connected: bool, estimated_expiry: string|null, current_connection_status: string, last_connection_at: string, auth_method: string}
     */
    protected function salesforceOauthConnectionDetails(): array
    {
        $settings = SiteSetting::current();
        $extraSettings = is_array($settings->extra_settings) ? $settings->extra_settings : [];
        $oauthMetadata = data_get($extraSettings, 'salesforce_oauth', []);

        $salesforceService = app(\App\Services\Salesforce\SalesforceService::class);
        $expiryInfo = $salesforceService->tokenExpiryInfo();
        $hasCurrentToken = $expiryInfo['is_connected'];

        $lastConnectionAt = 'Sin registros';
        $rawLastConnectionAt = data_get($oauthMetadata, 'last_connected_at');

        if (is_string($rawLastConnectionAt) && trim($rawLastConnectionAt) !== '') {
            try {
                $lastConnectionAt = Carbon::parse($rawLastConnectionAt)->setTimezone((string) config('app.timezone'))->format('d-m-Y H:i:s');
            } catch (Throwable) {
                $lastConnectionAt = $rawLastConnectionAt;
            }
        }

        $authMethod = trim((string) (data_get($oauthMetadata, 'auth_method') ?: config('forrest.authentication', 'No definido')));
        if ($authMethod === '') {
            $authMethod = 'No definido';
        }

        return [
            'is_connected' => $hasCurrentToken,
            'estimated_expiry' => $expiryInfo['estimated_expiry'],
            'current_connection_status' => $hasCurrentToken ? 'Conectado' : 'No conectado',
            'last_connection_at' => $lastConnectionAt,
            'auth_method' => $authMethod,
        ];
    }

    public function save(): void
    {
        try {
            $data = $this->form->getState();

            $settings = SiteSetting::current();
            $existingExtra = is_array($settings->extra_settings) ? $settings->extra_settings : [];
            if (isset($data['extra_settings']) && is_array($data['extra_settings'])) {
                $data['extra_settings'] = array_merge($existingExtra, $data['extra_settings']);
            }

            $settings->update($data);
            $this->rememberData();
            $this->dispatch('site-settings-saved');

            Notification::make()
                ->success()
                ->title('Configuración guardada')
                ->body('La configuración del sitio se ha actualizado correctamente.')
                ->send();
        } catch (Halt $exception) {
            return;
        }
    }

    protected function hasUnsavedDataChangesAlert(): bool
    {
        return false;
    }
}
