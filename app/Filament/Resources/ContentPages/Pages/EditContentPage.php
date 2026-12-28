<?php

namespace App\Filament\Resources\ContentPages\Pages;

use App\Filament\Actions\ClearApiCacheAction;
use App\Filament\Resources\ContentPages\ContentPageResource;
use App\Models\Page;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditContentPage extends EditRecord
{
    protected static string $resource = ContentPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ClearApiCacheAction::make(),
            Action::make('saveHeader')
                ->label('Guardar Cambios')
                ->icon('heroicon-m-document-check')
                ->color('primary')
                ->action('save'),
            Action::make('viewPage')
                ->label('Ver página')
                ->icon('heroicon-m-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (Page $record): string => ContentPageResource::frontendUrl($record))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
