# TrackMusic - Plateforme de Vente de Contenu Numérique

## 📋 Vue d'ensemble

TrackMusic est une plateforme où les artistes peuvent publier et vendre leurs œuvres numériques (musique, vidéos, ebooks) et les utilisateurs peuvent les acheter et les consommer.

## 🎯 Fonctionnalités principales

- ✅ **Authentification multi-rôles** : Utilisateurs, Artistes, Administrateurs
- ✅ **Catalogue de contenu** : Musique, vidéos, ebooks avec recherche et filtres
- ✅ **Système de paiement flexible** : Mobile Money (MTN, Orange, Wave) + Stripe
- ✅ **Upload sécurisé** : Gestion de fichiers avec stockage S3
- ✅ **Streaming de previews** : Extraits gratuits limités
- ✅ **Téléchargement sécurisé** : URLs signées temporaires
- ✅ **Backoffice artiste** : Gestion du contenu et statistiques de ventes
- ✅ **Backoffice admin** : Validation, modération, gestion des transactions
- ✅ **Analytics** : Statistiques de ventes et revenus
- ✅ **Facturation** : Tickets de transaction et historique

## 🛠️ Stack technique

- **Backend** : Laravel 12 (PHP 8.2+)
- **Frontend** : Blade + Alpine.js + Tailwind CSS
- **Base de données** : SQLite (dev) / MySQL ou PostgreSQL (prod)
- **Stockage** : Local (dev) / AWS S3 (prod)
- **Cache** : Redis (optionnel)
- **Queue** : Base de données / Redis
- **Paiement** : Architecture modulaire (Mobile Money, Stripe)

## 📦 Dépendances requises

### Packages PHP (Composer)

```json
{
    "require": {
        "php": "^8.2",
        "laravel/framework": "^12.0",
        "laravel/sanctum": "^4.0",
        "laravel/tinker": "^2.10",
        "spatie/laravel-permission": "^6.0",
        "spatie/laravel-medialibrary": "^11.0",
        "intervention/image": "^3.0",
        "league/flysystem-aws-s3-v3": "^3.0",
        "guzzlehttp/guzzle": "^7.8",
        "barryvdh/laravel-dompdf": "^3.0",
        "maatwebsite/excel": "^3.1"
    },
    "require-dev": {
        "laravel/telescope": "^5.0",
        "barryvdh/laravel-debugbar": "^3.13",
        "fakerphp/faker": "^1.23",
        "laravel/pint": "^1.24",
        "mockery/mockery": "^1.6",
        "nunomaduro/collision": "^8.6",
        "phpunit/phpunit": "^11.5"
    }
}
```

### Packages NPM (Frontend)

```json
{
    "devDependencies": {
        "alpinejs": "^3.13",
        "autoprefixer": "^10.4.19",
        "axios": "^1.6.4",
        "laravel-vite-plugin": "^1.0",
        "postcss": "^8.4.35",
        "tailwindcss": "^3.4.1",
        "vite": "^5.0"
    },
    "dependencies": {
        "@alpinejs/persist": "^3.13",
        "chart.js": "^4.4.0",
        "lucide": "^0.350.0"
    }
}
```

## 🚀 Installation

### 1. Cloner et installer les dépendances

```bash
# Cloner le repository (ou utiliser le projet existant)
cd c:/laragon/www/trackmusic

# Installer les dépendances PHP
composer install

# Installer les dépendances NPM
npm install
```

### 2. Configuration de l'environnement

```bash
# Copier le fichier d'environnement (si pas déjà fait)
cp .env.example .env

# Générer la clé d'application
php artisan key:generate

# Créer le lien symbolique pour le stockage
php artisan storage:link
```

### 3. Configuration du fichier .env

```env
APP_NAME=TrackMusic
APP_ENV=local
APP_URL=http://localhost:8000

# Base de données
DB_CONNECTION=sqlite
# Ou pour MySQL/PostgreSQL :
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=trackmusic
# DB_USERNAME=root
# DB_PASSWORD=

# Stockage (local en dev, S3 en prod)
FILESYSTEM_DISK=local
# Pour S3 :
# FILESYSTEM_DISK=s3
# AWS_ACCESS_KEY_ID=your-key
# AWS_SECRET_ACCESS_KEY=your-secret
# AWS_DEFAULT_REGION=us-east-1
# AWS_BUCKET=trackmusic-storage

# Email
MAIL_MAILER=log
# Pour production :
# MAIL_MAILER=smtp
# MAIL_HOST=smtp.mailtrap.io
# MAIL_PORT=2525
# MAIL_USERNAME=null
# MAIL_PASSWORD=null

# Paiement (Sandbox en dev)
PAYMENT_CURRENCY=XOF
PLATFORM_COMMISSION=15

MTN_ENABLED=false
MTN_API_KEY=
MTN_API_SECRET=
MTN_ENV=sandbox

ORANGE_ENABLED=false
ORANGE_MERCHANT_KEY=
ORANGE_ENV=sandbox

WAVE_ENABLED=false
WAVE_API_KEY=
WAVE_ENV=sandbox

STRIPE_ENABLED=false
STRIPE_KEY=
STRIPE_SECRET=
STRIPE_WEBHOOK_SECRET=
```

