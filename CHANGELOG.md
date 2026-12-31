# Changelog

Todos los cambios relevantes de este proyecto serán documentados en este archivo.

## [1.41.3] - 2026-12-31

### Fixed
- `resources/css/filament/admin/theme.css`: agregado `min-height: 16rem` en tarjetas de `CuratorPicker` (`.curator-media-picker > ul > li > div.checkered` y `.curator-document-image`) para que videos/documentos igualen la altura `h-64` de imágenes y el dropdown de acciones quepa completo sin cortarse.

## [1.41.2] - 2026-12-31

### Changed
- `AGENTS.md`: agregada directiva obligatoria #11 para hacer commit tras cada cambio propio y preguntar al usuario antes de commitear cambios externos.

## [1.41.1] - 2026-12-31

### Fixed
- `resources/css/filament/admin/theme.css`: evitado el recorte del dropdown de acciones en `CuratorPicker` (modo tarjeta y lista) sobrescribiendo `overflow: visible` en `.curator-media-picker` y preservando `border-radius` en los elementos internos.

## [1.41.0] - 2026-12-30

### Added
- `app/Support/CuratorCurationSelect.php`: helper reutilizable para seleccionar curaciones de Curator (`Select` condicional visible solo si la imagen tiene curaciones) y resolver su URL con fallback a la original.
- `database/migrations/2026_12_30_000001_add_curation_columns_to_pages_and_proyectos_table.php`: columnas `pages.hero_image_curation`, `pages.hero_mobile_image_curation` y `proyectos.project_image_curation`.
- `ContentPageForm.php`, `ProyectoForm.php`, `Page.php`, `PageResource.php`, `Proyecto.php`, `ProjectImageService.php`, `ProyectoController.php`: selector de curación en todas las imágenes de `ContentPages` (hero, secciones e ítems, desktop y mobile) y en `Imagen del Proyecto` de `Proyectos`, resueltas automáticamente en la API.

## [1.40.2] - 2026-12-30

### Fixed
- `app/Http/Controllers/Api/ProyectoController.php`: seleccionado `project_image_id` con eager-loading de `projectImage` y expuesto `project_image_url` en `index()` y `show()` para que el front use "Imagen del Proyecto" con fallback a `salesforce_portada_url`.

## [1.40.1] - 2026-12-30

### Fixed
- `app/Filament/Resources/Brokers/BrokerGalleries/Schemas/BrokerGalleryForm.php`: hidratado el estado de `image_id` en el `Repeater` con el formato array UUID-keyed (`[(string) Str::uuid() => $media->toArray()]`) que espera `CuratorPicker` en Filament/Curator 5 (corrige `TypeError: count(): int given` al usar carga masiva).

## [1.40.0] - 2026-12-30

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: agregados selectores opcionales `data.cta_variant` y `data.secondary_cta_variant` en `Botones (CTA)` con variantes Bootstrap 5.3 (sólidas + outline, vacío = "Por defecto").

## [1.39.0] - 2026-12-30

### Added
- `app/Filament/Resources/Brokers/BrokerGalleries/Schemas/BrokerGalleryForm.php`: agregada acción `Subir varias imágenes` en el header de la sección `Imagenes` para carga masiva (`FileUpload::multiple()` creando registros `CuratorMedia` en disco Curator + `CuratorPicker::multiple()`), agregando todos los ítems al `Repeater` con `sort_order` correlativo, `orderColumn('sort_order')`, `itemLabel` y `collapsed()`.

## [1.38.7] - 2026-12-30

### Changed
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`: habilitada edición del campo `direccion` en proyectos (removido `disabled()` y `dehydrated(false)`).

## [1.38.6] - 2026-12-30

### Changed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: documentado atributo `icon="..."` en `[tabs]`/`[tab]`/`[btn]` y listado dinámico de íconos disponibles (`LucideIconOptions`) en el modal `(i) Shortcodes`.

## [1.38.5] - 2026-12-30

### Changed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: documentado atributo `filtro="false|true"` en `[proyectos]` dentro de `(i) Shortcodes`.

## [1.38.4] - 2026-12-30

### Changed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: documentados shortcode `[tabs]`/`[tab]` y atributos `zona`/`comuna` de `[proyectos]` en `(i) Shortcodes`.

## [1.38.3] - 2026-12-30

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: configurados ambos `RichEditor` (`content` y `description` de ítems) con `horizontalRule`, `textColor` (paleta desde `variables.scss` del front + `customTextColors`), `highlight`, `lead`, `small`, `alignJustify`, `clearFormatting` y `attachFiles` en disco `public` (`cms/content`).

## [1.38.2] - 2026-12-30

### Changed
- `app/Providers/Filament/AdminPanelProvider.php`: inyectados estilos de acordeón vía `PanelsRenderHook::HEAD_END` (sin depender de `npm run build` en servidor) con fondo rojo marca (`--primary-600`/`--primary-500`) y texto/íconos blancos en `.fi-fo-repeater-item-header`, más acento rojo suave en `.fi-section.fi-collapsible > .fi-section-header`.
- `resources/css/filament/admin/theme.css`: removidas reglas duplicadas de acordeón.

## [1.38.1] - 2026-12-30

### Changed
- `resources/css/filament/admin/theme.css`: agregado color distintivo con acento rojo marca (`#eb0029`) y borde izquierdo a `.fi-fo-repeater-item-header` y `.fi-section.fi-collapsible > .fi-section-header` (light + dark mode) para destacar los acordeones en el panel.

## [1.38.0] - 2026-12-30

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: agregado botón `(i) Shortcodes` en `Textos y Contenido` con guía completa de los 9 shortcodes y atributo `class="..."`.

## [1.37.5] - 2026-12-30

### Changed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: documentado shortcode `[btns-cta]` (y `align="left|center|right"`) en el `helperText` del `RichEditor`.

## [1.37.4] - 2026-12-30

### Changed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: documentados atributos `no="34,30"` y `si="34,30"` del shortcode `[ejecutivos]` en el `helperText` del `RichEditor`.

## [1.37.3] - 2026-12-30

### Changed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: documentados shortcodes `[ejecutivos tipo="invest" cols="1|2|3"]` y `[ejecutivos_invest]` en el `helperText` del `RichEditor` de secciones.

## [1.37.2] - 2026-12-29

### Changed
- `app/Filament/Pages/ManageSiteMenus.php`: agregado botón header "Guardar Menús" antes de "Borrar caché API".
- `app/Providers/Filament/AdminPanelProvider.php`: movido el grupo `Configuración` al inicio de `navigationGroups` (justo después de Escritorio).

## [1.37.1] - 2026-12-29

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: aviso informativo condicional en secciones con `section_key === 'contacto'` aclarando que los datos de contacto se editan globalmente en `Configuración del Sitio -> Contacto`.

## [1.37.0] - 2026-12-29

### Added
- `app/Filament/Pages/SiteSettings.php`: agregados campos editables `extra_settings.company_city` ("Ciudad / Comuna") y `extra_settings.company_schedule` ("Horarios de Atención", multilínea) en `Configuración del Sitio -> Contacto`, reflejados automáticamente en Footer y Nosotros vía `/api/v1/site-config`.

## [1.36.1] - 2026-12-29

### Fixed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: envuelta la regla de validación CSS en `fn (): \Closure => self::cssValidationRule()` para que Filament evalúe la closure externa y pase la regla Laravel intacta al validador.

## [1.36.0] - 2026-12-29

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: botón `(i)` "Clases globales" en `Estilos y Scripts de la Página` con modal de referencia rápida (`.dvh-100`, `.lb-split-media`, `.lb-item-divider`, `.w-md-*`, Bootstrap 5.3), migrados `custom_css`, `custom_css_mobile` y `custom_js` a `CodeEditor` nativo de Filament 5 (auto-indentación y resaltado CSS/JS) con validación de sintaxis CSS al guardar (sin `<style>`, llaves y paréntesis balanceados).

## [1.35.0] - 2026-12-29

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: agregado toggle opcional `data.items_divider` ("Mostrar separador entre ítems") en el Repeater de secciones.

## [1.34.1] - 2026-12-29

### Fixed
- `config/livewire.php`: publicado config de Livewire subiendo `payload.max_nesting_depth` de `10` a `25` para evitar `MaxNestingDepthExceededException` al editar `RichEditor` (TipTap JSON) dentro de Repeaters anidados (`sections -> data.items -> description`) en Filament 5.

## [1.34.0] - 2026-12-29

### Changed
- `app/Http/Controllers/Api/PlantController.php`: centralizado el filtro inverso `?entrega=` (resolviendo alias de etapa y overrides por proyecto desde `SiteSetting`) y la etiqueta resuelta con `$proyecto->slug` en `locations()` y `proyectoPayload()`.
- `frontend/src/pages/Home.jsx`, `frontend/src/pages/Match.jsx`, `frontend/src/components/PlantsGrid.jsx`, `frontend/src/components/PlantDetailDialog.jsx`, `frontend/src/contexts/SiteConfigContext.jsx`: consumen directamente las etapas y filtros resueltos por el backend.

### Removed
- `frontend/src/utils/stageAlias.js`: eliminado mapeo frontend de alias de etapas (ahora 100% administrado en el backend).

## [1.33.0] - 2026-12-29

### Added
- `app/Models/SiteSetting.php`, `app/Filament/Pages/SiteSettings.php`: defaults de Sale (`.env.production`) precargados para `project_stage_aliases` (etiqueta visible), `project_stage_key_aliases` (`Textarea` de alias de entrada separados por coma) y `project_stage_overrides` (override de etapa por proyecto), expuestos en `/api/v1/site-config`.
- `frontend/src/utils/stageAlias.js`, `frontend/src/contexts/SiteConfigContext.jsx`: hidratación en runtime desde `/api/v1/site-config` (`setStageAliasConfig`) con fallback a `.env`.

### Changed
- `app/Models/Proyecto.php`, `app/Http/Controllers/Api/ProyectoController.php`, `app/Http/Resources/Api/ProjectDetailResource.php`, `app/Filament/Resources/Proyectos/Tables/ProyectosTable.php`: `normalizeEtapa()` usa los alias de entrada configurados en CMS y `etapaLabel()` soporta overrides por proyecto (`$projectSlug`).

## [1.32.0] - 2026-12-29

### Added
- `app/Filament/Pages/SaleSettings.php`: nueva página Filament dedicada al frontpage Sale (`Evento Sale y Catálogo`, `Banner`, `Colores`, `Tipografía`, `Pasarelas de Pago`) persistiendo sobre el singleton `SiteSetting` con merge seguro en `extra_settings` (0 migraciones DB).
- `app/Filament/Pages/SiteSettings.php`, `app/Models/SiteSetting.php`: nuevo tab `Proyectos` con `Tipos de Proyecto` (`extra_settings.project_types`, precargado con `best`, `broker`, `home`, `icon`, `invest`) y `Alias de Etapas de Proyecto` (`extra_settings.project_stage_aliases`), expuestos en `/api/v1/site-config`.

### Changed
- `app/Filament/Pages/SiteSettings.php`: removidos los tabs/campos exclusivos de Sale; se mantienen generales (`General`, `Proyectos`, `Proyecto y Noticia Destacada`, `Branding`, `SEO` + UTMs, `QR`, `Contacto`, `Redes Sociales`, `Personalización`, `Salesforce`, `Mantenimiento`).
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`, `app/Models/Proyecto.php`, `app/Http/Controllers/Api/ProyectoController.php`, `app/Http/Resources/Api/ProjectDetailResource.php`: selector `tipo` dinámico desde `SiteSetting::projectTypeOptions()` y `etapaLabel()`/`etapaOptions()`/`etapa_label` resolviendo los alias configurados (aplica en tabla admin y API).

## [1.31.0] - 2026-12-29

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: selector condicional `data.banner_width` ("Ancho del Banner": `full` 100%/100dvh por defecto o `container` ancho del contenido con alto automático) visible cuando `type === 'banner_cta'`.

## [1.30.0] - 2026-12-29

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`, `app/Http/Resources/Api/PageResource.php`: agregado `CuratorPicker` para imagen mobile de sección (`data.mobile_image_id`, resuelto batch como `data.mobile_image_url`) y campo condicional `data.banner_url` ("URL al hacer clic en Banner (opcional)") visible cuando `type === 'banner_cta'`.

## [1.29.0] - 2026-12-29

### Added
- `app/Support/CssClassInput.php`: campo `TextInput` reutilizable para clases CSS personalizadas (Bootstrap 5 o CSS Personalizado).
- `database/migrations/2026_12_29_000002_add_custom_classes_to_pages_and_project_details_table.php`: columnas `hero_section_class` y `hero_image_class` en `pages` y columna JSON `custom_classes` en `project_details`.
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`, `app/Models/Page.php`, `app/Http/Resources/Api/PageResource.php`: campos `hero_section_class`, `hero_image_class`, `data.section_class`, `data.image_class` y `data.items[].image_class` expuestos en `/api/v1/pages/{slug}`.
- `app/Filament/Pages/SiteSettings.php`, `app/Models/SiteSetting.php`: clases CSS personalizadas para Hero Home, Hero Contacto y Noticia del Mes en `extra_settings`.
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`, `app/Models/ProjectDetail.php`, `app/Http/Resources/Api/ProjectDetailResource.php`: clases CSS personalizadas (`section_class` / `image_class`) para las 7 secciones editoriales del proyecto (Hero, Proyecto, Equipamiento, Espacios, Mapa, Experiencias, Interiorismo).

## [1.28.0] - 2026-12-29

### Added
- `app/Support/LucideIconOptions.php`: catálogo curado y `Select` buscable reutilizable de 33 íconos Lucide para botones del CMS.
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: selectores opcionales de ícono (`data.cta_icon`, `data.secondary_cta_icon`, `data.items[].icon`) y reordenamiento de columnas en tab `Secciones` mediante grupos compactos (`Grid::make(3)`, `Textos y Contenido`, `Botones (CTA)`, `Media y Mapa`).
- `app/Filament/Pages/SiteSettings.php`, `app/Models/SiteSetting.php`, `app/Http/Resources/Api/PageResource.php`: selector opcional `extra_settings.news_of_month_button_icon` expuesto como `button_icon` en API.
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`, `app/Models/ProjectDetail.php`, `app/Http/Resources/Api/ProjectDetailResource.php`, `database/migrations/2026_12_29_000001_add_map_btn_icon_to_project_details_table.php`: selector opcional `map_btn_icon` expuesto como `map.btn_icon` en API.

## [1.27.1] - 2026-12-28

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: agregado toggle opcional `data.video_controls` ("Mostrar controles de video", desactivado por defecto para reproducción ambiental en autoplay/loop/muted con imagen como poster).

## [1.27.0] - 2026-12-28

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`, `app/Http/Resources/Api/PageResource.php`: agregado `CuratorPicker` para video de sección (`data.video_media_id`, `acceptedFileTypes(['video/*'])`) manteniendo `data.video_url` como URL directa/fallback, con resolución batch en `$mediaMap` hacia `data.video_url` sin N+1.

## [1.26.0] - 2026-12-28

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: selector condicional `data.modal_size` ("Tamaño del Modal": `sm`, `md`, `lg`, `xl`, `fullscreen`, `fullscreen-md-down`) visible cuando `Tipo de Componente` es `modal`.

## [1.25.4] - 2026-12-28

### Changed
- `database/seeders/BrokersPageSeeder.php`: sincronizado con los últimos textos y estructura de `GET /api/v1/pages/brokers` en `dev.ileben.cl` (`hero`, `benefits`, `tiers`, `kam` + ítem KAM, `registration`, `events`, `alliances`).

## [1.25.3] - 2026-12-28

### Changed
- `database/seeders/BrokersPageSeeder.php`: agregado ítem inicial de contacto KAM en `sections[kam].data.items` para edición directa desde Filament.

## [1.25.2] - 2026-12-28

### Changed
- `database/seeders/BrokersPageSeeder.php`: actualizado seeder de la página `brokers` con todas las secciones CMS ordenadas (`hero`, `benefits` con `description` por ítem, `tiers`, `kam`, `registration`, `events`, `alliances`), CTAs primarios/secundarios y `prune_obsolete_sections`.

## [1.25.1] - 2026-12-28

### Changed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: actualizado `helperText` de `section_key` indicando que el orden del Repeater gobierna todas las páginas CMS y documentando la clave `proyectos_invest`.

## [1.25.0] - 2026-12-28

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: agregado tipo de componente `modal` ("Modal (activado por enlace #clave)") en secciones CMS para enlazar desde botones usando `#<section_key>` (ej. `#modal_ejecutivo`).

## [1.24.2] - 2026-12-28

### Fixed
- `database/migrations/2026_12_28_111427_expand_subtitle_column_on_pages_and_page_sections_tables.php`: cambiadas las columnas `pages.subtitle` y `page_sections.subtitle` de `VARCHAR(255)` a `TEXT` nullable para evitar `SQLSTATE[22001]` (error 1406) al guardar subtítulos largos en Filament.

## [1.24.1] - 2026-12-28

### Added
- `app/Filament/Resources/ContentPages/Pages/EditContentPage.php`: agregado botón `Guardar Cambios` con ícono `heroicon-m-document-check` junto a `Borrar caché` en las acciones de cabecera.

