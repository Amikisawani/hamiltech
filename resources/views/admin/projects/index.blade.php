@extends('layouts.admin')
@section('title', 'Réalisations')
@section('heading', 'Réalisations')
@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <form class="flex gap-2">
        <input class="admin-input" type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher">
        <button class="btn btn-ghost border-white/20" type="submit">Filtrer</button>
    </form>
    <a class="btn btn-primary" href="{{ route('admin.projects.create') }}">Nouvelle réalisation</a>
</div>
<div class="overflow-x-auto rounded-xl border border-white/10">
    <table class="w-full text-left text-sm">
        <thead class="bg-white/5 text-white/50">
            <tr>
                <th class="px-4 py-3">Nom</th>
                <th class="px-4 py-3">Statut</th>
                <th class="px-4 py-3">Ordre</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projects as $project)
                <tr class="border-t border-white/10">
                    <td class="px-4 py-3">{{ $project->name }}</td>
                    <td class="px-4 py-3">{{ $project->status->label() }}@if($project->is_featured) · mis en avant@endif</td>
                    <td class="px-4 py-3">{{ $project->sort_order }}</td>
                    <td class="px-4 py-3 text-right">
                        <a class="text-copper" href="{{ route('admin.projects.edit', $project) }}">Modifier</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $projects->links() }}</div>
@endsection
