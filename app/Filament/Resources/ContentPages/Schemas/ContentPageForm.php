<?php

namespace App\Filament\Resources\ContentPages\Schemas;

use App\Support\CssClassInput;
use App\Support\CuratorCurationSelect;
use App\Support\LucideIconOptions;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Filament\Actions\Action;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\TextColor;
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
use Illuminate\Support\HtmlString;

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
                                            ->label('Imagen Hero Desktop (Curator)')
                                            ->live(),

                                        CuratorCurationSelect::make('hero_image_curation', 'hero_image_id', 'Curación Hero Desktop'),

                                        TextInput::make('hero_image_url')
                                            ->label('URL directa Imagen Hero Desktop (Fallback)')
                                            ->nullable(),

                                        CuratorPicker::make('hero_mobile_image_id')
                                            ->label('Imagen Hero Mobile (Curator)')
                                            ->live(),

                                        CuratorCurationSelect::make('hero_mobile_image_curation', 'hero_mobile_image_id', 'Curación Hero Mobile'),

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

                                        Placeholder::make('contacto_info_notice')
                                            ->label('Origen de datos de Contacto')
                                            ->content('La dirección, ciudad/comuna, email, teléfono/WhatsApp y horarios de esta sección se editan de forma global en Configuración del Sitio → Contacto (se comparten con el Footer). Aquí solo editas el título de la sección y, opcionalmente, la URL embed del mapa en "Media y Mapa".')
                                            ->visible(fn (Get $get): bool => $get('section_key') === 'contacto'),

                                        Section::make('Textos y Contenido')
                                            ->compact()
                                            ->headerActions([
                                                Action::make('shortcodes_info')
                                                    ->label('Shortcodes')
                                                    ->icon('heroicon-o-information-circle')
                                                    ->color('gray')
                                                    ->modalHeading('Shortcodes Disponibles')
                                                    ->modalSubmitAction(false)
                                                    ->modalCancelActionLabel('Cerrar')
                                                    ->modalContent(fn (): HtmlString => new HtmlString(self::shortcodesHelpHtml())),
                                            ])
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

                                                self::configureRichEditor(
                                                    RichEditor::make('content')
                                                        ->label('Contenido de la Sección (WYSIWYG)')
                                                        ->helperText('Admite shortcodes (ej: [tabs], [proyectos], [ejecutivos], [btns-cta], [btn], [whatsapp], [contacto], [video], [mapa], [alerta]). Todos aceptan class="...". Ver botón (i) Shortcodes arriba.')
                                                        ->columnSpanFull()
                                                ),
                                            ])
                                            ->columns(2),

                                        Section::make('Botones (CTA)')
                                            ->compact()
                                            ->collapsible()
                                            ->schema([
                                                Grid::make(2)
                                                    ->schema([
                                                        TextInput::make('data.cta_text')
                                                            ->label('Texto del Botón (CTA)')
                                                            ->nullable(),

                                                        TextInput::make('data.cta_href')
                                                            ->label('Enlace del Botón (CTA)')
                                                            ->placeholder('#formulario')
                                                            ->nullable(),

                                                        LucideIconOptions::select('data.cta_icon', 'Ícono (opcional)'),

                                                        Select::make('data.cta_variant')
                                                            ->label('Estilo del Botón (opcional)')
                                                            ->options(self::buttonVariantOptions())
                                                            ->placeholder('Por defecto')
                                                            ->searchable()
                                                            ->nullable(),
                                                    ]),

                                                Grid::make(2)
                                                    ->schema([
                                                        TextInput::make('data.secondary_cta_text')
                                                            ->label('Texto del Botón Secundario (opcional)')
                                                            ->nullable(),

                                                        TextInput::make('data.secondary_cta_href')
                                                            ->label('Enlace Secundario (opcional)')
                                                            ->placeholder('#proyectos-invest')
                                                            ->nullable(),

                                                        LucideIconOptions::select('data.secondary_cta_icon', 'Ícono Secundario (opcional)'),

                                                        Select::make('data.secondary_cta_variant')
                                                            ->label('Estilo Secundario (opcional)')
                                                            ->options(self::buttonVariantOptions())
                                                            ->placeholder('Por defecto')
                                                            ->searchable()
                                                            ->nullable(),
                                                    ]),
                                            ]),

                                        Section::make('Media y Mapa')
                                            ->compact()
                                            ->collapsible()
                                            ->collapsed()
                                            ->schema([
                                                CuratorPicker::make('data.image_id')
                                                    ->label('Imagen Desktop / Principal (Curator)')
                                                    ->live()
                                                    ->nullable(),

                                                CuratorCurationSelect::make('data.image_curation', 'data.image_id', 'Curación Imagen Desktop'),

                                                CuratorPicker::make('data.mobile_image_id')
                                                    ->label('Imagen Mobile (Curator)')
                                                    ->live()
                                                    ->nullable(),

                                                CuratorCurationSelect::make('data.mobile_image_curation', 'data.mobile_image_id', 'Curación Imagen Mobile'),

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
                                                self::configureRichEditor(
                                                    RichEditor::make('description')
                                                        ->label('Descripción / Texto (WYSIWYG)')
                                                        ->nullable()
                                                        ->columnSpanFull()
                                                ),
                                                TextInput::make('footnote')
                                                    ->label('Nota al pie / Subtexto')
                                                    ->nullable()
                                                    ->columnSpanFull(),
                                                CuratorPicker::make('image_id')
                                                    ->label('Imagen Desktop / Principal (Curator)')
                                                    ->live()
                                                    ->nullable(),
                                                CuratorCurationSelect::make('image_curation', 'image_id', 'Curación Imagen Desktop'),
                                                CuratorPicker::make('mobile_image_id')
                                                    ->label('Imagen Mobile (Curator)')
                                                    ->live()
                                                    ->nullable(),
                                                CuratorCurationSelect::make('mobile_image_curation', 'mobile_image_id', 'Curación Imagen Mobile'),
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
                                    ->headerActions([
                                        Action::make('global_classes_info')
                                            ->label('Clases globales')
                                            ->icon('heroicon-o-information-circle')
                                            ->color('gray')
                                            ->modalHeading('Clases CSS Globales Disponibles')
                                            ->modalSubmitAction(false)
                                            ->modalCancelActionLabel('Cerrar')
                                            ->modalContent(fn (): HtmlString => new HtmlString(self::globalClassesHelpHtml())),
                                    ])
                                    ->schema([
                                        CodeEditor::make('custom_css')
                                            ->label('CSS Personalizado')
                                            ->language(Language::Css)
                                            ->helperText('CSS puro (sin etiquetas <style>). Auto-indentación y resaltado incluidos.')
                                            ->rule(fn (): \Closure => self::cssValidationRule())
                                            ->nullable(),

                                        CodeEditor::make('custom_css_mobile')
                                            ->label('CSS Personalizado Mobile')
                                            ->language(Language::Css)
                                            ->helperText('CSS puro solo para mobile (max-width: 767.98px, sin etiquetas <style>).')
                                            ->rule(fn (): \Closure => self::cssValidationRule())
                                            ->nullable(),

                                        CodeEditor::make('custom_js')
                                            ->label('JavaScript Personalizado')
                                            ->language(Language::JavaScript)
                                            ->helperText('JavaScript puro (sin etiquetas <script>).')
                                            ->nullable(),
                                    ]),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    /**
     * @return array<string, string>
     */
    protected static function buttonVariantOptions(): array
    {
        return [
            'danger' => 'Danger (Rojo)',
            'primary' => 'Primary',
            'secondary' => 'Secondary (Gris)',
            'dark' => 'Dark (Oscuro)',
            'light' => 'Light (Claro)',
            'success' => 'Success (Verde)',
            'warning' => 'Warning (Amarillo)',
            'info' => 'Info (Celeste)',
            'link' => 'Link (Solo texto)',
            'outline-danger' => 'Outline Danger',
            'outline-primary' => 'Outline Primary',
            'outline-secondary' => 'Outline Secondary',
            'outline-dark' => 'Outline Dark',
            'outline-light' => 'Outline Light',
            'outline-success' => 'Outline Success',
            'outline-warning' => 'Outline Warning',
            'outline-info' => 'Outline Info',
        ];
    }

    protected static function configureRichEditor(RichEditor $editor): RichEditor
    {
        return $editor
            ->toolbarButtons([
                ['bold', 'italic', 'underline', 'strike', 'textColor', 'highlight', 'clearFormatting'],
                ['h2', 'h3', 'lead', 'small', 'alignStart', 'alignCenter', 'alignEnd', 'alignJustify'],
                ['blockquote', 'bulletList', 'orderedList', 'horizontalRule'],
                ['link', 'table', 'attachFiles'],
                ['undo', 'redo'],
            ])
            ->textColors([
                'lb-red' => TextColor::make('Rojo Leben', '#d44040'),
                'lb-red-light' => TextColor::make('Rojo Claro', '#e05a4e'),
                'lb-red-dark' => TextColor::make('Rojo Oscuro', '#c22222'),
                'lb-green' => TextColor::make('Verde Leben', '#1b5e4a'),
                'lb-green-dark' => TextColor::make('Verde Oscuro', '#38473c'),
                'lb-green-soft' => TextColor::make('Verde Suave', '#a7d4c4'),
                'lb-bronze' => TextColor::make('Bronce', '#9e6e43'),
                'lb-cream' => TextColor::make('Crema', '#f5f2ed'),
                'lb-white' => TextColor::make('Blanco', '#ffffff'),
                'lb-dark' => TextColor::make('Oscuro', '#1a1a1a'),
                'lb-body' => TextColor::make('Texto Base', '#333333'),
                'lb-gray-warm' => TextColor::make('Gris Cálido', '#6b6964'),
                'lb-gray-500' => TextColor::make('Gris', '#6c757d'),
                'lb-gray-400' => TextColor::make('Gris Claro', '#adb5bd'),
            ])
            ->customTextColors()
            ->fileAttachmentsDisk('public')
            ->fileAttachmentsDirectory('cms/content')
            ->fileAttachmentsVisibility('public');
    }

    protected static function cssValidationRule(): \Closure
    {
        return static function (string $attribute, mixed $value, \Closure $fail): void {
            if (! is_string($value) || trim($value) === '') {
                return;
            }

            if (preg_match('/<\s*\/?\s*style\b/i', $value)) {
                $fail('No incluyas etiquetas <style>; escribe solo reglas CSS puras.');

                return;
            }

            // Strip comments and quoted strings before checking brace/paren balance
            $cleaned = preg_replace('/\/\*.*?\*\//s', '', $value) ?? $value;
            $cleaned = preg_replace('/"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'/', '', $cleaned) ?? $cleaned;

            $braces = 0;
            $parens = 0;
            $len = strlen($cleaned);
            for ($i = 0; $i < $len; $i++) {
                $ch = $cleaned[$i];
                if ($ch === '{') {
                    $braces++;
                } elseif ($ch === '}') {
                    $braces--;
                    if ($braces < 0) {
                        $fail('Error de sintaxis CSS: llave de cierre "}" sin apertura.');

                        return;
                    }
                } elseif ($ch === '(') {
                    $parens++;
                } elseif ($ch === ')') {
                    $parens--;
                    if ($parens < 0) {
                        $fail('Error de sintaxis CSS: paréntesis de cierre ")" sin apertura.');

                        return;
                    }
                }
            }

            if ($braces !== 0) {
                $fail('Error de sintaxis CSS: faltan cerrar '.$braces.' llave(s) "}".');
            } elseif ($parens !== 0) {
                $fail('Error de sintaxis CSS: faltan cerrar '.$parens.' paréntesis ")".');
            }
        };
    }

    protected static function shortcodesHelpHtml(): string
    {
        $iconList = implode(', ', array_map(
            static fn (string $k): string => '<code>'.e($k).'</code>',
            array_keys(LucideIconOptions::options())
        ));

        return <<<HTML
<div class="space-y-3 text-sm">
    <p class="text-gray-500 dark:text-gray-400">Todos los shortcodes aceptan <code>class="..."</code> (clases Bootstrap 5 o CSS personalizado).</p>
    <ul class="list-disc pl-5 space-y-2">
        <li><code>[ejecutivos tipo="invest" cols="1|2|3" no="34,30" class=""]</code> — Ejecutivos por tipo de proyecto, o solo IDs con <code>[ejecutivos si="34,30"]</code> (alias: <code>[ejecutivos_invest]</code>).</li>
        <li><code>[btns-cta align="left|center|right" class=""]</code> — Inserta los botones CTA de la sección aquí sin duplicarlos en su posición original (alias: <code>[btns_cta]</code>).</li>
        <li><code>[btn texto="Ver más" url="#contacto" icon="mail" estilo="danger|outline-light|outline-dark|secondary" target="_blank" class=""]</code> — Botón adicional con ícono (alias <code>icono</code>).</li>
        <li><code>[whatsapp texto="Escríbenos" mensaje="Hola..." numero="569..." class=""]</code> — Botón WhatsApp (si omites <code>numero</code> usa el global de Configuración del Sitio).</li>
        <li><code>[contacto campos="telefono,email,direccion,horario" class=""]</code> — Datos de contacto globales sincronizados desde Configuración del Sitio.</li>
        <li><code>[proyectos tipo="invest" zona="santiago|sur" comuna="Providencia,Puerto Varas" cols="1|2|3" limit="3" si="12,15" no="10" filtro="false|true" class=""]</code> — Grilla de proyectos desde la API (<code>filtro="true"</code> muestra barra de filtros por comuna, tipología y etapa; default <code>false</code>).</li>
        <li><code>[tabs estilo="tabs|pills|underline" align="left|center|right" icon="map-pin" class=""][tab titulo="Santiago" icon="building-2"]...[/tab][/tabs]</code> — Tabs Bootstrap 5.3 (admite otros shortcodes dentro de cada <code>[tab]</code>; <code>icon</code> en <code>[tabs]</code> sirve como ícono por defecto).</li>
        <li><code>[video url="https://youtu.be/..." ratio="16x9|4x3|1x1|21x9" class=""]</code> — Embed YouTube, Vimeo o MP4 directo.</li>
        <li><code>[mapa url="https://maps.google.com/... o dirección" ratio="16x9|4x3|1x1|21x9" class=""]</code> — Iframe Google Maps.</li>
        <li><code>[alerta tipo="danger|dark|light|info|warning|success|secondary" class=""]Texto[/alerta]</code> — Caja destacada Bootstrap.</li>
    </ul>
    <div class="pt-2 border-t border-gray-200 dark:border-gray-700">
        <p class="font-semibold mb-1">Íconos disponibles (<code>icon="..."</code>):</p>
        <p class="text-xs leading-relaxed text-gray-600 dark:text-gray-300">{$iconList}</p>
    </div>
</div>
HTML;
    }

    protected static function globalClassesHelpHtml(): string
    {
        return <<<'HTML'
<div class="space-y-4 text-sm">
    <div>
        <p class="font-semibold mb-1">Utilidades propias del proyecto (<code>_utilities.scss</code>)</p>
        <ul class="list-disc pl-5 space-y-1">
            <li><code>.dvh-100</code> / <code>.min-dvh-100</code> — Alto completo dinámico (<code>100dvh</code>).</li>
            <li><code>.lb-split-media</code> — Columna media que sigue el alto del texto en desktop (mín. <code>45dvh</code>) y mantiene proporción <code>100% / auto</code> en mobile.</li>
            <li><code>.lb-item-divider</code> — Separador rojo <code>::after</code> (vertical en desktop, horizontal 70% abajo en mobile).</li>
            <li><code>.max-w-80</code> — <code>max-width: 80%</code>.</li>
            <li><code>.w-md-5</code> … <code>.w-md-100</code> (de 5 en 5) y <code>.w-md-auto</code> — Ancho solo en desktop (<code>md+</code>).</li>
            <li><code>.object-fit-none</code> — Mantiene tamaño natural en <code>img</code> / <code>video</code>.</li>
            <li><code>.cursor-pointer</code>, <code>.min-w-0</code>, <code>.tracking-wider</code>.</li>
        </ul>
    </div>
    <div>
        <p class="font-semibold mb-1">Bootstrap 5.3 útiles</p>
        <ul class="list-disc pl-5 space-y-1">
            <li><strong>Espaciado:</strong> <code>py-5</code>, <code>my-4</code>, <code>px-3</code>, <code>gap-3</code>.</li>
            <li><strong>Colores y fondos:</strong> <code>bg-dark</code>, <code>bg-light</code>, <code>bg-white</code>, <code>text-white</code>, <code>text-danger</code>, <code>text-secondary</code>.</li>
            <li><strong>Imágenes y bordes:</strong> <code>object-fit-cover</code>, <code>object-fit-contain</code>, <code>rounded-4</code>, <code>shadow-sm</code>, <code>opacity-75</code>.</li>
            <li><strong>Contenido WYSIWYG:</strong> <code>.lb-wysiwyg-content</code> (scope para estilizar párrafos/listas del editor).</li>
        </ul>
    </div>
</div>
HTML;
    }
}
