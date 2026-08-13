@extends('layouts.admin')
@section('title', 'Paramètres')
@section('heading', 'Paramètres du site')
@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="grid max-w-2xl gap-4">
@csrf @method('PUT')
@foreach ([
'company_name'=>'Nom', 'slogan'=>'Slogan', 'logo_path'=>'Chemin logo', 'favicon_path'=>'Favicon',
'email'=>'E-mail', 'phone'=>'Téléphone', 'whatsapp'=>'WhatsApp', 'address'=>'Adresse', 'city'=>'Ville', 'hours'=>'Horaires',
'facebook'=>'Facebook', 'linkedin'=>'LinkedIn', 'github'=>'GitHub', 'instagram'=>'Instagram',
'hero_title'=>'Titre hero', 'hero_text'=>'Texte hero', 'footer_text'=>'Texte footer',
'seo_title'=>'SEO title global', 'seo_description'=>'SEO description globale',
] as $key => $label)
<label class="text-sm">{{ $label }}
@if (in_array($key, ['hero_text','footer_text','seo_description']))
<textarea class="admin-input mt-1 min-h-20" name="{{ $key }}">{{ old($key, $settings[$key] ?? '') }}</textarea>
@else
<input class="admin-input mt-1" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}" @if($key==='company_name' || $key==='email') required @endif>
@endif
</label>
@endforeach
<button class="btn btn-primary" type="submit">Enregistrer</button>
</form>
@endsection
