<?php

namespace App\Filament\Resources\Services\Tables;

use App\Enums\ServiceStatus;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Servicio')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('category.name')
                    ->label('Categoría')
                    ->placeholder('Sin categoría')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('status')
                    ->label('Estado')
                    ->formatStateUsing(fn (ServiceStatus $state): string => $state->label())
                    ->badge()
                    ->color(fn (ServiceStatus $state): string => $state->color()),
                IconColumn::make('is_featured')
                    ->label('Destacado')
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label('Publicado')
                    ->dateTime('d/m/Y', timezone: 'America/Bogota')
                    ->placeholder('Sin fecha')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(ServiceStatus::options()),
                SelectFilter::make('service_category_id')
                    ->label('Categoría')
                    ->relationship('category', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
