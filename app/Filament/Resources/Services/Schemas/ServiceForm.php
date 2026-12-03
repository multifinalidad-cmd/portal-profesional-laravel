<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Enums\ServiceStatus;
use App\Filament\Forms\Components\MediaPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos del servicio')
                    ->description('El contenido se publica tal como se escribe aquí. No incluyas alcances, resultados ni tecnologías que no puedas cumplir.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(180),
                        TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->maxLength(200)
                            ->unique(ignoreRecord: true)
                            ->helperText('Opcional. Si lo dejas vacío se genera desde el título. Ejemplo: sitios-web.'),
                        Select::make('service_category_id')
                            ->label('Categoría')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Textarea::make('summary')
                            ->label('Resumen corto')
                            ->required()
                            ->rows(3)
                            ->maxLength(300)
                            ->helperText('Se muestra en las tarjetas y en la descripción para buscadores.')
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(8)
                            ->maxLength(6000)
                            ->helperText('Explica en qué consiste el servicio. Los saltos de línea se respetan.')
                            ->columnSpanFull(),
                        TagsInput::make('benefits')
                            ->label('Qué incluye')
                            ->placeholder('Agregar elemento')
                            ->helperText('Lista breve de entregables o características incluidas.')
                            ->columnSpanFull(),
                        Textarea::make('scope')
                            ->label('Alcance')
                            ->rows(4)
                            ->maxLength(3000)
                            ->helperText('Opcional. Límites y supuestos del servicio.')
                            ->columnSpanFull(),
                        TagsInput::make('technologies')
                            ->label('Tecnologías')
                            ->placeholder('Agregar tecnología')
                            ->helperText('Opcional. Solo tecnologías que realmente se usan en este servicio.')
                            ->columnSpanFull(),
                        MediaPicker::imagePicker('image_media_id')
                            ->label('Imagen representativa')
                            ->helperText('Opcional. Si no hay imagen se usa un gráfico del sitio.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Llamada a la acción')
                    ->description('El botón principal siempre lleva al cotizador. Puedes añadir un enlace externo opcional.')
                    ->schema([
                        TextInput::make('cta_label')
                            ->label('Texto del enlace externo')
                            ->maxLength(80)
                            ->helperText('Ejemplo: Ver ejemplos. Solo se usa si hay URL.'),
                        TextInput::make('cta_url')
                            ->label('URL externa')
                            ->url()
                            ->maxLength(2048)
                            ->prefix('https://'),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make('Publicación y clasificación')
                    ->schema([
                        Select::make('status')
                            ->label('Estado')
                            ->options(ServiceStatus::options())
                            ->default(ServiceStatus::Draft->value)
                            ->required()
                            ->native(false),
                        DateTimePicker::make('published_at')
                            ->label('Fecha de publicación')
                            ->seconds(false)
                            ->helperText('Si el estado es Publicado y la fecha está vacía, se publica de inmediato.'),
                        Toggle::make('is_featured')
                            ->label('Destacado en el inicio')
                            ->helperText('Muestra el servicio en la sección de servicios de la portada.'),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->numeric()
                            ->default(0)
                            ->helperText('Los números menores aparecen primero.'),
                    ])
                    ->columns(2),

                Section::make('SEO')
                    ->description('Opcional. Si se deja vacío se usa el título y el resumen del servicio.')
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
