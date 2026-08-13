@extends('layouts.admin')
@section('title', 'Articles')
@section('heading', 'Articles')
@section('content')
<div class="mb-6 flex justify-end"><a class="btn btn-primary" href="{{ route('admin.articles.create') }}">Nouvel article</a></div>
<div class="overflow-x-auto rounded-xl border border-white/10">
<table class="w-full text-left text-sm">
<thead class="bg-white/5 text-white/50"><tr><th class="px-4 py-3">Titre</th><th class="px-4 py-3">Statut</th><th></th></tr></thead>
<tbody>
@foreach ($articles as $article)
<tr class="border-t border-white/10"><td class="px-4 py-3">{{ $article->title }}</td><td class="px-4 py-3">{{ $article->status->label() }}</td><td class="px-4 py-3 text-right"><a class="text-copper" href="{{ route('admin.articles.edit', $article) }}">Modifier</a></td></tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $articles->links() }}</div>
@endsection
