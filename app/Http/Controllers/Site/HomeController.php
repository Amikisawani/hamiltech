<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Technology;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('site.home', [
            'featuredProjects' => Project::query()
                ->published()
                ->with(['cover', 'category', 'technologies'])
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->limit(6)
                ->get(),
            'services' => Service::query()
                ->published()
                ->with('image')
                ->orderBy('sort_order')
                ->limit(6)
                ->get(),
            'partners' => Partner::query()
                ->published()
                ->with('logo')
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->get(),
            'testimonials' => Testimonial::query()
                ->published()
                ->with(['photo', 'project'])
                ->orderBy('sort_order')
                ->limit(6)
                ->get(),
            'articles' => Article::query()
                ->published()
                ->with('cover')
                ->latest('published_at')
                ->limit(3)
                ->get(),
            'technologies' => Technology::query()
                ->visible()
                ->orderBy('sort_order')
                ->get(),
            'settings' => SiteSetting::remembered(),
        ]);
    }
}
