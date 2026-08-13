@extends('layouts.admin')
@section('title', 'Devis')
@section('heading', 'Demande de devis')
@section('content')
<article class="max-w-2xl space-y-2 text-sm">
<p><strong>{{ $quote->nom }}</strong> · {{ $quote->email }} · {{ $quote->telephone }}</p>
@if($quote->entreprise)<p>{{ $quote->entreprise }}</p>@endif
<p>Service : {{ $quote->service }} @if($quote->project_type)/ {{ $quote->project_type }}@endif</p>
@if($quote->budget)<p>Budget : {{ $quote->budget }}</p>@endif
<p class="whitespace-pre-wrap rounded-xl border border-white/10 p-4">{{ $quote->message }}</p>
</article>
<form method="POST" action="{{ route('admin.quotes.update', $quote) }}" class="mt-6 flex max-w-sm gap-2">
@csrf @method('PUT')
<select class="admin-input" name="status">@foreach(\App\Enums\InquiryStatus::cases() as $s)<option value="{{ $s->value }}" @selected($quote->status===$s)>{{ $s->label() }}</option>@endforeach</select>
<button class="btn btn-primary" type="submit">Mettre à jour</button>
</form>
<form class="mt-6" method="POST" action="{{ route('admin.quotes.destroy', $quote) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-sm text-copper" type="submit">Supprimer</button></form>
@endsection
