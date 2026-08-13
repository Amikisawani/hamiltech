<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $sitemap = rtrim(config('app.url'), '/').'/sitemap.xml';

        $body = <<<TXT
User-agent: *
Allow: /
Disallow: /admin
Disallow: /admin/

Sitemap: {$sitemap}

TXT;

        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        $urls = [
            ['loc' => url('/'), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => url('/a-propos'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => url('/services'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => url('/realisations'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => url('/articles'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => url('/contact'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => url('/devis'), 'changefreq' => 'monthly', 'priority' => '0.8'],
        ];

        foreach (Service::query()->published()->get() as $service) {
            $urls[] = ['loc' => url('/services/'.$service->slug), 'changefreq' => 'monthly', 'priority' => '0.7'];
        }

        foreach (Project::query()->published()->get() as $project) {
            $urls[] = ['loc' => url('/realisations/'.$project->slug), 'changefreq' => 'monthly', 'priority' => '0.8'];
        }

        foreach (Article::query()->published()->get() as $article) {
            $urls[] = ['loc' => url('/articles/'.$article->slug), 'changefreq' => 'weekly', 'priority' => '0.6'];
        }

        $xml = view('site.sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
