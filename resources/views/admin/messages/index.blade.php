@extends('layouts.admin')
@section('title', 'Messages')
@section('heading', 'Messages de contact')
@section('content')
<div class="overflow-x-auto rounded-xl border border-white/10">
<table class="w-full text-left text-sm">
<thead class="bg-white/5 text-white/50"><tr><th class="px-4 py-3">Nom</th><th class="px-4 py-3">E-mail</th><th class="px-4 py-3">Statut</th><th></th></tr></thead>
<tbody>
@foreach ($messages as $message)
<tr class="border-t border-white/10"><td class="px-4 py-3">{{ $message->nom }}</td><td class="px-4 py-3">{{ $message->email }}</td><td class="px-4 py-3">{{ $message->status->label() }}</td><td class="px-4 py-3 text-right"><a class="text-copper" href="{{ route('admin.messages.show', $message) }}">Ouvrir</a></td></tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $messages->links() }}</div>
@endsection
