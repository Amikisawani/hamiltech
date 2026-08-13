<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion — HamilTech</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#12171c] px-4 text-[#e8eef3]">
    <div class="w-full max-w-md rounded-xl border border-white/10 bg-[#0e1318] p-8">
        <h1 class="font-display text-2xl font-extrabold">HamilTech</h1>
        <p class="mt-1 text-sm text-white/50">Espace d’administration</p>
        <form class="mt-8 space-y-4" method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div>
                <label class="mb-1 block text-sm" for="email">E-mail</label>
                <input class="admin-input" id="email" type="email" name="email" required autocomplete="username" value="{{ old('email') }}">
            </div>
            <div>
                <label class="mb-1 block text-sm" for="password">Mot de passe</label>
                <input class="admin-input" id="password" type="password" name="password" required autocomplete="current-password">
            </div>
            @error('email')<p class="text-sm text-copper">{{ $message }}</p>@enderror
            <label class="flex items-center gap-2 text-sm text-white/70">
                <input type="checkbox" name="remember" value="1"> Rester connecté
            </label>
            <button class="btn btn-primary w-full" type="submit">Connexion</button>
        </form>
    </div>
</body>
</html>
