<?php

namespace App\Filament\Resources\QuoteRequests\Schemas;

use App\Enums\ProjectType;
use App\Enums\QuoteStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QuoteRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Solicitud recibida')
                    ->description('Estos datos los envía la persona desde el formulario público. No se editan aquí para conservar el registro original.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('email')
                            ->label('Correo electrónico')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('phone')
                            ->label('Teléfono o WhatsApp')
                            ->placeholder('No indicado')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('company')
                            ->label('Empresa o marca')
                            ->placeholder('No indicada')
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('project_type')
                            ->label('Tipo de proyecto')
                            ->options(ProjectType::options())
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('budget')
                            ->label('Presupuesto estimado')
                            ->placeholder('No indicado')
                            ->disabled()
                            ->dehydrated(false),
                        Textarea::make('message')
                            ->label('Descripción del proyecto')
                            ->rows(6)
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                        TextInput::make('created_at')
                            ->label('Recibida')
                            ->formatStateUsing(fn ($state): string => filled($state) ? \Illuminate\Support\Carbon::parse($state)->timezone('America/Bogota')->format('d/m/Y H:i') : '')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('privacy_accepted_at')
                            ->label('Consentimiento de datos')
                            ->formatStateUsing(fn ($state): string => filled($state) ? \Illuminate\Support\Carbon::parse($state)->timezone('America/Bogota')->format('d/m/Y H:i') : '')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2),
                Section::make('Gestión interna')
                    ->description('Solo se guarda el estado y las notas. El contenido original de la solicitud permanece intacto.')
                    ->schema([
                        Select::make('status')
                            ->label('Estado')
                            ->options(QuoteStatus::options())
                            ->required()
                            ->native(false),
                        Textarea::make('internal_notes')
                            ->label('Notas internas')
                            ->rows(5)
                            ->maxLength(2000)
                            ->helperText('No se muestran en el sitio público.')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
