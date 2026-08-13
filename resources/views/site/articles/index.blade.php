@extends('layouts.public')

@section('title', 'Insights — HamilTech')
@section('meta_description', 'Notes techniques et retours d’expérience de HamilTech sur le développement d’applications métier et de plateformes web.')

@section('content')
<section class="bg-ink py-16 text-paper">
    <div class="wrap">
        <p class="eyebrow text-copper">Editorial</p>
        <h1 class="font-display mt-4 text-4xl font-extrabold">Insights</h1>
        <p class="mt-3 max-w-xl font-serif text-sand">Des textes utiles : architecture, produit, exécution. Pas de remplissage SEO.</p>
    </div>
</section>
<section class="wrap py-12">
    <form class="mb-10 flex flex-wrap gap-3" method="get">
        <label class="sr-only" for="q">Recherche</label>
        <input id="q" class="field max-w-sm" type="search" name="q" value="{{ $search }}" placeholder="Rechercher">
        <button class="btn btn-ghost" type="submit">Filtrer</button>
    </form>
    <div class="grid gap-10 md:grid-cols-2">
        @forelse ($articles as $article)
            <article>
                <a href="{{ route('articles.show', $article->slug) }}">
                    <p class="text-xs uppercase tracking-[0.14em] text-muted">{{ optional($article->published_at)->translatedFormat('d M Y') }} · {{ $article->reading_time }} min</p>
                    <h2 class="font-display mt-2 text-2xl font-bold">{{ $article->title }}</h2>
                    <p class="mt-2 text-muted">{{ $article->excerpt }}</p>
                </a>
            </article>
        @empty
            <p class="text-muted">Aucun article publié pour le moment. Les contenus se gèrent depuis l’administration.</p>
        @endforelse
    </div>
    <div class="mt-10">{{ $articles->links() }}</div>
</section>
@endsection
