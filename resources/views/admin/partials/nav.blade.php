@php
    $links = [
        ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Tableau de bord'],
        ['route' => 'admin.projects.index', 'match' => 'admin.projects.*', 'label' => 'Réalisations'],
        ['route' => 'admin.services.index', 'match' => 'admin.services.*', 'label' => 'Services'],
        ['route' => 'admin.articles.index', 'match' => 'admin.articles.*', 'label' => 'Articles'],
        ['route' => 'admin.partners.index', 'match' => 'admin.partners.*', 'label' => 'Partenaires'],
        ['route' => 'admin.testimonials.index', 'match' => 'admin.testimonials.*', 'label' => 'Témoignages'],
        ['route' => 'admin.categories.index', 'match' => 'admin.categories.*', 'label' => 'Catégories'],
        ['route' => 'admin.technologies.index', 'match' => 'admin.technologies.*', 'label' => 'Compétences'],
        ['route' => 'admin.media.index', 'match' => 'admin.media.*', 'label' => 'Médias'],
        ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'label' => 'Messages', 'badge' => $unreadMessages ?? 0],
        ['route' => 'admin.quotes.index', 'match' => 'admin.quotes.*', 'label' => 'Devis', 'badge' => $unreadQuotes ?? 0],
        ['route' => 'admin.activity.index', 'match' => 'admin.activity.*', 'label' => 'Journal'],
    ];
@endphp
@foreach ($links as $link)
    <a class="flex items-center justify-between rounded-lg px-3 py-2 hover:bg-white/5 {{ request()->routeIs($link['match']) ? 'bg-white/10 text-white' : 'text-white/80' }}" href="{{ route($link['route']) }}">
        <span>{{ $link['label'] }}</span>
        @if (!empty($link['badge']))
            <span class="rounded bg-copper px-1.5 text-[10px] text-white">{{ $link['badge'] }}</span>
        @endif
    </a>
@endforeach
@if (auth()->user()?->canManageSettings())
    <a class="block rounded-lg px-3 py-2 hover:bg-white/5 {{ request()->routeIs('admin.settings.*') ? 'bg-white/10' : 'text-white/80' }}" href="{{ route('admin.settings.edit') }}">Paramètres</a>
@endif
<a class="block rounded-lg px-3 py-2 hover:bg-white/5 {{ request()->routeIs('admin.account.*') ? 'bg-white/10' : 'text-white/80' }}" href="{{ route('admin.account.edit') }}">Compte</a>
<a class="block rounded-lg px-3 py-2 text-white/50 hover:bg-white/5" href="{{ route('home') }}">Voir le site</a>