### 4. Exécuter les migrations

```bash
# Créer la base de données et exécuter les migrations
php artisan migrate

# (Optionnel) Remplir avec des données de test
php artisan db:seed
```

### 5. Lancer l'application

```bash
# Démarrer le serveur de développement
php artisan serve

# Dans un autre terminal, compiler les assets
npm run dev

# (Optionnel) Lancer les workers de queue
php artisan queue:work
```

L'application sera accessible à : http://localhost:8000

## 📁 Structure du projet

```
trackmusic/
├── app/
│   ├── Console/           # Commandes artisan
│   ├── Contracts/         # Interfaces (PaymentProvider, etc.)
│   ├── Events/            # Événements (WorkPurchased, etc.)
│   ├── Exceptions/        # Exceptions personnalisées
│   ├── Http/
│   │   ├── Controllers/   # Contrôleurs
│   │   │   ├── Admin/    # Backoffice admin
│   │   │   ├── Artist/   # Backoffice artiste
│   │   │   └── Webhook/  # Webhooks de paiement
│   │   ├── Middleware/    # Middlewares personnalisés
│   │   └── Requests/      # Form requests
│   ├── Jobs/              # Jobs de queue
│   ├── Models/            # Modèles Eloquent
│   ├── Notifications/     # Notifications
│   ├── Policies/          # Policies d'autorisation
│   ├── Providers/         # Service providers
│   └── Services/          # Services métier
│       ├── PaymentService.php
│       ├── FileService.php
│       ├── AnalyticsService.php
│       └── Providers/     # Providers de paiement
│           ├── MtnMomoProvider.php
│           ├── OrangeMoneyProvider.php
│           ├── WaveProvider.php
│           └── StripeProvider.php
├── bootstrap/
├── config/
│   ├── payment.php        # Configuration paiements
│   └── uploads.php        # Configuration uploads
├── database/
│   ├── factories/
│   ├── migrations/        # Migrations de BDD
│   └── seeders/           # Seeders
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── admin/         # Vues admin
│       ├── artist/        # Vues artiste
│       ├── auth/          # Authentification
│       ├── catalog/       # Catalogue public
│       ├── checkout/      # Processus d'achat
│       ├── emails/        # Templates email
│       ├── layouts/       # Layouts
│       ├── legal/         # Pages légales
│       └── profile/       # Profil utilisateur
├── routes/
│   ├── web.php           # Routes web
│   ├── api.php           # Routes API
│   └── console.php       # Commandes console
├── storage/
│   ├── app/
│   │   ├── private/      # Fichiers privés (œuvres)
│   │   └── public/       # Fichiers publics (avatars, covers)
│   ├── framework/
│   └── logs/
├── tests/
│   ├── Feature/
│   └── Unit/
├── ARCHITECTURE.md        # Documentation architecture
├── SPECIFICATIONS_TECHNIQUES.md  # Spécifications
└── README_TRACKMUSIC.md   # Ce fichier
```

## 🔑 Comptes par défaut (après seeding)

```
Admin :
Email: admin@trackmusic.com
Password: password

Artiste (approuvé) :
Email: artist@trackmusic.com
Password: password

Utilisateur régulier :
Email: user@trackmusic.com
Password: password
```

## 🧪 Tests

```bash
# Exécuter tous les tests
php artisan test

# Tests spécifiques
php artisan test --filter=PaymentTest
php artisan test --filter=WorkUploadTest

# Tests avec couverture
php artisan test --coverage
```

## 📊 Commandes artisan personnalisées

```bash
# Générer les previews pour toutes les œuvres
php artisan works:generate-previews

# Calculer et créer les paiements des artistes
php artisan artists:process-payouts

# Nettoyer les transactions expirées
php artisan transactions:cleanup

# Synchroniser les analytics
php artisan analytics:sync
```

## 🔒 Sécurité