## [1.24.0] - 2026-12-28

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`: agregados campos opcionales `data.secondary_cta_text` ("Texto del Botón / Enlace Secundario") y `data.secondary_cta_href` ("Enlace Secundario") en el Repeater de secciones de páginas CMS, más `helperText` en `subtitle` aclarando su uso como línea en cursiva en el Hero de Invest.

### Fixed
- `tests/Feature/Api/ProyectoApiFiltersTest.php`: actualizada proyección de campos por defecto para incluir `slug` y `tipo`.

## [1.23.0] - 2026-12-26

### Added
- `app/Support/ApiCache.php`, `app/Http/Middleware/AppendApiCacheVersionHeader.php`, `app/Console/Commands/ClearApiCacheCommand.php`, `app/Filament/Actions/ClearApiCacheAction.php`:
  - Caché versionado de API con invalidación O(1) (`ApiCache::version()`, `ApiCache::bump()`, `ApiCache::remember()`), header `X-Api-Cache-Version` (expuesto en CORS), endpoint `GET /api/v1/cache-version`, campo `cache_version` en `GET /api/v1/site-config` y comando `php artisan api:clear-cache`.
  - Botón global **Borrar caché** en la barra superior de Filament (`POST /admin/clear-api-cache`) y acción `ClearApiCacheAction` en `SiteSettings`, `ManageSiteMenus`, `ContentPages` y `Proyectos`.
- `README.md`, `frontend/README.md`: documentados sistema `ApiCache`, `X-Api-Cache-Version`, botón/comando de borrado de caché, endpoints CMS públicos y versión `1.23.0`.
- `tests/Feature/Api/ApiCacheInvalidationTest.php`: pruebas de versión, header, auto-invalidación por observers, ruta admin y comando Artisan.

### Changed
- `app/Observers/ContentCacheObserver.php`, `app/Observers/PlantReservationObserver.php`, `app/Observers/PaymentObserver.php`, `app/Providers/AppServiceProvider.php`: invalidación automática al crear/editar/eliminar `Page`, `PageSection`, `Proyecto`, `ProjectDetail`, `ProjectAmenity`, `ProjectPoi`, `ProjectGallery`, `Plant`, `Asesor`, `Menu`, `MenuItem`, `SiteSetting`, modelos `Broker*`, `Media`, `PlantReservation` y `Payment`.
- Acciones masivas (`SyncProjectsAction`, `SyncPlantsAction`, `ResetSalePlantsAction`, `EraseAllPlantsAction`, `EraseAllProjectsAction`, `ProductionSyncService`) y `ManageSiteMenus` invalidan caché mediante `ApiCache::flushAll()` (reemplazando `Cache::tags` inseguro en drivers sin tags).
- `PageController`, `PageResource`, `ProjectDetailController`, `ProjectDetailResource`, `MenuController`, `ProyectoController`, `PlantController`, `AsesorController`, `BrokerController`, `CyberFeedController`:
  - Eliminado bypass fijo de caché en entornos `local`/`dev` (mantiene `?fresh=1`), cacheo de arrays resueltos con `ApiCache::remember()`, `Cache-Control: no-cache, must-revalidate, max-age=0` y eager-loading/batch lookup de `Media` para eliminar N+1 en `ProjectDetailResource` y `PlantController::locationFilters()`.
  - Agregados `slug` y `tipo` a `$defaultFields` en `ProyectoController::index`.
- `frontend/src/lib/api.js`, `frontend/src/services/siteConfig.js`, `frontend/src/pages/Home.jsx`: sincronización con `X-Api-Cache-Version`, soporte `?clear_cache=1`/`window.clearApiCache`, persistencia versionada en `sessionStorage` para `site-config` y espera de `config` antes del primer fetch de `/plantas` para evitar doble llamado y tirón visual.

## [1.22.0] - 2026-12-24

### Changed
- `database/seeders/HomePageSeeder.php`, `database/migrations/2026_12_24_180000_reorder_home_sections_project_content_and_testimonials.php`, `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`:
  - Sección `videos_obras` (y `proyects_content`) renombrada a `project_content` con `title` y `data.cta_text`/`data.cta_href` editables.
  - Agregada sección `testimonials` al home para que sea reordenable; el orden del Repeater `sort_order` define el orden en la web.

## [1.21.2] - 2026-12-24

### Changed
- `database/seeders/HomePageSeeder.php`: alineados los ítems de la sección `diferenciadores` con la clave `title` del Repeater de Filament (`ContentPageForm`).

## [1.21.1] - 2026-12-24

### Changed
- `database/seeders/HomePageSeeder.php`: estandarizado `title` del Home con el titular del hero (`Creando espacios donde lo cotidiano se vuelve extraordinario`) y `subtitle`/`badge` en `null`, alineado con el resto de páginas CMS.

## [1.21.0] - 2026-12-24

### Added
- `database/migrations/2026_12_24_120000_add_hero_video_media_id_to_pages_table.php`, `app/Models/Page.php`, `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`, `app/Http/Resources/Api/PageResource.php`:
  - Agregado `hero_video_media_id` (`CuratorPicker` para `video/*`) en **Banner Hero** de `/admin/content-pages` con fallback a `hero_video_url`, expuesto como `hero.video_url` en `GET /api/v1/pages/{slug}`.

### Fixed
- `app/Http/Controllers/Api/PageController.php`, `app/Observers/ContentCacheObserver.php`:
  - Cambiado `Cache-Control` en `GET /api/v1/pages/{slug}` a `no-store, no-cache, must-revalidate, max-age=0` (antes `public, max-age=300, stale-while-revalidate=600` retenía cambios en navegador/CDN), agregado soporte de bypass en dev/`?fresh=1`, eager-loading de `heroVideoMedia` e invalidación del slug previo al renombrar.

## [1.20.0] - 2026-12-23

### Added
- `database/migrations/2026_12_23_102000_add_hero_mobile_image_to_pages_table.php`, `app/Models/Page.php`, `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`, `app/Http/Controllers/Api/PageController.php`, `app/Http/Resources/Api/PageResource.php`:
  - Agregados `hero_mobile_image_id` (`CuratorPicker`) y `hero_mobile_image_url` en la sección **Banner Hero** de `/admin/content-pages`, expuestos en `GET /api/v1/pages/{slug}` como `hero.mobile_image_url`.

## [1.19.2] - 2026-12-22

### Fixed
- `app/Http/Controllers/Api/BrokerController.php`: en `GET /api/v1/brokers/portal`, filtrar `alliances`, `events` y `galleries` por `broker_id` solo cuando se envía `?broker_id=` explícito (antes filtraba siempre por el primer broker activo por `sort_order`, devolviendo listas vacías).

## [1.19.1] - 2026-12-22

### Added
- `app/Filament/Resources/Proyectos/Tables/ProyectosTable.php`:
  - Habilitado reordenamiento drag & drop (`->reorderable('sort_order')`) en la tabla de Proyectos de Filament para ordenar proyectos libremente (expuesto por `/api/v1/proyectos`).

## [1.19.0] - 2026-12-22

### Added
- `app/Models/SiteSetting.php`, `app/Filament/Pages/SiteSettings.php`:
  - Agregada sección **UTM Tag & Marcajes** en tab **SEO** de `SiteSettings` con paridad completa respecto al plugin `utm-tag-leben` v1.7.1: limpiar URL, dominio de cookie, tipo de almacenamiento (`cookie`/`session`), duración de cookie, parámetros extra, reglas de estandarización (texto y `regex:` con opción case-sensitive), inyección en links/formularios y tabla de **Marcajes y Eventos Personalizados** precargada con los 24 eventos por defecto + botón "Agregar eventos por defecto".
  - Expuesta configuración normalizada en `GET /api/v1/site-config` bajo `seo.utm_tag`, manteniendo intactos los 6 campos UTM por defecto y la sobreescritura de Evento Sale / Salesforce.

## [1.18.2] - 2026-12-21

### Fixed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`:
  - Removida validación HTML5 `->url()` en `hero_image_url` (acepta rutas relativas como `/storage/home/hero-bg.jpg`), corrigiendo el bloqueo silencioso del navegador (`An invalid form control with name='' is not focusable`) al guardar desde el tab **Secciones**.

## [1.18.1] - 2026-12-21

### Fixed
- `app/Providers/AppServiceProvider.php`:
  - Configurado `CuratorPicker::configureUsing()` para heredar `Curator::getMaxSize()` (512 MB) y `acceptedFileTypes()` en vez del límite por defecto de `5000` KB (`CanUploadFiles`), y elevado `livewire.temporary_file_upload.rules` a `max:512000` para permitir subida de videos de 15 MB+.

## [1.18.0] - 2026-12-21

### Added
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`, `app/Http/Resources/Api/PageResource.php`:
  - Agregados `mobile_image_id` (`CuratorPicker`) y `url` opcional en los ítems de secciones (`data.items`) de `/admin/content-pages`, resolviendo `mobile_image_url` por lote en `GET /api/v1/pages/{slug}` para carruseles responsive con enlace interno/externo opcional.

## [1.17.2] - 2026-12-21

### Added
- `app/Filament/Pages/SiteSettings.php`, `app/Models/SiteSetting.php`:
  - Agregado `CuratorPicker` (`extra_settings.news_of_month_video_id`) en tab **Proyecto y Noticia Destacada** con prioridad sobre `news_of_month_video_url` en `/api/v1/site-config`.

## [1.17.1] - 2026-12-21

### Fixed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`, `app/Http/Resources/Api/PageResource.php`:
  - Agregados selectores Curator (`data.image_id` en sección e `image_id` en ítems) con resolución por lote a `image_url` en `GET /api/v1/pages/{slug}` para que imágenes de secciones y pasos vengan desde la API.
  - Normalizado HTML vacío de TipTap (`<p></p>`) a `null` en `PageResource` para evitar pisar textos/subtítulos en el frontend.

## [1.17.0] - 2026-12-21

### Added
- `database/migrations/2026_12_21_114631_add_custom_css_and_js_to_pages_table.php`, `app/Models/Page.php`, `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`, `app/Http/Resources/Api/PageResource.php`:
  - Agregado tab **CSS & JS** en `/admin/content-pages` con campos `custom_css` y `custom_js` (longText nullable), expuestos en `GET /api/v1/pages/{slug}` para inyección por página en el frontend.
- `tests/Feature/Api/V1/InvestPageAndAsesoresApiTest.php`:
  - Agregada prueba para verificar exposición de `custom_css` y `custom_js` en `/api/v1/pages/{slug}`.

## [1.16.2] - 2026-12-21

### Changed
- `AGENTS.md`:
  - Agregada directiva obligatoria #10 **API-First & CMS-First** (todo contenido/imagen/dato editable debe venir desde API/CMS siempre que sea posible y preferir WYSIWYG en Filament).

## [1.16.1] - 2026-12-21

### Changed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`, `database/seeders/InitialPagesSeeder.php`, `tests/Feature/Api/V1/InvestPageAndAsesoresApiTest.php`:
  - Reemplazado `KeyValue` (`data.texts`) por campos editables directos (`RichEditor` WYSIWYG en `content` e ítems de `data.items`, más `data.cta_text` y `data.cta_href`) para simplificar edición en `/admin/content-pages`.

## [1.16.0] - 2026-12-21

### Added
- `app/Http/Controllers/Api/AsesorController.php` y ruta pública `GET /api/v1/asesores`:
  - Lista asesores activos con soporte de filtro `?tipo=invest` vía relación `asesor_proyecto` y `Proyecto.tipo` (JSON array), incluyendo proyectos coincidentes y enlace de redirección WhatsApp.
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`:
  - Agregados campos opcionales `KeyValue` (`data.texts`) y `Repeater` (`data.items`) dentro de cada sección de `/admin/content-pages` para gestionar múltiples textos, CTAs e ítems repetibles por sección.
- `tests/Feature/Api/V1/InvestPageAndAsesoresApiTest.php`:
  - Pruebas de integración para `GET /api/v1/pages/invest` y `GET /api/v1/asesores?tipo=invest`.

### Changed
- `database/seeders/InitialPagesSeeder.php`:
  - Actualizada página `invest` con las 7 secciones del diseño Figma `2448:4` (`hero`, `stats`, `value_prop`, `lead_form`, `advisory`, `smart_banner`, `process`) y limpieza de secciones obsoletas (`benefits`, `faq`).

## [1.15.2] - 2026-12-21

### Fixed
- `app/Http/Controllers/Api/CheckoutController.php`:
  - Rechaza con `422` intentos de checkout cuando el monto calculado en servidor no es positivo (`<= 0`) y bloquea `simulateCheckout()` en producción (`503`).
- `app/Http/Controllers/Api/Concerns/EnrichesPlantPayload.php`:
  - `resolveApiFinalPrice()` retorna `null` en lugar de `0` cuando la planta no tiene `precio_lista`/`precio_base` positivo.
- `tests/Feature/Api/CheckoutPriceValidationTest.php`:
  - Agregadas pruebas de validación de monto positivo en checkout y `precio_final: null` en plantas sin precio.
- `app/Services/Salesforce/SalesforceService.php`, `app/Http/Controllers/SalesforceOAuthController.php`:
  - Restaurados métodos perdidos en merge (`syncOpportunitiesIncrementally`, `syncBrokerCommercialMetricsFromSnapshots`) y persistencia segura de `redirect_to` en sesión OAuth (`salesforce_oauth_redirect_to`).
- `tests/Feature/`:
  - Actualizados tests desactualizados (`ProyectoApiFiltersTest`, `PlantsTableNotificationTitlesTest`, `ProyectoResourceTest`, `SalesforceOpportunitySyncTest`, `SalesforceServiceSoqlRunnerTest`, `SitemapXmlTest`).

## [1.15.1] - 2026-12-16

### Removed
- `database/migrations/2026_12_16_172000_drop_unused_tables.php`:
  - Migración reversible para eliminar tablas huérfanas/obsoletas de la base de datos: `testimonials` (módulo reemplazado por Best Place to Live) y `salesforce_queries_log` (sin modelo ni referencias, reemplazada por `soql_query_runs`).

## [1.15.0] - 2026-12-16

### Removed
- Eliminado el módulo obsoleto de Testimonios (reemplazado en el frontend por el widget Best Place to Live):
  - Recurso Filament `TestimonialResource` (Pages, Schemas, Tables) y `TestimonialsRelationManager` en `ProyectoResource`.
  - Endpoint `GET /api/v1/testimonials`, `TestimonialController`, `TestimonialResource` (API), modelo `Testimonial`, relación `Proyecto::testimonials()`, eager loads en `ProyectoController`/`ProjectDetailController`, campo `testimonials` en `ProjectDetailResource`, observador en `AppServiceProvider`/`ContentCacheObserver`, permiso en `EnsureMarketingPanelAccess`, seeders y tests asociados.
  - La tabla histórica `testimonials` se conserva en BD sin migración destructiva.

## [1.14.1] - 2026-12-16

### Changed
- `app/Filament/Pages/SiteSettings.php`:
  - Separada la sección monolítica "Optimización para Motores de Búsqueda" en 4 secciones colapsables (`SEO General y Metadatos`, `Google Tag Manager y Stape (Server-Side)`, `Open Graph y Redes Sociales`, `Parámetros UTM por Defecto`), manteniendo las mismas claves de configuración.

## [1.14.0] - 2026-12-16

### Added
- `app/Filament/Pages/SiteSettings.php`, `app/Models/SiteSetting.php`:
  - Agregados campos `extra_settings.stape_server_url`, `extra_settings.stape_container_id` y `extra_settings.stape_cookie_keeper` en Configuración del Sitio (sin migración de BD) y expuestos en `SiteSetting::forFrontend()` bajo `seo`.
- `resources/views/partials/gtm-loader.blade.php`:
  - Partial compartido para carga de GTM con soporte para Stape sGTM, Custom Loader y Cookie Keeper (`_sbp` en Safari >= 16.4) con fallback automático a `googletagmanager.com`.

### Changed
- `resources/views/payments/partials/tracking.blade.php`, `resources/views/short-links/redirect.blade.php`, `resources/views/whatsapp-links/redirect.blade.php`:
  - Unificada la carga de GTM usando `partials.gtm-loader`.
- `frontend/src/utils/tagManager.js`, `frontend/src/contexts/SiteConfigContext.jsx`:
  - Actualizado `initializeTagManager()` para soportar Stape sGTM, Custom Loader y Cookie Keeper desde `/api/v1/site-config`.

## [1.13.53] - 2026-12-02

### Added
- `database/migrations/2026_12_02_110000_add_zona_to_proyectos_table.php`:
  - Agregada columna indexada `zona` (`santiago` | `sur`) a tabla `proyectos` con backfill inicial automático basado en la `region` existente.
- `app/Models/Proyecto.php`, `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - Añadido selector editable `Select::make('zona')` (`Santiago` / `Sur de Chile`) en la ficha de Proyecto en Filament (`Proyecto::ZONA_OPTIONS`).
- `app/Http/Controllers/Api/ProyectoController.php`:
  - Expuestos `zona` y `region` en `$defaultFields` y habilitado filtro opcional `?zona=santiago|sur` en `GET /api/v1/proyectos`.

## [1.13.52] - 2026-11-26

### Changed
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - El campo `distance` en las tarjetas de destinos de panoramas pasa a ser opcional (`nullable`), permitiendo dejarlo vacío sin exigir una distancia fija.

### Added
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - Agregados campos editables `panoramas_eyebrow` (etiqueta al lado de Ubicación), `panoramas_title` (título con soporte para HTML, ej: `UNA EXPERIENCIA <span>COTIDIANA</span>`) y `panoramas_description` (descripción) en la pestaña "7. Panoramas", situados arriba de la selección de imagen de fondo del modal.
- `database/migrations/2026_11_26_160000_add_editorial_fields_to_panoramas_in_project_details_table.php`:
  - Migración para añadir `panoramas_eyebrow`, `panoramas_title` y `panoramas_description` a la tabla `project_details`.
- `app/Models/ProjectDetail.php`:
  - Registrados `panoramas_eyebrow`, `panoramas_title` y `panoramas_description` en `$fillable`.
- `app/Http/Resources/Api/ProjectDetailResource.php`:
  - Expuestos `eyebrow`, `title` y `description` dentro del objeto `panoramas` para el consumo del frontend.

## [1.13.51] - 2026-11-26

### Fixed
- `frontend/package.json`:
  - Corregido comando `npm run install:webawesome` a `npx dotenv-cli -- npm install` para inyectar correctamente `WEBAWESOME_NPM_TOKEN` desde `.env` y resolver el error `E401 Unauthorized` al instalar el paquete privado `@web.awesome.me/webawesome-pro`.

### Security
- Actualizado `package-lock.json` vía `npm audit fix`: parcheadas 10 vulnerabilidades (axios 1.21.1, vite 6.4.6, concurrently 9.2.5, shell-quote 1.12.0, nanoid, postcss, source-map-js, immutable, form-data, follow-redirects). Auditoría reporta 0 vulnerabilidades.

## [1.13.50] - 2026-11-25

### Changed
- `app/Filament/Pages/SiteSettings.php`:
  - Separada explícitamente la pestaña en dos bloques independientes:
    1. **Proyecto Destacado del Mes** (`featured_project_*`): selector de proyecto activo de catálogo, etiqueta de mes, imágenes destacada y lateral desde Curator.
    2. **Noticia / Colaboración del Mes** (`news_of_month_*`): toggle de visibilidad, título, título resaltado, reseña/descripción editorial, foto vertical Curator, URL de video y botón CTA.
- `app/Models/SiteSetting.php`:
  - En `forFrontend()`, expuestos `featured_project` (con datos reales del catálogo: id, slug, nombre, comuna, precio más bajo calculado, imágenes y link) y `news_of_month` (con compatibilidad con `project_of_month`).
  - Filtrado de rutas no existentes `/storage/...` en video para delegar el fallback seguro a recursos del frontend.
- `database/seeders/InitialSiteSettingsSeeder.php`:
  - Limpieza de datos por defecto sin rutas `/storage/` rotas, asignando proyecto destacado activo por defecto.

## [1.13.49] - 2026-11-25

### Changed
- `app/Filament/Resources/ContentPages/Schemas/ContentPageForm.php`:
  - Reemplazado control de claves/valores `KeyValue::make('data')` por un editor visual WYSIWYG `RichEditor::make('content')` con soporte para formato enriquecido (negrita, cursiva, listas, encabezados, enlaces).
- `database/migrations/2026_11_25_200000_add_content_to_page_sections_table.php`:
  - Creada columna `content` (`longText`, nullable) en tabla `page_sections` y migrado texto previo existente desde `data`.
- `app/Models/PageSection.php`:
  - Agregado `'content'` a `$fillable`.
- `database/seeders/InitialPagesSeeder.php`:
  - Añadida lógica automática para poblar la columna `content` en formato HTML para el editor WYSIWYG a partir de `description`, `text`, `disclaimer` o `paragraphs`.
- `app/Http/Resources/Api/PageResource.php`:
  - Añadido campo `'content'` a la respuesta de cada sección entregada a los clientes frontend.

## [1.13.48] - 2026-11-25

### Added
- `app/Filament/Pages/SiteSettings.php`:
  - Nueva pestaña **"Proyecto Destacado"** en Configuración del Sitio (Site Settings) con selector dinámico de proyecto (`Proyecto`), toggle de visibilidad en home, títulos con texto resaltado, descripción/reseña editorial, foto destacada (Curator Media / URL directa), video vertical y botones CTA configurables.
- `app/Models/SiteSetting.php`:
  - Expuesto objeto `project_of_month` en método `forFrontend()` consumido por `/api/v1/site-config`.
- `database/seeders/InitialPagesSeeder.php`:
  - Añadida lógica automática para poblar la columna `content` en formato HTML para el editor WYSIWYG a partir de `description`, `text`, `disclaimer` o `paragraphs`.
- `app/Http/Resources/Api/PageResource.php`:
  - Sincronizada automáticamente la sección `project_of_month` de la página de inicio (`pages/home`) con los valores y estado configurados en Site Settings.
- `database/seeders/InitialSiteSettingsSeeder.php`:
  - Poblados valores iniciales de `project_of_month` para asociar Edificio INN y datos de María Gracia.

## [1.13.47] - 2026-11-25

### Changed
- `database/seeders/InitialMenusSeeder.php`:
  - Enriquecido menú `header_dropdown` con soporte completo de items padre e hijos anidados (`children`), proveyendo enlaces planos ('Proyectos', 'Locales comerciales') y agrupaciones completas ('Nosotros', 'Personas') para alimentar el dropdown del navbar 100% desde la API sin recurrir a fallbacks en frontend.

## [1.13.46] - 2026-11-25

### Added
- `database/seeders/InitialPagesSeeder.php`:
  - Datos de `project_of_month` (Proyecto del mes) en sección de página `home` con título, título destacado (`title_highlight`), descripción detallada, fotos y botón CTA.
- `database/seeders/InitialMenusSeeder.php`:
  - Estructuración y sincronización exacta de menús `header_main`, `header_dropdown`, `footer_corporate` y `footer_legal`.
- `routes/api.php`:
  - Movidos endpoints públicos `/api/v1/pages/{slug}` y `/api/v1/menus/{location}` fuera de la restricción de token para consumo directo desde frontend.
- `database/seeders/DatabaseSeeder.php`:
  - Registrados `InitialPagesSeeder::class` e `InitialMenusSeeder::class`.

## [1.13.45] - 2026-11-25

### Added
- `database/seeders/TestimonialSeeder.php`:
  - Seeder de testimonios con creación y vinculación de avatares en `CuratorMedia` (`storage/app/public/testimonials/`).
  - Vinculación con proyecto INN y datos reales (Herman Oettinger, Fernando Cid, John Von Achon).
  - Registrado en `DatabaseSeeder.php`.
- `routes/api.php`:
  - Movido endpoint `/api/v1/testimonials` al grupo público para acceso directo desde el frontend sin requerir token.
- `tests/Feature/TestimonialApiTest.php`:
  - Test automatizado que valida la respuesta de testimonios publicados en `/api/v1/testimonials`.

## [1.13.44] - 2026-11-25

### Added
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - Campo opcional `description` (`Textarea` de 2 filas) en el repeater de tarjetas de panoramas (`slides`), permitiendo a los editores redactar detalles para cada destino/experiencia.
- `database/seeders/InitialInnProjectDetailSeeder.php`:
  - Pobladas descripciones iniciales descriptivas para todos los destinos turísticos del proyecto INN.

## [1.13.43] - 2026-11-25

### Added
- `database/seeders/BrokerSeeder.php`:
  - Seeder de datos reales para brokers: asegura categoría base (`BrokerCategorySeeder`), crea broker institucional (`Círculo Leben`), 20 alianzas comerciales con logos en Curator Media, 4 eventos de comunidad y 4 galerías (2025, 2024, 2023, Nuevas Alianzas) con sus 40 fotos.
  - Integrado a `DatabaseSeeder.php`.
- `app/Http/Controllers/Api/BrokerController.php` & `routes/api.php`:
  - Registradas rutas públicas `/api/v1/brokers`, `/api/v1/brokers/portal`, `/api/v1/brokers/{broker}/alliances`, `/api/v1/brokers/{broker}/events`, `/api/v1/brokers/{broker}/galleries` y `/api/v1/brokers/{broker}/galleries/{gallery}`.
  - Nuevo método `portal()` para retornar de forma agregada el broker principal, alianzas activas, eventos publicados y galerías con items e imágenes para el frontend.
- `tests/Feature/BrokerApiTest.php`:
  - Agregado test automatizado `test_broker_portal_endpoint_returns_aggregated_data()` (3 tests pasando con 23 aserciones).

## [1.13.42] - 2026-11-25

### Fixed
- `public/.htaccess` & `routes/web.php`:
  - Reescritura directa en Apache para servir archivos estáticos `/curator/*` desde `/storage/*` sin levantar PHP ni abrir sesión en MySQL (evita saturación LVE / HTTP 508 por streams de video y archivos estáticos); ruta fallback `/curator/{path}` ahora excluye middlewares de sesión, CSRF y markdown e incluye `Cache-Control: public, max-age=31536000`.
- `app/Providers/Filament/AdminPanelProvider.php` & `app/Filament/Widgets/*`:
  - Deshabilitado polling automático en segundo plano (`databaseNotificationsPolling(null)` y `$pollingInterval = null` en 10 widgets del dashboard) para evitar acumulación de peticiones Livewire en pestañas abiertas.
- `bootstrap/app.php`:
  - Acotado `ini_set('memory_limit', '512M')` exclusivamente a CLI y rutas `/admin` y `/livewire`.

## [1.13.41] - 2026-11-25

### Changed
- `app/Http/Controllers/Api/Concerns/EnrichesPlantPayload.php`:
  - Agregado `resolveFallbackPlantImageUrl()` y parámetros opcionales pre-resueltos (`$defaultAdvisorAvatarUrl`, `$pricePercentageSource`, `$fallbackImageUrl`) en `buildPlantPayload()`, `buildCompactPlantPayload()`, `resolveImageUrl()` y `resolveDetailImageUrl()` para eliminar consultas repetidas a `SiteSetting` por planta.
- `app/Http/Controllers/Api/PlantController.php`:
  - Eager loading de `proyecto.projectImage` y `proyecto.detail:id,project_id,custom_css,custom_js` en `index()`, `show()` y `showByProjectSlugAndUnitName()`.
  - Resolución única por request de `$defaultAdvisorAvatarUrl`, `$fallbackImageUrl` y cache por proyecto (`$projectPayloadMap`) en `index()` para reducir drásticamente consultas SQL N+1.

## [1.13.40] - 2026-11-25

### Added
- `database/migrations/2026_11_25_100000_add_recursos_to_proyectos_table.php`:
  - Agregada columna `recursos` (`json` nullable) en la tabla `proyectos`.
- `app/Models/Proyecto.php`:
  - Agregado `recursos` a `$fillable` y `$casts` (`array`).
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - Agregada pestaña `Recursos de Marketing` con `Repeater::make('recursos')` permitiendo subir archivos (`FileUpload` a `proyectos/recursos`) con autorelleno de nombre original, selector de tipo, toggle de visibilidad (`is_visible`) y descripción opcional.
- `app/Http/Controllers/Api/ProyectoController.php`:
  - Agregado `recursos` a `$allowedFields`.

## [1.13.39] - 2026-11-18

### Changed
- `frontend/src/pages/Home.jsx`:
  - Adaptada resolución de `homeHero` para aceptar múltiples variantes de nombres de póster (`video_poster_url`, `poster_url`, `video_poster`, `poster`, `hero_video_poster_url`).
  - Adaptada resolución de video para aceptar fallback directo `video_url` o `video` además de `video_desktop_url`.
  - Fallback a `config.hero` directo cuando `config.hero.home` no está anidado.
- `app/Models/SiteSetting.php`:
  - Expuestos alias `poster_url` y `poster` en `/api/v1/site-config` en el bloque `hero.home`.
- `app/Http/Resources/Api/ProjectDetailResource.php`:
  - Expuestos alias `poster_url` y `poster` en el bloque `hero` del proyecto.

## [1.13.38] - 2026-11-18

### Added
- `database/migrations/2026_11_18_092500_add_hero_video_poster_and_nullable_poi_distance.php`:
  - Columnas `hero_video_poster_id` (foreign key `curator`) y `hero_video_poster_url` en tabla `project_details`.
  - Columna `distance` en `project_pois` modificada a `nullable`.
- `app/Models/ProjectDetail.php`:
  - Atributos `hero_video_poster_id` y `hero_video_poster_url` en `$fillable`.
  - Relación `heroVideoPosterMedia()` y accessor `resolved_hero_video_poster_url`.
  - Resolución automática en `saving` hook para `hero_video_poster_id` y para `thumb_media_id` en `equipment_spaces_modal`.
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - Sección Hero: campos `hero_video_poster_id` (CuratorPicker) y `hero_video_poster_url` (fallback) agrupados lado a lado con Video Hero.
  - Sección Equipamiento: selector `CuratorPicker` (`thumb_media_id`) para "Miniatura (Opcional)" en `equipment_spaces_modal`.
  - Sección Ubicación POIs: campo `distance` cambiado a `nullable()` (no requerido).
- `app/Http/Resources/Api/ProjectDetailResource.php`:
  - Expuesto `video_poster_url` en bloque `hero`.
  - Resolución automática de `thumb_media_id` a `thumb` en `equipment_spaces_modal`.
- `tests/Feature/Filament/ProyectoEditDetailFillTest.php`:
  - Test automatizado `test_edit_proyecto_persists_hero_video_poster_nullable_poi_distance_and_modal_thumb`.

## [1.13.37] - 2026-11-17

### Added
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - Ampliadas las opciones del selector `icon_key` en el repeater `espacios_items` (Espacios Comunes / Amenidades) para incluir 20 nuevos íconos estándar de amenidades (`flame-kindling`, `heater`, `shopping-cart`, `waves-vertical`, `cinema`, `flame`, `building`, `leaf`, `utensils`, `coffee`, `droplets`, `bike`, `fuel`, `concierge-bell`, `sofa`, `fishing-hook`, `microwave`, `plant-pot`, `groceries`, `warehouse-waves`), además de activar búsqueda dinámica con `->searchable()`.
- `tests/Feature/Filament/ProyectoFormAmenityIconsTest.php`:
  - Test automatizado que valida la existencia de todas las opciones de íconos en el formulario de proyecto de Filament.

## [1.13.36] - 2026-11-13

### Added
- `database/migrations/2026_11_13_154900_add_map_pin_image_and_name_to_project_details_table.php`:
  - Columnas `map_pin_image_id` (foreign key `curator`), `map_pin_image_url` y `map_pin_name` en tabla `project_details`.
- `app/Models/ProjectDetail.php`:
  - Incorporados `map_pin_image_id`, `map_pin_image_url` y `map_pin_name` en `$fillable`.
  - Relación `mapPinImageMedia` y accessor `resolved_map_pin_image_url`.
  - Auto-resolución de media en hook `saving`.
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - En pestaña "6. Ubicación & Mapa": `CuratorPicker` para `map_pin_image_id`, input fallback para `map_pin_image_url` e input opcional `map_pin_name`.
- `app/Http/Resources/Api/ProjectDetailResource.php`:
  - Expuestos `image_url` y `name` en el objeto `pin`.
  - Inyección del pin principal de proyecto (`is_project: true`) como primer elemento de `map.pois` con dirección visible real (`map_address` / `direccion`) en `time` y `address` para el carrusel.
- `database/seeders/InitialInnProjectDetailSeeder.php`:
  - Seeded `map_pin_image_url` y `map_pin_name` para Edificio INN.
- `tests/Feature/Filament/ProyectoEditDetailFillTest.php`:
  - Test `test_edit_proyecto_persists_map_pin_image_and_name_and_injects_project_poi` validando persistencia y serialización de API.

## [1.13.35] - 2026-11-11

### Added
- `database/migrations/2026_11_11_115046_add_carousel_spacing_to_project_details_table.php`: Columna JSON `carousel_spacing` nullable en tabla `project_details`.
- `app/Models/ProjectDetail.php`:
  - Campo `carousel_spacing` agregado a `$fillable` y `$casts`.
  - Método helper `carouselSpacing(string $section)` para normalizar valores a `px`, `rem`, `em`, etc., con fallback por defecto `0`.
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - Campos de espaciado Superior e Inferior (`carousel_spacing.<section>.top` y `bottom`) agregados exclusivamente a secciones con carrusel: Proyecto, Equipamiento y Espacios Comunes.
  - Validación regex que admite números con unidad opcional (`px`, `rem`, `em`, `%`, `vh`, `vw`).
- `app/Http/Resources/Api/ProjectDetailResource.php`:
  - Expuesto `carousel_spacing` en objetos `project_section`, `equipment` y `espacios`.
- `tests/Feature/Filament/ProyectoEditDetailFillTest.php`:
  - Tests unitarios validando persistencia, normalización por defecto y rechazo de valores inválidos.

## [1.13.34] - 2026-11-11

### Added
- `database/migrations/2026_11_11_104338_add_map_bg_color_and_interiorismo_name_position_to_project_details_table.php`:
  - Migración con columnas `map_bg_color` (string 50 nullable) e `interiorismo_name_position` (string 20 default 'overlay').
- `app/Models/ProjectDetail.php`:
  - Incorporados `map_bg_color` e `interiorismo_name_position` al array `$fillable`.
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - Pestaña "6. Ubicación & Mapa": Agregado `ColorPicker::make('map_bg_color')` con fallback al acento claro de identidad visual si queda vacío.
  - Pestaña "8. Interiorismo": Agregado `Select::make('interiorismo_name_position')` con opciones `'overlay'` (sobre la imagen) y `'above'` (encima de la foto / arriba de la tarjeta).
- `app/Http/Resources/Api/ProjectDetailResource.php`:
  - Expuesto `bg_color` en objetos `map` y `entorno`.
  - Expuesto `name_position` en objeto `interiorismo`.
- `tests/Feature/Filament/ProyectoEditDetailFillTest.php`:
  - Agregado test `test_edit_proyecto_persists_map_bg_color_and_interiorismo_name_position()` validando persistencia y serialización en el endpoint de contenido.

## [1.13.33] - 2026-11-11

### Added
- `app/Filament/Resources/Proyectos/Pages/EditProyecto.php`:
  - Agregada acción de cabecera "Guardar" (`saveHeader`) con confirmación modal requerida idéntica al formulario inferior.
  - Reemplazado botón "Ver" por "Ver Web" (`viewWeb`) abriendo en pestaña nueva la ruta `/proyectos/{slug}` del frontend institucional, adaptándose automáticamente entre dev (`localhost:5173` / `https://test.ileben.cl`) y producción (`https://ileben.cl` / `leben.cl`).
- `README.md` & `AGENTS.md`:
  - Agregada tabla y especificación explícita de entornos: Producción Web Principal (`leben.cl` / `ileben.cl`), Producción Sitio Ventas (`sale.ileben.cl`), Producción Panel Admin (`admin.ileben.cl`) y Desarrollo Web (`test.ileben.cl`).
- `tests/Feature/Filament/ProyectoEditDetailFillTest.php`:
  - Agregado test `test_edit_proyecto_header_actions_include_save_and_view_web()` validando presencia, confirmación y URL dinámica en cabecera.

## [1.13.32] - 2026-11-11

### Added
- `app/Filament/Resources/Proyectos/Pages/EditProyecto.php`: Configurado modal de confirmación obligatorio en el botón de guardar (`getSaveFormAction()`) con `->requiresConfirmation()`, título "¿Guardar cambios del proyecto?", y botones explícitos "Aceptar" / "Cancelar".
- `tests/Feature/Filament/ProyectoEditDetailFillTest.php`: Agregado test `test_edit_proyecto_save_action_requires_confirmation()` validando la presencia de la confirmación modal y sus textos.

## [1.13.31] - 2026-11-11

### Changed
- `app/Filament/Resources/Proyectos/Pages/EditProyecto.php`: Sobrescrito `getTitle()` para incluir dinámicamente el nombre del proyecto en la cabecera de la página de edición (`"Editar proyecto - {name}"`).
- `app/Filament/Resources/ProyectoResource.php`: Corregido `$recordTitleAttribute = 'name'` (anteriormente `'Proyectos'`) para resolución correcta de títulos en breadcrumbs y búsquedas.
- `tests/Feature/Filament/ProyectoEditDetailFillTest.php`: Agregado test `test_edit_proyecto_title_includes_project_name()` verificando el formato de título dinámico.

## [1.13.30] - 2026-11-11

### Fixed
- `frontend/public/.htaccess`: Añadido encabezado `Cache-Control: no-cache, no-store, must-revalidate` para archivos HTML y excluido `/assets/` en fallback de reescritura SPA para prevenir errores de carga MIME al desactualizarse chunks.

## [1.13.29] - 2026-11-11

### Changed
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
  - En la pestaña **4. Recorridos 360**, el campo `title` ('Título Descriptivo') dentro del repeater de secciones `virtual_tours_config` ahora es opcional (`->nullable()`).
  - Removida la sección colapsada 'URLs Directas de Respaldo (Opcionales)' (`virtual_tour_matterport_url`, `virtual_tour_360_url`, `virtual_tour_video_url` y sus pickers de Curator asociados) por redundancia con el sistema dinámico de secciones 360.
- `tests/Feature/Filament/ProyectoEditDetailFillTest.php`:
  - Agregado test `test_virtual_tours_title_is_optional()` para garantizar persistencia y validación sin errores al omitir el título descriptivo.

## [1.13.28] - 2026-11-10

### Fixed
- `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`: Removido `formatCuratorState()` y todos los callbacks `formatStateUsing()` sobre `CuratorPicker`. `CuratorPicker` gestiona de manera nativa la hidratación desde IDs/arrays de IDs a estructuras de vista con UUIDs en `afterStateHydrated()`. La función personalizada retornaba arrays numéricos de IDs (`[132, 133, ...]`) en lugar de diccionarios de medios, provocando el error `ErrorException: Trying to access array offset on int` en `vendor/awcodes/filament-curator/resources/views/components/forms/picker.blade.php:74` al editar proyectos (`GET /admin/proyectos/9/edit`).
- `app/Models/ProjectDetail.php`: Optimizado `resolveMediaUrl()` para extraer inmediatamente la clave `'url'` de estados hidratados de Curator sin requerir consultas SQL adicionales.

## [1.13.27] - 2026-11-10

### Changed
- `app/Http/Controllers/Api/ProjectDetailController.php`: Incorporado bypass de caché y purge (`Cache::forget($cacheKey)`) para entornos de desarrollo (`local`, `dev`, `development`), peticiones con parámetro `?fresh=1`, o cuando se recibe la cabecera `Cache-Control: no-cache`. En desarrollo se responde con cabecera `Cache-Control: no-cache, no-store, must-revalidate` para que cambios en CSS personalizado y contenidos en Filament se sincronicen de inmediato. En producción se mantiene el almacenamiento en caché de 10 minutos.

## [1.13.26] - 2026-11-10

### Added
- **Fondo Decorativo Editable en Sección Proyecto (`project_bg_image_url` y `project_bg_image_id`)**:
  - Migración `2026_11_10_000004_add_project_bg_image_to_project_details_table.php` incorporando `project_bg_image_url` y `project_bg_image_id` a la tabla `project_details`.
  - Agregados campos `CuratorPicker::make('project_bg_image_id')` y `TextInput::make('project_bg_image_url')` en la pestaña **2. Proyecto & Videos** de `ProyectoForm` en Filament con resolución en vivo.
  - Sincronización automática en evento `saving()` de `ProjectDetail` y relación `projectBgImageMedia()`.
  - Expuesto `bg_image_url` en `project_section` de `ProjectDetailResource`.

## [1.13.25] - 2026-11-10

### Fixed
- **Auditoría e Integración Completa de Pickers de Curator en Proyectos**:
  - `database/migrations/2026_11_10_000003_add_video_media_ids_to_project_details_table.php`: Añadidas columnas `hero_video_media_id`, `virtual_tour_360_media_id` y `virtual_tour_video_media_id` a la tabla `project_details`.
  - `app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`:
    - Removido `dehydrated(false)` en `hero_video_media_id`, `virtual_tour_360_media_id` y `virtual_tour_video_media_id` para persistir los IDs seleccionados desde Curator.
    - Implementado `ProjectDetail::resolveMediaUrl($state)` y `live()` en todos los `CuratorPicker` para actualizar los inputs de URL en tiempo real al seleccionar un archivo en el modal de Curator (`hero_video_url`, `hero_logo_url`, `equipment_bg_image_url`, `equipamiento_video.video_url`, `brochure_pdf_url`, `virtual_tour_360_url`, `virtual_tour_video_url`, `espacios_bg_image_url`, `espacios_video.video_url`, `map_logo_url`, `entorno_map_image_url`, `map_pin_logo_url`, `panoramas_bg_image_url`, `interiorismo_bg_image_url`, y repeaters).
    - Agregado `formatStateUsing(fn ($state) => static::formatCuratorState($state))` en todos los selectores de Curator para renderizar correctamente sus tarjetas de vista previa al editar registros existentes.
  - `app/Models/ProjectDetail.php`:
    - Incorporadas columnas a `$fillable` y relaciones `BelongsTo` (`heroVideoMedia`, `virtualTour360Media`, `virtualTourVideoMedia`).
    - Evento `saving()` actualizado para resolver automáticamente URLs correspondientes si un `_media_id` está presente o sucio (`isDirty`).
  - `app/Http/Resources/Api/ProjectDetailResource.php`:
    - Expuestas URLs resueltas de Curator con fallback (`resolved_hero_video_url`, `resolved_virtual_tour_360_url`, `resolved_virtual_tour_video_url`).

## [1.13.24] - 2026-11-10

### Fixed
- `app/Http/Controllers/Api/ProyectoController.php`: Removidas columnas `custom_css` y `custom_js` de `$defaultFields` y `$allowedFields` de la tabla `proyectos` en `ProyectoController::index` y `show`. `custom_css` y `custom_js` residen en `project_details` y se entregan a través de `ProjectDetailResource` (`/api/v1/proyectos/{slug}/content`), eliminando el error `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'custom_css' in 'SELECT'` en `/api/v1/proyectos`.

## [1.13.23] - 2026-11-10

### Added
- **Inyección de CSS y JavaScript Personalizados por Proyecto en Filament**:
  - Migración `2026_11_10_000002_add_custom_css_and_custom_js_to_project_details_table` agregando columnas `custom_css` y `custom_js` (longText, nullable) a la tabla `project_details`.
  - Agregados campos `Textarea::make('custom_css')` y `Textarea::make('custom_js')` en la sección **'Identidad Visual, Paleta & Hero'** de `ProyectoForm` (Ficha Canónica).
  - Expuestos `custom_css` y `custom_js` en `ProjectDetail` (`$fillable`), `Proyecto` (accessors), `ProjectDetailResource`, `PlantController::projectPayload()` y `ProyectoController`.

## [1.13.22] - 2026-11-10

### Added
- **Campo URL Cotizar por defecto (`cotiza_url`) en Proyectos**:
  - Migración `2026_11_10_000001_add_cotiza_url_to_proyectos_table` agregando columna nullable `cotiza_url` (2048 caracteres) a la tabla `proyectos`.
  - Incorporado `TextInput::make('cotiza_url')->label('URL Cotizar por defecto')` al final de la sección **Información General** en `ProyectoForm`.
  - Expuesto `cotiza_url` en `Proyecto` (`$fillable` y `syncableFields()`), `ProyectoController`, `PlantController::projectPayload()` y `ProjectDetailResource`.

## [1.13.21] - 2026-11-04

### Changed
- **Seeder Canónico de Proyecto INN (`InitialInnProjectDetailSeeder`)**:
  - Incorporadas explícitamente las claves de configuración `proyecto_video` y `equipamiento_video` con sus respectivos textos y videos en el seeder inicial de detalles del proyecto INN, alineado con la estructura fija de secciones en Filament y manteniendo el array `video_interstitials` en sincronía.

## [1.13.20] - 2026-11-04

### Changed
- **Banners de Video Intermedios Fijos por Sección en Filament**:
  - Reemplazado el `Repeater` agrupado de banners en `Tab 2` por secciones fijas independientes ubicadas al final de cada pestaña correspondiente:
    - **Tab 2 (Proyecto & Videos)**: `Banner de Video Intermedio (Posterior a Proyecto)` con campos estructurados (`proyecto_video.eyebrow`, `title`, `text`, `video_url`, `video_media_id`).
    - **Tab 3 (Equipamiento)**: `Banner de Video Intermedio (Posterior a Equipamiento)` con campos estructurados (`equipamiento_video.eyebrow`, `title`, `text`, `video_url`, `video_media_id`).
    - **Tab 5 (Espacios Comunes)**: `Banner de Video Intermedio (Posterior a Espacios Comunes)` con campos estructurados (`espacios_video.eyebrow`, `title`, `text`, `video_url`, `video_media_id`).
  - Migración `2026_11_04_170000_add_interstitial_video_columns_to_project_details_table` para añadir columnas JSON `proyecto_video` y `equipamiento_video` en `project_details`.
  - Sincronización bidireccional automática en `ProjectDetail::saving` con el array global `video_interstitials` (índices 0, 1 y 2) preservando compatibilidad con el frontend React y la API REST (`ProjectDetailResource`).
  - Pre-llenado automático en `EditProyecto::mutateFormDataBeforeFill` desde `video_interstitials` si las columnas específicas vienen vacías.
  - Pruebas unitarias actualizadas en `ProyectoEditDetailFillTest`.

## [1.13.19] - 2026-11-04

### Added
- **CuratorPicker en Panoramas, Interiorismo y Todos los Inputs de Fotos/Videos de Proyectos**:
  - Incorporado `CuratorPicker` (`media_id`) en todos los repeaters y campos de imagen y video de `ProyectoForm`:
    - **Panoramas**: Selector de foto de Curator en tarjetas/slides (`panoramas_categories.slides.media_id`) con fallback opcional de URL directa (`image`).
    - **Interiorismo**: Selector de foto de Curator en lista de diseñadores e interioristas (`designers.media_id`) con fallback opcional de URL directa (`image`).
    - **Proyecto Slides**: Selector de foto de Curator en slides de carrusel (`project_slides.media_id`) con fallback de URL directa (`img`).
    - **Equipamiento Marcas**: Selector de logo de Curator en marcas aliadas (`equipment_brands.media_id`) con fallback de URL directa (`src`).
    - **Equipamiento Slides**: Selector de foto de Curator en slides de equipamiento (`equipment_slides.media_id`) con fallback de URL directa (`img`).
    - **Equipamiento Espacios Modal**: Selector de foto de Curator en imágenes por ambiente (`equipment_spaces_modal.images.media_id`) con fallback de URL directa (`img`).
    - **Espacios Comunes**: Selector de foto de Curator en amenidades (`espacios_items.media_id`) con fallback de URL directa (`img`).
    - **Puntos de Interés (POIs)**: Selector de foto de Curator en POIs de ubicación (`map_pois.media_id`) con fallback de URL directa (`img`).
  - Resolución automática en `ProjectDetail::saving` y `ProjectDetailResource` mediante helper `resolveMediaUrl(media_id)`, garantizando sincronización de URLs directas en base de datos y respuestas de la API REST.
  - Pruebas automatizadas en `ProyectoEditDetailFillTest` validando guardado en Filament, resolución de URLs y exposición en `ProjectDetailResource`.

## [1.13.18] - 2026-11-04

### Added
- **Galería de Imágenes de Proyectos para Cotizador (Tab Dedicado y Selector Múltiple)**:
  - Nueva pestaña superior **`Galería de Imágenes`** en `ProyectoForm`, ubicada inmediatamente después de *Información Web (Ficha Canónica)*.
  - Reemplazado el repeater por un selector múltiple `CuratorPicker::make('gallery_image_ids')->multiple()` que permite subir y seleccionar decenas de imágenes con un solo clic y ordenarlas mediante arrastre para el cotizador y la galería en React.
  - Nueva columna `gallery_image_ids` (JSON) en tabla `proyectos` con su respectiva migración.
  - Accessor `resolved_gallery` en modelo `Proyecto` que resuelve automáticamente las URLs públicas, dimensiones y metadatos de las imágenes seleccionadas desde Curator, manteniendo fallback hacia `project_galleries`.
  - Exposición de la galería de proyectos en API REST:
    - Campo `gallery` y `galleries` en `GET /api/v1/proyectos/{id}` y `GET /api/v1/proyectos/{slug}/content`.
    - Endpoint dedicado `GET /api/v1/proyectos/{id}/gallery`.
  - Pruebas automatizadas en `ProyectoGalleryApiTest`, `ProyectoResourceTest` y `ProyectoEditDetailFillTest`.
  - Documentación completa en `API_USAGE.md` con especificaciones de campos (`gallery`, `galleries`), payloads de respuesta y ejemplos cURL para `/api/v1/proyectos/{id}/gallery` y `/api/v1/proyectos/{slug}/content`.

## [1.13.17] - 2026-11-04

### Fixed
- **Sincronización y Visualización de Planos de Plantas desde Salesforce (`Plantas_Cotizaciones`)**:
  - Ampliada consulta SOQL en `SalesforceService::findPlants()` para incluir `Orientaci_n__c` y `Modelo__r.Orientacion__c` como fallback de orientación ante valores nulos en `Orientacion2__c` (ej: Nórdico, Germania).
  - Enriquecida la resolución de identificadores de documentos en `SyncPlantsAction`:
    - Mapeo bidireccional y normalización de orientaciones en español (`Sur` -> `S`, `Poniente` -> `P` / `O`, `Norte` -> `N`, etc.).
    - Extracción de modelo alternativo desde `product_code` cuando `modelo_name` no está presente.
    - Soporte tolerante a tildes en nombres de proyectos (`Nórdico` / `Nordico`).
  - En `PlantsTable`: agregada columna visible `plant_image` que previsualiza el plano de Salesforce (`salesforce_interior_image_url`) o la portada del proyecto con tooltip informativo, reemplazando la columna vacía de Curator.
  - En `PlantForm`: agregado componente `Placeholder` con vista previa HTML interactiva del plano de Salesforce al editar la ficha de la planta.
  - Actualizadas pruebas unitarias en `SyncPlantsActionTest` y `PlantTest`.

## [1.13.16] - 2026-11-03

### Fixed
- **Validación y Persistencia de Video en Banners Intermedios (`video_interstitials`)**:
  - Removido `required()` de `video_url` ("Ruta o URL del Video (MP4)") en los banners intermedios para permitir guardar sin error cuando el video se selecciona vía Curator.
  - Almacenamiento persistente de `video_media_id` en `video_interstitials` y `espacios_video`.
  - Auto-resolución de `video_url` con `$media->url` en `ProjectDetail::saving` y `ProjectDetailResource`.
  - Agregado formateador `formatCuratorState` para renderizar el reproductor/preview de video en CuratorPicker sin fallos de tipo en Livewire.

## [1.13.15] - 2026-11-03

### Fixed
- **Validación y Persistencia de Medios Curator en Recorridos 360 / Masterplan**:
  - Removido `required()` estricto de `src` en interiores y secciones de tours para permitir guardar sin errores cuando se selecciona una imagen directamente desde Curator.
  - Almacenamiento persistente de `media_id` en `virtual_tours_config` e `interiores`.
  - Resolución y sincronización automática de URLs en `ProjectDetail::saving` y `ProjectDetailResource` cuando `src` es omitido y se seleccionó archivo en Curator.
  - Nueva columna y relación `brochure_media_id` en `project_details` para asociar folletos desde Curator con sincronización a `brochure_pdf_url`.
  - Agregado formateador `formatCuratorState` para inicializar correctamente el visor de archivos de Curator dentro de repeaters en Livewire.

## [1.13.14] - 2026-11-03

### Added
- **CuratorPicker en Recorridos 360, Masterplan & Folleto (`ProyectoForm`)**: Agregada selección de archivos e imágenes desde Curator (`CuratorPicker`) con sincronización reactiva a los campos de URL en la pestaña *Información Web (Ficha Canónica)*:
  - `brochure_pdf_url`: selector `brochure_pdf_media_id` para folletos PDF y documentos.
  - `virtual_tours_config`: selector `src_media_id` para planos generales/Masterplan y recorridos.
  - `virtual_tours_config.interiores`: selector `src_media_id` para subvistas, pisos y ambientes interiores.
  - `virtual_tour_360_url`: selector `virtual_tour_360_media_id` para recorridos de respaldo.
- Mantiene compatibilidad total para ingresar manualmente URLs de iframes externos (Matterport, La Nube 360, YouTube o CDNs).
- Pruebas automatizadas en `ProyectoEditDetailFillTest` para validar persistencia de tours y folletos.

## [1.13.13] - 2026-11-02

### Fixed
- Corregida invalidación de caché en `ContentCacheObserver`: ahora purga todas las variantes del slug (`id`, `slug`, `rawSlug` sin prefijo 'edificio-', y `normalizedSlug`) para que endpoints como `/api/v1/proyectos/inn/content` se actualicen de inmediato en lugar de retener caché de 10 minutos.

## [1.13.12] - 2026-11-02

### Fixed
- Corregida persistencia de campos en la pestaña 'Información Web' (Ficha Canónica) al guardar proyectos en Filament: eliminado `->model(Proyecto::class)` en `ProyectoForm` que sobrescribía la instancia del modelo y deshabilitaba el guardado de relaciones en Filament v5.
- Agregada inicialización automática de `ProjectDetail` con defaults de Salesforce en `EditProyecto::mount()` para proyectos sin detalle previo.
- Añadidos tests unitarios y de integración para asegurar la persistencia en `project_details`.

## [1.13.11] - 2026-11-02

### Fixed
- **Optimización de Memoria en Filament (`ProyectoForm`)**: Reemplazadas 44 consultas N+1 en opciones de códigos de comercio Transbank (`transbank_commerce_code`) por una única consulta `whereIn` más mapeo en array, reduciendo drásticamente el consumo de memoria.
- **Configuración de Límite de Memoria**: Elevado límite de memoria en tiempo de ejecución a `512M` en `bootstrap/app.php` y añadido `public/.user.ini` para evitar errores `Allowed memory size exhausted` al renderizar formularios complejos de Filament.

## [1.13.10] - 2026-11-02

### Fixed
- **Carga de Ficha Web en Panel Filament (EditProyecto)**: Corregido mutateFormDataBeforeFill para precargar y preservar todos los datos existentes de ProjectDetail (project_title, equipment_title, espacios_items, panoramas_categories, designers, etc.) y no solo los valores por defecto de Identidad & Hero.
- **Tests**: Anadido ProyectoEditDetailFillTest verificando la precarga completa de todas las secciones de la ficha web en Filament.

## [1.13.9] - 2026-10-28

### 🎨 Modal Interactivo para Configurar Gradiente CSS (`ProyectoForm`)

- **Tab 1: Identidad Visual, Paleta & Hero**:
  - Reemplazados múltiples inputs sueltos en el formulario principal por una acción limpia en modal (`suffixAction` con icono de paleta `heroicon-m-swatch` sobre `theme_colors.gradient`).
  - Al hacer clic en el botón de edición se abre un modal con:
    - **Vista previa visual en vivo**: Render interactivo de 60px de altura con sombra y código CSS resultante actualizado en tiempo real.
    - **Color Inicial (0%)**: Selector `ColorPicker`.
    - **Color Final (100%)**: Selector `ColorPicker`.
    - **Ángulo de Inclinación (`0° - 360°`)**: Campo numérico con sufijo `deg`.
  - Precarga inteligente del formulario (`fillForm`) parseando el valor actual de `theme_colors.gradient` y asignación automática al confirmar el modal.

## [1.13.8] - 2026-10-28

### 🗺️ Curator para Logos y Fondos Decorativos & Ocultamiento de Mapa sin Imagen

- **Tab 6: Ubicación & Mapa (`ProyectoForm`)**:
  - Eliminado input redundante `entorno_map_image_url` (URL Imagen del Mapa Fallback).
  - Añadido selector `CuratorPicker` para `map_logo_id` (Logo Decorativo) y `map_pin_logo_id` (Logo del Pin de Proyecto).
- **Fondos Decorativos a través de Curator**:
  - Incorporados `CuratorPicker` para fondos vectoriales/decorativos en:
    - Tab 3: `equipment_bg_image_id` (Fondo Decorativo Equipamiento).
    - Tab 5: `espacios_bg_image_id` (Fondo Decorativo Espacios Comunes).
    - Tab 8: `interiorismo_bg_image_id` (Fondo Decorativo Interiorismo).
- **Migraciones y Modelo `ProjectDetail`**:
  - Migraciones `2026_10_28_130836_add_curator_media_to_project_details_table` y `2026_10_28_131453_add_decorative_bg_media_to_project_details_table`.
  - Relaciones y accesores automáticos `resolved_*` para resolver URLs directas o desde la tabla `curator`.
- **API `ProjectDetailResource`**:
  - Retorna `resolved_map_logo_url`, `resolved_map_pin_logo_url`, `resolved_equipment_bg_image_url`, `resolved_espacios_bg_image_url` y `resolved_interiorismo_bg_image_url`.
- **Frontend `new-leben-react`**:
  - Sección mapa (`lb-inn-map`) y carrusel de galería (`lb-inn-gallery`) condicionados a `mapData.hasMap`. Si el proyecto no tiene mapa configurado, la sección se oculta limpiamente.

## [1.13.7] - 2026-10-28

### 🎥 Selector de Curator para Autocompletar URLs de Video

- **Formulario Filament `ProyectoForm`**:
  - Incorporado selector `CuratorPicker` interactivo (filtrado a tipos MIME de video `video/*`) junto a los campos de texto de URL de video en:
    - **1. Identidad & Hero**: `hero_video_url` (removida además restricción rígida `url()` para admitir URLs relativas como `/storage/...`).
    - **2. Proyecto & Videos**: `video_url` dentro del Repeater `video_interstitials`.
    - **4. Recorridos 360**: `virtual_tour_video_url`.
    - **5. Espacios Comunes**: `espacios_video.video_url`.
  - El selector es no-deshidratado (`dehydrated(false)`) y actualiza reactivamente (`live()`) el campo de texto con la URL del archivo de video seleccionado en Curator (`/storage/...`), permitiendo tanto subida/selección visual como edición manual de rutas externas o relativas.

## [1.13.6] - 2026-10-28

### 🗺️ Panoramas & Mapa — Reordenación de Pestaña 7 y Fondo de Modal Personalizable

- **Reordenación de Pestañas Editoriales (`ProyectoForm`)**:
  - `7. Panoramas` reubicada inmediatamente después de `6. Ubicación & Mapa` (debido a su vinculación directa con el botón "Experiencias" del mapa) y antes de `8. Interiorismo`.
- **Migración `2026_10_28_000004_add_panoramas_bg_image_to_project_details_table`**:
  - Incorporadas columnas `panoramas_bg_image_id` (Curator FK) y `panoramas_bg_image_url` en `project_details`.
- **Soporte de Carga de Imagen de Fondo**:
  - En la pestaña `7. Panoramas`, añadidos campos para subir imagen con CuratorPicker y fallback por URL directa para el fondo del modal de panoramas.
- **Modelo & API**:
  - `ProjectDetail` expone `resolved_panoramas_bg_image_url` y `panoramasBgImageMedia`.
  - `ProjectDetailResource` entrega `bg_image_url` en el nodo `panoramas`.

## [1.13.5] - 2026-10-28

### 🏢 Espacios Comunes — Banner de Video Intermedio Integrado

- **Migración `2026_10_28_000003_add_espacios_video_to_project_details_table`**:
  - Incorporada columna `espacios_video` (JSON) en la tabla `project_details`.
- **Formulario Filament `ProyectoForm`**:
  - En la pestaña `5. Espacios Comunes`, integrada sección colapsable `Banner de Video Intermedio (Posterior a Espacios Comunes)` con soporte completo para `eyebrow`, `title`, `text` y `video_url`.
- **Modelo `ProjectDetail`**:
  - Cast `espacios_video` a array y sincronización bidireccional automática en evento `saving` con `video_interstitials[2]`.
- **Recurso API `ProjectDetailResource`**:
  - Exportado `video` dentro del bloque `espacios` y asegurada consistencia con la lista global `video_interstitials`.

## [1.13.4] - 2026-10-28

### 🎬 Banners de Video Intermedios — Campos de Texto Estructurados

- **Formulario Filament `ProyectoForm`**:
  - En la pestaña `2. Proyecto & Videos`, enriquecido el Repeater `video_interstitials` con campos editables completos:
    - `eyebrow`: Badge o texto superior (ej: *Experiencia INN*).
    - `title`: Título secundario / descriptivo (ej: *Vistas Insospechadas*).
    - `text`: Texto o frase principal sobre el video.
    - `video_url`: Ruta o URL del archivo MP4.
  - Añadido `itemLabel` dinámico y soporte colapsable para una navegación limpia en el panel de administración.
- **Seeder `InitialInnProjectDetailSeeder`**:
  - Actualizado para incluir la estructura de datos con `eyebrow` y `title`.

## [1.13.3] - 2026-10-28

### 🔄 Recorridos 360 — Repeater de Secciones e Interiores Anidados

- **Migración `2026_10_28_000002_add_virtual_tours_header_to_project_details_table`**:
  - Incorporadas columnas `virtual_tours_eyebrow` y `virtual_tours_title` en `project_details`.
- **Formulario Filament `ProyectoForm`**:
  - En la pestaña `4. Recorridos 360`, implementado un **Repeater principal de Secciones** (`virtual_tours_config`) con soporte para título, etiqueta y fallback directo, y un **Repeater anidado de Interiores/Subvistas** (`interiores`) para configurar ilimitados ambientes o pisos por sección.
- **Recurso API `ProjectDetailResource`**:
  - Normalización bidireccional de `interiores` e `images` en cada tour, exportando `eyebrow`, `title`, `brochure_url` y la lista de tours estructurada.
- **Seeder `InitialInnProjectDetailSeeder`**:
  - Actualizado para usar la estructura estandarizada `interiores` con subtours de Masterplan y tours 360.

## [1.13.2] - 2026-10-28

### 📑 Filament — Secciones Web en Pestañas Verticales a la Derecha

- **Formulario Filament `ProyectoForm`**:
  - En la pestaña "Información Web (Ficha Canónica)", se reemplazó el listado colapsable vertical por pestañas anidadas verticales situadas a la derecha (`Tabs::make()->vertical()`, con clase de inversión flex `!flex-row-reverse items-start gap-6` y menú fijo sticky `top-20`).
  - Las 9 secciones editoriales (Identidad & Hero, Proyecto & Videos, Equipamiento, Recorridos 360, Espacios Comunes, Ubicación & Mapa, Interiorismo, Panoramas, Contacto & Ventas) se navegan fluidamente desde la barra lateral derecha sin desbordamiento ni scroll masivo.
  - Persistencia de pestaña activa en query string (`seccion_web`).

## [1.13.1] - 2026-10-26

### 🧹 Refactor / Ponytail — Eliminación de Duplicidad en Tipo de Usuario Broker

- **Unificación de Fuente de Verdad para Brokers**:
  - Removido `broker` como opción en `user_type` de `UserForm` y `UsersTable` en el módulo de Usuarios.
  - La gestión de corredores reside exclusivamente en el módulo `Brokers > Brokers` (con categoría, Salesforce ID `Broker__c`, comisiones y portafolio).
  - En `User::isBroker()`: Resuelto directamente mediante relación `$this->broker()->exists() || $this->hasRole('broker')` sin requerir valor redundante en la tabla `users`.

## [1.13.0] - 2026-10-26

### 🧭 Menús — Gestor Dedicado de Menús (Cabecera y Footer) en Filament

- **Página Filament `ManageSiteMenus`**: Creado panel dedicado accesible en `Contenido Web > Menús` con pestañas para:
  - **Menú General (Cabecera / Navbar)**: Repeater interactivo para enlaces principales y dropdown opcional de proyectos con reordenamiento drag-and-drop, creación y eliminación.
  - **Menú Footer (Pie de Página)**: Gestión independiente de Enlaces Corporativos (`footer_corporate`) y Enlaces Legales (`footer_legal`) con reordenamiento, creación y eliminación.
  - Botón unificado de guardado, invalidación automática de caché `menus` y claves `menu_location_{location}`.
- **Ocultamiento de `MenuResource` crudo**: Ocultado del menú lateral para evitar duplicidad, canalizando la administración a través de la interfaz visual unificada.

### 👥 Usuarios & Permisos — Tipo de Usuario Broker y Acceso Marketing

- **Tipo de Usuario Broker**:
  - Modelo `User`: Añadida constante `TYPE_BROKER = 'broker'` y método helper `isBroker()`.
  - `UserForm`: Añadida opción `broker` ("Corredor / Broker") en el selector de tipo de usuario.
  - `UsersTable`: Añadido badge `info` ("Corredor / Broker") y filtro en tabla por `user_type`.
- **Permisos de Marketing en Filament**:
  - `EnsureMarketingPanelAccess`: Habilitado acceso a `testimonials`, `content-pages.pages` y `manage-site-menus`.
  - `TestimonialResource`: Habilitados permisos de creación, edición y eliminación para rol marketing.
  - `AdminPanelProvider`: Registrado orden explícito de `navigationGroups()` priorizando `Contenido Web` junto a `Real Estate`.

## [1.12.2] - 2026-10-26

### 🎨 UI / 🛠️ Filament — Inputs Mejorados (ColorPicker, RichEditor WYSIWYG y Validación URL) en Ficha Web

- **ColorPicker**: Colores de la paleta temática (`theme_colors.accent`, `theme_colors.accent_dark`, `theme_colors.accent_light`) configurados con selector visual `ColorPicker`.
- **RichEditor (WYSIWYG)**:
  - `announcement.message`: Mensaje de aviso de contingencia del proyecto enriquecido con editor WYSIWYG.
  - `overview_description`: Descripción editorial de overview enriquecida con editor WYSIWYG.
- **Validación URL**: Inputs `hero_video_url`, `hero_logo_url`, `brochure_pdf_url`, `virtual_tour_matterport_url`, `virtual_tour_360_url` y `virtual_tour_video_url` configurados con regla y formateador `url()`.

## [1.12.1] - 2026-10-26

### 🎨 UI / ⚡ Filament — Ficha de Proyecto en 2 Tabs con Grid 2 Columnas y Pre-rellenado Automático desde Salesforce

- **Tabs y Layout en 2 Columnas**:
  - `ProyectoForm`: Estructuración en 2 pestañas dedicadas (`Información General & Salesforce` y `Información Web (Ficha Canónica)`).
  - Preservación estricta de grid responsivo `columns(2)` en secciones y sub-secciones, ubicando `Paleta Cromática` y `Avisos/Horarios` en paralelo (`columnSpan(1)` cada una) y `Hero` / `Overview` ocupando ancho completo (`columnSpan(2)`).
- **Pre-rellenado Automático desde Salesforce**:
  - Método `ProjectDetail::getDefaultsFromProyecto(Proyecto $record)`: Homologa título, subtítulo, eyebrow, logo, descripción, dirección, estado, horario de atención y aviso inicial a partir de los datos existentes de Salesforce.
  - `EditProyecto`: `mutateFormDataBeforeFill` pre-rellena campos web vacíos al abrir el formulario de edición y acción de cabecera `prefillWebInfo` para actualización a demanda.
- **Tests**:
  - Pruebas unitarias añadidas en `ProyectoResourceTest` validando estructura de pestañas y función de pre-rellenado.

## [1.12.0] - 2026-10-26

### 🚀 Feat / 🌐 SSOT Backend Integration — Páginas, Proyectos Canónicos, Testimonios y Menús

- **Base de Datos y Modelos**:
  - Migraciones y modelos para `Page`, `PageSection`, `ProjectDetail`, `ProjectAmenity`, `ProjectPoi`, `ProjectGallery`, `Testimonial`, `Menu` y `MenuItem`.
  - Agregado campo `sort_order` a tabla `proyectos` con soporte para orden preferencial del catálogo.
  - Observer `ContentCacheObserver` para invalidación automática de caché ante eventos `saved` y `deleted`.
- **API REST v1**:
  - `GET /api/v1/pages/{slug}`: Contenido dinámico de páginas institucionales y landings (`home`, `nosotros`, `brokers`, `invest`, etc.).
  - `GET /api/v1/proyectos/{slug_or_id}/content`: Ficha canónica enriquecida estándar `Inn.jsx` (hero, temas cromáticos, info técnica, equipamiento, terminaciones, tours 360, interioristas, panoramas, amenidades, POIs, galerías).
  - `GET /api/v1/testimonials`: Testimonios publicados (soporte para filtro opcional `?project_id=`).
  - `GET /api/v1/menus/{location}`: Navegación dinámica (`header_main`, `header_dropdown`, `footer_corporate`, `footer_legal`).
  - `GET /api/v1/site-config`: Enriquecido con datos corporativos (`company`), enlaces sociales (`social_links`), aviso emergente (`announcement`) y marco legal (`legal`).
  - `GET /api/v1/proyectos`: Ordenamiento nativo por `sort_order` y soporte para `?include_details=1`.
  - `POST /api/v1/contact-submissions`: Flexibilización de validación de comuna/proyecto para canales `broker`, `investor` y `job` con normalización de alias (`mensaje` -> `message`).
- **Filament 5**:
  - Creación de recursos administrativos `ContentPageResource`, `TestimonialResource` y `MenuResource` con integración a `Awcodes Curator`.
  - Edición inline de `sort_order` en `ProyectosTable`.
  - Formulario y RelationManager para detalles editoriales y testimonios en `ProyectoResource`.
- **Seeders**:
  - `InitialPagesSeeder`, `InitialInnProjectDetailSeeder`, `InitialTestimonialsSeeder`, `InitialMenusSeeder`, `InitialSiteSettingsSeeder`, `InitialContactChannelsSeeder` y `ProjectSortOrderSeeder`.
  - Orquestador `InitialContentSeeder` para migración idempotente de todo el contenido frontend previo.
- **Tests**:
  - Suite completa de integración en `tests/Feature/Api/V1/BackendIntegrationApiTest.php` (10 pruebas, 224 aserciones).

## [1.11.20] - 2026-11-23

### 🐛 Fixed / 🔌 Filament — Renderizado Servidor de Dual Scroll para Evitar Corrupción de Morphdom al Filtrar
- **`resources/views/filament/components/dual-scroll.blade.php` & `app/Providers/Filament/AdminPanelProvider.php`**:
  - El contenedor de scroll superior (`fi-ta-dual-scroll`) ahora se renderiza del lado del servidor vía `TablesRenderHook::TOOLBAR_AFTER` con Blade y Alpine.js.
  - Elimina por completo las inserciones (`insertBefore`) y eliminaciones (`remove()`) manuales de JavaScript en el árbol DOM de Livewire, las cuales causaban colisiones de índices en el algoritmo de morphdom al aplicar filtros AJAX e impedían que se renderizaran las filas de la tabla.
- **`public/js/filament-dual-scroll.js`**:
  - Migrado a componente declarativo Alpine.js (`filamentDualScroll`), eliminando el `MutationObserver` global. Sincroniza bidireccionalmente el desplazamiento (`scrollLeft`) y visibilidad (`ResizeObserver`, `Livewire.hook('commit')`) sin alterar la estructura del DOM.

## [1.11.19] - 2026-11-23

### 🐛 Fixed / 🔌 Filament — Prevención de Doble Scroll Superior en Carga Inicial
- **`app/Providers/AppServiceProvider.php` & `public/js/filament-dual-scroll.js`**:
  - Removido el registro duplicado de `filament-dual-scroll.js` en `AppServiceProvider` (mantenido únicamente en `AdminPanelProvider` vía renderHook con timestamp para evitar ejecuciones concurrentes).
  - Añadido guard de inicialización única (`window.__filamentDualScrollInitialized`) para prevenir que el script corra dos veces.
  - Implementada limpieza activa en el DOM de elementos mirror huérfanos o duplicados antes de montar el scroll superior, garantizando exactamente 1 sola barra superior sincronizada tanto en carga inicial como tras aplicar filtros.

## [1.11.18] - 2026-11-23

### 🛡️ Security / 🔌 Filament — Restricción a Solo Desactivación de Descuentos Propios
- **`app/Filament/Resources/Plants/Tables/PlantsTable.php`**:
  - Eliminada la acción masiva `Activar dcto propio`; se mantiene exclusivamente `Desactivar dcto propio` para evitar activar priorización de descuentos sin completar montos ni porcentajes requeridos.
  - El switch interactivo `Dcto. Propio` (`ToggleColumn`) se deshabilita automáticamente si la planta no tiene descuentos propios activos, permitiendo únicamente apagarlo cuando esté activo.
  - La acción de registro se restringe a `deactivatePriorizarDescuentos`, visible únicamente en plantas que tienen descuentos propios activados.

## [1.11.17] - 2026-11-23

### ⚡ Feature / 🔌 Filament — Toggle Directo y Acciones Masivas para Descuentos Propios en Plantas
- **`app/Filament/Resources/Plants/Tables/PlantsTable.php`**:
  - Reemplazo de columnas de sólo lectura (`IconColumn`) por columnas conmutables interactivas (`ToggleColumn`) para `Unidad Sale` y `Dcto. Propio`, visibles directamente en la tabla.
  - Al apagar el switch de `Unidad Sale` en cualquier fila, se desactiva en cascada el switch de `priorizar_descuentos`.
  - Agregadas las acciones masivas `Desactivar dcto propio` y `Activar dcto propio` en el menú de selección masiva (`Abrir acciones`) para aplicar cambios en lote sobre múltiples plantas seleccionadas.

## [1.11.16] - 2026-11-23

### 🐛 Fixed / 🔌 Filament — Persistencia de Scroll Superior tras Filtrar Tablas
- **`public/js/filament-dual-scroll.js` & `app/Providers/Filament/AdminPanelProvider.php`**:
  - Detección reactiva de descarte de DOM: se elimina el bloqueo por `dataset.dualScroll = '1'` y se comprueba la presencia real del elemento mirror en el DOM (`container.previousElementSibling`).
  - Integración con el ciclo de vida de Livewire v3: escucha mediante `commit` (`succeed(...)`) y `morph.updated`, además de un `MutationObserver` con debounce en `requestAnimationFrame` para restaurar y re-sincronizar el scroll superior ante filtros, búsquedas o paginación.
  - Atributo `wire:ignore` en el contenedor mirror para evitar que el algoritmo de morphing lo descarte.
  - Cache busting automático en `AdminPanelProvider` con timestamp `?v=...` para garantizar actualización en navegador sin caché persistente.

## [1.11.15] - 2026-11-23

### ⚡ Feature / 🔌 Filament — Dual Scroll Superior y Desactivación de Descuentos Propios en Sale
- **`app/Filament/Actions/ResetSalePlantsAction.php`**:
  - Al resetear plantas Sale, ahora también se desactivan automáticamente los descuentos propios (`priorizar_descuentos = false`) en todas las plantas para iniciar la selección limpia desde cero.
  - Actualización de textos del modal y de la notificación de éxito.
- **`app/Filament/Resources/Plants/Tables/PlantsTable.php`**:
  - Al desactivar una unidad Sale desde la acción de fila `toggleUnidadSale`, se desactiva también su `priorizar_descuentos`.
  - En la acción masiva `deactivateSaleSelected`, se desactiva `unidad_sale` y `priorizar_descuentos`.
  - Nueva acción de fila `togglePriorizarDescuentos` para alternar directamente la prioridad de descuento propio en la planta.
- **`public/js/filament-dual-scroll.js` & `app/Providers/Filament/AdminPanelProvider.php`**:
  - Implementación minimalista (filosofía ponytail) de scrollbar horizontal superior sincronizado bidireccionalmente con el scrollbar inferior en todas las tablas de Filament.
  - Ocultación automática cuando la tabla no desborda horizontalmente y soporte para redimensionamiento con `ResizeObserver` y mutaciones Livewire v3.
  - Registro directo en `AdminPanelProvider` mediante `PanelsRenderHook::BODY_END` para asegurar su carga en todas las páginas del panel.
- **`tests/Feature/Filament/Actions/ResetSalePlantsActionTest.php`**:
  - Pruebas unitarias y de integración actualizadas para validar el reseteo simultáneo de `unidad_sale` y `priorizar_descuentos`.

### 🌐 I18n / 🔌 Filament — Traducciones al español para asmit/resized-column
- **`lang/vendor/asmit-resized-column/es/sticky-panel.php`**:
  - Traducción al español (`Fijar columnas`) para el disparador, tooltip y encabezado del panel de fijación de columnas, evitando que se muestre la clave cruda `asmit-resized-column::sticky-panel.heading` en el panel de administración.

## [1.11.13] - 2026-11-23

### 🐛 Fixed / 🔌 Filament — Sticky Header Z-Index Stacking
- **`resources/css/filament/admin/theme.css`**:
  - Corrección de superposición del encabezado sticky (`.fi-header`): ajuste de `z-index: 25 !important` para situarse por encima de las cabeceras y celdas sticky de las tablas (`z-index: 18-21`).
  - Fondo opaco en modo oscuro (`var(--gray-900)`) para el pseudo-elemento `:before` del encabezado sticky.
  - Asegurado `z-index: 28` para `.fi-sidebar` y `z-index: 30` para `.fi-topbar-ctn` evitando colisiones con el fondo del encabezado sticky.

## [1.11.12] - 2026-11-23

### ⚡ Feature / 🔌 Filament — Column Pinning (Sticky), Reordering & Resizing
- **`app/Filament/Resources/*/Pages/List*.php`**:
  - Incorporación del trait `HasResizableColumn` en `ListAsesores`, `ListPlants`, `ListProyectos` y `ListContactSubmissions` para habilitar el motor de redimensionamiento y reordenamiento interactivo.
- **`app/Filament/Resources/*/Tables/*Table.php`**:
  - Activación de `->dragReorderableColumns()` y `->stickableColumns()` en las tablas de Asesores, Plantas, Proyectos y Contactos.
  - **Asesores**: fijado (`->sticky()`) de columnas `full_name`, `avatar_url` y `whatsapp_owner`; visualización de proyectos asignados como lista de badges (`proyectos.name`) en lugar de conteo numérico.
  - **Plantas**: fijado (`->sticky()`) de `name` y `proyecto.name`.
  - **Proyectos**: fijado (`->sticky()`) de `name` y `descuento_maximo_unidad`.
  - **Contactos**: fijado (`->sticky()`) de `name` (campo dinámico del formulario) y `channel.name`.
- **`resources/css/filament/admin/theme.css`**:
  - Importación de los estilos de redimensionamiento (`asmit/resized-column/resources/css/resized-column.css`) en el tema compilado de Vite.

## [1.11.11] - 2026-11-23

### 📦 Added / 🔌 Filament — Plugin awcodes/filament-sticky-header
- **`composer.json`**:
  - Instalación del paquete `awcodes/filament-sticky-header` (^4.2) para mantener fijos los encabezados de página al hacer scroll en Filament.
- **`resources/css/filament/admin/theme.css`**:
  - Inclusión de los estilos del plugin (`vendor/awcodes/filament-sticky-header/resources/css/plugin.css`) en el tema del panel administrativo.
- **`app/Providers/Filament/AdminPanelProvider.php`**:
  - Registro de `StickyHeaderPlugin::make()` en los plugins del panel de administración.
- **Assets**:
  - Publicación y compilación de assets para Filament (`php artisan filament:assets` y `npm run build:all`).

## [1.11.10] - 2026-11-23

### 📦 Added / 🔌 Filament — Plugin asmit/resized-column
- **`composer.json`**:
  - Instalación del paquete `asmit/resized-column` (^4.0) para redimensionar, reordenar y fijar columnas en tablas de Filament.
- **`app/Providers/Filament/AdminPanelProvider.php`**:
  - Registro de `ResizedColumnPlugin::make()` en los plugins del panel de administración.
- **Assets**:
  - Publicación de assets de frontend para el plugin mediante `php artisan filament:assets`.

## [1.11.9] - 2026-11-19

### 🐛 Fixed / 🌐 SEO — Sincronización de `og:image` real de producción en HTML estático y prerender
- **`frontend/index.html`**:
  - Reemplazo de placeholders por la URL real y accesible del banner Open Graph de producción (`https://admin.ileben.cl/curator/594afb3e-5651-4253-ac79-6ea312053604.jpg`, HTTP 200) para crawlers sin JS (Facebook, WhatsApp).
- **`frontend/scripts/prerender-routes.mjs`**:
  - Consulta automática a `/api/v1/site-config` durante el build para inyectar dinámicamente la imagen OG activa (evento sale o general) en todas las rutas prerenderizadas (`/`, `/plantas`, `/f`, `/contacto`), con fallback a la imagen de producción verificada.
- **`frontend/scripts/validate-seo.mjs`**:
  - Validación obligatoria de la existencia de `property="og:image"` en todas las páginas prerenderizadas.

## [1.11.8] - 2026-11-19

### 🐛 Fixed / 🌐 SEO — Eliminación de placeholders 404 estáticos de `og:image` en HTML
- **`frontend/index.html`**:
  - Eliminación de etiquetas estáticas fijas de `og:image`, `og:logo` y `twitter:image` con rutas inexistentes que provocaban error `HTTP 404` en crawlers y validadores sociales.
- **`frontend/scripts/prerender-routes.mjs` & `frontend/scripts/validate-seo.mjs`**:
  - Inyección de `og:image` y `twitter:image` condicionada estrictamente a la existencia de imagen en la ruta, evitando inyectar URLs huérfanas en las plantillas prerenderizadas de `dist/`.
- **`frontend/src/services/siteConfig.js`**:
  - `removeMetaTag` y actualización de `setMetaTag`: eliminación limpia de meta tags en el head cuando el valor es nulo o vacío, permitiendo que React gestione dinámicamente y sin residuos la imagen OG configurada en el backend.

## [1.11.7] - 2026-11-19

### 🌐 SEO / OpenGraph / Social Metadata — Soporte integral de etiquetas OG y Twitter
- **`app/Models/SiteSetting.php`**:
  - Normalización de URLs absolutas completas para `og_image` y `sale_event.og_image` asegurando fallback a la imagen general cuando no hay imagen de sale dedicada.
- **`app/Filament/Pages/SiteSettings.php` & `resources/views/filament/components/serp-snippet-preview.blade.php`**:
  - Vista previa interactiva de tarjeta social (OpenGraph / Twitter Card) con conmutación dinámica según evento sale.
  - Corrección de resolución de `ogImage` cuando el CuratorPicker almacena IDs en arrays o Collections de Laravel para evitar error `Property [url] does not exist on this collection instance`.
- **`frontend/src/components/SeoHead.jsx`**:
  - Nuevo componente reutilizable para gestión reactiva de meta tags en el head (`og:url`, `og:type`, `og:description`, `og:image`, `og:logo`, `twitter:card`, etc.).
- **`frontend/src/services/siteConfig.js`**:
  - Soporte para meta tags `og:logo`, `og:url`, `og:type` y normalización de assets relativos hacia el origen API en `applySeo`.
- **`frontend/src/pages/Home.jsx`**, **`frontend/src/pages/Contact.jsx`**, **`frontend/src/pages/Payment.jsx`**:
  - Integración del componente `<SeoHead />` en todas las páginas de la aplicación.
- **`frontend/scripts/prerender-routes.mjs` & `frontend/index.html`**:
  - Prerenderizado estático de metadatos OG/Twitter completos incluyendo `/contacto` y validación en `validate-seo.mjs`.

### Fixed
- Importacion de plantas: imagen interior y de portada se asocian por orientacion y variantes de nombre de proyecto con acentos (backport desde dev).

## [1.11.5] - 2026-11-03

### 🐛 Fixed / 🗄️ Database — Permitir `null` en columna `descuento_iva` de proyectos
- **`database/migrations/2026_11_03_175209_make_descuento_iva_nullable_in_proyectos_table.php`**:
  - Modificación de columna `descuento_iva` en tabla `proyectos` a `nullable()` con `default(null)`.
  - Resuelve error de violación de integridad `SQLSTATE[23000]: 1048 Column 'descuento_iva' cannot be null` al sincronizar proyectos nuevos desde Salesforce.
- **`tests/Unit/Models/ProyectoTest.php`**:
  - Test unitario `test_proyecto_allows_null_descuento_iva` para validar persistencia de `null` en `descuento_iva`.

## [1.11.4] - 2026-10-20

### 🔒 Security / 👥 Auth — Permisos de importación de contactos para rol marketing

- **`app/Filament/Actions/ImportContactSubmissionsCsvAction.php`**:
  - `visible()` y `authorize()`: Permitir expresamente a usuarios con rol `marketing` (además de `admin`) ver y ejecutar la acción de importación de CSV de contactos.
- **`app/Filament/Pages/ContactImportProgress.php`**:
  - `canAccess()`: Conceder acceso a la página y barra de progreso de importación a usuarios con roles `admin` y `marketing`.
- **`app/Http/Middleware/EnsureMarketingPanelAccess.php`**:
  - Habilitación de la ruta `filament.admin.pages.contact-import-progress` dentro del middleware de control de acceso para marketing.
- **`tests/Feature/MarketingRoleAccessTest.php`**:
  - Test verificando que usuarios con rol `marketing` pueden acceder exitosamente a la página de progreso de importación y que usuarios `cliente` quedan bloqueados.

## [1.11.3] - 2026-10-20

### 🐛 Fixed / 📥 Import CSV — Deduplicación y sanitización de campos a asignar

- **`app/Filament/Actions/ImportContactSubmissionsCsvAction.php`**:
  - `targetFieldOptions()`: Filtrado estricto de alias dinámicos redundantes (`rut`, `nombre`, `email`, `telefono`, `rango`, `comentario_cliente`) que duplicaban campos nativos principales y base en el desplegable de mapeo adicional.
  - Inclusión de `fields.comuna_inversion` en `$baseOptions` para asignar limpiamente la comuna de interés o inversión homologada para Salesforce.
  - `prefillSuggestedMappings()`: Garantiza unicidad por `target_field` y por `source_column`, omitiendo columnas ya seleccionadas en los campos obligatorios superiores para evitar filas repetidas en el repeater.
  - `sanitizeMappingsForSelectedChannel()`: Remapeo automático de alias heredados a sus equivalentes canónicos.
- **`app/Services/ContactImport/ContactCsvRowMapper.php`**:
  - Incorporación de `rango`, `renta` y `codeudor` en `$directMap` de `suggestTargetField()`.
  - Normalización de `rango` y `renta` en `canonicalizeFields()` para asegurar persistencia directa en `fields.rango_renta`.
- **`tests/Unit/Filament/Actions/ImportContactSubmissionsCsvActionTest.php`**:
  - Cobertura de pruebas unitarias verificando la ausencia de duplicados y alias redundantes en las opciones de destino.

## [1.11.2] - 2026-10-19

### 🐛 Fixed / 🔄 Salesforce — Homologación canónica de comunas desde proyectos Salesforce

- **`app/Models/Proyecto.php`**:
  - `salesforceComunas()`: Devuelve la lista unívoca de comunas registradas en los proyectos sincronizados desde Salesforce.
  - `resolveSalesforceComuna(?string $input, ?Proyecto $project)`: Resuelve y homologa cualquier variante o slug (`la_florida`, `santiago_centro`, `ñuñoa`) al formato oficial en mayúsculas de Salesforce (`LA FLORIDA`, `SANTIAGO CENTRO`), recurriendo a la comuna del proyecto si el valor ingresado es genérico o inválido (`Comunas Genericas`), o devolviendo `null` si no hay coincidencia.
  - `normalizeComunaSignature(string $value)`: Normalización tolerante de firmas de comunas.
- **`app/Services/Salesforce/SalesforceCaseMapper.php`**:
  - Homologación obligatoria de `Comuna__c` y `comunaInversion__c` usando `Proyecto::resolveSalesforceComuna()`.
  - Exclusión de `Comuna__c` en `normalizeLegacyCustomFieldsInPayload()` para prevenir el reemplazo de espacios por guiones bajos (`Puerto Varas` en vez de `Puerto_Varas`), eliminando el error `INVALID_OR_NULL_FOR_RESTRICTED_PICKLIST` en Salesforce.
  - Carga explícita de `comuna` en `resolveProjectByName()`.
  - Expansión de alias para comunas de inversión (`comuna_interes`, `que_comuna_te_interesa_para_vivir_o_invertir`, `comuna_preferida`).
- **`app/Services/ContactImport/ContactTextHomologationService.php`**: Delegación a `Proyecto::salesforceComunas()` y `Proyecto::resolveSalesforceComuna()` como fuente única de verdad.
- **`app/Services/ContactImport/ContactCsvRowMapper.php`**: Mapeo directo de columnas de preguntas de comuna Meta/CSV a `fields.comuna_inversion`.

## [1.11.1] - 2026-10-19

### 🐛 Fixed / 🎨 UI — Legibilidad y contraste de dropdowns y opciones seleccionadas en front

- **`frontend/src/styles/global.scss`**:
  - Definición de `--wa-form-control-activated-color: var(--brand-color)` en `:root` para asegurar contraste alto en componentes de formulario de Web Awesome.
  - Estilizado de `wa-select::part(tag)` con fondo de acento de marca y texto contrastado para opciones multi-select seleccionadas.
  - Ajuste de `--tag-max-size: 24ch` para evitar truncamiento excesivo de nombres en selectores múltiples.
  - Corrección de opciones en dropdown (`wa-option:is(:state(current), ...)`): fondo de marca y texto blanco (#ffffff) eliminando el fondo gris con texto claro ilegible.
  - Distinción visual para opciones seleccionadas (`[aria-selected='true']`) con fondo suave y tipografía semibold.
- **`frontend/src/services/webAwesome.js`**:
  - Incorporación de `--wa-form-control-activated-color` a `customBrandTokenProps` y aplicación dinámica en `applyBrandTokensFromPrimaryColor()`.

## [1.11.0] - 2026-10-19

### ✨ Feature / 🚀 API — Cyber Feed Canónico para Cyber AI (cyber.cl)

- **`database/migrations/2026_10_19_123348_add_sku_to_plants_table.php`**: Adición de columna `sku` (string, nullable, indexed) en tabla `plants` para identificación unívoca ante integraciones y marketplaces externos.
- **`app/Models/Plant.php`**:
  - Registro de `'sku'` en `$fillable` y `syncableFields()`.
  - Incorporación de hook de ciclo de vida `booted()` (`static::saving`) que autogenera y asigna el SKU canónico si viene vacío al crear o importar plantas.
  - Métodos `resolveSku(bool $ignoreExisting = false)` (con remoción de prefijos redundantes como 'edificio', generando SKUs compactos tipo `BOLD-1001`, `INDI-404`) y `resolveCanonicalId()` (`leben-{$proyecto->slug}-depto-{$unitName}`).
- **`app/Console/Commands/GeneratePlantSkusCommand.php`**: Nuevo comando Artisan `php artisan plants:generate-sku` para generar y persistir masivamente SKUs compactos en todas las plantas existentes, con soporte para `--actualizar` (alias `--update`/`--force`) para reemplazar SKUs ya existentes, `--dry-run` para simulación y filtro por proyecto `--project`.
- **`app/Filament/Resources/Plants`**:
  - `PlantForm.php`: Campo administrable `TextInput::make('sku')` con helper y límite de 64 caracteres.
  - `PlantsTable.php`: Columna `TextColumn::make('sku')` con búsqueda y toggleable.
- **`app/Services/CyberFeed/CyberOfferValidator.php`**: Servicio de validación de integridad comercial que verifica disponibilidad de URL pública, imágenes no-placeholder (rechazando `data:image` y `via.placeholder.com`), precios coherentes (`price_uf > 0` y `<= reference_price_uf`), y registra exclusiones detalladas en `storage/logs/cyber_feed_exclusions.log`.
- **`app/Services/CyberFeed/CyberFeedService.php`**: Motor de agregación, mapeo y filtrado de ofertas Cyber (`unidad_sale = true`):
  - Precios de oferta calculados dinámicamente con `$plant->resolveFinalPrice()` y precios de lista en UF.
  - Disponibilidad en tiempo real (`available`, `reserved`, `sold`) según reservas activas y pagos confirmados.
  - Mapeo de tipologías, dormitorios, baños, superficies y estados de entrega (`entrega_inmediata`, `venta_en_verde`, `venta_en_blanco`, `piloto`).
- **`app/Http/Controllers/Api/CyberFeedController.php` & `routes/api.php`**:
  - Diferenciación de feeds:
    - **Cyber Feed (`/api/cyber/feed.json`)**: Muestra unidades Sale (`unidad_sale = true`), precio final con descuento (`price_uf`), precio de lista referencial (`reference_price_uf`), porcentaje de descuento (`discount_percent`) y vigencia de campaña.
    - **Product Feed Canónico (`/api/feed.json`)**: Para Google, Meta y agregadores generales. Muestra todas las unidades activas del catálogo exhibiendo estrictamente su **precio de lista** (`price_uf`), suprimiendo completamente descuentos y cualquier precio alternativo.
  - Caché de 5 minutos diferenciada por tipo de feed (`Cache-Control: public, max-age=300, stale-while-revalidate=60`).
  - Cabecera `ETag` con soporte condicional `If-None-Match` respondiendo `304 Not Modified`.
  - Filtros soportados: `?project=slug`, `?commune=slug`, `?availability=available|reserved|sold`, `?updated_since=ISO8601`, `?page=1`, `?per_page=100`.
- **`app/Console/Commands/GenerateCyberFeedCommand.php` & `routes/console.php`**: Comando `php artisan cyber:generate-feed` para exportación estática tanto del Cyber Feed (`storage/app/public/cyber/feed.json`) como del feed canónico de lista (`storage/app/public/feed.json`), programado cada 15 minutos en el scheduler de Laravel.
- **`frontend/`**:
  - `index.html` & `prerender-routes.mjs`: Incorporación de tags `<link rel="alternate" type="application/json">` en el `<head>` apuntando al Cyber Feed (`https://admin.ileben.cl/api/cyber/feed.json`) y al Product Feed Canónico (`https://admin.ileben.cl/api/feed.json`), propagados en el prerenderizado estático de rutas.
  - `public/.htaccess`: Regla de redirección 302 de `/(cyber/)?feed(.json)?` hacia `https://admin.ileben.cl/api/cyber/feed.json` y cabeceras HTTP `Link: <https://admin.ileben.cl/api/cyber/feed.json>; rel="alternate"; type="application/json"` en la respuesta de `index.html`.
  - `public/llms.txt` & `public/index.md`: Declaración explícita de las URLs del Cyber Feed y Product Feed para crawlers y agentes IA.
  - `src/pages/Home.jsx`: Alineación de `sku` en el schema estructurado JSON-LD (`schema.org/Product` y `RealEstateListing`) utilizando el SKU prioritario de la unidad.
- **`tests/Feature/CyberFeedApiTest.php`**: Suite completa de pruebas con 11 tests y 89 aserciones cubriendo respuesta 200 genérica y específica, estructura canónica, filtros, estados de disponibilidad, exclusión de unidades inválidas, revalidación condicional 304, autogeneración en creación/importación y comando CLI de SKUs con parámetro `--actualizar`.

### 🐛 Fix / 🎨 UI — Ajuste de altura e imagen 100% en Banner Hero

- **`frontend/src/pages/Home.jsx`**:
  - Adición de clase condicional `is-image` a `.video-home` cuando el banner hero es tipo imagen.
  - Asignación de clases `hero-picture` a `<picture>` y `hero-image` al elemento `<img>` para desacoplar su estilizado de las restricciones de video.
- **`frontend/src/styles/home.scss`**:
  - Implementación de reglas responsivas para `.hero-image` (`width: 100%`, `height: auto`, `aspect-ratio: auto`, `display: block`) permitiendo que la altura del contenedor se ajuste de forma natural a las dimensiones reales de la imagen sin distorsión ni márgenes forzados.
  - Desacoplamiento de `aspect-ratio: 920 / 1580` en vista móvil mediante selector `:not(.is-image)` para afectar exclusivamente al video.

## [1.10.1] - 2026-10-09

### 🐛 Fix / 🎨 UI — Modal Plantas Mobile y Menú de Contacto en Mobile

- **`frontend/src/components/PlantDetailDialog.jsx`**:
  - En viewport móvil (`<= 768px`), organización de los botones secundarios "Cerrar" y "Asesórate aquí" en una misma fila (`.plant-detail-dialog-actions-row`) ocupando el 50% de ancho cada uno, dejando el botón principal de reserva/disponibilidad en ancho completo abajo.
  - Implementación reactiva de `isMobile` mediante listener de `matchMedia` para responder dinámicamente a cambios de tamaño o rotación.
- **`frontend/src/styles/home.scss`**:
  - Estilos responsivos para `.plant-detail-dialog-actions-row` con flexbox y `flex: 1 1 0` por botón.
- **`frontend/src/components/SiteHeader.jsx`**:
  - Corrección de navegación móvil desde la página de contacto: eliminación de `data-drawer="close"` que interceptaba el evento nativo `click` con `stopPropagation()` en Web Awesome impidiendo la ejecución de `onClick` en React.
  - Cierre programático del drawer de navegación (`wa-page.hideNavigation()`) y provisión de URLs completas en `href` para todos los botones de navegación ("Home", "Plantas", "Asesorate aquí") asegurando transiciones SPA y navegación nativa inmediata.

## [1.10.0] - 2026-10-09

### ✨ Feature — Enlaces opcionales para banners en backend y frontend

- **`app/Filament/Pages/SiteSettings.php`**: Incorporación de campos administrables para enlaces opcionales en la pestaña **Banner** para el Hero del Home (`extra_settings.home_hero_link`, `extra_settings.home_hero_link_new_tab`) y el Hero de Contacto (`extra_settings.contact_hero_link`, `extra_settings.contact_hero_link_new_tab`).
- **`app/Models/SiteSetting.php`**: Exposición de los atributos `link` y `link_new_tab` en el payload público del método `forFrontend()` bajo `hero.home` y `hero.contact`, e inclusión de las claves en `filterSyncableExtraSettings()`.
- **`frontend/src/pages/Home.jsx`**: Renderizado de capa de enlace accesible (`.hero-banner-link-overlay`) sobre el banner principal cuando se configura un link, con soporte para apertura en nueva pestaña y preservación de parámetros UTM de sesión.
- **`frontend/src/styles/home.scss`**: Estilos para `.hero-banner-link-overlay` y cursor interactivo en `.video-home.has-link`.
- **`frontend/src/pages/Contact.jsx`**: Enlace opcional interactivo alrededor del banner/imagen de la página de contacto (`.contact-hero-link`) preservando UTMs de sesión.
- **`frontend/src/styles/contact.scss`**: Estilos para enlaces interactivos en banner de contacto.
- **`tests/Feature/SiteSettingFrontendConfigTest.php`**: Cobertura de pruebas para la resolución y serialización de los nuevos campos de enlace de banner.

## [1.9.74] - 2026-10-07

### ⚙️ Salesforce — Control de Sincronización Automática para Proyectos Inactivos

- **`app/Filament/Pages/SiteSettings.php`**:
  - Agregado switch `extra_settings.salesforce_sync_inactive_projects` en la pestaña **Salesforce**, sección **Leads** (activo por defecto con `default(true)` e inicialización en `mount()`).
  - Permite configurar globalmente si los contactos de proyectos inactivos deben sincronizarse automáticamente con Salesforce o solo guardarse localmente.
  - Implementado aviso visual dinámico (`Placeholder` reactivo en tiempo real con `Get $get`) que lista los proyectos actualmente inactivos (o confirma si todos están activos) y explica el efecto inmediato según el estado del switch.
- **`app/Models/SiteSetting.php`**:
  - Implementado helper `shouldSyncInactiveProjectsToSalesforce(): bool` (retorna `true` por defecto).
- **`app/Services/Salesforce/SalesforceCaseMapper.php`**:
  - Implementado `resolveProjectForSubmission(ContactSubmission $submission): ?Proyecto` para reutilizar de manera limpia la resolución de proyectos.
  - Incluida la columna `is_active` en las consultas de selección de `resolveProjectByName()` para asegurar la detección correcta del estado del proyecto.
- **`app/Jobs/CreateSalesforceCaseJob.php`**:
  - Evaluada la bandera `shouldSyncInactiveProjectsToSalesforce()` cuando `$syncTrigger === 'automatic'`.
  - Si el proyecto está inactivo y el switch está apagado: se omite el envío a Salesforce, se registra en `FlowLogMatrix` (`salesforce.job.inactive_project_skipped`), y se marca `salesforce_case_error = 'Omitido: Proyecto inactivo (sincronización automática desactivada).'`.
  - Las sincronizaciones manuales desde Filament (`$syncTrigger === 'manual'`) siguen permitidas aunque el proyecto esté inactivo.
- **`app/Filament/Resources/ContactSubmissions/ContactSubmissions/Tables/ContactSubmissionsTable.php`**:
  - Adaptada la columna `IconColumn` de Salesforce para mostrar ícono de advertencia (`heroicon-o-minus-circle` en color `warning`) y tooltip descriptivo cuando la sincronización fue omitida.
- **`tests/Feature/SalesforceSyncInactiveProjectsTest.php`**:
  - Pruebas automatizadas que verifican la omisión de sincronización automática cuando el switch está apagado, la ejecución normal cuando está encendido (por defecto), el envío normal en proyectos activos, y el funcionamiento de la sincronización manual sin bloqueos.

### 🎯 Marketing & API — Preservación Estricta de UTM Campaign en API y Canales No Seleccionados

- **`app/Http/Controllers/Api/ContactSubmissionController.php`**:
  - `enrichMarketingFields()` ahora verifica que la solicitud provenga del frontend (`isFrontendRequest()`) y que el canal esté explícitamente seleccionado en `extra_settings.sale_utm_campaign_channels` (`SiteSetting::isChannelEligibleForSaleUtmCampaign()`) antes de enriquecer o alterar `utm_campaign`.
  - Solicitudes que ingresan por la API directa (`POST /api/v1/contact-submissions`) o desde canales no seleccionados preservan intactos sus parámetros `utm_campaign`, sin sobreescrituras indebidas hacia la campaña de Sale en base de datos.
  - Implementado `isFrontendRequest()` y `resolveAllowedFrontendHosts()` para validar origen y referer contra dominios autorizados del sitio.
- **`app/Models/SiteSetting.php`**:
  - Implementado método helper `isChannelEligibleForSaleUtmCampaign(?ContactChannel $channel): bool` para centralizar la verificación de elegibilidad de sobreescritura de campaña Sale según `extra_settings.sale_utm_campaign_channels`.
- **`app/Services/Salesforce/SalesforceCaseMapper.php`**:
  - `shouldOverrideCampaignForSale()` ahora valida la elegibilidad del canal a través de `SiteSetting::isChannelEligibleForSaleUtmCampaign()`.
  - `resolveUtmCampaign()` no cae en `sale_utm_campaign` como fallback cuando el canal no es elegible, respetando los valores por defecto generales o preservando la campaña enviada.
- **`tests/Feature/ContactSubmissionApiTest.php`**:
  - Pruebas automatizadas validando: no sobreescritura cuando la petición viene por API, no sobreescritura en canales no seleccionados desde el front, y sobreescritura correcta cuando la petición es del front en un canal elegible con evento Sale activo. Total: 11 tests pasando.

## [1.9.72] - 2026-10-06

### 🔄 Salesforce OAuth — Auto-recuperación de Recursos y Versión en Caché y DB

- **`app/Services/Salesforce/SalesforceService.php`**:
  - Implementado `ensureResourcesLoaded()`: restaura `version` y `resources` desde DB backup (`SiteSetting.extra_settings`) hacia el caché de Forrest cuando se limpian o expiran, o los consulta directamente a Salesforce (`Forrest::versions()` y `Forrest::resources()`).
  - `tryAutoReconnect()`: restaura `version` y `resources` del backup de DB antes de llamar a `Forrest::refresh()`, invoca `ensureResourcesLoaded()` y actualiza el backup completo.
  - `updateTokenBackup()`: persiste `version_cache_backup` y `resources_cache_backup` junto con tokens de acceso y refresh rotados en `SiteSetting.extra_settings`.
  - `proactiveRefresh()`: llama preventivamente a `ensureResourcesLoaded()` para asegurar disponibilidad de recursos tras refresh de token.
  - `executeWithTokenProtection()`: invoca preventivamente `ensureResourcesLoaded()` y captura `MissingResourceException` para recargar recursos de Forrest y reintentar la operación automáticamente sin requerir reconexión manual.
  - `getCreatableLeadFields()`: envuelto `Forrest::describe('Lead')` con `executeWithTokenProtection()` para garantizar disponibilidad continua.
- **`app/Http/Controllers/SalesforceOAuthController.php`**:
  - En `callback()`, almacena inmediatamente `version_cache_backup` y `resources_cache_backup` en `SiteSetting.extra_settings` al completar la conexión OAuth inicial.
- **`tests/Feature/SalesforceProactiveRefreshTest.php` & `SalesforceOAuthControllerTest.php`**:
  - Tests unitarios y de integración para la persistencia y auto-recuperación transparente ante pérdida de claves de recursos y versión en caché.

## [1.9.71] - 2026-10-05

### 🚀 Frontend & API — Priorización estricta de "Entrega inmediata" como etapa

- **`frontend/src/utils/stageAlias.js`**:
  - `resolveStageAlias()` ahora recibe el flag opcional `entregaInmediata` y prioriza inmediatamente devolver `"Entrega inmediata"` antes de cualquier resolución por slug de proyecto o mapa de etapas.
  - Se añade retorno inmediato de `"Entrega inmediata"` cuando la clave canónica normalizada es `"entrega_inmediata"`.
- **`frontend/src/pages/Home.jsx`**:
  - Al procesar el listado de plantas, se mapea `proyectoEntregaInmediata` y se fuerza `proyectoEtapa` a `"Entrega inmediata"` si el proyecto tiene el flag `entrega_inmediata` activo.
- **`frontend/src/components/PlantsGrid.jsx` & `frontend/src/components/PlantDetailDialog.jsx`**:
  - Insignia de etapa visible tanto si existe `proyectoEtapa` como si `proyectoEntregaInmediata` es verdadero, pasando dicho flag a `resolveStageAlias()`.
- **`app/Http/Controllers/Api/PlantController.php` & `ProyectoController.php`**:
  - En respuestas públicas de plantas (`formatPlantResponse`) y proyectos (`index` y `show`), el campo `etapa` retorna `"Entrega inmediata"` siempre que `entrega_inmediata` sea verdadero, omitiendo la etapa interna seleccionada.
  - En `locationFilters`, las opciones de entrega incluyen `"Entrega inmediata"` cuando hay proyectos activos con entrega inmediata.
  - En el filtro de catálogo de plantas, la búsqueda por entrega incluye proyectos con `entrega_inmediata = true` cuando se filtra por entrega inmediata.
- **`tests/Feature/Api/ProyectoEntregaInmediataEtapaTest.php`**:
  - Pruebas automatizadas validando la resolución prioritaria de `"Entrega inmediata"` en endpoints de proyectos, plantas y filtros de ubicación.

## [1.9.70] - 2026-10-05

### 🔐 Seguridad y Permisos — Edición de Valores y Descuentos reservada a Admin y Super Admin

- **`app/Models/User.php`**:
  - Implementado `isSuperAdmin()` para reconocer roles (`super_admin`, `super admin`, `super-admin`) y `user_type`.
  - Actualizado `isAdmin()` para incluir automáticamente `isSuperAdmin()`.
  - Implementado `canManageFinancialValues()` como helper de autorización para valores financieros y descuentos.
- **`app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`**:
  - Los campos de la sección "Descuentos y valores" (`valor_reserva_exigido_defecto_peso`, `valor_reserva_exigido_min_peso`, `descuento_defecto_cotizacion_web`, `descuento_maximo_unidad`, `descuento_iva`) ahora son editables exclusivamente por administradores y super administradores.
  - Se eliminó el bloqueo hardcodeado de `valor_reserva_exigido_min_peso` permitiendo su edición para admin/super admin, quedando deshabilitado para el resto de usuarios.
- **`app/Filament/Resources/Plants/Schemas/PlantForm.php`**:
  - `precio_base`, `precio_lista`, `priorizar_descuentos`, `descuento_defecto_cotizacion_web`, `descuento_maximo_unidad` y `descuento_iva` ahora son editables exclusivamente por administradores y super administradores.
  - Se removió el bloqueo estático `disabled()->dehydrated(false)` de `precio_lista`, permitiendo su edición y guardado por admin/super admin, manteniéndose deshabilitado para otros perfiles.
- **`app/Filament/Resources/Users/`**:
  - Se agregó `super_admin` (`Super Administrador`) como opción en `UserForm` y visualización con filtros en `UsersTable`.
  - Actualizado `RolesAndPermissionsSeeder` para registrar el rol `super_admin`.
- **`tests/Feature/FinancialValuesAndDiscountsAuthorizationTest.php`**:
  - Suite de pruebas completa verificando permisos de edición en formularios de Proyecto y Planta para admin y super admin, así como bloqueo en modo deshabilitado para usuarios sin privilegios administrativos.

## [1.9.69] - 2026-10-05

### 🌐 Salesforce & API — Fallback robusto para utm_site y Website (web de origen / admin.ileben.cl)

- **`app/Services/Salesforce/SalesforceCaseMapper.php`**:
  - Implementado `resolveUtmSite()` y normalizador `cleanHostOrDomain()`.
  - Asegura que `UTM_Site_P_gina_de_origen__c` y `Website` siempre se envíen en el payload de Salesforce Lead con la jerarquía de fallback solicitada:
    1. Valor explícito de `utm_site` en el formulario/datos.
    2. Web de origen del contacto: dominio del canal asociado (`domain_patterns`), campos web/referrer (`website`, `site`, `referrer`, etc.) o `utm_site_default`.
    3. En su defecto: `admin.ileben.cl` (URL del backend/administración).
- **`app/Http/Controllers/Api/ContactSubmissionController.php`**:
  - `enrichMarketingFields()` y `resolveRequestSourceSite()` ahora consideran el canal resuelto (`ContactChannel`) y aplican el fallback ordenado para almacenar siempre `utm_site` en `contact_submissions.fields`.
- **`tests/Unit/Salesforce/SalesforceCaseMapperTest.php`**:
  - Tests unitarios verificando: preservación de `utm_site` explícito, fallback a dominio del canal, fallback a `referrer`/web y fallback final a `admin.ileben.cl`.

### 🪵 Logging & Fix — Visibilidad de error en títulos de Log Viewer y eliminación de Genero__c forzado

- **`app/Services/Salesforce/SalesforceService.php`**:
  - `extractSalesforceExceptionDetails()` calcula `salesforce_error_summary` (`[errorCode] message`).
  - Los mensajes principales de `Log::error()` en `createLead()` y `updateLead()` ahora incluyen el resumen visible directamente en el título (`Salesforce: Error creando Lead no recuperable - [FIELD_CUSTOM_VALIDATION_EXCEPTION: X Flujo: ...]`), permitiendo identificar inmediatamente la falla desde la lista del Log Viewer sin tener que inspeccionar el JSON de contexto.
- **`app/Jobs/CreateSalesforceCaseJob.php`**:
  - `FlowLogMatrix::write('salesforce.job.lead_error', ...)` ahora incluye el resumen detallado en el título principal del log.
- **`app/Services/Salesforce/SalesforceCaseMapper.php`**:
  - Se eliminan los valores hardcodeados `'GenderIdentity' => 'OTRO'` y `'Genero__c' => 'OTRO'`. Ahora solo se envían si vienen expresamente presentes en los datos del formulario, evitando el fallo de validación de flujos de Salesforce cuando actualiza cuentas preexistentes (`INVALID_FIELD_FOR_INSERT_UPDATE: Account: bad field names on insert/update call: Genero__pc`).

## [1.9.67] - 2026-10-05

### ⚡ Artisan — Comando de auditoría y sincronización de claves internas en canales de contacto

- **`app/Console/Commands/SyncContactFormFieldsKeysCommand.php`**:
  - Nuevo comando `php artisan contact:sync-form-fields-keys` para revisar y corregir automáticamente la `key` (clave interna) de los `form_fields` configurados en cada canal de contacto (`ContactChannel`) y opcionalmente global (`SiteSetting`).
  - Utiliza `SalesforceCaseMapper::defaultKeyForPayloadField()` y `SalesforceCaseMapper::normalizeInternalKey()` para deducir la clave canónica correcta según el campo de Salesforce asignado o etiqueta del campo.
  - Previene colisiones de claves internas duplicadas dentro del mismo formulario generando sufijos ordenados (`campo_2`, etc.).
  - Soporta modo `--dry-run` para previsualizar diferencias en formato tabla sin alterar la base de datos y flag `--include-global` para revisar también `SiteSetting::current()->contact_form_fields`.
- **`tests/Feature/SyncContactFormFieldsKeysCommandTest.php`**:
  - Tests unitarios cubriendo detección, dry-run, reparación en base de datos y prevención de duplicados.

## [1.9.66] - 2026-10-05

### 🪵 Logging & Resilience — Extracción de errores array REST de Salesforce y fallback ante Lead convertido

- **`app/Services/Salesforce/SalesforceService.php`**:
  - `extractSalesforceExceptionDetails()` ahora procesa el formato de error nativo en array de Salesforce REST API (`[{"message": "...", "errorCode": "...", "fields": [...]}]`), extrayendo `salesforce_error_code`, `salesforce_error_message` y `salesforce_error_fields`.
  - Soporte de rebobinado de stream (`rewind()`) y extracción alternativa mediante regex para capturar respuestas JSON embebidas en excepciones de clientes HTTP (Guzzle).
- **`app/Jobs/CreateSalesforceCaseJob.php`**:
  - Soporte para error `CANNOT_UPDATE_CONVERTED_LEAD` ("cannot reference converted lead"): cuando un Lead ya fue convertido en Salesforce a Cuenta/Contacto/Oportunidad, el job detecta este bloqueo y realiza fallback automático creando un nuevo Lead en lugar de dejar el contacto trabado en error permanente.
  - Registro enriquecido en `FlowLogMatrix` y campo `salesforce_case_error` detallando `errorCode: message (campos: ...)`.
- **`tests/Feature/ContactSubmissionSalesforceUpdateSyncTest.php`**:
  - Tests unitarios cubriendo fallback automático ante `CANNOT_UPDATE_CONVERTED_LEAD` y formato de detalle de error parseado desde array JSON de Salesforce.

## [1.9.64] - 2026-10-05

### ✨ Feat — Auto-completado de clave interna y slug con validación anti-duplicados

- **`app/Services/Salesforce/SalesforceCaseMapper.php`**:
  - Implementación de `normalizeInternalKey(?string $label)` para generar claves internas limpias en formato `snake_case` a partir de etiquetas de usuario.
  - Implementación de `defaultKeyForPayloadField(?string $salesforceField)` para resolver automáticamente la clave interna correspondiente a partir del campo seleccionado de Salesforce.
- **`app/Filament/Pages/SiteSettings.php`**:
  - Auto-prellenado reactivo de la **Clave interna (`key`)** al escribir la **Etiqueta (`label`)** en `getContactFormFieldsSchema()`, deduciendo inmediatamente el campo en el payload de Salesforce vía `SalesforceCaseMapper`.
  - Auto-prellenado inverso de la clave interna al seleccionar un campo de Salesforce si la clave está vacía.
  - Añadida validación `->distinct()` en la clave interna dentro del Repeater para impedir claves duplicadas entre campos del formulario.
- **`app/Filament/Resources/ContactChannels/Schemas/ContactChannelForm.php`**:
  - Auto-prellenado reactivo del **Slug** a partir del **Nombre visible** del canal al estar vacío.
- **`tests/Unit/Salesforce/SalesforceCaseMapperTest.php`**: Pruebas unitarias para `normalizeInternalKey` y `defaultKeyForPayloadField`.

## [1.9.63] - 2026-10-05

### 🐛 Fix — Búsqueda por RUT y email en tabla de contactos (`ContactSubmissionsTable`)

- **`app/Filament/Resources/ContactSubmissions/ContactSubmissions/Tables/ContactSubmissionsTable.php`**:
  - Implementación de `searchUsing()` y `applySearchQuery()` para búsqueda en tiempo real en la tabla de Filament.
  - Búsqueda normalizada por RUT capaz de coincidir sin importar si el usuario o la base de datos usan puntos o guión (`12.345.678-5`, `12345678-5`, `123456785` o parciales como `12345678`).
  - Búsqueda por email en columna directa y dentro del JSON `fields`.
  - Búsqueda ampliada a `name`, `phone` y variantes formateadas de RUT en campos JSON.
  - Fallback en `resolveDynamicFieldValue()` hacia atributos directos del modelo (`rut`, `email`, `name`, `phone`).
- **`tests/Feature/ContactSubmissionsSearchTest.php`**: 8 pruebas unitarias y de integración Livewire validando coincidencia exacta, parcial, con/sin formato, campos JSON y búsqueda en la tabla Filament.

## [1.9.62] - 2026-10-05

### ✨ Feat — Actualización de Leads en Salesforce y habilitación de edición en Filament

- **`app/Filament/Resources/ContactSubmissions/ContactSubmissions/ContactSubmissionResource.php`**: Se remueve la restricción que impedía editar un contacto una vez sincronizado con Salesforce (`salesforce_case_id` no nulo sin errores), permitiendo la edición continua a administradores y usuarios de marketing.
- **`app/Services/Salesforce/SalesforceService.php`**: Se implementa el método `updateLead(string $leadId, array $payload)` utilizando `Forrest::sobjects("Lead/{$leadId}", ['method' => 'patch', ...])` con sanitización de campos y reintentos ante campos inaccesibles.
- **`app/Jobs/CreateSalesforceCaseJob.php`**: Ahora verifica si el envío ya cuenta con `salesforce_case_id`; en caso afirmativo invoca `updateLead()`. Si el registro fue eliminado en Salesforce (error 404 / entity is deleted), realiza fallback a `createLead()`.
- **`app/Filament/Actions/ResyncSalesforceLeadAction.php`**: El diálogo modal y la notificación de éxito son ahora dinámicos, distinguiendo si se actualizará un Lead existente o se creará uno nuevo.
- **`app/Filament/Resources/ContactSubmissions/ContactSubmissions/Pages/EditContactSubmission.php`**: Se añade el hook `afterSave()` para sincronizar automáticamente los cambios hacia Salesforce en segundo plano cuando el contacto ya cuenta con ID de Lead.
- **`tests/Feature/ContactSubmissionSalesforceUpdateSyncTest.php`**: Tests automatizados para verificar actualización con `updateLead`, creación con `createLead`, fallback ante 404 y permisos de edición.

## [1.9.61] - 2026-10-04

### 📦 Dependencies — Actualización de Web Awesome Pro a v3.14.0

- **`frontend/package.json`**: Actualización de `@web.awesome.me/webawesome-pro` a `^3.14.0`.

## [1.9.60] - 2026-10-04

### 🐛 Fix — Migración de propiedad deprecada `size="small"` en `wa-button`

- **`frontend/src/pages/Home.jsx`**: Se actualiza el atributo `size="small"` a `size="s"` en los botones de ordenamiento de la barra de herramientas de plantas (`Nombre`, `Precio`, `Mejor oferta`), eliminando la advertencia de obsolescencia de Web Awesome (`[wa-button] size="small" is deprecated. Use size="s" instead`).

## [1.9.59] - 2026-10-02

### 🐛 Fix — Preservación de decimales exactos en descuentos (detalle y tooltip)

- **`frontend/src/components/PlantDetailDialog.jsx`**: Se revierte el redondeo forzado en los badges de detalle ("Dcto. IVA", "Dcto. Unidad" y "Dcto. Total") y tooltip, mostrando los valores decimales exactos (ej. `17.98%`) en lugar de redondear a `18%`.
- **`frontend/src/components/PlantsGrid.jsx`**: El tooltip del sello de descuento ahora muestra los valores exactos de IVA y unidad sin redondear a 1 decimal.
- **`frontend/src/pages/Home.jsx`**: `totalDiscountPercentage` conserva precisión de 2 decimales para evitar cálculo distorsionado de precios y descuentos activos.

## [1.9.58] - 2026-10-02

### 🐛 Fix — Inconsistencia en formato de descuentos (tooltip vs. detalle)

- **`frontend/src/components/PlantDetailDialog.jsx`**: Los badges de "Dcto. IVA" y "Dcto. Unidad" en la sección de detalles ahora usan `ivaDiscountFormatted`/`unitDiscountFormatted` (`.toFixed(1)`) igual que el tooltip del sello, eliminando la inconsistencia donde el tooltip mostraba `18.0%` y los badges mostraban `17.98%` para el mismo valor.

## [1.9.57] - 2026-10-02

### 🐛 Fix — Campos excluidos de sincronización se preservan en sync desde producción

- **`app/Services/ProductionSync/ProductionSyncService.php`**: En modo `overwrite` del `syncSiteSettings`, se preservan ahora **todas las claves `salesforce_sync_*`** del `extra_settings` local (además de `salesforce_oauth` que ya se preservaba). Esto incluye `salesforce_sync_plants_excluded_fields`, `salesforce_sync_projects_excluded_fields`, y cualquier otra clave futura con ese prefijo. Sin este fix, al sincronizar en modo overwrite desde producción, los campos excluidos configurados localmente se borraban porque `filterSyncableExtraSettings` los excluye correctamente del payload (son config de entorno), pero el overwrite reemplazaba todo.
- **`tests/Feature/Feature/ProductionSync/SyncSiteSettingsExcludedFieldsTest.php`**: 4 tests nuevos que verifican la preservación en modo `update` y `overwrite`, con y sin `salesforce_oauth`.

## [1.9.56] - 2026-10-02

### 🏷️ Jerarquía de Orden por Descuentos y Orden Predeterminado en SiteSettings

- **Jerarquía de Descuentos en Frontend y API (`frontend/src/pages/Home.jsx`, `app/Http/Controllers/Api/PlantController.php`)**:
  - Implementado orden prioritario de plantas según descuentos: primero unidades con Descuento IVA + Descuento Comercial (`dcto iva + dcto`), luego unidades con solo Descuento IVA (`solo dcto iva`), y finalmente las demás unidades (con descuento comercial solo o sin descuento).
  - Dentro de cada nivel de prioridad se ordenan de forma descendente por descuento total y ascendente por precio final.
  - Sincronizado en el cliente (`getOfferTier` en `Home.jsx`) para el orden interactivo por "Mejor oferta".
- **Configuración de Orden Inicial en Panel Administrativo (`app/Filament/Pages/SiteSettings.php`, `app/Models/SiteSetting.php`)**:
  - Incorporado selector `extra_settings.plants_default_order` en Información Básica para elegir el orden inicial predeterminado: Descuentos (`discounts`), Proyecto (`project`), Nombre de planta (`plant_name`), Al azar (`random`), Menor precio (`price_asc`) o Mayor precio (`price_desc`).
  - Expuesto el parámetro `plants_default_order` en la respuesta de configuración para frontend (`SiteSetting::forFrontend`).

## [1.9.55] - 2026-10-01

### 🔗 Persistencia de Preview Token en Enlaces y Navegación del Frontend

- **Utilidad `previewToken` (`frontend/src/utils/previewToken.js`)**:
  - Creada utilidad centralizada para obtener (`getActivePreviewToken`), anexar (`appendPreviewTokenToUrl`) y sincronizar en barra de direcciones (`syncPreviewTokenToCurrentUrl`) el token de preview (`preview_token`).
  - Almacena el token en `sessionStorage` (`ileben_preview_token`) para conservarlo incluso ante recargas o enlaces directos, e impide la fuga de tokens hacia dominios externos de terceros.
- **Servicios y Clientes API (`frontend/src/lib/api.js`, `frontend/src/services/siteConfig.js`)**:
  - Actualizados para resolver el token de preview activo desde la utilidad unificada en vez de consultar únicamente `window.location.search`.
- **Navegación e Interfaz (`frontend/src/App.jsx`, `frontend/src/pages/Home.jsx`, `frontend/src/components/SiteHeader.jsx`, `frontend/src/components/SiteFooter.jsx`, `frontend/src/components/PlantDetailDialog.jsx`)**:
  - `navigate` en `App.jsx` preserva automáticamente el token activo en cada cambio de ruta con `history.pushState` y re-sincroniza la URL actual tras eventos `popstate`.
  - Enlaces de cabecera (`SiteHeader`) y pie de página (`SiteFooter`) conservan el token en navegación interna y botones de asesoría.
  - Apertura y cierre del modal de detalle de planta (`Home.jsx: openPlantDetail`, `handleClosePlantDetail`) mantienen el parámetro `preview_token` en `window.history.pushState` y `replaceState`.
  - Migas de pan (breadcrumbs) y enlaces de contacto interno en modal de detalle (`PlantDetailDialog`) anexan el token para evitar perder el modo preview durante testing.

## [1.9.54] - 2026-10-01

### 🎨 Filtros con Estilo Glass y Toolbar de Ordenamiento de DEV

- **Estilo Glass en Filtros (`frontend/src/styles/home.scss`, `frontend/src/pages/Home.jsx`)**:
  - Aplicado estilo glass idéntico al navbar (`.site-header`) en `.filters-details::part(base)` con `backdrop-filter: blur(8px)`, superficie con color-mix al 90%, borde sutil y transición suave.
  - La tarjeta interna `.filters-card` se configuró en `appearance="plain"` con fondo transparente para que el efecto glass del acordeón luzca limpio y consistente tanto en modo claro como oscuro.
- **Toolbar de Ordenamiento (`frontend/src/pages/Home.jsx`, `frontend/src/styles/home.scss`, `app/Http/Controllers/Api/PlantController.php`)**:
  - Incorporado componente `.plants-toolbar` portado desde branch `dev` con soporte de ordenamiento interactivo (Nombre ASC/DESC, Precio ASC/DESC y Mejor Oferta ASC/DESC).
  - Implementado ordenamiento tanto en servidor (`sort_by` y `sort_direction` en API) como en cliente con `totalDiscountPercentage` y `Intl.Collator('es-CL')`, asegurando que unidades con mayores descuentos conjuntos aparezcan en la primera página y no queden relegadas por la paginación.
  - El toolbar adopta la misma estética glassmorphism del navbar para mantener cohesión visual.

## [1.9.53] - 2026-10-01

### 🏷️ Redirección de Contacto a Home Filtrado durante Evento Sale

- **Validación de Fechas de Evento Sale (`frontend/src/utils/saleEventSchema.js`)**:
  - Incorporada función `isSaleEventActiveByDate(config)` para determinar si el evento Sale está activo verificando la bandera `evento_sale` y el rango temporal configurado (`sale_event_start_date` y `sale_event_end_date`).
- **Formulario de Contacto (`frontend/src/pages/Contact.jsx`)**:
  - Al completar exitosamente el formulario durante un evento Sale activo, se genera automáticamente la URL filtrada con el proyecto y/o comuna seleccionados (`/f/proyectos/{slug}/comunas/{slug}`).
  - Se muestra mensaje de confirmación y tras 1.8 segundos se redirige al usuario hacia el catálogo filtrado con `onNavigate`.
  - Agregado `slugifySegment` para estandarizar los slugs de navegación.
  - Implementada limpieza de temporizador en desmontaje de componente mediante `redirectTimeoutRef`.

## [1.9.52] - 2026-09-25

### 📱 Ajuste de Aspect Ratio de Video Hero en Mobile a 920x1580

- **Estilos del Home (`frontend/src/styles/home.scss`)**:
  - Actualizado `aspect-ratio` en `.video-home .hero-video` para pantallas móviles (`max-width: 768px`) a `920 / 1580` (46:79) para evitar recortes con el video vertical.

## [1.9.51] - 2026-09-25

### 🎬 Ajuste de Aspect Ratio de Video Hero a 1920x768

- **Estilos del Home (`frontend/src/styles/home.scss`)**:
  - Actualizado `aspect-ratio` en `.video-home .hero-video` a `1920 / 768` (2.5:1) para coincidir exactamente con las dimensiones del video y prevenir recorte superior e inferior.
  - Ajustado `.hero-video-poster` con `object-fit: cover` para una transición limpia con el reproductor de video.

## [1.9.50] - 2026-09-25

### 🔄 Sincronización de Estado Activo/Inactivo en Plantas desde Salesforce

- **Servicio Salesforce (`app/Services/Salesforce/SalesforceService.php`)**:
  - Removido el filtro fijo `IsActive = true` en la consulta SOQL a `Product2` para permitir traer tanto unidades activas como inactivas (`IsActive = true/false`).
  - Agregado campo `IsActive` en la selección SOQL y mapeo booleano `is_active`.
- **Acción de Sincronización (`app/Filament/Actions/SyncPlantsAction.php`)**:
  - Mapeado el campo `is_active` en la creación y actualización de registros locales respetando el valor devuelto por Salesforce.
  - Agregado `is_active` a las opciones configurables de campos actualizables (`UPDATABLE_PLANT_FIELD_OPTIONS`).
- **Pruebas (`tests/`)**:
  - Agregadas pruebas unitarias y de integración para verificar la sincronización y persistencia de `is_active` (`true`/`false`).

## [1.9.49] - 2026-09-24

### 📦 Registro del Componente Checkbox de Web Awesome

- **Inicialización de Web Awesome (`frontend/src/services/webAwesome.js`)**:
  - Importados explícitamente los componentes `checkbox.js` y `checkbox-group.js` de `@web.awesome.me/webawesome-pro`.
- **Formulario de Contacto (`frontend/src/pages/Contact.jsx`)**:
  - Habilitado listener `onwa-change` para el componente web `<wa-checkbox>`.

### 📋 Checkbox de Bases Legales Obligatorio en Formulario de Contacto

- **Formulario de Contacto (`frontend/src/pages/Contact.jsx`)**:
  - Incorporada casilla `<wa-checkbox>` para confirmar "He leído las bases legales" antes de enviar el formulario.
  - Validación en cliente para deshabilitar botón y exigir marcado antes de despachar mensaje.

### 💄 Unificación de Fila para Dcto Total y Precio de Reserva

- **Modal de Detalle (`frontend/src/components/PlantDetailDialog.jsx`)**:
  - Incorporado un único separador `<wa-divider>` que abarca todo el ancho encima de `Dcto. Total` y `Precio de Reserva`, permitiendo que ambos elementos se ubiquen en la misma fila del grid.

### 🏷️ Soporte y Ordenamiento con Descuento IVA en Filament y API

- **Tabla de Plantas en Filament (`app/Filament/Resources/Plants/Tables/PlantsTable.php`)**:
  - Incorporada columna `% Dcto. IVA` (badge morado, ordenable).
  - Actualizado el ordenamiento de `precio_final` para incluir la suma de `descuento_iva` en `$orderByTotalDiscount`.
- **API de Plantas y Proyectos (`app/Http/Controllers/Api/PlantController.php`, `app/Http/Controllers/Api/ProyectoController.php`)**:
  - Actualizada la ordenación por precio calculado en `PlantController` para considerar `descuento_iva`.
  - Añadido `descuento_iva` a campos por defecto y saneamiento numérico en `ProyectoController`.

### 🏷️ Desglose de Descuentos en Modal de Planta y Aplicación de Descuento Total al Precio

- **Modal de Detalle (`frontend/src/components/PlantDetailDialog.jsx`)**:
  - Incorporados badges de desglose en el `wa-grid` de detalles: `Dcto. IVA` (brand), `Dcto. Unidad` (danger) y `Dcto. Total` (warning).
- **Cálculo de Precios y Descuento Total (`frontend/src/pages/Home.jsx`, `app/Http/Controllers/Api/Concerns/EnrichesPlantPayload.php`, `app/Models/Plant.php`)**:
  - El precio final y precio seleccionado aplican el porcentaje de descuento total (`descuentoUnidad + descuentoIva`) sobre `precio_lista`.
  - En la API backend, `resolveApiDiscountPercentage` y `resolveFinalPrice` suman `descuento_iva` al porcentaje comercial de la unidad.

## [1.9.44] - 2026-09-24

### 🏷️ Eliminación de Fallback de Porcentaje por Comparación de Precios

- **Frontend (`frontend/src/pages/Home.jsx`)**:
  - Eliminado el cálculo residual de porcentaje a partir de diferencias entre `precio_lista` y `precio_base`/`precio_final`.
  - El porcentaje de descuento de la unidad utiliza estrictamente `porcentajeAplicado` (`descuento_maximo_unidad` o `descuento_defecto_cotizacion_web`), con fallback estricto en `0`.
- **API Backend (`app/Http/Controllers/Api/Concerns/EnrichesPlantPayload.php`, `app/Models/Plant.php`)**:
  - Confirmado que los métodos de resolución de porcentaje leen exclusivamente la configuración del proyecto y tienen fallback en `0.0`.

## [1.9.43] - 2026-09-24

### 🏷️ Corrección de Cálculo del Descuento de Unidad en Frontend

- **Mapeo de Plantas (`frontend/src/pages/Home.jsx`, `frontend/src/components/PlantsGrid.jsx`, `frontend/src/components/PlantDetailDialog.jsx`)**:
  - Corregido el origen del descuento de unidad para leer directamente `porcentajeAplicado` (`descuento_maximo_unidad` o `descuento_defecto_cotizacion_web` configurado en el proyecto) en lugar de deducir un porcentaje residual a partir de `precio_base` fijo.
  - Ahora el sello de descuento de unidad y el sello consolidado reflejan fielmente el porcentaje comercial activo del proyecto (6% u 8%).

## [1.9.42] - 2026-09-24

### 🌐 Mensajes de Validación en Español y Regla `in` de Código de Comercio Transbank

- **Formulario de Proyecto (`app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`)**:
  - Incorporado mensaje personalizado explícito `validationMessages(['in' => 'El código de comercio seleccionado no es válido o no está configurado en Transbank.'])` en el selector `transbank_commerce_code`.
- **Localización (`lang/es/validation.php`)**:
  - Creado archivo de traducción de validación en español con todas las reglas nativas de Laravel, eliminando el error genérico `validation.in` por mensajes descriptivos en español.

## [1.9.41] - 2026-09-24

### 🏷️ Desglose Visual de Descuento IVA y Descuento de Unidad en Frontend

- **Componentes y Vistas (`frontend/src/components/PlantsGrid.jsx`, `frontend/src/components/PlantDetailDialog.jsx`, `frontend/src/pages/Home.jsx`)**:
  - Enriquecido `mapPlant` con `descuentoIva`, `hasIvaDiscount` y cálculo consolidado `totalDiscountPercentage`.
  - Cuando el descuento IVA está activo (`descuentoIva > 0`):
    - Se añaden 2 sellos superiores: a la izquierda el descuento de IVA (`IVA X%`) y a la derecha el descuento de la unidad (`Unidad Y%`).
    - El sello principal `discount-seal` muestra la suma consolidada de ambos descuentos (`X + Y% descto.`).
  - Cuando el descuento IVA está inactivo (`descuentoIva <= 0`):
    - Muestra únicamente el sello estándar con el porcentaje de descuento de la unidad.
- **Estilos SCSS (`frontend/src/styles/home.scss`)**:
  - Agregadas clases `.discount-seal-container`, `.discount-sub-seals` y `.discount-sub-seal` con variantes temáticas (`--iva` y `--unit`) y soporte responsive completo.
- **Backend API (`app/Http/Controllers/Api/Concerns/EnrichesPlantPayload.php`)**:
  - Incorporado campo `descuento_iva` en `buildPlantPayload` y `buildCompactPlantPayload`.

## [1.9.40] - 2026-09-24

### 📦 Instalación de Skills Web Awesome Pro (`webawesome` y `webawesome-design`)

- **Skills de Agentes (`.agents/skills/webawesome/`, `.agents/skills/webawesome-design/`)**:
  - Instalados los skills oficiales de Web Awesome Pro v3.13.0 desde el paquete `@web.awesome.me/webawesome-pro`.
  - `webawesome`: Referencia completa de componentes, props, slots, eventos y utilidades.
  - `webawesome-design`: Guía de diseño de interfaces, layout (`<wa-page>`), tokens de diseño (`--wa-*`), temas y paletas.

## [1.9.39] - 2026-09-24

### ℹ️ Mensaje de Información de Proyectos Inactivos y Filtro de Estado en Panel Filament

- **Tabla de Proyectos (`app/Filament/Resources/Proyectos/Tables/ProyectosTable.php`)**:
  - Incorporada descripción dinámica (`Table::description()`) que advierte visualmente si existen proyectos inactivos, listando sus nombres específicos e indicando que sus plantas asociadas no se muestran en el catálogo público ni en la API.
  - Añadido `TernaryFilter` para filtrar proyectos por estado (`Todos`, `Solo activos`, `Solo inactivos`).

## [1.9.38] - 2026-09-24

### 🏷️ Corrección de Visibilidad de Plantas durante Eventos Sale en Frontend

- **Mapeo de Propiedades y Filtro de Visibilidad (`frontend/src/pages/Home.jsx`)**:
  - Incorporadas propiedades `porcentajeMaximoUnidad` y `unidadSale` en el transformador `mapPlant`.
  - Corregido el predicado de `visiblePlants` en eventos sale para preservar unidades marcadas con `unidad_sale` o con porcentajes de descuento válidos (`descuentoMaximoUnidad`, `discountPercentage`, `porcentajeAplicado`), evitando el vaciado erróneo del catálogo cuando `evento_sale` está activo.

## [1.9.37] - 2026-09-24

### 🔀 Estrategias de Sincronización desde Producción: Actualizar, Sobrescribir o Saltar

- **Estrategias de Resolución de Conflictos (`app/Services/ProductionSync/ProductionSyncService.php`)**:
  - Implementado parámetro `$mode` con tres estrategias seleccionables para la sincronización de `SiteSetting`, `Proyecto`, `Asesor` y `Plant`:
    - `update` (por defecto): Actualiza campos locales combinando cambios y crea registros nuevos. En `SiteSetting` fusiona recursivamente `extra_settings`.
    - `overwrite`: Reemplaza la totalidad de atributos locales por los datos de producción y crea nuevos registros (respetando credenciales OAuth locales).
    - `skip`: Conserva intactos todos los registros locales existentes que coincidan por ID de Salesforce / Singleton y solo inserta registros que no existan localmente.
- **Interfaz Filament y Selector de Modo (`app/Filament/Actions/SyncFromProductionAction.php`, `app/Jobs/RunProductionSyncJob.php`)**:
  - Agregado campo `Radio::make('mode')` en el modal de sincronización con descripciones claras de cada comportamiento.
  - El job de fondo y síncrono `RunProductionSyncJob` propaga la opción elegida al servicio y al registro de logs/progreso en tiempo real.
- **Comando Artisan CLI (`app/Console/Commands/SyncFromProductionCommand.php`)**:
  - Incorporada opción `--mode=update|overwrite|skip` en `php artisan production:sync`.
- **Pruebas Automatizadas (`tests/Unit/Services/ProductionSyncServiceTest.php`)**:
  - Añadidas pruebas unitarias que verifican la integridad de datos bajo el modo `skip`, confirmando el aislamiento de registros locales preexistentes y la creación exclusiva de nuevos registros.

## [1.9.36] - 2026-09-24

### 🔄 Sincronización Selectiva desde Producción, Soporte Total de Descuentos/Pagos y Unidad Sale

- **Selección de Entidades en Filament y CLI (`app/Filament/Actions/SyncFromProductionAction.php`, `app/Jobs/RunProductionSyncJob.php`, `app/Console/Commands/SyncFromProductionCommand.php`)**:
  - Incorporado selector `CheckboxList` en el modal de sincronización permitiendo elegir qué módulos sincronizar: Configuración del sitio, Proyectos, Asesores y Plantas (todos seleccionados por defecto).
  - El job `RunProductionSyncJob` y el comando `production:sync --entities=*` procesan exclusivamente los módulos seleccionados y adaptan el cálculo del progreso.
- **Configuración Restringida de Sitio (`app/Models/SiteSetting.php`, `app/Services/ProductionSync/ProductionSyncService.php`)**:
  - `syncableFields()` y `filterSyncableExtraSettings()` limitan la sincronización de configuración estrictamente a las secciones autorizadas (Información Básica, Branding, Colores, Tipografía, SEO, QR, Contacto, Redes Sociales, Personalización y Pasarelas de Pago), protegiendo credenciales OAuth locales (`salesforce_oauth`) y configuraciones de daemons/mantenimiento.
- **Plantas y Proyectos Completos (`app/Models/Proyecto.php`, `app/Models/Plant.php`)**:
  - Proyectos sincroniza descuentos comerciales (`descuento_defecto_cotizacion_web`, `descuento_maximo_unidad`, `descuento_iva`), código de comercio Transbank (`transbank_commerce_code`) y datos de pago manual (`manual_payment_*`).
  - Plantas garantiza la persistencia e importación explícita de `unidad_sale` y `contact_link`.
- **Pruebas Automatizadas (`tests/Unit/Services/ProductionSyncServiceTest.php`, `tests/Feature/Api/ProductionSyncExportApiTest.php`)**:
  - Cobertura de sincronización selectiva, integridad de `unidad_sale`, importación de descuentos y protección de configuración local.

## [1.9.35] - 2026-09-24

### 🔑 Revelación Segura de Clave de Tokens API con Reautenticación de Contraseña

- **Base de Datos y Modelo (`database/migrations/...`, `app/Models/PersonalAccessToken.php`)**:
  - Agregada columna `encrypted_token` en `personal_access_tokens` con cifrado simétrico AES-256 nativo mediante el cast `'encrypted'`.
  - Configurado `Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class)` en `AppServiceProvider`.
- **Panel Filament (`app/Filament/Resources/ApiTokens/`)**:
  - `ListApiTokens`: Persiste el `plainTextToken` cifrado en `encrypted_token` al momento de su creación.
  - `ApiTokensTable`: Incorporada acción de registro `Ver Key` (`viewKey`) con modal de confirmación que valida la contraseña del administrador actual (`currentPassword()`) antes de revelar la clave en texto plano.
  - Manejo amigable para tokens heredados/legacy generados previamente sin respaldo cifrado.
- **Pruebas Automatizadas (`tests/Feature/ApiTokenManagementTest.php`)**:
  - Creada suite de pruebas unitarias/feature cubriendo creación con respaldo cifrado, bloqueo ante contraseña incorrecta, revelación exitosa con contraseña válida y notificación de advertencia para tokens antiguos.

## [1.9.34] - 2026-09-24

### ⏱️ Prevención de Falso Timeout en Sincronización desde Producción

- **Panel Filament (`app/Filament/Pages/ProductionSyncProgress.php`)**:
  - En `checkTimeout()`, se detiene la validación de timeout por tiempo total si la importación ya inició (`processed > 0` o `total_steps > 0`), permitiendo importar grandes volúmenes de datos sin interrupción indebida.
- **Pruebas Automatizadas (`tests/Feature/Filament/ProductionSyncProgressTimeoutTest.php`)**:
  - Actualizados tests para validar que no ocurre timeout una vez comenzada la importación, manteniendo detección de timeout solo cuando el proceso encolado nunca arranca y excede el límite.

## [1.9.33] - 2026-09-23

### 🏷️ Desacople de Descuentos respecto a Evento Sale y Alineación con Pasarelas de Pago

- **Configuración de Sitio (`app/Models/SiteSetting.php`)**:
  - `forFrontend()` expone `price_source` y `price_percentage_source` en la raíz del payload público (`/api/v1/site-config`), asegurando disponibilidad directa para el frontend sin requerir token bearer.
- **Backend y API (`app/Models/Plant.php`, `EnrichesPlantPayload.php`, `PlantController.php`)**:
  - `Plant::resolveFinalPrice()` y `EnrichesPlantPayload::resolveApiDiscountPercentage()` resuelven el porcentaje de descuento exclusivamente a partir de la configuración `extra_settings.price_percentage_source` (`max_unit` -> `descuento_maximo_unidad`, `web_discount` -> `descuento_defecto_cotizacion_web`), independientemente de si `evento_sale` está activo o inactivo.
  - En `PlantController::index()`, el ordenamiento SQL (`orderByDiscountExpression`) ordena utilizando la fuente configurada en `price_percentage_source` en lugar del booleano `evento_sale`.
- **Frontend React (`frontend/src/pages/Home.jsx`)**:
  - `mapPlant` calcula el porcentaje de descuento aplicando la fuente definida en `config.price_percentage_source`.
  - `evento_sale` cumple su rol visual: conmuta la etiqueta de precio a `"Precio Sale: "` cuando está activo y `"Precio Final: "` cuando está inactivo (o `"Precio Base: "` si `price_source === 'base'`).
- **Pruebas Automatizadas**:
  - Actualizadas pruebas en `PlantTest.php` y `PlantApiFiltersTest.php` verificando la independencia del cálculo del precio final respecto a `evento_sale`.

## [1.9.32] - 2026-09-23

### 🔒 SiteSettings: Preservación de Claves no Expuestas en extra_settings

- **Panel Filament (`app/Filament/Pages/SiteSettings.php`)**:
  - En `save()`, incorporada fusión `array_merge` entre las configuraciones existentes de `extra_settings` y los datos del formulario, previniendo la sobreescritura accidental de metadatos o tokens no expuestos en componentes (ej. `salesforce_oauth`).

## [1.9.31] - 2026-09-23

### ⚙️ SiteSettings: Eliminación de Configuración 'Descuento expuesto en API'

- **Panel Filament (`app/Filament/Pages/SiteSettings.php`)**:
  - Eliminada la sección `'Descuento expuesto en API'` (`extra_settings.salesforce_discount_source`), dado que los descuentos quedaron centralizados de forma unificada a nivel de proyecto (Sale ON: `descuento_maximo_unidad`, Sale OFF: `descuento_defecto_cotizacion_web`).
- **Pruebas (`tests/Feature/SiteSettingsSalesforceSyncConfigTest.php`)**:
  - Removido test `test_it_persists_salesforce_discount_source_in_extra_settings` correspondiente al ajuste deprecado.

## [1.9.30] - 2026-09-23

### 🏢 Desacople de Descuentos de Planta y Centralización en Proyecto

- **Lógica de Descuentos (Sale On / Sale Off)**:
  - Centralizado el cálculo de descuento exclusivamente a nivel de proyecto:
    - **Sale ON** (`evento_sale = true`): Aplica `proyecto.descuento_maximo_unidad`. Si es 0 o nulo, no se aplica descuento (0%).
    - **Sale OFF** (`evento_sale = false`): Aplica `proyecto.descuento_defecto_cotizacion_web`. Si es 0 o nulo, no se aplica descuento (0%).
  - Desacoplado por completo `porcentaje_maximo_unidad` de la planta en el cálculo de precios.
- **Frontend React (`frontend/src/pages/Home.jsx`)**:
  - `mapPlant` calcula `porcentajeAplicado` leyendo `plant.proyecto?.descuento_maximo_unidad` durante Sale y `plant.proyecto?.descuento_defecto_cotizacion_web` fuera de Sale.
- **Backend API (`app/Http/Controllers/Api/Concerns/EnrichesPlantPayload.php`, `app/Http/Controllers/Api/PlantController.php`)**:
  - `resolveApiDiscountPercentage` y `resolveFinalPrice` en modelo `Plant` leen exclusivamente los descuentos de `proyecto`.
  - `projectPayload` incluye `descuento_maximo_unidad`, `descuento_defecto_cotizacion_web` y `descuento_iva`.
  - Ordenamiento SQL por precio con descuento (`orderByDiscountExpression`) consulta `descuento_maximo_unidad` de la tabla `proyectos` durante Sale.
- **Panel Filament (`PlantForm.php`, `PlantsTable.php`, `ProyectoForm.php`, `ProyectosTable.php`)**:
  - Agregado tooltip en `PlantsTable` en `% Máx. Unidad` y `% Desc. Web` avisando que los porcentajes vienen configurados desde el proyecto.
  - Configurado valor por defecto en `0` para `descuento_iva` (`Dcto. IVA`) tanto en el formulario de proyecto como a nivel de base de datos.
  - Eliminado input `porcentaje_maximo_unidad` del formulario de Plantas.
  - Reemplazada columna en tabla de plantas para reflejar `proyecto.descuento_maximo_unidad`.
  - Eliminado el fallback que precargaba `$record->plantas()->max('porcentaje_maximo_unidad')` en `descuento_maximo_unidad` del proyecto, quedando 100% manual e independiente.
- **Pruebas y Build**:
  - Suite de pruebas unitarias y de integración actualizada pasando al 100% (63 tests verificados). Compilación de activos finalizada con éxito.

## [1.9.29] - 2026-09-23

### 🏷️ Proyectos: Descuento IVA y Habilitación de Descuentos en Reserva Exigida

- **Panel Filament (`app/Filament/Resources/Proyectos/Schemas/ProyectoForm.php`)**:
  - Incorporado campo `descuento_iva` (`Dcto. IVA`) en la card *Reserva Exigida*, numérico con 2 decimales (`step(0.01)`) y sufijo `%`.
  - Habilitados los campos de descuento de la card: `descuento_defecto_cotizacion_web` y `descuento_maximo_unidad` quedan editables (`disabled` removido) y `dehydrated(false)` retirado para permitir persistencia manual.
- **Tabla de Proyectos (`app/Filament/Resources/Proyectos/Tables/ProyectosTable.php`)**:
  - Añadida columna `descuento_iva` con badge color morado (`purple`) y formato porcentual con 2 decimales, configurable como toggleable.
- **Base de Datos y Modelo (`app/Models/Proyecto.php`, `database/migrations/2026_09_23_180000_add_descuento_iva_to_proyectos_table.php`)**:
  - Creada migración agregando columna `descuento_iva` (`decimal(8,2)`, nullable) a la tabla `proyectos`.
  - Registrado `descuento_iva` en `$fillable`, `$casts` (`decimal:2`) y `syncableFields()`.
- **API y Sincronización (`app/Http/Controllers/Api/ProyectoController.php`, `app/Filament/Actions/SyncProjectsAction.php`)**:
  - Añadido `descuento_iva` a `$allowedFields` en `ProyectoController`.
  - Registrado en campos actualizables y sincronizables de `SyncProjectsAction`.
- **Pruebas Automatizadas (`tests/Unit/Models/ProyectoTest.php`, `tests/Feature/ProyectoResourceTest.php`)**:
  - Incorporadas aserciones de fillable, casteo decimal y configuración de componentes en el formulario de Filament.

## [1.9.28] - 2026-09-23

### 📖 Actualización Integral de Documentación (*.md)

- **Documentación General (`README.md`)**:
  - Actualizada versión del proyecto a `1.9.28` con fecha `2026-09-23`.
  - Incorporada documentación de **Sincronización desde Producción (Production Sync)**: exportación API, servicio `ProductionSyncService`, modal interactivo en Filament (`SyncFromProductionAction`), pantalla de seguimiento en vivo con detección de timeout, comando `php artisan production:sync` y soporte para sincronización de asesores con vinculación a proyectos y plantas.
  - Documentado **Orden Natural en Tablas de Plantas**: ordenación numérica en columnas `name`, `piso`, precios (`precio_base`, `precio_lista`, `precio_final`) y porcentajes de descuento.
  - Documentada acción de **Reseteo Masivo de Unidades Sale**: botón de cabecera `ResetSalePlantsAction` en el listado de plantas de Filament.
  - Actualizados comandos del **Scheduler Operativo** según `routes/console.php` (`reservations:expire` cada min, `SyncPlantsJob` condicionado cada min, `salesforce:refresh-token` cada 45 min, `model:prune` de preview links diario).
  - Corregidos comandos Artisan en la guía operativa (`sync:plants`, `production:sync`, `salesforce:refresh-token`).
  - Documentada la integración de **Protocolos de Descubrimiento para Agentes IA**: endpoints `/.well-known/acp.json`, `/.well-known/ucp`, `/openapi.json`, `/auth.md`, `/.well-known/oauth-authorization-server`, `/.well-known/mcp/server-card.json`, `/.well-known/agent-skills/` y `llms.txt`.
- **Directivas y Guía de Agentes (`AGENTS.md`)**:
  - Sincronizada versión documentada a `1.9.28` (`2026-09-23`).
  - Incorporado módulo activo `Production Sync` y servicio `ProductionSync/` en la arquitectura de directorios.
  - Documentadas adiciones recientes de orden natural, reseteo de unidades sale y protocolos de agentes.
- **Guía de Uso de la API (`API_USAGE.md`)**:
  - Detallado el payload completo de exportación en `GET /api/v1/production-sync/export` incluyendo asesores y relaciones pivote.
  - Añadido ejemplo cURL para exportación de snapshot de producción.
- **Sistema de Pagos (`PAYMENTS.md`)**:
  - Actualizada lista de verificación y notas operativas reflejando tests automatizados completos, emails con FinMail, acciones de aprobación en Filament y sanitización de metadata con `FlowLogMatrix`.

### 👥 Sincronización de Asesores desde Producción y Vinculación con Proyectos y Plantas

- **Exportación de Producción (`app/Http/Controllers/Api/ProductionSyncController.php`, `app/Models/Asesor.php`)**:
  - Incorporada colección `advisors` en el payload de exportación (`/api/v1/production-sync/export`), incluyendo `salesforce_id`, nombres, email, WhatsApp, avatar, estado activo y sus `proyectos_salesforce_ids` asociados.
  - Añadido `asesor_salesforce_id` en el `syncPayload()` de `Plant` para permitir la posterior vinculación de asesores a plantas.
- **Servicio de Sincronización (`app/Services/ProductionSync/ProductionSyncService.php`)**:
  - Incorporada descarga e importación de asesores mediante `syncAdvisor()` con resolución inteligente por `salesforce_id` (o fallback por `email`).
  - Sincronización automática de relaciones en tabla pivote `asesor_proyecto` mapeando los `proyectos_salesforce_ids`.
  - Vinculación automática en `syncPlant()` del `asesor_id` correspondiente a partir del `asesor_salesforce_id`.
  - Orden de sincronización estructurado: `site_settings` -> `projects` -> `advisors` -> `plants`.
- **Trabajo y Comandos (`app/Jobs/RunProductionSyncJob.php`, `app/Console/Commands/SyncFromProductionCommand.php`)**:
  - Actualizado conteo de pasos totales y mensajes de log final para informar asesores creados y actualizados.
  - Salida de consola Artisan en `production:sync` incluye desglose de asesores recibidos y procesados.
- **Pruebas Automatizadas (`tests/Feature/Api/ProductionSyncExportApiTest.php`, `tests/Unit/Services/ProductionSyncServiceTest.php`)**:
  - Pruebas unitarias y de integración actualizadas verificando la exportación, creación, actualización y asociación bidireccional de asesores y plantas. Suite completa pasando (458 tests, 1907 aserciones).

## [1.9.26] - 2026-09-23

### 🔢 Orden Natural en Tabla de Plantas (Nombre, Precios, Porcentajes, Piso)

- **Panel Filament (`app/Filament/Resources/Plants/Tables/PlantsTable.php`)**:
  - Implementado orden natural para la columna `name` (`Nombre`): ordenación numérica real (`21, 202, 1001, 1003`) evitando el orden lexicográfico de texto (`1001, 1003, 202`) tanto en orden ASC como DESC.
  - Implementado orden natural para la columna `piso` (`Piso`) considerando números de piso como enteros.
  - Corregido orden numérico en `precio_base`, `precio_lista` y `precio_final`: en ASC los registros sin precio se ubican al final sin estorbar las unidades con precio, y en DESC los registros con precio máximo aparecen primero.
  - Implementado orden numérico para `porcentaje_maximo_unidad` y `proyecto.descuento_defecto_cotizacion_web`.
- **Relación de Plantas en Proyecto (`app/Filament/Resources/Proyectos/RelationManagers/PlantasRelationManager.php`)**:
  - Añadido orden natural numérico para `name`, `piso` y `precio_lista`.
- **Sincronización desde Producción y Soporte para Entornos Locales**:
  - `EnsureTokenOriginIsAuthorized`: normalización y compatibilidad flexible para orígenes loopback (`127.0.0.1` y `localhost` con cualquier puerto o ruta como `/admin`), permitiendo que tokens generados en producción con URLs locales como `http://127.0.0.1:8000/admin` o `http://localhost:8000` autentiquen sin error 403.
  - `ProductionSyncService`: soporte para recibir parámetros opcionales (`$baseUrl`, `$token`, `$authorizedUrl`) en `fetchSnapshot()` y fallback inteligente a `config('app.url')` o `http://127.0.0.1:8000`.
  - `RunProductionSyncJob`: inicialización segura de propiedades con valores por defecto para evitar errores de des-serialización en colas.
  - `SyncFromProductionAction`: nuevo modal interactivo que permite ingresar o pre-llenar URL de producción, Token Bearer Sanctum, URL autorizada de origen (`http://127.0.0.1:8000/admin`), y opción `run_in_background` (por defecto apagada para ejecutar de inmediato de forma sincrónica sin requerir worker `queue:work` activo).
  - `ProductionSyncProgress`: detección de timeout (`checkTimeout`) cuando la sincronización excede el tiempo límite configurado (`services.production_sync.timeout`, por defecto 120s), registrando el mensaje de error fatal directamente en el *Log en vivo* y cambiando el estado a fallido.
  - `ActivityLogResource`: eliminada alerta falsa de log de error (`Accion erronea se esperaba prune y llego export`) al cargar acciones de cabecera en el panel.
  - `ListPlants`: añadido botón de cabecera `"Sincronizar desde producción"` para importar datos directamente desde el listado de plantas.
  - `SyncFromProductionCommand`: nuevo comando Artisan `php artisan production:sync` con soporte para opciones `--base-url=`, `--token=` y `--authorized-url=`.
- **Pruebas Automatizadas (`tests/Feature/Filament/PlantsTableNaturalSortingTest.php`, `tests/Feature/Filament/ProductionSyncProgressTimeoutTest.php`)**:
  - Nuevas pruebas feature verificando el orden natural ASC y DESC de nombres, precios y porcentajes, y el manejo de timeout en la pantalla de progreso.

## [1.9.25] - 2026-09-22

### 🔄 Acción de Reseteo de Unidades Sale en Plantas

- **Panel Filament (`app/Filament/Actions/ResetSalePlantsAction.php`)**:
  - Nueva acción `ResetSalePlantsAction` que desmarca masivamente todas las plantas asignadas como `unidad_sale = true` estableciéndolas en `false`.
  - Cuadro modal de confirmación (`¿Estás seguro de que deseas quitar todas las unidades Sale?...`) con advertencia clara y feedback de cuántas plantas fueron reseteadas.
  - Permite reiniciar la selección de unidades sale para reasignar nuevas plantas desde la tabla o mediante acciones masivas.
- **Página de Listado de Plantas (`app/Filament/Resources/Plants/Pages/ListPlants.php`)**:
  - Incorporado botón de cabecera `"Resetear plantas Sale"` accesible directamente en el panel administrativo de Plantas.
- **Pruebas Automatizadas**:
  - Nuevas pruebas de integración en `ResetSalePlantsActionTest` validando reseteo exitoso, manejo de estado vacío y registro de la acción en la cabecera del recurso. Total suite: 453 tests pasando.

### 🎯 Sobreescritura Selectiva de UTM Campaign por Canal de Contacto en Evento Sale

- **Panel Filament (`app/Filament/Pages/SiteSettings.php`)**:
  - Nuevo selector múltiple `extra_settings.sale_utm_campaign_channels` ("Canales a sobreescribir en Evento Sale") en la pestaña `SEO`, permitiendo elegir 1 o más canales de contacto activos.
  - Visualización del canal por defecto con sufijo `(Por defecto)`.
  - Valor por defecto: canal por defecto (`ContactChannel::getDefault()`).
  - Deshabilitado reactivamente cuando `evento_sale` está inactivo.
- **Configuración y API (`app/Models/SiteSetting.php`)**:
  - `SiteSetting::forFrontend()` expone `sale_utm_campaign_channels` (IDs) y `sale_utm_campaign_channel_slugs` (slugs) en la sección `seo`.
- **Mapeo de Leads Salesforce (`app/Services/Salesforce/SalesforceCaseMapper.php`)**:
  - Método `shouldOverrideCampaignForSale()` que verifica si el canal del submission (`contact_channel_id`, relación o slug/dominio) pertenece a los canales habilitados para sobreescritura de Sale.
  - Si el canal no está en la lista de canales permitidos, **NO sobreescribe** `utm_campaign`, preservando la campaña que envió el cliente o canal externo.
  - Si no hay canales configurados o la lista está vacía, no sobreescribe ningún canal.
- **Frontend (`frontend/src/contexts/SiteConfigContext.jsx`)**:
  - `saleCampaignOverride` en sesión solo se aplica si el slug del canal actual (`?channel=` o fallback `'sale'`) se encuentra en `sale_utm_campaign_channel_slugs`.
- **Pruebas Automatizadas**:
  - Nuevas pruebas en `SalesforceCaseMapperTest` verificando: sobreescritura solo para canales seleccionados, no sobreescritura para canales no seleccionados, comportamiento ante lista vacía, y no sobreescritura cuando evento sale está inactivo. Total suite: 450 tests pasando.

### 🏷️ Control Dinámico de UTM Campaign para Evento Sale y SEO

- **Panel Filament (`app/Filament/Pages/SiteSettings.php`)**:
  - Nuevo campo `extra_settings.sale_utm_campaign` ("UTM Campaign Evento Sale") ubicado inmediatamente debajo de `extra_settings.utm_campaign_default` en la pestaña `SEO`.
  - Deshabilitado reactivamente cuando `evento_sale` es `false`, habilitándose únicamente cuando `evento_sale` está activo.
- **Configuración y API (`app/Models/SiteSetting.php`)**:
  - `SiteSetting::forFrontend()` expone `sale_utm_campaign`, `sale_campaign_override` y `sale_event.utm_campaign`.
  - Resolución inteligente de campaña para evento sale con fallback en cascada: `sale_utm_campaign` -> `sale_event_name` -> `utm_campaign_default`.
- **Mapeo de Leads Salesforce (`app/Services/Salesforce/SalesforceCaseMapper.php`)**:
  - Cuando `evento_sale === true`: sobreescribe `utm_campaign` con la campaña del evento sale en curso (ej: `CyberMonday`).
  - Cuando `evento_sale === false`: comportamiento normal sin sobreescritura forzada, preservando los UTM de la URL o el formulario entrante y aplicando el fallback configurado (`utm_campaign_default`) solo ante la ausencia de parámetros.
- **Frontend y Gestión de Sesión UTM (`frontend/src/utils/utmSession.js` & `SiteConfigContext.jsx`)**:
  - Se eliminó el reemplazo incondicional hardcodeado de `utm_campaign`.
  - `setUtmDefaultOverrides` ahora recibe opciones `{ isSaleEvent, saleCampaignOverride }` forzando la sobreescritura de campaña en sesión únicamente cuando el evento sale está activo.
- **Pruebas Automatizadas**:
  - Nuevos tests unitarios en `SalesforceCaseMapperTest` validando sobreescritura estricta con `sale_utm_campaign` en modo sale y preservación intacta de campañas normales cuando sale está desactivado.
  - Verificación de payload en `SiteSettingFrontendConfigTest`.

## [1.9.22] - 2026-09-22

### 📖 Actualización Exhaustiva de Documentación de API (`API_USAGE.md`)

- **Corrección de Niveles de Autorización**:
  - Reclasificados endpoints de reservas (`POST /api/v1/reservations`, `GET /api/v1/reservations/planta/{plantId}`, `DELETE /api/v1/reservations/{sessionToken}`), pasarelas (`GET /api/v1/payment-gateways`) y checkout anónimo (`POST /api/v1/checkout`) como protegidos únicamente por `token.origin` (no requieren `auth:sanctum`).
  - Documentado alias en inglés `GET /api/v1/reservations/plant/{plantId}`.
  - Documentado bypass de previsualización para `FrontendPreviewLink` (staging y preview de Filament) en el middleware `token.origin`.
- **Protocolos de Descubrimiento y Agentes**:
  - Incorporada documentación de especificación OpenAPI 3.1.0 con Machine Payment Protocol (`/openapi.json`), RFC 9727 (`/.well-known/api-catalog`), ACP 1.0 (`/.well-known/acp.json`), UCP 1.0 (`/.well-known/ucp`), MCP SEP-1649 (`/.well-known/mcp/server-card.json`), ARD 1.0 (`/.well-known/ai-catalog.json`), Agent Skills (`/.well-known/agent-skills/index.json`) y Auth.md (`/auth.md`).
- **Seguridad en Configuración de Sitio (`/api/v1/site-config`)**:
  - Detallado comportamiento de enmascaramiento seguro de credenciales de pasarelas de pago (`gateway_transbank_config`, `gateway_mercadopago_config`, `gateway_manual_config`), `price_source` y `price_percentage_source` ante peticiones públicas no autenticadas.
- **Catálogo, Filtros y Rutas Semánticas de Plantas**:
  - Documentada la ruta semántica `GET /api/v1/plantas/proyecto/{projectSlug}/unidad/{unitName}`.
  - Documentado endpoint de catálogo de filtros `GET /api/v1/plantas/filtros-ubicacion` y estructura de respuesta.
  - Detallados todos los filtros disponibles (`is_active`, `evento_sale`, `disponible`, `catalog_slug`, `comuna_slug`, `programa`, `programa2`, etc.) y reglas de cálculo de `precio_final` en modo normal vs sale.
- **Proyectos y Campos Computados**:
  - Documentados campos `precio_desde`, `tipologias`, `descuento_defecto_cotizacion_web`, `descuento_maximo_unidad` y parámetros `include_asesores`, `include_plantas` y `evento_sale`.

## [1.9.21] - 2026-09-21

### 🔍 SEO Internacional (Hreflang) y SERP Snippet Preview en Panel Filament

- **Hreflang Multi-región en Frontend**:
  - `frontend/index.html`: Enlaces alternativos estáticos `<link rel="alternate" hreflang="es-CL">` y `<link rel="alternate" hreflang="x-default">`.
  - `frontend/src/services/siteConfig.js`: Métodos `setHreflang()` y `setAlternateLink()` para sincronizar enlaces hreflang dinámicamente con la URL canónica y el locale de configuración (`es-CL`, `es-419`, `es-ES`).
  - `frontend/scripts/prerender-routes.mjs`: Inyección automática de directivas `hreflang="es-CL"` y `hreflang="x-default"` en todas las páginas prerenderizadas (`/`, `/plantas`, `/f`).
  - `frontend/scripts/validate-seo.mjs`: Verificación automatizada de consistencia hreflang durante el build.
- **SERP Snippet Preview en Panel de Configuración**:
  - `resources/views/filament/components/serp-snippet-preview.blade.php`: Nuevo componente Blade interactivo que simula en tiempo real la apariencia del resultado en Google Search (título en azul, URL miga de pan con favicon, meta descripción).
  - Selector de vista **Desktop** vs **Mobile** mediante Alpine.js con límites recomendados de caracteres (50-60 para títulos, 120-160 para descripciones) e indicadores visuales de optimización.
  - `app/Filament/Pages/SiteSettings.php`: Nueva sección "Vista Previa en Google (SERP Snippet Preview)" en la pestaña `SEO`, enlazada reactivamente con `default_meta_title`, `default_og_description`, `site_name` y `site_locale`.

## [1.9.20] - 2026-09-21

### 🤖 Protocolos de Descubrimiento IA y Compatibilidad con Agentes (Agent Readiness)

- **Negociación de Contenido Markdown (`Accept: text/markdown`)**:
  - `NegotiateMarkdownForAgents.php`: Resolvió código 403 sirviendo directamente representación en Markdown con cabeceras `Content-Type: text/markdown; charset=UTF-8`, `Vary: Accept` y `x-markdown-tokens` para solicitudes públicas.
  - `frontend/public/.htaccess`: Incorporado permiso explícito `Require all granted` / `Allow from all` para extensiones `.md`, `.txt`, `.json` y `.xml` evitando bloqueos del servidor web Apache, y regla de reescritura para negociar `index.md`.
  - `frontend/public/index.md` y `MarkdownRepresentationService.php`: Catálogo enriquecido con todos los enlaces de descubrimiento para agentes y desarrolladores.
- **Autenticación y Registro de Agentes (`Auth.md`)**:
  - `frontend/public/auth.md` y ruta `GET /auth.md` en Laravel: Encabezado obligatorio `# Auth.md - iLeben Agent Authentication and Registration`, especificación de provisión de agentes (`POST /agent/register`), tipos de identidad (`anonymous`, `identity_assertion`), tipos de credenciales (`bearer_token`, `api_key`), scopes y endpoints de reclamo/revocación.
- **Descubrimiento OAuth 2.0 y OpenID Connect**:
  - `/.well-known/oauth-authorization-server`: Metadatos de servidor de autorización (RFC 8414) con bloque `agent_auth` para registro automatizado de agentes.
  - `/.well-known/openid-configuration`: Metadatos estándar OIDC para autenticación federada.
- **Metadatos de Recursos Protegidos OAuth (RFC 9728)**:
  - `/.well-known/oauth-protected-resource`: Documento JSON con `resource`, `authorization_servers`, `scopes_supported` y `bearer_methods_supported: ["header"]`.
- **Tarjeta de Servidor MCP (SEP-1649)**:
  - `/.well-known/mcp/server-card.json`: Especificación para servidores Model Context Protocol con transporte Streamable HTTP (`/mcp`) y declaración de capacidades (herramientas, recursos, prompts).
- **Índice de Descubrimiento de Habilidades de Agentes (Agent Skills RFC v0.2.0)**:
  - `/.well-known/agent-skills/index.json`: Índice de habilidades con esquema `$schema: https://schemas.agentskills.io/discovery/0.2.0/schema.json` y hashes SHA-256 criptográficos verificados.
  - Habilidades publicadas: `catalog-search/SKILL.md`, `unit-reservation/SKILL.md`, `auth-md/SKILL.md`.
- **Integración WebMCP en Navegador**:
  - `frontend/src/services/webMcp.js`: Implementación de la API WebMCP de W3C / Chrome EPP. Registra las herramientas `search_projects`, `get_plant_details`, `contact_sales_advisor` y `reserve_unit` mediante `navigator.modelContext.provideContext()` y `navigator.modelContext.registerTool()`, con shim reactivo para detección inmediata en escaneos pasivos.
  - `frontend/src/main.jsx`: Inicialización automática durante la carga de página.
- **Manifiesto ARD (Agentic Resource Discovery)**:
  - `/.well-known/ai-catalog.json`: Manifiesto con formato `specVersion: "1.0"`, identificador DID Web, entradas URN AIR (`urn:air:<domain>:...`) y consultas semánticas representativas (`representativeQueries`).
  - `robots.txt`: Incorporada directiva `Agentmap: https://sale.ileben.cl/.well-known/ai-catalog.json`.
  - `frontend/index.html`: Enlaces `<link rel="ai-catalog">` y `<link rel="mcp-server-card">` en cabecera HTML.
- **Tests Automatizados**:
  - `tests/Feature/Api/AgentReadinessDiscoveryTest.php`: 10 nuevos tests de características validando estructura, encabezados CORS y payloads de todos los protocolos (446 tests en total pasando).

## [1.9.19] - 2026-09-21

### ✅ Scripts de Conversión y Píxel Post-Formularios (Contacto y Pago) — Estilo mow-plugin

- **Backend (Filament & Model)**:
  - `SiteSettings.php`: Nueva sección "Scripts de Conversión / Píxel (Formularios y Pagos)" dentro de la pestaña `Personalización`.
    - Campos: `extra_settings.conversion_scripts_enabled` (toggle general), `extra_settings.conversion_scripts_debug` (logs en consola del navegador), `extra_settings.post_contact_script` (textarea script tras enviar contacto), `extra_settings.post_payment_script` (textarea script tras pagar o iniciar reserva).
  - `SiteSetting.php`: `forFrontend()` expone el objeto `conversion_scripts` con `enabled`, `debug`, `post_contact_script` y `post_payment_script`.
- **Frontend (React / Vite)**:
  - `utils/conversionTracker.js` (nuevo): Motor multiformato basado en la arquitectura de `scooller/mow-plugin`:
    - Ejecuta bloques `<script>` creando elementos DOM reales en `<head>`/`<body>`.
    - Extrae `<img>` de bloques `<noscript>` y dispara peticiones GET invisibles (beacons 1x1).
    - Soporta tags directos `<img>` y URLs limpias.
    - Reemplazo dinámico de variables (`{form_id}`, `{name}`, `{email}`, `{phone}`, `{amount}`, `{order_id}`, `{gateway}`, `{unit_id}`, etc.).
    - Dispara `CustomEvent('pixel_tracker_dispatched')` en `window` para observabilidad.
  - `Contact.jsx`: Dispara `triggerContactConversion` tras enviar formulario de contacto con éxito.
  - `Home.jsx`: Dispara `triggerPaymentConversion` tras iniciar checkout o enviar comprobante manual.
  - `Payment.jsx`: Dispara `triggerPaymentConversion` idempotentemente tras confirmar transacción aprobada.
- **Tests Automatizados**:
  - `SiteSettingFrontendConfigTest.php`: Nueva prueba `test_for_frontend_includes_conversion_scripts()` verificando persistencia y entrega en `/api/v1/site-config`. Total suite: 436 tests pasando.

## [1.9.18] - 2026-09-21

### ✅ SEO Estructurado — Evento Sale/Cyber (controlado desde backend)

**Backend:**

- `SiteSettings.php` (Filament): nueva Section "Evento Sale — SEO" en el tab SEO, visible solo cuando `evento_sale` está activo. Campos: `sale_event_name`, `sale_event_description`, `sale_event_start_date`, `sale_event_end_date`, `sale_og_image_id` (CuratorPicker).
- `SiteSetting.php` (Model): se agrega `DatePicker` al import de Filament; `forFrontend()` expone `seo.sale_event` (null cuando inactivo, objeto con 5 campos cuando activo); `seo.og_image` ahora prefiere `sale_og_image` durante el evento.

**Frontend:**

- `utils/saleEventSchema.js` (nuevo): builders `buildSpecialAnnouncementSchema` y `buildSaleEventSchema` que generan JSON-LD schema.org desde los datos del backend.
- `App.jsx`: nuevo `useEffect` que inyecta/elimina los dos schemas (`ileben-jsonld-sale-announcement`, `ileben-jsonld-sale-event`) reactivamente cuando `config.seo.sale_event` cambia. Limpieza automática en unmount.

**Sin cambios en el comportamiento** cuando `evento_sale` está desactivado (sale_event === null → schemas no se inyectan).

## [1.9.17] - 2026-09-21

### ✅ Agent Commerce Protocol Discovery (ACP, UCP, MPP)

- **ACP** (`/.well-known/acp.json`): Agentic Commerce Protocol discovery document. Declares `protocol.name: "acp"`, `api_base_url`, `transports: ["http"]`, and `capabilities.services` (real-estate-catalog, property-listings, contact-submissions, reservations, payments).
- **UCP** (`/.well-known/ucp`): Universal Commerce Protocol discovery document. Includes `protocol_version`, `services` (catalog, reservations, checkout), `capabilities` (payment_methods: transbank, mercadopago, card; currencies: CLP), and `endpoints` map.
- **MPP** (`/openapi.json`): Full OpenAPI 3.1 document with `x-payment-info` extensions on payable operations (catalog, checkout). Maps Transbank / Mercado Pago to MPP `card` payment method. Includes top-level `x-service-info` with categories.
- **llms.txt** (`MarkdownRepresentationService`): Updated "Recursos para Agentes" section to advertise the three new discovery endpoints and the Transbank/Mercado Pago payment methods.
- x402 (crypto) **descartado** — no aplica ya que los métodos de pago son Transbank y Mercado Pago (no cripto).

## [1.9.16] - 2026-09-21

### 🚦 Preferencias de Uso de Contenido IA (`Content-Signal` en `robots.txt`)

- **Directivas Content Signals (`frontend/public/robots.txt`, `public/robots.txt`)**:
  - Incorporada la directiva estándar `Content-Signal: ai-train=no, search=yes, ai-input=no` bajo el bloque `User-agent: *` según el estándar de `contentsignals.org` y el borrador IETF.
  - Permite la indexación y búsqueda por motores IA (`search=yes`), mientras restringe el entrenamiento de modelos fundacionales (`ai-train=no`) y el uso como input de generación (`ai-input=no`).
- **Ruta Dinámica en Backend (`routes/web.php`)**:
  - Creado endpoint `GET /robots.txt` en Laravel para garantizar consistencia entre tests de aplicación y entornos de ejecución web.
- **Validación Automática de Build (`validate-seo.mjs`)**:
  - Incorporada aserción para verificar la presencia de `Content-Signal` en `dist/robots.txt` durante `npm run build`.
- **Tests Automatizados (`ContentSignalsRobotsTest.php`)**:
  - Nueva prueba unitaria verificando la entrega de `robots.txt` con `Content-Signal` y enlaces a sitemap. Total: 42 tests backend pasando sin fallos.

## [1.9.15] - 2026-09-21

### 📝 Negociación de Contenido Markdown para Agentes IA (`Accept: text/markdown`)

- **Middleware Global de Negociación (`NegotiateMarkdownForAgents.php`, `bootstrap/app.php`)**:
  - Implementado middleware global que detecta solicitudes de agentes con cabecera `Accept: text/markdown`.
  - Entrega una representación limpia en Markdown de la página y catálogo inmobiliario con cabecera `Content-Type: text/markdown; charset=UTF-8`, `Vary: Accept` y estimación de tokens `x-markdown-tokens`.
  - Mantiene intacta la respuesta HTML tradicional para navegadores y usuarios humanos.
- **Servicio Generador Markdown (`MarkdownRepresentationService.php`)**:
  - Generación dinámica de la estructura de proyectos activos, comunas, regiones, canales de contacto y enlaces directos a OpenAPI y API Catalog.
- **Rutas Estándar `llms.txt` (`routes/web.php`, `frontend/public/`)**:
  - Habilitados endpoints `GET /llms.txt` y `GET /.well-known/llms.txt` según la convención de `llmstxt.org`.
  - Creados archivos estáticos `frontend/public/llms.txt` y `frontend/public/index.md` distribuidos en el bundle de Vite.
- **Servidor Web Apache (`frontend/public/.htaccess`)**:
  - Incorporadas reglas de reescritura para servir `index.md` automáticamente ante solicitudes `Accept: text/markdown` en la raíz.
- **Tests Automatizados (`MarkdownContentNegotiationTest.php`)**:
  - Cobertura completa de negociación con cabecera `Accept`, endpoints `llms.txt` y persistencia de default HTML para navegadores. Total: 41 tests backend pasando.

## [1.9.14] - 2026-09-21

### 🤖 Descubrimiento de Agentes IA (RFC 8288 & RFC 9727)

- **Cabeceras HTTP `Link` (`AddAgentDiscoveryHeaders.php`, `bootstrap/app.php`)**:
  - Creado middleware `AddAgentDiscoveryHeaders` registrado en el grupo `web` para inyectar cabeceras de respuesta `Link` estándar RFC 8288:
    - `Link: </.well-known/api-catalog>; rel="api-catalog"`
    - `Link: </api/v1>; rel="service-desc"; type="application/json"`
    - `Link: </api/v1>; rel="service-doc"`
- **Catálogo de API RFC 9727 (`/.well-known/api-catalog`)**:
  - Endpoint en Laravel (`routes/web.php`) respondiendo a `GET` y `HEAD` con tipo de contenido `application/linkset+json` y estructura estándar `linkset` señalando a la especificación OpenAPI v1 (`/api/v1`).
  - Archivo físico estático en `frontend/public/.well-known/api-catalog` para compatibilidad con hosting estático o CDN.
- **Configuración Web Server (`.htaccess`)**:
  - Actualizado `frontend/public/.htaccess` y `public/.htaccess` con cabeceras `mod_headers` para respuestas `Link` y MIME type `application/linkset+json`.
- **Frontend DOM (`frontend/index.html`, `validate-seo.mjs`)**:
  - Incorporadas etiquetas `<link rel="api-catalog">`, `<link rel="service-desc">` y `<link rel="service-doc">` en el `<head>` de `index.html`.
  - Añadida validación automática en `validate-seo.mjs`.
- **Tests Automatizados (`AgentDiscoveryHeadersTest.php`)**:
  - Creada suite de pruebas unitarias verificando cabeceras `Link` en raíz web, respuesta JSON del catálogo y respuesta HTTPS `HEAD` requerida por RFC 9727. 36 tests pasando sin errores.

## [1.9.13] - 2026-09-21

### 🏗️ Arquitectura de Shell y Layout Web Awesome (`<wa-page>`)

- **Adopción de `<wa-page>` en Shell Principal (`App.jsx`, `App.scss`)**:
  - Implementado el componente `<wa-page>` como contenedor principal de la aplicación siguiendo la receta oficial de sitio de marketing de Web Awesome.
  - El shell ahora centraliza de forma persistente el `<SiteHeader />` (`slot="header"` y `slot="navigation"`) y `<SiteFooter />` (`slot="footer"`).
  - Eliminados los hooks duplicados, event listeners de redimensionamiento manual (`matchMedia`) y el drawer manual (`<wa-drawer>`), reemplazándolos por las capacidades integradas de `<wa-page>` (`data-toggle-nav` y `data-drawer="close"`).
  - Aplicada la regla de padding cero (`wa-page main { padding: 0 }`) para garantizar banners y secciones hero a sangre (full-bleed).
  - Incorporadas reglas de estilo con scope `view="desktop"` y `view="mobile"` para ocultar la barra lateral en escritorio y alternar la navegación móvil limpiamente.
- **Limpieza de Vistas Hijas (`Home.jsx`, `Contact.jsx`, `Payment.jsx`)**:
  - Eliminadas las instancias repetidas de `<SiteHeader />` y `<SiteFooter />` de todas las páginas y estados de carga/error intermedios, evitando parpadeos de montaje y desincronizaciones de UI.
- **Tests Automatizados (`ProyectoApiFiltersTest.php`)**:
  - Actualizada la aserción de campos por defecto en `ProyectoApiFiltersTest` para contemplar los campos computados `precio_desde` y `tipologias`.
  - Pasada con éxito la suite completa de 33 tests API y validación de prerenderizado/SEO en frontend.

## [1.9.12] - 2026-09-21

### 🚀 Optimización SEO Técnico, Marketing & Marcado Semántico LLMO

- **Schema.org Enriquecido (`App.jsx`, `Home.jsx`)**:
  - Incorporado tipo `RealEstateAgent` y dirección postal (`PostalAddress`) en la entidad principal `Organization`.
  - Evolucionado el marcado estructurado de plantas a `['Product', 'RealEstateListing']` incorporando el objeto `about` de tipo `Apartment` / `SingleFamilyResidence`, con dormitorios (`programa`), superficie m² (`QuantitativeValue`) y dirección postal completa (`streetAddress`, `addressLocality`, `addressRegion`, país `CL`).
- **SEO & Jerarquía Semántica (`Home.jsx`)**:
  - Activado y promovido el encabezado principal a `<h1>` semántico con texto contextual dinámico según proyecto seleccionado o catálogo general.
  - Sincronización reactiva de `og:image` de la unidad seleccionada en páginas de detalle de planta para vistas previas en redes sociales y mensajería.
- **Validación**: Compilación frontend exitosa (`npm run build`), prerenderizado de rutas completado y 27 tests de backend pasando sin errores.

### 🔄 Migración de Componentes y Atributos Web Awesome

- **Migración a sintaxis moderna de Web Awesome 3.x (`Home.jsx`, `Contact.jsx`, `PlantDetailDialog.jsx`)**:
  - Reemplazado atributo obsoleto `clearable` por el estándar oficial `with-clear` en elementos `<wa-select>`.
  - Reemplazado atributo obsoleto `variant="primary"` por `variant="brand"` en `<wa-button>` y `<wa-tag>`.
  - Removido `variant="default"` en `<wa-button>` reemplazándolo por el tratamiento por defecto del componente (`neutral`).
- **Servicio Web Awesome (`webAwesome.js`)**: Agregada la importación faltante del componente `<wa-spinner>` (`@web.awesome.me/webawesome-pro/dist/components/spinner/spinner.js`).

## [1.9.10] - 2026-09-21

### 📦 Dependencias Frontend

- **Actualización de Web Awesome Pro (`frontend/package.json`)**: Actualizado `@web.awesome.me/webawesome-pro` de `^3.7.0` a `^3.13.0`.
- **Configuración de Autenticación NPM (`frontend/.env`)**: Actualizado el token de autenticación para el registro privado de Cloudsmith (`WEBAWESOME_NPM_TOKEN`).
- **Build Frontend**: Compilación y prerenderizado validados sin errores con Vite y SEO check.

## [1.9.9] - 2026-09-21

### 🛠️ Correcciones y Flujo Anónimo de Checkout

- **Reservas y Checkout Anónimos (`routes/api.php`)**: Movidas las rutas de checkout (`POST /api/v1/checkout`) y reservas (`POST /api/v1/reservations`, `DELETE /api/v1/reservations/{sessionToken}`, `GET /api/v1/reservations/planta/{plantId}`) fuera del middleware `auth:sanctum` al grupo público con `token.origin`.
- **Servicio y Controlador de Reservas (`PlantReservationService.php`, `PlantReservationController.php`)**: Habilitado `$userId` nullable en la creación y extensión de reservas de plantas. Soporte para control y liberación anónima por `session_token` único (UUID).
- **Controlador de Checkout (`CheckoutController.php`, `CheckoutInitiateRequest.php`)**: Habilitada la autorización pública y resolución automática de clientes anónimos a través de `User::firstOrCreate(...)` vinculando su email de facturación.
- **Frontend Dialog & Home (`PaymentGatewayDialog.jsx`, `Home.jsx`)**: Eliminadas restricciones que impedían reservar una unidad o completar el proceso de checkout a usuarios no autenticados en el navegador.
- **Tests Automatizados**: Incorporados tests en `ApiAuthenticationTest` y validada la suite completa de `ManualCheckoutFlowTest`.

## [1.9.8] - 2026-09-21

### 🛠️ Correcciones

- **Ruta `payment-gateways` pública en API (`routes/api.php`)**: Movido el endpoint `GET /api/v1/payment-gateways` fuera del middleware `auth:sanctum` al grupo de catálogo con `token.origin`. Esto permite a los visitantes del frontend explorar y seleccionar pasarelas disponibles sin requerir inicio de sesión previo.
- **Soporte de Enlaces Preview (`EnsureTokenOriginIsAuthorized.php`)**: Permitido acceso a rutas protegidas por `token.origin` para enlaces preview autorizados (`FrontendPreviewLink::isAuthorizedForRequest()`) sin requerir un token Bearer estático.
- **Tests Automatizados**: Añadidos tests en `ApiAuthenticationTest` para verificar el acceso no autenticado a `payment-gateways` con token de API y con token preview.

## [1.9.7] - 2026-09-21

### 🔒 Parches de Seguridad

- **Path Traversal en Curator (`routes/web.php`)**: Implementada validación de `realpath` y confinamiento de directorio sobre `storage/app/public` en la ruta `/curator/{path}` para prevenir acceso arbitrario a archivos del sistema (e.g. `.env`).
- **Control de Acceso en Sync Export (`ProductionSyncController.php`)**: Requerida verificación administrativa (`isAdmin()`) en `GET /api/v1/production-sync/export` para impedir que usuarios registrados sin privilegios extraigan configuraciones sensibles de pasarelas de pago y datos del sistema.
- **Exención CSRF para Webhooks de Pago (`bootstrap/app.php`)**: Añadida la ruta `payments/*` a `validateCsrfTokens(except: ...)` para garantizar la recepción confiable de notificaciones POST externas de Mercado Pago y Transbank.
- **Tests Automatizados**: Añadido `CuratorRouteSecurityTest` y ampliado `ProductionSyncExportApiTest` para validar defensas.

## [1.9.6] - 2026-08-11

### ✨ Nuevas características

#### API de Proyectos — `precio_desde` y `tipologias`

- Agregados campos computados `precio_desde` y `tipologias` a los endpoints `GET /api/v1/proyectos` y `GET /api/v1/proyectos/{id}`.
- `precio_desde`: precio de lista (`precio_lista`) más bajo entre las plantas activas del proyecto.
- `tipologias`: agrupación de plantas activas por `programa` (dormitorios) + `programa2` (baños) + `tipo_producto`, con cantidad de unidades, precio mínimo, superficie útil min/max.
- Cálculo vía query `GROUP BY` optimizada (no carga plantas a memoria).
- Ambos campos aparecen por defecto en ambos endpoints y se omiten si el cliente usa `?fields=` sin incluirlos.
- Tests feature cubriendo listado, detalle, proyecto sin plantas, exclusión de plantas inactivas y selección de campos.

#### Salesforce OAuth — Auto-Refresh Proactivo

- Refactorización para implementar auto-refresh proactivo de tokens antes de que expiren silenciosamente.
- Creados los métodos `isTokenExpiringSoon()` y `proactiveRefresh()` en `SalesforceService` para manejar proactivamente la expiración.
- Implementado el wrapper centralizado `executeWithTokenProtection()` que valida el token, hace refresh proactivo o intenta reconexión y fallback de retry en caso de error.
- Refactorizados `query()` y `createCase()` para usar el wrapper.
- Refactorizado el primer intento de `createLead()` para usar el wrapper, manteniendo la lógica de retry específica de payloads.
- Actualizado el comando `salesforce:refresh-token` para hacer un refresh proactivo cuando detecta que el token está próximo a expirar en lugar de solo resincronizar el backup.
- Modificado el scheduler en `routes/console.php` para ejecutar `salesforce:refresh-token` cada 45 minutos (en vez de cada 20 horas) para anticiparse a la expiración de ~2h de Salesforce.
- Protegido `SyncPlantsJob` aplicando `isTokenExpiringSoon()` y `proactiveRefresh()` antes de la acción principal, y usando `tryAutoReconnect()` en lugar de forzar redirección web (`Forrest::authenticate()`).
- Mejorada la UI de la sección "Conexión OAuth" en `SiteSettings` con Filament, incluyendo un badge visual (color verde/rojo) e información de la expiración estimada del token.
- Agregados nuevos tests (`SalesforceProactiveRefreshTest.php`) para las funciones de refresh proactivo.

---

## [1.9.5] - 2026-06-01

### 🔒 Seguridad y Observabilidad

#### Hardening de logs en flujos de pago

- Sanitización de tokens y reducción de payloads crudos en logs de Transbank y MercadoPago.
- Eliminación de persistencia de campos sensibles innecesarios en metadata de webhooks (`transbank_abort_payload`, `mercadopago_payment`).
- Ajustes de contexto para mantener trazabilidad operativa sin exponer PII/secrets.

#### Matriz centralizada de niveles de log

- Nuevo `App\Support\FlowLogMatrix` para definir severidad por evento/flujo.
- Adopción de la matriz en:
  - `PaymentWebhookController`
  - `CreateSalesforceCaseJob`
  - `ProductionSyncService`
  - `TransbankService`
  - `MercadoPagoService`
- Estandarización de niveles (`debug/info/warning/error/critical`) para reducir ruido y mejorar alertamiento.

### 🧱 Manejo de Errores

#### Excepciones con mejor trazabilidad

- Refactor de rethrows en servicios de pago para preservar excepción previa (`previous`) y mantener stack trace original.

#### Production Sync

- Logging explícito para:
  - Configuración incompleta
  - Respuestas HTTP no exitosas
  - Errores de red/excepciones al consumir snapshot remoto

### ✅ Tests

- Nuevas validaciones en `PaymentWebhookControllerTest` para asegurar sanitización de metadata de retorno cancelado en Transbank.
- Nuevos tests en `ProductionSyncServiceTest` para casos de logging en configuración faltante, HTTP no exitoso y excepción de conexión.
- Nuevo `FlowLogMatrixTest` para validar el mapeo de niveles por evento y fallback por defecto.

---

## [1.9.4] - 2026-06-01

### 🔄 Cambios

#### Salesforce OAuth — refinamientos de auto-reconexión y refresh

- `CreateSalesforceCaseJob` ahora intenta `tryAutoReconnect()` tanto cuando OAuth está marcado como desconectado como cuando no hay token en caché, antes de omitir el envío.
- `salesforce:refresh-token` dejó de forzar `Forrest::refresh()` cuando ya existe token en caché; en ese caso ahora sincroniza y persiste backups (`token_cache_backup` / `refresh_token_cache_backup`) para evitar `invalid_grant` en escenarios con rotación de refresh token.
- `SalesforceService::updateTokenBackup()` detecta refresh token rotado dentro del blob de token y lo sincroniza en caché + DB.
- El scheduler de `salesforce:refresh-token` quedó explícito como `cron('0 */20 * * *')` con `withoutOverlapping()` en `routes/console.php` (compatibilidad con versión instalada).

