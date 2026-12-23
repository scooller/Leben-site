<?php

namespace App\Filament\Resources\ContentPages\Tables;

use App\Filament\Resources\ContentPages\ContentPageResource;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ContentPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('slug')
                    ->label('Slug')
                    ->badge()
                    ->color('sky')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sections_count')
                    ->label('Secciones')
                    ->counts('sections')
                    ->badge()
                    ->color('teal')
                    ->sortable(),

                ToggleColumn::make('is_published')
                    ->label('Publicada')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Modificada')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('viewPage')
                    ->label('Ver página')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Page $record): string => ContentPageResource::frontendUrl($record))
                    ->openUrlInNewTab(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
