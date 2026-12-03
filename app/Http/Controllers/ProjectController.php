<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ProjectCategory::query()
            ->visible()
            ->withCount(['projects' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $activeCategory = null;

        if ($request->filled('categoria')) {
            $activeCategory = ProjectCategory::query()
                ->visible()
                ->where('slug', $request->string('categoria')->toString())
                ->first();

            abort_if($activeCategory === null, 404);
        }

        $projects = Project::query()
            ->published()
            ->with(['category', 'image'])
            ->when($activeCategory, fn ($query) => $query->where('project_category_id', $activeCategory->getKey()))
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        return view('projects.index', [
            'projects' => $projects,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->isPubliclyVisible(), 404);

        $project->load(['category', 'image']);

        $related = Project::query()
            ->published()
            ->whereKeyNot($project->getKey())
            ->when(
                $project->project_category_id,
                fn ($query) => $query->where('project_category_id', $project->project_category_id),
            )
            ->with(['category', 'image'])
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        if ($related->isEmpty()) {
            $related = Project::query()
                ->published()
                ->whereKeyNot($project->getKey())
                ->with(['category', 'image'])
                ->orderByDesc('published_at')
                ->limit(3)
                ->get();
        }

        return view('projects.show', [
            'project' => $project,
            'related' => $related,
        ]);
    }
}
