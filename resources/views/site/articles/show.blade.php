@extends('layouts.public')

@section('title', ($article->seo_title ?: $article->title).' — HamilTech')
@section('meta_description', $article->seo_description ?: $article->excerpt)
@section('canonical', $article->canonical_url ?: url('/articles/'.$article->slug))
@section('og_type', 'article')
@if ($article->og_image)
    @section('og_image', $article->og_image)
@elseif ($article->cover)
    @section('og_image', $article->cover->url())
@endif

@if ($article->status !== \App\Enums\ContentStatus::Published)
    @section('robots', 'noindex, nofollow')
@endif

@section('content')
@if ($article->status !== \App\Enums\ContentStatus::Published)
    <div class="bg-copper px-4 py-2 text-center text-sm text-white">Aperçu — cet article n’est pas publié.</div>
@endif
<article class="wrap py-16">
    <header class="max-w-3xl">
        <p class="eyebrow">{{ $article->category?->name ?? 'Insight' }}</p>
        <h1 class="font-display mt-4 text-4xl font-extrabold">{{ $article->title }}</h1>
        <p class="mt-4 text-sm text-muted">{{ $article->author }} · {{ optional($article->published_at)->translatedFormat('d M Y') }} · {{ $article->reading_time }} min de lecture</p>
    </header>
    @if ($article->cover)
        <img src="{{ $article->cover->url() }}" alt="{{ $article->cover->alt ?: $article->title }}" class="mt-10 w-full rounded-sm" loading="eager">
    @endif
    <div class="prose-ht mx-auto mt-12 max-w-3xl">{!! $article->content !!}</div>
</article>
@endsection
