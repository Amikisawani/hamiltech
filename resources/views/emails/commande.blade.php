@component('mail::message')
# Nouvelle demande de devis

**{{ $commande->nom }}** a envoyé une demande.

- E-mail : {{ $commande->email }}
- Téléphone : {{ $commande->telephone }}
@if($commande->entreprise)
- Entreprise : {{ $commande->entreprise }}
@endif
- Service : {{ $commande->service }}
@if($commande->project_type)
- Nature : {{ $commande->project_type }}
@endif
@if($commande->budget)
- Budget : {{ $commande->budget }}
@endif

## Message
{{ $commande->message ?? 'Aucun détail supplémentaire.' }}

HamilTech — demande de devis
@endcomponent
