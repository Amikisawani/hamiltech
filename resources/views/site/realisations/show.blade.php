@extends('layouts.public')

@section('title', ($project->seo_title ?: $project->name).' — HamilTech')
@section('meta_description', $project->seo_description ?: $project->excerpt)
@section('canonical', url('/realisations/'.$project->slug))
@section('og_type', 'article')
@section('og_image', $project->cover?->url() ?? asset('images/projects/'.$project->slug.'.svg'))

@if ($project->status !== \App\Enums\ContentStatus::Published)
    @section('robots', 'noindex, nofollow')
@endif

@section('content')
@if ($project->status !== \App\Enums\ContentStatus::Published)
    <div class="bg-copper px-4 py-2 text-center text-sm text-white">Aperçu — cette réalisation n’est pas publiée.</div>
@endif
<article>
    <header class="bg-ink text-paper">
        <div class="wrap py-16 lg:py-20">
            <p class="eyebrow text-copper">
                <a href="{{ route('realisations.index') }}" class="hover:text-white">Réalisations</a>
                @if ($project->category) · {{ $project->category->name }} @endif
            </p>
            <h1 class="font-display mt-5 max-w-4xl text-4xl font-extrabold leading-[1.05] sm:text-5xl">{{ $project->name }}</h1>
            <p class="mt-6 max-w-2xl font-serif text-xl text-sand">{{ $project->excerpt }}</p>
            <dl class="mt-10 grid gap-6 text-sm sm:grid-cols-3">
                @if ($project->client)
                    <div>
                        <dt class="uppercase tracking-[0.14em] text-copper">Organisation</dt>
                        <dd class="mt-1 text-paper">{{ $project->client }}</dd>
                    </div>
                @endif
                @if ($project->year)
                    <div>
                        <dt class="uppercase tracking-[0.14em] text-copper">Année</dt>
                        <dd class="mt-1 text-paper">{{ $project->year }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="uppercase tracking-[0.14em] text-copper">Rôle</dt>
                    <dd class="mt-1 text-paper">Conception et développement</dd>
                </div>
            </dl>
        </div>
        <div class="wrap pb-12">
            <img src="{{ $project->cover?->url() ?? asset('images/projects/'.$project->slug.'.svg') }}" alt="{{ $project->name }}" class="w-full rounded-sm object-cover" width="1200" height="680">
        </div>
    </header>

    <div class="wrap grid gap-12 py-16 lg:grid-cols-12">
        <aside class="lg:col-span-4">
            <div class="lg:sticky lg:top-24">
                <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Stack</h2>
                <ul class="mt-3 flex flex-wrap gap-2">
                    @foreach ($project->technologies as $tech)
                        <li class="rounded-full border border-line px-3 py-1 text-sm">{{ $tech->name }}</li>
                    @endforeach
                </ul>
                <div class="mt-8 space-y-2 text-sm">
                    @if ($project->url)
                        <a class="block font-semibold text-copper-dark underline" href="{{ $project->url }}" rel="noopener noreferrer" target="_blank">Voir le projet</a>
                    @endif
                    @if ($project->github_url)
                        <a class="block font-semibold text-copper-dark underline" href="{{ $project->github_url }}" rel="noopener noreferrer" target="_blank">Code source</a>
                    @endif
                </div>
            </div>
        </aside>

        <div class="space-y-14 lg:col-span-8">
            @if ($project->description)
                <section>
                    <h2 class="font-display text-2xl font-bold">Le projet</h2>
                    <div class="prose-ht mt-4">{!! nl2br(e($project->description)) !!}</div>
                </section>
            @endif
            @if ($project->problem)
                <section>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-copper">01 — Problématique</p>
                    <h2 class="font-display mt-2 text-2xl font-bold">Le besoin</h2>
                    <div class="prose-ht mt-4">{!! nl2br(e($project->problem)) !!}</div>
                </section>
            @endif
            @if ($project->solution)
                <section>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-copper">02 — Approche</p>
                    <h2 class="font-display mt-2 text-2xl font-bold">La solution</h2>
                    <div class="prose-ht mt-4">{!! nl2br(e($project->solution)) !!}</div>
                </section>
            @endif
            @if ($project->outcome)
                <section>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-copper">03 — Valeur</p>
                    <h2 class="font-display mt-2 text-2xl font-bold">Ce que cela change</h2>
                    <div class="prose-ht mt-4">{!! nl2br(e($project->outcome)) !!}</div>
                </section>
            @endif

            @if ($project->gallery->isNotEmpty())
                <section>
                    <h2 class="font-display text-2xl font-bold">Galerie</h2>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        @foreach ($project->gallery as $image)
                            <img src="{{ $image->url() }}" alt="{{ $image->alt ?: $project->name }}" class="w-full rounded-sm object-cover" loading="lazy">
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($project->testimonials->isNotEmpty())
                <section>
                    @foreach ($project->testimonials as $item)
                        <blockquote class="border-l-2 border-copper pl-5">
                            <p class="font-serif text-lg">“{{ $item->content }}”</p>
                            <footer class="mt-3 text-sm text-muted">{{ $item->name }}@if($item->role), {{ $item->role }}@endif</footer>
                        </blockquote>
                    @endforeach
                </section>
            @endif
        </div>
    </div>
</article>

@if ($related->isNotEmpty())
<section class="border-t border-line py-16">
    <div class="wrap">
        <h2 class="font-display text-2xl font-bold">Autres réalisations</h2>
        <div class="mt-8 grid gap-8 md:grid-cols-3">
            @foreach ($related as $item)
                <a href="{{ route('realisations.show', $item->slug) }}">
                    <img src="{{ $item->cover?->url() ?? asset('images/projects/'.$item->slug.'.svg') }}" alt="" class="aspect-[16/10] w-full object-cover" loading="lazy">
                    <p class="mt-3 font-display text-lg font-bold">{{ $item->name }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="bg-ink py-14 text-paper">
    <div class="wrap flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
        <h2 class="font-display text-2xl font-bold">Un projet similaire en tête ?</h2>
        <a class="btn btn-primary" href="{{ route('devis') }}">Parler à HamilTech</a>
    </div>
</section>
@endsection

@push('jsonld')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'CreativeWork',
    'name' => $project->name,
    'description' => $project->excerpt,
    'url' => url('/realisations/'.$project->slug),
    'dateCreated' => $project->year ? $project->year.'-01-01' : null,
    'creator' => ['@type' => 'Organization', 'name' => 'HamilTech'],
], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush
