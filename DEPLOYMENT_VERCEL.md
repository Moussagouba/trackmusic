# 🚀 Déploiement TrackMusic sur Vercel

## ⚠️ **Important : Limitations de Vercel pour Laravel**

Vercel est optimisé pour les applications **frontend** et **serverless**, mais Laravel est une application PHP backend complète. Bien que possible, ce déploiement présente des **limitations importantes** :

### ❌ **Limitations majeures**
- **Base de données** : Vercel ne fournit pas de base de données persistante
- **Stockage de fichiers** : Limité à 100MB, pas adapté aux œuvres musicales/vidéos
- **Performance** : Cold starts pour les fonctions serverless
- **Durée d'exécution** : Maximum 30 secondes par requête
- **Migrations** : Difficile à exécuter automatiquement

### ✅ **Ce qui fonctionne**
- Pages statiques (catalogue, profils)
- API endpoints légers
- Authentification basique
- Interface utilisateur

### 💡 **Recommandations alternatives**
Pour une vraie application Laravel en production, préférez :
- **Railway** (Laravel optimisé)
- **Heroku** (Simple à déployer)
- **DigitalOcean App Platform**
- **AWS Elastic Beanstalk**
- **VPS classique** (Linode, Vultr, OVH)

---

## 📋 Prérequis