---

## [1.9.3] - 2026-05-29

### 🔄 Cambios

#### Salesforce OAuth — Auto-reconexión silenciosa tras pérdida de token

Resuelve la pérdida de sincronización que ocurría al limpiar el caché (deployments, restart de Redis).

**Problema raíz**: `omniphx/forrest` almacena el access token y el refresh token únicamente en el caché de Laravel (`forrest_token`, `forrest_refresh_token`). Al ejecutar `php artisan cache:clear`, ambas claves se eliminan. Sin el refresh token en caché, Forrest no puede renovar el access token y lanza `MissingResourceException`, lo que provocaba marcación manual como "desconectado" en el panel.

**Solución implementada**:

- `SalesforceOAuthController::callback()` persiste el backup cifrado de `forrest_token` y `forrest_refresh_token` en `SiteSetting.extra_settings.salesforce_oauth` (`token_cache_backup`, `refresh_token_cache_backup`) tras cada OAuth exitoso.
- `SalesforceService::tryAutoReconnect()`: restaura ambos tokens al caché desde la DB y llama `Forrest::refresh()` para obtener un nuevo access token de Salesforce sin intervención del usuario. Retorna `bool`.
- `SalesforceService::updateTokenBackup()`: actualiza `token_cache_backup` en DB con el nuevo access token tras cada refresh.
- `CreateSalesforceCaseJob`: reordenados los checks — `isSalesforceOAuthMarkedDisconnected()` primero (fast path), luego `!Forrest::hasToken()` con llamada a `tryAutoReconnect()`.
- Nuevo comando `salesforce:refresh-token` (artisan): renueva el token proactivamente; si el token está en caché realiza refresh directo, si no intenta auto-reconexión desde backup en DB.
- Schedule: `salesforce:refresh-token` corre cada 20 horas via `routes/console.php` con `withoutOverlapping()`.

