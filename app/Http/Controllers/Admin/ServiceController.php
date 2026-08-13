<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Category;
use App\Models\Service;
use App\Models\Technology;
use App\Support\Auditor;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::query()
            ->when($request->string('q')->toString(), fn ($q, $search) => $q->where('title', 'like', '%'.$search.'%'))
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        $service = new Service(['status' => 'published', 'sort_order' => 0]);
        $service->setRelation('technologies', collect());

        return $this->form($service);
    }

    public function store(ServiceRequest $request): RedirectResponse
    {
        $service = Service::query()->create($this->payload($request));
        $service->technologies()->sync($request->input('technologies', []));
        Auditor::record('service.created', $service);

        return redirect()->route('admin.services.edit', $service)->with('success', 'Service créé.');
    }

    public function edit(Service $service): View
    {
        $service->load(['technologies', 'image']);

        return $this->form($service);
    }

    public function update(ServiceRequest $request, Service $service): RedirectResponse
    {
        $service->update($this->payload($request));
        $service->technologies()->sync($request->input('technologies', []));
        Auditor::record('service.updated', $service);

        return back()->with('success', 'Service mis à jour.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        Auditor::record('service.deleted', $service, ['title' => $service->title]);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service supprimé.');
    }

    private function form(Service $service): View
    {
        return view('admin.services.form', [
            'service' => $service,
            'categories' => Category::query()->ofType('service')->orderBy('name')->get(),
            'technologies' => Technology::query()->orderBy('name')->get(),
        ]);
    }

    private function payload(ServiceRequest $request): array
    {
        $data = $request->safe()->except(['technologies', 'benefits_text']);
        $data['description'] = HtmlSanitizer::clean($data['description'] ?? null);
        $data['benefits'] = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('benefits_text')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
