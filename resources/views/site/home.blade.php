@extends('layouts.public')

@section('title', ($settings['seo_title'] ?? null) ?: 'HamilTech — De l’idée métier à la solution numérique')
@section('meta_description', $settings['seo_description'] ?? 'HamilTech conçoit des applications métier, des logiciels de gestion et des plateformes web pour les organisations qui ont besoin d’outils concrets.')

@section('content')
<section class="relative overflow-hidden bg-ink text-paper">
    <div class="pointer-events-none absolute inset-0 opacity-40" aria-hidden="true">
        <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-copper/20 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-pine/30 blur-3xl"></div>
    </div>
    <div class="wrap-wide relative grid items-end gap-12 py-20 lg:grid-cols-12 lg:py-28">
        <div class="lg:col-span-7">
            <p class="eyebrow text-copper">Studio technologique · Kinshasa</p>
            <h1 class="font-display mt-6 max-w-3xl text-4xl font-extrabold leading-[1.05] sm:text-5xl lg:text-6xl">
                {{ $settings['hero_title'] ?? 'Nous transformons les besoins métiers en logiciels qui tiennent la route.' }}
            </h1>
            <p class="mt-6 max-w-xl font-serif text-lg leading-relaxed text-sand">
                {{ $settings['hero_text'] ?? 'HamilTech conçoit des applications de gestion, des plateformes web et des interfaces claires — de l’architecture jusqu’à la mise en production.' }}
            </p>
            <div class="mt-10 flex flex-wrap gap-3">
                <a class="btn btn-primary" href="{{ route('devis') }}">Démarrer un projet</a>
                <a class="btn btn-ghost border-sand text-paper" href="{{ route('realisations.index') }}">Voir les réalisations</a>
            </div>
        </div>
        <aside class="border-t border-white/10 pt-8 lg:col-span-5 lg:border-l lg:border-t-0 lg:pl-10 lg:pt-0">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-copper">En production réelle</p>
            <ul class="mt-5 space-y-4">
                @forelse ($featuredProjects->take(3) as $item)
                    <li class="border-b border-white/10 pb-4 last:border-0">
                        <a class="group block" href="{{ route('realisations.show', $item->slug) }}">
                            <p class="font-display text-xl font-bold group-hover:text-copper">{{ $item->name }}</p>
                            <p class="mt-1 text-sm text-sand">{{ $item->excerpt }}</p>
                        </a>
                    </li>
                @empty
                    <li class="text-sm text-sand">Des études de cas seront publiées ici.</li>
                @endforelse
            </ul>
            <p class="mt-6 text-sm text-sand/80">{{ $featuredProjects->count() }} projet{{ $featuredProjects->count() > 1 ? 's' : '' }} mis en avant · stack Laravel, Next.js, Vue</p>
        </aside>
    </div>
</section>

<section class="border-b border-line bg-sand/40 py-8" aria-label="Compétences techniques">
    <div class="wrap-wide flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-muted">
        <span class="font-semibold text-ink">Preuve technique</span>
        @foreach ($technologies->take(12) as $tech)
            <span>{{ $tech->name }}</span>
        @endforeach
    </div>
</section>

