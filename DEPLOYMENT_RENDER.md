# 🚀 Déploiement TrackMusic sur Render

## 📋 À propos de Render

**Render** est une plateforme cloud moderne qui offre :
- ✅ **Déploiement Docker** (idéal pour Laravel)
- ✅ **Bases de données PostgreSQL** gérées
- ✅ **Stockage persistant** (Disks)
- ✅ **Auto-scaling** et monitoring
- ✅ **SSL automatique**
- ✅ **Prix compétitif**

### **Avantages pour Laravel**
- Support Docker natif
- Déploiement automatique depuis Git
- Environnements de staging/production
- Logs en temps réel
- Backups automatiques

---

## 🛠️ Configuration pour Render

### **1. Préparer l'application**

#### **Dockerfile**
```dockerfile
# Dockerfile
FROM php:8.2-fpm

# Installer les dépendances système
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    nodejs \
    npm

# Installer les extensions PHP
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Installer Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier les fichiers de l'application
COPY . .

# Installer les dépendances PHP
RUN composer install --optimize-autoloader --no-dev

# Installer les dépendances Node.js
RUN npm install && npm run build

# Permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 775 /var/www/html/storage

# Exposer le port
EXPOSE 9000

# Commande de démarrage
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=9000"]
```

#### **docker-compose.yml** (pour développement local)
```yaml
version: '3.8'
services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    ports:
      - "8000:9000"
    environment:
      - APP_ENV=local
      - APP_DEBUG=true
    volumes:
      - .:/var/www/html
    depends_on:
      - db

  db:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: trackmusic
      MYSQL_USER: trackmusic
      MYSQL_PASSWORD: password
      MYSQL_ROOT_PASSWORD: rootpassword
    ports:
      - "3306:3306"
    volumes:
      - mysql_data:/var/lib/mysql

volumes:
  mysql_data:
```

#### **render.yaml** (Configuration Render)
```yaml
services:
  - type: web
    name: trackmusic-app
    runtime: docker
    buildCommand: "echo 'Build completed'"
    startCommand: "php artisan serve --host=0.0.0.0 --port=10000"
    envVars:
      - key: APP_NAME
        value: TrackMusic
      - key: APP_ENV
        value: production
      - key: APP_DEBUG
        value: false
      - key: APP_KEY
        generateValue: true
      - key: DATABASE_URL
        fromDatabase:
          name: trackmusic-db
          property: connectionString
      - key: CACHE_STORE
        value: database
      - key: SESSION_DRIVER
        value: database
      - key: QUEUE_CONNECTION
        value: database

  - type: pserv
    name: trackmusic-db
    runtime: postgres
    databaseName: trackmusic
    databaseUser: trackmusic
    ipAllowList: []  # Only accessible by other services

  - type: worker
    name: trackmusic-worker
    runtime: docker
    buildCommand: "echo 'Worker build completed'"
    startCommand: "php artisan queue:work"
    envVars:
      - key: APP_ENV
        value: production
      - key: DATABASE_URL
        fromDatabase:
          name: trackmusic-db
          property: connectionString
```

### **2. Configuration Nginx (sur Render)**

#### **nginx.conf**
```nginx
server {
    listen 80;
    server_name _;
    root /var/www/html/public;
    index index.php;

    # Logs
    access_log /var/log/nginx/access.log;
    error_log /var/log/nginx/error.log;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    # PHP handling
    location ~ \.php$ {
        try_files $uri =404;
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Static files
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        try_files $uri =404;
    }

    # Laravel routes
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Deny access to sensitive files
    location ~ /\. {
        deny all;
    }

    # Health check
    location /health {
        access_log off;
        return 200 "healthy\n";
        add_header Content-Type text/plain;
    }
}
```

---

## 🚀 Déploiement étape par étape

