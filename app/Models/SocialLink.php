<?php

namespace App\Models;

use App\Enums\SocialIcon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'label',
        'icon',
        'url',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'icon' => SocialIcon::class,
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>|null
     */
    public function toNavigationItem(): ?array
    {
        if (! MenuItem::isSafeExternalUrl($this->url)) {
            return null;
        }

        return [
            'label' => $this->label,
            'url' => $this->url,
            'icon' => $this->icon->value,
        ];
    }
}
