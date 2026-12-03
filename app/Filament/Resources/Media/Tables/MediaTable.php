<?php

namespace App\Filament\Resources\Media\Tables;

use App\Models\Media;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Number;

class MediaTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('preview_url')
                    ->label('Vista previa')
                    ->height(44)
                    ->width(44)
                    ->defaultImageUrl(asset('favicon.svg')),
                TextColumn::make('original_name')
                    ->label('Archivo')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Media $record): string => $record->title ?: $record->alt ?: '—'),
                TextColumn::make('mime_type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'image/jpeg' => 'JPG',
                        'image/png' => 'PNG',
                        'image/webp' => 'WebP',
                        'application/pdf' => 'PDF',
                        default => $state,
                    })
                    ->color(fn (string $state): string => str_starts_with($state, 'image/') ? 'info' : 'warning'),
                TextColumn::make('size')
                    ->label('Tamaño')
                    ->formatStateUsing(fn (int $state): string => Number::fileSize($state))
                    ->sortable(),
                TextColumn::make('width')
                    ->label('Dimensiones')
                    ->formatStateUsing(fn (?int $state, Media $record): string => $state && $record->height
                        ? $state.' × '.$record->height
                        : '—')
                    ->toggleable(),
                IconColumn::make('is_private')
                    ->label('Privado')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Subido')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('mime_type')
                    ->label('Tipo de archivo')
                    ->options([
                        'image/jpeg' => 'JPG',
                        'image/png' => 'PNG',
                        'image/webp' => 'WebP',
                        'application/pdf' => 'PDF',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (Media $record): bool => $record->isInUse())
                    ->tooltip(fn (Media $record): ?string => $record->isInUse()
                        ? 'El archivo está en uso. Sustitúyelo antes de eliminarlo.'
                        : null),
            ]);
    }
}