<section class="py-20">
    <div class="wrap-wide">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="eyebrow">Ce que nous construisons</p>
                <h2 class="font-display mt-3 max-w-2xl text-3xl font-extrabold sm:text-4xl">Des outils pour vendre, gérer, publier et faire tourner une organisation.</h2>
            </div>
            <a class="btn btn-ghost" href="{{ route('services.index') }}">Tous les services</a>
        </div>
        <div class="mt-12 divide-y divide-line border-y border-line">
            @foreach ($services as $index => $service)
                <a href="{{ route('services.show', $service->slug) }}" class="group grid gap-4 py-7 md:grid-cols-12 md:items-center">
                    <span class="font-display text-sm text-muted md:col-span-1">0{{ $index + 1 }}</span>
                    <h3 class="font-display text-2xl font-bold md:col-span-4 group-hover:text-copper">{{ $service->title }}</h3>
                    <p class="text-muted md:col-span-5">{{ $service->excerpt }}</p>
                    <span class="text-sm font-semibold text-copper md:col-span-2 md:text-right">Découvrir</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-ink py-20 text-paper">
    <div class="wrap-wide grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <p class="eyebrow text-copper">Pourquoi HamilTech</p>
            <h2 class="font-display mt-4 text-3xl font-extrabold">Pas des slogans. Des systèmes déjà livrés.</h2>
            <p class="mt-4 font-serif text-sand">Chaque argument ci-contre s’appuie sur un type de projet que nous avons réellement conçu.</p>
        </div>
        <div class="grid gap-8 sm:grid-cols-2 lg:col-span-8">
            <article>
                <h3 class="font-display text-xl font-bold">Logiciels de gestion</h3>
                <p class="mt-2 text-sm leading-relaxed text-sand">Stock, ventes, documents, workflows : Manolya Pharma et DocsAdmin sont des applications métier, pas des sites vitrines.</p>
            </article>
            <article>
                <h3 class="font-display text-xl font-bold">Sites qui convertissent</h3>
                <p class="mt-2 text-sm leading-relaxed text-sand">Gift Event, HAYYAT et Glo-Services : des vitrines pensées pour un métier précis, avec formulaires, multilingue et prise de contact.</p>
            </article>
            <article>
                <h3 class="font-display text-xl font-bold">Architecture évolutive</h3>
                <p class="mt-2 text-sm leading-relaxed text-sand">Multi-tenant, permissions, files d’attente, recherche : on pose les fondations avant d’ajouter des écrans.</p>
            </article>
            <article>
                <h3 class="font-display text-xl font-bold">Sécurité dès la conception</h3>
                <p class="mt-2 text-sm leading-relaxed text-sand">Authentification, 2FA, journaux d’activité, validation serveur : ce que nous demandons à nos produits, nous le construisons aussi pour les nôtres.</p>
            </article>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="wrap-wide">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="eyebrow">Réalisations</p>
                <h2 class="font-display mt-3 text-3xl font-extrabold sm:text-4xl">Projets livrés, pas des maquettes.</h2>
            </div>
            <a class="btn btn-ghost" href="{{ route('realisations.index') }}">Voir toutes les réalisations</a>
        </div>

        <div class="mt-12 grid gap-10 lg:grid-cols-2">
            @foreach ($featuredProjects as $project)
                <a href="{{ route('realisations.show', $project->slug) }}" class="group block">
                    <div class="overflow-hidden rounded-sm bg-sand">
                        @if ($project->cover)
                            <img src="{{ $project->cover->url() }}" alt="{{ $project->cover->alt ?: $project->name }}" class="aspect-[16/10] w-full object-cover transition duration-500 group-hover:scale-[1.02]" width="800" height="500" loading="lazy">
                        @else
                            <img src="{{ asset('images/projects/'.$project->slug.'.svg') }}" alt="{{ $project->name }}" class="aspect-[16/10] w-full object-cover" width="800" height="500" loading="lazy">
                        @endif
                    </div>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-[0.14em] text-muted">
                        {{ $project->category?->name }} @if($project->year) · {{ $project->year }} @endif
                    </p>
                    <h3 class="font-display mt-1 text-2xl font-bold group-hover:text-copper">{{ $project->name }}</h3>
                    <p class="mt-2 text-muted">{{ $project->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if ($partners->isNotEmpty())
<section class="border-y border-line bg-cream py-16">
    <div class="wrap-wide">
        <p class="eyebrow">Partenaires</p>
        <h2 class="font-display mt-3 text-2xl font-bold">Organisations pour lesquelles nous avons construit.</h2>
        <ul class="mt-8 grid grid-cols-2 gap-6 md:grid-cols-4">
            @foreach ($partners as $partner)
                <li class="flex min-h-24 items-center justify-center border border-line bg-paper px-4 py-6 text-center text-sm font-semibold">
                    @if ($partner->logo)
                        <img src="{{ $partner->logo->url() }}" alt="{{ $partner->name }}" class="max-h-10 max-w-[140px] object-contain" loading="lazy">
                    @else
                        {{ $partner->name }}
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

@if ($testimonials->isNotEmpty())
<section class="py-20">
    <div class="wrap-wide">
        <p class="eyebrow">Témoignages</p>
        <h2 class="font-display mt-3 text-3xl font-extrabold">Ce que disent les équipes avec qui nous travaillons.</h2>
        <div class="mt-12 grid gap-8 md:grid-cols-2">
            @foreach ($testimonials as $item)
                <blockquote class="border-t-2 border-copper pt-6">
                    <p class="font-serif text-lg leading-relaxed">“{{ $item->content }}”</p>
                    <footer class="mt-4 text-sm text-muted">
                        <strong class="text-ink">{{ $item->name }}</strong>
                        @if ($item->role || $item->company)
                            — {{ trim(implode(', ', array_filter([$item->role, $item->company]))) }}
                        @endif
                    </footer>
                </blockquote>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($articles->isNotEmpty())
<section class="bg-sand/50 py-20">
    <div class="wrap-wide">
        <div class="flex items-end justify-between gap-6">
            <div>
                <p class="eyebrow">Insights</p>
                <h2 class="font-display mt-3 text-3xl font-extrabold">Notes de terrain.</h2>
            </div>
            <a class="btn btn-ghost" href="{{ route('articles.index') }}">Tous les articles</a>
        </div>
        <div class="mt-10 grid gap-8 md:grid-cols-3">
            @foreach ($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="block">
                    <p class="text-xs uppercase tracking-[0.14em] text-muted">{{ optional($article->published_at)->translatedFormat('d M Y') }}</p>
                    <h3 class="font-display mt-2 text-xl font-bold">{{ $article->title }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ $article->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="bg-copper py-16 text-white">
    <div class="wrap-wide flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
        <div>
            <h2 class="font-display text-3xl font-extrabold">Un besoin métier à digitaliser ?</h2>
            <p class="mt-2 max-w-xl text-white/90">Expliquez-nous le problème. Nous vous dirons si nous pouvons le construire — et comment.</p>
        </div>
        <a class="btn bg-ink text-paper hover:bg-ink-soft" href="{{ route('devis') }}">Demander un devis</a>
    </div>
</section>
@endsection

@push('jsonld')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $settings['company_name'] ?? 'HamilTech',
    'url' => url('/'),
    'email' => $settings['email'] ?? null,
    'telephone' => $settings['phone'] ?? null,
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $settings['address'] ?? null,
        'addressLocality' => $settings['city'] ?? 'Kinshasa',
        'addressCountry' => 'CD',
    ],
], JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush
