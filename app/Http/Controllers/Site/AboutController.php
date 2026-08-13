<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Service;
use App\Models\Technology;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        return view('site.about', [
            'projectsCount' => Project::query()->published()->count(),
            'services' => Service::query()->published()->orderBy('sort_order')->get(),
            'technologies' => Technology::query()->visible()->orderBy('sort_order')->get(),
            'partners' => Partner::query()->published()->with('logo')->orderBy('sort_order')->get(),
        ]);
    }
}
