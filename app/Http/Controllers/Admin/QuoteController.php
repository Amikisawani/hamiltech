<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InquiryStatus;
use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Support\Auditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuoteController extends Controller
{
    public function index(Request $request): View
    {
        $quotes = Commande::query()
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.quotes.index', compact('quotes'));
    }

    public function show(Commande $quote): View
    {
        $quote->markRead();

        return view('admin.quotes.show', ['quote' => $quote]);
    }

    public function update(Request $request, Commande $quote): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(InquiryStatus::class)],
        ]);
        $quote->update($data);
        Auditor::record('quote.updated', $quote);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Commande $quote): RedirectResponse
    {
        Auditor::record('quote.deleted', $quote);
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('success', 'Demande supprimée.');
    }
}
