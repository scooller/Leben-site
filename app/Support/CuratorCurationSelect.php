<?php

namespace App\Support;

use Awcodes\Curator\Models\Media;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;

class CuratorCurationSelect
{
    public static function make(string $field, string $mediaField, string $label = 'Curación / Recorte'): Select
    {
        return Select::make($field)
            ->label($label)
            ->options(fn (Get $get): array => self::optionsForState($get($mediaField)))
            ->placeholder('Original (sin curación)')
            ->nullable()
            ->visible(fn (Get $get): bool => count(self::optionsForState($get($mediaField))) > 0);
    }

    /**
     * @return array<string, string>
     */
    public static function optionsForState(mixed $mediaState): array
    {
        if (blank($mediaState)) {
            return [];
        }

        $curations = null;
        $mediaId = null;

        if (is_numeric($mediaState)) {
            $mediaId = (int) $mediaState;
        } elseif (is_array($mediaState)) {
            $first = isset($mediaState['id']) ? $mediaState : reset($mediaState);
            if (is_array($first)) {
                if (is_array($first['curations'] ?? null)) {
                    $curations = $first['curations'];
                }
                if (is_numeric($first['id'] ?? null)) {
                    $mediaId = (int) $first['id'];
                }
            } elseif (is_numeric($first)) {
                $mediaId = (int) $first;
            }
        }

        if ($curations === null && $mediaId !== null) {
            $curations = Media::query()->whereKey($mediaId)->value('curations');
            if (is_string($curations)) {
                $curations = json_decode($curations, true);
            }
        }

        if (! is_array($curations) || $curations === []) {
            return [];
        }

        $options = [];
        foreach ($curations as $entry) {
            $key = $entry['curation']['key'] ?? ($entry['key'] ?? null);
            if (is_string($key) && trim($key) !== '') {
                $cleanKey = trim($key);
                $options[$cleanKey] = $cleanKey;
            }
        }

        return $options;
    }

    public static function resolveUrl(?Media $media, ?string $curationKey): ?string
    {
        if (! $media) {
            return null;
        }

        if (filled($curationKey) && $media->hasCuration($curationKey)) {
            $curation = $media->getCuration($curationKey);
            $url = $curation['url'] ?? null;
            if (is_string($url) && trim($url) !== '') {
                return $url;
            }
        }

        return $media->url;
    }
}
