<?php

namespace App\Support;

use App\Enums\AccentColor;
use App\Models\HomeBlock;
use App\Models\HomeSection;
use App\Models\Media;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Route;

final class SiteContent
{
    /**
     * Páginas legales que se enlazan desde el pie cuando están publicadas.
     *
     * @var array<int, string>
     */
    private const LEGAL_SLUGS = [
        'politica-de-privacidad',
        'politica-de-cookies',
        'terminos-y-condiciones',
    ];

    /**
     * @var array<string, mixed>|null
     */
    private ?array $data = null;

    /**
     * Construye la identidad pública que comparten todas las vistas. Los
     * valores provienen del CMS; si la base de datos aún no está disponible
     * se usan los valores por defecto de SiteSettings.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->data ??= $this->build();
    }

    /**
     * @return array<string, mixed>
     */
    private function build(): array
    {
        $settings = SiteSettings::all();
        $accent = AccentColor::tryFrom((string) $settings['accent_color']) ?? AccentColor::Teal;
        $profile = Profile::current();
        $profile = $profile?->isPubliclyVisible() ? $profile : null;

        $mediaIds = array_filter([
            $settings['logo_light_media_id'] ?? null,
            $settings['logo_dark_media_id'] ?? null,
            $settings['favicon_media_id'] ?? null,
            $settings['og_image_media_id'] ?? null,
        ], fn (mixed $id): bool => filled($id));

        $media = Media::query()
            ->whereIn('id', $mediaIds)
            ->get()
            ->keyBy('id');

        $logoLight = filled($settings['logo_light_media_id'] ?? null)
            ? $media->get((int) $settings['logo_light_media_id'])
            : null;
        $logoDark = filled($settings['logo_dark_media_id'] ?? null)
            ? $media->get((int) $settings['logo_dark_media_id'])
            : null;
        $favicon = filled($settings['favicon_media_id'] ?? null)
            ? $media->get((int) $settings['favicon_media_id'])
            : null;
        $ogImage = filled($settings['og_image_media_id'] ?? null)
            ? $media->get((int) $settings['og_image_media_id'])
            : null;

        $whatsappUrl = null;

        if (filled($settings['whatsapp'] ?? null)) {
            $digits = preg_replace('/\D+/', '', (string) $settings['whatsapp']);
            $message = trim((string) ($settings['whatsapp_message'] ?? ''));

            if (filled($digits)) {
                $whatsappUrl = 'https://wa.me/'.$digits
                    .($message !== '' ? '?text='.rawurlencode($message) : '');
            }
        }

        $professionalName = trim((string) ($settings['professional_name'] ?? ''));

        return [
            ...$settings,
            'display_name' => $professionalName !== ''
                ? $professionalName
                : ($profile?->full_name ?: $settings['brand']),
            'accent' => $accent->palette(),
            'logo_light_url' => $logoLight?->url(320),
            'logo_dark_url' => $logoDark?->url(320),
            'favicon_url' => $favicon?->url(64),
            'favicon_mime' => $favicon?->mime_type,
            'og_image_url' => $ogImage?->url(1200),
            'og_image_alt' => $ogImage?->alt,
            'profile' => $profile,
            'menus' => $this->menus(),
            'socials' => $this->socials(),
            'legal_pages' => $this->legalPages(),
            'whatsapp_url' => $whatsappUrl,
            'phone_href' => filled($settings['phone'] ?? null)
                ? 'tel:'.preg_replace('/[^\d+]/', '', (string) $settings['phone'])
                : null,
            'indexable' => (bool) ($settings['indexable'] ?? false),
            'is_placeholder' => ! (bool) ($settings['indexable'] ?? false),
            'seo' => [
                'title' => filled($settings['seo_title'] ?? null)
                    ? $settings['seo_title']
                    : $settings['brand'],
                'description' => filled($settings['seo_description'] ?? null)
                    ? $settings['seo_description']
                    : $settings['description'],
            ],
            'sections' => HomeSection::query()
                ->where('is_visible', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->keyBy('key'),
            'blocks' => HomeBlock::query()
                ->visible()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->groupBy(fn (HomeBlock $block): string => $block->section->value),
        ];
    }

    /**
     * @return array{header: array<int, array<string, mixed>>, footer: array<int, array<string, mixed>>}
     */
    private function menus(): array
    {
        $menus = Menu::query()
            ->where('is_active', true)
            ->with([
                'items' => fn ($query) => $query
                    ->whereNull('parent_id')
                    ->where('is_visible', true)
                    ->with(['children' => fn ($children) => $children->where('is_visible', true)]),
            ])
            ->get()
            ->keyBy(fn (Menu $menu): string => $menu->location->value);

        return [
            'header' => $this->menuItems($menus->get('header')),
            'footer' => $this->menuItems($menus->get('footer')),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function menuItems(?Menu $menu): array
    {
        if ($menu) {
            return $menu->items
                ->map(fn ($item): ?array => $item->toNavigationItem())
                ->filter()
                ->values()
                ->all();
        }

        return collect(config('site.navigation', []))
            ->filter(fn (array $item): bool => Route::has($item['route']))
            ->map(fn (array $item): array => [
                'label' => $item['label'],
                'url' => route($item['route']),
                'external' => false,
                'target' => '_self',
                'children' => [],
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{slug: string, title: string, url: string}>
     */
    private function legalPages(): array
    {
        $pages = Page::query()
            ->published()
            ->whereIn('slug', self::LEGAL_SLUGS)
            ->get(['title', 'slug'])
            ->keyBy('slug');

        return collect(self::LEGAL_SLUGS)
            ->map(fn (string $slug): ?Page => $pages->get($slug))
            ->filter()
            ->map(fn (Page $page): array => [
                'slug' => $page->slug,
                'title' => $page->title,
                'url' => url('/'.$page->slug),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function socials(): array
    {
        return SocialLink::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (SocialLink $link): ?array => $link->toNavigationItem())
            ->filter()
            ->values()
            ->all();
    }
}
