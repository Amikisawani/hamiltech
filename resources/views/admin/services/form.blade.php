@extends('layouts.admin')
@section('title', $service->exists ? 'Modifier service' : 'Nouveau service')
@section('heading', $service->exists ? $service->title : 'Nouveau service')
@section('content')
<form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="grid max-w-3xl gap-4">
@csrf
@if($service->exists) @method('PUT') @endif
<label class="text-sm">Titre<input class="admin-input mt-1" name="title" required value="{{ old('title', $service->title) }}"></label>
<label class="text-sm">Slug<input class="admin-input mt-1" name="slug" value="{{ old('slug', $service->slug) }}"></label>
<label class="text-sm">Résumé<textarea class="admin-input mt-1 min-h-20" name="excerpt">{{ old('excerpt', $service->excerpt) }}</textarea></label>
<label class="text-sm">Description<textarea class="admin-input mt-1 min-h-32" name="description">{{ old('description', $service->description) }}</textarea></label>
<label class="text-sm">Avantages (un par ligne)<textarea class="admin-input mt-1 min-h-24" name="benefits_text">{{ old('benefits_text', implode("\n", $service->benefits ?? [])) }}</textarea></label>
<label class="text-sm">Icône<input class="admin-input mt-1" name="icon" value="{{ old('icon', $service->icon) }}"></label>
<label class="text-sm">Catégorie
<select class="admin-input mt-1" name="category_id"><option value="">—</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $service->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></label>
<label class="text-sm">Statut
<select class="admin-input mt-1" name="status">@foreach(\App\Enums\ContentStatus::cases() as $s)<option value="{{ $s->value }}" @selected(old('status', $service->status?->value)===$s->value)>{{ $s->label() }}</option>@endforeach</select></label>
<label class="text-sm">Ordre<input class="admin-input mt-1" type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}"></label>
@include('admin.partials.media-picker', [
    'name' => 'image_id',
    'label' => 'Image',
    'value' => old('image_id', $service->image_id),
    'url' => $service->image?->url(),
])
<fieldset><legend class="text-sm">Technologies</legend><div class="mt-2 flex flex-wrap gap-3">@foreach($technologies as $tech)<label class="text-sm"><input type="checkbox" name="technologies[]" value="{{ $tech->id }}" @checked(in_array($tech->id, old('technologies', $service->technologies->pluck('id')->all())))> {{ $tech->name }}</label>@endforeach</div></fieldset>
<button class="btn btn-primary" type="submit">Enregistrer</button>
</form>
@if($service->exists)
<form class="mt-8" method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-sm text-copper" type="submit">Supprimer</button></form>
@endif
@endsection
