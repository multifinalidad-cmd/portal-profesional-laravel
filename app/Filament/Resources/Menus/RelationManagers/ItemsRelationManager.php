<?php

namespace App\Filament\Resources\Menus\RelationManagers;

use App\Enums\MenuItemType;
use App\Models\MenuItem;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Enlaces del menú';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('label')
                    ->label('Texto del enlace')
                    ->required()
                    ->maxLength(80),
                Select::make('type')
                    ->label('Tipo de enlace')
                    ->options(MenuItemType::options())
                    ->default(MenuItemType::Route->value)
                    ->required()
                    ->live()
                    ->native(false),
                Select::make('route_name')
                    ->label('Sección del portal')
                    ->options(config('site.menu_routes'))
                    ->required(fn (Get $get): bool => $get('type') === MenuItemType::Route->value)
                    ->visible(fn (Get $get): bool => $get('type') === MenuItemType::Route->value)
                    ->native(false),
                TextInput::make('url')
                    ->label('URL externa')
                    ->url()
                    ->rule('starts_with:https://')
                    ->maxLength(2048)
                    ->required(fn (Get $get): bool => $get('type') === MenuItemType::Url->value)
                    ->visible(fn (Get $get): bool => $get('type') === MenuItemType::Url->value)
                    ->helperText('Solo HTTPS. Los enlaces se abren con rel="noopener noreferrer".'),
                Select::make('target')
                    ->label('Abrir en')
                    ->options([
                        '_self' => 'La misma ventana',
                        '_blank' => 'Una ventana nueva',
                    ])
                    ->default('_self')
                    ->visible(fn (Get $get): bool => $get('type') === MenuItemType::Url->value)
                    ->native(false),
                Select::make('parent_id')
                    ->label('Enlace superior')
                    ->options(function (?MenuItem $record): array {
                        return MenuItem::query()
                            ->where('menu_id', $this->getOwnerRecord()->getKey())
                            ->whereNull('parent_id')
                            ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))
                            ->orderBy('sort_order')
                            ->pluck('label', 'id')
                            ->all();
                    })
                    ->placeholder('Nivel principal')
                    ->helperText('Máximo dos niveles. Los enlaces superiores deben estar en el nivel principal.')
                    ->native(false),
                Toggle::make('is_visible')
                    ->label('Visible')
                    ->default(true),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('label')
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('label')
                    ->label('Enlace')
                    ->searchable()
                    ->sortable()
                    ->description(fn (MenuItem $record): ?string => $record->parent?->label),
                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (MenuItemType $state): string => $state->label()),
                TextColumn::make('route_name')
                    ->label('Destino')
                    ->formatStateUsing(fn (?string $state, MenuItem $record): string => $state
                        ?? $record->url
                        ?? '—')
                    ->limit(50),
                IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make(),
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
