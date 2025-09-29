@extends('layouts.app')

@section('title', 'Politique de Confidentialité - TrackMusic')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-8 text-white">
            <h1 class="text-3xl font-bold mb-2">Politique de Confidentialité</h1>
            <p class="text-blue-100">Dernière mise à jour : {{ date('d F Y') }}</p>
        </div>

        <div class="px-6 py-8">
            <!-- Introduction -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Introduction</h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    TrackMusic s'engage à protéger la confidentialité et les données personnelles de ses utilisateurs.
                    Cette politique de confidentialité explique comment nous collectons, utilisons, stockons et protégeons
                    vos informations personnelles.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    En utilisant TrackMusic, vous acceptez les pratiques décrites dans cette politique.
                </p>
            </div>

            <!-- Données collectées -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Données personnelles collectées</h2>
                <div class="space-y-4">
                    <h3 class="text-lg font-semibold text-gray-800">2.1 Données d'inscription</h3>
                    <ul class="list-disc list-inside text-gray-700 space-y-2 ml-4">
                        <li>Nom et prénom</li>
                        <li>Adresse email</li>
                        <li>Numéro de téléphone (optionnel)</li>
                        <li>Mot de passe (crypté)</li>
                        <li>Photo de profil (optionnelle)</li>
                        <li>Biographie (optionnelle)</li>
                    </ul>

                    <h3 class="text-lg font-semibold text-gray-800">2.2 Données des artistes</h3>
                    <ul class="list-disc list-inside text-gray-700 space-y-2 ml-4">
                        <li>Nom de scène</li>
                        <li>Informations bancaires (pour les paiements)</li>
                        <li>Réseaux sociaux (optionnels)</li>
                        <li>Site web (optionnel)</li>
                    </ul>

                    <h3 class="text-lg font-semibold text-gray-800">2.3 Données de navigation</h3>
                    <ul class="list-disc list-inside text-gray-700 space-y-2 ml-4">
                        <li>Adresse IP</li>
                        <li>Type de navigateur et version</li>
                        <li>Pages visitées et durée de consultation</li>
                        <li>Cookies et technologies similaires</li>
                    </ul>

                    <h3 class="text-lg font-semibold text-gray-800">2.4 Données de paiement</h3>
                    <ul class="list-disc list-inside text-gray-700 space-y-2 ml-4">
                        <li>Informations de transaction Wave</li>
                        <li>Historique des achats</li>
                        <li>Montants et dates de paiement</li>
                    </ul>
                </div>
            </div>

            <!-- Utilisation des données -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Utilisation des données</h2>
                <p class="text-gray-700 mb-4">Vos données personnelles sont utilisées pour :</p>
                <ul class="list-disc list-inside text-gray-700 space-y-2 ml-4">
                    <li><strong>Fournir nos services :</strong> Création et gestion de votre compte, traitement des paiements</li>
                    <li><strong>Communication :</strong> Envoi d'informations sur vos achats, confirmations de paiement</li>
                    <li><strong>Support client :</strong> Répondre à vos questions et résoudre les problèmes</li>
                    <li><strong>Sécurité :</strong> Prévention de la fraude et protection de votre compte</li>
                    <li><strong>Amélioration :</strong> Analyse des usages pour optimiser la plateforme</li>
                    <li><strong>Légalité :</strong> Respect des obligations légales et réglementaires</li>
                </ul>
            </div>

            <!-- Partage des données -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Partage des données</h2>
                <div class="space-y-4 text-gray-700">
                    <p><strong>Nous ne vendons jamais vos données personnelles à des tiers.</strong></p>

                    <h3 class="text-lg font-semibold text-gray-800">4.1 Partenaires de confiance</h3>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li><strong>Wave :</strong> Pour le traitement des paiements</li>
                        <li><strong>Services de stockage :</strong> AWS S3 pour les fichiers (anonymisés)</li>
                        <li><strong>Services d'analyse :</strong> Données agrégées et anonymes uniquement</li>
                    </ul>

                    <h3 class="text-lg font-semibold text-gray-800">4.2 Obligations légales</h3>
                    <p>
                        Nous pouvons être amenés à partager vos données si la loi l'exige (demande judiciaire,
                        lutte contre la fraude, protection des droits d'autrui).
                    </p>
                </div>
            </div>

            <!-- Cookies -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Cookies et technologies similaires</h2>
                <div class="space-y-4 text-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800">5.1 Types de cookies utilisés</h3>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li><strong>Cookies essentiels :</strong> Nécessaires au fonctionnement de la plateforme</li>
                        <li><strong>Cookies de sécurité :</strong> Protection contre les attaques et fraudes</li>
                        <li><strong>Cookies analytiques :</strong> Amélioration de l'expérience utilisateur</li>
                        <li><strong>Cookies de préférences :</strong> Mémorisation de vos choix</li>
                    </ul>

                    <h3 class="text-lg font-semibold text-gray-800">5.2 Gestion des cookies</h3>
                    <p>
                        Vous pouvez contrôler l'utilisation des cookies via les paramètres de votre navigateur.
                        Cependant, la désactivation de certains cookies peut affecter le fonctionnement de la plateforme.
                    </p>
                </div>
            </div>

            <!-- Sécurité -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Sécurité des données</h2>
                <div class="space-y-4 text-gray-700">
                    <p>Nous mettons en œuvre des mesures de sécurité appropriées pour protéger vos données :</p>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li><strong>Chiffrement :</strong> Toutes les données sensibles sont chiffrées</li>
                        <li><strong>Accès limité :</strong> Seuls les personnels autorisés accèdent aux données</li>
                        <li><strong>Surveillance :</strong> Système de détection des intrusions</li>
                        <li><strong>Sauvegardes :</strong> Sauvegardes régulières et sécurisées</li>
                        <li><strong>Audits :</strong> Vérifications régulières de sécurité</li>
                    </ul>
                </div>
            </div>

            <!-- Conservation -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">7. Durée de conservation</h2>
                <div class="space-y-4 text-gray-700">
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li><strong>Données de compte :</strong> Conservées tant que le compte est actif</li>
                        <li><strong>Historique des achats :</strong> Conservé pendant 10 ans (obligations fiscales)</li>
                        <li><strong>Données de navigation :</strong> Anonymisées après 13 mois</li>
                        <li><strong>Données supprimées :</strong> Définitivement supprimées dans les 30 jours</li>
                    </ul>
                </div>
            </div>

            <!-- Vos droits -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">8. Vos droits</h2>
                <p class="text-gray-700 mb-4">Conformément au RGPD, vous disposez des droits suivants :</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Droit d'accès</h4>
                        <p class="text-sm text-gray-700">Consulter les données personnelles que nous détenons sur vous.</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Droit de rectification</h4>
                        <p class="text-sm text-gray-700">Corriger les données inexactes ou incomplètes.</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Droit à l'effacement</h4>
                        <p class="text-sm text-gray-700">Supprimer vos données personnelles dans certaines conditions.</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Droit à la portabilité</h4>
                        <p class="text-sm text-gray-700">Récupérer vos données dans un format structuré.</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Droit d'opposition</h4>
                        <p class="text-sm text-gray-700">Vous opposer au traitement de vos données.</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Droit à la limitation</h4>
                        <p class="text-sm text-gray-700">Limiter le traitement de vos données.</p>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">9. Contact</h2>
                <p class="text-gray-700 mb-4">
                    Pour exercer vos droits ou poser des questions sur cette politique :
                </p>
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Délégué à la protection des données</h4>
                            <p class="text-gray-700">dpo@trackmusic.com</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-2">Service client</h4>
                            <p class="text-gray-700">contact@trackmusic.com</p>
                            <p class="text-gray-700">+221 XX XXX XX XX</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modifications -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">10. Modifications</h2>
                <p class="text-gray-700 leading-relaxed">
                    Cette politique peut être modifiée pour refléter les changements dans nos pratiques
                    ou la législation. Les modifications importantes vous seront notifiées par email
                    ou via une notification sur la plateforme.
                </p>
            </div>

            <!-- Consentement -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-blue-900 mb-3">Votre consentement</h3>
                <p class="text-blue-800 mb-3">
                    En utilisant TrackMusic, vous consentez à la collecte et au traitement de vos données
                    personnelles selon les modalités décrites dans cette politique.
                </p>
                <p class="text-blue-800">
                    Vous pouvez retirer votre consentement à tout moment en supprimant votre compte
                    ou en nous contactant directement.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection