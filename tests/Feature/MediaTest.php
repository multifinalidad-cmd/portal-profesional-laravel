<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use App\Support\MediaService;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class MediaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_image_uploads_generate_webp_variants_and_metadata(): void
    {
        $media = app(MediaService::class)->store(
            UploadedFile::fake()->image('foto.jpg', 1200, 900),
        );

        $this->assertSame('image/jpeg', $media->mime_type);
        $this->assertSame(1200, $media->width);
        $this->assertSame(900, $media->height);
        $this->assertSame([320, 640, 960], array_keys($media->variants));

        Storage::disk('local')->assertExists($media->path);

        foreach ($media->variants as $variant) {
            Storage::disk('local')->assertExists($variant);
        }
    }

    public function test_non_allowed_file_types_are_rejected(): void
    {
        $this->expectException(ValidationException::class);

        app(MediaService::class)->store(
            UploadedFile::fake()->createWithContent('script.svg', '<svg onload="alert(1)"></svg>'),
        );
    }

    public function test_executable_content_disguised_as_an_image_is_rejected(): void
    {
        $this->expectException(ValidationException::class);

        app(MediaService::class)->store(
            UploadedFile::fake()->createWithContent('foto.jpg', '<?php echo "hola";'),
        );
    }

    public function test_oversized_documents_are_rejected(): void
    {
        $this->expectException(ValidationException::class);

        app(MediaService::class)->store(
            UploadedFile::fake()->createWithContent(
                'cv.pdf',
                "%PDF-1.4\n".str_repeat('0', MediaService::MAX_DOCUMENT_BYTES + 10),
            ),
        );
    }

    public function test_images_are_served_inline_with_long_lived_cache_headers(): void
    {
        $media = app(MediaService::class)->store(
            UploadedFile::fake()->image('foto.jpg', 900, 600),
        );

        $response = $this->get(route('media.show', ['media' => $media, 'variant' => 320], false));

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/webp')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->assertStringContainsString('immutable', $response->headers->get('Cache-Control'));
        $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
    }

    public function test_pdf_documents_are_downloaded_and_marked_noindex(): void
    {
        $media = app(MediaService::class)->store(
            UploadedFile::fake()->createWithContent('cv.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF"),
        );

        $this->assertSame('application/pdf', $media->mime_type);

        $response = $this->get(route('media.show', ['media' => $media], false));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->assertStringStartsWith('attachment', $response->headers->get('Content-Disposition'));
    }

    public function test_unknown_variants_and_missing_files_return_404(): void
    {
        $media = app(MediaService::class)->store(
            UploadedFile::fake()->image('foto.jpg', 900, 600),
        );

        $this->get(route('media.show', ['media' => $media, 'variant' => 12345], false))->assertNotFound();

        Storage::disk('local')->delete($media->path);

        $this->get(route('media.show', ['media' => $media], false))->assertNotFound();
    }

    public function test_private_media_is_only_accessible_to_authenticated_editors(): void
    {
        $media = app(MediaService::class)->store(
            UploadedFile::fake()->image('privada.jpg', 600, 400),
            isPrivate: true,
        );

        $this->get(route('media.show', ['media' => $media], false))->assertNotFound();

        $this->actingAs(User::factory()->create())
            ->get(route('media.show', ['media' => $media], false))
            ->assertOk();
    }

    public function test_media_in_use_cannot_be_deleted(): void
    {
        $media = app(MediaService::class)->store(
            UploadedFile::fake()->image('logo.jpg', 600, 200),
        );

        SiteSettings::setMany(['logo_light_media_id' => $media->getKey()]);

        try {
            $media->delete();
            $this->fail('Se esperaba una excepción al eliminar un archivo en uso.');
        } catch (ValidationException) {
            // La protección funciona.
        }

        $this->assertDatabaseHas('media', ['id' => $media->getKey()]);
    }

    public function test_deleting_unused_media_removes_its_files(): void
    {
        $media = app(MediaService::class)->store(
            UploadedFile::fake()->image('temporal.jpg', 600, 400),
        );

        $path = $media->path;
        $variants = $media->variants;

        $media->delete();

        $this->assertDatabaseMissing('media', ['id' => $media->getKey()]);

        Storage::disk('local')->assertMissing($path);

        foreach ($variants as $variant) {
            Storage::disk('local')->assertMissing($variant);
        }
    }
}
