<?php

namespace App\Filament\Resources\Redirects\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class RedirectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('from_path')
                    ->label('Ruta antigua')
                    ->searchable()
                    ->copyable()
                    ->wrap(),
                TextColumn::make('to_path')
                    ->label('Ruta nueva')
                    ->searchable()
                    ->copyable()
                    ->wrap(),
                TextColumn::make('status_code')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (int $state): string => $state === 301 ? 'success' : 'warning'),
                TextColumn::make('hits')
                    ->label('Usos')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('last_hit_at')
                    ->label('Último uso')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Sin usos')
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Activa'),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Activa')
                    ->placeholder('Todas')
                    ->trueLabel('Solo activas')
                    ->falseLabel('Solo inactivas'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
