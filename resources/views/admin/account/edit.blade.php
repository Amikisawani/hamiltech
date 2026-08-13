@extends('layouts.admin')
@section('title', 'Compte')
@section('heading', 'Compte')
@section('content')
<form method="POST" action="{{ route('admin.account.password') }}" class="max-w-md space-y-4">
@csrf @method('PUT')
<label class="text-sm">Mot de passe actuel<input class="admin-input mt-1" type="password" name="current_password" required></label>
<label class="text-sm">Nouveau mot de passe<input class="admin-input mt-1" type="password" name="password" required></label>
<label class="text-sm">Confirmation<input class="admin-input mt-1" type="password" name="password_confirmation" required></label>
<button class="btn btn-primary" type="submit">Changer le mot de passe</button>
</form>
<form method="POST" action="{{ route('admin.account.sessions') }}" class="mt-12 max-w-md space-y-4">
@csrf
<p class="text-sm text-white/60">Déconnecter toutes les autres sessions.</p>
<label class="text-sm">Confirmer avec le mot de passe<input class="admin-input mt-1" type="password" name="password" required></label>
<button class="btn btn-ghost border-white/20" type="submit">Révoquer les sessions</button>
</form>
@endsection
