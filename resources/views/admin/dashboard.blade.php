@extends('layouts.admin')
@section('title', 'Tableau de bord')
@section('heading', 'Tableau de bord')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([
        ['Réalisations', $stats['projects'], $stats['projects_published'].' publiées'],
        ['Articles', $stats['articles'], $stats['articles_published'].' publiés'],
        ['Messages', $stats['messages'], $stats['messages_new'].' nouveaux'],
        ['Devis', $stats['quotes'], $stats['quotes_new'].' nouveaux'],
        ['Témoignages', $stats['testimonials'], ''],
        ['Partenaires', $stats['partners'], ''],
        ['Services', $stats['services'], ''],
    ] as $card)
        <article class="rounded-xl border border-white/10 bg-[#1a2128] p-5">
            <p class="text-xs uppercase tracking-wider text-white/40">{{ $card[0] }}</p>
            <p class="mt-2 font-display text-3xl font-bold">{{ $card[1] }}</p>
            @if ($card[2])<p class="mt-1 text-sm text-white/50">{{ $card[2] }}</p>@endif
        </article>
    @endforeach
</div>

<div class="mt-8 grid gap-8 lg:grid-cols-2">
    <section>
        <h2 class="mb-3 font-semibold">Dernières réalisations</h2>
        <ul class="divide-y divide-white/10 rounded-xl border border-white/10">
            @forelse ($latestProjects as $item)
                <li class="flex justify-between px-4 py-3 text-sm">
                    <a class="hover:text-copper" href="{{ route('admin.projects.edit', $item) }}">{{ $item->name }}</a>
                    <span class="text-white/40">{{ $item->status->label() }}</span>
                </li>
            @empty
                <li class="px-4 py-3 text-sm text-white/40">Aucune</li>
            @endforelse
        </ul>
    </section>
    <section>
        <h2 class="mb-3 font-semibold">Derniers messages</h2>
        <ul class="divide-y divide-white/10 rounded-xl border border-white/10">
            @forelse ($latestMessages as $item)
                <li class="px-4 py-3 text-sm">
                    <a class="hover:text-copper" href="{{ route('admin.messages.show', $item) }}">{{ $item->nom }} — {{ Str::limit($item->message, 60) }}</a>
                </li>
            @empty
                <li class="px-4 py-3 text-sm text-white/40">Aucun</li>
            @endforelse
        </ul>
    </section>
    <section class="lg:col-span-2">
        <h2 class="mb-3 font-semibold">Activité récente</h2>
        <ul class="divide-y divide-white/10 rounded-xl border border-white/10">
            @forelse ($recentActivity as $log)
                <li class="flex justify-between px-4 py-3 text-sm">
                    <span>{{ $log->action }}</span>
                    <span class="text-white/40">{{ $log->created_at?->diffForHumans() }}</span>
                </li>
            @empty
                <li class="px-4 py-3 text-sm text-white/40">Pas encore d’activité</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
