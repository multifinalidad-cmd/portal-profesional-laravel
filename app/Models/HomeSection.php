<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    use HasFactory;

    public const KEYS = [
        'hero' => 'Portada',
        'profile' => 'Perfil resumido',
        'benefits' => 'Ventajas',
        'process' => 'Proceso de trabajo',
        'services' => 'Servicios destacados',
        'projects' => 'Proyectos',
        'faq' => 'Preguntas frecuentes',
        'blog' => 'Artículos',
        'contact' => 'Llamada a la acción',
    ];

    protected $fillable = [
        'key',
        'title',
        'subtitle',
        'is_visible',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function label(): string
    {
        return self::KEYS[$this->key] ?? $this->key;
    }
}
