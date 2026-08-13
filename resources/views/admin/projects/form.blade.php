@extends('layouts.admin')
@section('title', $project->exists ? 'Modifier '.$project->name : 'Nouvelle réalisation')
@section('heading', $project->exists ? $project->name : 'Nouvelle réalisation')
@section('content')
<form method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="grid max-w-4xl gap-4">
    @csrf
    @if ($project->exists) @method('PUT') @endif
    <div>
        <label class="mb-1 block text-sm" for="name">Nom</label>
        <input class="admin-input" id="name" name="name" required value="{{ old('name', $project->name) }}">
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm" for="slug">Slug</label>
            <input class="admin-input" id="slug" name="slug" value="{{ old('slug', $project->slug) }}">
        </div>
        <div>
            <label class="mb-1 block text-sm" for="client">Client / organisation</label>
            <input class="admin-input" id="client" name="client" value="{{ old('client', $project->client) }}">
        </div>
    </div>
    <div class="grid gap-4 sm:grid-cols-3">
        <div>
            <label class="mb-1 block text-sm" for="year">Année</label>
            <input class="admin-input" id="year" type="number" name="year" value="{{ old('year', $project->year) }}">
        </div>
        <div>
            <label class="mb-1 block text-sm" for="status">Statut</label>
            <select class="admin-input" id="status" name="status">
                @foreach (\App\Enums\ContentStatus::cases() as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $project->status?->value) === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-sm" for="sort_order">Ordre</label>
            <input class="admin-input" id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}">
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))> Mettre en avant</label>
    <div>
        <label class="mb-1 block text-sm" for="excerpt">Résumé</label>
        <textarea class="admin-input min-h-20" id="excerpt" name="excerpt">{{ old('excerpt', $project->excerpt) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm" for="description">Description</label>
        <textarea class="admin-input min-h-28" id="description" name="description">{{ old('description', $project->description) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm" for="problem">Problématique</label>
        <textarea class="admin-input min-h-28" id="problem" name="problem">{{ old('problem', $project->problem) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm" for="solution">Solution</label>
        <textarea class="admin-input min-h-28" id="solution" name="solution">{{ old('solution', $project->solution) }}</textarea>
    </div>
    <div>
        <label class="mb-1 block text-sm" for="outcome">Résultats / valeur</label>
        <textarea class="admin-input min-h-28" id="outcome" name="outcome">{{ old('outcome', $project->outcome) }}</textarea>
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm" for="url">URL du projet</label>
            <input class="admin-input" id="url" type="url" name="url" value="{{ old('url', $project->url) }}">
        </div>
        <div>
            <label class="mb-1 block text-sm" for="github_url">GitHub</label>
            <input class="admin-input" id="github_url" type="url" name="github_url" value="{{ old('github_url', $project->github_url) }}">
        </div>
    </div>
    <div>
        <label class="mb-1 block text-sm" for="category_id">Catégorie</label>
        <select class="admin-input" id="category_id" name="category_id">
            <option value="">—</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $project->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <fieldset>
        <legend class="mb-2 text-sm">Technologies</legend>
        <div class="flex flex-wrap gap-3">
            @foreach ($technologies as $tech)
                <label class="text-sm"><input type="checkbox" name="technologies[]" value="{{ $tech->id }}" @checked(in_array($tech->id, old('technologies', $project->technologies->pluck('id')->all())))> {{ $tech->name }}</label>
            @endforeach
        </div>
    </fieldset>
    @include('admin.partials.media-picker', [
        'name' => 'cover_id',
        'label' => 'Image de couverture',
        'value' => old('cover_id', $project->cover_id),
        'url' => $project->cover?->url(),
    ])
    @include('admin.partials.media-gallery', [
        'label' => 'Galerie',
        'items' => $project->gallery->map(fn ($media) => [
            'id' => $media->id,
            'url' => $media->url(),
            'name' => $media->original_name,
        ])->values()->all(),
    ])
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm" for="seo_title">SEO title</label>
            <input class="admin-input" id="seo_title" name="seo_title" maxlength="70" value="{{ old('seo_title', $project->seo_title) }}">
        </div>
        <div>
            <label class="mb-1 block text-sm" for="seo_description">SEO description</label>
            <input class="admin-input" id="seo_description" name="seo_description" maxlength="180" value="{{ old('seo_description', $project->seo_description) }}">
        </div>
    </div>
    <div class="flex gap-3">
        <button class="btn btn-primary" type="submit">Enregistrer</button>
        @if ($project->exists && $project->slug)
            <a class="btn btn-ghost border-white/20" href="{{ route('realisations.show', $project->slug) }}" target="_blank">Aperçu</a>
        @endif
    </div>
</form>
@if ($project->exists)
    <form class="mt-10" method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Supprimer cette réalisation ?')">
        @csrf
        @method('DELETE')
        <button class="text-sm text-copper" type="submit">Supprimer</button>
    </form>
@endif
@endsection
