<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use App\Support\Auditor;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->with('category')
            ->when($request->string('q')->toString(), fn ($q, $search) => $q->where('name', 'like', '%'.$search.'%'))
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status))
            ->orderBy('sort_order')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        $project = new Project(['status' => 'draft', 'sort_order' => 0]);
        $project->setRelation('technologies', collect());
        $project->setRelation('gallery', collect());

        return $this->form($project);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        $project = Project::query()->create($this->payload($request));
        $this->syncRelations($project, $request);
        Auditor::record('project.created', $project);

        return redirect()->route('admin.projects.edit', $project)->with('success', 'Réalisation créée.');
    }

    public function edit(Project $project): View
    {
        $project->load(['technologies', 'gallery', 'cover']);

        return $this->form($project);
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($this->payload($request));
        $this->syncRelations($project, $request);
        Auditor::record('project.updated', $project);

        return back()->with('success', 'Réalisation mise à jour.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        Auditor::record('project.deleted', $project, ['name' => $project->name]);
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Réalisation supprimée.');
    }

    private function form(Project $project): View
    {
        return view('admin.projects.form', [
            'project' => $project,
            'categories' => Category::query()->ofType('project')->orderBy('name')->get(),
            'technologies' => Technology::query()->orderBy('name')->get(),
        ]);
    }

    private function payload(ProjectRequest $request): array
    {
        $data = $request->safe()->except(['technologies', 'gallery']);
        foreach (['description', 'problem', 'solution', 'outcome'] as $field) {
            $data[$field] = HtmlSanitizer::clean($data[$field] ?? null);
        }
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    private function syncRelations(Project $project, ProjectRequest $request): void
    {
        $project->technologies()->sync($request->input('technologies', []));

        $gallery = collect($request->input('gallery', []))
            ->filter()
            ->values();

        $sync = [];
        foreach ($gallery as $index => $mediaId) {
            $sync[$mediaId] = ['sort_order' => $index];
        }
        $project->gallery()->sync($sync);
    }
}
