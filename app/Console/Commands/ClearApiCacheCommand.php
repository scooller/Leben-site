<?php

namespace App\Console\Commands;

use App\Support\ApiCache;
use Illuminate\Console\Command;

class ClearApiCacheCommand extends Command
{
    protected $signature = 'api:clear-cache';

    protected $description = 'Invalida el caché versionado de la API y fuerza a los frontends React a refrescar sus datos.';

    public function handle(): int
    {
        $version = ApiCache::flushAll();

        $this->info("API cache cleared. New version: {$version}");

        return self::SUCCESS;
    }
}
