<?php

namespace App\Filament\Resources\ContentPages\Pages;

use App\Filament\Actions\ClearApiCacheAction;
use App\Filament\Resources\ContentPages\ContentPageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContentPages extends ListRecords
{
    protected static string $resource = ContentPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ClearApiCacheAction::make(),
            CreateAction::make(),
        ];
    }
}
