<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $categorySlug = $request->string('categorie')->toString();

        $projects = Project::query()
            ->published()
            ->with(['cover', 'category', 'technologies'])
            ->when($categorySlug, function ($query) use ($categorySlug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->paginate(12)
            ->withQueryString();

        return view('site.realisations.index', [
            'projects' => $projects,
            'categories' => Category::query()->ofType('project')->orderBy('sort_order')->get(),
            'activeCategory' => $categorySlug,
        ]);
    }

    public function show(string $slug): View
    {
        $query = Project::query()
            ->with(['cover', 'category', 'technologies', 'gallery', 'testimonials' => fn ($q) => $q->published()])
            ->where('slug', $slug);

        if (! $this->canPreview()) {
            $query->published();
        }

        $project = $query->firstOrFail();

        $related = Project::query()
            ->published()
            ->with(['cover', 'category'])
            ->where('id', '!=', $project->id)
            ->when($project->category_id, fn ($q) => $q->where('category_id', $project->category_id))
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('site.realisations.show', compact('project', 'related'));
    }

    private function canPreview(): bool
    {
        return auth()->check() && auth()->user()?->canAccessAdmin();
    }
}
