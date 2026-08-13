<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Technology;
use App\Support\Auditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TechnologyController extends Controller
{
    public function index(): View
    {
        $technologies = Technology::query()->orderBy('sort_order')->orderBy('name')->paginate(40);

        return view('admin.technologies.index', compact('technologies'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:80', 'unique:technologies,slug'],
            'category' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['is_visible'] = $request->boolean('is_visible', true);
        $tech = Technology::query()->create($data);
        Auditor::record('technology.created', $tech);

        return back()->with('success', 'Compétence ajoutée.');
    }

    public function update(Request $request, Technology $technology): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:80', Rule::unique('technologies', 'slug')->ignore($technology)],
            'category' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['is_visible'] = $request->boolean('is_visible');
        $technology->update($data);
        Auditor::record('technology.updated', $technology);

        return back()->with('success', 'Compétence mise à jour.');
    }

    public function destroy(Technology $technology): RedirectResponse
    {
        Auditor::record('technology.deleted', $technology, ['name' => $technology->name]);
        $technology->delete();

        return back()->with('success', 'Compétence supprimée.');
    }
}
