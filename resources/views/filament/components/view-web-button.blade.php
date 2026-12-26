<form method="POST" action="{{ route('filament.admin.clear-api-cache') }}" class="inline">
    @csrf
    <x-filament::button
        type="submit"
        color="warning"
        icon="heroicon-m-arrow-path"
        icon-position="before"
        size="sm"
        tooltip="Invalida el caché de la API y fuerza a React a cargar los últimos cambios">
        Borrar caché
    </x-filament::button>
</form>
<x-filament::button
    tag="a"
    :href="config('app.frontend_url_sale')"
    color="gray"
    icon="heroicon-m-globe-alt"
    icon-position="before"
    size="sm"
    target="_blank"
    rel="noopener noreferrer">
    Ver web Sale
</x-filament::button>
<x-filament::button
    tag="a"
    :href="config('app.frontend_url')"
    color="gray"
    icon="heroicon-o-globe-alt"
    icon-position="before"
    size="sm"
    target="_blank"
    rel="noopener noreferrer">
    Ver web
</x-filament::button>