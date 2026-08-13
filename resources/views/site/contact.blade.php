@extends('layouts.public')

@section('title', 'Contact — HamilTech')
@section('meta_description', 'Contactez HamilTech à Kinshasa pour un projet web, une application métier ou un accompagnement numérique.')

@section('content')
<section class="bg-ink py-16 text-paper">
    <div class="wrap">
        <p class="eyebrow text-copper">Contact</p>
        <h1 class="font-display mt-4 text-4xl font-extrabold">Parler à HamilTech</h1>
        <p class="mt-3 max-w-xl font-serif text-sand">Un besoin, une question, un projet encore flou : écrivez-nous. Nous répondons aux demandes sérieuses.</p>
    </div>
</section>
<section class="wrap grid gap-12 py-16 lg:grid-cols-12">
    <div class="lg:col-span-5">
        <h2 class="font-display text-2xl font-bold">Coordonnées</h2>
        <ul class="mt-6 space-y-4 text-muted">
            @if (!empty($settings['address']))<li>{{ $settings['address'] }}@if(!empty($settings['city'])), {{ $settings['city'] }}@endif</li>@endif
            @if (!empty($settings['phone']))<li><a href="tel:{{ preg_replace('/\s+/', '', $settings['phone']) }}">{{ $settings['phone'] }}</a></li>@endif
            @if (!empty($settings['email']))<li><a href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a></li>@endif
            @if (!empty($settings['hours']))<li>{{ $settings['hours'] }}</li>@endif
        </ul>
    </div>
    <div class="lg:col-span-7">
        <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
            @csrf
            <div class="hp" aria-hidden="true">
                <label>Site web<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>
            <div>
                <label class="field-label" for="nom">Nom</label>
                <input class="field" id="nom" name="nom" required maxlength="120" value="{{ old('nom') }}">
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
                    <input class="field" id="telephone" name="telephone" value="{{ old('telephone') }}">
                </div>
            </div>
            <div>
                <label class="field-label" for="entreprise">Entreprise</label>
                <input class="field" id="entreprise" name="entreprise" value="{{ old('entreprise') }}">
            </div>
            <div>
                <label class="field-label" for="message">Message</label>
                <textarea class="field min-h-36" id="message" name="message" required maxlength="3000">{{ old('message') }}</textarea>
                @error('message')<p class="mt-1 text-sm text-copper-dark">{{ $message }}</p>@enderror
            </div>
            <button class="btn btn-primary" type="submit">Envoyer</button>
        </form>
    </div>
</section>
@endsection
