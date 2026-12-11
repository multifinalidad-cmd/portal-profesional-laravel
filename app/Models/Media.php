<?php

namespace App\Models;

use App\Enums\PageBlockType;
use App\Support\MediaService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'disk',
        'path',
        'file_name',
        'original_name',
        'mime_type',
        'extension',
        'size',
        'width',
        'height',
        'title',
        'alt',
        'credits',
        'variants',
        'is_private',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'variants' => 'array',
            'is_private' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Media $media): void {
            $media->uuid ??= (string) Str::uuid();
        });

        static::saving(function (Media $media): void {
            if (! $media->exists || $media->isDirty('path') || blank($media->mime_type)) {
                $inspected = app(MediaService::class)->inspectStoredFile(
                    $media->disk ?: 'local',
                    $media->path,
                );

                $media->forceFill([
                    ...$inspected,
                    'original_name' => $media->original_name ?: $inspected['file_name'],
                ]);
            }
        });

        static::saved(function (Media $media): void {
            if ($media->wasRecentlyCreated || $media->wasChanged('path')) {
                app(MediaService::class)->generateVariants($media);

                $oldPath = $media->getOriginal('path');

                if (! $media->wasRecentlyCreated && $media->wasChanged('path') && filled($oldPath) && $oldPath !== $media->path) {
                    $oldVariants = $media->getOriginal('variants') ?? [];

                    Storage::disk($media->getOriginal('disk') ?: $media->disk)->delete(array_filter([
                        $oldPath,
                        ...array_values(is_array($oldVariants) ? $oldVariants : []),
                    ]));
                }
            }
        });

        static::deleting(function (Media $media): void {
            if ($media->isInUse()) {
                throw ValidationException::withMessages([
                    'media' => 'No se puede eliminar un archivo que está siendo utilizado por el sitio o el perfil.',
                ]);
            }

            $media->deleteFiles();
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function isImage(): bool
    {
        return in_array($this->mime_type, ['image/jpeg', 'image/png', 'image/webp'], true);
    }

    public function getPreviewUrlAttribute(): ?string
    {
        return $this->isImage() ? $this->url(320) : null;
    }

    public function isDocument(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    /**
     * Devuelve la URL pública del archivo o de la variante más cercana al ancho
     * solicitado. Las variantes se generan en WebP al subir la imagen.
     */
    public function url(?int $width = null): string
    {
        $variants = collect($this->variants ?? [])
            ->filter(fn (mixed $path, mixed $key): bool => is_string($path) && is_numeric($key))
            ->sortKeys();

        $variant = null;

        if ($width !== null && $variants->isNotEmpty()) {
            $variant = $variants->keys()
                ->map(fn (mixed $key): int => (int) $key)
                ->first(fn (int $candidate): bool => $candidate >= $width);

            if ($variant === null) {
                $variant = (int) $variants->keys()->last();
            }
        }

        $parameters = ['media' => $this];

        if ($variant !== null) {
            $parameters['variant'] = $variant;
        }

        return route('media.show', $parameters);
    }

    public function downloadUrl(): string
    {
        return route('media.show', ['media' => $this, 'download' => 1]);
    }

    /**
     * @return array{name: string, size: int, type: string, url: string}
     */
    public function toFilamentFile(): array
    {
        return [
            'name' => $this->original_name,
            'size' => $this->size,
            'type' => $this->mime_type,
            'url' => $this->url(),
        ];
    }

    public function isInUse(): bool
    {
        $usedInSettings = SiteSetting::query()
            ->get(['key', 'value'])
            ->contains(fn (SiteSetting $setting): bool => $this->isReferencedBy($setting->value));

        if ($usedInSettings) {
            return true;
        }

        if (Profile::query()
            ->where('photo_media_id', $this->getKey())
            ->orWhere('cv_media_id', $this->getKey())
            ->exists()) {
            return true;
        }

        if (Project::query()
            ->where('image_media_id', $this->getKey())
            ->exists()) {
            return true;
        }

        if (Service::query()
            ->where('image_media_id', $this->getKey())
            ->exists()) {
            return true;
        }

        if (Post::query()
            ->where('cover_media_id', $this->getKey())
            ->exists()) {
            return true;
        }

        if (PageBlock::query()
            ->where('media_id', $this->getKey())
            ->exists()) {
            return true;
        }

        return PageBlock::query()
            ->where('type', PageBlockType::Gallery->value)
            ->whereNotNull('settings')
            ->get(['settings'])
            ->contains(fn (PageBlock $block): bool => in_array($this->getKey(), $block->galleryMediaIds(), true));
    }

    private function isReferencedBy(mixed $value): bool
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                if ($this->isReferencedBy($item)) {
                    return true;
                }
            }

            return false;
        }

        return is_numeric($value) && (int) $value === $this->getKey();
    }

    public function deleteFiles(): void
    {
        $paths = array_filter([
            $this->path,
            ...array_values($this->variants ?? []),
        ]);

        if ($paths !== []) {
            Storage::disk($this->disk)->delete($paths);
        }
    }
}
