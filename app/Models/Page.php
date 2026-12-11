<?php

namespace App\Models;

use App\Enums\PageStatus;
use App\Support\SlugRedirect;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Page extends Model
{
    use HasFactory;

    /**
     * Primeros segmentos de URL que ya pertenecen al sitio o al panel. Un slug
     * reservado nunca podría alcanzarse porque otra ruta responde antes.
     *
     * @var array<int, string>
     */
    public const RESERVED_SLUGS = [
        'admin',
        'ads',
        'api',
        'blog',
        'build',
        'contacto',
        'cotizar',
        'livewire',
        'login',
        'logout',
        'media',
        'password',
        'perfil',
        'proyectos',
        'register',
        'servicios',
        'sitemap',
        'storage',
        'up',
    ];

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'status',
        'published_at',
        'seo_title',
        'seo_description',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => PageStatus::class,
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Page $page): void {
            if (blank($page->slug)) {
                $page->slug = Str::slug($page->title);
            }

            $page->slug = Str::slug($page->slug);

            if (static::isReservedSlug($page->slug)) {
                throw ValidationException::withMessages([
                    'slug' => 'Ese slug está reservado por una ruta del sitio o del panel.',
                ]);
            }
        });

        static::updated(function (Page $page): void {
            if (! $page->wasChanged('slug')) {
                return;
            }

            $oldSlug = (string) $page->getOriginal('slug');

            if ($oldSlug === '' || $oldSlug === $page->slug) {
                return;
            }

            $oldStatus = $page->getOriginal('status');
            $oldStatus = $oldStatus instanceof PageStatus ? $oldStatus : PageStatus::tryFrom((string) $oldStatus);
            $oldPublishedAt = $page->getOriginal('published_at');

            $wasPublished = $oldStatus === PageStatus::Published
                && ($oldPublishedAt === null || ! Carbon::parse($oldPublishedAt)->isFuture());

            if ($wasPublished) {
                SlugRedirect::record('/'.$oldSlug, '/'.$page->slug);
            }
        });
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(PageBlock::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', PageStatus::Published->value)
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function isPubliclyVisible(): bool
    {
        return $this->status === PageStatus::Published
            && ($this->published_at === null || $this->published_at->isPast());
    }

    public function url(): string
    {
        return url('/'.$this->slug);
    }

    public function metaTitle(): string
    {
        return $this->seo_title ?: $this->title;
    }

    public function metaDescription(): ?string
    {
        return $this->seo_description
            ?: ($this->summary ? Str::limit(strip_tags($this->summary), 155) : null);
    }

    public static function isReservedSlug(string $slug): bool
    {
        return in_array(Str::slug($slug), self::RESERVED_SLUGS, true);
    }
}
