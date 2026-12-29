<?php

namespace App\Support;

use Filament\Forms\Components\TextInput;

class CssClassInput
{
    public static function make(
        string $name,
        string $label = 'Clase CSS personalizada (opcional)',
        string $placeholder = 'Ej: object-pos-top rounded-4',
    ): TextInput {
        return TextInput::make($name)
            ->label($label)
            ->placeholder($placeholder)
            ->helperText('Clases Bootstrap 5 o definidas en CSS Personalizado.')
            ->maxLength(255)
            ->nullable();
    }
}