### **1. Créer un compte Render**
1. Aller sur [render.com](https://render.com)
2. S'inscrire avec GitHub/GitLab
3. Vérifier l'email

### **2. Connecter le repository**
1. Cliquer "New" > "Web Service"
2. Sélectionner votre repo GitHub
3. Choisir "Docker" comme méthode de déploiement

### **3. Configuration du service web**
```
Name: trackmusic-app
Runtime: Docker
Build Command: echo 'Build completed'
Start Command: php artisan serve --host=0.0.0.0 --port=10000
```

### **4. Configuration de la base de données**
1. Créer un nouveau "Managed PostgreSQL"
2. Nom: `trackmusic-db`
3. Plan: Starter ($7/mois)
4. Région: Frankfurt (EU Central)

### **5. Variables d'environnement**
```bash
# Application
APP_NAME=TrackMusic
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:your-generated-key-here

# Base de données (auto-configurée par Render)
# DATABASE_URL=postgresql://...

# Cache & Sessions
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=database

# Stockage
FILESYSTEM_DISK=local
# Pour S3: AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, etc.

# Email (optionnel)
MAIL_MAILER=log

# Paiement Wave
PAYMENT_CURRENCY=XOF
PLATFORM_COMMISSION=15
WAVE_ENABLED=true
WAVE_API_KEY=your_wave_api_key
WAVE_API_SECRET=your_wave_api_secret
WAVE_ENV=production
WAVE_WEBHOOK_SECRET=your_webhook_secret
```

### **6. Configuration du stockage (optionnel)**
Pour les fichiers volumineux, utiliser AWS S3 :
```bash
# Variables S3
AWS_ACCESS_KEY_ID=your_access_key
AWS_SECRET_ACCESS_KEY=your_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=trackmusic-storage
AWS_USE_PATH_STYLE_ENDPOINT=false

# Configuration Laravel
FILESYSTEM_DISK=s3
```

### **7. Worker pour les queues (optionnel)**
```bash
# Nouveau service "Background Worker"
Name: trackmusic-worker
Runtime: Docker
Start Command: php artisan queue:work --sleep=3 --tries=3
```

---

## 🔧 Post-déploiement

### **1. Exécuter les migrations**
```bash
# Via Render Shell (Dashboard > Service > Shell)
php artisan migrate --force
php artisan db:seed
```

### **2. Créer le compte administrateur**
```bash
# Via Render Shell
php artisan tinker

# Créer admin
User::create([
    'name' => 'Admin',
    'email' => 'admin@trackmusic.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
]);
```

### **3. Configurer les webhooks Wave**
```bash
# URL du webhook
https://trackmusic-app.onrender.com/api/webhooks/wave

# Configurer dans le dashboard Wave
# Secret: your_webhook_secret
```

### **4. Optimisations**
```bash
# Compiler les vues et routes
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Créer le lien storage
php artisan storage:link
```

---

## 📊 Monitoring et maintenance

### **Logs**
```bash
# Dans Render Dashboard > Service > Logs
# Logs en temps réel disponibles
```

### **Métriques**
- CPU et mémoire utilisés
- Requêtes par minute
- Temps de réponse
- Erreurs 5xx

### **Backups**
- Base de données automatiquement sauvegardée
- Possibilité de snapshots manuels

### **Scaling**
- Augmenter la RAM/CPU selon les besoins
- Auto-scaling disponible sur plans payants

---

## 💰 Coûts Render

### **Gratuit (750 heures/mois)**
- Web Service: 750h/mois gratuit
- Base de données: Non disponible
- Stockage: 1GB

### **Payant**
- **Web Service** : $7/mois (750h, 512MB RAM)
- **PostgreSQL** : $7/mois (Starter)
- **Worker** : $7/mois (750h)
- **Disque persistant** : $0.25/GB/mois

### **Total estimé** : **$21/mois**

---

## 🆚 Comparaison avec autres plateformes

| Aspect | Render | Railway | Heroku | DigitalOcean |
|--------|--------|---------|--------|--------------|
| **Docker** | ✅ Natif | ✅ Natif | ⚠️ Complexe | ✅ Natif |
| **Base de données** | ✅ PostgreSQL | ✅ Inclus | Add-on | ✅ Inclus |
| **Prix/mois** | $21 | $5-15 | $16-25 | $19 |
| **Simplicité** | ⭐⭐⭐⭐ | ⭐⭐⭐⭐⭐ | ⭐⭐⭐⭐ | ⭐⭐⭐⭐ |
| **Performance** | ⭐⭐⭐⭐ | ⭐⭐⭐⭐ | ⭐⭐⭐⭐ | ⭐⭐⭐⭐⭐ |

---

## 🚀 Déploiement rapide

### **Script automatisé**
```bash
#!/bin/bash
# deploy-render.sh

echo "🚀 Déploiement TrackMusic sur Render"

# Vérifier les prérequis
if [ ! -f "Dockerfile" ]; then
    echo "❌ Dockerfile manquant"
    exit 1
fi

# Variables d'environnement
echo "⚙️  Variables à configurer dans Render:"
echo "   APP_KEY=$(php artisan key:generate --show)"
echo "   WAVE_API_KEY=votre_clé"
echo "   WAVE_API_SECRET=votre_secret"
echo ""

# Instructions
echo "📋 Étapes dans Render:"
echo "1. Créer Web Service depuis GitHub"
echo "2. Sélectionner Docker runtime"
echo "3. Créer base de données PostgreSQL"
echo "4. Configurer les variables d'environnement"
echo "5. Déployer"
echo ""
echo "✅ Prêt pour Render !"
```

### **Commandes Render CLI** (optionnel)
```bash
# Installer Render CLI
npm install -g render-cli

# Déployer
render deploy --service trackmusic-app
```

---

## 🐛 Dépannage

### **Problèmes courants**

#### **Timeout de build**
```
Solution: Optimiser le Dockerfile, réduire les dépendances
```

#### **Erreur de base de données**
```
Solution: Vérifier DATABASE_URL, exécuter migrations manuellement
```

#### **Mémoire insuffisante**
```
Solution: Augmenter le plan ou optimiser l'application
```

#### **Queues qui ne fonctionnent pas**
```
Solution: Créer un service Worker séparé
```

### **Debugging**
```bash
# Via Render Shell
php artisan tinker
php artisan migrate:status
php artisan config:show
```

---

## 🎯 Avantages de Render pour TrackMusic

### **✅ Points forts**
- **Docker natif** : Idéal pour Laravel complexe
- **PostgreSQL géré** : Haute disponibilité
- **Auto-scaling** : Gestion automatique de la charge
- **Monitoring intégré** : Métriques et logs détaillés
- **SSL automatique** : Certificats Let's Encrypt
- **Régions multiples** : Europe, US, Asie

### **⚠️ Limitations**
- **Prix** : Plus cher que Railway pour petits projets
- **Cold starts** : Lents pour les fonctions serverless
- **Stockage limité** : 1GB gratuit, puis payant

---

## 📞 Support

**Render offre un excellent support :**
- Documentation détaillée
- Support par chat/email
- Communauté active
- Status page en temps réel

---

**🎉 Render est une excellente option pour déployer TrackMusic en production !**

**Particulièrement adapté si vous voulez :**
- Utiliser Docker
- Avoir un contrôle fin sur l'infrastructure
- Bénéficier d'un monitoring avancé
- Évoluer facilement

**Prêt à déployer sur Render ? 🚀**