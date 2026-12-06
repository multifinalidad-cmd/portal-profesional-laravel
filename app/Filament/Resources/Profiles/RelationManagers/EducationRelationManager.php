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

class EducationRelationManager extends RelationManager
{
    protected static string $relationship = 'education';

    protected static ?string $title = 'Formación';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('program')
                    ->label('Programa o título')
                    ->required()
                    ->maxLength(200),
                TextInput::make('institution')
                    ->label('Institución')
                    ->required()
                    ->maxLength(200),
                DatePicker::make('started_on')
                    ->label('Inicio')
                    ->helperText('Opcional cuando solo se conoce el año de grado.')
                    ->displayFormat('m/Y')
                    ->native(false),
                DatePicker::make('ended_on')
                    ->label('Fin')
                    ->displayFormat('m/Y')
                    ->native(false)
                    ->minDate(fn (Get $get) => $get('started_on')),
                Textarea::make('description')
                    ->label('Descripción')
                    ->rows(3)
                    ->maxLength(2000)
                    ->columnSpanFull(),
                Toggle::make('is_visible')
                    ->label('Visible en el perfil')
                    ->default(true),
                Toggle::make('is_featured')
                    ->label('Destacar en el perfil')
                    ->helperText('Los estudios destacados se muestran en la página del perfil; el resto queda en «Ver todos los estudios».'),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('program')
            ->defaultSort('started_on', 'desc')
            ->columns([
                TextColumn::make('program')
                    ->label('Programa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('institution')
                    ->label('Institución')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('started_on')
                    ->label('Inicio')
                    ->date('m/Y')
                    ->placeholder('Sin dato')
                    ->sortable(),
                TextColumn::make('ended_on')
                    ->label('Fin')
                    ->date('m/Y')
                    ->placeholder('En curso')
                    ->sortable(),
                IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
                IconColumn::make('is_featured')
                    ->label('Destacado')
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
