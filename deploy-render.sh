#!/bin/bash

# Script de déploiement TrackMusic sur Render
# Usage: ./deploy-render.sh

echo "🎨 Déploiement TrackMusic sur Render"
echo "==================================="

# Vérifier si on est dans le bon répertoire
if [ ! -f "composer.json" ] || [ ! -f "artisan" ] || [ ! -f "Dockerfile" ]; then
    echo "❌ Fichiers manquants. Assurez-vous d'être dans le répertoire TrackMusic"
    echo "   - composer.json: ✅"
    echo "   - artisan: ✅"
    echo "   - Dockerfile: $([ -f "Dockerfile" ] && echo "✅" || echo "❌")"
    exit 1
fi

echo "📦 Vérification des dépendances..."
composer install --no-dev --optimize-autoloader

echo "🎨 Compilation des assets..."
npm install
npm run build

echo "🔑 Génération de la clé d'application..."
php artisan key:generate

echo "📁 Création du lien storage..."
php artisan storage:link

echo "⚙️  Optimisation pour la production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo ""
echo "✅ Application prête pour Render !"
echo ""
echo "🚀 Étapes de déploiement sur Render :"
echo ""
echo "1. 📝 Créer un compte sur https://render.com"
echo "2. 🔗 Connecter votre repository GitHub"
echo "3. 🐳 Créer un 'Web Service' avec Docker"
echo "4. 🗄️ Créer une base de données PostgreSQL"
echo "5. ⚙️ Configurer les variables d'environnement :"
echo ""
echo "   # Application"
echo "   APP_NAME=TrackMusic"
echo "   APP_ENV=production"
echo "   APP_DEBUG=false"
echo "   APP_KEY=$(php artisan key:generate --show)"
echo ""
echo "   # Paiement Wave"
echo "   WAVE_ENABLED=true"
echo "   WAVE_API_KEY=votre_clé_api"
echo "   WAVE_API_SECRET=votre_secret"
echo "   WAVE_ENV=production"
echo "   WAVE_WEBHOOK_SECRET=votre_secret_webhook"
echo ""
echo "   # Base de données (auto-configurée par Render)"
echo "   # Stockage (optionnel pour S3)"
echo ""
echo "6. 🚀 Déployer automatiquement"
echo ""
echo "7. 🛠️ Post-déploiement :"
echo "   - Via Render Shell : php artisan migrate"
echo "   - Créer admin : php artisan tinker"
echo ""
echo "📖 Documentation complète : DEPLOYMENT_RENDER.md"
echo ""
echo "🌐 Votre app sera disponible sur : https://trackmusic-app.onrender.com"
echo ""
echo "🎉 Bon déploiement !"