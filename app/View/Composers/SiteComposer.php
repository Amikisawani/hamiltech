<?php

namespace App\View\Composers;

use App\Models\Partner;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\View\View;

class SiteComposer
{
    public function compose(View $view): void
    {
        $settings = [];

        try {
            $settings = SiteSetting::remembered();
        } catch (\Throwable) {
            $settings = [];
        }

        $navServices = collect();
        $navPartners = collect();

        try {
            $navServices = Service::query()->published()->orderBy('sort_order')->limit(8)->get();
            $navPartners = Partner::query()->published()->orderBy('sort_order')->limit(12)->get();
        } catch (\Throwable) {
            // Database may not be migrated yet.
        }

        $view->with([
            'settings' => $settings,
            'navServices' => $navServices,
            'companyName' => $settings['company_name'] ?? 'HamilTech',
            'companyTagline' => $settings['slogan'] ?? 'Solutions numériques concrètes',
        ]);
    }
}
