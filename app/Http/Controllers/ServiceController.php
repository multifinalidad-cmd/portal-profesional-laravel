<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ServiceCategory::query()
            ->visible()
            ->withCount(['services' => fn ($query) => $query->published()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $activeCategory = null;

        if ($request->filled('categoria')) {
            $activeCategory = ServiceCategory::query()
                ->visible()
                ->where('slug', $request->string('categoria')->toString())
                ->first();

            abort_if($activeCategory === null, 404);
        }

        $services = Service::query()
            ->published()
            ->with(['category', 'image'])
            ->when($activeCategory, fn ($query) => $query->where('service_category_id', $activeCategory->getKey()))
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        return view('services.index', [
            'services' => $services,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
        ]);
    }

    public function show(Service $service): View
    {
        abort_unless($service->isPubliclyVisible(), 404);

        $service->load(['category', 'image']);

        $related = Service::query()
            ->published()
            ->whereKeyNot($service->getKey())
            ->when(
                $service->service_category_id,
                fn ($query) => $query->where('service_category_id', $service->service_category_id),
            )
            ->with(['category', 'image'])
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        if ($related->isEmpty()) {
            $related = Service::query()
                ->published()
                ->whereKeyNot($service->getKey())
                ->with(['category', 'image'])
                ->orderByDesc('published_at')
                ->limit(3)
                ->get();
        }

        return view('services.show', [
            'service' => $service,
            'related' => $related,
        ]);
    }
}
