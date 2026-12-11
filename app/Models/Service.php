<?php

namespace App\Models;

use App\Enums\ServiceStatus;
use App\Support\SlugRedirect;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_category_id',
        'title',
        'slug',
        'summary',
        'description',
        'benefits',
        'scope',
        'technologies',
        'cta_label',
        'cta_url',
        'image_media_id',
        'is_featured',
        'sort_order',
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
            'benefits' => 'array',
            'technologies' => 'array',
            'is_featured' => 'boolean',
            'status' => ServiceStatus::class,
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Service $service): void {
            if (blank($service->slug)) {
                $service->slug = Str::slug($service->title);
            }
        });

        static::updated(function (Service $service): void {
            if (! $service->wasChanged('slug')) {
                return;
            }

            $oldSlug = (string) $service->getOriginal('slug');

            if ($oldSlug === '' || $oldSlug === $service->slug) {
                return;
            }

            $oldStatus = $service->getOriginal('status');
            $oldStatus = $oldStatus instanceof ServiceStatus ? $oldStatus : ServiceStatus::tryFrom((string) $oldStatus);
            $oldPublishedAt = $service->getOriginal('published_at');

            $wasPublished = $oldStatus === ServiceStatus::Published
                && ($oldPublishedAt === null || ! Carbon::parse($oldPublishedAt)->isFuture());

            if ($wasPublished) {
                SlugRedirect::record('/servicios/'.$oldSlug, '/servicios/'.$service->slug);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_media_id');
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
            ->where('status', ServiceStatus::Published->value)
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function isPubliclyVisible(): bool
    {
        return $this->status === ServiceStatus::Published
            && ($this->published_at === null || $this->published_at->isPast());
    }

    public function url(): string
    {
        return route('services.show', $this);
    }

    public function imageUrl(int $width = 960): ?string
    {
        return $this->image?->url($width);
    }

    /**
     * @return array<int, string>
     */
    public function benefitList(): array
    {
        return collect($this->benefits ?? [])
            ->filter(fn (mixed $item): bool => is_string($item) && trim($item) !== '')
            ->map(fn (string $item): string => trim($item))
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public function technologyList(): array
    {
        return collect($this->technologies ?? [])
            ->filter(fn (mixed $item): bool => is_string($item) && trim($item) !== '')
            ->map(fn (string $item): string => trim($item))
            ->values()
            ->all();
    }
}
