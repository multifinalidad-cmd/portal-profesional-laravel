<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MediaController extends Controller
{
    public function show(Request $request, Media $media, ?string $variant = null): StreamedResponse
    {
        if ($media->is_private) {
            $user = $request->user();

            abort_unless($user && $user->canManageContent(), 404);
        }

        $variants = $media->variants ?? [];
        $path = $media->path;
        $mimeType = $media->mime_type;

        if ($variant !== null) {
            abort_unless(isset($variants[$variant]), 404);

            $path = $variants[$variant];
            $mimeType = 'image/webp';
        }

        $storage = Storage::disk($media->disk);

        abort_unless($storage->exists($path), 404);

        $download = $request->boolean('download');
        $isImage = str_starts_with($mimeType, 'image/');
        $disposition = $download || ! $isImage ? 'attachment' : 'inline';
        $fileName = $media->original_name;

        if ($variant !== null) {
            $fileName = pathinfo($fileName, PATHINFO_FILENAME).'-'.$variant.'.webp';
        }

        $headers = [
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => $media->is_private
                ? 'private, no-store'
                : 'public, max-age=31536000, immutable',
        ];

        if (! $isImage) {
            $headers['X-Robots-Tag'] = 'noindex, nofollow';
        }

        return $storage->response($path, $fileName, $headers, $disposition);
    }
}
