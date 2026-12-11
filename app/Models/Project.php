<?php

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Support\SlugRedirect;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_category_id',
        'title',
        'slug',
        'summary',
        'description',
        'problem',
        'solution',
        'scope',
        'results',
        'technologies',
        'website_url',
        'image_media_id',
        'client_name',
        'client_permission',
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
            'technologies' => 'array',
            'client_permission' => 'boolean',
            'is_featured' => 'boolean',
            'status' => ProjectStatus::class,
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Project $project): void {
            if (blank($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });

        static::updated(function (Project $project): void {
            if (! $project->wasChanged('slug')) {
                return;
            }

            $oldSlug = (string) $project->getOriginal('slug');

            if ($oldSlug === '' || $oldSlug === $project->slug) {
                return;
            }

            $oldStatus = $project->getOriginal('status');
            $oldStatus = $oldStatus instanceof ProjectStatus ? $oldStatus : ProjectStatus::tryFrom((string) $oldStatus);
            $oldPublishedAt = $project->getOriginal('published_at');

            $wasPublished = $oldStatus === ProjectStatus::Published
                && ($oldPublishedAt === null || ! Carbon::parse($oldPublishedAt)->isFuture());

            if ($wasPublished) {
                SlugRedirect::record('/proyectos/'.$oldSlug, '/proyectos/'.$project->slug);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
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
            ->where('status', ProjectStatus::Published->value)
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function isPubliclyVisible(): bool
    {
        return $this->status === ProjectStatus::Published
            && ($this->published_at === null || $this->published_at->isPast());
    }

    public function url(): string
    {
        return route('projects.show', $this);
    }

    public function imageUrl(int $width = 960): ?string
    {
        return $this->image?->url($width);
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
