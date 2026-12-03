<?php

namespace App\Filament\Resources\HomeBlocks\Tables;

use App\Enums\HomeBlockSection;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HomeBlocksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('section')
                    ->label('Sección')
                    ->formatStateUsing(fn (HomeBlockSection $state): string => $state->label())
                    ->badge()
                    ->color('gray'),
                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('description')
                    ->label('Descripción')
                    ->limit(60)
                    ->placeholder('Sin descripción'),
                IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('section')
                    ->label('Sección')
                    ->options(HomeBlockSection::options()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
