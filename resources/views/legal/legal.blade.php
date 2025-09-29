@extends('layouts.app')

@section('title', 'Mentions Légales - TrackMusic')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-gray-700 to-gray-900 px-6 py-8 text-white">
            <h1 class="text-3xl font-bold mb-2">Mentions Légales</h1>
            <p class="text-gray-300">Informations légales et réglementaires</p>
        </div>

        <div class="px-6 py-8">
            <!-- Éditeur du site -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Éditeur du site</h2>
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">TrackMusic SARL</h3>
                            <p class="text-gray-700">
                                Société à responsabilité limitée<br>
                                Capital social : 5 000 000 FCFA<br>
                                RCCM : SN-DKR-2024-B-12345<br>
                                N° contribuable : SN123456789
                            </p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">Siège social</h3>
                            <p class="text-gray-700">
                                Dakar, Sénégal<br>
                                Plateau - Avenue Léopold Sédar Senghor<br>
                                BP 12345 Dakar
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-gray-700">
                            <strong>Directeur de la publication :</strong> [Nom du Directeur]<br>
                            <strong>Contact :</strong> contact@trackmusic.com<br>
                            <strong>Téléphone :</strong> +221 XX XXX XX XX
                        </p>
                    </div>
                </div>
            </div>

            <!-- Hébergement -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Hébergement</h2>
                <div class="bg-gray-50 rounded-lg p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">Hébergeur technique</h3>
                            <p class="text-gray-700">
                                Amazon Web Services (AWS)<br>
                                410 Terry Ave North<br>
                                Seattle, WA 98109<br>
                                États-Unis
                            </p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-900 mb-2">Contact hébergeur</h3>
                            <p class="text-gray-700">
                                <a href="https://aws.amazon.com" class="text-blue-600 hover:text-blue-800">
                                    https://aws.amazon.com
                                </a><br>
                                Support : aws.amazon.com/support
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Propriété intellectuelle -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Propriété intellectuelle</h2>
                <div class="space-y-4 text-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800">3.1 Contenu du site</h3>
                    <p>
                        L'ensemble des éléments constituant le site TrackMusic (textes, graphismes, logiciels,
                        photographies, images, vidéos, sons, plans, noms, logos, marques, créations et œuvres
                        diverses) ainsi que le site lui-même relèvent des législations sénégalaises et internationales
                        sur le droit d'auteur et la propriété intellectuelle.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">3.2 Droits d'exploitation</h3>
                    <p>
                        Tous ces éléments sont la propriété exclusive de TrackMusic SARL. Toute reproduction,
                        représentation, modification, publication, transmission, dénaturation, totale ou partielle
                        du site ou de son contenu, par quelque procédé que ce soit, et sur quelque support que ce soit,
                        est interdite, sauf autorisation préalable et écrite de TrackMusic SARL.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">3.3 Marques et logos</h3>
                    <p>
                        Les marques "TrackMusic" et le logo associé sont des marques déposées. Toute utilisation
                        sans autorisation constitue une contrefaçon sanctionnée par les articles L.713-2 et suivants
                        du Code de la propriété intellectuelle.
                    </p>
                </div>
            </div>

            <!-- Données personnelles -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Données personnelles</h2>
                <div class="space-y-4 text-gray-700">
                    <p>
                        TrackMusic s'engage à respecter la confidentialité des informations personnelles communiquées
                        par les utilisateurs du site internet. Les données collectées font l'objet d'un traitement
                        informatisé destiné à la gestion des comptes utilisateurs et à l'exécution des services proposés.
                    </p>
                    <p>
                        Conformément à la loi n° 2008-12 du 25 janvier 2008 portant sur la protection des données
                        à caractère personnel, vous disposez d'un droit d'accès, de rectification, de suppression
                        et d'opposition aux données vous concernant.
                    </p>
                    <p>
                        Pour exercer ces droits, contactez-nous à l'adresse : dpo@trackmusic.com
                    </p>
                </div>
            </div>

            <!-- Cookies -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Cookies</h2>
                <p class="text-gray-700">
                    Le site TrackMusic utilise des cookies pour améliorer l'expérience utilisateur et analyser
                    le trafic. Les cookies sont de petits fichiers texte stockés sur votre ordinateur. Vous pouvez
                    les refuser en configurant votre navigateur. Cependant, certaines fonctionnalités du site
                    pourraient ne pas fonctionner correctement sans cookies.
                </p>
            </div>

            <!-- Responsabilités -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Responsabilités</h2>
                <div class="space-y-4 text-gray-700">
                    <h3 class="text-lg font-semibold text-gray-800">6.1 Contenu des œuvres</h3>
                    <p>
                        TrackMusic n'exerce qu'un rôle d'intermédiaire technique entre les artistes et les acheteurs.
                        La responsabilité du contenu des œuvres publiées incombe exclusivement à leur auteur.
                        TrackMusic ne peut être tenu responsable du contenu des œuvres mises en ligne.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">6.2 Disponibilité du service</h3>
                    <p>
                        TrackMusic s'efforce d'assurer la disponibilité du service 24h/24 et 7j/7, mais ne peut
                        garantir une disponibilité permanente. Des interruptions peuvent survenir pour des raisons
                        techniques, de maintenance ou de force majeure.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800">6.3 Liens hypertextes</h3>
                    <p>
                        Le site peut contenir des liens vers d'autres sites. TrackMusic n'exerce aucun contrôle
                        sur ces sites et décline toute responsabilité quant à leur contenu ou leur utilisation.
                    </p>
                </div>
            </div>

            <!-- Droit applicable -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">7. Droit applicable et juridiction</h2>
                <p class="text-gray-700">
                    Les présentes mentions légales sont soumises au droit sénégalais. Tout litige relatif à
                    l'utilisation du site TrackMusic sera de la compétence exclusive des tribunaux de Dakar.
                </p>
            </div>

            <!-- CNIL -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">8. CNIL et protection des données</h2>
                <p class="text-gray-700">
                    Conformément aux dispositions de la loi n° 2008-12 du 25 janvier 2008, le traitement automatisé
                    d'informations nominatives réalisé à partir du site web a fait l'objet d'une déclaration auprès
                    de la Commission de Protection des Données à Caractère Personnel (CDP) du Sénégal.
                </p>
            </div>

            <!-- Contact -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Contact</h2>
                <p class="text-gray-700 mb-4">
                    Pour toute question concernant ces mentions légales :
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-2">Service juridique</h3>
                        <p class="text-gray-700">
                            legal@trackmusic.com<br>
                            +221 XX XXX XX XX
                        </p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 mb-2">Adresse postale</h3>
                        <p class="text-gray-700">
                            TrackMusic SARL<br>
                            BP 12345 Dakar<br>
                            Sénégal
                        </p>
                    </div>
                </div>
            </div>

            <!-- Mise à jour -->
            <div class="mt-8 text-center text-sm text-gray-500">
                <p>Document mis à jour le {{ date('d F Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection