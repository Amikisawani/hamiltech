<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->published()
            ->with(['image', 'technologies', 'category'])
            ->orderBy('sort_order')
            ->get();

        return view('site.services.index', compact('services'));
    }

    public function show(string $slug): View
    {
        $service = Service::query()
            ->published()
            ->with(['image', 'technologies', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        $others = Service::query()
            ->published()
            ->where('id', '!=', $service->id)
            ->orderBy('sort_order')
            ->limit(4)
            ->get();

        return view('site.services.show', compact('service', 'others'));
    }
}