**Requisito post-deploy**: reconectar OAuth una vez desde `/admin/site-settings` para generar el backup inicial.

#### Panel — Proyectos inactivos visibles en SiteSettings

- El selector de proyecto en `SiteSettings` ahora incluye proyectos inactivos con prefijo `[Inactivo]` en lugar de filtrarlos.
- Ordenamiento actualizado: activos primero (`orderBy('is_active', 'desc')`), luego por nombre y comuna.

---

## [1.9.2] - 2026-05-27

### 🔒 Seguridad

#### Endurecimiento de autenticación API (`token.origin`)

- `EnsureTokenOriginIsAuthorized` ahora **rechaza requests sin bearer token** con 401 (antes los dejaba pasar).
- Tokens inválidos o inexistentes en BD también retornan 401 en lugar de pasar silenciosamente.
- Se corrigió el bug donde `$request->user()` era `null` en rutas sin `auth:sanctum`: el middleware ahora usa `PersonalAccessToken::findToken()` directamente, sin depender de sesión de usuario.
- Import corregido a `App\Models\PersonalAccessToken` (modelo personalizado con `authorized_url` y scope `active`).
- Verificación explícita de expiración de token (`expires_at`).

#### Ocultamiento de datos sensibles en `/api/v1/site-config`

- Los campos `payment_gateways.*.config`, `price_source` y `price_percentage_source` **ya no se exponen públicamente**.
- Se muestran únicamente si el request incluye un bearer token válido y activo.
- `SiteSetting::forFrontend()` recibe la variable `$hasValidToken` derivada del bearer token del request.

