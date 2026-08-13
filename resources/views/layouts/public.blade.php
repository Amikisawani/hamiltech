<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($settings['seo_title'] ?? null) ?: (($settings['company_name'] ?? 'HamilTech').' — Solutions numériques'))</title>
    <meta name="description" content="@yield('meta_description', $settings['seo_description'] ?? 'HamilTech conçoit des applications métier, des plateformes web et des solutions numériques concrètes, de l’idée à la mise en production.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="{{ $settings['company_name'] ?? 'HamilTech' }}">
    <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title')))">
    <meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('meta_description')))">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.svg'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#14120f">
    @hasSection('robots')
        <meta name="robots" content="@yield('robots')">
    @endif
    <link rel="icon" href="{{ $settings['favicon_path'] ?? asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400&family=Sora:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-paper text-ink antialiased">
    <a class="skip-link" href="#contenu">Aller au contenu</a>

    <header class="sticky top-0 z-40 border-b border-line/70 bg-paper/90 backdrop-blur-md" x-data="{ open: false }">
        <div class="wrap-wide flex h-[4.25rem] items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="font-display text-[1.35rem] font-extrabold tracking-tight text-ink" aria-label="{{ $companyName }} — accueil">
                {{ $companyName }}
            </a>

            <nav class="hidden items-center gap-7 text-[0.92rem] font-medium lg:flex" aria-label="Navigation principale">
                <a class="hover:text-copper-dark" href="{{ route('realisations.index') }}">Réalisations</a>
                <a class="hover:text-copper-dark" href="{{ route('services.index') }}">Services</a>
                <a class="hover:text-copper-dark" href="{{ route('about') }}">À propos</a>
                <a class="hover:text-copper-dark" href="{{ route('articles.index') }}">Insights</a>
                <a class="hover:text-copper-dark" href="{{ route('contact') }}">Contact</a>
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <a class="btn btn-primary" href="{{ route('devis') }}">Démarrer un projet</a>
            </div>

            <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-line lg:hidden" @click="open = !open" :aria-expanded="open.toString()" aria-controls="menu-mobile" aria-label="Ouvrir le menu">
                <span class="sr-only">Menu</span>
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h10"/>
                </svg>
            </button>
        </div>

        <div id="menu-mobile" class="border-t border-line bg-paper lg:hidden" x-show="open" x-cloak x-transition>
            <nav class="wrap flex flex-col gap-1 py-4 text-base font-medium" aria-label="Navigation mobile">
                <a class="rounded-lg px-3 py-3 hover:bg-sand" href="{{ route('realisations.index') }}">Réalisations</a>
                <a class="rounded-lg px-3 py-3 hover:bg-sand" href="{{ route('services.index') }}">Services</a>
                <a class="rounded-lg px-3 py-3 hover:bg-sand" href="{{ route('about') }}">À propos</a>
                <a class="rounded-lg px-3 py-3 hover:bg-sand" href="{{ route('articles.index') }}">Insights</a>
                <a class="rounded-lg px-3 py-3 hover:bg-sand" href="{{ route('contact') }}">Contact</a>
                <a class="btn btn-primary mt-2" href="{{ route('devis') }}">Démarrer un projet</a>
            </nav>
        </div>
    </header>

    <main id="contenu">
        @if (session('success'))
            <div class="wrap mt-4 rounded-lg border border-pine/20 bg-pine/10 px-4 py-3 text-sm text-pine" role="status">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="mt-20 border-t border-ink bg-ink text-paper">
        <div class="wrap-wide grid gap-12 py-16 md:grid-cols-12">
            <div class="md:col-span-5">
                <p class="font-display text-2xl font-extrabold">{{ $companyName }}</p>
                <p class="mt-4 max-w-md font-serif text-[1.05rem] leading-relaxed text-sand">
                    {{ $settings['footer_text'] ?? 'Nous concevons des solutions numériques pour les entreprises qui ont besoin d’outils fiables, pas d’une vitrine générique.' }}
                </p>
            </div>
            <div class="md:col-span-3">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-copper">Explorer</p>
                <ul class="mt-4 space-y-2 text-sm text-sand">
                    <li><a class="hover:text-white" href="{{ route('realisations.index') }}">Réalisations</a></li>
                    <li><a class="hover:text-white" href="{{ route('services.index') }}">Services</a></li>
                    <li><a class="hover:text-white" href="{{ route('articles.index') }}">Insights</a></li>
                    <li><a class="hover:text-white" href="{{ route('devis') }}">Demander un devis</a></li>
                </ul>
            </div>
            <div class="md:col-span-4">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-copper">Contact</p>
                <ul class="mt-4 space-y-2 text-sm text-sand">
                    @if (!empty($settings['address']))
                        <li>{{ $settings['address'] }}</li>
                    @endif
                    @if (!empty($settings['phone']))
                        <li><a class="hover:text-white" href="tel:{{ preg_replace('/\s+/', '', $settings['phone']) }}">{{ $settings['phone'] }}</a></li>
                    @endif
                    @if (!empty($settings['email']))
                        <li><a class="hover:text-white" href="mailto:{{ $settings['email'] }}">{{ $settings['email'] }}</a></li>
                    @endif
                    @if (!empty($settings['github']))
                        <li><a class="hover:text-white" href="{{ $settings['github'] }}" rel="noopener noreferrer" target="_blank">GitHub</a></li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 text-center text-xs text-sand/70">
            © {{ date('Y') }} {{ $companyName }}. Kinshasa, RDC.
        </div>
    </footer>

    @if (!empty($settings['whatsapp']))
        <a href="https://wa.me/{{ preg_replace('/\D+/', '', $settings['whatsapp']) }}" class="fixed bottom-5 right-5 z-30 inline-flex h-12 items-center gap-2 rounded-full bg-pine px-4 text-sm font-semibold text-white shadow-lg" rel="noopener noreferrer" target="_blank">
            WhatsApp
        </a>
    @endif

    @stack('jsonld')
</body>
</html>
