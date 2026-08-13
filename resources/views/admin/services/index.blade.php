@extends('layouts.admin')
@section('title', 'Services')
@section('heading', 'Services')
@section('content')
<div class="mb-6 flex justify-end"><a class="btn btn-primary" href="{{ route('admin.services.create') }}">Nouveau service</a></div>
<div class="overflow-x-auto rounded-xl border border-white/10">
<table class="w-full text-left text-sm">
<thead class="bg-white/5 text-white/50"><tr><th class="px-4 py-3">Titre</th><th class="px-4 py-3">Statut</th><th></th></tr></thead>
<tbody>
@foreach ($services as $service)
<tr class="border-t border-white/10"><td class="px-4 py-3">{{ $service->title }}</td><td class="px-4 py-3">{{ $service->status->label() }}</td><td class="px-4 py-3 text-right"><a class="text-copper" href="{{ route('admin.services.edit', $service) }}">Modifier</a></td></tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $services->links() }}</div>
@endsection
