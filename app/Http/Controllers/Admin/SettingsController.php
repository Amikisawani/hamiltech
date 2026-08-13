<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\Auditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * @var list<string>
     */
    private array $keys = [
        'company_name', 'slogan', 'logo_path', 'favicon_path',
        'email', 'phone', 'whatsapp', 'address', 'city',
        'hours', 'facebook', 'linkedin', 'github', 'instagram',
        'hero_title', 'hero_text', 'footer_text',
        'seo_title', 'seo_description',
    ];

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::remembered(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:80'],
            'slogan' => ['nullable', 'string', 'max:180'],
            'logo_path' => ['nullable', 'string', 'max:255'],
            'favicon_path' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'hours' => ['nullable', 'string', 'max:120'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'github' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:180'],
            'hero_text' => ['nullable', 'string', 'max:600'],
            'footer_text' => ['nullable', 'string', 'max:400'],
            'seo_title' => ['nullable', 'string', 'max:70'],
            'seo_description' => ['nullable', 'string', 'max:180'],
        ]);

        foreach ($this->keys as $key) {
            SiteSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $data[$key] ?? null, 'group' => $this->groupFor($key)]
            );
        }

        SiteSetting::flushCache();
        Auditor::record('settings.updated');

        return back()->with('success', 'Paramètres enregistrés.');
    }

    private function groupFor(string $key): string
    {
        return match (true) {
            in_array($key, ['email', 'phone', 'whatsapp', 'address', 'city', 'hours'], true) => 'contact',
            in_array($key, ['facebook', 'linkedin', 'github', 'instagram'], true) => 'social',
            str_starts_with($key, 'seo_') => 'seo',
            default => 'general',
        };
    }
}
