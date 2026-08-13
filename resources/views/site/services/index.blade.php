@extends('layouts.public')

@section('title', 'Services — HamilTech')
@section('meta_description', 'Applications métier, sites web, logiciels de gestion, interfaces et accompagnement numérique conçus par HamilTech.')

@section('content')
<section class="bg-ink py-16 text-paper">
    <div class="wrap">
        <p class="eyebrow text-copper">Offre</p>
        <h1 class="font-display mt-4 max-w-3xl text-4xl font-extrabold sm:text-5xl">Nous construisons ce dont votre activité a réellement besoin.</h1>
        <p class="mt-4 max-w-2xl font-serif text-lg text-sand">Les technologies viennent ensuite. D’abord le problème, le flux, les utilisateurs, puis l’architecture.</p>
    </div>
</section>
<section class="py-6">
    <div class="wrap divide-y divide-line">
        @foreach ($services as $index => $service)
            <a href="{{ route('services.show', $service->slug) }}" class="group grid gap-4 py-10 md:grid-cols-12">
                <span class="font-display text-muted md:col-span-1">0{{ $index + 1 }}</span>
                <div class="md:col-span-4">
                    <h2 class="font-display text-3xl font-bold group-hover:text-copper">{{ $service->title }}</h2>
                </div>
                <p class="text-muted md:col-span-7">{{ $service->excerpt }}</p>
            </a>
        @endforeach
    </div>
</section>
@endsection
