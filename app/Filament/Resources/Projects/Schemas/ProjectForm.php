<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Enums\ProjectStatus;
use App\Filament\Forms\Components\MediaPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos del proyecto')
                    ->description('El contenido se publica tal como se escribe aquí. No completes resultados, métricas ni tecnologías si no están verificados.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(180),
                        TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->maxLength(200)
                            ->unique(ignoreRecord: true)
                            ->helperText('Opcional. Si lo dejas vacío se genera desde el título. Ejemplo: hotel-malibu.'),
                        Select::make('project_category_id')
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
                            ->helperText('Texto tomado del sitio o una descripción verificable del proyecto. Los saltos de línea se respetan.')
                            ->columnSpanFull(),
                        TextInput::make('website_url')
                            ->label('Sitio web')
                            ->url()
                            ->maxLength(2048)
                            ->prefix('https://')
                            ->helperText('Enlace público al proyecto. Se abre en una pestaña nueva.')
                            ->columnSpanFull(),
                        MediaPicker::imagePicker('image_media_id')
                            ->label('Captura o imagen representativa')
                            ->helperText('Se muestra en la tarjeta y en la cabecera del proyecto.')
                            ->columnSpanFull(),
                        TagsInput::make('technologies')
                            ->label('Tecnologías')
                            ->placeholder('Agregar tecnología')
                            ->helperText('Opcional. Solo si conoces las tecnologías reales del proyecto.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Detalle del caso (opcional)')
                    ->description('Completa solo con información verificable. Si no tienes datos, deja los campos vacíos y no se mostrarán en la página pública.')
                    ->schema([
                        Textarea::make('problem')
                            ->label('El reto')
                            ->rows(4),
                        Textarea::make('solution')
                            ->label('La solución')
                            ->rows(4),
                        Textarea::make('scope')
                            ->label('Alcance')
                            ->rows(4),
                        Textarea::make('results')
                            ->label('Resultados')
                            ->rows(4),
                    ])
                    ->columns(2)
                    ->collapsible(),

                Section::make('Publicación y clasificación')
                    ->schema([
                        Select::make('status')
                            ->label('Estado')
                            ->options(ProjectStatus::options())
                            ->default(ProjectStatus::Draft->value)
                            ->required()
                            ->native(false),
                        DateTimePicker::make('published_at')
                            ->label('Fecha de publicación')
                            ->seconds(false)
                            ->helperText('Si el estado es Publicado y la fecha está vacía, se publica de inmediato.'),
                        Toggle::make('is_featured')
                            ->label('Destacado en el inicio')
                            ->helperText('Muestra el proyecto en la sección de proyectos de la portada.'),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->numeric()
                            ->default(0)
                            ->helperText('Los números menores aparecen primero.'),
                        TextInput::make('client_name')
                            ->label('Cliente')
                            ->maxLength(180)
                            ->helperText('Opcional. No publiques el nombre si no tienes permiso.'),
                        Toggle::make('client_permission')
                            ->label('Tengo permiso para publicar el nombre del cliente')
                            ->helperText('Si está desactivado, el cliente no se muestra aunque esté escrito.'),
                    ])
                    ->columns(2),

                Section::make('SEO')
                    ->description('Opcional. Si se deja vacío se usa el título y el resumen del proyecto.')
                    ->schema([
                        TextInput::make('seo_title')
                            ->label('Título para buscadores')
                            ->helperText('Recomendado: 50–60 caracteres, con la palabra clave al inicio.')
                            ->maxLength(200)
                            ->columnSpanFull(),
                        Textarea::make('seo_description')
                            ->label('Descripción para buscadores')
                            ->helperText('Recomendado: 140–160 caracteres; resume el valor del proyecto sin repetir el título.')
                            ->rows(3)
                            ->maxLength(300)
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }
}
