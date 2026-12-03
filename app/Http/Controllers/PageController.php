<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Contracts\View\View;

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

    private function placeholder(string $title, string $description, string $stage): View
    {
        return view('pages.placeholder', [
            'title' => $title,
            'description' => $description,
            'stage' => $stage,
        ]);
    }
}
