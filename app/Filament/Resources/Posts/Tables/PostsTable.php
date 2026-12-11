<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Enums\PostStatus;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->label('Artículo')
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
                    ->formatStateUsing(fn (PostStatus $state, Post $record): string => $record->isScheduled() ? 'Programado' : $state->label())
                    ->badge()
                    ->color(fn (PostStatus $state, Post $record): string => $record->isScheduled() ? 'warning' : $state->color()),
                IconColumn::make('is_featured')
                    ->label('Destacado')
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label('Publicación')
                    ->dateTime('d/m/Y H:i', timezone: 'America/Bogota')
                    ->placeholder('Sin fecha')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime('d/m/Y', timezone: 'America/Bogota')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options(PostStatus::options()),
                SelectFilter::make('post_category_id')
                    ->label('Categoría')
                    ->relationship('category', 'name'),
                TernaryFilter::make('is_featured')
                    ->label('Destacado'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('Ver')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Post $record): string => $record->url())
                    ->openUrlInNewTab()
                    ->visible(fn (Post $record): bool => $record->isPubliclyVisible()),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
