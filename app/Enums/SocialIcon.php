<?php

namespace App\Enums;

enum SocialIcon: string
{
    case Github = 'github';
    case Linkedin = 'linkedin';
    case X = 'x';
    case Instagram = 'instagram';
    case Youtube = 'youtube';
    case Facebook = 'facebook';
    case Whatsapp = 'whatsapp';
    case Globe = 'globe';

    public function label(): string
    {
        return match ($this) {
            self::Github => 'GitHub',
            self::Linkedin => 'LinkedIn',
            self::X => 'X',
            self::Instagram => 'Instagram',
            self::Youtube => 'YouTube',
            self::Facebook => 'Facebook',
            self::Whatsapp => 'WhatsApp',
            self::Globe => 'Sitio web',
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