---

## [1.9.1] - 2026-05-27

### 🔄 Cambios

#### Salesforce OAuth — Duración y Reconexión de Token

- Se incorporó configuración explícita de OAuth scope y prompt para robustecer la entrega de `refresh_token` en el flujo WebServer.
- Nuevas variables de configuración para Salesforce OAuth:
  - `SF_OAUTH_SCOPE` (default: `api refresh_token offline_access`)
  - `SF_OAUTH_PROMPT` (default: `consent`)
- `CreateSalesforceCaseJob` ahora evita reintentos cuando OAuth ya está marcado como desconectado en `SiteSettings`.
- Se reduce ruido operativo por fallas repetidas `invalid_grant` y se mantiene la señal clara de reconexión manual requerida en panel admin.
- Cobertura de tests actualizada para validar el nuevo comportamiento de omisión cuando OAuth está desconectado.

---

## [1.9.0] - 2026-05-20

### ✨ Agregado

#### Permisos y Control de Acceso (Spatie)

- Integración de `spatie/laravel-permission` para control de acceso granular
- Rol `marketing` con acceso restringido a recursos específicos del panel
- Roles y permisos registrados en el seeder principal

#### Canal de Contacto (ContactChannel)

- Nuevo modelo `ContactChannel` con recurso Filament completo
- Tabla `contact_channels` con campos: nombre, código, icono, color, estado
- Sincronización de canales desde Salesforce con migración idempotente
- Badges de color dinámicos usando `Filament\Support\Colors\Color`
- Resource con List, Create, Edit y filtros de estado

#### Actividad de Usuarios

- Página personalizada `UserActivitiesPage` en Filament para visualizar el log de actividad por usuario
- Vista Blade dedicada con historial detallado de acciones
- Tests de cobertura para la página y vista

#### Identidad Visual Modo Oscuro

- Campo `logo_dark_id` con `CuratorPicker` en SiteSettings (tab Branding)
- `AdminPanelProvider` carga logo claro u oscuro según el modo activo del panel
- Tests de cobertura para la selección dinámica de logo

#### Acceso y Validación

- Campo RUT en el formulario de usuario con validación de formato chileno
- Eliminación de rol duplicado al registrar usuarios
- Restricción de acceso al panel administrativo según permisos Spatie

#### QR y Enlaces de Asesores

- Acción de creación de shortlink QR desde la tabla de asesores
- Mejoras de descripción y formato en formularios/infolist de Short Links
- Nuevo flujo de redirección WhatsApp para asesores con helpers UTM

#### Salesforce - Métricas Comerciales de Brokers

- Nuevo comando `salesforce:sync-broker-metrics` para recalcular métricas comerciales desde snapshots locales de oportunidades
- Programación en scheduler cada 15 minutos con `withoutOverlapping()` para mantener datos de brokers actualizados

#### Herramientas y Flujo de Agentes

