<?php

namespace App\Enums;

enum MenuItemType: string
{
    case Route = 'route';
    case Url = 'url';

    public function label(): string
    {
        return match ($this) {
            self::Route => 'Sección del portal',
            self::Url => 'Enlace externo',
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