### 1. **Comptes requis**
- [Vercel](https://vercel.com) (gratuit)
- [PlanetScale](https://planetscale.com) (base de données MySQL gratuite)
- [AWS S3](https://aws.amazon.com/s3/) (stockage des fichiers)

### 2. **Configuration des services externes**

#### **PlanetScale (Base de données)**
```bash
# Créer une base de données
pscale database create trackmusic

# Créer une branche
pscale branch create trackmusic main

# Obtenir les credentials de connexion
pscale connect trackmusic main --port 3309
```

#### **AWS S3 (Stockage)**
```bash
# Créer un bucket S3
aws s3 mb s3://trackmusic-storage

# Configurer les permissions CORS
# (nécessaire pour les uploads depuis le navigateur)
```

---

## 🔧 Configuration

### 1. **Variables d'environnement**

Créez un fichier `.env.vercel` :

```env
# Application
APP_NAME=TrackMusic
APP_ENV=production
APP_DEBUG=false
APP_URL=https://trackmusic.vercel.app
APP_KEY=base64:YOUR_APP_KEY_HERE

# Base de données (PlanetScale)
DB_CONNECTION=mysql
DB_HOST=YOUR_PLANETSCALE_HOST
DB_PORT=3306
DB_DATABASE=YOUR_PLANETSCALE_DATABASE
DB_USERNAME=YOUR_PLANETSCALE_USERNAME
DB_PASSWORD=YOUR_PLANETSCALE_PASSWORD

# Cache & Sessions (Vercel KV recommandé)
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

# Stockage AWS S3
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=YOUR_AWS_KEY
AWS_SECRET_ACCESS_KEY=YOUR_AWS_SECRET
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=trackmusic-storage
AWS_USE_PATH_STYLE_ENDPOINT=false

# Email (pour les notifications)
MAIL_MAILER=log
# Ou utiliser Resend, SendGrid, etc.

# Paiement Wave
PAYMENT_CURRENCY=XOF
PLATFORM_COMMISSION=15
WAVE_ENABLED=true
WAVE_API_KEY=YOUR_WAVE_API_KEY
WAVE_API_SECRET=YOUR_WAVE_API_SECRET
WAVE_ENV=production
WAVE_WEBHOOK_SECRET=YOUR_WEBHOOK_SECRET
```

### 2. **Configuration Vercel**

Le fichier `vercel.json` est déjà configuré avec :
- Runtime PHP 8.1+
- Routes vers `public/index.php`
- Headers de sécurité
- Région Europe (fra1)

### 3. **Optimisations pour Vercel**

#### **Désactiver les fonctionnalités incompatibles**
```php
// config/app.php
'debug' => env('APP_DEBUG', false),

// config/database.php - Désactiver les migrations auto
'migrations' => env('DB_MIGRATIONS', false),

// config/queue.php - Utiliser sync au lieu de database
'default' => env('QUEUE_CONNECTION', 'sync'),
```

#### **Optimiser les assets**
```bash
# Compiler les assets pour la production
npm run build

# Laravel Mix/Vite produira des fichiers optimisés
```

---

## 🚀 Déploiement

### 1. **Via Vercel CLI**

```bash
# Installer Vercel CLI
npm install -g vercel

# Se connecter
vercel login

# Initialiser le projet
vercel

# Déployer
vercel --prod
```

### 2. **Via GitHub (Recommandé)**

```bash
# Pousser sur GitHub
git add .
git commit -m "Ready for Vercel deployment"
git push origin main

# Sur Vercel :
# 1. Importer le repo GitHub
# 2. Configurer les variables d'environnement
# 3. Déployer
```

### 3. **Migration de la base de données**

```bash
# Via PlanetScale CLI ou interface web
pscale shell trackmusic main

# Exécuter les migrations
php artisan migrate --force

# Peupler avec des données de test (optionnel)
php artisan db:seed
```

---

## 🔧 Post-déploiement

### 1. **Configuration des webhooks Wave**

```bash
# URL du webhook
https://trackmusic.vercel.app/api/webhooks/wave

# Configurer dans le dashboard Wave
# Secret : YOUR_WEBHOOK_SECRET
```

### 2. **Configuration du stockage S3**

```bash
# Créer les dossiers nécessaires
aws s3 cp . s3://trackmusic-storage/app/public/ --recursive --exclude "*" --include ".gitkeep"
aws s3 cp . s3://trackmusic-storage/app/private/ --recursive --exclude "*" --include ".gitkeep"
```

### 3. **Création du compte administrateur**

```bash
# Via Tinker (PlanetScale shell)
php artisan tinker

# Créer admin
User::create([
    'name' => 'Admin',
    'email' => 'admin@trackmusic.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
]);
```

---

## 🐛 Dépannage

### **Erreurs communes**

#### **Timeout (30 secondes)**
```
Solution : Optimiser les requêtes lentes, utiliser le cache
```

#### **Mémoire insuffisante**
```
Solution : Réduire la taille des images, optimiser les queries
```

#### **Base de données inaccessible**
```
Solution : Vérifier les credentials PlanetScale
```

#### **Uploads qui échouent**
```
Solution : Utiliser des URLs pré-signées S3
```

### **Logs Vercel**

```bash
# Voir les logs
vercel logs

# Logs en temps réel
vercel logs -f
```

---

## 📊 Monitoring

### **Métriques Vercel**
- Temps de réponse
- Taux d'erreur
- Utilisation des fonctions

### **Base de données PlanetScale**
- Requêtes lentes
- Utilisation du cache
- Performances générales

### **AWS S3**
- Utilisation du stockage
- Requêtes par seconde
- Coûts

---

## 💰 Coûts estimés

### **Gratuit**
- Vercel Hobby : 100GB bandwidth/mois
- PlanetScale : 1 base de données gratuite
- AWS S3 : 5GB gratuit + 20,000 requêtes

### **Payant (si dépassement)**
- Vercel Pro : ~$20/mois
- PlanetScale : ~$0-30/mois selon usage
- AWS S3 : ~$0.02/GB/mois

---

## 🔄 Alternatives recommandées

Pour une vraie application Laravel, considérez :

### **Railway** (⭐ Recommandé)
```bash
# Déploiement simple
npm install -g @railway/cli
railway login
railway init
railway up
```

### **Heroku**
```bash
# Procfile
web: vendor/bin/heroku-php-apache2 public/

# Déploiement
git push heroku main
```

### **DigitalOcean App Platform**
- Interface graphique
- Base de données incluse
- Déploiement automatique

---

## 📞 Support

Si vous rencontrez des problèmes :
1. Vérifiez les logs Vercel
2. Testez localement avec `php artisan serve`
3. Vérifiez la configuration des variables d'environnement
4. Consultez la documentation Vercel pour PHP

---

**⚠️ Note importante** : Ce déploiement sur Vercel est fonctionnel pour tester, mais pour une vraie application en production avec beaucoup d'utilisateurs et de fichiers, utilisez plutôt un VPS traditionnel ou un PaaS spécialisé Laravel.