- Actualización de instrucciones y contexto operativo para agentes (`AGENTS.md` y `copilot-instructions.md`)
- Ajustes de tooling de desarrollo para mejorar consistencia del flujo de asistencia en el repositorio

### 🔄 Cambios

#### Importación CSV de Contactos

- Flujo del wizard ajustado para seleccionar `canal` antes de definir mapeos de columnas.
- Página de progreso de importación registrada en Filament y navegación del panel.
- Mapeo CSV robustecido con normalización de llaves y aliases:
  - `rango_renta` como llave canónica (con limpieza de aliases legacy).
  - `apellido` como llave canónica única (sin duplicar `apellidos`).
  - Teléfonos normalizados a solo dígitos (sin `+` ni espacios).
  - Normalización de texto con reemplazo de `_` por espacios para campos no email.
- Enriquecimiento de UTMs durante importación y sincronización (`utm_source`, `utm_campaign`, `utm_content`, `utm_medium`, `utm_term`) desde aliases de marketing.
- Comando histórico `contact:normalize-rango-renta-key` con soporte `--dry-run` para normalizar registros existentes.
- Cobertura de pruebas actualizada para mapper CSV, normalización histórica y flujo del job de importación.

#### Curator y Tests

- Ajuste de estilo en `MediaForm` (closures y concatenación) para mantener consistencia de formato.
- Normalización de concatenación en test de QR short link para mayor legibilidad.
- Sin cambios funcionales en el flujo de redirección ni en la generación de short links.

