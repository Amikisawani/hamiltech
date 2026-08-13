@extends('layouts.admin')
@section('title', 'Témoignages')
@section('heading', 'Témoignages')
@section('content')
<div class="mb-6 flex justify-end"><a class="btn btn-primary" href="{{ route('admin.testimonials.create') }}">Nouveau témoignage</a></div>
<p class="mb-4 text-sm text-white/50">Ne publiez que des témoignages réels. La page d’accueil n’affiche cette section que s’il existe des témoignages publiés.</p>
<div class="overflow-x-auto rounded-xl border border-white/10">
<table class="w-full text-left text-sm"><thead class="bg-white/5 text-white/50"><tr><th class="px-4 py-3">Nom</th><th class="px-4 py-3">Statut</th><th></th></tr></thead>
<tbody>@foreach($testimonials as $item)<tr class="border-t border-white/10"><td class="px-4 py-3">{{ $item->name }}</td><td class="px-4 py-3">{{ $item->status->label() }}</td><td class="px-4 py-3 text-right"><a class="text-copper" href="{{ route('admin.testimonials.edit', $item) }}">Modifier</a></td></tr>@endforeach</tbody></table></div>
<div class="mt-4">{{ $testimonials->links() }}</div>
@endsection
