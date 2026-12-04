<?php

namespace App\Filament\Resources\Pages\Tables;

use App\Enums\PageStatus;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('title')
            ->columns([
                TextColumn::make('title')
                    ->label('Página')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('slug')
                    ->label('URL')
                    ->formatStateUsing(fn (string $state): string => '/'.$state)
                    ->searchable()
                    ->copyable(),
                TextColumn::make('status')
                    ->label('Estado')
                    ->formatStateUsing(fn (PageStatus $state): string => $state->label())
                    ->badge()
                    ->color(fn (PageStatus $state): string => $state->color()),
                TextColumn::make('blocks_count')
                    ->label('Bloques')
                    ->counts('blocks')
                    ->alignCenter(),
                TextColumn::make('published_at')
                    ->label('Publicado')
                    ->dateTime('d/m/Y', timezone: 'America/Bogota')
                    ->placeholder('Sin fecha')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(PageStatus::options()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
