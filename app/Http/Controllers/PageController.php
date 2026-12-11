<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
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

        $latestPosts = Post::query()
            ->published()
            ->with(['category', 'cover', 'author'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('home', [
            'featuredProjects' => $featuredProjects,
            'homeProjects' => $homeProjects,
            'featuredServices' => $featuredServices,
            'latestPosts' => $latestPosts,
        ]);
    }

    public function profile(): View
    {
        $profile = Profile::current();

        $education = collect();
        $certifications = collect();
        $hiddenStudies = 0;

        if ($profile?->isPubliclyVisible()) {
            $profile->load([
                'experiences' => fn ($query) => $query->where('is_visible', true),
                'education' => fn ($query) => $query->where('is_visible', true),
                'certifications' => fn ($query) => $query->where('is_visible', true),
                'skills' => fn ($query) => $query->where('is_visible', true),
            ]);

            // Si no hay estudios destacados se muestran todos: el perfil nunca
            // queda vacío por no haber marcado la casilla en el panel.
            $featuredEducation = $profile->education->where('is_featured', true);
            $featuredCertifications = $profile->certifications->where('is_featured', true);

            $education = $featuredEducation->isNotEmpty() ? $featuredEducation : $profile->education;
            $certifications = $featuredCertifications->isNotEmpty() ? $featuredCertifications : $profile->certifications;

            $hiddenStudies = ($profile->education->count() - $education->count())
                + ($profile->certifications->count() - $certifications->count());
        } else {
            $profile = null;
        }

        return view('profile', [
            'profile' => $profile,
            'education' => $education,
            'certifications' => $certifications,
            'hiddenStudies' => $hiddenStudies,
        ]);
    }

    public function profileStudies(): View
    {
        $profile = Profile::current();

        abort_unless($profile?->isPubliclyVisible(), 404);

        $profile->load([
            'education' => fn ($query) => $query->where('is_visible', true),
            'certifications' => fn ($query) => $query->where('is_visible', true),
        ]);

        return view('profile.studies', ['profile' => $profile]);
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
}
