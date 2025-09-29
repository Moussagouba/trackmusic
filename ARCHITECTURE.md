# Architecture de la Plateforme TrackMusic

## Vue d'ensemble du projet

**Objectif** : Créer une plateforme de vente de contenu numérique où les artistes peuvent publier leurs œuvres (musique, vidéos, ebooks) et les utilisateurs peuvent les acheter et les consommer.

**Stack technique** :
- **Backend** : Laravel 12 (PHP 8.2+)
- **Base de données** : SQLite (développement) / MySQL ou PostgreSQL (production)
- **Frontend** : Blade + Alpine.js + Tailwind CSS
- **Stockage** : Local (dev) / AWS S3 (production)
- **Paiement** : Architecture flexible pour Mobile Money (MTN, Orange, Airtel, Wave) + Stripe/PayPal

---

## 1. Architecture des rôles et permissions

### 1.1 Types d'utilisateurs

```
┌─────────────────────────────────────────────────────────┐
│                    User (Base)                          │
│  - id, name, email, phone, password                     │
│  - email_verified_at, phone_verified_at                 │
│  - role: enum(user, artist, admin)                      │
└─────────────────────────────────────────────────────────┘
           │                  │                  │
           ▼                  ▼                  ▼
    ┌──────────┐      ┌──────────┐      ┌──────────┐
    │   User   │      │  Artist  │      │  Admin   │
    │ régulier │      │          │      │          │
    └──────────┘      └──────────┘      └──────────┘
```

**Utilisateur régulier** :
- Parcourir le catalogue
- Acheter et télécharger du contenu
- Gérer sa bibliothèque personnelle
- Consulter son historique d'achats

**Artiste** :
- Tout ce que fait un utilisateur régulier
- Uploader et gérer ses œuvres
- Fixer les prix de ses créations
- Consulter ses statistiques de ventes
- Gérer ses revenus
- Statut de validation (pending, approved, rejected)

**Administrateur** :
- Tout ce que font les autres rôles
- Valider/rejeter les demandes d'artistes
- Modérer le contenu
- Gérer les transactions litigieuses
- Consulter les analytics globales
- Gérer les utilisateurs

### 1.2 Système de permissions

Utilisation de **Laravel Gates** et **Policies** :

```php
// Gates principaux
Gate::define('upload-content', fn($user) => $user->isApprovedArtist());
Gate::define('moderate-content', fn($user) => $user->isAdmin());
Gate::define('view-analytics', fn($user) => $user->isArtistOrAdmin());
Gate::define('manage-payments', fn($user) => $user->isAdmin());
```

---

## 2. Architecture de la base de données

### 2.1 Schéma relationnel

```mermaid
erDiagram
    users ||--o{ artist_profiles : has
    users ||--o{ purchases : makes
    users ||--o{ transactions : initiates
    
    artist_profiles ||--o{ works : creates
    artist_profiles ||--o{ payouts : receives
    
    works ||--o{ work_files : contains
    works ||--o{ purchases : sold_in
    works ||--o{ work_categories : belongs_to
    
    categories ||--o{ work_categories : has
    
    purchases ||--|| transactions : has
    purchases ||--o{ downloads : generates
    
    transactions ||--|| payment_methods : uses
```

### 2.2 Tables principales

#### **users**
```sql
- id (PK)
- name
- email (unique)
- phone (unique, nullable)
- email_verified_at
- phone_verified_at
- password
- role (enum: user, artist, admin)
- avatar
- bio (text, nullable)
- remember_token
- timestamps
```

#### **artist_profiles**
```sql
- id (PK)
- user_id (FK -> users)
- stage_name
- bio (text)
- website
- social_links (json)
- status (enum: pending, approved, rejected)
- approved_at
- approved_by (FK -> users)
- rejection_reason (text, nullable)
- commission_rate (decimal, default 0.15) -- 15% plateforme
- timestamps
```

#### **categories**
```sql
- id (PK)
- name
- slug (unique)
- type (enum: music, video, ebook)
- icon
- description
- timestamps
```

#### **works**
```sql
- id (PK)
- artist_id (FK -> artist_profiles)
- title
- slug (unique)
- description (text)
- type (enum: music, video, ebook)
- price (decimal)
- preview_url (pour streaming gratuit)
- cover_image
- metadata (json) -- durée, format, taille, etc.
- status (enum: draft, published, suspended)
- published_at
- downloads_count (default 0)
- purchases_count (default 0)
- timestamps
- soft_deletes
```

#### **work_files**
```sql
- id (PK)
- work_id (FK -> works)
- file_type (enum: main, preview, cover)
- file_name
- file_path
- file_size (bytes)
- mime_type
- duration (pour audio/vidéo, nullable)
- timestamps
```

#### **work_categories**
```sql
- work_id (FK -> works)
- category_id (FK -> categories)
- timestamps
-- Clé primaire composite (work_id, category_id)
```

#### **purchases**
```sql
- id (PK)
- user_id (FK -> users)
- work_id (FK -> works)
- transaction_id (FK -> transactions)
- price_paid (decimal)
- currency (default: XOF ou USD)
- purchased_at
- timestamps
```

#### **downloads**
```sql
- id (PK)
- purchase_id (FK -> purchases)
- user_id (FK -> users)
- work_id (FK -> works)
- ip_address
- user_agent
- downloaded_at
- timestamps
```

#### **transactions**
```sql
- id (PK)
- user_id (FK -> users)
- reference (unique) -- ex: TRX-2024-XXXXX
- amount (decimal)
- currency
- payment_method_id (FK -> payment_methods)
- payment_provider (enum: mtn, orange, wave, stripe, etc.)
- provider_transaction_id
- status (enum: pending, completed, failed, refunded)
- payment_data (json) -- données spécifiques au provider
- paid_at
- timestamps
```

#### **payment_methods**
```sql
- id (PK)
- name (ex: MTN Mobile Money)
- slug (ex: mtn_momo)
- provider (ex: mtn, orange, stripe)
- logo
- is_active (boolean)
- config (json) -- API keys, endpoints, etc.
- supported_currencies (json)
- timestamps
```

#### **payouts**
```sql
- id (PK)
- artist_id (FK -> artist_profiles)
- amount (decimal)
- currency
- period_start
- period_end
- status (enum: pending, processing, completed, failed)
- payment_details (json)
- paid_at
- timestamps
```

#### **refunds**
```sql
- id (PK)
- transaction_id (FK -> transactions)
- purchase_id (FK -> purchases)
- amount (decimal)
- reason (text)
- status (enum: pending, approved, rejected, processed)
- processed_at
- processed_by (FK -> users)
- timestamps
```

---

## 3. Architecture du système de paiement

### 3.1 Design pattern : Strategy Pattern

```php
// Interface commune pour tous les providers
interface PaymentProviderInterface {
    public function initiate(Transaction $transaction): PaymentResponse;
    public function verify(string $reference): PaymentStatus;
    public function refund(Transaction $transaction): RefundResponse;
    public function getPaymentUrl(Transaction $transaction): string;
}

// Implémentations concrètes
class MtnMomoProvider implements PaymentProviderInterface { ... }
class OrangeMoneyProvider implements PaymentProviderInterface { ... }
class WaveProvider implements PaymentProviderInterface { ... }
class StripeProvider implements PaymentProviderInterface { ... }
```

### 3.2 Flux de paiement

```mermaid
sequenceDiagram
    participant U as Utilisateur
    participant C as Controller
    participant PS as PaymentService
    participant PP as PaymentProvider
    participant API as API Externe
    participant W as Webhook
    
    U->>C: Initier achat
    C->>PS: createTransaction()
    PS->>PP: initiate()
    PP->>API: Requête paiement
    API-->>PP: URL/Code paiement
    PP-->>PS: PaymentResponse
    PS-->>C: Transaction créée
    C-->>U: Redirection vers paiement
    
    U->>API: Confirme paiement
    API->>W: Notification webhook
    W->>PS: verifyPayment()
    PS->>PP: verify()
    PP->>API: Vérification
    API-->>PP: Statut
    PP-->>PS: PaymentStatus
    PS->>PS: Créer Purchase
    PS->>PS: Notifier utilisateur
```

### 3.3 Webhooks et sécurité

- **Signature de webhook** : Vérification HMAC pour chaque provider
- **Idempotence** : Utiliser `provider_transaction_id` unique
- **Retry mechanism** : Queue jobs pour les webhooks échoués
- **Timeout** : 15 minutes max pour un paiement pending

---

## 4. Architecture du système de fichiers

### 4.1 Structure de stockage

```
storage/
├── app/
│   ├── public/               # Fichiers publics (avatars, covers)
│   │   ├── avatars/
│   │   └── covers/
│   └── private/              # Fichiers protégés (achats)
│       ├── works/
│       │   ├── music/
│       │   ├── videos/
│       │   └── ebooks/
│       └── previews/
│           ├── audio/
│           └── video/
```

### 4.2 Gestion des uploads

**Contraintes** :
- Musique : MP3, WAV, FLAC (max 100MB)
- Vidéo : MP4, MOV, AVI (max 500MB)
- Ebook : PDF, EPUB (max 50MB)
- Images : JPG, PNG, WEBP (max 5MB)

**Processus d'upload** :

```mermaid
flowchart TD
    A[Upload fichier] --> B{Validation}
    B -->|Échec| C[Erreur utilisateur]
    B -->|Succès| D[Stockage temporaire]
    D --> E[Traitement asynchrone]
    E --> F[Génération preview]
    E --> G[Compression/optimisation]
    E --> H[Upload vers S3]
    F --> I[Stockage final]
    G --> I
    H --> I
    I --> J[Mise à jour BDD]
```

### 4.3 Téléchargement sécurisé

**URLs signées temporaires** :

```php
// Génération d'URL temporaire (valide 1h)
$url = Storage::temporaryUrl(
    'private/works/music/song.mp3',
    now()->addHour(),
    ['ResponseContentDisposition' => 'attachment']
);
```

**Contrôle d'accès** :
1. Vérifier l'achat dans la table `purchases`
2. Générer URL signée avec expiration
3. Logger le téléchargement dans `downloads`
4. Limiter le nombre de téléchargements simultanés (max 3)

### 4.4 Streaming sécurisé

**Pour les previews** :
- Fichiers audio : premiers 30 secondes
- Fichiers vidéo : premiers 60 secondes
- Qualité réduite (bitrate inférieur)

**Implémentation** :
```php
// Range requests pour streaming progressif
return response()->file($path, [
    'Content-Type' => $mimeType,
    'Accept-Ranges' => 'bytes',
    'Cache-Control' => 'no-cache, must-revalidate',
]);
```

---

## 5. Architecture des interfaces

### 5.1 Frontend public

**Pages principales** :
- `/` - Accueil avec top œuvres et catégories
- `/catalog` - Catalogue complet avec filtres
- `/works/{slug}` - Page détail d'une œuvre
- `/artists` - Liste des artistes
- `/artists/{slug}` - Profil artiste
- `/cart` - Panier
- `/checkout` - Processus de paiement
- `/library` - Bibliothèque utilisateur (après connexion)
- `/legal/*` - Pages légales (CGU, politique, FAQ)

### 5.2 Backoffice artiste

**Routes** : `/artist/*`

**Sections** :
- **Dashboard** : Statistiques de ventes, revenus, top œuvres
- **Mes œuvres** : Liste, édition, création
- **Upload** : Interface d'upload avec drag & drop
- **Revenus** : Historique des paiements, solde actuel
- **Profil** : Gestion du profil artiste

### 5.3 Backoffice admin

**Routes** : `/admin/*`

**Sections** :
- **Dashboard** : Analytics globales
- **Artistes** : Validation, suspension, statistiques
- **Œuvres** : Modération, suppression
- **Transactions** : Suivi, résolution de litiges
- **Utilisateurs** : Gestion, bannissement
- **Paramètres** : Configuration des moyens de paiement
- **Commissions** : Gestion des taux

---

## 6. Système d'analytics

### 6.1 Métriques à suivre

**Pour les artistes** :
- Nombre de ventes par œuvre
- Revenus totaux et par période
- Top 5 des œuvres les plus vendues
- Évolution des ventes (graphique)
- Taux de conversion (vues → achats)

**Pour les admins** :
- Ventes globales
- Revenus plateforme
- Nombre d'utilisateurs actifs
- Top artistes
- Top œuvres
- Taux de réussite des paiements

### 6.2 Implémentation

**Table analytics** :
```sql
- id (PK)
- trackable_type (work, artist, global)
- trackable_id
- metric (views, purchases, downloads, revenue)
- value (decimal/integer)
- period (date)
- metadata (json)
- timestamps
```

**Agrégation quotidienne** :
- Job planifié qui calcule les métriques quotidiennes
- Utiliser Laravel Telescope pour le debugging
- Cache Redis pour les données fréquemment consultées

---

## 7. Système de notifications

### 7.1 Événements et notifications

**Événements principaux** :
- `WorkPurchased` → Email utilisateur + email artiste
- `PaymentSuccessful` → Email + SMS (optionnel)
- `ArtistApproved` → Email artiste
- `WorkPublished` → Notification followers (future feature)
- `RefundProcessed` → Email utilisateur

**Canaux** :
- Email (prioritaire)
- SMS (optionnel, pour confirmations de paiement)
- Base de données (notifications in-app)

### 7.2 Templates email

**Structure** :
```
resources/views/emails/
├── purchase-confirmation.blade.php
├── artist-approved.blade.php
├── payment-success.blade.php
├── refund-processed.blade.php
└── layouts/
    └── email.blade.php
```

---

## 8. Sécurité et performance

### 8.1 Mesures de sécurité

**Authentification** :
- Laravel Sanctum pour API
- Vérification email obligatoire
- Vérification téléphone optionnelle (SMS OTP)
- Rate limiting sur login (5 tentatives/minute)

**Protection des fichiers** :
- URLs signées avec expiration
- Middleware de vérification d'achat
- Watermarking pour previews vidéo (optionnel)
- Protection CSRF sur tous les formulaires

