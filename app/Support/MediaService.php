<?php

namespace App\Support;

use App\Models\Media;
use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

final class MediaService
{
    public const IMAGE_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    public const DOCUMENT_MIMES = [
        'application/pdf',
    ];

    public const ALLOWED_MIMES = [...self::IMAGE_MIMES, ...self::DOCUMENT_MIMES];

    public const MAX_IMAGE_BYTES = 5 * 1024 * 1024;

    public const MAX_DOCUMENT_BYTES = 10 * 1024 * 1024;

    public const VARIANT_WIDTHS = [320, 640, 960, 1280, 1920];

    /**
     * Almacena una subida validada y crea el registro reutilizable de la
     * biblioteca. El modelo completa dimensiones y variantes al guardar.
     */
    public function store(UploadedFile $file, ?int $userId = null, bool $isPrivate = false): Media
    {
        $this->validateUploadedFile($file);

        $mime = (string) $file->getMimeType();
        $extension = $this->extensionForMime($mime);
        $uuid = (string) Str::uuid();
        $directory = 'media/'.now()->format('Y/m');
        $fileName = $uuid.'.'.$extension;

        $path = $file->storeAs($directory, $fileName, 'local');

        if (! is_string($path)) {
            throw ValidationException::withMessages([
                'file' => 'No fue posible almacenar el archivo.',
            ]);
        }

        return Media::query()->create([
            'uuid' => $uuid,
            'disk' => 'local',
            'path' => $path,
            'file_name' => $fileName,
            'original_name' => $this->safeOriginalName($file->getClientOriginalName()),
            'mime_type' => $mime,
            'extension' => $extension,
            'size' => (int) $file->getSize(),
            'is_private' => $isPrivate,
            'created_by' => $userId,
        ]);
    }

    public function validateUploadedFile(UploadedFile $file): void
    {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'file' => 'La carga del archivo no se completó correctamente.',
            ]);
        }

        $mime = (string) $file->getMimeType();

        $this->assertMimeIsAllowed($mime);

        $maxBytes = in_array($mime, self::IMAGE_MIMES, true)
            ? self::MAX_IMAGE_BYTES
            : self::MAX_DOCUMENT_BYTES;

        if ((int) $file->getSize() > $maxBytes) {
            throw ValidationException::withMessages([
                'file' => 'El archivo supera el tamaño máximo permitido.',
            ]);
        }
    }

    /**
     * Inspecciona un archivo ya almacenado y devuelve los metadatos que se
     * guardan en la biblioteca. Rechaza tipos no permitidos y documentos que
     * solo aparentan ser imágenes.
     *
     * @return array<string, mixed>
     */
    public function inspectStoredFile(string $disk, string $path): array
    {
        $storage = Storage::disk($disk);

        if (! $storage->exists($path)) {
            throw ValidationException::withMessages([
                'path' => 'El archivo no existe en el almacenamiento.',
            ]);
        }

        $absolutePath = $storage->path($path);
        $mime = (string) (new \finfo(FILEINFO_MIME_TYPE))->file($absolutePath);
        $this->assertMimeIsAllowed($mime);

        $size = (int) $storage->size($path);
        $maxBytes = in_array($mime, self::IMAGE_MIMES, true)
            ? self::MAX_IMAGE_BYTES
            : self::MAX_DOCUMENT_BYTES;

        if ($size > $maxBytes) {
            throw ValidationException::withMessages([
                'path' => 'El archivo supera el tamaño máximo permitido.',
            ]);
        }

        $extension = $this->extensionForMime($mime);
        $dimensions = in_array($mime, self::IMAGE_MIMES, true)
            ? $this->readDimensions($absolutePath)
            : null;

        return [
            'file_name' => basename($path),
            'mime_type' => $mime,
            'extension' => $extension,
            'size' => $size,
            'width' => $dimensions[0] ?? null,
            'height' => $dimensions[1] ?? null,
        ];
    }

    public function generateVariants(Media $media): void
    {
        if (! $media->isImage() || ! function_exists('imagewebp')) {
            $media->forceFill(['variants' => null])->saveQuietly();

            return;
        }

        try {
            $storage = Storage::disk($media->disk);
            $absolutePath = $storage->path($media->path);

            $contents = file_get_contents($absolutePath);

            if ($contents === false) {
                return;
            }

            $source = @imagecreatefromstring($contents);

            if (! $source instanceof GdImage) {
                return;
            }

            $sourceWidth = imagesx($source);
            $sourceHeight = imagesy($source);
            $variantPaths = [];
            $directory = dirname($media->path);
            $baseName = pathinfo($media->path, PATHINFO_FILENAME);

            foreach (self::VARIANT_WIDTHS as $width) {
                if ($width >= $sourceWidth) {
                    continue;
                }

                $height = max(1, (int) round($sourceHeight * ($width / $sourceWidth)));
                $variant = imagecreatetruecolor($width, $height);

                if (! $variant instanceof GdImage) {
                    continue;
                }

                imagealphablending($variant, false);
                imagesavealpha($variant, true);
                imagecopyresampled($variant, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

                $variantPath = $directory.'/'.$baseName.'-'.$width.'.webp';

                if (imagewebp($variant, $storage->path($variantPath), 82)) {
                    $variantPaths[$width] = $variantPath;
                }

                imagedestroy($variant);
            }

            imagedestroy($source);

            $media->forceFill(['variants' => $variantPaths ?: null])->saveQuietly();
        } catch (Throwable $exception) {
            Log::warning('No se pudieron generar variantes WebP.', [
                'media' => $media->uuid,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * @return array{0: int, 1: int}|null
     */
    private function readDimensions(string $absolutePath): ?array
    {
        $size = @getimagesize($absolutePath);

        if ($size === false) {
            throw ValidationException::withMessages([
                'path' => 'El archivo no es una imagen válida.',
            ]);
        }

        return [(int) $size[0], (int) $size[1]];
    }

    private function assertMimeIsAllowed(string $mime): void
    {
        if (! in_array($mime, self::ALLOWED_MIMES, true)) {
            throw ValidationException::withMessages([
                'file' => 'Solo se permiten imágenes JPG, PNG o WebP y documentos PDF.',
            ]);
        }
    }

    private function extensionForMime(string $mime): string
    {
        return match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'application/pdf' => 'pdf',
            default => throw ValidationException::withMessages([
                'file' => 'Tipo de archivo no permitido.',
            ]),
        };
    }

    private function safeOriginalName(string $name): string
    {
        $name = trim(strip_tags($name));
        $name = preg_replace('/[^A-Za-z0-9._\-áéíóúÁÉÍÓÚñÑüÜ ]/u', '', $name) ?? 'archivo';
        $name = Str::limit($name, 180, '');

        return $name !== '' ? $name : 'archivo';
    }
}
