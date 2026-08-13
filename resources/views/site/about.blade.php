@extends('layouts.public')

@section('title', 'À propos — HamilTech')
@section('meta_description', 'HamilTech est une structure technologique basée à Kinshasa, spécialisée dans les applications métier et les plateformes web.')

@section('content')
<section class="bg-ink py-16 text-paper">
    <div class="wrap">
        <p class="eyebrow text-copper">Studio</p>
        <h1 class="font-display mt-4 max-w-3xl text-4xl font-extrabold sm:text-5xl">Une structure qui construit des logiciels, pas un portfolio personnel.</h1>
    </div>
</section>
<section class="wrap grid gap-12 py-16 lg:grid-cols-12">
    <div class="prose-ht lg:col-span-7">
        <p>HamilTech conçoit des solutions numériques pour des organisations qui ont un métier à faire tourner : pharmacies, entreprises énergétiques, maisons d’événementiel, administrations documentaires.</p>
        <p>Le travail consiste à comprendre le flux réel — stock, vente, protocole, archive, publication — puis à livrer un outil utilisable. Les technologies (Laravel, Next.js, Vue, PostgreSQL) sont des moyens, pas l’argument commercial.</p>
        <p>{{ $projectsCount }} réalisation{{ $projectsCount > 1 ? 's' : '' }} sont actuellement documentées sur ce site, à partir de dépôts et de produits existants.</p>
    </div>
    <aside class="lg:col-span-5">
        <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Compétences affichées</h2>
        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach ($technologies as $tech)
                <li class="rounded-full border border-line px-3 py-1 text-sm">{{ $tech->name }}</li>
            @endforeach
        </ul>
    </aside>
</section>
@endsection
