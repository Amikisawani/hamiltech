# HamilTech

Site vitrine et CMS de HamilTech, studio technologique à Kinshasa.

Stack : Laravel 12, Blade, Tailwind CSS 4, Vite, SQLite/MySQL.

## Démarrage local

```bash
cp .env.example .env
php artisan key:generate
```

Dans `.env`, définissez au minimum :

```
ADMIN_EMAIL=votre-email
ADMIN_PASSWORD=un-mot-de-passe-fort
```

Puis :

```bash
composer install
npm install
php artisan migrate --seed
php artisan storage:link
npm run dev
```

Dans un autre terminal : `php artisan serve`.

- Site public : http://127.0.0.1:8000
- Admin : http://127.0.0.1:8000/admin/login

## Production

- `APP_DEBUG=false`
- `APP_ENV=production`
- `SESSION_SECURE_COOKIE=true`
- Ne jamais committer `.env`
- Construire les assets : `npm run build`

### Vercel

Le site se déploie avec le runtime PHP communautaire (`vercel-php`). Après import du dépôt sur Vercel, l’URL de production est du type `https://hamiltech.vercel.app`.

Sans `DATABASE_URL` (Postgres / Neon), SQLite vit dans `/tmp` : le contenu public est re-semé à chaque démarrage à froid. Pour un CMS persistant, brancher Neon depuis le Marketplace Vercel et définir `DATABASE_URL`.

## Contenu

Les réalisations initiales (Manolya Pharma, Gift Event, HAYYAT, DocsAdmin, Glo-Services) sont importées depuis les dépôts GitHub publics, sans chiffres ni témoignages inventés.

Les partenaires et témoignages se gèrent dans l’admin. Les sections correspondantes restent masquées tant qu’aucune entrée n’est publiée.
