@extends('layouts.app')

@section('title', 'Conditions Générales d\'Utilisation - TrackMusic')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-purple-600 to-blue-600 px-6 py-8 text-white">
            <h1 class="text-3xl font-bold mb-2">Conditions Générales d'Utilisation</h1>
            <p class="text-purple-100">Dernière mise à jour : {{ date('d F Y') }}</p>
        </div>

        <div class="px-6 py-8">
            <!-- Introduction -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Préambule</h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    Les présentes conditions générales d'utilisation (CGU) régissent l'utilisation de la plateforme TrackMusic,
                    accessible via le site web <strong>www.trackmusic.com</strong> et ses applications mobiles associées.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    TrackMusic est une plateforme de vente de contenu numérique permettant aux artistes de publier et vendre
                    leurs œuvres (musique, vidéos, ebooks) et aux utilisateurs d'acheter et télécharger ce contenu.
                </p>
            </div>

            <!-- Définitions -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Définitions</h2>
                <div class="space-y-3 text-gray-700">
                    <p><strong>Plateforme :</strong> Le site web TrackMusic et ses services associés.</p>
                    <p><strong>Artiste :</strong> Utilisateur ayant créé un profil artiste validé et publiant des œuvres.</p>
                    <p><strong>Acheteur :</strong> Utilisateur effectuant des achats sur la plateforme.</p>
                    <p><strong>Œuvre :</strong> Contenu numérique (musique, vidéo, ebook) mis en vente par un artiste.</p>
                    <p><strong>Commission :</strong> Pourcentage prélevé par la plateforme sur chaque vente (15%).</p>
                    <p><strong>Contenu numérique :</strong> Fichiers audio, vidéo ou texte protégés par le droit d'auteur.</p>
                </div>
            </div>

            <!-- Inscription et comptes -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Inscription et gestion des comptes</h2>
                <div class="space-y-4 text-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800">3.1 Création de compte</h3>
                    <p>
                        L'inscription est gratuite et ouverte à toute personne majeure. L'utilisateur doit fournir des
                        informations exactes et à jour. Un seul compte par personne est autorisé.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">3.2 Validation des artistes</h3>
                    <p>
                        Les demandes de statut artiste sont soumises à validation par l'équipe TrackMusic.
                        La validation peut prendre jusqu'à 48 heures ouvrées.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">3.3 Sécurité des comptes</h3>
                    <p>
                        L'utilisateur est responsable de la confidentialité de ses identifiants. Toute utilisation
                        frauduleuse doit être signalée immédiatement.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">3.4 Suspension de compte</h3>
                    <p>
                        TrackMusic se réserve le droit de suspendre ou supprimer tout compte en cas de violation
                        des présentes CGU ou de comportement inapproprié.
                    </p>
                </div>
            </div>

            <!-- Services pour les artistes -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Services pour les artistes</h2>
                <div class="space-y-4 text-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800">4.1 Publication d'œuvres</h3>
                    <p>
                        L'artiste garantit être propriétaire des droits d'exploitation des œuvres publiées.
                        TrackMusic n'effectue pas de vérification systématique des droits.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">4.2 Tarification</h3>
                    <p>
                        L'artiste fixe librement le prix de ses œuvres. TrackMusic prélève une commission de 15%
                        sur chaque vente réalisée via la plateforme.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">4.3 Revenus et paiements</h3>
                    <p>
                        Les revenus sont calculés mensuellement. Les paiements aux artistes sont effectués
                        selon les modalités définies dans les conditions de paiement.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">4.4 Modération</h3>
                    <p>
                        TrackMusic peut modérer ou supprimer tout contenu ne respectant pas les règles de la plateforme.
                        L'artiste en sera informé et pourra contester la décision.
                    </p>
                </div>
            </div>

            <!-- Services pour les acheteurs -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Services pour les acheteurs</h2>
                <div class="space-y-4 text-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800">5.1 Achat d'œuvres</h3>
                    <p>
                        L'achat d'une œuvre donne droit à son téléchargement et utilisation personnelle.
                        Le contenu reste propriété de l'artiste et est protégé par le droit d'auteur.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">5.2 Paiement</h3>
                    <p>
                        Les paiements sont sécurisés via Wave Mobile Money. L'achat n'est validé qu'après
                        confirmation du paiement par Wave.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">5.3 Téléchargement</h3>
                    <p>
                        Les liens de téléchargement sont valides pendant 24 heures. Plusieurs téléchargements
                        sont autorisés pour le même achat.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">5.4 Droit de rétractation</h3>
                    <p>
                        Conformément à la législation, l'acheteur dispose de 14 jours pour se rétracter
                        en cas d'achat à distance. Les œuvres téléchargées ne peuvent faire l'objet de rétractation.
                    </p>
                </div>
            </div>

            <!-- Propriété intellectuelle -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Propriété intellectuelle</h2>
                <div class="space-y-4 text-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800">6.1 Droits des artistes</h3>
                    <p>
                        L'artiste conserve tous les droits sur ses œuvres. TrackMusic obtient une licence
                        non-exclusive pour la diffusion et vente sur la plateforme.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">6.2 Droits de TrackMusic</h3>
                    <p>
                        TrackMusic détient les droits sur l'interface, les fonctionnalités et la marque.
                        Toute reproduction sans autorisation est interdite.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">6.3 Signalement de violations</h3>
                    <p>
                        Tout contenu violant les droits d'auteur peut être signalé via le formulaire
                        de contact. TrackMusic procédera à la suppression dans les meilleurs délais.
                    </p>
                </div>
            </div>

            <!-- Responsabilités -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">7. Responsabilités</h2>
                <div class="space-y-4 text-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800">7.1 Responsabilité de TrackMusic</h3>
                    <p>
                        TrackMusic met tout en œuvre pour assurer le bon fonctionnement de la plateforme,
                        mais ne peut garantir une disponibilité à 100%.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">7.2 Responsabilité des utilisateurs</h3>
                    <p>
                        Les utilisateurs sont responsables de leurs actions sur la plateforme et du respect
                        des lois en vigueur, notamment en matière de propriété intellectuelle.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">7.3 Limitation de responsabilité</h3>
                    <p>
                        TrackMusic ne peut être tenu responsable des dommages indirects ou des pertes
                        de données. La responsabilité est limitée au montant des achats effectués.
                    </p>
                </div>
            </div>

            <!-- Données personnelles -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">8. Données personnelles</h2>
                <p class="text-gray-700 leading-relaxed">
                    Le traitement des données personnelles est régi par notre politique de confidentialité,
                    accessible sur cette page. Les utilisateurs disposent d'un droit d'accès, rectification
                    et suppression de leurs données.
                </p>
            </div>

            <!-- Résiliation -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">9. Résiliation</h2>
                <p class="text-gray-700 leading-relaxed">
                    L'utilisateur peut résilier son compte à tout moment. TrackMusic peut résilier un compte
                    en cas de violation des CGU. Les achats effectués restent valides.
                </p>
            </div>

            <!-- Modifications -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">10. Modifications des CGU</h2>
                <p class="text-gray-700 leading-relaxed">
                    TrackMusic se réserve le droit de modifier les présentes CGU. Les utilisateurs seront
                    informés des modifications par email ou notification sur la plateforme.
                </p>
            </div>

            <!-- Droit applicable -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">11. Droit applicable et juridiction</h2>
                <p class="text-gray-700 leading-relaxed">
                    Les présentes CGU sont régies par le droit sénégalais. Tout litige sera soumis aux
                    tribunaux compétents de Dakar.
                </p>
            </div>

            <!-- Contact -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Contact</h2>
                <p class="text-gray-700 mb-2">
                    Pour toute question concernant ces CGU, contactez-nous :
                </p>
                <ul class="text-gray-700 space-y-1">
                    <li><strong>Email :</strong> contact@trackmusic.com</li>
                    <li><strong>Téléphone :</strong> +221 XX XXX XX XX</li>
                    <li><strong>Adresse :</strong> Dakar, Sénégal</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection