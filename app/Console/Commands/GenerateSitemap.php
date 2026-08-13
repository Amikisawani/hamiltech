<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Génère le fichier sitemap.xml';

    public function handle(): int
    {
        $sitemap = Sitemap::create()
            ->add(Url::create('/'))
            ->add(Url::create('/a-propos'))
            ->add(Url::create('/services'))
            ->add(Url::create('/realisations'))
            ->add(Url::create('/articles'))
            ->add(Url::create('/contact'))
            ->add(Url::create('/devis'));

        Service::query()->published()->each(fn ($service) => $sitemap->add(Url::create('/services/'.$service->slug)));
        Project::query()->published()->each(fn ($project) => $sitemap->add(Url::create('/realisations/'.$project->slug)));
        Article::query()->published()->each(fn ($article) => $sitemap->add(Url::create('/articles/'.$article->slug)));

        $sitemap->writeToFile(public_path('sitemap.xml'));
        $this->info('Sitemap généré.');

        return self::SUCCESS;
    }
}
