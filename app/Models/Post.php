<?php

namespace App\Models;

use App\Enums\PostStatus;
use App\Support\ContentSanitizer;
use App\Support\SlugRedirect;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Post extends Model
{
    use HasFactory;

    /**
     * Slugs que podrían chocar con rutas del sitio o del panel si algún día se
     * añaden rutas hermanas a /blog/{slug}.
     *
     * @var array<int, string>
     */
    public const RESERVED_SLUGS = [
        'admin',
        'api',
        'build',
        'feed',
        'livewire',
        'media',
        'sitemap',
        'storage',
    ];

    protected $fillable = [
        'post_category_id',
        'author_id',
        'cover_media_id',
        'title',
        'slug',
        'excerpt',
        'body',
        'status',
        'published_at',
        'is_featured',
        'seo_title',
        'seo_description',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            if (blank($post->slug)) {
                $post->slug = Str::slug($post->title);
            }

            $post->slug = Str::slug($post->slug);

            if (static::isReservedSlug($post->slug)) {
                throw ValidationException::withMessages([
                    'slug' => 'Ese slug está reservado por una ruta del sitio o del panel.',
                ]);
            }

            if ($post->isDirty('body')) {
                $post->body = app(ContentSanitizer::class)->clean($post->body);
            }
        });

        static::updated(function (Post $post): void {
            if (! $post->wasChanged('slug')) {
                return;
            }

            $oldSlug = (string) $post->getOriginal('slug');

            if ($oldSlug === '' || $oldSlug === $post->slug) {
                return;
            }

            $oldStatus = $post->getOriginal('status');
            $oldStatus = $oldStatus instanceof PostStatus ? $oldStatus : PostStatus::tryFrom((string) $oldStatus);
            $oldPublishedAt = $post->getOriginal('published_at');

            $wasPublished = $oldStatus === PostStatus::Published
                && ($oldPublishedAt === null || ! Carbon::parse($oldPublishedAt)->isFuture());

            if ($wasPublished) {
                SlugRedirect::record('/blog/'.$oldSlug, '/blog/'.$post->slug);
            }
        });
    }

    public static function isReservedSlug(string $slug): bool
    {
        return in_array(Str::slug($slug), self::RESERVED_SLUGS, true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->orderBy('name');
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
            ->where('status', PostStatus::Published->value)
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function isPubliclyVisible(): bool
    {
        return $this->status === PostStatus::Published
            && ($this->published_at === null || ! $this->published_at->isFuture());
    }

    public function isScheduled(): bool
    {
        return $this->status === PostStatus::Published
            && $this->published_at !== null
            && $this->published_at->isFuture();
    }

    public function url(): string
    {
        return route('blog.show', $this);
    }

    public function coverUrl(int $width = 960): ?string
    {
        return $this->cover?->url($width);
    }

    /**
     * El cuerpo saneado se usa en la vista pública; el saneado al guardar cubre
     * el panel y este segundo paso cubre cambios hechos fuera de él.
     */
    public function safeBody(): string
    {
        return app(ContentSanitizer::class)->clean($this->body);
    }

    public function readingTime(): int
    {
        $text = trim(strip_tags((string) $this->body));

        if ($text === '') {
            return 1;
        }

        $words = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        $count = is_array($words) ? count($words) : 0;

        return max(1, (int) ceil($count / 200));
    }
}
