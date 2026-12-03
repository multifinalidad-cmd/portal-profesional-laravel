<?php

namespace App\Enums;

enum ProjectType: string
{
    case Website = 'sitio_web';
    case Ecommerce = 'tienda';
    case WebApp = 'aplicacion';
    case Redesign = 'rediseno';
    case Maintenance = 'mantenimiento';
    case Other = 'otro';

    public function label(): string
    {
        return match ($this) {
            self::Website => 'Sitio web',
            self::Ecommerce => 'Tienda en línea',
            self::WebApp => 'Aplicación web',
            self::Redesign => 'Rediseño de un sitio existente',
            self::Maintenance => 'Mantenimiento o soporte',
            self::Other => 'Otro',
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
