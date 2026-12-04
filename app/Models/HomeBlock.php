<?php

namespace App\Models;

use App\Enums\HomeBlockSection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeBlock extends Model
{
    use HasFactory;

    /**
     * Iconos disponibles para las tarjetas de ventajas. Se resuelven con el
     * componente `x-ui.icon`, que no interpreta HTML ni SVG del CMS.
     *
     * @var array<string, string>
     */
    public const ICON_OPTIONS = [
        'chat' => 'Conversación / trato directo',
        'code' => 'Código',
        'layout' => 'Contenido / estructura',
        'route' => 'Etapas / proceso',
        'shield' => 'Seguridad',
        'spark' => 'Destacado',
        'check' => 'Verificación',
        'clock' => 'Tiempo',
        'layers' => 'Capas',
        'gauge' => 'Rendimiento',
        'globe' => 'Web',
        'briefcase' => 'Proyecto',
    ];

    protected $fillable = [
        'section',
        'title',
        'description',
        'icon',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'section' => HomeBlockSection::class,
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    public function scopeOfSection(Builder $query, HomeBlockSection $section): Builder
    {
        return $query->where('section', $section->value);
    }

    public function iconName(): string
    {
        $icon = (string) $this->icon;

        return array_key_exists($icon, self::ICON_OPTIONS) ? $icon : 'spark';
    }
}
