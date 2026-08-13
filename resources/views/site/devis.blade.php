@extends('layouts.public')

@section('title', 'Demander un devis — HamilTech')
@section('meta_description', 'Décrivez votre projet à HamilTech : application métier, site, logiciel de gestion ou accompagnement numérique.')

@section('content')
<section class="bg-ink py-16 text-paper">
    <div class="wrap">
        <p class="eyebrow text-copper">Devis</p>
        <h1 class="font-display mt-4 text-4xl font-extrabold">Cadrer un projet</h1>
        <p class="mt-3 max-w-xl font-serif text-sand">Plus le besoin est clair, plus la réponse sera utile. Pas d’engagement automatique : d’abord un échange.</p>
    </div>
</section>
<section class="wrap py-16">
    <form method="POST" action="{{ route('devis.store') }}" class="mx-auto max-w-2xl space-y-4">
        @csrf
        <div class="hp" aria-hidden="true">
            <label>Site web<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
        </div>
        <div>
            <label class="field-label" for="nom">Nom</label>
            <input class="field" id="nom" name="nom" required value="{{ old('nom') }}">
            @error('nom')<p class="mt-1 text-sm text-copper-dark">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="field-label" for="email">E-mail</label>
                <input class="field" id="email" type="email" name="email" required value="{{ old('email') }}">
                @error('email')<p class="mt-1 text-sm text-copper-dark">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="field-label" for="telephone">Téléphone</label>
                <input class="field" id="telephone" name="telephone" required value="{{ old('telephone') }}">
                @error('telephone')<p class="mt-1 text-sm text-copper-dark">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="field-label" for="entreprise">Entreprise</label>
            <input class="field" id="entreprise" name="entreprise" value="{{ old('entreprise') }}">
        </div>
        <div>
            <label class="field-label" for="service">Type de projet</label>
            <select class="field" id="service" name="service" required>
                <option value="">Choisir</option>
                @foreach ($services as $service)
                    <option value="{{ $service->slug }}" @selected(old('service') === $service->slug)>{{ $service->title }}</option>
                @endforeach
                <option value="autre" @selected(old('service') === 'autre')>Autre / à préciser</option>
            </select>
            @error('service')<p class="mt-1 text-sm text-copper-dark">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="field-label" for="project_type">Nature</label>
                <input class="field" id="project_type" name="project_type" value="{{ old('project_type') }}" placeholder="Ex. logiciel de gestion, site, SaaS">
            </div>
            <div>
                <label class="field-label" for="budget">Budget éventuel</label>
                <select class="field" id="budget" name="budget">
                    <option value="">Non précisé</option>
                    <option value="a-definir" @selected(old('budget') === 'a-definir')>À définir ensemble</option>
                    <option value="<5k" @selected(old('budget') === '<5k')>Moins de 5 000 USD</option>
                    <option value="5-15k" @selected(old('budget') === '5-15k')>5 000 – 15 000 USD</option>
                    <option value="15k+" @selected(old('budget') === '15k+')>Plus de 15 000 USD</option>
                </select>
            </div>
        </div>
        <div>
            <label class="field-label" for="message">Contexte et objectif</label>
            <textarea class="field min-h-40" id="message" name="message" required>{{ old('message') }}</textarea>
            @error('message')<p class="mt-1 text-sm text-copper-dark">{{ $message }}</p>@enderror
        </div>
        <button class="btn btn-primary" type="submit">Envoyer la demande</button>
    </form>
</section>
@endsection
