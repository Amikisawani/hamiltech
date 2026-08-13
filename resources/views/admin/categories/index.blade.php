@extends('layouts.admin')
@section('title', 'Catégories')
@section('heading', 'Catégories')
@section('content')
<form method="POST" action="{{ route('admin.categories.store') }}" class="mb-8 grid max-w-3xl gap-3 sm:grid-cols-5">
@csrf
<input class="admin-input sm:col-span-2" name="name" required placeholder="Nom">
<select class="admin-input" name="type">
<option value="project">Réalisations</option>
<option value="article">Articles</option>
<option value="service">Services</option>
</select>
<input class="admin-input" type="number" name="sort_order" placeholder="Ordre">
<button class="btn btn-primary" type="submit">Ajouter</button>
</form>
<div class="overflow-x-auto rounded-xl border border-white/10">
<table class="w-full text-left text-sm">
<thead class="bg-white/5 text-white/50"><tr><th class="px-4 py-3">Nom</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Actions</th></tr></thead>
<tbody>
@foreach ($categories as $category)
<tr class="border-t border-white/10">
<td class="px-4 py-3">
<form method="POST" action="{{ route('admin.categories.update', $category) }}" class="flex gap-2">
@csrf @method('PUT')
<input class="admin-input" name="name" value="{{ $category->name }}">
<input type="hidden" name="type" value="{{ $category->type }}">
<input class="admin-input w-20" type="number" name="sort_order" value="{{ $category->sort_order }}">
<button class="text-copper" type="submit">OK</button>
</form>
</td>
<td class="px-4 py-3">{{ $category->type }}</td>
<td class="px-4 py-3">
<form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-copper" type="submit">Supprimer</button></form>
</td>
</tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection
