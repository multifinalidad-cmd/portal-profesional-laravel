<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Enums\PostStatus;
use App\Filament\Forms\Components\MediaPicker;
use App\Models\Post;
use Closure;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Artículo')
                    ->description('El contenido se publica tal como se escribe aquí. No inventes datos, resultados ni fuentes: si algo no está verificado, no lo publiques.')
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(180)
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Slug (URL)')
                            ->maxLength(200)
                            ->unique(ignoreRecord: true)
                            ->rules([
                                function (string $attribute, mixed $value, Closure $fail): void {
                                    if (filled($value) && Post::isReservedSlug((string) $value)) {
                                        $fail('Ese slug está reservado por una ruta del sitio o del panel.');
                                    }
                                },
                            ])
                            ->helperText('Opcional. Si lo dejas vacío se genera desde el título. Queda en /blog/{slug}.'),
                        Textarea::make('excerpt')
                            ->label('Extracto')
                            ->required()
                            ->rows(3)
                            ->maxLength(300)
                            ->helperText('Resumen que se muestra en el listado, en los relacionados y como descripción para buscadores.')
                            ->columnSpanFull(),
                        RichEditor::make('body')
                            ->label('Contenido')
                            ->toolbarButtons([
                                ['bold', 'italic', 'link'],
                                ['h2', 'h3'],
                                ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                ['undo', 'redo'],
                            ])
                            ->helperText('El HTML se limpia automáticamente: solo se permiten títulos, párrafos, listas, citas, código y enlaces. Las imágenes se añaden como portada, no dentro del texto.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Portada y relaciones')
                    ->schema([
                        MediaPicker::imagePicker('cover_media_id')
                            ->label('Imagen de portada')
                            ->helperText('Opcional. Si no hay portada se usa un gráfico del sitio.')
                            ->columnSpanFull(),
                        Select::make('post_category_id')
                            ->label('Categoría')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Select::make('tags')
                            ->label('Etiquetas')
                            ->relationship('tags', 'name')
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nombre de la etiqueta')
                                    ->required()
                                    ->maxLength(80),
                                TextInput::make('slug')
                                    ->label('Slug (URL)')
                                    ->maxLength(90)
                                    ->unique('tags', 'slug'),
                            ]),
                        Select::make('author_id')
                            ->label('Autor')
                            ->relationship('author', 'name')
                            ->searchable()
                            ->preload()
                            ->default(fn () => auth()->id())
                            ->helperText('Persona que firma el artículo. Si se deja vacío se usa la marca del sitio.'),
                    ])
                    ->columns(2),

                Section::make('Publicación')
                    ->schema([
                        Select::make('status')
                            ->label('Estado')
                            ->options(PostStatus::options())
                            ->default(PostStatus::Draft->value)
                            ->required()
                            ->native(false),
                        DateTimePicker::make('published_at')
                            ->label('Fecha de publicación')
                            ->seconds(false)
                            ->helperText('Si el estado es Publicado y la fecha es futura, el artículo no aparece hasta esa fecha.'),
                        Toggle::make('is_featured')
                            ->label('Destacado')
                            ->helperText('Marca los artículos que quieres resaltar en el inicio del blog.'),
                    ])
                    ->columns(2),

                Section::make('SEO')
                    ->description('Opcional. Si se deja vacío se usa el título y el extracto del artículo.')
                    ->schema([
                        TextInput::make('seo_title')
                            ->label('Título para buscadores')
                            ->helperText('Recomendado: 50–60 caracteres, con la palabra clave al inicio.')
                            ->maxLength(200)
                            ->columnSpanFull(),
                        Textarea::make('seo_description')
                            ->label('Descripción para buscadores')
                            ->helperText('Recomendado: 140–160 caracteres; resume el valor del artículo sin repetir el título.')
                            ->rows(3)
                            ->maxLength(300)
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }
}
