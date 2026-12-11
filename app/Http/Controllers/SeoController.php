<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use App\Support\SiteSettings;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $indexable = (bool) SiteSettings::get('indexable', false);

        $lines = ['User-agent: *'];

        if ($indexable) {
            $lines[] = 'Allow: /';
            $lines[] = 'Disallow: /admin';
            $lines[] = 'Disallow: /login';
            $lines[] = 'Disallow: /livewire';
            $lines[] = 'Disallow: /*?buscar=';
            $lines[] = 'Disallow: /*?categoria=';
            $lines[] = 'Disallow: /*?etiqueta=';
            $lines[] = '';
            $lines[] = 'Sitemap: '.route('sitemap');
        } else {
            // Mientras la revisión editorial no termine, todo el sitio queda
            // fuera de los buscadores. El noindex de cada página se mantiene.
            $lines[] = 'Disallow: /';
        }

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    public function sitemap(): Response
    {
        $urls = collect();

        $services = Service::query()->published()->get(['slug', 'updated_at']);
        $projects = Project::query()->published()->get(['slug', 'updated_at']);
        $posts = Post::query()->published()->get(['slug', 'updated_at']);
        $pages = Page::query()->published()->get(['slug', 'updated_at']);
        $profile = Profile::current();

        $this->add($urls, route('home'), $this->latestOf([
            $services->max('updated_at'),
            $projects->max('updated_at'),
            $posts->max('updated_at'),
            $pages->max('updated_at'),
        ]));

        if ($profile?->isPubliclyVisible()) {
            $this->add($urls, route('profile'), $this->latestOf([$profile->updated_at]));
            $this->add($urls, route('profile.studies'), $this->latestOf([$profile->updated_at]));
        }

        $this->add($urls, route('services.index'), $this->latestOf([$services->max('updated_at')]));
        $services->each(fn (Service $service) => $this->add($urls, $service->url(), $service->updated_at));

        $this->add($urls, route('projects.index'), $this->latestOf([$projects->max('updated_at')]));
        $projects->each(fn (Project $project) => $this->add($urls, $project->url(), $project->updated_at));

        $this->add($urls, route('blog.index'), $this->latestOf([$posts->max('updated_at')]));
        $posts->each(fn (Post $post) => $this->add($urls, $post->url(), $post->updated_at));

        $pages->each(fn (Page $page) => $this->add($urls, $page->url(), $page->updated_at));

        $this->add($urls, route('quote'), null);

        return response()
            ->view('seo.sitemap', [
                'urls' => $urls
                    ->unique('loc')
                    ->sortBy('loc')
                    ->values(),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * @param  Collection<int, array{loc: string, lastmod: CarbonImmutable|null}>  $urls
     */
    private function add(Collection $urls, string $loc, ?DateTimeInterface $lastmod): void
    {
        $urls->push([
            'loc' => $loc,
            'lastmod' => $lastmod === null ? null : CarbonImmutable::instance($lastmod),
        ]);
    }

    /**
     * @param  array<int, mixed>  $values
     */
    private function latestOf(array $values): ?CarbonImmutable
    {
        $latest = collect($values)
            ->filter()
            ->map(fn (mixed $value): CarbonImmutable => $value instanceof DateTimeInterface
                ? CarbonImmutable::instance($value)
                : CarbonImmutable::parse((string) $value))
            ->sortDesc()
            ->first();

        return $latest instanceof CarbonImmutable ? $latest : null;
    }
}
