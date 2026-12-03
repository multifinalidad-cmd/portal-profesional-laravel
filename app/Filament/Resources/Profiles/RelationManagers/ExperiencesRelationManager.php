<?php

namespace App\Filament\Resources\Profiles\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExperiencesRelationManager extends RelationManager
{
    protected static string $relationship = 'experiences';

    protected static ?string $title = 'Experiencia profesional';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('role')
                    ->label('Cargo o rol')
                    ->required()
                    ->maxLength(180),
                TextInput::make('organization')
                    ->label('Organización')
                    ->required()
                    ->maxLength(180),
                TextInput::make('location')
                    ->label('Ubicación')
                    ->maxLength(150),
                Toggle::make('is_current')
                    ->label('Trabajo actual')
                    ->live(),
                DatePicker::make('started_on')
                    ->label('Inicio')
                    ->required()
                    ->displayFormat('m/Y')
                    ->native(false),
                DatePicker::make('ended_on')
                    ->label('Fin')
                    ->displayFormat('m/Y')
                    ->native(false)
                    ->minDate(fn (Get $get) => $get('started_on'))
                    ->visible(fn (Get $get): bool => ! $get('is_current'))
                    ->required(fn (Get $get): bool => ! $get('is_current')),
                Textarea::make('description')
                    ->label('Descripción')
                    ->rows(4)
                    ->maxLength(3000)
                    ->columnSpanFull(),
                Toggle::make('is_visible')
                    ->label('Visible en el perfil')
                    ->default(true),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('role')
            ->defaultSort('started_on', 'desc')
            ->columns([
                TextColumn::make('role')
                    ->label('Cargo')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('organization')
                    ->label('Organización')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('started_on')
                    ->label('Inicio')
                    ->date('m/Y')
                    ->sortable(),
                TextColumn::make('ended_on')
                    ->label('Fin')
                    ->date('m/Y')
                    ->placeholder('Actualidad')
                    ->sortable(),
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
