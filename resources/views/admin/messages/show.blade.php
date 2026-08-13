@extends('layouts.admin')
@section('title', 'Message')
@section('heading', 'Message')
@section('content')
<article class="max-w-2xl space-y-2 text-sm">
<p><strong>{{ $message->nom }}</strong> · {{ $message->email }}</p>
@if($message->telephone)<p>{{ $message->telephone }}</p>@endif
@if($message->entreprise)<p>{{ $message->entreprise }}</p>@endif
<p class="whitespace-pre-wrap rounded-xl border border-white/10 p-4">{{ $message->message }}</p>
<p class="text-white/40">{{ $message->created_at }} · {{ $message->ip_address }}</p>
</article>
<form method="POST" action="{{ route('admin.messages.update', $message) }}" class="mt-6 flex max-w-sm gap-2">
@csrf @method('PUT')
<select class="admin-input" name="status">@foreach(\App\Enums\InquiryStatus::cases() as $s)<option value="{{ $s->value }}" @selected($message->status===$s)>{{ $s->label() }}</option>@endforeach</select>
<button class="btn btn-primary" type="submit">Mettre à jour</button>
</form>
<form class="mt-6" method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-sm text-copper" type="submit">Supprimer</button></form>
@endsection
