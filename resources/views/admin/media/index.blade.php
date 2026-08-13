@extends('layouts.admin')
@section('title', 'Médias')
@section('heading', 'Médias')
@section('content')
<form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mb-8 max-w-lg space-y-3 rounded-xl border border-white/10 p-4">
@csrf
<label class="text-sm">Fichier image (JPEG, PNG, WebP, GIF — 5 Mo max)
<input class="admin-input mt-1" type="file" name="file" required accept="image/jpeg,image/png,image/webp,image/gif"></label>
<label class="text-sm">Texte alternatif<input class="admin-input mt-1" name="alt"></label>
<button class="btn btn-primary" type="submit">Importer</button>
</form>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
@foreach ($media as $item)
<figure class="rounded-xl border border-white/10 p-3">
<img src="{{ $item->url() }}" alt="{{ $item->alt }}" class="aspect-video w-full object-cover">
<figcaption class="mt-2 text-xs text-white/60">#{{ $item->id }} · {{ $item->original_name }}</figcaption>
<form method="POST" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Supprimer ce fichier ?')">@csrf @method('DELETE')
<button class="mt-2 text-xs text-copper" type="submit">Supprimer</button>
</form>
</figure>
@endforeach
</div>
<div class="mt-4">{{ $media->links() }}</div>
@endsection
