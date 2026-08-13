@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Modifier témoignage' : 'Nouveau témoignage')
@section('heading', 'Témoignage')
@section('content')
<form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="grid max-w-xl gap-4">
@csrf @if($testimonial->exists) @method('PUT') @endif
<label class="text-sm">Nom<input class="admin-input mt-1" name="name" required value="{{ old('name', $testimonial->name) }}"></label>
<label class="text-sm">Fonction<input class="admin-input mt-1" name="role" value="{{ old('role', $testimonial->role) }}"></label>
<label class="text-sm">Entreprise<input class="admin-input mt-1" name="company" value="{{ old('company', $testimonial->company) }}"></label>
<label class="text-sm">Contenu<textarea class="admin-input mt-1 min-h-28" name="content" required>{{ old('content', $testimonial->content) }}</textarea></label>
<label class="text-sm">Note (1-5)<input class="admin-input mt-1" type="number" min="1" max="5" name="rating" value="{{ old('rating', $testimonial->rating) }}"></label>
@include('admin.partials.media-picker', [
    'name' => 'photo_id',
    'label' => 'Photo',
    'value' => old('photo_id', $testimonial->photo_id),
    'url' => $testimonial->photo?->url(),
])
<label class="text-sm">Projet associé<select class="admin-input mt-1" name="project_id"><option value="">—</option>@foreach($projects as $p)<option value="{{ $p->id }}" @selected(old('project_id', $testimonial->project_id)==$p->id)>{{ $p->name }}</option>@endforeach</select></label>
<label class="text-sm">Statut<select class="admin-input mt-1" name="status">@foreach(\App\Enums\ContentStatus::cases() as $s)<option value="{{ $s->value }}" @selected(old('status', $testimonial->status?->value)===$s->value)>{{ $s->label() }}</option>@endforeach</select></label>
<label class="text-sm">Ordre<input class="admin-input mt-1" type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order) }}"></label>
<button class="btn btn-primary" type="submit">Enregistrer</button>
</form>
@if($testimonial->exists)
<form class="mt-8" method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Supprimer ?')">@csrf @method('DELETE')<button class="text-sm text-copper" type="submit">Supprimer</button></form>
@endif
@endsection
