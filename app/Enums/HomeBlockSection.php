<?php

namespace App\Enums;

/**
 * Bloques de contenido repetibles que acompañan a las secciones del inicio.
 * Cada bloque pertenece a una sección y se lista con su propio orden.
 */
enum HomeBlockSection: string
{
    case Benefits = 'benefits';
    case Process = 'process';
    case Faq = 'faq';

    public function label(): string
    {
        return match ($this) {
            self::Benefits => '¿Por qué trabajar conmigo?',
            self::Process => 'Cómo trabajamos',
            self::Faq => 'Preguntas frecuentes',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case): array => [$case->value => $case->label()])
            ->all();
    }
}
