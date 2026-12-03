<?php

namespace App\Filament\Resources\HomeSections\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HomeSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sección de inicio')
                    ->description('El contenido de servicios, proyectos y artículos se muestra automáticamente cuando existan publicaciones; las secciones vacías se ocultan.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->maxLength(160)
                            ->helperText('Si se deja vacío se usa el título por defecto de la sección.'),
                        TextInput::make('subtitle')
                            ->label('Subtítulo')
                            ->maxLength(500),
                    ]),
            ]);
    }
}
