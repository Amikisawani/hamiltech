@extends('layouts.public')

@section('title', 'Réalisations — HamilTech')
@section('meta_description', 'Études de cas HamilTech : applications métier, plateformes web et logiciels de gestion conçus pour des organisations réelles.')

@section('content')
<section class="border-b border-line bg-ink py-16 text-paper">
    <div class="wrap">
        <p class="eyebrow text-copper">Portfolio</p>
        <h1 class="font-display mt-4 text-4xl font-extrabold sm:text-5xl">Réalisations</h1>
        <p class="mt-4 max-w-2xl font-serif text-lg text-sand">Chaque projet ci-dessous existe dans un dépôt, une interface ou une documentation publique. Rien n’est inventé.</p>
    </div>
</section>

<section class="py-10">
    <div class="wrap">
        @if ($categories->isNotEmpty())
            <div class="mb-10 flex flex-wrap gap-2" role="navigation" aria-label="Filtrer par catégorie">
                <a href="{{ route('realisations.index') }}" class="rounded-full border px-4 py-2 text-sm {{ $activeCategory ? 'border-line' : 'border-ink bg-ink text-paper' }}">Tous</a>
                @foreach ($categories as $category)
                    <a href="{{ route('realisations.index', ['categorie' => $category->slug]) }}" class="rounded-full border px-4 py-2 text-sm {{ $activeCategory === $category->slug ? 'border-ink bg-ink text-paper' : 'border-line' }}">{{ $category->name }}</a>
                @endforeach
            </div>
        @endif

        <div class="grid gap-12 md:grid-cols-2">
            @forelse ($projects as $project)
                <article>
                    <a href="{{ route('realisations.show', $project->slug) }}" class="group block">
                        <div class="overflow-hidden bg-sand">
                            <img src="{{ $project->cover?->url() ?? asset('images/projects/'.$project->slug.'.svg') }}" alt="{{ $project->name }}" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-[1.02]" width="800" height="500" loading="lazy">
                        </div>
                        <p class="mt-4 text-xs font-semibold uppercase tracking-[0.14em] text-muted">{{ $project->category?->name }} @if($project->year)· {{ $project->year }}@endif</p>
                        <h2 class="font-display mt-1 text-2xl font-bold group-hover:text-copper">{{ $project->name }}</h2>
                        <p class="mt-2 text-muted">{{ $project->excerpt }}</p>
                    </a>
                </article>
            @empty
                <p class="text-muted">Aucune réalisation publiée pour le moment.</p>
            @endforelse
        </div>

        <div class="mt-12">{{ $projects->links() }}</div>
    </div>
</section>
@endsection