### Bonnes pratiques implémentées

- ✅ CSRF protection sur tous les formulaires
- ✅ Validation côté serveur de tous les inputs
- ✅ Hachage sécurisé des mots de passe (bcrypt)
- ✅ URLs signées pour téléchargements
- ✅ Rate limiting sur authentification et API
- ✅ Protection contre les injections SQL (Eloquent)
- ✅ Validation des signatures webhook
- ✅ Fichiers uploadés stockés hors du public_path
- ✅ Sanitisation des entrées utilisateur
- ✅ HTTPS obligatoire en production

### Variables sensibles à sécuriser

Ne jamais commiter ces informations :
- Clés API de paiement (MTN, Orange, Wave, Stripe)
- Credentials AWS S3
- Credentials SMTP
- APP_KEY

## 🚀 Déploiement en production

### Checklist avant déploiement

- [ ] Configurer `.env` pour production
- [ ] Définir `APP_ENV=production`
- [ ] Définir `APP_DEBUG=false`
- [ ] Configurer base de données MySQL/PostgreSQL
- [ ] Configurer AWS S3 pour le stockage
- [ ] Configurer service email (SendGrid, Mailgun)
- [ ] Activer les paiements réels (clés production)
- [ ] Configurer HTTPS avec certificat SSL
- [ ] Optimiser l'application : `php artisan optimize`
- [ ] Compiler les assets : `npm run build`
- [ ] Configurer les backups automatiques
- [ ] Configurer les workers de queue
- [ ] Mettre en place monitoring (Telescope en prod)

### Commandes de déploiement

```bash
# Mettre en mode maintenance
php artisan down

# Mettre à jour le code
git pull origin main

# Installer/mettre à jour les dépendances
composer install --no-dev --optimize-autoloader
npm ci

# Compiler les assets
npm run build

# Migrations de BDD
php artisan migrate --force

# Optimisations
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Redémarrer les workers
php artisan queue:restart

# Sortir du mode maintenance
php artisan up
```

## 📈 Performance

### Optimisations recommandées

1. **Cache** :
   - Activer Redis pour sessions et cache
   - Cache des routes : `php artisan route:cache`
   - Cache des vues : `php artisan view:cache`
   - Cache des configurations : `php artisan config:cache`

2. **Base de données** :
   - Index sur colonnes de recherche
   - Eager loading pour éviter N+1
   - Utiliser les chunks pour gros datasets

3. **Assets** :
   - CDN pour fichiers statiques
   - Compression gzip/brotli
   - Lazy loading des images
   - Minification CSS/JS

4. **Queue** :
   - Traiter les tâches lourdes en asynchrone
   - Génération de previews
   - Envoi d'emails
   - Traitement de webhooks

## 🐛 Debugging

### Outils disponibles

- **Laravel Telescope** : `/telescope` (en dev)
  - Monitoring des requêtes
  - Suivi des jobs
  - Logs en temps réel

- **Laravel Debugbar** : Barre de debug en bas de page
  - Requêtes SQL
  - Performance
  - Vues chargées

- **Logs** : `storage/logs/laravel.log`

### Commandes utiles

```bash
# Vider tous les caches
php artisan optimize:clear

# Voir les routes
php artisan route:list

# Accéder au REPL
php artisan tinker

# Voir les jobs en échec
php artisan queue:failed

# Retenter un job échoué
php artisan queue:retry {id}
```

## 📚 Documentation

- [Architecture complète](ARCHITECTURE.md)
- [Spécifications techniques](SPECIFICATIONS_TECHNIQUES.md)
- [Documentation Laravel 12](https://laravel.com/docs/12.x)

## 🤝 Contribution

### Workflow de développement

1. Créer une branche pour la fonctionnalité
2. Développer et tester
3. Créer une pull request
4. Review du code
5. Merge vers main

### Standards de code

- PSR-12 pour PHP
- ESLint pour JavaScript
- Tests unitaires obligatoires pour services critiques
- Documentation des méthodes complexes

## 📝 Changelog

### Version 1.0.0 (En cours)
- ✅ Architecture de base
- ✅ Système d'authentification multi-rôles
- ✅ Gestion des fichiers
- 🔄 Système de paiement (en cours)
- 🔄 Backoffice artiste (en cours)
- 🔄 Backoffice admin (en cours)

## 📞 Support

Pour toute question ou problème :
- Créer une issue sur GitHub
- Contacter l'équipe de développement

## 📄 Licence

Ce projet est sous licence MIT.

---

**TrackMusic** - Plateforme de vente de contenu numérique pour artistes