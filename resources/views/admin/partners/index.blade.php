@extends('layouts.admin')
@section('title', 'Partenaires')
@section('heading', 'Partenaires')
@section('content')
<div class="mb-6 flex justify-end"><a class="btn btn-primary" href="{{ route('admin.partners.create') }}">Nouveau partenaire</a></div>
<div class="overflow-x-auto rounded-xl border border-white/10">
<table class="w-full text-left text-sm"><thead class="bg-white/5 text-white/50"><tr><th class="px-4 py-3">Nom</th><th class="px-4 py-3">Statut</th><th></th></tr></thead>
<tbody>@foreach($partners as $partner)<tr class="border-t border-white/10"><td class="px-4 py-3">{{ $partner->name }}</td><td class="px-4 py-3">{{ $partner->status->label() }}</td><td class="px-4 py-3 text-right"><a class="text-copper" href="{{ route('admin.partners.edit', $partner) }}">Modifier</a></td></tr>@endforeach</tbody></table></div>
<div class="mt-4">{{ $partners->links() }}</div>
@endsection
