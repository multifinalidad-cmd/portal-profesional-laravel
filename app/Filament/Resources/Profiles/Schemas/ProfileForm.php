<?php

namespace App\Filament\Resources\Profiles\Schemas;

use App\Filament\Forms\Components\MediaPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Presentación')
                    ->description('Usa tu nombre y trayectoria reales. El perfil solo se publica cuando activas la visibilidad.')
                    ->schema([
                        TextInput::make('full_name')
                            ->label('Nombre completo')
                            ->required()
                            ->maxLength(180),
                        TextInput::make('headline')
                            ->label('Titular profesional')
                            ->maxLength(180)
                            ->helperText('Ejemplo: desarrollo de aplicaciones web con Laravel. Sin títulos ni certificaciones no verificadas.'),
                        Textarea::make('bio')
                            ->label('Biografía')
                            ->rows(7)
                            ->maxLength(4000)
                            ->helperText('Texto plano. Los saltos de línea se respetan en la página pública.')
                            ->columnSpanFull(),
                        TextInput::make('location')
                            ->label('Ubicación')
                            ->maxLength(150),
                        TextInput::make('availability')
                            ->label('Disponibilidad')
                            ->maxLength(120)
                            ->helperText('Opcional. Ejemplo: disponible para nuevos proyectos.'),
                        Toggle::make('is_published')
                            ->label('Publicar perfil')
                            ->helperText('Cuando está desactivado, /perfil muestra un estado vacío y no se enlaza desde el inicio.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Fotografía y currículum')
                    ->schema([
                        MediaPicker::imagePicker('photo_media_id')
                            ->label('Fotografía')
                            ->helperText('Se recorta a proporción 4:5 en la portada y el perfil.'),
                        MediaPicker::documentPicker('cv_media_id')
                            ->label('Currículum (PDF)')
                            ->helperText('Opcional. Se sirve con descarga controlada desde /media.'),
                    ])
                    ->columns(2),
            ]);
    }
}
