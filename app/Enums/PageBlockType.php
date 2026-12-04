<?php

namespace App\Enums;

/**
 * Tipos de bloque permitidos dentro de una página dinámica. El contenido se
 * guarda como texto plano para que el CMS no pueda inyectar HTML arbitrario.
 */
enum PageBlockType: string
{
    case Text = 'text';
    case List = 'list';
    case Image = 'image';
    case Columns = 'columns';
    case Callout = 'callout';
    case Cta = 'cta';
    case Faq = 'faq';
    case Gallery = 'gallery';

    public function label(): string
    {
        return match ($this) {
            self::Text => 'Texto',
            self::List => 'Lista',
            self::Image => 'Imagen',
            self::Columns => 'Columnas',
            self::Callout => 'Destacado',
            self::Cta => 'Llamada a la acción',
            self::Faq => 'Preguntas frecuentes',
            self::Gallery => 'Galería',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Text => 'Título opcional y párrafos de texto.',
            self::List => 'Título opcional y una lista con un elemento por línea.',
            self::Image => 'Imagen de la biblioteca y pie de foto opcional.',
            self::Columns => 'Dos columnas de texto para comparar o complementar información.',
            self::Callout => 'Título y texto resaltado para avisos importantes.',
            self::Cta => 'Título, texto y un botón interno o HTTPS.',
            self::Faq => 'Preguntas y respuestas en un acordeón nativo.',
            self::Gallery => 'Varias imágenes de la biblioteca en una cuadrícula.',
        };
    }

    public function usesMedia(): bool
    {
        return $this === self::Image;
    }

    public function usesGallery(): bool
    {
        return $this === self::Gallery;
    }

    public function usesColumns(): bool
    {
        return $this === self::Columns;
    }

    public function usesCtaSettings(): bool
    {
        return $this === self::Cta;
    }

    public function usesFaqItems(): bool
    {
        return $this === self::Faq;
    }

    public function usesContent(): bool
    {
        return in_array($this, [self::Text, self::List, self::Image, self::Callout, self::Cta], true);
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $type): array => [$type->value => $type->label()])
            ->all();
    }
}
