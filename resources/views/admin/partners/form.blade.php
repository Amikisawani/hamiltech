@extends('layouts.admin')
@section('title', $partner->exists ? 'Modifier partenaire' : 'Nouveau partenaire')
@section('heading', $partner->exists ? $partner->name : 'Nouveau partenaire')
@section('content')
<form method="POST" action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}" class="grid max-w-xl gap-4">
@csrf @if($partner->exists) @method('PUT') @endif
<label class="text-sm">Nom<input class="admin-input mt-1" name="name" required value="{{ old('name', $partner->name) }}"></label>
<label class="text-sm">Slug<input class="admin-input mt-1" name="slug" value="{{ old('slug', $partner->slug) }}"></label>
<label class="text-sm">Description<textarea class="admin-input mt-1 min-h-24" name="description">{{ old('description', $partner->description) }}</textarea></label>
<label class="text-sm">Site web<input class="admin-input mt-1" type="url" name="website" value="{{ old('website', $partner->website) }}"></label>
<label class="text-sm">Catégorie<input class="admin-input mt-1" name="category" value="{{ old('category', $partner->category) }}"></label>
@include('admin.partials.media-picker', [
    'name' => 'logo_id',
    'label' => 'Logo',
    'value' => old('logo_id', $partner->logo_id),
    'url' => $partner->logo?->url(),
])
<label class="text-sm">Statut<select class="admin-input mt-1" name="status">@foreach(\App\Enums\ContentStatus::cases() as $s)<option value="{{ $s->value }}" @selected(old('status', $partner->status?->value)===$s->value)>{{ $s->label() }}</option>@endforeach</select></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $partner->is_featured))> Mis en avant</label>
<label class="text-sm">Ordre<input class="admin-input mt-1" type="number" name="sort_order" value="{{ old('sort_order', $partner->sort_order) }}"></label>
<button class="btn btn-primary" type="submit">Enregistrer</button>
</form>
@if($partner->exists)
<form class="mt-8" method="POST" action="{{ route('admin.partners.destroy', $partner) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-sm text-copper" type="submit">Supprimer</button></form>
@endif
@endsection
