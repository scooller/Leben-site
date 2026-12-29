<?php

namespace App\Filament\Pages;

use App\Filament\Actions\ClearApiCacheAction;
use App\Models\SiteSetting;
use App\Support\CssClassInput;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use BackedEnum;
use Filament\Forms\Components\ColorPicker;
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
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class SaleSettings extends Page implements HasForms
{
    use HasUnsavedDataChangesAlert;
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $navigationLabel = 'Configuración Sale';

    protected static ?string $title = 'Configuración Sale';

    protected static ?string $slug = 'sale-settings';

    protected static string|UnitEnum|null $navigationGroup = 'Configuración';

    protected static ?int $navigationSort = 2;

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
        $data = $settings->attributesToArray();
        $data['extra_settings'] = is_array($settings->extra_settings) ? $settings->extra_settings : [];

        if (data_get($data, 'extra_settings.plants_default_order') === null) {
            data_set($data, 'extra_settings.plants_default_order', 'discounts');
        }
        if (data_get($data, 'extra_settings.price_source') === null) {
            data_set($data, 'extra_settings.price_source', 'final');
        }
        if (data_get($data, 'extra_settings.price_percentage_source') === null) {
            data_set($data, 'extra_settings.price_percentage_source', 'web_discount');
        }
        if (data_get($data, 'extra_settings.home_hero_type') === null) {
            data_set($data, 'extra_settings.home_hero_type', 'video');
        }

        $this->form->fill($data);
        $this->rememberData();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('SaleSettingsTabs')
                    ->tabs([
                        Tabs\Tab::make('Evento Sale y Catálogo')
                            ->icon('heroicon-o-shopping-bag')
                            ->schema([
                                Section::make('Evento Sale y Catálogo de Plantas')
                                    ->schema([
                                        Toggle::make('evento_sale')
                                            ->label('Evento Sale')
                                            ->live()
                                            ->helperText('Solo cambia la etiqueta visual a "Precio Sale" en el frontend. El porcentaje del precio final se define en Pasarelas de Pago.'),

                                        CuratorPicker::make('logo_sale_id')
                                            ->label('Logo Sale')
                                            ->helperText('Logo usado en el grid y en el detalle de planta cuando Evento Sale está activo.')
                                            ->visible(fn (Get $get): bool => (bool) $get('evento_sale')),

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
                                                'bold', 'italic', 'underline', 'strike', 'blockquote',
                                                'h2', 'h3', 'bulletList', 'orderedList', 'link', 'redo', 'undo',
                                            ])
                                            ->helperText('Texto visible en el frontend cuando "Mostrar plantas" esté desactivado (acepta formato).'),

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
                                            ->helperText('Este menú se muestra en el footer del frontend Sale.'),
                                    ])
                                    ->columns(1),
                            ]),

                        Tabs\Tab::make('Banner')
                            ->icon('heroicon-m-photo')
                            ->schema([
                                Section::make('Hero del Home (Sale)')
                                    ->description('Define el banner principal del home de Sale. Puede ser imagen o video, con versión desktop y mobile.')
                                    ->schema([
                                        Select::make('extra_settings.home_hero_type')
                                            ->label('Tipo de Hero Home')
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

                                Section::make('Hero de Contacto (Sale)')
                                    ->description('Configura las imágenes del hero en la página de contacto de Sale para desktop y mobile.')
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

                        Tabs\Tab::make('Colores')
                            ->icon('heroicon-o-swatch')
                            ->schema([
                                Section::make('Configuración de Tema y Paleta')
                                    ->description('Los temas y paletas definen el estilo base del frontpage Sale (Web Awesome)')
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
                                    ->description('Selecciona el color específico para cada grupo semántico (wa-brand-blue, wa-success-green, etc.)')
                                    ->schema([
                                        Select::make('semantic_brand_color')
                                            ->label('Color Brand (Marca)')
                                            ->options([
                                                'brand_color' => 'Color principal',
                                                'red' => 'Red', 'orange' => 'Orange', 'yellow' => 'Yellow',
                                                'green' => 'Green', 'cyan' => 'Cyan', 'blue' => 'Blue',
                                                'indigo' => 'Indigo', 'purple' => 'Purple', 'pink' => 'Pink', 'gray' => 'Gray',
                                            ])
                                            ->default('blue')
                                            ->required(),

                                        Select::make('semantic_neutral_color')
                                            ->label('Color Neutral')
                                            ->options([
                                                'red' => 'Red', 'orange' => 'Orange', 'yellow' => 'Yellow',
                                                'green' => 'Green', 'cyan' => 'Cyan', 'blue' => 'Blue',
                                                'indigo' => 'Indigo', 'purple' => 'Purple', 'pink' => 'Pink', 'gray' => 'Gray',
                                            ])
                                            ->default('gray')
                                            ->required(),

                                        Select::make('semantic_success_color')
                                            ->label('Color Success (Éxito)')
                                            ->options([
                                                'red' => 'Red', 'orange' => 'Orange', 'yellow' => 'Yellow',
                                                'green' => 'Green', 'cyan' => 'Cyan', 'blue' => 'Blue',
                                                'indigo' => 'Indigo', 'purple' => 'Purple', 'pink' => 'Pink', 'gray' => 'Gray',
                                            ])
                                            ->default('green')
                                            ->required(),

                                        Select::make('semantic_warning_color')
                                            ->label('Color Warning (Advertencia)')
                                            ->options([
                                                'red' => 'Red', 'orange' => 'Orange', 'yellow' => 'Yellow',
                                                'green' => 'Green', 'cyan' => 'Cyan', 'blue' => 'Blue',
                                                'indigo' => 'Indigo', 'purple' => 'Purple', 'pink' => 'Pink', 'gray' => 'Gray',
                                            ])
                                            ->default('yellow')
                                            ->required(),

                                        Select::make('semantic_danger_color')
                                            ->label('Color Danger (Peligro)')
                                            ->options([
                                                'red' => 'Red', 'orange' => 'Orange', 'yellow' => 'Yellow',
                                                'green' => 'Green', 'cyan' => 'Cyan', 'blue' => 'Blue',
                                                'indigo' => 'Indigo', 'purple' => 'Purple', 'pink' => 'Pink', 'gray' => 'Gray',
                                            ])
                                            ->default('red')
                                            ->required(),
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
                                            ->required(),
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
                                            ->placeholder('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1),

                                Section::make('Configuración de Fuentes')
                                    ->description('Especifica los nombres de las fuentes a usar en el frontpage Sale')
                                    ->schema([
                                        TextInput::make('font_family_body')
                                            ->label('Fuente del Cuerpo')
                                            ->placeholder('Ej: "Inter", sans-serif')
                                            ->helperText('Mapea a --wa-font-family-body'),

                                        TextInput::make('font_family_heading')
                                            ->label('Fuente de Encabezados')
                                            ->placeholder('Ej: "Poppins", sans-serif')
                                            ->helperText('Mapea a --wa-font-family-heading'),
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
                                            ->numeric()
                                            ->minValue(1)
                                            ->maxValue(10080)
                                            ->step(1)
                                            ->nullable(),

                                        TextInput::make('gateway_reservation_timeout_minutes')
                                            ->label('Tiempo de espera de reserva (minutos)')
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
                                            ->required(),

                                        Select::make('extra_settings.price_percentage_source')
                                            ->label('Fuente del porcentaje para precio final')
                                            ->options([
                                                'max_unit' => 'Porcentaje Máximo de Unidad',
                                                'web_discount' => 'Descuento Web del proyecto',
                                            ])
                                            ->default('web_discount')
                                            ->required(),
                                    ])
                                    ->columns(1),
                            ]),
                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            ClearApiCacheAction::make(),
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
                ->title('Configuración Sale guardada')
                ->body('Los cambios del frontpage Sale se guardaron correctamente.')
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->danger()
                ->title('Error al guardar')
                ->body($e->getMessage())
                ->send();
        }
    }
}
