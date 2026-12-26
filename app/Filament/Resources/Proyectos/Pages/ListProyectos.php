<?php

namespace App\Filament\Resources\Proyectos\Pages;

use App\Filament\Actions\ClearApiCacheAction;
use App\Filament\Actions\EraseAllProjectsAction;
use App\Filament\Actions\SyncProjectsAction;
use App\Filament\Resources\ProyectoResource;
use Asmit\ResizedColumn\HasResizableColumn;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProyectos extends ListRecords
{
    use HasResizableColumn;

    protected static string $resource = ProyectoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ClearApiCacheAction::make(),
            CreateAction::make(),
            SyncProjectsAction::make(),
            EraseAllProjectsAction::make(),
        ];
    }
}
