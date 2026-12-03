<?php

namespace App\Enums;

enum AccentColor: string
{
    case Teal = 'teal';
    case Blue = 'blue';
    case Indigo = 'indigo';
    case Slate = 'slate';
    case Rose = 'rose';

    public function label(): string
    {
        return match ($this) {
            self::Teal => 'Verde azulado',
            self::Blue => 'Azul',
            self::Indigo => 'Índigo',
            self::Slate => 'Pizarra',
            self::Rose => 'Rosa',
        };
    }

    /**
     * Paleta accesible comprobada sobre fondo blanco. Los tonos 600 y 700
     * mantienen contraste AA para texto normal; el 50 y 100 se usan como
     * superficies suaves.
     *
     * @return array{50: string, 100: string, 200: string, 600: string, 700: string}
     */
    public function palette(): array
    {
        return match ($this) {
            self::Teal => [
                '50' => '#f0fdfa',
                '100' => '#ccfbf1',
                '200' => '#99f6e4',
                '600' => '#0f766e',
                '700' => '#115e59',
            ],
            self::Blue => [
                '50' => '#eff6ff',
                '100' => '#dbeafe',
                '200' => '#bfdbfe',
                '600' => '#2563eb',
                '700' => '#1d4ed8',
            ],
            self::Indigo => [
                '50' => '#eef2ff',
                '100' => '#e0e7ff',
                '200' => '#c7d2fe',
                '600' => '#4f46e5',
                '700' => '#4338ca',
            ],
            self::Slate => [
                '50' => '#f8fafc',
                '100' => '#f1f5f9',
                '200' => '#e2e8f0',
                '600' => '#475569',
                '700' => '#334155',
            ],
            self::Rose => [
                '50' => '#fff1f2',
                '100' => '#ffe4e6',
                '200' => '#fecdd3',
                '600' => '#e11d48',
                '700' => '#be123c',
            ],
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
