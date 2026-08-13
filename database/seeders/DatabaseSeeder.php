<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\Category;
use App\Models\Project;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (blank($password)) {
            $password = 'ChangeMe-HamilTech-'.now()->year;
            $this->command?->warn('ADMIN_PASSWORD manquant. Mot de passe local temporaire : '.$password);
        }

        User::query()->updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'amikisawani71@gmail.com')],
            [
                'name' => env('ADMIN_NAME', 'HamilTech'),
                'password' => $password,
                'role' => UserRole::Owner,
                'email_verified_at' => now(),
                'password_changed_at' => now(),
            ]
        );

        $this->settings();
        $this->taxonomies();
        $this->services();
        $this->projects();
        $this->article();
    }

    private function settings(): void
    {
        $values = [
            'company_name' => 'HamilTech',
            'slogan' => 'De l’idée métier à la solution numérique',
            'email' => 'amikisawani71@gmail.com',
            'phone' => '+243 840 471 829',
            'whatsapp' => '243840471829',
            'address' => 'Av. Muhango 7, Quartier Kinsuka-Pêcheur, Commune de Ngaliema',
            'city' => 'Kinshasa, RDC',
            'hours' => 'Lundi – samedi, 8h – 18h',
            'github' => 'https://github.com/Amikisawani',
            'hero_title' => 'Nous transformons les besoins métiers en logiciels qui tiennent la route.',
            'hero_text' => 'HamilTech conçoit des applications de gestion, des plateformes web et des interfaces claires — de l’architecture jusqu’à la mise en production.',
            'footer_text' => 'Studio technologique à Kinshasa. Applications métier, sites et logiciels conçus pour des organisations réelles.',
            'seo_title' => 'HamilTech — Solutions numériques et applications métier',
            'seo_description' => 'HamilTech conçoit des applications métier, des logiciels de gestion et des plateformes web pour les organisations en Afrique centrale.',
        ];

        foreach ($values as $key => $value) {
            SiteSetting::query()->updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'general']);
        }
    }

    private function taxonomies(): void
    {
        $categories = [
            ['name' => 'Application métier', 'slug' => 'application-metier', 'type' => 'project', 'sort_order' => 1],
            ['name' => 'Site vitrine', 'slug' => 'site-vitrine', 'type' => 'project', 'sort_order' => 2],
            ['name' => 'Site corporate', 'slug' => 'site-corporate', 'type' => 'project', 'sort_order' => 3],
            ['name' => 'Produit & architecture', 'slug' => 'produit-architecture', 'type' => 'article', 'sort_order' => 1],
            ['name' => 'Applications', 'slug' => 'applications', 'type' => 'service', 'sort_order' => 1],
        ];

        foreach ($categories as $category) {
            Category::query()->updateOrCreate(['slug' => $category['slug']], $category);
        }

        $techs = [
            ['Laravel', 'backend', 1],
            ['PHP', 'backend', 2],
            ['Vue.js', 'frontend', 3],
            ['Inertia', 'frontend', 4],
            ['Next.js', 'frontend', 5],
            ['React', 'frontend', 6],
            ['TypeScript', 'frontend', 7],
            ['JavaScript', 'frontend', 8],
            ['Tailwind CSS', 'frontend', 9],
            ['PostgreSQL', 'data', 10],
            ['MySQL', 'data', 11],
            ['Node.js', 'backend', 12],
        ];

        foreach ($techs as [$name, $category, $order]) {
            Technology::query()->updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                ['name' => $name, 'category' => $category, 'is_visible' => true, 'sort_order' => $order]
            );
        }
    }

    private function services(): void
    {
        $items = [
            [
                'title' => 'Applications métier & logiciels de gestion',
                'slug' => 'applications-metier',
                'excerpt' => 'Des outils pour vendre, stocker, facturer, archiver et suivre une activité au quotidien.',
                'description' => "Nous concevons des applications de gestion adaptées à un métier précis : pharmacie, documents, ventes, stocks. L’objectif n’est pas d’empiler des écrans, mais de refléter le flux réel de l’organisation.",
                'benefits' => [
                    'Modélisation du processus métier avant le code',
                    'Rôles, journaux et contrôles côté serveur',
                    'Évolution possible vers un produit multi-établissements',
                ],
                'sort_order' => 1,
                'tech' => ['Laravel', 'PHP', 'Vue.js', 'PostgreSQL'],
            ],
            [
                'title' => 'Sites et plateformes web',
                'slug' => 'sites-plateformes',
                'excerpt' => 'Vitrines, sites institutionnels et plateformes de prise de contact pensés pour un secteur.',
                'description' => "Un site d’entreprise n’est pas un catalogue de blocs. Nous structurons l’information, les appels à l’action et le contenu pour qu’un visiteur comprenne l’offre et puisse agir.",
                'benefits' => [
                    'Architecture de contenu claire',
                    'Formulaires et prises de contact exploitables',
                    'SEO de base : titres, URLs, sitemap',
                ],
                'sort_order' => 2,
                'tech' => ['Next.js', 'React', 'TypeScript', 'Tailwind CSS'],
            ],
            [
                'title' => 'Interfaces & expérience utilisateur',
                'slug' => 'interfaces',
                'excerpt' => 'Des écrans lisibles, hiérarchisés, utilisables sur mobile comme sur bureau.',
                'description' => "Nous travaillons la hiérarchie visuelle, les formulaires et la navigation pour que l’outil soit utilisable par les équipes qui s’en serviront vraiment.",
                'benefits' => [
                    'Design system cohérent',
                    'Accessibilité de base (focus, contrastes, labels)',
                    'Responsive conçu, pas simplement réduit',
                ],
                'sort_order' => 3,
                'tech' => ['Tailwind CSS', 'Vue.js', 'React'],
            ],
            [
                'title' => 'Maintenance et évolution',
                'slug' => 'maintenance',
                'excerpt' => 'Faire vivre une solution après la mise en ligne : correctifs, évolutions, performance.',
                'description' => "Un logiciel livré n’est pas un projet terminé. Nous accompagnons les ajustements, la dette technique et les nouvelles fonctionnalités sans tout réécrire.",
                'benefits' => [
                    'Interventions ciblées',
                    'Priorisation selon l’impact métier',
                    'Conservation de ce qui fonctionne déjà',
                ],
                'sort_order' => 4,
                'tech' => ['Laravel', 'PHP', 'MySQL'],
            ],
            [
                'title' => 'Identité visuelle & supports',
                'slug' => 'identite-visuelle',
                'excerpt' => 'Logos, visuels et supports pour une présence professionnelle cohérente.',
                'description' => "En complément des produits numériques, HamilTech produit des supports graphiques lorsque le projet l’exige : identité, déclinaisons, éléments d’interface.",
                'benefits' => [
                    'Cohérence avec le produit digital',
                    'Fichiers exploitables',
                ],
                'sort_order' => 5,
                'tech' => [],
            ],
            [
                'title' => 'Accompagnement numérique',
                'slug' => 'accompagnement',
                'excerpt' => 'Cadrage, choix techniques et suivi de projet, de l’idée jusqu’à la mise en production.',
                'description' => "Avant d’écrire du code, nous aidons à clarifier le besoin, les contraintes et le périmètre. Cela inclut aussi, lorsque c’est demandé, un accompagnement sur des livrables académiques ou de formation — déjà proposé historiquement par HamilTech.",
                'benefits' => [
                    'Cadrage honnête du périmètre',
                    'Choix techniques justifiés',
                    'Livraison progressive',
                ],
                'sort_order' => 6,
                'tech' => ['Laravel', 'Next.js'],
            ],
        ];

        foreach ($items as $item) {
            $tech = $item['tech'];
            unset($item['tech']);
            $service = Service::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [...$item, 'status' => ContentStatus::Published]
            );
            $ids = Technology::query()->whereIn('name', $tech)->pluck('id');
            $service->technologies()->sync($ids);
        }
    }

    private function projects(): void
    {
        $metier = Category::query()->where('slug', 'application-metier')->first();
        $vitrine = Category::query()->where('slug', 'site-vitrine')->first();
        $corporate = Category::query()->where('slug', 'site-corporate')->first();

        $projects = [
            [
                'name' => 'Manolya Pharma',
                'slug' => 'manolya-pharma',
                'client' => 'Manolya Pharma',
                'year' => 2026,
                'github_url' => 'https://github.com/Amikisawani/manolya-pharma',
                'excerpt' => 'Plateforme de gestion pharmaceutique multi-établissements, conçue pour des officines en République démocratique du Congo.',
                'description' => "Manolya Pharma est une application Laravel destinée aux pharmacies. Elle couvre le quotidien d’une officine : ventes, catalogue, stocks, achats, inventaires, finance et documents.",
                'problem' => "Une pharmacie doit suivre lots, péremptions, ventes au comptoir et achats fournisseurs. Un tableur ou un outil générique ne reflète pas ces contraintes, surtout lorsque plusieurs établissements doivent rester isolés tout en partageant un même produit logiciel.",
                'solution' => "L’application est multi-tenant. Elle s’appuie sur Laravel, Breeze, Inertia et Vue (TypeScript), avec PostgreSQL. Les modules documentés dans le dépôt incluent un tableau de bord, le POS / ventes, le catalogue, le stock et les lots (logique FEFO), les achats, les inventaires, la finance, les documents (OCR en étude), l’audit et l’authentification à deux facteurs.",
                'outcome' => "Le résultat est un socle de gestion d’officine, pas une simple vitrine. Les chiffres d’usage et les volumes de ventes ne sont pas publiés ici : ils n’apparaissent pas dans le dépôt public.",
                'category_id' => $metier?->id,
                'is_featured' => true,
                'sort_order' => 1,
                'tech' => ['Laravel', 'PHP', 'Vue.js', 'Inertia', 'TypeScript', 'PostgreSQL', 'Tailwind CSS'],
            ],
            [
                'name' => 'Gift Event',
                'slug' => 'gift-event',
                'client' => 'Gift Event',
                'year' => 2026,
                'github_url' => 'https://github.com/Amikisawani/gift-event',
                'excerpt' => 'Site officiel d’une maison d’événementiel : décoration, traiteur et protocole.',
                'description' => "Gift Event est un site Next.js (App Router, TypeScript, Tailwind) pour une maison d’événementiel. Le dépôt décrit un site de présentation avec formulaires de devis et de contact, bouton d’appel et WhatsApp.",
                'problem' => "Une maison d’événementiel a besoin d’une vitrine qui montre le métier (décor, réception, protocole) et qui convertit une visite en demande, sans dépendre uniquement des réseaux sociaux.",
                'solution' => "Le site structure l’offre, les visuels (dossier media du projet) et les prises de contact. Les demandes peuvent transiter par un service d’e-mail ; à défaut, elles sont journalisées côté serveur.",
                'outcome' => "Une présence web cohérente avec le métier, prête à recevoir des demandes de devis. Aucun volume de leads n’est revendiqué ici.",
                'category_id' => $vitrine?->id,
                'is_featured' => true,
                'sort_order' => 2,
                'tech' => ['Next.js', 'React', 'TypeScript', 'Tailwind CSS'],
            ],
            [
                'name' => 'HAYYAT',
                'slug' => 'hayyat',
                'client' => 'HAYYAT',
                'year' => 2026,
                'github_url' => 'https://github.com/Amikisawani/hayyat-entreprise',
                'excerpt' => 'Site institutionnel bilingue pour une entreprise énergétique orientée ressources pétrolières, négoce et connexions de marché.',
                'description' => "HAYYAT est un site Next.js institutionnel, avec internationalisation anglais / français (next-intl). Le contenu métier vit dans des fichiers de données ; le README du dépôt insiste pour ne pas inventer de chiffres.",
                'problem' => "Une entreprise énergétique a besoin d’une vitrine institutionnelle crédible, dans plus d’une langue, sans sur-promettre des indicateurs non confirmés.",
                'solution' => "Le site sépare données métier et textes d’interface. La stack est Next.js, TypeScript, Tailwind, next/image. L’envoi d’e-mails est prévu via les outils du dépôt (Nodemailer / Resend) lorsque les clés sont configurées.",
                'outcome' => "Une base corporate sobre et traduite. Les performances marché ou volumes d’activité ne sont pas indiqués : ils ne sont pas documentés comme faits établis.",
                'category_id' => $corporate?->id,
                'is_featured' => true,
                'sort_order' => 3,
                'tech' => ['Next.js', 'React', 'TypeScript', 'Tailwind CSS'],
            ],
            [
                'name' => 'DocsAdmin',
                'slug' => 'docsadmin',
                'year' => 2026,
                'github_url' => 'https://github.com/Amikisawani/docsadmin',
                'excerpt' => 'Application Laravel de gestion documentaire : archives, workflows, signatures, modèles et publipostage.',
                'description' => "DocsAdmin est une application Laravel 13 organisée par domaines (documents, archives, workflows, signatures, modèles, publipostage, départements, utilisateurs). Le dépôt inclut PDF, génération Word, QR codes, journal d’activité et permissions.",
                'problem' => "Les organisations accumulent des documents sans circuit clair : qui rédige, qui valide, qui archive, comment retracer une version.",
                'solution' => "L’application structure ces étapes en domaines métier, avec authentification, notifications et outils de génération documentaire (PDF, Word, QR). Scout, Reverb et Telescope font partie de la stack technique du dépôt.",
                'outcome' => "Un socle d’administration documentaire, pensé pour évoluer. Le nom des organisations clientes n’est pas publié dans le dépôt public ; il n’est donc pas affiché ici.",
                'category_id' => $metier?->id,
                'is_featured' => true,
                'sort_order' => 4,
                'tech' => ['Laravel', 'PHP', 'MySQL'],
            ],
            [
                'name' => 'Glo-Services',
                'slug' => 'glo-services',
                'client' => 'Glo-Services',
                'year' => 2025,
                'github_url' => 'https://github.com/Amikisawani/glo-service-site',
                'excerpt' => 'Site vitrine pour une maison de services événementiels : cuisine, accueil / protocole, bar et galerie.',
                'description' => "Glo-Services est un site HTML/CSS public présentant une offre événementielle (cuisine, protocole, cocktails) avec galerie et coordonnées. Les contacts publiés sur le site d’origine incluent des numéros au Congo et en Angola, et une page Facebook.",
                'problem' => "L’offre (tarifs de protocole, formules bar, conditions cuisine) devait être lisible en ligne, y compris sur téléphone, avec un menu accessible.",
                'solution' => "Un site statique, léger, avec navigation mobile, sections d’offre et prise de contact par téléphone. Pas de CMS dans cette version : le contenu est dans les pages.",
                'outcome' => "Une vitrine en ligne consultable, alignée sur l’offre décrite par Glo-Services. Aucun chiffre d’affaires n’est associé à cette réalisation dans les sources publiques.",
                'category_id' => $vitrine?->id,
                'is_featured' => true,
                'sort_order' => 5,
                'tech' => ['JavaScript'],
            ],
        ];

        foreach ($projects as $item) {
            $tech = $item['tech'];
            unset($item['tech']);
            $project = Project::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [...$item, 'status' => ContentStatus::Published]
            );
            $ids = Technology::query()->whereIn('name', $tech)->pluck('id');
            $project->technologies()->sync($ids);
        }
    }

    private function article(): void
    {
        $category = Category::query()->where('slug', 'produit-architecture')->first();

        Article::query()->updateOrCreate(
            ['slug' => 'construire-un-logiciel-de-gestion-sans-surpromettre'],
            [
                'title' => 'Construire un logiciel de gestion sans surpromettre',
                'excerpt' => 'Ce que Manolya Pharma et DocsAdmin ont en commun : partir du flux réel, documenter ce qui existe, et laisser les chiffres non vérifiés hors du discours commercial.',
                'content' => '<p>Un logiciel de gestion n’est pas une landing page avec des cartes. Il commence par une question simple : qui fait quoi, à quel moment, avec quelle donnée.</p><p>Sur Manolya Pharma, le dépôt décrit des modules précis — ventes, lots, FEFO, achats, inventaires. Sur DocsAdmin, ce sont les archives, les workflows et les signatures. Dans les deux cas, la stack (Laravel, permissions, journaux) sert le métier, elle ne le remplace pas.</p><p>Cette approche guide aussi ce site : si un résultat n’est pas documenté, il n’est pas inventé. Mieux vaut une étude de cas incomplète qu’un argument mensonger.</p>',
                'author' => 'HamilTech',
                'status' => ContentStatus::Published,
                'published_at' => now(),
                'category_id' => $category?->id,
                'seo_title' => 'Logiciels de gestion : partir du métier',
                'seo_description' => 'Comment HamilTech aborde les applications métier : flux réel, stack au service du processus, et absence de chiffres inventés.',
            ]
        );
    }
}
