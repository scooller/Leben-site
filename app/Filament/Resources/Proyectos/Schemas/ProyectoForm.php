<?php

namespace App\Filament\Resources\Proyectos\Schemas;

use App\Models\ProjectDetail;
use App\Models\Proyecto;
use App\Support\CssClassInput;
use App\Support\LucideIconOptions;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Icon;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class ProyectoForm
{
    /**
     * Campos de espaciado top/bottom del carrusel de una sección (px, rem, em, %, vh, vw).
     *
     * @return array<int, TextInput>
     */
    private static function carouselSpacingFields(string $section): array
    {
        return collect(['top' => 'Superior', 'bottom' => 'Inferior'])
            ->map(fn (string $label, string $side): TextInput => TextInput::make("carousel_spacing.{$section}.{$side}")
                ->label("Espaciado {$label} del Carrusel")
                ->placeholder('0')
                ->helperText('Ej: 20px, 2rem, 5%. Sin unidad = px. Vacío = 0.')
                ->regex('/^\d+(\.\d+)?(px|rem|em|%|vh|vw)?$/')
                ->validationMessages(['regex' => 'Usa un número con unidad opcional: px, rem, em, %, vh o vw.']))
            ->values()
            ->all();
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Tabs::make('ProyectoTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Información General & Salesforce')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                Section::make('Información General')
                                    ->description('Datos básicos del proyecto')
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nombre del Proyecto')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->required(),

                                        TextInput::make('salesforce_id')
                                            ->label('Salesforce Product ID')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->suffixAction(
                                                Action::make('openSalesforceProject')
                                                    ->label('Ver en Salesforce')
                                                    ->icon('heroicon-m-arrow-top-right-on-square')
                                                    ->url(fn (?Proyecto $record): ?string => filled($record?->salesforce_id)
                                                        ? "https://leben.lightning.force.com/lightning/r/Proyecto__c/{$record->salesforce_id}/view"
                                                        : null)
                                                    ->openUrlInNewTab()
                                                    ->visible(fn (?Proyecto $record): bool => filled($record?->salesforce_id))
                                            ),

                                        Textarea::make('descripcion')
                                            ->label('Descripción')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->rows(3),

                                        Select::make('tipo')
                                            ->label('Tipo de Proyecto')
                                            ->beforeLabel(Icon::make(Heroicon::BuildingOffice))
                                            ->multiple()
                                            ->options([
                                                'best' => 'Best',
                                                'broker' => 'Broker',
                                                'home' => 'Home',
                                                'icon' => 'Icon',
                                                'invest' => 'Invest',
                                            ])
                                            ->searchable()
                                            ->preload(),

                                        TextInput::make('direccion')
                                            ->label('Dirección')
                                            ->disabled()
                                            ->dehydrated(false),

                                        TextInput::make('comuna')
                                            ->label('Comuna')
                                            ->maxLength(255),

                                        TextInput::make('provincia')
                                            ->label('Provincia')
                                            ->disabled()
                                            ->dehydrated(false),

                                        TextInput::make('region')
                                            ->label('Región')
                                            ->disabled()
                                            ->dehydrated(false),

                                        Select::make('zona')
                                            ->label('Zona')
                                            ->options(Proyecto::ZONA_OPTIONS)
                                            ->placeholder('Seleccionar zona')
                                            ->nullable(),

                                        TextInput::make('razon_social')
                                            ->label('Razón Social')
                                            ->disabled()
                                            ->dehydrated(false),

                                        TextInput::make('rut')
                                            ->label('RUT')
                                            ->disabled()
                                            ->dehydrated(false),

                                        TextInput::make('email')
                                            ->label('Email')
                                            ->email()
                                            ->disabled()
                                            ->dehydrated(false),

                                        TextInput::make('telefono')
                                            ->label('Teléfono')
                                            ->disabled()
                                            ->dehydrated(false),

                                        TextInput::make('pagina_web')
                                            ->label('Página Web')
                                            ->url()
                                            ->placeholder('https://...')
                                            ->suffixAction(
                                                Action::make('openProjectWebsite')
                                                    ->label('Ver página')
                                                    ->icon('heroicon-m-arrow-top-right-on-square')
                                                    ->url(fn (?Proyecto $record): ?string => filled($record?->pagina_web)
                                                        ? (str_starts_with($record->pagina_web, 'http://') || str_starts_with($record->pagina_web, 'https://')
                                                            ? $record->pagina_web
                                                            : "https://{$record->pagina_web}")
                                                        : null)
                                                    ->openUrlInNewTab()
                                                    ->visible(fn (?Proyecto $record): bool => filled($record?->pagina_web))
                                            ),

                                        Toggle::make('usar_pagina_web')
                                            ->label('Activar link')
                                            ->helperText('Si está activo, el proyecto abrirá la URL de Página Web en una nueva pestaña en lugar de /proyectos/...')
                                            ->default(false),

                                        DatePicker::make('fecha_inicio_ventas')
                                            ->label('Fecha Inicio Ventas')
                                            ->disabled()
                                            ->dehydrated(false),

                                        TextInput::make('fecha_entrega')
                                            ->label('Fecha de Entrega')
                                            ->disabled()
                                            ->dehydrated(false),

                                        Select::make('etapa')
                                            ->options(Proyecto::etapaOptions())
                                            ->nullable()
                                            ->placeholder('--None--')
                                            ->label('Etapa'),

                                        TextInput::make('horario_atencion')
                                            ->label('Horario de Atención')
                                            ->disabled()
                                            ->dehydrated(false),

                                        Toggle::make('is_active')
                                            ->label('Activo')
                                            ->helperText('Si el proyecto no está activo, no se mostrará en la página web')
                                            ->required(),

                                        Toggle::make('is_featured')
                                            ->label('Destacado')
                                            ->helperText('Si está activo, el proyecto se mostrará en la sección "Proyecto destacado del mes" del Home.')
                                            ->default(false),

                                        TextInput::make('sort_order')
                                            ->label('Orden de Visualización')
                                            ->numeric()
                                            ->default(0)
                                            ->helperText('Posición en el catálogo público y APIs'),

                                        Select::make('asesores')
                                            ->label('Asesores')
                                            ->beforeLabel(Icon::make(Heroicon::UserGroup))
                                            ->relationship(
                                                name: 'asesores',
                                                titleAttribute: 'email',
                                                modifyQueryUsing: fn (Builder $query): Builder => $query
                                                    ->orderBy('first_name')
                                                    ->orderBy('last_name')
                                            )
                                            ->multiple()
                                            ->preload()
                                            ->searchable(['first_name', 'last_name', 'email'])
                                            ->getOptionLabelFromRecordUsing(function (Model $record): string {
                                                $fullName = trim(implode(' ', array_filter([$record->first_name, $record->last_name])));

                                                if ($fullName !== '' && filled($record->email)) {
                                                    return "{$fullName} ({$record->email})";
                                                }

                                                return $fullName !== '' ? $fullName : (string) ($record->email ?? 'Asesor');
                                            })
                                            ->helperText('Puedes vincular uno o más asesores a este proyecto. Los asesores Salesforce se sincronizan automáticamente al sincronizar proyectos.')
                                            ->columnSpan(2),

                                        CuratorPicker::make('project_image_id')
                                            ->label('Imagen del Proyecto')
                                            ->helperText('Imagen manual del proyecto. Si no se define, se usará la Portada de Salesforce; si tampoco existe, se usará el logo principal del sitio o un ícono por defecto.')

                                            ->columnSpan(2),

                                        Section::make('Branding Salesforce')
                                            ->description('Activos sincronizados automáticamente desde Salesforce para este proyecto')
                                            ->schema([
                                                TextInput::make('salesforce_portada_url')
                                                    ->label('Portada (Salesforce)')
                                                    ->disabled()
                                                    ->dehydrated(false)
                                                    ->url()
                                                    ->suffixAction(
                                                        Action::make('openSalesforcePortada')
                                                            ->icon('heroicon-m-arrow-top-right-on-square')
                                                            ->url(fn (?Proyecto $record): ?string => $record?->salesforce_portada_url)
                                                            ->openUrlInNewTab()
                                                            ->visible(fn (?Proyecto $record): bool => filled($record?->salesforce_portada_url))
                                                    ),

                                                TextInput::make('salesforce_logo_url')
                                                    ->label('Logo (Salesforce)')
                                                    ->disabled()
                                                    ->dehydrated(false)
                                                    ->url()
                                                    ->suffixAction(
                                                        Action::make('openSalesforceLogo')
                                                            ->icon('heroicon-m-arrow-top-right-on-square')
                                                            ->url(fn (?Proyecto $record): ?string => $record?->salesforce_logo_url)
                                                            ->openUrlInNewTab()
                                                            ->visible(fn (?Proyecto $record): bool => filled($record?->salesforce_logo_url))
                                                    ),

                                                Placeholder::make('salesforce_branding_hint')
                                                    ->hiddenLabel()
                                                    ->content('La portada se usa como fallback de "Imagen del Proyecto" cuando no hay imagen manual cargada en Curator.')
                                                    ->columnSpan(2),
                                            ])
                                            ->columns(2)
                                            ->columnSpan(2),

                                        TextInput::make('cotiza_url')
                                            ->label('URL Cotizar por defecto')
                                            ->beforeLabel(Icon::make(Heroicon::GlobeAlt))
                                            ->url()
                                            ->placeholder('https://...')
                                            ->maxLength(2048)
                                            ->helperText('URL base del cotizador para este proyecto. Al hacer clic en Cotizar se abrirá en un modal inyectando los parámetros UTM.')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),

                                Section::make('Pago y Financiamiento')
                                    ->description('Configuración de códigos de comercio, pago manual, reserva exigida y entrega inmediata')
                                    ->schema([
                                        Select::make('transbank_commerce_code')
                                            ->label('Código de Comercio Transbank Mall')
                                            ->beforeLabel(Icon::make(Heroicon::DocumentCurrencyDollar))
                                            ->helperText('Código único de comercio para Transbank en este proyecto')
                                            ->options(function () {
                                                $codes = config('payments.gateways.transbank.commerce_codes', []);

                                                if (empty($codes)) {
                                                    return [];
                                                }

                                                $projectNames = Proyecto::query()
                                                    ->whereIn('slug', array_keys($codes))
                                                    ->pluck('name', 'slug')
                                                    ->all();

                                                $options = [];
                                                foreach ($codes as $slug => $code) {
                                                    $options[$code] = $projectNames[$slug] ?? (string) $slug;
                                                }

                                                return $options;
                                            })
                                            ->searchable()
                                            ->nullable()
                                            ->validationMessages([
                                                'in' => 'El código de comercio seleccionado no es válido o no está configurado en Transbank.',
                                            ])
                                            ->columnSpanFull(),

                                        Section::make('Pago Manual por Proyecto')
                                            ->description('Configura los datos de depósito y/o link de pago para este proyecto')
                                            ->schema([
                                                TextInput::make('manual_payment_link')
                                                    ->label('Link de Pago del Proyecto')
                                                    ->url()
                                                    ->placeholder('https://...')
                                                    ->helperText('Si se define, se enviará al checkout manual de este proyecto.'),

                                                Textarea::make('manual_payment_instructions')
                                                    ->label('Instrucciones de Depósito')
                                                    ->rows(3)
                                                    ->maxLength(2000)
                                                    ->helperText('Estas instrucciones tienen prioridad sobre la configuración global.'),

                                                Repeater::make('manual_payment_bank_accounts')
                                                    ->label('Cuentas para Depósito')
                                                    ->schema([
                                                        TextInput::make('bank')
                                                            ->label('Banco')
                                                            ->maxLength(150),
                                                        TextInput::make('account_type')
                                                            ->label('Tipo de Cuenta')
                                                            ->maxLength(100),
                                                        TextInput::make('account_number')
                                                            ->label('Número de Cuenta')
                                                            ->maxLength(100),
                                                        TextInput::make('account_holder')
                                                            ->label('Titular')
                                                            ->maxLength(150),
                                                        TextInput::make('rut')
                                                            ->label('RUT Titular')
                                                            ->maxLength(20),
                                                    ])
                                                    ->columns(2)
                                                    ->defaultItems(0)
                                                    ->reorderable(false)
                                                    ->collapsible()
                                                    ->helperText('Puedes agregar una o más cuentas de depósito para este proyecto.'),
                                            ])
                                            ->columns(1),

                                        Section::make('Descuentos y valores')
                                            ->description('Solo administradores y super administradores pueden modificar los valores de reserva y descuentos.')
                                            ->schema([
                                                TextInput::make('valor_reserva_exigido_defecto_peso')
                                                    ->label('Valor Defecto ($)')
                                                    ->beforeLabel(Icon::make(Heroicon::CurrencyDollar))
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->disabled(fn (): bool => ! (auth()->user()?->canManageFinancialValues() ?? false)),

                                                TextInput::make('valor_reserva_exigido_min_peso')
                                                    ->label('Valor Mínimo ($)')
                                                    ->beforeLabel(Icon::make(Heroicon::CurrencyDollar))
                                                    ->numeric()
                                                    ->prefix('$')
                                                    ->disabled(fn (): bool => ! (auth()->user()?->canManageFinancialValues() ?? false)),

                                                TextInput::make('descuento_defecto_cotizacion_web')
                                                    ->label('Defecto Cotización Web (%)')
                                                    ->beforeLabel(Icon::make(Heroicon::PercentBadge))
                                                    ->numeric()
                                                    ->step(0.01)
                                                    ->minValue(0)
                                                    ->maxValue(100)
                                                    ->prefix('Dcto.')
                                                    ->suffix('%')
                                                    ->disabled(fn (): bool => ! (auth()->user()?->canManageFinancialValues() ?? false)),

                                                TextInput::make('descuento_maximo_unidad')
                                                    ->label('Máximo Unidad (%)')
                                                    ->beforeLabel(Icon::make(Heroicon::PercentBadge))
                                                    ->belowContent([
                                                        'Se aplica cuando Sale este Activo',
                                                        Icon::make(Heroicon::InformationCircle),
                                                    ])
                                                    ->numeric()
                                                    ->step(0.01)
                                                    ->minValue(0)
                                                    ->maxValue(100)
                                                    ->prefix('Dcto.')
                                                    ->suffix('%')
                                                    ->disabled(fn (): bool => ! (auth()->user()?->canManageFinancialValues() ?? false)),

                                                TextInput::make('descuento_iva')
                                                    ->label('Dcto. IVA')
                                                    ->beforeLabel(Icon::make(Heroicon::PercentBadge))
                                                    ->numeric()
                                                    ->step(0.01)
                                                    ->minValue(0)
                                                    ->maxValue(100)
                                                    ->default(0)
                                                    ->prefix('Dcto.')
                                                    ->suffix('%')
                                                    ->disabled(fn (): bool => ! (auth()->user()?->canManageFinancialValues() ?? false)),
                                            ])
                                            ->columns(2),

                                        Toggle::make('entrega_inmediata')
                                            ->label('Entrega Inmediata')
                                            ->helperText('Si el proyecto se entrega de forma inmediata, se mostrará en la página web con fecha de entrega inmediata')
                                            ->columnSpan(2),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Información Web (Ficha Canónica)')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Group::make()
                                    ->relationship('detail')
                                    ->columnSpanFull()
                                    ->schema([
                                        Tabs::make('FichaWebSecciones')
                                            ->vertical()
                                            ->contained(false)
                                            ->persistTabInQueryString('seccion_web')
                                            ->extraAttributes([
                                                'class' => '!flex-row-reverse items-start gap-6 [&>.fi-sc-tabs-tab.fi-active]:!ms-0 [&>.fi-sc-tabs-tab.fi-active]:!mt-0 [&>.fi-sc-tabs-tab.fi-active]:flex-1 [&>.fi-tabs]:w-64 md:[&>.fi-tabs]:w-72 [&>.fi-tabs]:shrink-0 [&>.fi-tabs]:sticky [&>.fi-tabs]:top-20',
                                            ])
                                            ->tabs([
                                                // 1. PALETA & HERO
                                                Tab::make('1. Identidad & Hero')
                                                    ->icon('heroicon-o-sparkles')
                                                    ->schema([
                                                        Section::make('Identidad Visual, Paleta & Hero')
                                                            ->description('Colores de acento CSS, video de cabecera y logotipos')
                                                            ->schema([
                                                                ColorPicker::make('theme_colors.accent')->label('Color de Acento (--lb-project-accent)')->placeholder('#d9bc70'),
                                                                ColorPicker::make('theme_colors.accent_dark')->label('Acento Oscuro (--lb-project-accent-dark)')->placeholder('#c4a355'),
                                                                ColorPicker::make('theme_colors.accent_light')->label('Acento Claro (--lb-project-accent-light)')->placeholder('#e2ca8d'),

                                                                TextInput::make('theme_colors.gradient')
                                                                    ->label('Gradiente (--lb-project-gradient)')
                                                                    ->placeholder('linear-gradient(135deg, #d9bc70 0%, #b89345 100%)')
                                                                    ->default('linear-gradient(135deg, #d9bc70 0%, #b89345 100%)')
                                                                    ->helperText('Haz clic en el botón de la derecha para abrir el editor visual de gradiente (colores y ángulo).')
                                                                    ->suffixAction(
                                                                        Action::make('openGradientBuilder')
                                                                            ->label('Editar')
                                                                            ->icon('heroicon-m-swatch')
                                                                            ->tooltip('Abrir editor visual de gradiente')
                                                                            ->modalHeading('Configurador de Gradiente CSS')
                                                                            ->modalDescription('Ajusta los colores inicial, final y el ángulo de inclinación para tu gradiente.')
                                                                            ->modalSubmitActionLabel('Aplicar Gradiente')
                                                                            ->modalWidth('lg')
                                                                            ->fillForm(function (Get $get): array {
                                                                                $current = $get('theme_colors.gradient');
                                                                                $deg = 135;
                                                                                $from = '#d9bc70';
                                                                                $to = '#b89345';

                                                                                if ($current && preg_match('/linear-gradient\(\s*(-?\d+)deg\s*,\s*([^,]+?)\s*(?:0%)?\s*,\s*([^,]+?)\s*(?:100%)?\s*\)/i', $current, $matches)) {
                                                                                    $deg = (int) $matches[1];
                                                                                    $from = trim($matches[2]);
                                                                                    $to = trim($matches[3]);
                                                                                }

                                                                                return [
                                                                                    'deg' => $deg,
                                                                                    'from' => $from,
                                                                                    'to' => $to,
                                                                                ];
                                                                            })
                                                                            ->form([
                                                                                Placeholder::make('modal_gradient_preview')
                                                                                    ->label('Vista Previa en Vivo')
                                                                                    ->columnSpanFull()
                                                                                    ->content(function (Get $get): HtmlString {
                                                                                        $deg = $get('deg') ?? 135;
                                                                                        $from = $get('from') ?: '#d9bc70';
                                                                                        $to = $get('to') ?: '#b89345';
                                                                                        $css = "linear-gradient({$deg}deg, {$from} 0%, {$to} 100%)";

                                                                                        return new HtmlString('
                                                                                            <div style="height: 60px; border-radius: 10px; border: 1px solid rgba(255,255,255,0.2); box-shadow: 0 4px 12px rgba(0,0,0,0.15); background: '.$css.';"></div>
                                                                                            <div style="font-family: monospace; font-size: 11px; margin-top: 6px; opacity: .75; text-align: center;">'.$css.'</div>
                                                                                        ');
                                                                                    }),

                                                                                ColorPicker::make('from')
                                                                                    ->label('Color Inicial (0%)')
                                                                                    ->default('#d9bc70')
                                                                                    ->live()
                                                                                    ->required(),

                                                                                ColorPicker::make('to')
                                                                                    ->label('Color Final (100%)')
                                                                                    ->default('#b89345')
                                                                                    ->live()
                                                                                    ->required(),

                                                                                TextInput::make('deg')
                                                                                    ->label('Ángulo (0° - 360°)')
                                                                                    ->numeric()
                                                                                    ->default(135)
                                                                                    ->suffix('deg')
                                                                                    ->minValue(0)
                                                                                    ->maxValue(360)
                                                                                    ->live()
                                                                                    ->required(),
                                                                            ])
                                                                            ->action(function (array $data, Set $set): void {
                                                                                $deg = $data['deg'] ?? 135;
                                                                                $from = $data['from'] ?? '#d9bc70';
                                                                                $to = $data['to'] ?? '#b89345';
                                                                                $set('theme_colors.gradient', "linear-gradient({$deg}deg, {$from} 0%, {$to} 100%)");
                                                                            })
                                                                    ),
                                                                TextInput::make('hero_eyebrow')->label('Eyebrow Hero')->placeholder('Puerto Varas'),
                                                                Textarea::make('hero_title')
                                                                    ->label('Título Hero (SplitTitle)')
                                                                    ->placeholder("VIVE EL LUJO\nEN PUERTO VARAS")
                                                                    ->rows(2)
                                                                    ->helperText('Presiona Enter para saltos de línea (SplitTitle multilínea en web)'),
                                                                TextInput::make('hero_subtitle')->label('Subtítulo Hero')->nullable(),
                                                                Group::make([
                                                                    CuratorPicker::make('hero_video_media_id')
                                                                        ->label('Seleccionar Video Hero desde Curator')
                                                                        ->buttonLabel('Elegir Video Hero')
                                                                        ->acceptedFileTypes(['video/*'])
                                                                        ->live()
                                                                        ->afterStateUpdated(function ($state, Set $set) {
                                                                            $url = ProjectDetail::resolveMediaUrl($state);
                                                                            if ($url) {
                                                                                $set('hero_video_url', $url);
                                                                            }
                                                                        }),
                                                                    TextInput::make('hero_video_url')->label('URL Video Hero (MP4)')->placeholder('https://... o video/inn-new.mp4'),
                                                                ]),
                                                                Group::make([
                                                                    CuratorPicker::make('hero_video_poster_id')
                                                                        ->label('Seleccionar Póster Video Hero desde Curator')
                                                                        ->buttonLabel('Elegir Póster')
                                                                        ->acceptedFileTypes(['image/*'])
                                                                        ->live()
                                                                        ->afterStateUpdated(function ($state, Set $set) {
                                                                            $url = ProjectDetail::resolveMediaUrl($state);
                                                                            if ($url) {
                                                                                $set('hero_video_poster_url', $url);
                                                                            }
                                                                        }),
                                                                    TextInput::make('hero_video_poster_url')->label('URL Directa de Póster Video Hero (Fallback)')->placeholder('images/inn/hero-poster.webp'),
                                                                ]),
                                                                CuratorPicker::make('hero_logo_id')
                                                                    ->label('Logo Header (Curator)')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('hero_logo_url', $url);
                                                                        }
                                                                    }),
                                                                TextInput::make('hero_logo_url')->label('URL Directa de Logo Header (Fallback)')->placeholder('images/inn/Logo_INN_Header.png'),
                                                                CssClassInput::make('custom_classes.hero_section', 'Clase CSS del Hero (opcional)', 'Ej: min-vh-75'),
                                                                CssClassInput::make('custom_classes.hero_image', 'Clase CSS Imagen/Video Hero (opcional)', 'Ej: object-pos-top'),
                                                                Repeater::make('technical_info')
                                                                    ->label('Barra Técnica de Especificaciones (INFO)')
                                                                    ->schema([
                                                                        TextInput::make('id')->label('ID')->required(),
                                                                        TextInput::make('label')->label('Etiqueta')->required(),
                                                                        TextInput::make('value')->label('Valor (HTML soportado)')->required(),
                                                                    ])
                                                                    ->columns(3)
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),
                                                                Toggle::make('announcement.enabled')->label('Activar Aviso Emergente')->default(false)->columnSpan(2),
                                                                TextInput::make('announcement.title')->label('Título del Aviso')->placeholder('Horario Especial'),
                                                                RichEditor::make('announcement.message')->label('Mensaje del Aviso')->columnSpan(2),
                                                                Repeater::make('schedule')
                                                                    ->label('Líneas de Horario de Atención')
                                                                    ->simple(TextInput::make('item')->label('Horario'))
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),
                                                                Textarea::make('custom_css')
                                                                    ->label('CSS Personalizado del Proyecto')
                                                                    ->placeholder(".lb-inn-hero {\n    /* Estilos exclusivos para este proyecto */\n}")
                                                                    ->rows(6)
                                                                    ->helperText('Código CSS que se inyectará única y exclusivamente en la ficha web de este proyecto.')
                                                                    ->columnSpanFull(),
                                                                Textarea::make('custom_js')
                                                                    ->label('JavaScript Personalizado del Proyecto')
                                                                    ->placeholder("// Código JS exclusivo para este proyecto\nconsole.log('Proyecto custom JS cargado');")
                                                                    ->rows(6)
                                                                    ->helperText('Código JavaScript que se ejecutará única y exclusivamente en la ficha web de este proyecto.')
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(2),
                                                    ]),

                                                // 2. SECCIÓN PROYECTO & VIDEOS INTERMEDIOS
                                                Tab::make('2. Proyecto & Videos')
                                                    ->icon('heroicon-o-film')
                                                    ->schema([
                                                        Section::make('Sección Proyecto & Videos Intermedios')
                                                            ->description('Textos editoriales del proyecto, oferta destacada, carrusel de fotos y banners de video')
                                                            ->schema([
                                                                TextInput::make('project_eyebrow')->label('Eyebrow Sección')->default('Proyecto'),
                                                                Textarea::make('project_title')
                                                                    ->label('Título Sección')
                                                                    ->placeholder("LOS MEJORES DEPARTAMENTOS\nDE PUERTO VARAS")
                                                                    ->rows(2)
                                                                    ->helperText('Presiona Enter para saltos de línea'),
                                                                CuratorPicker::make('project_bg_image_id')
                                                                    ->label('Fondo Ilustración SVG/PNG - Sección Proyecto (Curator)')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('project_bg_image_url', $url);
                                                                        }
                                                                    }),
                                                                TextInput::make('project_bg_image_url')
                                                                    ->label('URL Fondo Ilustración - Sección Proyecto (Fallback)')
                                                                    ->placeholder('images/inn/bg-montain.svg'),
                                                                CssClassInput::make('custom_classes.project_section', 'Clase CSS Sección Proyecto (opcional)', 'Ej: py-5'),
                                                                CssClassInput::make('custom_classes.project_image', 'Clase CSS Imagen Proyecto (opcional)', 'Ej: object-pos-top'),
                                                                TextInput::make('project_highlight_offer')->label('Oferta Destacada (HTML)')->placeholder('paga el pie en <b>60</b> cuotas'),
                                                                RichEditor::make('project_description')->label('Descripción Editorial (HTML)')->columnSpanFull(),
                                                                ...self::carouselSpacingFields('project'),
                                                                Repeater::make('project_slides')
                                                                    ->label('Slides del Carrusel de Proyecto')
                                                                    ->schema([
                                                                        CuratorPicker::make('media_id')
                                                                            ->label('Seleccionar Imagen desde Curator')
                                                                            ->buttonLabel('Elegir Imagen')

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('img', $url);
                                                                                }
                                                                            }),
                                                                        TextInput::make('img')
                                                                            ->label('Ruta o URL de Imagen (Fallback)')
                                                                            ->placeholder('images/inn/proyecto/Proyecto_01_Acceso.jpg')
                                                                            ->helperText('Opcional si seleccionas desde Curator. Puedes ingresar una URL directa.')
                                                                            ->nullable(),
                                                                        TextInput::make('alt')->label('Texto Alternativo')->required()->placeholder('Acceso')->columnSpanFull(),
                                                                    ])
                                                                    ->columns(2)
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),
                                                                Section::make('Banner de Video Intermedio (Posterior a Proyecto)')
                                                                    ->description('Banner con video de fondo y texto sobrepuesto que se sitúa tras la sección de Proyecto (antes de Equipamiento)')
                                                                    ->collapsible()
                                                                    ->schema([
                                                                        TextInput::make('proyecto_video.eyebrow')
                                                                            ->label('Eyebrow / Badge Superior')
                                                                            ->placeholder('ej: Experiencia INN')
                                                                            ->nullable(),
                                                                        TextInput::make('proyecto_video.title')
                                                                            ->label('Título')
                                                                            ->placeholder('ej: Vistas Insospechadas')
                                                                            ->nullable(),
                                                                        TextInput::make('proyecto_video.text')
                                                                            ->label('Texto / Frase Principal sobre Video')
                                                                            ->placeholder('ej: Un estilo de vida único frente al lago y los volcanes')
                                                                            ->nullable()
                                                                            ->columnSpanFull(),
                                                                        TextInput::make('proyecto_video.video_url')
                                                                            ->label('Ruta o URL del Video (MP4)')
                                                                            ->placeholder('video/video_reconfortante_a.mp4')
                                                                            ->helperText('Opcional si seleccionas un video desde Curator. Puedes ingresar una URL directa.')
                                                                            ->nullable(),
                                                                        CuratorPicker::make('proyecto_video.video_media_id')
                                                                            ->label('Seleccionar Video desde Curator')
                                                                            ->buttonLabel('Elegir Video')
                                                                            ->acceptedFileTypes(['video/*'])

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('proyecto_video.video_url', $url);
                                                                                }
                                                                            }),
                                                                    ])
                                                                    ->columns(2)
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(2),
                                                    ]),

                                                // 3. EQUIPAMIENTO Y MODAL DE ESPACIOS
                                                Tab::make('3. Equipamiento')
                                                    ->icon('heroicon-o-home-modern')
                                                    ->schema([
                                                        Section::make('Sección Equipamiento / Departamentos')
                                                            ->description('Marcas aliadas, terminaciones, slides y galerías del modal Ver Detalles')
                                                            ->schema([
                                                                TextInput::make('equipment_eyebrow')->label('Eyebrow')->default('Equipamiento'),
                                                                Textarea::make('equipment_title')
                                                                    ->label('Título')
                                                                    ->placeholder("SOFISTICACIÓN\nEN CADA DETALLE")
                                                                    ->rows(2)
                                                                    ->helperText('Presiona Enter para saltos de línea'),
                                                                CuratorPicker::make('equipment_bg_image_id')
                                                                    ->label('Fondo Ilustración SVG/PNG - Sección Equipamiento (Curator)')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('equipment_bg_image_url', $url);
                                                                        }
                                                                    }),
                                                                TextInput::make('equipment_bg_image_url')->label('URL Fondo Ilustración - Sección Equipamiento (Fallback)')->placeholder('images/inn/Perspectiva.svg'),
                                                                CssClassInput::make('custom_classes.equipment_section', 'Clase CSS Sección Equipamiento (opcional)', 'Ej: py-5'),
                                                                CssClassInput::make('custom_classes.equipment_image', 'Clase CSS Imagen Equipamiento (opcional)', 'Ej: object-pos-top'),
                                                                RichEditor::make('equipment_description')->label('Descripción de Equipamiento')->columnSpanFull(),
                                                                Repeater::make('equipment_brands')
                                                                    ->label('Logos de Marcas Aliadas')
                                                                    ->schema([
                                                                        CuratorPicker::make('media_id')
                                                                            ->label('Seleccionar Logo desde Curator')
                                                                            ->buttonLabel('Elegir Logo')

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('src', $url);
                                                                                }
                                                                            }),
                                                                        TextInput::make('src')
                                                                            ->label('Ruta / URL del Logo (Fallback)')
                                                                            ->placeholder('images/logos/franke.png')
                                                                            ->helperText('Opcional si seleccionas desde Curator.')
                                                                            ->nullable(),
                                                                        TextInput::make('alt')->label('Nombre de la Marca')->required()->placeholder('Franke')->columnSpanFull(),
                                                                    ])
                                                                    ->columns(2)
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),
                                                                ...self::carouselSpacingFields('equipment'),
                                                                Repeater::make('equipment_slides')
                                                                    ->label('Slides de Equipamiento Principal')
                                                                    ->schema([
                                                                        CuratorPicker::make('media_id')
                                                                            ->label('Seleccionar Imagen desde Curator')
                                                                            ->buttonLabel('Elegir Imagen')

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('img', $url);
                                                                                }
                                                                            }),
                                                                        TextInput::make('img')
                                                                            ->label('Ruta / URL Imagen (Fallback)')
                                                                            ->placeholder('images/inn/equipamiento/Equipamiento_Principal_Cocina.jpg')
                                                                            ->helperText('Opcional si seleccionas desde Curator.')
                                                                            ->nullable(),
                                                                        TextInput::make('alt')->label('Etiqueta')->required()->placeholder('Cocina')->columnSpanFull(),
                                                                    ])
                                                                    ->columns(2)
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),
                                                                Repeater::make('equipment_spaces_modal')
                                                                    ->label('Galerías del Modal "Ver Detalles" (Por Ambiente)')
                                                                    ->schema([
                                                                        TextInput::make('label')->label('Nombre del Ambiente (ej: Cocina, Baños)')->required(),
                                                                        Repeater::make('images')
                                                                            ->label('Imágenes del Ambiente')
                                                                            ->schema([
                                                                                CuratorPicker::make('media_id')
                                                                                    ->label('Seleccionar Imagen desde Curator')
                                                                                    ->buttonLabel('Elegir Imagen')

                                                                                    ->live()
                                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                                        if ($url) {
                                                                                            $set('img', $url);
                                                                                        }
                                                                                    }),
                                                                                TextInput::make('img')
                                                                                    ->label('URL Imagen Grande (Fallback)')
                                                                                    ->helperText('Opcional si seleccionas desde Curator.')
                                                                                    ->nullable(),
                                                                                CuratorPicker::make('thumb_media_id')
                                                                                    ->label('Seleccionar Miniatura desde Curator')
                                                                                    ->buttonLabel('Elegir Miniatura')
                                                                                    ->live()
                                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                                        if ($url) {
                                                                                            $set('thumb', $url);
                                                                                        }
                                                                                    }),
                                                                                TextInput::make('thumb')->label('Miniatura (Opcional)')->nullable(),
                                                                                TextInput::make('alt')->label('Descripción / Título')->required()->columnSpanFull(),
                                                                            ])
                                                                            ->columns(2)
                                                                            ->defaultItems(0),
                                                                    ])
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),

                                                                Section::make('Banner de Video Intermedio (Posterior a Equipamiento)')
                                                                    ->description('Banner con video de fondo y texto sobrepuesto que se sitúa tras la sección de Equipamiento (antes de Recorridos 360)')
                                                                    ->collapsible()
                                                                    ->schema([
                                                                        TextInput::make('equipamiento_video.eyebrow')
                                                                            ->label('Eyebrow / Badge Superior')
                                                                            ->placeholder('ej: Calidad & Confort')
                                                                            ->nullable(),
                                                                        TextInput::make('equipamiento_video.title')
                                                                            ->label('Título')
                                                                            ->placeholder('ej: Descubre todo lo que INN tiene para ofrecer')
                                                                            ->nullable(),
                                                                        TextInput::make('equipamiento_video.text')
                                                                            ->label('Texto / Frase Principal sobre Video')
                                                                            ->placeholder('ej: Descubre todo lo que INN tiene para ofrecer')
                                                                            ->nullable()
                                                                            ->columnSpanFull(),
                                                                        TextInput::make('equipamiento_video.video_url')
                                                                            ->label('Ruta o URL del Video (MP4)')
                                                                            ->placeholder('video/exterior.mp4')
                                                                            ->helperText('Opcional si seleccionas un video desde Curator. Puedes ingresar una URL directa.')
                                                                            ->nullable(),
                                                                        CuratorPicker::make('equipamiento_video.video_media_id')
                                                                            ->label('Seleccionar Video desde Curator')
                                                                            ->buttonLabel('Elegir Video')
                                                                            ->acceptedFileTypes(['video/*'])

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('equipamiento_video.video_url', $url);
                                                                                }
                                                                            }),
                                                                    ])
                                                                    ->columns(2)
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(2),
                                                    ]),

                                                // 4. RECORRIDOS 360 & MASTERPLAN
                                                Tab::make('4. Recorridos 360')
                                                    ->icon('heroicon-o-viewfinder-circle')
                                                    ->schema([
                                                        Section::make('Recorridos 360, Masterplan & Folleto')
                                                            ->description('Configura múltiples secciones de recorridos (Masterplan, Pilotos 360, Vistas) y sus interiores o subvistas asociadas.')
                                                            ->schema([
                                                                TextInput::make('virtual_tours_eyebrow')
                                                                    ->label('Eyebrow Sección')
                                                                    ->placeholder('Recorridos Virtuales')
                                                                    ->default('Recorridos Virtuales'),

                                                                TextInput::make('virtual_tours_title')
                                                                    ->label('Título Sección (SplitTitle)')
                                                                    ->placeholder('Descubre el Proyecto'),

                                                                TextInput::make('brochure_pdf_url')
                                                                    ->label('URL Folleto / Brochure PDF')
                                                                    ->placeholder('https://... o /storage/...')
                                                                    ->helperText('Opcional si seleccionas un archivo desde Curator. Puedes ingresar una URL directa.')
                                                                    ->nullable()
                                                                    ->columnSpan(1),

                                                                CuratorPicker::make('brochure_media_id')
                                                                    ->label('Seleccionar Folleto / PDF desde Curator')
                                                                    ->buttonLabel('Elegir Archivo')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('brochure_pdf_url', $url);
                                                                        }
                                                                    })
                                                                    ->columnSpan(1),

                                                                Repeater::make('virtual_tours_config')
                                                                    ->label('Secciones / Tours 360 del Proyecto')
                                                                    ->itemLabel(fn (array $state): ?string => filled($state['label'] ?? null)
                                                                        ? ($state['label'].(filled($state['title'] ?? null) ? " — {$state['title']}" : ''))
                                                                        : 'Nueva Sección de Recorrido')
                                                                    ->collapsible()
                                                                    ->schema([
                                                                        TextInput::make('label')
                                                                            ->label('Nombre de la Pestaña / Botón')
                                                                            ->placeholder('ej: Masterplan, Piloto 360, Vista 360')
                                                                            ->required(),

                                                                        TextInput::make('title')
                                                                            ->label('Título Descriptivo')
                                                                            ->placeholder('ej: Conoce tu próximo departamento')
                                                                            ->nullable(),

                                                                        TextInput::make('src')
                                                                            ->label('Ruta de Imagen o URL 360 / Iframe')
                                                                            ->placeholder('https://my.matterport.com/... o images/... o /storage/...')
                                                                            ->helperText('Opcional si seleccionas un archivo desde Curator. Ingresa una URL para iframes (Matterport/La Nube 360).')
                                                                            ->nullable(),

                                                                        CuratorPicker::make('media_id')
                                                                            ->label('Seleccionar Imagen / Archivo desde Curator')
                                                                            ->buttonLabel('Elegir Archivo')

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('src', $url);
                                                                                }
                                                                            }),

                                                                        Repeater::make('interiores')
                                                                            ->label('Interiores / Subvistas de esta Sección')
                                                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                                                            ->collapsible()
                                                                            ->schema([
                                                                                TextInput::make('title')
                                                                                    ->label('Nombre del Interior / Subvista')
                                                                                    ->placeholder('ej: Living Comedor 360, Piso 1, Terraza')
                                                                                    ->required()
                                                                                    ->columnSpanFull(),

                                                                                TextInput::make('src')
                                                                                    ->label('Ruta de Imagen o URL 360 (Iframe / Matterport)')
                                                                                    ->placeholder('images/... o https://my.matterport.com/... o /storage/...')
                                                                                    ->helperText('Opcional si seleccionas desde Curator. Ingresa una URL para iframes externos.')
                                                                                    ->nullable(),

                                                                                CuratorPicker::make('media_id')
                                                                                    ->label('Seleccionar Imagen / Archivo desde Curator')
                                                                                    ->buttonLabel('Elegir Archivo')

                                                                                    ->live()
                                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                                        if ($url) {
                                                                                            $set('src', $url);
                                                                                        }
                                                                                    }),
                                                                            ])
                                                                            ->columns(2)
                                                                            ->defaultItems(0)
                                                                            ->reorderable()
                                                                            ->columnSpanFull()
                                                                            ->helperText('Si esta sección tiene múltiples ambientes o niveles, agrégalos aquí. Se mostrarán como botones de sub-navegación dentro de esta sección.'),
                                                                    ])
                                                                    ->columns(2)
                                                                    ->defaultItems(0)
                                                                    ->reorderable()
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(2),
                                                    ]),

                                                // 5. ESPACIOS COMUNES (AMENIDADES)
                                                Tab::make('5. Espacios Comunes')
                                                    ->icon('heroicon-o-building-storefront')
                                                    ->schema([
                                                        Section::make('Espacios Comunes (Amenidades)')
                                                            ->description('Carrusel de espacios comunes con íconos animados y fotografías')
                                                            ->schema([
                                                                TextInput::make('espacios_eyebrow')->label('Eyebrow')->default('Espacios'),
                                                                Textarea::make('espacios_title')
                                                                    ->label('Título')
                                                                    ->placeholder("ESPACIOS DE\nOTRO NIVEL")
                                                                    ->rows(2)
                                                                    ->helperText('Presiona Enter para saltos de línea'),
                                                                CuratorPicker::make('espacios_bg_image_id')
                                                                    ->label('Fondo Ilustración SVG/PNG - Sección Espacios Comunes (Curator)')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('espacios_bg_image_url', $url);
                                                                        }
                                                                    }),
                                                                TextInput::make('espacios_bg_image_url')->label('URL Fondo Ilustración - Sección Espacios Comunes (Fallback)')->placeholder('images/inn/Climbing.svg'),
                                                                CssClassInput::make('custom_classes.espacios_section', 'Clase CSS Sección Espacios (opcional)', 'Ej: py-5'),
                                                                CssClassInput::make('custom_classes.espacios_image', 'Clase CSS Imagen Espacios (opcional)', 'Ej: object-pos-top'),
                                                                RichEditor::make('espacios_description')->label('Descripción de Espacios Comunes')->columnSpanFull(),
                                                                ...self::carouselSpacingFields('espacios'),
                                                                Repeater::make('espacios_items')
                                                                    ->label('Lista de Espacios Comunes / Amenidades')
                                                                    ->schema([
                                                                        TextInput::make('id')->label('ID Único (ej: hall, gourmet, piscina)')->required(),
                                                                        TextInput::make('label')->label('Nombre con salto (ej: Sala gourmet con<br />quincho)')->required(),
                                                                        Select::make('icon_key')
                                                                            ->label('Ícono')
                                                                            ->options([
                                                                                'bell' => 'Conserjería / Acceso (Bell)',
                                                                                'concierge-bell' => 'Conserjería / Timbre (Concierge Bell)',
                                                                                'table' => 'Atrio / Mesa (Table)',
                                                                                'chef-hat' => 'Quincho / Gourmet (Chef Hat)',
                                                                                'dumbbell' => 'Training Zone / Gimnasio (Dumbbell)',
                                                                                'hot-tub' => 'Rooftop / Jacuzzi (Hot Tub)',
                                                                                'waves-ladder' => 'Piscina Climatizada (Waves Ladder)',
                                                                                'kayak' => 'Bodega Náutica (Kayak)',
                                                                                'flame-kindling' => 'Fogón / Brasero (Flame Kindling)',
                                                                                'heater' => 'Calefacción / Climatización (Heater)',
                                                                                'shopping-cart' => 'E-Commerce / Carrito (Shopping Cart)',
                                                                                'waves-vertical' => 'Ondas Verticales (Waves Vertical)',
                                                                                'cinema' => 'Cine / Sala Multimedia (Cinema)',
                                                                                'flame' => 'Fuego / Chimenea (Flame)',
                                                                                'building' => 'Edificio / Cowork (Building)',
                                                                                'leaf' => 'Áreas Verdes / Parque (Leaf)',
                                                                                'utensils' => 'Comedor / Parrilla (Utensils)',
                                                                                'coffee' => 'Cafetería / Coffee Lounge (Coffee)',
                                                                                'droplets' => 'Aguas / Spa / Duchas (Droplets)',
                                                                                'bike' => 'Bicicletero / Ciclovía (Bike)',
                                                                                'fuel' => 'Electrolinera / Carga EV (Fuel)',
                                                                                'sofa' => 'Lounge / Sala de Estar (Sofa)',
                                                                                'fishing-hook' => 'Pesca / Embarcadero (Fishing Hook)',
                                                                                'microwave' => 'Kitchenette / Microondas (Microwave)',
                                                                                'plant-pot' => 'Huerto / Macetero / Jardín (Plant Pot)',
                                                                                'groceries' => 'Minimarket / Almacén (Groceries)',
                                                                                'warehouse-waves' => 'Bodega Náutica / Muelle (Warehouse Waves)',
                                                                            ])
                                                                            ->searchable()
                                                                            ->default('bell')
                                                                            ->required(),
                                                                        CuratorPicker::make('media_id')
                                                                            ->label('Seleccionar Foto desde Curator')
                                                                            ->buttonLabel('Elegir Foto')

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('img', $url);
                                                                                    $set('link', $url);
                                                                                }
                                                                            }),
                                                                        TextInput::make('img')
                                                                            ->label('Ruta / URL Imagen (Fallback)')
                                                                            ->placeholder('images/inn/eecc/EECC_01.jpg')
                                                                            ->helperText('Opcional si seleccionas desde Curator.')
                                                                            ->nullable(),
                                                                        TextInput::make('link')->label('URL Imagen Ampliable (Fancybox)')->nullable(),
                                                                        TextInput::make('alt')->label('Texto Alternativo')->required(),
                                                                    ])
                                                                    ->columns(3)
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),

                                                                Section::make('Banner de Video Intermedio (Posterior a Espacios Comunes)')
                                                                    ->description('Banner con video de fondo y texto sobrepuesto que se sitúa tras la sección de Espacios Comunes (antes del Mapa)')
                                                                    ->collapsible()
                                                                    ->schema([
                                                                        TextInput::make('espacios_video.eyebrow')
                                                                            ->label('Eyebrow / Badge Superior')
                                                                            ->placeholder('ej: Naturaleza & Confort')
                                                                            ->nullable(),
                                                                        TextInput::make('espacios_video.title')
                                                                            ->label('Título')
                                                                            ->placeholder('ej: Región de Los Lagos')
                                                                            ->nullable(),
                                                                        TextInput::make('espacios_video.text')
                                                                            ->label('Texto / Frase Principal sobre Video')
                                                                            ->placeholder('ej: Despierta tu espíritu aventurero en la Región de Los Lagos')
                                                                            ->nullable()
                                                                            ->columnSpanFull(),
                                                                        TextInput::make('espacios_video.video_url')
                                                                            ->label('Ruta o URL del Video (MP4)')
                                                                            ->placeholder('video/lipsum.mp4')
                                                                            ->helperText('Opcional si seleccionas un video desde Curator. Puedes ingresar una URL directa.')
                                                                            ->nullable(),
                                                                        CuratorPicker::make('espacios_video.video_media_id')
                                                                            ->label('Seleccionar Video desde Curator')
                                                                            ->buttonLabel('Elegir Video')
                                                                            ->acceptedFileTypes(['video/*'])

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('espacios_video.video_url', $url);
                                                                                }
                                                                            }),
                                                                    ])
                                                                    ->columns(2)
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(2),
                                                    ]),

                                                // 6. MAPA INTERACTIVO Y POIS
                                                Tab::make('6. Ubicación & Mapa')
                                                    ->icon('heroicon-o-map-pin')
                                                    ->schema([
                                                        Section::make('Ubicación & Mapa Interactivo')
                                                            ->description('Mapa gráfico con pin del proyecto y puntos de interés sincronizados')
                                                            ->schema([
                                                                TextInput::make('map_eyebrow')->label('Eyebrow')->default('Ubicación'),
                                                                ColorPicker::make('map_bg_color')
                                                                    ->label('Color de Fondo de la Sección Mapa')
                                                                    ->helperText('Opcional. Si no se especifica, tomará el color de acento claro de Identidad Visual.')
                                                                    ->nullable(),
                                                                Textarea::make('map_title')
                                                                    ->label('Título Mapa')
                                                                    ->placeholder("Entorno\nINNigualable")
                                                                    ->rows(2)
                                                                    ->helperText('Presiona Enter para saltos de línea'),
                                                                CuratorPicker::make('map_logo_id')
                                                                    ->label('Logo Decorativo (Curator)')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('map_logo_url', $url);
                                                                        }
                                                                    }),
                                                                TextInput::make('map_logo_url')->label('URL Logo Decorativo (Fallback)')->placeholder('images/inn/E_titulo.png'),
                                                                TextInput::make('map_btn_text')->label('Texto del Botón')->default('Experiencias'),
                                                                LucideIconOptions::select('map_btn_icon', 'Ícono del Botón (opcional)'),
                                                                TextInput::make('map_address')->label('Dirección Visible')->placeholder('Vicente Pérez Rosales 991, Puerto Varas'),
                                                                CuratorPicker::make('entorno_map_image_id')
                                                                    ->label('Imagen del Mapa (Curator)')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('entorno_map_image_url', $url);
                                                                        }
                                                                    }),
                                                                TextInput::make('map_pin_x')->label('Coordenada X del Proyecto (%)')->numeric()->default(33.3),
                                                                TextInput::make('map_pin_y')->label('Coordenada Y del Proyecto (%)')->numeric()->default(72.4),
                                                                CssClassInput::make('custom_classes.map_section', 'Clase CSS Sección Mapa (opcional)', 'Ej: py-5'),
                                                                CssClassInput::make('custom_classes.map_image', 'Clase CSS Imagen Mapa (opcional)', 'Ej: object-fit-contain'),
                                                                CuratorPicker::make('map_pin_logo_id')
                                                                    ->label('Logo del Pin de Proyecto (Curator)')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('map_pin_logo_url', $url);
                                                                        }
                                                                    }),
                                                                TextInput::make('map_pin_logo_url')->label('URL Logo del Pin de Proyecto (Fallback)')->placeholder('images/inn/pin_logo.png'),
                                                                CuratorPicker::make('map_pin_image_id')
                                                                    ->label('Foto del Proyecto en Carrusel de POIs (Curator)')
                                                                    ->helperText('Foto del proyecto que se mostrará como primera tarjeta en el carrusel de Ubicación.')
                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('map_pin_image_url', $url);
                                                                        }
                                                                    }),
                                                                TextInput::make('map_pin_image_url')
                                                                    ->label('URL Foto del Proyecto en Carrusel de POIs (Fallback)')
                                                                    ->placeholder('images/inn/Fachada_Principal_AI.jpg')
                                                                    ->helperText('Ruta relativa o URL directa de la foto del proyecto.'),
                                                                TextInput::make('map_pin_name')
                                                                    ->label('Nombre del Punto Principal (Proyecto)')
                                                                    ->placeholder('Edificio INN')
                                                                    ->helperText('Opcional. Si queda vacío, se usará el nombre del proyecto.')
                                                                    ->nullable(),
                                                                RichEditor::make('map_description')->label('Descripción de Ubicación & Entorno')->columnSpanFull(),
                                                                Repeater::make('map_pois')
                                                                    ->label('Puntos de Interés Interactivos (POIs)')
                                                                    ->schema([
                                                                        TextInput::make('name')->label('Nombre')->required(),
                                                                        TextInput::make('label')->label('Etiqueta en Mapa')->nullable(),
                                                                        TextInput::make('category')->label('Categoría')->placeholder('Gastronomía, Supermercado, etc.')->required(),
                                                                        TextInput::make('distance')->label('Distancia')->placeholder('1.2 km')->nullable(),
                                                                        TextInput::make('time')->label('Tiempo Caminando')->placeholder('12 minutos')->required(),
                                                                        TextInput::make('x')->label('Posición X (%)')->numeric()->required(),
                                                                        TextInput::make('y')->label('Posición Y (%)')->numeric()->required(),
                                                                        Select::make('direction')
                                                                            ->label('Dirección Pin')
                                                                            ->options([
                                                                                'right' => 'Derecha',
                                                                                'left' => 'Izquierda',
                                                                                'down' => 'Abajo',
                                                                                'top' => 'Arriba',
                                                                            ])
                                                                            ->default('right'),
                                                                        CuratorPicker::make('media_id')
                                                                            ->label('Seleccionar Foto desde Curator')
                                                                            ->buttonLabel('Elegir Foto')

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('img', $url);
                                                                                }
                                                                            }),
                                                                        TextInput::make('img')
                                                                            ->label('Ruta / URL Foto (Fallback)')
                                                                            ->placeholder('images/inn/ubicacion/Mesa_Tropera_AI.jpg')
                                                                            ->helperText('Opcional si seleccionas desde Curator.')
                                                                            ->nullable(),
                                                                    ])
                                                                    ->columns(3)
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(2),
                                                    ]),

                                                // 7. MODAL PANORAMAS / EXPERIENCIAS (Ligado al botón Experiencias del Mapa)
                                                Tab::make('7. Panoramas')
                                                    ->icon('heroicon-o-photo')
                                                    ->schema([
                                                        Section::make('Modal Panoramas / Experiencias del Sur')
                                                            ->description('Categorías y tarjetas de turismo, gastronomía y paseos en la zona (activadas desde el botón del Mapa)')
                                                            ->schema([
                                                                TextInput::make('panoramas_eyebrow')
                                                                    ->label('Eyebrow / Etiqueta (al lado de Ubicación)')
                                                                    ->placeholder('Experiencias')
                                                                    ->maxLength(150),

                                                                TextInput::make('panoramas_title')
                                                                    ->label('Título del Modal')
                                                                    ->placeholder('UNA EXPERIENCIA <span>COTIDIANA</span>')
                                                                    ->helperText('Permite etiquetas HTML como <span>Texto</span>')
                                                                    ->maxLength(255),

                                                                Textarea::make('panoramas_description')
                                                                    ->label('Descripción del Modal')
                                                                    ->placeholder('Desde {proyecto}, descubre paisajes, sabores y escapadas que hacen de cada día una experiencia inolvidable.')
                                                                    ->rows(2)
                                                                    ->columnSpanFull(),

                                                                CuratorPicker::make('panoramas_bg_image_id')
                                                                    ->label('Imagen de Fondo del Modal (Curator)')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('panoramas_bg_image_url', $url);
                                                                        }
                                                                    }),

                                                                TextInput::make('panoramas_bg_image_url')
                                                                    ->label('URL directa de Imagen de Fondo (Fallback)')
                                                                    ->placeholder('images/inn/panoramas/bg-forest.jpg'),
                                                                CssClassInput::make('custom_classes.panoramas_section', 'Clase CSS Sección Experiencias (opcional)', 'Ej: py-5'),
                                                                CssClassInput::make('custom_classes.panoramas_image', 'Clase CSS Imagen Experiencias (opcional)', 'Ej: object-pos-top'),

                                                                Repeater::make('panoramas_categories')
                                                                    ->label('Categorías de Panoramas')
                                                                    ->schema([
                                                                        TextInput::make('id')->label('ID de Categoría (ej: ruta-del-lago)')->required(),
                                                                        TextInput::make('name')->label('Nombre de Categoría')->required(),
                                                                        TextInput::make('tabLabel')->label('Etiqueta Pestaña')->required(),
                                                                        Repeater::make('slides')
                                                                            ->label('Tarjetas de Panoramas')
                                                                            ->schema([
                                                                                TextInput::make('id')->label('ID')->required(),
                                                                                TextInput::make('title')->label('Título del Destino')->required(),
                                                                                TextInput::make('distance')->label('Distancia (Opcional)')->placeholder('40 km')->nullable(),
                                                                                Textarea::make('description')
                                                                                    ->label('Descripción (Opcional)')
                                                                                    ->placeholder('Breve descripción o detalle del destino...')
                                                                                    ->rows(2)
                                                                                    ->nullable()
                                                                                    ->columnSpanFull(),
                                                                                CuratorPicker::make('media_id')
                                                                                    ->label('Seleccionar Foto desde Curator')
                                                                                    ->buttonLabel('Elegir Foto')

                                                                                    ->live()
                                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                                        if ($url) {
                                                                                            $set('image', $url);
                                                                                        }
                                                                                    }),
                                                                                TextInput::make('image')
                                                                                    ->label('Ruta / URL Foto (Fallback)')
                                                                                    ->placeholder('images/inn/panoramas/Ensenada_04_IA.jpg')
                                                                                    ->helperText('Opcional si seleccionas desde Curator.')
                                                                                    ->nullable(),
                                                                            ])
                                                                            ->columns(2)
                                                                            ->defaultItems(0),
                                                                    ])
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(2),
                                                    ]),

                                                // 8. INTERIORISMO
                                                Tab::make('8. Interiorismo')
                                                    ->icon('heroicon-o-paint-brush')
                                                    ->schema([
                                                        Section::make('Interiorismo & Diseñadores')
                                                            ->description('Equipo de diseño de interiores, iluminación y propuestas de autor')
                                                            ->schema([
                                                                TextInput::make('interiorismo_eyebrow')->label('Eyebrow')->default('Interiorismo'),
                                                                Textarea::make('interiorismo_title')
                                                                    ->label('Título')
                                                                    ->placeholder('MAESTRÍA EN CADA DETALLE')
                                                                    ->rows(2)
                                                                    ->helperText('Presiona Enter para saltos de línea'),
                                                                CuratorPicker::make('interiorismo_bg_image_id')
                                                                    ->label('Fondo Ilustración SVG/PNG - Sección Interiorismo (Curator)')

                                                                    ->live()
                                                                    ->afterStateUpdated(function ($state, Set $set) {
                                                                        $url = ProjectDetail::resolveMediaUrl($state);
                                                                        if ($url) {
                                                                            $set('interiorismo_bg_image_url', $url);
                                                                        }
                                                                    }),
                                                                TextInput::make('interiorismo_bg_image_url')->label('URL Fondo Ilustración - Sección Interiorismo (Fallback)')->placeholder('images/inn/Interiorismo.svg'),
                                                                CssClassInput::make('custom_classes.interiorismo_section', 'Clase CSS Sección Interiorismo (opcional)', 'Ej: py-5'),
                                                                CssClassInput::make('custom_classes.interiorismo_image', 'Clase CSS Imagen Interiorismo (opcional)', 'Ej: object-pos-top'),
                                                                RichEditor::make('interiorismo_description')->label('Descripción de Interiorismo')->columnSpanFull(),
                                                                Select::make('interiorismo_name_position')
                                                                    ->label('Ubicación de Nombre y Cargo de Diseñadores')
                                                                    ->options([
                                                                        'overlay' => 'Sobre la imagen (superpuesto)',
                                                                        'above' => 'Encima de la foto (arriba de la tarjeta)',
                                                                    ])
                                                                    ->default('overlay')
                                                                    ->helperText('Define si el nombre y cargo se muestran superpuestos dentro de la foto o arriba de la tarjeta.')
                                                                    ->required(),
                                                                Repeater::make('designers')
                                                                    ->label('Lista de Diseñadores / Interioristas')
                                                                    ->schema([
                                                                        TextInput::make('name')->label('Nombre y Cargo (HTML: Sofía<br/><small>Interiorista</small>)')->required(),
                                                                        CuratorPicker::make('media_id')
                                                                            ->label('Seleccionar Foto desde Curator')
                                                                            ->buttonLabel('Elegir Foto')

                                                                            ->live()
                                                                            ->afterStateUpdated(function ($state, Set $set) {
                                                                                $url = ProjectDetail::resolveMediaUrl($state);
                                                                                if ($url) {
                                                                                    $set('image', $url);
                                                                                }
                                                                            }),
                                                                        TextInput::make('image')
                                                                            ->label('Ruta / URL Foto (Fallback)')
                                                                            ->placeholder('images/inn/Foto_Iturralde.jpg')
                                                                            ->helperText('Opcional si seleccionas desde Curator.')
                                                                            ->nullable(),
                                                                        ColorPicker::make('color')->label('Color de Acento')->default('#d9bc70'),
                                                                        TextInput::make('alt')->label('Texto Alternativo')->nullable(),
                                                                        Textarea::make('text')->label('Biografía o Enfoque de Diseño')->rows(3)->nullable()->columnSpanFull(),
                                                                    ])
                                                                    ->columns(2)
                                                                    ->defaultItems(0)
                                                                    ->columnSpanFull(),
                                                            ])
                                                            ->columns(2),
                                                    ]),

                                                // 9. SALA DE VENTAS & CONTACTO
                                                Tab::make('9. Contacto & Ventas')
                                                    ->icon('heroicon-o-phone')
                                                    ->schema([
                                                        Section::make('Sala de Ventas & Contacto')
                                                            ->description('Encabezados, horarios de atención, mapa Waze y contacto')
                                                            ->schema([
                                                                TextInput::make('contact_eyebrow')->label('Eyebrow')->default('Contacto'),
                                                                Textarea::make('contact_title')
                                                                    ->label('Título')
                                                                    ->default('Conversemos')
                                                                    ->rows(2)
                                                                    ->helperText('Presiona Enter para saltos de línea'),
                                                                TextInput::make('contact_waze_url')->label('URL Embed de Waze (Iframe)')->placeholder('https://embed.waze.com/...'),
                                                                RichEditor::make('contact_subtitle')->label('Texto de Dirección y Horarios')->columnSpanFull(),
                                                            ])
                                                            ->columns(2),
                                                    ]),
                                            ]),
                                    ]),
                            ]),

                        Tab::make('Galería de Imágenes')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Section::make('Galería de Imágenes del Proyecto (Cotizador)')
                                    ->description('Selecciona o sube múltiples imágenes para el cotizador y la galería interactiva en el frontend React. Puedes reordenarlas arrastrándolas.')
                                    ->schema([
                                        CuratorPicker::make('gallery_image_ids')
                                            ->label('Imágenes de la Galería')
                                            ->buttonLabel('Seleccionar Imágenes')
                                            ->multiple()

                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Recursos de Marketing')
                            ->icon('heroicon-o-folder-arrow-down')
                            ->schema([
                                Section::make('Recursos de Marketing del Proyecto')
                                    ->description('Sube documentos, brochures, renders, fichas técnicas o videos promocionales para mostrar en el portal de brokers y la web.')
                                    ->schema([
                                        Repeater::make('recursos')
                                            ->label('Lista de Recursos')
                                            ->schema([
                                                FileUpload::make('file')
                                                    ->label('Archivo / Documento')
                                                    ->disk('public')
                                                    ->directory('proyectos/recursos')
                                                    ->maxSize(51200)
                                                    ->live()
                                                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                                        if ($state && blank($get('name'))) {
                                                            if (is_object($state) && method_exists($state, 'getClientOriginalName')) {
                                                                $set('name', pathinfo($state->getClientOriginalName(), PATHINFO_FILENAME));
                                                            } elseif (is_string($state)) {
                                                                $set('name', pathinfo($state, PATHINFO_FILENAME));
                                                            }
                                                        }
                                                    })
                                                    ->required(),

                                                TextInput::make('name')
                                                    ->label('Nombre del Recurso')
                                                    ->helperText('Se autorellena al subir el archivo, editable manualmente')
                                                    ->required(),

                                                Select::make('type')
                                                    ->label('Tipo de Recurso')
                                                    ->options([
                                                        'PDF' => 'Documento PDF (Brochure, Ficha, Planos)',
                                                        'ZIP' => 'Archivo Comprimido ZIP (Renders, Fotos)',
                                                        'MP4' => 'Video MP4',
                                                        'IMG' => 'Imagen JPG / PNG',
                                                        'XLS' => 'Planilla Excel / Lista de Precios',
                                                        'OTRO' => 'Otro',
                                                    ])
                                                    ->default('PDF')
                                                    ->required(),

                                                Toggle::make('is_visible')
                                                    ->label('Visible en Portal')
                                                    ->default(true),

                                                TextInput::make('descripcion')
                                                    ->label('Descripción (opcional)')
                                                    ->placeholder('Ej: Brochure oficial actualizado con terminaciones')
                                                    ->nullable()
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(2)
                                            ->collapsible()
                                            ->cloneable()
                                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                            ->defaultItems(0)
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
