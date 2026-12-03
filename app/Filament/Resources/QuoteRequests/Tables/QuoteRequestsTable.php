<?php

namespace App\Filament\Resources\QuoteRequests\Tables;

use App\Enums\ProjectType;
use App\Enums\QuoteStatus;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuoteRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Recibida')
                    ->dateTime('d/m/Y H:i', timezone: 'America/Bogota')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Solicitante')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Correo')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('project_type')
                    ->label('Proyecto')
                    ->formatStateUsing(fn (ProjectType $state): string => $state->label())
                    ->badge()
                    ->color('gray'),
                TextColumn::make('status')
                    ->label('Estado')
                    ->formatStateUsing(fn (QuoteStatus $state): string => $state->label())
                    ->badge()
                    ->color(fn (QuoteStatus $state): string => $state->color()),
                TextColumn::make('phone')
                    ->label('Teléfono')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('company')
                    ->label('Empresa')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(QuoteStatus::options()),
                SelectFilter::make('project_type')
                    ->label('Tipo de proyecto')
                    ->options(ProjectType::options()),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Ver y gestionar')
                    ->icon(Heroicon::OutlinedEye),
            ]);
    }
}
