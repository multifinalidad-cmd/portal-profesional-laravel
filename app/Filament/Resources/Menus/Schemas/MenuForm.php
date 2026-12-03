<?php

namespace App\Filament\Resources\Menus\Schemas;

use App\Enums\MenuLocation;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Menú')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre interno')
                            ->required()
                            ->maxLength(120),
                        Select::make('location')
                            ->label('Ubicación')
                            ->options(MenuLocation::options())
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->native(false)
                            ->helperText('Solo puede existir un menú activo por ubicación.'),
                        Toggle::make('is_active')
                            ->label('Menú activo')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
