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
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CertificationsRelationManager extends RelationManager
{
    protected static string $relationship = 'certifications';

    protected static ?string $title = 'Certificaciones';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required()
                    ->maxLength(200),
                TextInput::make('issuer')
                    ->label('Entidad emisora')
                    ->required()
                    ->maxLength(200),
                DatePicker::make('issued_on')
                    ->label('Fecha de emisión')
                    ->displayFormat('m/Y')
                    ->native(false),
                DatePicker::make('expires_on')
                    ->label('Vencimiento')
                    ->displayFormat('m/Y')
                    ->native(false),
                TextInput::make('credential_url')
                    ->label('URL de la credencial')
                    ->url()
                    ->rule('starts_with:https://')
                    ->maxLength(2048)
                    ->columnSpanFull()
                    ->helperText('Solo enlaces HTTPS verificables.'),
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
                    ->helperText('Las certificaciones destacadas se muestran en la página del perfil; el resto queda en «Ver todos los estudios».'),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->defaultSort('issued_on', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Certificación')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('issuer')
                    ->label('Entidad')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('issued_on')
                    ->label('Emitida')
                    ->date('m/Y')
                    ->sortable(),
                TextColumn::make('expires_on')
                    ->label('Vence')
                    ->date('m/Y')
                    ->placeholder('—')
                    ->sortable(),
                IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
                IconColumn::make('is_featured')
                    ->label('Destacada')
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
