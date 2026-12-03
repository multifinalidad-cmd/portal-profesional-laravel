<?php

namespace App\Models;

use App\Enums\MenuItemType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Route;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'parent_id',
        'label',
        'type',
        'route_name',
        'url',
        'target',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'type' => MenuItemType::class,
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('id');
    }

    public function resolvedUrl(): ?string
    {
        if ($this->type === MenuItemType::Route) {
            return $this->route_name && Route::has($this->route_name)
                ? route($this->route_name)
                : null;
        }

        return self::isSafeExternalUrl($this->url) ? $this->url : null;
    }

    public function isExternal(): bool
    {
        return $this->type === MenuItemType::Url;
    }

    public static function isSafeExternalUrl(?string $url): bool
    {
        if (! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        return str_starts_with(strtolower($url), 'https://');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function toNavigationItem(): ?array
    {
        $url = $this->resolvedUrl();

        if ($url === null) {
            return null;
        }

        return [
            'label' => $this->label,
            'url' => $url,
            'external' => $this->isExternal(),
            'target' => $this->isExternal() ? '_blank' : $this->target,
            'children' => $this->children
                ->where('is_visible', true)
                ->map(fn (self $child): ?array => $child->toNavigationItem())
                ->filter()
                ->values()
                ->all(),
        ];
    }
}
