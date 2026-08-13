<?php

namespace App\Http\Controllers\Site;

use App\Enums\InquiryStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\QuoteRequest;
use App\Mail\NouvelleCommande;
use App\Models\Commande;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Support\Auditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function show(): View
    {
        return view('site.devis', [
            'services' => Service::query()->published()->orderBy('sort_order')->get(),
            'settings' => SiteSetting::remembered(),
        ]);
    }

    public function store(QuoteRequest $request): RedirectResponse
    {
        $quote = Commande::query()->create([
            ...$request->safe()->except('website'),
            'status' => InquiryStatus::New,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        $to = SiteSetting::value('email', config('mail.from.address'));

        try {
            Mail::to($to)->send(new NouvelleCommande($quote));
        } catch (\Throwable) {
            //
        }

        Auditor::record('quote.created', $quote, ['email' => $quote->email], $request);

        return back()->with('success', 'Votre demande de devis a été enregistrée. Nous vous contactons pour cadrer le projet.');
    }
}
