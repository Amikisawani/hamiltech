@component('mail::message')
# Nouveau message reçu

Nom : **{{ $messageContact->nom }}**  
E-mail : **{{ $messageContact->email }}**  
@if($messageContact->telephone)
Téléphone : **{{ $messageContact->telephone }}**  
@endif
@if($messageContact->entreprise)
Entreprise : **{{ $messageContact->entreprise }}**  
@endif

## Message
{{ $messageContact->message }}

HamilTech — formulaire de contact du site
@endcomponent
