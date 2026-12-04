<?php

namespace App\Filament\Forms\Components;

use App\Models\Media;
use App\Support\MediaService;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Arr;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Campo reutilizable que guarda una referencia a la biblioteca multimedia en
 * lugar de una ruta de archivo. La validación real de MIME y tamaño se hace en
 * MediaService, también para los archivos que llegan fuera del formulario.
 */
class MediaPicker extends FileUpload
{
    protected string $mediaKind = 'image';

    protected bool $storesMultiple = false;

    public static function imagePicker(string $name): static
    {
        return static::make($name)->kind('image');
    }

    public static function galleryPicker(string $name): static
    {
        return static::make($name)->kind('image')->storesMultiple();
    }

    public static function documentPicker(string $name): static
    {
        return static::make($name)->kind('document');
    }

    public function kind(string $kind): static
    {
        $this->mediaKind = $kind;

        if ($kind === 'image') {
            $this
                ->acceptedFileTypes(MediaService::IMAGE_MIMES)
                ->maxSize((int) (MediaService::MAX_IMAGE_BYTES / 1024))
                ->imagePreviewHeight('10rem');
        } else {
            $this
                ->acceptedFileTypes(MediaService::DOCUMENT_MIMES)
                ->maxSize((int) (MediaService::MAX_DOCUMENT_BYTES / 1024));
        }

        return $this;
    }

    public function storesMultiple(bool $condition = true): static
    {
        $this->storesMultiple = $condition;

        if ($condition) {
            $this->multiple(true)->maxFiles(8);
        }

        return $this;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->disk('local')
            ->visibility('private')
            ->multiple(false)
            ->maxFiles(1)
            ->fetchFileInformation(false)
            ->openable(false)
            ->downloadable(false)
            ->dehydrateStateUsing(function (mixed $state): array|int|null {
                $ids = is_array($state) ? $state : (filled($state) ? [$state] : []);
                $ids = array_values(array_filter(
                    array_map(fn (mixed $id): int => is_numeric($id) ? (int) $id : 0, $ids),
                    fn (int $id): bool => $id > 0,
                ));

                if ($this->storesMultiple) {
                    return $ids;
                }

                return $ids[0] ?? null;
            })
            ->formatStateUsing(function (mixed $state): array {
                $ids = is_array($state) ? $state : (filled($state) ? [$state] : []);

                if ($this->storesMultiple) {
                    return array_values(array_filter(
                        array_map(fn (mixed $id): string => (string) $id, $ids),
                        fn (string $id): bool => $id !== '',
                    ));
                }

                $id = Arr::first($ids);

                return filled($id) ? [(string) $id] : [];
            })
            ->getUploadedFileUsing(function (string $file): ?array {
                return Media::query()->find($file)?->toFilamentFile();
            })
            ->saveUploadedFileUsing(function (TemporaryUploadedFile $file): ?string {
                $media = app(MediaService::class)->store($file, auth()->id());

                return (string) $media->getKey();
            });
    }
}
