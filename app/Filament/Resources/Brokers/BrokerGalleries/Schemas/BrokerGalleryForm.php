<?php

namespace App\Filament\Resources\Brokers\BrokerGalleries\Schemas;

use App\Models\CuratorMedia;
use Awcodes\Curator\Components\Forms\CuratorPicker;
use Awcodes\Curator\Facades\Curator;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrokerGalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Galeria')
                    ->schema([
                        Select::make('broker_id')
                            ->label('Broker')
                            ->relationship('broker', 'display_name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('title')
                            ->label('Titulo')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('year')
                            ->label('Ano')
                            ->numeric()
                            ->required()
                            ->minValue(2020)
                            ->maxValue(2100),

                        Select::make('month')
                            ->label('Mes')
                            ->required()
                            ->options([
                                1 => 'Enero',
                                2 => 'Febrero',
                                3 => 'Marzo',
                                4 => 'Abril',
                                5 => 'Mayo',
                                6 => 'Junio',
                                7 => 'Julio',
                                8 => 'Agosto',
                                9 => 'Septiembre',
                                10 => 'Octubre',
                                11 => 'Noviembre',
                                12 => 'Diciembre',
                            ]),

                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Toggle::make('is_published')
                            ->label('Publicada')
                            ->default(true),
                    ])
                    ->columns(2),

                Section::make('Imagenes')
                    ->description('Usa "Subir varias imágenes" para cargar muchas fotos de una vez desde tu PC o desde Curator.')
                    ->headerActions([
                        Action::make('bulk_add_images')
                            ->label('Subir varias imágenes')
                            ->icon('heroicon-o-arrow-up-tray')
                            ->color('primary')
                            ->modalHeading('Agregar múltiples imágenes')
                            ->modalSubmitActionLabel('Agregar a la galería')
                            ->form([
                                FileUpload::make('uploads')
                                    ->label('Subir fotos desde tu PC (arrastra o selecciona varias)')
                                    ->multiple()
                                    ->image()
                                    ->disk(fn (): string => Curator::getDiskName())
                                    ->directory('broker-galleries')
                                    ->visibility(fn (): string => Curator::getVisibility())
                                    ->reorderable()
                                    ->appendFiles()
                                    ->maxParallelUploads(4),

                                CuratorPicker::make('existing_media_ids')
                                    ->label('O seleccionar varias desde Biblioteca (Curator)')
                                    ->multiple(),
                            ])
                            ->action(function (array $data, Get $get, Set $set): void {
                                $disk = Curator::getDiskName();
                                $visibility = Curator::getVisibility();
                                $storage = Storage::disk($disk);
                                $mediaRecords = [];

                                foreach ((array) ($data['uploads'] ?? []) as $path) {
                                    if (! is_string($path) || $path === '' || ! $storage->exists($path)) {
                                        continue;
                                    }

                                    $fullPath = $storage->path($path);
                                    $dimensions = is_file($fullPath) ? @getimagesize($fullPath) : false;
                                    $filename = pathinfo($path, PATHINFO_FILENAME);
                                    $ext = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
                                    $dir = trim((string) pathinfo($path, PATHINFO_DIRNAME), './');

                                    $media = CuratorMedia::create([
                                        'disk' => $disk,
                                        'directory' => $dir !== '' ? $dir : 'broker-galleries',
                                        'visibility' => $visibility,
                                        'name' => $filename,
                                        'path' => $path,
                                        'width' => is_array($dimensions) ? ($dimensions[0] ?? null) : null,
                                        'height' => is_array($dimensions) ? ($dimensions[1] ?? null) : null,
                                        'size' => $storage->size($path),
                                        'type' => $storage->mimeType($path) ?: 'image/jpeg',
                                        'ext' => $ext ?: 'jpg',
                                        'title' => $filename,
                                    ]);

                                    $mediaRecords[$media->id] = $media->toArray();
                                }

                                $existingIds = [];
                                foreach ((array) ($data['existing_media_ids'] ?? []) as $entry) {
                                    if (is_array($entry) && isset($entry['id'])) {
                                        $mediaRecords[(int) $entry['id']] = $entry;
                                    } elseif (is_numeric($entry)) {
                                        $existingIds[] = (int) $entry;
                                    }
                                }

                                if ($existingIds !== []) {
                                    foreach (CuratorMedia::query()->whereIn('id', $existingIds)->get() as $existing) {
                                        $mediaRecords[$existing->id] = $existing->toArray();
                                    }
                                }

                                if ($mediaRecords === []) {
                                    return;
                                }

                                $items = is_array($get('items')) ? $get('items') : [];
                                $nextOrder = count($items);

                                foreach ($mediaRecords as $mediaData) {
                                    $items[(string) Str::uuid()] = [
                                        'image_id' => [(string) Str::uuid() => $mediaData],
                                        'caption' => null,
                                        'sort_order' => $nextOrder++,
                                        'is_active' => true,
                                    ];
                                }

                                $set('items', $items);

                                Notification::make()
                                    ->title(count($mediaRecords).' imagen(es) agregada(s). Recuerda guardar cambios.')
                                    ->success()
                                    ->send();
                            }),
                    ])
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items')
                            ->orderColumn('sort_order')
                            ->schema([
                                CuratorPicker::make('image_id')
                                    ->label('Imagen')
                                    ->required(),
                                TextInput::make('caption')
                                    ->label('Caption')
                                    ->maxLength(255),
                                TextInput::make('sort_order')
                                    ->label('Orden')
                                    ->numeric()
                                    ->default(0)
                                    ->minValue(0),
                                Toggle::make('is_active')
                                    ->label('Activa')
                                    ->default(true),
                            ])
                            ->columns(2)
                            ->addActionLabel('Agregar imagen individual')
                            ->itemLabel(function (array $state): string {
                                if (filled($state['caption'] ?? null)) {
                                    return (string) $state['caption'];
                                }
                                $img = $state['image_id'] ?? null;
                                $first = is_array($img) ? reset($img) : null;
                                $id = is_array($first) ? ($first['id'] ?? null) : (is_numeric($img) ? $img : null);

                                return 'Imagen #'.($id ?? 'nueva');
                            })
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->collapsed(),
                    ]),
            ]);
    }
}
