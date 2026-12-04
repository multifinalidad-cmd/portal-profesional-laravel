<?php

namespace App\Filament\Resources\Pages\RelationManagers;

use App\Enums\PageBlockType;
use App\Filament\Forms\Components\MediaPicker;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BlocksRelationManager extends RelationManager
{
    protected static string $relationship = 'blocks';

    protected static ?string $title = 'Bloques de contenido';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->label('Tipo de bloque')
                    ->options(PageBlockType::options())
                    ->default(PageBlockType::Text->value)
                    ->required()
                    ->live()
                    ->native(false),
                TextInput::make('title')
                    ->label('Título')
                    ->maxLength(200)
                    ->helperText('Opcional. Se muestra como encabezado del bloque.'),
                Textarea::make('content')
                    ->label('Contenido')
                    ->rows(6)
                    ->maxLength(8000)
                    ->helperText(fn (Get $get): string => match ($get('type')) {
                        PageBlockType::List->value => 'Un elemento por línea. Las líneas vacías se ignoran.',
                        PageBlockType::Image->value => 'Opcional. Pie de foto o texto que acompaña a la imagen.',
                        PageBlockType::Cta->value => 'Texto que acompaña al botón.',
                        default => 'Texto plano. Los saltos de línea se respetan.',
                    })
                    ->visible(fn (Get $get): bool => PageBlockType::tryFrom((string) $get('type'))?->usesContent() ?? false)
                    ->columnSpanFull(),
                MediaPicker::imagePicker('media_id')
                    ->label('Imagen')
                    ->helperText('Solo se usa en los bloques de tipo Imagen.')
                    ->visible(fn (Get $get): bool => $get('type') === PageBlockType::Image->value)
                    ->columnSpanFull(),
                Textarea::make('settings.left')
                    ->label('Columna izquierda')
                    ->rows(6)
                    ->maxLength(4000)
                    ->visible(fn (Get $get): bool => $get('type') === PageBlockType::Columns->value),
                Textarea::make('settings.right')
                    ->label('Columna derecha')
                    ->rows(6)
                    ->maxLength(4000)
                    ->visible(fn (Get $get): bool => $get('type') === PageBlockType::Columns->value),
                Repeater::make('settings.items')
                    ->label('Preguntas y respuestas')
                    ->schema([
                        TextInput::make('question')
                            ->label('Pregunta')
                            ->required()
                            ->maxLength(300),
                        Textarea::make('answer')
                            ->label('Respuesta')
                            ->required()
                            ->rows(4)
                            ->maxLength(4000),
                    ])
                    ->addActionLabel('Agregar pregunta')
                    ->defaultItems(0)
                    ->visible(fn (Get $get): bool => $get('type') === PageBlockType::Faq->value)
                    ->columnSpanFull(),
                MediaPicker::galleryPicker('settings.media_ids')
                    ->label('Imágenes de la galería')
                    ->helperText('Hasta 8 imágenes. El orden se puede ajustar en el selector.')
                    ->visible(fn (Get $get): bool => $get('type') === PageBlockType::Gallery->value)
                    ->columnSpanFull(),
                TextInput::make('settings.cta_label')
                    ->label('Texto del botón')
                    ->maxLength(80)
                    ->visible(fn (Get $get): bool => $get('type') === PageBlockType::Cta->value),
                TextInput::make('settings.cta_url')
                    ->label('Destino del botón')
                    ->maxLength(2048)
                    ->placeholder('/cotizar o https://ejemplo.com')
                    ->rules([
                        function (string $attribute, mixed $value, Closure $fail): void {
                            if (blank($value)) {
                                return;
                            }

                            $url = (string) $value;
                            $isInternal = str_starts_with($url, '/') && ! str_starts_with($url, '//');
                            $isHttps = str_starts_with($url, 'https://');

                            if (! $isInternal && ! $isHttps) {
                                $fail('Usa una ruta interna que empiece con / o una URL HTTPS.');
                            }
                        },
                    ])
                    ->visible(fn (Get $get): bool => $get('type') === PageBlockType::Cta->value)
                    ->helperText('Solo rutas internas o HTTPS. Si falta el destino, el botón no se muestra.'),
                Toggle::make('is_visible')
                    ->label('Visible')
                    ->default(true),
                TextInput::make('sort_order')
                    ->label('Orden')
                    ->numeric()
                    ->default(0)
                    ->helperText('Los números menores aparecen primero.'),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('type')
                    ->label('Tipo')
                    ->formatStateUsing(fn (PageBlockType $state): string => $state->label())
                    ->badge()
                    ->color('gray'),
                TextColumn::make('title')
                    ->label('Título')
                    ->placeholder('Sin título')
                    ->limit(60)
                    ->wrap(),
                IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make()->label('Nuevo bloque'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
