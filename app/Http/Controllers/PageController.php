<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(): View
    {
        $featuredProjects = Project::query()
            ->published()
            ->where('is_featured', true)
            ->with(['category', 'image'])
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        $homeProjects = Project::query()
            ->published()
            ->with(['category', 'image'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->limit(8)
            ->get();

        $featuredServices = Service::query()
            ->published()
            ->where('is_featured', true)
            ->with(['category', 'image'])
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('home', [
            'featuredProjects' => $featuredProjects,
            'homeProjects' => $homeProjects,
            'featuredServices' => $featuredServices,
        ]);
    }

    public function profile(): View
    {
        $profile = Profile::current();

        if ($profile?->isPubliclyVisible()) {
            $profile->load([
                'experiences' => fn ($query) => $query->where('is_visible', true),
                'education' => fn ($query) => $query->where('is_visible', true),
                'certifications' => fn ($query) => $query->where('is_visible', true),
                'skills' => fn ($query) => $query->where('is_visible', true),
            ]);
        } else {
            $profile = null;
        }

        return view('profile', ['profile' => $profile]);
    }

    public function blog(): View
    {
        return $this->placeholder(
            title: 'Blog',
            description: 'Artículos originales sobre ingeniería, desarrollo web, rendimiento y buenas prácticas.',
            stage: 'E4',
        );
    }

    /**
     * Las páginas dinámicas se resuelven con la ruta fallback de Laravel: solo
     * llegan aquí las URL que ninguna otra ruta reconoce, así que nunca pueden
     * tapar el panel ni las secciones públicas existentes.
     */
    public function show(Request $request): View
    {
        $slug = trim($request->path(), '/');

        abort_if($slug === '' || str_contains($slug, '/'), 404);

        $page = Page::query()
            ->published()
            ->where('slug', $slug)
            ->first();

        abort_if($page === null, 404);

        $page->load([
            'blocks' => fn ($query) => $query
                ->where('is_visible', true)
                ->with('media'),
        ]);

        return view('pages.show', ['page' => $page]);
    }

    private function placeholder(string $title, string $description, string $stage): View
    {
        return view('pages.placeholder', [
            'title' => $title,
            'description' => $description,
            'stage' => $stage,
        ]);
    }
}
