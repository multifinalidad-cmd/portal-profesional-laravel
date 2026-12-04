<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Enums\PageStatus;
use App\Models\Page;
use Closure;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Página')
                    ->description('El contenido se publica tal como se escribe aquí. Usa los bloques para organizar el texto, las imágenes y las llamadas a la acción.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(180),
                        TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->maxLength(200)
                            ->unique(ignoreRecord: true)
                            ->rules([
                                function (string $attribute, mixed $value, Closure $fail): void {
                                    if (filled($value) && Page::isReservedSlug((string) $value)) {
                                        $fail('Ese slug está reservado por una ruta del sitio o del panel.');
                                    }
                                },
                            ])
                            ->helperText('Opcional. Si lo dejas vacío se genera desde el título. No se permiten slugs reservados como perfil, servicios, proyectos, blog, cotizar o contacto.'),
                        Textarea::make('summary')
                            ->label('Resumen corto')
                            ->rows(3)
                            ->maxLength(300)
                            ->helperText('Opcional. Se usa como descripción para buscadores si no defines una específica.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Publicación')
                    ->schema([
                        Select::make('status')
                            ->label('Estado')
                            ->options(PageStatus::options())
                            ->default(PageStatus::Draft->value)
                            ->required()
                            ->native(false),
                        DateTimePicker::make('published_at')
                            ->label('Fecha de publicación')
                            ->seconds(false)
                            ->helperText('Si el estado es Publicado y la fecha está vacía, se publica de inmediato.'),
                    ])
                    ->columns(2),

                Section::make('SEO')
                    ->description('Opcional. Si se deja vacío se usa el título y el resumen de la página.')
                    ->schema([
                        TextInput::make('seo_title')
                            ->label('Título para buscadores')
                            ->maxLength(200)
                            ->columnSpanFull(),
                        Textarea::make('seo_description')
                            ->label('Descripción para buscadores')
                            ->rows(3)
                            ->maxLength(300)
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }
}
