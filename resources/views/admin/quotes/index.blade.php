@extends('layouts.admin')
@section('title', 'Devis')
@section('heading', 'Demandes de devis')
@section('content')
<div class="overflow-x-auto rounded-xl border border-white/10">
<table class="w-full text-left text-sm">
<thead class="bg-white/5 text-white/50"><tr><th class="px-4 py-3">Nom</th><th class="px-4 py-3">Service</th><th class="px-4 py-3">Statut</th><th></th></tr></thead>
<tbody>
@foreach ($quotes as $quote)
<tr class="border-t border-white/10"><td class="px-4 py-3">{{ $quote->nom }}</td><td class="px-4 py-3">{{ $quote->service }}</td><td class="px-4 py-3">{{ $quote->status->label() }}</td><td class="px-4 py-3 text-right"><a class="text-copper" href="{{ route('admin.quotes.show', $quote) }}">Ouvrir</a></td></tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $quotes->links() }}</div>
@endsection
