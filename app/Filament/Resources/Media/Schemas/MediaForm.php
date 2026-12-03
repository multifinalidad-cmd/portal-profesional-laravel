<?php

namespace App\Filament\Resources\Media\Schemas;

use App\Support\MediaService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Archivo')
                    ->description('Formatos permitidos: JPG, PNG, WebP y PDF. Los archivos se guardan fuera de la carpeta pública y se sirven con validación y caché.')
                    ->schema([
                        FileUpload::make('path')
                            ->label('Archivo')
                            ->disk('local')
                            ->directory('media')
                            ->visibility('private')
                            ->storeFileNamesIn('original_name')
                            ->acceptedFileTypes(MediaService::ALLOWED_MIMES)
                            ->maxSize((int) (MediaService::MAX_DOCUMENT_BYTES / 1024))
                            ->required()
                            ->columnSpanFull(),
                        Hidden::make('original_name'),
                    ]),

                Section::make('Metadatos')
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->maxLength(180)
                            ->helperText('Nombre interno para localizar el archivo en la biblioteca.'),
                        TextInput::make('alt')
                            ->label('Texto alternativo')
                            ->maxLength(250)
                            ->helperText('Describe la imagen para lectores de pantalla. Obligatorio en imágenes de contenido.'),
                        TextInput::make('credits')
                            ->label('Créditos o licencia')
                            ->maxLength(250),
                        Toggle::make('is_private')
                            ->label('Archivo privado')
                            ->helperText('Solo usuarios autenticados del panel podrán acceder. Úsalo para documentos no públicos.')
                            ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),
                    ])
                    ->columns(2),
            ]);
    }
}
