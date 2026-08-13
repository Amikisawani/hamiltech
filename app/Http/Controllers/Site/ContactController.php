<?php

namespace App\Http\Controllers\Site;

use App\Enums\InquiryStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\ContactRequest;
use App\Mail\NouveauContact;
use App\Models\MessageContact;
use App\Models\SiteSetting;
use App\Support\Auditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('site.contact', [
            'settings' => SiteSetting::remembered(),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $message = MessageContact::query()->create([
            ...$request->safe()->except('website'),
            'status' => InquiryStatus::New,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        $to = SiteSetting::value('email', config('mail.from.address'));

        try {
            Mail::to($to)->send(new NouveauContact($message));
        } catch (\Throwable) {
            // The inquiry is stored even if mail delivery fails.
        }

        Auditor::record('contact.created', $message, ['email' => $message->email], $request);

        return back()->with('success', 'Votre message a bien été reçu. Nous revenons vers vous rapidement.');
    }
}
