<?php

namespace App\Filament\Resources\HomeBlocks\Schemas;

use App\Enums\HomeBlockSection;
use App\Models\HomeBlock;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class HomeBlockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Bloque del inicio')
                    ->description('Cada bloque pertenece a una sección del inicio. El orden se ajusta arrastrando en la lista. Las secciones sin bloques visibles se ocultan.')
                    ->schema([
                        Select::make('section')
                            ->label('Sección')
                            ->options(HomeBlockSection::options())
                            ->required()
                            ->native(false),
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(200),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull()
                            ->helperText('Para las preguntas frecuentes, este texto es la respuesta.'),
                        Select::make('icon')
                            ->label('Icono de la tarjeta')
                            ->options(HomeBlock::ICON_OPTIONS)
                            ->default('spark')
                            ->native(false)
                            ->visible(fn (Get $get): bool => $get('section') === HomeBlockSection::Benefits->value)
                            ->helperText('Solo se usa en las ventajas del inicio. Cada tarjeta puede tener un icono distinto.'),
                        Toggle::make('is_visible')
                            ->label('Visible')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