**Paiements** :
- Validation des montants côté serveur
- Vérification des signatures webhook
- Logs détaillés de toutes les transactions
- Detection de fraude basique (IP, user-agent)

### 8.2 Optimisations

**Cache** :
- Cache des pages catalogue (5 minutes)
- Cache des profils artistes (10 minutes)
- Cache des statistiques (1 heure)
- Cache Redis pour les sessions

**Base de données** :
- Index sur les colonnes de recherche
- Eager loading pour éviter N+1
- Pagination des résultats (20 items/page)
- Queue jobs pour tâches lourdes

**Assets** :
- Minification CSS/JS avec Vite
- Lazy loading des images
- CDN pour les assets publics
- Compression gzip activée

---

## 9. Intégrations tierces

### 9.1 Stockage (AWS S3)

**Configuration** :
```php
// config/filesystems.php
's3' => [
    'driver' => 's3',
    'key' => env('AWS_ACCESS_KEY_ID'),
    'secret' => env('AWS_SECRET_ACCESS_KEY'),
    'region' => env('AWS_DEFAULT_REGION'),
    'bucket' => env('AWS_BUCKET'),
    'url' => env('AWS_URL'),
    'visibility' => 'private', // Fichiers privés par défaut
]
```

**Buckets recommandés** :
- `trackmusic-public` : Avatars, covers (public)
- `trackmusic-private` : Œuvres achetées (privé)
- `trackmusic-previews` : Extraits (public, cache long)

### 9.2 Paiements Mobile Money

**APIs à intégrer** :
- MTN Mobile Money API
- Orange Money API (OMCOREAPIS)
- Wave API
- Stripe (cartes bancaires)

**Packages recommandés** :
- `bmatovu/laravel-mobile-money` (MTN, Airtel)
- Custom implementation pour Orange/Wave
- `laravel/cashier` pour Stripe

---

## 10. Déploiement et environnements

### 10.1 Environnements

**Développement** :
- SQLite local
- Stockage local (storage/app)
- Mailtrap pour emails
- Paiements en mode sandbox

**Production** :
- MySQL/PostgreSQL
- AWS S3 pour fichiers
- Service email transactionnel (SendGrid/Mailgun)
- Paiements réels avec API keys production

### 10.2 CI/CD

**Tests automatisés** :
- Tests unitaires (Models, Services)
- Tests feature (Controllers, Routes)
- Tests de paiement (mocks)

**Déploiement** :
- GitHub Actions ou GitLab CI
- Déploiement sur VPS ou Forge
- Backups automatiques quotidiens

---

## 11. Roadmap d'implémentation

### Phase 1 : Fondations (Semaines 1-2)
- Configuration environnement
- Architecture BDD + migrations
- Système d'authentification multi-rôles
- Interface de base (layouts, navigation)

### Phase 2 : Gestion du contenu (Semaines 3-4)
- Upload et gestion des fichiers
- CRUD des œuvres
- Système de catégories
- Génération de previews

### Phase 3 : Catalogue public (Semaine 5)
- Pages publiques
- Recherche et filtres
- Pages détail
- Système de streaming preview

### Phase 4 : Paiements (Semaines 6-7)
- Abstraction paiement
- Intégration Mobile Money
- Webhooks et vérifications
- Gestion des transactions

### Phase 5 : Backoffices (Semaines 8-9)
- Backoffice artiste complet
- Backoffice admin
- Analytics et statistiques
- Gestion des revenus

### Phase 6 : Finitions (Semaine 10)
- Notifications email/SMS
- Pages légales
- Tests et optimisations
- Documentation utilisateur

---

## 12. Packages Laravel recommandés

```json
{
    "require": {
        "laravel/framework": "^12.0",
        "laravel/sanctum": "^4.0",
        "spatie/laravel-permission": "^6.0",
        "spatie/laravel-medialibrary": "^11.0",
        "intervention/image": "^3.0",
        "barryvdh/laravel-dompdf": "^3.0",
        "maatwebsite/excel": "^3.1",
        "guzzlehttp/guzzle": "^7.8"
    },
    "require-dev": {
        "laravel/telescope": "^5.0",
        "barryvdh/laravel-debugbar": "^3.13"
    }
}
```

---

## Conclusion

Cette architecture offre :
- ✅ **Flexibilité** : Système de paiement modulaire
- ✅ **Sécurité** : Protection des fichiers et transactions
- ✅ **Scalabilité** : Prêt pour S3 et CDN
- ✅ **Maintenabilité** : Code organisé avec design patterns
- ✅ **Performance** : Cache et optimisations

Prochaine étape : Valider cette architecture et passer en mode "Code" pour l'implémentation.