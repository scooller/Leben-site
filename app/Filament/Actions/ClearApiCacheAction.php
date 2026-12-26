<?php

namespace App\Filament\Actions;

use App\Support\ApiCache;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ClearApiCacheAction
{
    public static function make(): Action
    {
        return Action::make('clear_api_cache')
            ->label('Borrar caché API')
            ->icon('heroicon-o-arrow-path')
            ->color('warning')
            ->tooltip('Invalida el caché de la API y fuerza a React a cargar los últimos cambios')
            ->action(function (): void {
                $version = ApiCache::flushAll();

                Notification::make()
                    ->success()
                    ->title('Caché invalidado')
                    ->body("Se limpió el caché de la API y se actualizó la versión ({$version}) para React.")
                    ->send();
            });
    }
}
