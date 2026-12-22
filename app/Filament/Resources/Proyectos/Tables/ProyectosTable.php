<?php

namespace App\Filament\Resources\Proyectos\Tables;

use App\Models\Proyecto;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Toggle;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\HtmlString;

/*
colores disponibles para badge:
 red,orange,amber,yellow,lime,green,emerald,teal,cyan,sky,blue,indigo,violet,purple,fuchsia,pink,rose,
*/

class ProyectosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->dragReorderableColumns()
            ->stickableColumns()
            ->description(function (): ?Htmlable {
                $inactiveProjects = Proyecto::query()
                    ->where('is_active', false)
                    ->orderBy('name')
                    ->pluck('name')
                    ->filter()
                    ->values();

                if ($inactiveProjects->isEmpty()) {
                    return null;
                }

                $count = $inactiveProjects->count();
                $names = $inactiveProjects->implode('</span>,<span class="fi-color fi-color-rose fi-text-color-700 dark:fi-text-color-200 fi-badge fi-size-sm">');

                return new HtmlString(
                    '<div class="text-sm text-amber-600 dark:text-amber-400 font-medium py-1">'
                    ."⚠️ <strong>{$count} proyecto(s) inactivo(s):</strong> <span class='fi-color fi-color-rose fi-text-color-700 dark:fi-text-color-200 fi-badge fi-size-sm'>{$names}</span>. Sus plantas no se muestran en el catálogo público ni en la API."
                    .'</div>'
                );
            })
            ->columns(self::getColumns())
            ->defaultSort('sort_order', 'asc')
            ->reorderable('sort_order')
            ->filters(self::getFilters())
            ->recordActions([
                EditAction::make(),
                Action::make('toggleActive')
                    ->label(fn (Proyecto $record): string => $record->is_active ? 'Desactivar' : 'Activar')
                    ->icon(fn (Proyecto $record): string => $record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->color(fn (Proyecto $record): string => $record->is_active ? 'warning' : 'success')
                    ->action(fn (Proyecto $record): bool => $record->update([
                        'is_active' => ! $record->is_active,
                    ]))
                    ->successNotificationTitle(fn (?Proyecto $record = null): string => $record?->is_active ? '1 proyecto activado' : '1 proyecto desactivado'),
                Action::make('toggleUsarPaginaWeb')
                    ->label(fn (Proyecto $record): string => $record->usar_pagina_web ? 'Desactivar link' : 'Activar link')
                    ->icon(fn (Proyecto $record): string => $record->usar_pagina_web ? 'heroicon-o-link-slash' : 'heroicon-o-link')
                    ->color(fn (Proyecto $record): string => $record->usar_pagina_web ? 'warning' : 'info')
                    ->action(fn (Proyecto $record): bool => $record->update([
                        'usar_pagina_web' => ! $record->usar_pagina_web,
                    ]))
                    ->successNotificationTitle(fn (?Proyecto $record = null): string => $record?->usar_pagina_web ? 'Link externo activado' : 'Link externo desactivado'),
                Action::make('toggleFeatured')
                    ->label(fn (Proyecto $record): string => $record->is_featured ? 'Quitar destacado' : 'Destacado')
                    ->icon(fn (Proyecto $record): string => $record->is_featured ? 'heroicon-s-star' : 'heroicon-o-star')
                    ->color(fn (Proyecto $record): string => $record->is_featured ? 'warning' : 'success')
                    ->action(fn (Proyecto $record): bool => $record->update([
                        'is_featured' => ! $record->is_featured,
                    ]))
                    ->successNotificationTitle(fn (?Proyecto $record = null): string => $record?->is_featured ? 'Proyecto marcado como destacado' : 'Proyecto quitado de destacados'),
                Action::make('toggleEntregaInmediata')
                    ->label(fn (Proyecto $record): string => $record->entrega_inmediata ? 'Quitar Entrega Inmediata' : 'Entrega Inmediata')
                    ->icon(fn (Proyecto $record): string => $record->entrega_inmediata ? 'heroicon-o-moon' : 'heroicon-o-fire')
                    ->color(fn (Proyecto $record): string => $record->entrega_inmediata ? 'gray' : 'warning')
                    ->action(fn (Proyecto $record): bool => $record->update([
                        'entrega_inmediata' => ! $record->entrega_inmediata,
                    ]))
                    ->successNotificationTitle(fn (?Proyecto $record = null): string => $record?->entrega_inmediata ? 'Entrega inmediata activada' : 'Entrega inmediata desactivada'),
                Action::make('viewInSalesforce')
                    ->label('Ver en Salesforce')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(
                        fn (Proyecto $record): ?string => filled($record->salesforce_id)
                            ? "https://leben.lightning.force.com/lightning/r/Proyecto__c/{$record->salesforce_id}/view"
                            : null,
                        shouldOpenInNewTab: true
                    )
                    ->visible(fn (Proyecto $record): bool => filled($record->salesforce_id)),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('deactivateSelected')
                        ->label('Desactivar seleccionadas')
                        ->icon('heroicon-o-x-circle')
                        ->color('warning')
                        ->requiresConfirmation()
                        ->action(function (Collection $records): void {
                            $records->each->update([
                                'is_active' => false,
                            ]);
                        })
                        ->successNotificationTitle(fn ($records = null): string => ($count = is_countable($records) ? count($records) : null) ? "{$count} ".($count === 1 ? 'proyecto desactivado' : 'proyectos desactivados') : 'Proyectos desactivados'),
                    BulkAction::make('bulkUsarPaginaWeb')
                        ->label('Activar link')
                        ->icon('heroicon-o-link')
                        ->color('info')
                        ->schema([
                            Toggle::make('usar_pagina_web')
                                ->label('Activar link externo (Página Web)')
                                ->default(true),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $records->each->update([
                                'usar_pagina_web' => (bool) ($data['usar_pagina_web'] ?? false),
                            ]);
                        })
                        ->successNotificationTitle('Link externo actualizado en proyectos seleccionados'),
                    BulkAction::make('bulkFeatured')
                        ->label('Destacado')
                        ->icon('heroicon-o-star')
                        ->color('success')
                        ->schema([
                            Toggle::make('is_featured')
                                ->label('Mostrar como Destacado en Home')
                                ->default(true),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $records->each->update([
                                'is_featured' => (bool) ($data['is_featured'] ?? false),
                            ]);
                        })
                        ->successNotificationTitle('Estado Destacado actualizado en proyectos seleccionados'),
                    BulkAction::make('bulkEntregaInmediata')
                        ->label('Entrega Inmediata')
                        ->icon('heroicon-o-fire')
                        ->color('warning')
                        ->schema([
                            Toggle::make('entrega_inmediata')
                                ->label('Entrega Inmediata')
                                ->default(true),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $records->each->update([
                                'entrega_inmediata' => (bool) ($data['entrega_inmediata'] ?? false),
                            ]);
                        })
                        ->successNotificationTitle('Entrega Inmediata actualizada en proyectos seleccionados'),
                    DeleteBulkAction::make()
                        ->successNotificationTitle(fn ($records = null): string => ($count = is_countable($records) ? count($records) : null) ? "{$count} ".($count === 1 ? 'proyecto eliminado' : 'proyectos eliminados') : 'Proyectos eliminados'),
                ]),
            ]);
    }

    public static function getColumns(): array
    {
        return [
            TextInputColumn::make('sort_order')
                ->label('Orden')
                ->sortable()
                ->rules(['integer']),

            TextColumn::make('name')
                ->label('Nombre')
                ->searchable()
                ->sortable()
                ->sticky(),

            TextColumn::make('etapa')
                ->label('Etapa')
                ->badge()
                ->formatStateUsing(fn (?string $state): ?string => Proyecto::etapaLabel($state))
                ->color(fn (?string $state): string => match (Proyecto::normalizeEtapa($state)) {
                    'postventa' => 'emerald',
                    'permiso_edificacion' => 'orange',
                    'demolicion' => 'red',
                    'inicio_obra' => 'amber',
                    'excavacion_masiva' => 'yellow',
                    'obra_gruesa' => 'rose',
                    'terminaciones' => 'violet',
                    'recepcion_municipal_y_copropiedad' => 'indigo',
                    'escrituracion' => 'blue',
                    'entrega' => 'sky',
                    default => 'gray',
                })
                ->sortable()
                ->searchable(),

            TextColumn::make('descuento_defecto_cotizacion_web')
                ->label('Desc. Defecto Web')
                ->badge()
                ->color('teal')
                ->formatStateUsing(fn ($state): string => $state !== null ? number_format((float) $state, 2, ',', '.').'%' : '-')
                ->sortable(),

            TextColumn::make('descuento_maximo_unidad')
                ->label('Desc. Máx. Unidad')
                ->badge()
                ->color('amber')
                ->formatStateUsing(fn ($state): string => $state !== null ? number_format((float) $state, 2, ',', '.').'%' : '-')
                ->sortable()
                ->sticky(),

            TextColumn::make('descuento_iva')
                ->label('Dcto. IVA')
                ->badge()
                ->color('purple')
                ->formatStateUsing(fn ($state): string => $state !== null ? number_format((float) $state, 2, ',', '.').'%' : '-')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            TextColumn::make('comuna')
                ->label('Comuna')
                ->sortable()
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: true),

            TextColumn::make('region')
                ->label('Región')
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: true),

            TextColumn::make('asesores.full_name')
                ->label('Asesores')
                ->badge()
                ->separator(',')
                ->limitList(2)
                ->toggleable(isToggledHiddenByDefault: true)
                ->expandableLimitedList(),

            TextColumn::make('rut')
                ->label('RUT')
                ->toggleable(isToggledHiddenByDefault: true),

            TextColumn::make('plantas_count')
                ->label('Plantas')
                ->counts('plantas')
                ->toggleable(isToggledHiddenByDefault: true)
                ->sortable(),

            // tipo
            TextColumn::make('tipo')
                ->label('Tipo')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'best' => 'emerald',
                    'broker' => 'blue',
                    'home' => 'amber',
                    'icon' => 'cyan',
                    'invest' => 'violet',
                    default => 'gray',
                })
                ->sortable()
                ->searchable(),

            // codigo comercio
            TextColumn::make('transbank_commerce_code')
                ->label('Código Comercio')
                ->sortable()
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: false),

            TextColumn::make('manual_payment_link')
                ->label('Enlace de Pago Manual')
                ->sortable()
                ->searchable()
                ->toggleable(isToggledHiddenByDefault: true),

            IconColumn::make('entrega_inmediata')
                ->label('Entrega Inmediata')
                ->boolean()
                ->trueIcon(Heroicon::OutlinedFire)
                ->falseIcon(Heroicon::OutlinedMoon)
                ->color(fn (bool $state): string => $state ? 'amber' : 'gray')
                ->toggleable(isToggledHiddenByDefault: false),

            // active
            IconColumn::make('is_active')
                ->label('Activo')
                ->boolean()
                ->color(fn (bool $state): string => $state ? 'green' : 'red')
                ->sortable(),

            ToggleColumn::make('is_featured')
                ->label('Destacado')
                ->sortable(),

            TextColumn::make('created_at')
                ->label('Creado')
                ->dateTime('d/m/Y H:i')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            TextColumn::make('updated_at')
                ->label('Actualizado')
                ->dateTime('d/m/Y H:i')
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    public static function getFilters(): array
    {
        return [
            SelectFilter::make('etapa')
                ->label('Etapa')
                ->multiple()
                ->options(Proyecto::etapaOptions())
                ->searchable(),

            SelectFilter::make('region')
                ->label('Región')
                ->multiple()
                ->options(
                    fn (): array => Proyecto::query()
                        ->distinct()
                        ->whereNotNull('region')
                        ->where('region', '!=', '')
                        ->orderBy('region')
                        ->pluck('region', 'region')
                        ->toArray()
                )
                ->searchable()
                ->preload(),

            SelectFilter::make('comuna')
                ->label('Comuna')
                ->multiple()
                ->options(
                    fn (): array => Proyecto::query()
                        ->distinct()
                        ->whereNotNull('comuna')
                        ->where('comuna', '!=', '')
                        ->orderBy('comuna')
                        ->pluck('comuna', 'comuna')
                        ->toArray()
                )
                ->searchable()
                ->preload(),

            // tipo
            SelectFilter::make('tipo')
                ->label('Tipo')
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

            Filter::make('entrega_inmediata')
                ->label('Entrega Inmediata')
                ->toggle()
                ->query(fn ($query) => $query->where('entrega_inmediata', true)),
            Filter::make('sin_entrega_inmediata')
                ->label('Sin Entrega Inmediata')
                ->toggle()
                ->query(fn ($query) => $query->where('entrega_inmediata', false)),

            Filter::make('solo_activos')
                ->label('Solo activos')
                ->toggle()
                ->query(fn ($query) => $query->where('is_active', true)),
            Filter::make('solo_inactivos')
                ->label('Solo inactivos')
                ->toggle()
                ->query(fn ($query) => $query->where('is_active', false)),

            Filter::make('solo_destacados')
                ->label('Solo destacados')
                ->toggle()
                ->query(fn ($query) => $query->where('is_featured', true)),
        ];
    }
}
