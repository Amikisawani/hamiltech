<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Administration') — HamilTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#12171c] text-[#e8eef3] antialiased" x-data="{ navOpen: false }">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 border-r border-white/10 bg-[#0e1318] lg:block">
            <div class="px-5 py-6">
                <p class="font-display text-lg font-extrabold">HamilTech</p>
                <p class="text-xs text-white/50">Espace propriétaire</p>
            </div>
            <nav class="space-y-1 px-3 text-sm" aria-label="Administration">
                @include('admin.partials.nav')
            </nav>
            <form class="mt-8 px-5" method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="text-sm text-white/50 hover:text-white" type="submit">Déconnexion</button>
            </form>
        </aside>
        <div class="min-w-0 flex-1">
            <header class="flex items-center justify-between border-b border-white/10 px-4 py-4 lg:px-8">
                <div class="flex items-center gap-3">
                    <button class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-white/15 lg:hidden" type="button" @click="navOpen = true" aria-label="Ouvrir le menu">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h10"/></svg>
                    </button>
                    <p class="font-medium">@yield('heading', 'Administration')</p>
                </div>
                <p class="text-sm text-white/50">{{ auth()->user()?->name }}</p>
            </header>
            <div class="px-4 py-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-pine/30 px-4 py-3 text-sm" role="status">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-copper/20 px-4 py-3 text-sm" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <div class="fixed inset-0 z-50 lg:hidden" x-show="navOpen" x-cloak>
        <div class="absolute inset-0 bg-black/60" @click="navOpen = false"></div>
        <aside class="relative flex h-full w-72 flex-col bg-[#0e1318]" @click.outside="navOpen = false">
            <div class="flex items-center justify-between px-5 py-6">
                <p class="font-display text-lg font-extrabold">HamilTech</p>
                <button class="text-sm text-white/50" type="button" @click="navOpen = false">Fermer</button>
            </div>
            <nav class="space-y-1 px-3 text-sm" aria-label="Administration mobile">
                @include('admin.partials.nav')
            </nav>
            <form class="mt-8 px-5" method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="text-sm text-white/50 hover:text-white" type="submit">Déconnexion</button>
            </form>
        </aside>
    </div>
</body>
</html>
