<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InquiryStatus;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\Commande;
use App\Models\MessageContact;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'projects' => Project::query()->count(),
                'projects_published' => Project::query()->published()->count(),
                'articles' => Article::query()->count(),
                'articles_published' => Article::query()->published()->count(),
                'testimonials' => Testimonial::query()->count(),
                'partners' => Partner::query()->count(),
                'services' => Service::query()->count(),
                'messages' => MessageContact::query()->count(),
                'messages_new' => MessageContact::query()->where('status', InquiryStatus::New)->count(),
                'quotes' => Commande::query()->count(),
                'quotes_new' => Commande::query()->where('status', InquiryStatus::New)->count(),
            ],
            'latestProjects' => Project::query()->latest()->limit(5)->get(),
            'latestArticles' => Article::query()->latest()->limit(5)->get(),
            'latestMessages' => MessageContact::query()->latest()->limit(5)->get(),
            'latestQuotes' => Commande::query()->latest()->limit(5)->get(),
            'recentActivity' => ActivityLog::query()->with('user')->latest()->limit(8)->get(),
        ]);
    }
}
