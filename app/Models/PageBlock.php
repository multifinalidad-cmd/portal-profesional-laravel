<?php

namespace App\Models;

use App\Enums\PageBlockType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PageBlock extends Model
{
    protected $fillable = [
        'page_id',
        'type',
        'title',
        'content',
        'media_id',
        'settings',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'type' => PageBlockType::class,
            'settings' => 'array',
            'is_visible' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    /**
     * @return array<int, string>
     */
    public function items(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->content))
            ->map(fn (string $item): string => trim($item))
            ->filter(fn (string $item): bool => $item !== '')
            ->values()
            ->all();
    }

    /**
     * @return array{left: string, right: string}
     */
    public function columns(): array
    {
        return [
            'left' => trim((string) ($this->settings['left'] ?? '')),
            'right' => trim((string) ($this->settings['right'] ?? '')),
        ];
    }

    /**
     * @return array<int, array{question: string, answer: string}>
     */
    public function faqItems(): array
    {
        return collect($this->settings['items'] ?? [])
            ->filter(fn (mixed $item): bool => is_array($item))
            ->map(fn (array $item): array => [
                'question' => trim((string) ($item['question'] ?? '')),
                'answer' => trim((string) ($item['answer'] ?? '')),
            ])
            ->filter(fn (array $item): bool => $item['question'] !== '' && $item['answer'] !== '')
            ->values()
            ->all();
    }

    /**
     * @return array<int, int>
     */
    public function galleryMediaIds(): array
    {
        return collect($this->settings['media_ids'] ?? [])
            ->filter(fn (mixed $id): bool => is_numeric($id))
            ->map(fn (mixed $id): int => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @return Collection<int, Media>
     */
    public function gallery(): Collection
    {
        $ids = $this->galleryMediaIds();

        if ($ids === []) {
            return collect();
        }

        $media = Media::query()
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return collect($ids)
            ->map(fn (int $id): ?Media => $media->get($id))
            ->filter()
            ->values();
    }

    public function ctaLabel(): ?string
    {
        $label = trim((string) ($this->settings['cta_label'] ?? ''));

        return $label !== '' ? $label : null;
    }

    public function ctaUrl(): ?string
    {
        $url = trim((string) ($this->settings['cta_url'] ?? ''));

        if ($url === '') {
            return null;
        }

        $isInternal = str_starts_with($url, '/') && ! str_starts_with($url, '//');
        $isHttps = str_starts_with($url, 'https://');

        return $isInternal || $isHttps ? $url : null;
    }

    public function hasContent(): bool
    {
        return match ($this->type) {
            PageBlockType::Image => $this->media !== null || filled($this->content),
            PageBlockType::Columns => filled($this->title) || $this->columns()['left'] !== '' || $this->columns()['right'] !== '',
            PageBlockType::Cta => filled($this->title) || filled($this->content),
            PageBlockType::Faq => filled($this->title) || $this->faqItems() !== [],
            PageBlockType::Gallery => $this->galleryMediaIds() !== [],
            PageBlockType::List => $this->items() !== [] || filled($this->title),
            default => filled($this->title) || filled($this->content),
        };
    }

    public function imageAlt(): string
    {
        return trim((string) $this->media?->alt) ?: Str::limit((string) $this->title, 120);
    }
}
