<?php

namespace App\Filament\Pages;

use App\Enums\AccentColor;
use App\Filament\Forms\Components\MediaPicker;
use App\Support\SiteSettings;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;

/**
 * @property-read Schema $form
 */
class ManageSite extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Identidad y sitio';

    protected static ?string $title = 'Identidad y configuración del sitio';

    protected static ?string $slug = 'identidad';

    protected static ?int $navigationSort = 100;

    protected static string|\UnitEnum|null $navigationGroup = 'Configuración';

    protected string $view = 'filament.pages.manage-site';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Gate::allows('manageSettings');
    }

    public function mount(): void
    {
        $this->form->fill(SiteSettings::all());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Configuración')
                    ->tabs([
                        Tab::make('Identidad')
                            ->icon(Heroicon::OutlinedUser)
                            ->schema([
                                Section::make('Datos públicos')
                                    ->description('Estos datos se muestran en el encabezado, el pie y los metadatos. Usa información real y verificada.')
                                    ->schema([
                                        TextInput::make('brand')
                                            ->label('Nombre comercial o marca')
                                            ->required()
                                            ->maxLength(120),
                                        TextInput::make('professional_name')
                                            ->label('Nombre profesional')
                                            ->maxLength(150)
                                            ->helperText('Si se deja vacío se usa el nombre del perfil publicado.'),
                                        TextInput::make('role')
                                            ->label('Especialidad o cargo')
                                            ->maxLength(150),
                                        Textarea::make('description')
                                            ->label('Descripción breve')
                                            ->rows(4)
                                            ->maxLength(600)
                                            ->columnSpanFull(),
                                        TextInput::make('location')
                                            ->label('Ubicación')
                                            ->maxLength(150),
                                        TextInput::make('hours')
                                            ->label('Horario de atención')
                                            ->maxLength(150),
                                    ])
                                    ->columns(2),
                                Section::make('Contacto')
                                    ->schema([
                                        TextInput::make('email')
                                            ->label('Correo electrónico')
                                            ->email()
                                            ->maxLength(180),
                                        TextInput::make('phone')
                                            ->label('Teléfono')
                                            ->tel()
                                            ->maxLength(40),
                                        TextInput::make('whatsapp')
                                            ->label('WhatsApp')
                                            ->tel()
                                            ->maxLength(40)
                                            ->helperText('Incluye el indicativo del país. Ejemplo: +57 300 000 0000.'),
                                        TextInput::make('whatsapp_message')
                                            ->label('Mensaje inicial de WhatsApp')
                                            ->maxLength(300),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Inicio')
                            ->icon(Heroicon::OutlinedHome)
                            ->schema([
                                Section::make('Portada')
                                    ->schema([
                                        TextInput::make('hero_eyebrow')
                                            ->label('Texto superior')
                                            ->maxLength(150),
                                        TextInput::make('hero_title')
                                            ->label('Título principal')
                                            ->required()
                                            ->maxLength(180),
                                        Textarea::make('hero_description')
                                            ->label('Descripción de portada')
                                            ->rows(4)
                                            ->maxLength(600)
                                            ->columnSpanFull(),
                                        TextInput::make('hero_primary_label')
                                            ->label('Botón principal')
                                            ->maxLength(60),
                                        Select::make('hero_primary_route')
                                            ->label('Destino del botón principal')
                                            ->options(config('site.menu_routes'))
                                            ->native(false),
                                        TextInput::make('hero_secondary_label')
                                            ->label('Botón secundario')
                                            ->maxLength(60),
                                        Select::make('hero_secondary_route')
                                            ->label('Destino del botón secundario')
                                            ->options(config('site.menu_routes'))
                                            ->native(false),
                                        TextInput::make('header_cta_label')
                                            ->label('Botón del encabezado')
                                            ->maxLength(60)
                                            ->helperText('Se enlaza al cotizador. Déjalo vacío para ocultarlo.'),
                                    ])
                                    ->columns(2),
                                Section::make('Cotizador')
                                    ->description('Textos de la página pública /cotizar. Las solicitudes se guardan en el panel, en Solicitudes → Cotizaciones.')
                                    ->schema([
                                        TextInput::make('quote_title')
                                            ->label('Título de la página')
                                            ->required()
                                            ->maxLength(120),
                                        Textarea::make('quote_intro')
                                            ->label('Introducción')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull(),
                                        Textarea::make('quote_note')
                                            ->label('Nota lateral')
                                            ->rows(2)
                                            ->maxLength(300)
                                            ->columnSpanFull(),
                                        Textarea::make('quote_success')
                                            ->label('Mensaje de confirmación')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                                Section::make('Llamada a la acción final')
                                    ->schema([
                                        TextInput::make('cta_title')
                                            ->label('Título')
                                            ->maxLength(180),
                                        Textarea::make('cta_text')
                                            ->label('Texto')
                                            ->rows(3)
                                            ->maxLength(400)
                                            ->columnSpanFull(),
                                        TextInput::make('cta_label')
                                            ->label('Botón')
                                            ->maxLength(60),
                                        Select::make('cta_route')
                                            ->label('Destino del botón')
                                            ->options(config('site.menu_routes'))
                                            ->native(false),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('Apariencia')
                            ->icon(Heroicon::OutlinedSwatch)
                            ->schema([
                                Section::make('Color de acento')
                                    ->description('La paleta está limitada a combinaciones con contraste comprobado sobre fondo blanco.')
                                    ->schema([
                                        Select::make('accent_color')
                                            ->label('Color')
                                            ->options(AccentColor::options())
                                            ->required()
                                            ->native(false),
                                    ]),
                                Section::make('Logotipo y favicon')
                                    ->schema([
                                        MediaPicker::imagePicker('logo_light_media_id')
                                            ->label('Logotipo para fondos claros'),
                                        MediaPicker::imagePicker('logo_dark_media_id')
                                            ->label('Logotipo para fondos oscuros')
                                            ->helperText('Opcional. Se usa cuando el logotipo claro no tiene contraste.'),
                                        MediaPicker::imagePicker('favicon_media_id')
                                            ->label('Favicon')
                                            ->helperText('Cuadrado, mínimo 64 × 64 px.'),
                                        MediaPicker::imagePicker('og_image_media_id')
                                            ->label('Imagen para compartir')
                                            ->helperText('Recomendado 1200 × 630 px. Se usa en Open Graph.'),
                                    ])
                                    ->columns(2),
                            ]),

                        Tab::make('SEO y visibilidad')
                            ->icon(Heroicon::OutlinedMagnifyingGlass)
                            ->schema([
                                Section::make('Metadatos por defecto')
                                    ->schema([
                                        TextInput::make('seo_title')
                                            ->label('Título SEO')
                                            ->maxLength(70)
                                            ->helperText('Máximo recomendado: 60–70 caracteres.'),
                                        TextInput::make('seo_description')
                                            ->label('Descripción SEO')
                                            ->maxLength(170)
                                            ->helperText('Máximo recomendado: 150–160 caracteres.'),
                                    ])
                                    ->columns(1),
                                Section::make('Indexación')
                                    ->schema([
                                        Toggle::make('indexable')
                                            ->label('Permitir indexación en buscadores')
                                            ->helperText('Mientras esté desactivado, todo el portal se sirve con noindex. Actívalo solo cuando la identidad y el contenido estén revisados.'),
                                    ]),
                            ]),
                    ])
                    ->persistTabInQueryString(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        SiteSettings::setMany($data);

        $this->form->fill(SiteSettings::all());

        Notification::make()
            ->title('Configuración guardada')
            ->success()
            ->send();
    }

    /**
     * Acceso directo a la parte pública para comprobar los cambios sin
     * abandonar el panel.
     *
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewSite')
                ->label('Ver sitio')
                ->icon(Heroicon::OutlinedGlobeAlt)
                ->url(route('home'), shouldOpenInNewTab: true),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Guardar cambios')
                                ->submit('save')
                                ->icon(Heroicon::OutlinedCheck),
                        ]),
                    ]),
            ]);
    }
}
