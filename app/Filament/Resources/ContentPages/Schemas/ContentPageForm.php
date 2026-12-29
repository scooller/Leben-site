<?php

namespace App\Filament\Resources\ContentPages\Schemas;

use App\Support\CssClassInput;
use App\Support\LucideIconOptions;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ContentPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Tabs::make('PageTabs')
                    ->tabs([
                        Tab::make('General')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make('Identificación de la Página')
                                    ->schema([
                                        TextInput::make('title')
                                            ->label('Título de la Página')
                                            ->required()
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (string $operation, $state, callable $set) {
                                                if ($operation === 'create') {
                                                    $set('slug', \Illuminate\Support\Str::slug($state));
                                                }
                                            }),

                                        TextInput::make('slug')
                                            ->label('Slug / Identificador URL')
                                            ->required()
                                            ->unique(ignoreRecord: true),

                                        TextInput::make('subtitle')
                                            ->label('Subtítulo')
                                            ->helperText('Subtítulo de la sección (en el Hero de Invest se muestra en cursiva debajo del título).')
                                            ->nullable(),

                                        TextInput::make('badge')
                                            ->label('Badge / Etiqueta Superior')
                                            ->nullable(),

                                        Toggle::make('is_published')
                                            ->label('Publicada en Web')
                                            ->default(true),
                                    ])->columns(2),

                                Section::make('Banner Hero')
                                    ->schema([
                                        CuratorPicker::make('hero_image_id')
                                            ->label('Imagen Hero Desktop (Curator)'),

                                        TextInput::make('hero_image_url')
                                            ->label('URL directa Imagen Hero Desktop (Fallback)')
                                            ->nullable(),

                                        CuratorPicker::make('hero_mobile_image_id')
                                            ->label('Imagen Hero Mobile (Curator)'),

                                        TextInput::make('hero_mobile_image_url')
                                            ->label('URL directa Imagen Hero Mobile (Fallback)')
                                            ->nullable(),

                                        CuratorPicker::make('hero_video_media_id')
                                            ->label('Video Hero (Curator)')
                                            ->acceptedFileTypes(['video/*']),

                                        TextInput::make('hero_video_url')
                                            ->label('URL directa Video Hero (Fallback)')
                                            ->nullable(),

                                        CssClassInput::make('hero_section_class', 'Clase CSS del Hero (opcional)', 'Ej: min-vh-75 bg-dark'),

                                        CssClassInput::make('hero_image_class', 'Clase CSS Imagen/Video Hero (opcional)', 'Ej: object-pos-top opacity-75'),
                                    ])->columns(2),
                            ]),

                        Tab::make('Secciones')
                            ->icon('heroicon-o-rectangle-stack')
                            ->schema([
                                Repeater::make('sections')
                                    ->relationship()
                                    ->orderColumn('sort_order')
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => ($state['title'] ?? null) ?: ($state['section_key'] ?? 'Nueva Sección'))
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                TextInput::make('section_key')
                                                    ->label('Clave de Sección (key)')
                                                    ->required()
                                                    ->helperText('El orden define la web. Claves: proyectos_invest, diferenciadores, testimonials, banner_cta, project_of_month, project_content. Modal: #<clave>.'),

                                                Select::make('type')
                                                    ->label('Tipo de Componente')
                                                    ->options([
                                                        'features_list' => 'Lista de Características / Sellos',
                                                        'cards_grid' => 'Grilla de Tarjetas',
                                                        'faq_accordion' => 'Acordeón de Preguntas Frecuentes',
                                                        'banner_cta' => 'Banner de Llamado a la Acción',
                                                        'modal' => 'Modal (activado por enlace #clave)',
                                                        'custom' => 'Contenido Personalizado / Libre',
                                                    ])
                                                    ->default('custom')
                                                    ->live()
                                                    ->required(),

                                                Toggle::make('is_active')
                                                    ->label('Activa')
                                                    ->default(true)
                                                    ->inline(false),
                                            ]),

                                        Select::make('data.modal_size')
                                            ->label('Tamaño del Modal')
                                            ->options([
                                                'sm' => 'Pequeño (sm)',
                                                'md' => 'Mediano (default)',
                                                'lg' => 'Grande (lg)',
                                                'xl' => 'Extra Grande (xl)',
                                                'fullscreen' => 'Pantalla Completa (fullscreen)',
                                                'fullscreen-md-down' => 'Pantalla Completa en Mobile/Tablet',
                                            ])
                                            ->default('lg')
                                            ->visible(fn (Get $get): bool => $get('type') === 'modal'),

                                        CssClassInput::make('data.section_class', 'Clase CSS de la Sección (opcional)', 'Ej: bg-dark text-white py-5'),

                                        Section::make('Textos y Contenido')
                                            ->compact()
                                            ->schema([
                                                TextInput::make('eyebrow')
                                                    ->label('Eyebrow / Badge')
                                                    ->nullable(),

                                                TextInput::make('title')
                                                    ->label('Título de la Sección')
                                                    ->nullable(),

                                                TextInput::make('subtitle')
                                                    ->label('Subtítulo')
                                                    ->helperText('Subtítulo de la sección (en el Hero de Invest se muestra en cursiva debajo del título).')
                                                    ->nullable()
                                                    ->columnSpanFull(),

                                                RichEditor::make('content')
                                                    ->label('Contenido de la Sección (WYSIWYG)')
                                                    ->helperText('Redacta y formatea el contenido visualmente (negritas, cursivas, listas, enlaces).')
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(2),

                                        Section::make('Botones (CTA)')
                                            ->compact()
                                            ->collapsible()
                                            ->schema([
                                                Grid::make(3)
                                                    ->schema([
                                                        TextInput::make('data.cta_text')
                                                            ->label('Texto del Botón (CTA)')
                                                            ->nullable(),

                                                        TextInput::make('data.cta_href')
                                                            ->label('Enlace del Botón (CTA)')
                                                            ->placeholder('#formulario')
                                                            ->nullable(),

                                                        LucideIconOptions::select('data.cta_icon', 'Ícono (opcional)'),
                                                    ]),

                                                Grid::make(3)
                                                    ->schema([
                                                        TextInput::make('data.secondary_cta_text')
                                                            ->label('Texto del Botón Secundario (opcional)')
                                                            ->nullable(),

                                                        TextInput::make('data.secondary_cta_href')
                                                            ->label('Enlace Secundario (opcional)')
                                                            ->placeholder('#proyectos-invest')
                                                            ->nullable(),

                                                        LucideIconOptions::select('data.secondary_cta_icon', 'Ícono Secundario (opcional)'),
                                                    ]),
                                            ]),

                                        Section::make('Media y Mapa')
                                            ->compact()
                                            ->collapsible()
                                            ->collapsed()
                                            ->schema([
                                                CuratorPicker::make('data.image_id')
                                                    ->label('Imagen Desktop / Principal (Curator)')
                                                    ->nullable(),

                                                CuratorPicker::make('data.mobile_image_id')
                                                    ->label('Imagen Mobile (Curator)')
                                                    ->nullable(),

                                                CuratorPicker::make('data.video_media_id')
                                                    ->label('Video de la Sección (Curator)')
                                                    ->acceptedFileTypes(['video/*'])
                                                    ->nullable(),

                                                TextInput::make('data.video_url')
                                                    ->label('URL directa de Video (Fallback)')
                                                    ->placeholder('https://... o /storage/...')
                                                    ->nullable(),

                                                Toggle::make('data.video_controls')
                                                    ->label('Mostrar controles de video')
                                                    ->helperText('Por defecto autoplay, loop y sin controles, usando la imagen como poster.')
                                                    ->default(false)
                                                    ->inline(false),

                                                Select::make('data.banner_width')
                                                    ->label('Ancho del Banner')
                                                    ->options([
                                                        'full' => 'Ancho completo (100% / 100dvh)',
                                                        'container' => 'Ancho del contenido (container / alto automático)',
                                                    ])
                                                    ->default('full')
                                                    ->visible(fn (Get $get): bool => $get('type') === 'banner_cta')
                                                    ->nullable(),

                                                TextInput::make('data.banner_url')
                                                    ->label('URL al hacer clic en Banner (opcional)')
                                                    ->placeholder('https://..., /proyectos/... o #modal')
                                                    ->helperText('Al hacer clic en la imagen o video del banner redirige a esta URL (desactivado si el video muestra controles).')
                                                    ->visible(fn (Get $get): bool => $get('type') === 'banner_cta')
                                                    ->nullable(),

                                                TextInput::make('data.map_embed_url')
                                                    ->label('URL Embed de Mapa (opcional)')
                                                    ->placeholder('https://maps.google.com/maps?...')
                                                    ->nullable()
                                                    ->columnSpanFull(),

                                                CssClassInput::make('data.image_class', 'Clase CSS Imagen/Video (opcional)', 'Ej: object-pos-top rounded-4')
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(2),

                                        Toggle::make('data.items_divider')
                                            ->label('Mostrar separador entre ítems')
                                            ->helperText('Agrega una línea vertical roja (::after) entre los ítems de la sección, estilo #stats de Quiénes Somos.')
                                            ->default(false),

                                        Repeater::make('data.items')
                                            ->label('Ítems de la Sección (tarjetas, bullets, pasos)')
                                            ->collapsible()
                                            ->collapsed()
                                            ->defaultItems(0)
                                            ->itemLabel(fn (array $state): ?string => ($state['title'] ?? null) ?: ($state['eyebrow'] ?? null) ?: ($state['text'] ?? 'Ítem'))
                                            ->schema([
                                                TextInput::make('eyebrow')
                                                    ->label('Eyebrow / Etiqueta')
                                                    ->nullable(),
                                                TextInput::make('title')
                                                    ->label('Título')
                                                    ->nullable(),
                                                RichEditor::make('description')
                                                    ->label('Descripción / Texto (WYSIWYG)')
                                                    ->nullable()
                                                    ->columnSpanFull(),
                                                TextInput::make('footnote')
                                                    ->label('Nota al pie / Subtexto')
                                                    ->nullable()
                                                    ->columnSpanFull(),
                                                CuratorPicker::make('image_id')
                                                    ->label('Imagen Desktop / Principal (Curator)')
                                                    ->nullable(),
                                                CuratorPicker::make('mobile_image_id')
                                                    ->label('Imagen Mobile (Curator)')
                                                    ->nullable(),
                                                CssClassInput::make('image_class', 'Clase CSS de la Imagen (opcional)', 'Ej: object-pos-top rounded-3')
                                                    ->columnSpanFull(),
                                                TextInput::make('url')
                                                    ->label('Enlace / URL (opcional)')
                                                    ->placeholder('https://... o /proyectos/...')
                                                    ->nullable(),
                                                LucideIconOptions::select('icon', 'Ícono del Botón (opcional)'),
                                            ])
                                            ->columns(2),
                                    ]),
                            ]),

                        Tab::make('SEO & Metadatos')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Section::make('Posicionamiento en Buscadores')
                                    ->schema([
                                        TextInput::make('seo_title')
                                            ->label('Título SEO (Meta Title)')
                                            ->nullable(),

                                        Textarea::make('seo_description')
                                            ->label('Descripción SEO (Meta Description)')
                                            ->rows(3)
                                            ->nullable(),

                                        CuratorPicker::make('seo_og_image_id')
                                            ->label('Imagen Social OG (Curator)'),

                                        TextInput::make('seo_og_image_url')
                                            ->label('URL directa de Imagen OG (Fallback)')
                                            ->nullable(),
                                    ]),
                            ]),

                        Tab::make('CSS & JS')
                            ->icon('heroicon-o-code-bracket')
                            ->schema([
                                Section::make('Estilos y Scripts de la Página')
                                    ->description('Se inyectan automáticamente en el frontend solo mientras esta página está activa y se limpian al salir.')
                                    ->schema([
                                        Textarea::make('custom_css')
                                            ->label('CSS Personalizado')
                                            ->rows(10)
                                            ->placeholder('.mi-clase { color: #d1193e; }')
                                            ->helperText('CSS puro (sin etiquetas <style>).')
                                            ->extraInputAttributes(['class' => 'font-mono text-sm'])
                                            ->nullable(),

                                        Textarea::make('custom_css_mobile')
                                            ->label('CSS Personalizado Mobile')
                                            ->rows(10)
                                            ->placeholder('.mi-clase { font-size: 0.9rem; }')
                                            ->helperText('CSS puro solo para mobile (max-width: 767.98px, sin etiquetas <style>).')
                                            ->extraInputAttributes(['class' => 'font-mono text-sm'])
                                            ->nullable(),

                                        Textarea::make('custom_js')
                                            ->label('JavaScript Personalizado')
                                            ->rows(10)
                                            ->placeholder("console.log('Página cargada');")
                                            ->helperText('JavaScript puro (sin etiquetas <script>).')
                                            ->extraInputAttributes(['class' => 'font-mono text-sm'])
                                            ->nullable(),
                                    ]),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }
}