#### Salesforce — Etapas de Proyecto

- Normalización centralizada de `etapa` con catálogo canónico y aliases legacy
- Sincronización de proyectos normaliza `Etapa__c` antes de persistir
- API y tablas del panel homologan representación de etapa (filtros, badges y payload)
- Migración de backfill para normalizar valores históricos en `proyectos.etapa`
- Tests unitarios y feature actualizados para cubrir normalización y casos legacy

#### Pricing Dinámico de Proyectos

- Incorporación de `descuento_maximo_unidad` y `descuento_maximo_cotizacion_web` en modelo, migraciones y recursos del panel
- Ajustes de `SiteSettings` para definir fuentes de descuento usadas por el pricing de API
- Cobertura de pruebas ajustada para validar persistencia, exposición y cálculo de descuentos

#### UX de Panel Filament

- Integración de script/asset para dual scroll en tablas extensas del panel
- Ajustes de visibilidad de columnas en Contact Submissions para priorizar lectura operativa (por ejemplo, `rango_renta` oculto por defecto)

#### Salesforce — Refinamiento de Mapeos

- Refinamiento de `SalesforceCaseMapper` para resolver website por canal con reglas más robustas
- Ajustes de mapeo para campos de proyecto legacy/canónicos, incluyendo manejo de `Proyect_ID__c`

---

## [1.8.0] - 2026-04-14

### ✨ Agregado

#### Short Links

- Nuevo modelo `ShortLink` con recurso Filament completo (List, Create, Edit)
- Rutas cortas configurables con slug, destino, estado y etiquetas UTM
- Acción `ExportShortLinksAction` con nombre nullable para exportaciones genéricas
- Infer automático de `utm_site` desde el request y mapeo al campo `Website` en Salesforce
- Icono de cursor outline en navegación de recursos

#### Salesforce — UI y Sincronización

- URL de lead de Salesforce visible como acción de vista rápida en submissions
- Columnas dinámicas de Salesforce expuestas en la tabla de submissions
- Acción de re-sincronización forzada de leads desde la tabla del panel
- Mejoras de UI en el formulario de submissions (defaults de slug, tag manager)

#### Frontend

- Poster para el video hero en la página principal
- Disclaimers configurables visibles en la sección hero
- Columna toggles habilitados en tablas para mayor flexibilidad operativa
- Tweaks de analítica en frontend con deduplicación de eventos

#### Pasarelas de Pago

- Columna `commerce_code` renombrada para mayor consistencia
- Link manual de pago configurable por pago en Filament
- Lógica de preferencia: el código de comercio persistido tiene prioridad sobre configuración

#### Logging

- Niveles de log ajustados a `debug` con lógica env-aware para no saturar producción

---

## [1.7.0] - 2026-04-07

### ✨ Agregado

#### SEO

- Tab SEO en SiteSettings con meta título, descripción, keywords, og:image
- Frontend React consume y aplica configuración SEO desde `siteConfig` context
- Tags Open Graph y meta description generados dinámicamente

#### Catálogo Público y Preview

- API de catálogo completamente pública (sin autenticación requerida)
- Middleware `CatalogPreviewMiddleware` para acceso de preview con token
- Campo `preview_path` en proyectos para generar URLs de preview
- Links de preview en el panel con token de acceso temporal
- Tests de cobertura para el middleware y tokens

#### Facturación y Pago

- Campos de facturación (`billing_name`, `billing_rut`, `billing_address`, etc.) en el flujo de pago
- Reutilización de datos del usuario pagador para pre-llenar campos de facturación
- Página pública de estado y resultado del pago sin autenticación
- No sobreescribir email/RUT del usuario al actualizar desde el formulario de pago

#### Cloudflare Turnstile

- Integración de Cloudflare Turnstile como captcha en el formulario de contacto
- Validación server-side del token Turnstile

#### MercadoPago Webhooks

- Verificación de firma en webhooks de Mercado Pago
- Mejoras en el procesamiento del formulario de contacto post-pago

#### Scripts de Header/Footer

- Inyección de scripts de header y footer configurables desde SiteSettings
- Precarga de `site-config` para evitar inserción doble de scripts
- Timeout configurable para el fetch de configuración
- Deduplicación de eventos Facebook Pixel

#### UTM y Rastreo

- Respeto de `utm_campaign` por defecto configurado en SiteSettings
- Soporte para legacy `auto-tagging` de UTM campaign
- Resolución del teléfono del asesor del proyecto para contacto
- Preferencia de teléfono y nombre del lead sobre datos legacy

---

## [1.6.0] - 2026-03-31

### ✨ Agregado

#### Salesforce — Flujo de Leads

- El formulario de contacto ahora crea Leads en lugar de Cases
- Reintentos automáticos de Lead ante campos inválidos con mapeo de UTMs
- Eliminación de campos no escribibles en el payload de Salesforce
- Resolución del ID de Salesforce del proyecto en el payload del lead
- Logging detallado de operaciones Salesforce

#### Formulario de Contacto — Enriquecimiento

- Campo de rango de ingresos (`income_range`) en el formulario de contacto
- Manejo de `project_types` por opción con rangos selectables
- Lógica condicional basada en proyectos en lugar de categorías
- Campos de ingresos e inversión agregados al mapper de Salesforce
- Soporte para aliases de campo y normalización de tokens
- RUT y datos de proyecto enviados al mapper de Salesforce

#### Catálogo y Curator

- Toggle `mostrar_plantas` en SiteSettings para mostrar/ocultar el catálogo
- Textos de catálogo no disponible configurables con RichEditor
- Curación de Curator y toggle de UI del catálogo
- `is_active` preservado en sincronización de proyectos

#### Preview y Tokens

- Generación de URLs de preview con token firmado
- Links de preview frontend con token de acceso
- Eliminación de la acción de activación masiva

#### QueuePendingList

- Widget `QueuePendingList` en el dashboard para monitorear trabajos pendientes en cola

#### Exporter

- `ContactSubmissionsExporter` con acción de exportación CSV

---

## [1.5.0] - 2026-03-24

### ✨ Agregado

#### GTM y Analítica

- Integración de Google Tag Manager configurable desde SiteSettings
- Soporte para Facebook Pixel en el Tag Manager
- Filtros de catálogo por slug de proyecto y comuna
- Ruta `/f` para filtros de catálogo
- Mejoras en el formulario de contacto con enhancements de tracking

#### Transbank Mall — Estabilización

- Persistencia de pagos Transbank y manejo completo de webhooks de retorno
- Logging detallado del flujo de checkout
- Bridge de redirección para el retorno de Transbank
- Validación del código de tienda (mall child code)
- Correcciones de lógica de comercio y favicon
- Soporte para errores HTTP globales en modo Mall
- Corrección de parámetros y mejora de manejo de errores

#### Tipo de Producto en Plantas

- Campo `tipo_producto` en el modelo `Plant`
- Normalización y filtros de `tipo_producto` en API y Filament
- Filtro con tests de cobertura para tipo de producto

#### Configuración Salesforce

- Tab de configuración de sincronización Salesforce en SiteSettings
- Filtro de sincronización de plantas por proyecto y tipo de producto

#### UI y Operación

- Logo de venta configurable desde SiteSettings y aplicado en frontend
- HtmlCodeEditor disponible como componente de formulario
- Manejo del cierre del dialog de plantas en frontend

---

## [1.4.0] - 2026-03-17

### ✨ Agregado

#### Sumisiones de Contacto

- Tabla `contact_submissions` con campos de venta y unidad
- Filtros de `unidad_sale` y activación masiva en la tabla de Filament
- Tokens de monto y moneda de reserva en templates de notificaciones

#### FinMail — Notificaciones de Email

- Integración del plugin `fin-mail` para notificaciones de correo transaccional
- Migraciones de tablas de email (`fin_mail_*`)
- Logging de actividad de negocio vinculado a eventos del sistema
- Wrap del registro del scheduler en try/catch para mayor estabilidad

#### UI de Plantas (Frontend)

- Interfaz actualizada del detalle de planta con estado de carga
- Asesores de proyecto expuestos en el payload de planta y en la UI
- Sincronización de imágenes de planta, branding y asesores desde Salesforce
- Soporte para ScrollSmoother en PlantsGrid
- Animaciones alternadas en las tarjetas de plantas
- Sello de descuento y refactoring del detalle de planta

#### Exportaciones y Pagos Manuales

- `ExportAction` habilitado para usuarios, pagos y plantas
- Soporte para pagos manuales con referencia libre
- API de disponibilidad de plantas mejorada

---

## [1.3.0] - 2026-03-10

### ✨ Agregado

#### Web Awesome 3.4.0

- Migración al paquete `@web.awesome.me` con versión 3.4.0
- Soporte actualizado para componentes React de Web Awesome

#### Filtros de Ubicación

- Filtros por región y comuna en la API de proyectos y catálogo
- Mejoras de UI en Filament para filtros de proyectos y plantas

---

## [1.2.0] - 2026-03-03

### ✨ Agregado

#### Sincronización de Plantas — Mejoras

- Job `SyncPlantsJob` con tests de cobertura
- Columna de imagen de portada visible en la tabla de plantas del panel
- Payloads de imagen de plantas en tests
- Timeout de reserva configurable con validación de UI

#### API de Plantas — Filtros y Documentación

- Filtros avanzados en la API de plantas (tipo, estado, proyecto, región)
- Endpoint de documentación de la API v1
- Tests de cobertura para filtros y documentación

#### Autenticación de API

- Gestión de API tokens en el panel Filament
- Middleware de origen (`origin`) para control de acceso
- Autenticación requerida para endpoints públicos de API

#### Activity Log

- `ActivityLogAuthorization` como middleware para restringir el log por perfil
- Seeder actualizado para incluir el permiso de activity log

#### Pruebas y Entorno

- Aislamiento con `sqlite_testing` para suite de tests
- Payloads de imágenes de plantas en escenarios de prueba

---

## [1.1.0] - 2026-02-28

### ✨ Agregado

#### Transbank Mall — Implementación

- `TransbankService` migrado de Simple a Mall (`WebpayMall`)
- Soporte para múltiples códigos de comercio por proyecto via `TRANSBANK_STORE_CODES` JSON
- `createTransaction()` con `commerce_code_store` dinámico resuelto desde el proyecto
- `confirmTransaction()` valida `commerceCodeStore` en respuesta vs proyecto
- Configuración en `config/payments.php` con `mall_mode` y `commerce_codes`
- Filament UI para gestión de códigos de comercio por proyecto

#### Sistema de Reservas de Plantas

- Tabla `plant_reservations` con timeout configurable
- Job `ExpireReservations` para expirar reservas vencidas
- API de disponibilidad considera reservas activas y pagos completados
- Dialog de confirmación de reserva en frontend

#### PaymentGatewayDialog

- Componente React `PaymentGatewayDialog` integrado en Home
- Soporte para múltiples gateways desde un único dialog
- Dashboard con orden de widgets configurable

#### API de Monitoreo

- Widgets de monitoreo de API en el dashboard con tests
- Endpoint de documentación de API v1
- Autenticación requerida para endpoints administrativos

### 🔄 Cambios

#### Configuración del Proyecto

- Archivos de bootstrap cacheados removidos del tracking de git
- `TRANSBANK_STORE_CODES` como variable de entorno JSON para mapeo proyecto↔código
- Pruebas migradas a SQLite para aislamiento

---

## [1.0.0] - 2026-02-25

### ✨ Agregado

#### Gestión Centralizada de Medios (Filament Curator)

- Instalación e integración de `awcodes/filament-curator` v1.x
- Tabla `curator` para registro de archivos con metadata
- File Manager accesible en `/admin/media`
- CuratorPicker para todos los campos de imagen:
  - Logo principal (`logo_id`)
  - Logo modo oscuro (`logo_dark_id`)
  - Favicon (`favicon_id`)
  - Ícono/Isotipo (`icon_id`)
  - Banner promocional (`banner_image_id`)
- Integración de `AttachCuratorMediaPlugin` en RichEditor para mantenimiento
- CropperJS para edición de imágenes
- Glide token generado para transformaciones de imagen

#### Sistema de Mantenimiento Avanzado

- RichEditor WYSIWYG para editar mensajes de mantenimiento
- Toggle para cambiar entre vista enriquecida y HTML plano
- Web Awesome `<wa-dialog>` component (reemplaza overlay custom)
- Prevención de cierre de diálogo mientras maintenance_mode está activo
- Gestión de clase `mantencion` en document.body
- Attachment de imágenes via Curator en mensaje de mantenimiento
- Campo `maintenance_use_html` para modo HTML

#### UI/UX

- Banner promocional con imagen y link configurables
- Integración de Web Awesome 3.4.0 en componentes del frontend y mantenimiento
- 11 temas Web Awesome disponibles en configuración
- Estilos SCSS para maintenance dialog con Web Awesome
- Soporte para múltiples paletas de colores

#### Estructuras de Base de Datos

- Migración: `2026_02_25_122347_add_transbank_commerce_code_to_proyectos.php`
  - Campo `transbank_commerce_code` en proyectos para multiples códigos comerciales
- Migración: `2026_02_25_124607_add_banner_fields_to_site_settings.php`
  - Campos `banner_image` y `banner_link`
- Migración: `2026_02_25_135153_add_maintenance_use_html_to_site_settings.php`
  - Campo `maintenance_use_html` (boolean)
- Migración: `2026_02_25_140351_create_curator_table.php` (auto-generada)
  - 17 columnas de metadata para archivos
  - Soporte para tenant awareness
- Migración: `2026_02_25_142024_add_curator_media_ids_to_site_settings.php`
  - Columnas `logo_id`, `logo_dark_id`, `icon_id`, `favicon_id`, `banner_image_id`
  - Foreign keys a tabla `curator` con `onDelete('set null')`

#### Backend (Laravel/Filament)

- SiteSetting modelo:
  - Relaciones `belongsTo(Media)` para todos los campos de imagen
  - Método `forFrontend()` que carga URLs directas desde Curator Media
  - Actualizacion de fillable para nuevos campos `*_id`
- AdminPanelProvider actualizado:
  - Carga relaciones `logoMedia` y `faviconMedia`
  - Favicon y logo ahora usan URLs de Curator en lugar de disco branding
  - Registro de CuratorPlugin con grupo 'Sistema' y sort 98
- SiteSettings Filament Page:
  - 9+ tabs de configuración global
  - Branding tab: Todos los campos de imagen usan CuratorPicker
  - Banner tab: Banner image via CuratorPicker
  - Mantenimiento tab: RichEditor con AttachCuratorMediaPlugin
  - Validaciones en Toggle de mantenimiento
  - HTML mode toggle con lógica de dehydration

#### Frontend (React)

- Componente MaintenanceMode:
  - Web Awesome `<wa-dialog>` (modal behavior)
  - Uso de `dialog.open` property (no métodos deprecated)
  - Event listener en `wa-hide` para prevenir cierre
  - Gestión de clase `mantencion` en body
  - HTML rendering via `dangerouslySetInnerHTML`
- Componente BannerPromo:
  - Renderizado de banner image
  - Click handling para links (internal/external)
- App.jsx: Integración de MaintenanceMode
- Home.jsx: Integración de BannerPromo antes de hero

#### Build & Tooling

- Creación de `tailwind.config.js`
  - Content paths para Filament y Curator views
  - Asegura que Tailwind procese clases de Curator
- theme.css actualizado:
  - Imports para Filament, Curator, CropperJS CSS
  - @source directives para scanning de Filament y Curator componentes
- Vite buildeo exitoso con todos los assets compilados
- Pint formatting configurado y funcionando

### 🔄 Cambios

#### Model Updates

- `Proyecto` model: Removidas relaciones innecesarias con PaymentPlan
- `SiteSetting` model: Migracion de relaciones de disco a Curator Media
- Proyectos Form schema reorganizado en 2 secciones principales

#### Admin Panel

- Logo y favicon ahora cargan desde Curator en lugar de disco branding
- Todos los campos de imagen migrados de FileUpload a CuratorPicker
- RichEditor cambió de attachments en disco a Curator Media attachments

#### Frontend

- Maintenance overlay reemplazado por Web Awesome dialog component
- Dialog styling con SCSS personalizado para Web Awesome
- Body class management implementado para estado de mantenimiento

### 🐛 Fixes

- Filament 5 import issues: Section moved from Forms → Schemas namespace
- RichEditor fileAttachmentsModel() method removed (no existe en Filament 5)
- CuratorPicker field binding fix: Usar `_id` suffix para foreign keys
- AdminPanelProvider: Removida referencia al disco branding innecesario
- Dialog close prevention: Previene cierre de wa-dialog via event listener

### 🗑️ Removido

- CustomOverlay CSS component (reemplazado por Web Awesome dialog)
- FileUpload components en SiteSettings (reemplazados por CuratorPicker)
- Relaciones de disco branding en favor de Curator Media
- Método `fileAttachmentsDisk/Directory/Visibility` en RichEditor

### 📦 Dependencias Agregadas

```json
{
  "awcodes/filament-curator": "^1.x"
}
```

Instaladas automáticamente:

- `crop/cropper`: ^1.6.2 (CropperJS)
- `league/php-mime-type-detection`: ^1.x
- Otros dependencies de Curator

### 📝 Documentación

- README.md completamente reescrito con:
  - Stack tecnológico detallado
  - Arquitectura de carpetas
  - Características principales
  - Guía de instalación completa
  - Comandos comunes
  - Estructura de base de datos
  - Convenciones de código
- CHANGELOG.md creado (este archivo)

### 🔐 Seguridad

- Foreign keys en `site_settings` → `curator` con `onDelete('set null')`
- Escenarios de cascada considerados en migraciones
- HTML sanitization pasada en RichEditor via Filament

### ✅ Testing

- 5 migraciones ejecutadas exitosamente
- Frontend buildeo sin errores (Exit Code 0)
- Pint formatting pasó (todos los builds)
- Errores pre-existentes ignorados (ProjectPaymentPlanResource)

### 🎯 Casos de Uso

**Flujo de Upload de Logo:**

1. Admin va a `/admin/site-settings` → Branding tab
2. Hace click en CuratorPicker para logo
3. Sube imagen desde File Manager o carga existente
4. Imagen se registra en tabla `curator`
5. `logo_id` se guarda en `site_settings`
6. Relación `logoMedia()` resuelve la URL
7. Logo aparece en admin panel y frontend automáticamente

**Flujo de Attachment en Maintenance Message:**

1. Admin activa `maintenance_mode`
2. Escribe mensaje en RichEditor
3. Hace click en botón "Attach Curator Media"
4. Selecciona imagen del File Manager `/admin/media`
5. Imagen se inserta en el contenido HTML
6. Se registra en tabla `curator`
7. Frontend renderiza con Web Awesome dialog

### 🚀 Deployment

Antes de deployar a producción:

1. Ejecutar `php artisan migrate --force`
2. Verificar que `storage/` está writable
3. Ejecutar `php artisan storage:link`
4. Ejecutar `php artisan filament:cache-components`
5. Build frontend: `cd frontend && npm run build && cd ..`
6. Ejecutar `php artisan optimize`

---

## Notas para Desarrolladores

### Estructura de Migrations

Las migraciones se ejecutan en orden cronológico. Verificar que las FK están en orden:

- `2026_02_25_140351_create_curator_table.php` debe ejecutarse antes de
- `2026_02_25_142024_add_curator_media_ids_to_site_settings.php`

### Troubleshooting

**Logo no carga en admin:**

- Verificar que `logo_id` tiene valor en DB
- Verificar que relación `logoMedia()` está configurada
- Ejecutar `php artisan optimize:clear`

**Attachment en RichEditor no aparece:**

- Verificar que `AttachCuratorMediaPlugin::make()` está registrado
- Verificar que toolbar buttons include `'attachCuratorMedia'`
- Comprobar que tabla `curator` tiene registros

**Styles de Curator incompletos:**

- Ejecutar `npm run build` para compilar tailwind
- Verificar content paths en `tailwind.config.js`
- Limpiar caché: `php artisan optimize:clear`

### Próximas Mejoras Potenciales

- [ ] Integración con Glide para transformaciones de imagen dinámicas
- [ ] Variant storage para diferentes tamaños de imagen
- [ ] Soft delete para archivos en Curator
- [ ] Auditoría de cambios en SiteSettings
- [ ] Webhook para sincronización en tiempo real
- [ ] API endpoint para obtener SiteSettings (authenticated)

---

**Stack Versions Utilizadas:**

- Laravel 12.49.0
- Filament 5.x
- PHP 8.4.16
- React 19.x
- Web Awesome 3.4.0
- Tailwind CSS 4.x
