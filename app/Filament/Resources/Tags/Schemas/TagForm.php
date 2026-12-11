<?php

namespace App\Filament\Resources\Tags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Etiqueta')
                    ->description('Las etiquetas agrupan artículos por tema específico y se muestran como filtros en /blog.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(80),
                        TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->maxLength(90)
                            ->unique(ignoreRecord: true)
                            ->helperText('Opcional. Si lo dejas vacío se genera desde el nombre.'),
                    ])
                    ->columns(2),
            ]);
    }
}
