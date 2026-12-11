<?php

namespace App\Filament\Resources\Redirects\Schemas;

use Closure;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RedirectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Redirección')
                    ->description('Se aplica solo cuando la ruta antigua ya no existe. Una ruta activa del sitio siempre tiene prioridad.')
                    ->schema([
                        TextInput::make('from_path')
                            ->label('Ruta antigua')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('/blog/titulo-anterior')
                            ->rule(static::internalPathRule())
                            ->helperText('Ruta interna, sin dominio. Se normaliza sin barra final.'),
                        TextInput::make('to_path')
                            ->label('Ruta nueva')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('/blog/titulo-actual')
                            ->rule(static::internalPathRule())
                            ->helperText('Ruta interna o URL del mismo sitio. No se permiten destinos externos.'),
                        Select::make('status_code')
                            ->label('Tipo')
                            ->options([
                                301 => '301 · Permanente',
                                302 => '302 · Temporal',
                            ])
                            ->default(301)
                            ->required()
                            ->native(false)
                            ->helperText('Usa 301 cuando el cambio sea definitivo para conservar el posicionamiento.'),
                        Toggle::make('is_active')
                            ->label('Activa')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }

    private static function internalPathRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            $value = trim((string) $value);

            if ($value === '') {
                return;
            }

            if (! str_starts_with($value, '/') && preg_match('#^https?://#i', $value) !== 1) {
                $fail('Escribe una ruta interna que empiece por «/» o una URL del sitio.');
            }

            if (str_starts_with($value, '//')) {
                $fail('La ruta no puede empezar por «//».');
            }
        };
    }
}
