@extends('layouts.admin')
@section('title', $article->exists ? 'Modifier article' : 'Nouvel article')
@section('heading', $article->exists ? $article->title : 'Nouvel article')
@section('content')
<form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" class="grid max-w-3xl gap-4">
@csrf
@if($article->exists) @method('PUT') @endif
<label class="text-sm">Titre<input class="admin-input mt-1" name="title" required value="{{ old('title', $article->title) }}"></label>
<label class="text-sm">Slug<input class="admin-input mt-1" name="slug" value="{{ old('slug', $article->slug) }}"></label>
<label class="text-sm">Résumé<textarea class="admin-input mt-1 min-h-20" name="excerpt">{{ old('excerpt', $article->excerpt) }}</textarea></label>
@include('admin.partials.rich-editor', [
    'label' => 'Contenu',
    'name' => 'content',
    'value' => old('content', $article->content),
])
<div class="grid gap-4 sm:grid-cols-2">
<label class="text-sm">Auteur<input class="admin-input mt-1" name="author" value="{{ old('author', $article->author) }}"></label>
<label class="text-sm">Temps de lecture<input class="admin-input mt-1" type="number" name="reading_time" value="{{ old('reading_time', $article->reading_time) }}"></label>
</div>
<label class="text-sm">Catégorie<select class="admin-input mt-1" name="category_id"><option value="">—</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $article->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></label>
<label class="text-sm">Tags (séparés par des virgules)<input class="admin-input mt-1" name="tags_text" value="{{ old('tags_text', $article->tags?->pluck('name')->implode(', ')) }}"></label>
<label class="text-sm">Statut<select class="admin-input mt-1" name="status">@foreach(\App\Enums\ContentStatus::cases() as $s)<option value="{{ $s->value }}" @selected(old('status', $article->status?->value)===$s->value)>{{ $s->label() }}</option>@endforeach</select></label>
<label class="text-sm">Date de publication<input class="admin-input mt-1" type="datetime-local" name="published_at" value="{{ old('published_at', optional($article->published_at)?->format('Y-m-d\TH:i')) }}"></label>
@include('admin.partials.media-picker', [
    'name' => 'cover_id',
    'label' => 'Image de couverture',
    'value' => old('cover_id', $article->cover_id),
    'url' => $article->cover?->url(),
])
<label class="text-sm">SEO title<input class="admin-input mt-1" name="seo_title" value="{{ old('seo_title', $article->seo_title) }}"></label>
<label class="text-sm">SEO description<input class="admin-input mt-1" name="seo_description" value="{{ old('seo_description', $article->seo_description) }}"></label>
<label class="text-sm">Canonical<input class="admin-input mt-1" name="canonical_url" value="{{ old('canonical_url', $article->canonical_url) }}"></label>
<label class="text-sm">Image Open Graph (URL)<input class="admin-input mt-1" name="og_image" value="{{ old('og_image', $article->og_image) }}"></label>
<div class="flex flex-wrap gap-3">
<button class="btn btn-primary" type="submit">Enregistrer</button>
@if($article->exists && $article->slug)
<a class="btn btn-ghost border-white/20" href="{{ route('articles.show', $article->slug) }}" target="_blank">Aperçu</a>
@endif
</div>
</form>
@if($article->exists)
<form class="mt-8" method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-sm text-copper" type="submit">Supprimer</button></form>
@endif
@endsection
