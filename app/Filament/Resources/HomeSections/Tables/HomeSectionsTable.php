<?php

namespace App\Filament\Resources\HomeSections\Tables;

use App\Models\HomeSection;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class HomeSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('key')
                    ->label('Sección')
                    ->formatStateUsing(fn (string $state): string => HomeSection::KEYS[$state] ?? $state)
                    ->badge()
                    ->color('gray'),
                TextColumn::make('title')
                    ->label('Título')
                    ->placeholder('Título por defecto'),
                TextColumn::make('subtitle')
                    ->label('Subtítulo')
                    ->limit(70)
                    ->placeholder('—')
                    ->toggleable(),
                ToggleColumn::make('is_visible')
                    ->label('Visible'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
