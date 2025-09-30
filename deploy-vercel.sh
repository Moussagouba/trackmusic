#!/bin/bash

# Script de déploiement TrackMusic sur Vercel
# Usage: ./deploy-vercel.sh

echo "🚀 Déploiement TrackMusic sur Vercel"
echo "===================================="

# Vérifier si Vercel CLI est installé
if ! command -v vercel &> /dev/null; then
    echo "❌ Vercel CLI n'est pas installé."
    echo "Installez-le avec: npm install -g vercel"
    exit 1
fi

# Vérifier si on est dans le bon répertoire
if [ ! -f "composer.json" ] || [ ! -f "artisan" ]; then
    echo "❌ Ce script doit être exécuté depuis la racine du projet Laravel"
    exit 1
fi

echo "📦 Installation des dépendances..."
composer install --no-dev --optimize-autoloader

echo "🎨 Compilation des assets..."
npm install
npm run build

echo "🔑 Génération de la clé d'application..."
php artisan key:generate

echo "📁 Création du lien symbolique storage..."
php artisan storage:link

echo "⚙️  Optimisation pour la production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "🌐 Déploiement sur Vercel..."
vercel --prod

echo ""
echo "✅ Déploiement terminé !"
echo ""
echo "📋 Prochaines étapes :"
echo "1. Configurez les variables d'environnement dans Vercel"
echo "2. Configurez PlanetScale pour la base de données"
echo "3. Configurez AWS S3 pour le stockage"
echo "4. Exécutez les migrations: php artisan migrate"
echo "5. Créez un compte admin: php artisan tinker"
echo ""
echo "📖 Consultez DEPLOYMENT_VERCEL.md pour les détails complets"