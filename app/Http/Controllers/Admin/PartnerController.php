<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentStatus;
use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Support\Auditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::query()->orderBy('sort_order')->paginate(20);

        return view('admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        return view('admin.partners.form', ['partner' => new Partner(['status' => 'draft'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $partner = Partner::query()->create($this->validated($request));
        Auditor::record('partner.created', $partner);

        return redirect()->route('admin.partners.edit', $partner)->with('success', 'Partenaire créé.');
    }

    public function edit(Partner $partner): View
    {
        $partner->load('logo');

        return view('admin.partners.form', compact('partner'));
    }

    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $partner->update($this->validated($request, $partner));
        Auditor::record('partner.updated', $partner);

        return back()->with('success', 'Partenaire mis à jour.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        Auditor::record('partner.deleted', $partner, ['name' => $partner->name]);
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('success', 'Partenaire supprimé.');
    }

    private function validated(Request $request, ?Partner $partner = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('partners', 'slug')->ignore($partner)],
            'description' => ['nullable', 'string', 'max:2000'],
            'website' => ['nullable', 'url', 'max:255'],
            'category' => ['nullable', 'string', 'max:80'],
            'logo_id' => ['nullable', 'integer', 'exists:media,id'],
            'status' => ['required', Rule::enum(ContentStatus::class)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
