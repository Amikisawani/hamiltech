@extends('layouts.public')

@section('title', $service->title.' — HamilTech')
@section('meta_description', $service->excerpt)
@section('canonical', url('/services/'.$service->slug))

@section('content')
<article class="wrap grid gap-12 py-16 lg:grid-cols-12">
    <div class="lg:col-span-7">
        <p class="eyebrow">Service</p>
        <h1 class="font-display mt-4 text-4xl font-extrabold">{{ $service->title }}</h1>
        <p class="mt-4 font-serif text-xl text-muted">{{ $service->excerpt }}</p>
        @if ($service->description)
            <div class="prose-ht mt-8">{!! nl2br(e($service->description)) !!}</div>
        @endif
        @if (!empty($service->benefits))
            <ul class="mt-8 space-y-3">
                @foreach ($service->benefits as $benefit)
                    <li class="border-l-2 border-copper pl-4">{{ $benefit }}</li>
                @endforeach
            </ul>
        @endif
        <a class="btn btn-primary mt-10" href="{{ route('devis') }}">Demander un devis</a>
    </div>
    <aside class="lg:col-span-5">
        @if ($service->technologies->isNotEmpty())
            <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Technologies associées</h2>
            <ul class="mt-3 flex flex-wrap gap-2">
                @foreach ($service->technologies as $tech)
                    <li class="rounded-full border border-line px-3 py-1 text-sm">{{ $tech->name }}</li>
                @endforeach
            </ul>
        @endif
        @if ($others->isNotEmpty())
            <h2 class="mt-10 text-xs font-semibold uppercase tracking-[0.16em] text-muted">Autres services</h2>
            <ul class="mt-3 space-y-2">
                @foreach ($others as $item)
                    <li><a class="font-semibold hover:text-copper" href="{{ route('services.show', $item->slug) }}">{{ $item->title }}</a></li>
                @endforeach
            </ul>
        @endif
    </aside>
</article>
@endsection
