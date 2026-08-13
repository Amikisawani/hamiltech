<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InquiryStatus;
use App\Http\Controllers\Controller;
use App\Models\MessageContact;
use App\Support\Auditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $messages = MessageContact::query()
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.messages.index', compact('messages'));
    }

    public function show(MessageContact $message): View
    {
        $message->markRead();

        return view('admin.messages.show', compact('message'));
    }

    public function update(Request $request, MessageContact $message): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(InquiryStatus::class)],
        ]);
        $message->update($data);
        Auditor::record('message.updated', $message);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(MessageContact $message): RedirectResponse
    {
        Auditor::record('message.deleted', $message);
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Message supprimé.');
    }
}
