@extends('layouts.admin')
@section('title', 'Compétences')
@section('heading', 'Compétences / technologies')
@section('content')
<form method="POST" action="{{ route('admin.technologies.store') }}" class="mb-8 grid max-w-3xl gap-3 sm:grid-cols-4">
@csrf
<input class="admin-input" name="name" required placeholder="Nom">
<input class="admin-input" name="category" placeholder="Famille (backend, frontend…)">
<input class="admin-input" type="number" name="sort_order" placeholder="Ordre">
<button class="btn btn-primary" type="submit">Ajouter</button>
</form>
<div class="overflow-x-auto rounded-xl border border-white/10">
<table class="w-full text-left text-sm">
<thead class="bg-white/5 text-white/50"><tr><th class="px-4 py-3">Nom</th><th class="px-4 py-3">Visible</th><th></th></tr></thead>
<tbody>
@foreach ($technologies as $technology)
<tr class="border-t border-white/10">
<td class="px-4 py-3">
<form method="POST" action="{{ route('admin.technologies.update', $technology) }}" class="flex flex-wrap items-center gap-2">
@csrf @method('PUT')
<input class="admin-input" name="name" value="{{ $technology->name }}">
<input class="admin-input w-32" name="category" value="{{ $technology->category }}">
<label class="text-xs"><input type="checkbox" name="is_visible" value="1" @checked($technology->is_visible)> visible</label>
<button class="text-copper" type="submit">OK</button>
</form>
</td>
<td class="px-4 py-3">{{ $technology->is_visible ? 'oui' : 'non' }}</td>
<td class="px-4 py-3">
<form method="POST" action="{{ route('admin.technologies.destroy', $technology) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-copper" type="submit">Supprimer</button></form>
</td>
</tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $technologies->links() }}</div>
@endsection
