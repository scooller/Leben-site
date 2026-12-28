<?php

namespace App\Filament\Resources\ContentPages\Schemas;

use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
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
                                        TextInput::make('section_key')
                                            ->label('Clave de Sección (key)')
                                            ->required()
                                            ->helperText('El orden de esta lista define el orden en la web. Claves especiales: proyectos_invest, diferenciadores, testimonials, banner_cta, project_of_month, project_content. Para tipo Modal, enlaza desde cualquier botón usando #<clave> (ej: #modal_ejecutivo).'),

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

                                        TextInput::make('title')
                                            ->label('Título de la Sección')
                                            ->nullable(),

                                        TextInput::make('subtitle')
                                            ->label('Subtítulo')
                                            ->helperText('Subtítulo de la sección (en el Hero de Invest se muestra en cursiva debajo del título).')
                                            ->nullable(),

                                        TextInput::make('eyebrow')
                                            ->label('Eyebrow / Badge')
                                            ->nullable(),

                                        Toggle::make('is_active')
                                            ->label('Activa')
                                            ->default(true),

                                        RichEditor::make('content')
                                            ->label('Contenido de la Sección (WYSIWYG)')
                                            ->helperText('Redacta y formatea el contenido visualmente (negritas, cursivas, listas, enlaces).')
                                            ->columnSpanFull(),

                                        TextInput::make('data.cta_text')
                                            ->label('Texto del Botón (CTA)')
                                            ->nullable(),

                                        TextInput::make('data.cta_href')
                                            ->label('Enlace del Botón (CTA)')
                                            ->placeholder('#formulario')
                                            ->nullable(),

                                        TextInput::make('data.secondary_cta_text')
                                            ->label('Texto del Botón / Enlace Secundario (opcional)')
                                            ->nullable(),

                                        TextInput::make('data.secondary_cta_href')
                                            ->label('Enlace Secundario (opcional)')
                                            ->placeholder('#proyectos-invest')
                                            ->nullable(),

                                        CuratorPicker::make('data.image_id')
                                            ->label('Imagen de la Sección (Curator)')
                                            ->nullable(),

                                        CuratorPicker::make('data.video_media_id')
                                            ->label('Video de la Sección (Curator)')
                                            ->acceptedFileTypes(['video/*'])
                                            ->nullable(),

                                        TextInput::make('data.video_url')
                                            ->label('URL directa de Video de la Sección (opcional / Fallback)')
                                            ->placeholder('https://... o /storage/...')
                                            ->nullable(),

                                        Toggle::make('data.video_controls')
                                            ->label('Mostrar controles de video')
                                            ->helperText('Por defecto el video se reproduce en autoplay, loop y sin controles, usando la imagen como poster.')
                                            ->default(false),

                                        TextInput::make('data.map_embed_url')
                                            ->label('URL Embed de Mapa (opcional)')
                                            ->placeholder('https://maps.google.com/maps?...')
                                            ->nullable()
                                            ->columnSpanFull(),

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
                                                TextInput::make('url')
                                                    ->label('Enlace / URL (opcional)')
                                                    ->placeholder('https://... o /proyectos/...')
                                                    ->nullable()
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(2)
                                            ->columnSpanFull(),
                                    ])->columns(2),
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
