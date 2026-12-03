<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use App\Enums\SocialIcon;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->label('Nombre visible')
                    ->required()
                    ->maxLength(80),
                Select::make('icon')
                    ->label('Icono')
                    ->options(SocialIcon::options())
                    ->required()
                    ->native(false),
                TextInput::make('url')
                    ->label('URL del perfil')
                    ->url()
                    ->rule('starts_with:https://')
                    ->maxLength(2048)
                    ->required()
                    ->columnSpanFull()
                    ->helperText('Solo enlaces HTTPS. Se abren en una ventana nueva con rel="noopener noreferrer".'),
                Toggle::make('is_visible')
                    ->label('Visible')
                    ->default(true),
            ])
            ->columns(2);
    }
}
