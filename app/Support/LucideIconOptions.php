<?php

namespace App\Support;

use Filament\Forms\Components\Select;

class LucideIconOptions
{
    /**
     * Curated Lucide icon options (kebab-case names matching frontend ButtonIcon.jsx).
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return [
            'arrow-right' => 'Flecha derecha (arrow-right)',
            'arrow-up-right' => 'Flecha diagonal / Externo (arrow-up-right)',
            'chevron-right' => 'Chevron derecha (chevron-right)',
            'external-link' => 'Enlace externo (external-link)',
            'plus' => 'Más (plus)',
            'search' => 'Buscar / Lupa (search)',
            'compass' => 'Brújula / Experiencias (compass)',
            'sparkles' => 'Destacado / Experiencias (sparkles)',
            'message-circle' => 'WhatsApp / Chat (message-circle)',
            'phone' => 'Teléfono (phone)',
            'mail' => 'Correo electrónico (mail)',
            'send' => 'Enviar (send)',
            'calendar' => 'Agendar / Calendario (calendar)',
            'clock' => 'Horario / Reloj (clock)',
            'user-plus' => 'Registro / Nuevo usuario (user-plus)',
            'users' => 'Equipo / Asesores (users)',
            'building-2' => 'Edificio / Proyecto (building-2)',
            'home' => 'Casa / Departamento (home)',
            'map-pin' => 'Ubicación / Mapa (map-pin)',
            'key-round' => 'Llave / Entrega (key-round)',
            'landmark' => 'Inversión / Finanzas (landmark)',
            'trending-up' => 'Rentabilidad (trending-up)',
            'calculator' => 'Cotizador / Calculadora (calculator)',
            'badge-percent' => 'Descuento / Promoción (badge-percent)',
            'download' => 'Descargar (download)',
            'file-text' => 'Documento / Brochure (file-text)',
            'play' => 'Reproducir video (play)',
            'eye' => 'Ver detalle (eye)',
            'heart' => 'Favorito / Corazón (heart)',
            'star' => 'Estrella (star)',
            'check-circle-2' => 'Confirmación / Check (check-circle-2)',
            'shield-check' => 'Seguridad / Garantía (shield-check)',
            'info' => 'Información (info)',
        ];
    }

    public static function select(string $name, string $label = 'Ícono del Botón (opcional)'): Select
    {
        return Select::make($name)
            ->label($label)
            ->options(self::options())
            ->searchable()
            ->placeholder('Sin ícono')
            ->nullable();
    }
}
